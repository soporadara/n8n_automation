<?php

namespace App\Http\Controllers\Api;

use App\Enums\CardStatus;
use App\Http\Controllers\Controller;
use App\Models\Ai\AiAuditLog;
use App\Models\Ai\AiDraft;
use App\Models\Ai\AiEvent;
use App\Models\Ai\AiSetting;
use App\Models\Board;
use App\Models\BoardList;
use App\Models\Card;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class N8nInboundApiController extends Controller
{
    /**
     * GET /api/products?model=...
     */
    public function getProduct(Request $request): JsonResponse
    {
        $model = trim((string) $request->query('model', ''));
        if ($model === '') {
            return response()->json(['found' => false, 'message' => 'model query parameter is required'], 422);
        }

        $product = Product::query()
            ->where('is_active', true)
            ->where(function ($q) use ($model) {
                $q->where('model', $model)
                  ->orWhere('sku', $model)
                  ->orWhere('name', 'like', '%' . $model . '%')
                  ->orWhere('model', 'like', '%' . $model . '%');
            })
            ->first();

        if (! $product) {
            return response()->json(['found' => false, 'model' => $model], 404);
        }

        return response()->json([
            'found'    => true,
            'id'       => $product->id,
            'model'    => $product->model ?: $product->name,
            'sku'      => $product->sku,
            'name'     => $product->name,
            'category' => $product->category_name ?: 'Heavy Equipment',
            'specs'    => array_filter([
                'brand'       => $product->brand,
                'year'        => $product->year,
                'condition'   => $product->condition,
                'price'       => $product->price !== null ? (float) $product->price : null,
                'currency'    => $product->currency,
                'description' => $product->description,
            ], static fn ($v) => $v !== null && $v !== ''),
            'images'   => $product->image_url ? [$product->image_url] : [],
            'shipping' => 'Ships from warehouse after payment clears. Quote on request.',
        ]);
    }

    /**
     * POST /api/tasks
     * Creates a Kanban card in the configured Digital Media board + optional AI listing draft for human approval.
     */
    public function createTask(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'          => ['required', 'string', 'max:255'],
            'team'           => ['nullable', 'string', 'max:80'],
            'role'           => ['nullable', 'string', 'max:60'],
            'due'            => ['nullable', 'date'],
            'notes'          => ['nullable', 'string', 'max:10000'],
            'draft'          => ['nullable', 'array'],
            'keywords'       => ['nullable', 'array'],
            'author_user_id' => ['nullable', 'string', 'max:64'],
        ]);

        // Resolve target Board & List from ai_settings or fallback to active Digital board
        $boardId = (int) (AiSetting::getValue('n8n_target_board_id') ?? 0);
        $board = $boardId > 0
            ? Board::with('lists')->find($boardId)
            : Board::with('lists')->where('is_archived', false)->orderBy('id')->first();

        if (! $board) {
            return response()->json(['success' => false, 'message' => 'No active Kanban board available for task creation.'], 422);
        }

        $listId = (int) (AiSetting::getValue('n8n_target_list_id') ?? 0);
        $list = $listId > 0 ? $board->lists->firstWhere('id', $listId) : $board->lists->first();
        if (! $list) {
            $list = BoardList::create([
                'board_id' => $board->id,
                'name'     => 'AI Inbox',
                'position' => 1,
            ]);
        }

        $creatorId = User::where('is_active', true)->orderBy('id')->value('id') ?? 1;
        $nextPos = (int) Card::where('board_list_id', $list->id)->max('position') + 1;

        $card = Card::create([
            'board_id'      => $board->id,
            'board_list_id' => $list->id,
            'title'         => strip_tags($validated['title']),
            'description'   => trim((string) ($validated['notes'] ?? '')),
            'label'         => strip_tags((string) ($validated['role'] ?? 'Digital')),
            'status'        => CardStatus::Todo,
            'position'      => $nextPos,
            'deadline'      => $validated['due'] ?? null,
            'due_at'        => isset($validated['due']) ? $validated['due'] . ' 17:00:00' : null,
            'created_by'    => $creatorId,
        ]);

        $draftRecord = null;
        if (! empty($validated['draft'])) {
            $isQcFix = str_contains(strtoupper($validated['title']), '[QC FIX]');
            $draftRecord = AiDraft::create([
                'draft_type'     => 'listing',
                'department'     => 'digital',
                'platform'       => 'listing',
                'source_type'    => 'product',
                'source_ref'     => $validated['title'],
                'card_id'        => $card->id,
                'author_user_id' => $validated['author_user_id'] ?? null,
                'status'         => $isQcFix ? 'escalated' : 'ai_draft',
                'payload'        => $validated['draft'],
                'draft_content'  => (string) ($validated['draft']['description_text'] ?? $validated['draft']['ebay_title'] ?? ''),
            ]);
        }

        $token = $request->attributes->get('n8n_service_token');
        AiAuditLog::record(
            'token:' . ($token?->name ?? 'n8n'),
            'n8n.task.created',
            'card',
            (string) $card->id,
            ['board_id' => $board->id, 'title' => $card->title, 'draft_id' => $draftRecord?->id]
        );

        return response()->json([
            'success'  => true,
            'task_id'  => $card->id,
            'board_id' => $board->id,
            'draft_id' => $draftRecord?->id,
        ], 201);
    }

    /**
     * POST /api/messages/{id}/draft
     * Saves AI draft reply (status = 'ai_draft', NEVER auto-sent to customer).
     */
    public function saveMessageDraft(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'platform'         => ['nullable', 'string', 'max:60'],
            'customer_name'    => ['nullable', 'string', 'max:150'],
            'message'          => ['nullable', 'string', 'max:10000'],
            'product_model'    => ['nullable', 'string', 'max:150'],
            'order_id'         => ['nullable', 'string', 'max:100'],
            'category'         => ['nullable', 'string', 'max:60'],
            'sentiment'        => ['nullable', 'string', 'max:30'],
            'urgency'          => ['nullable', 'string', 'max:30'],
            'needs_human'      => ['nullable', 'boolean'],
            'reasons'          => ['nullable', 'string', 'max:2000'],
            'draft_reply'      => ['required', 'string', 'max:10000'],
            'questions_to_ask' => ['nullable', 'array'],
        ]);

        $crmMode = (string) (AiSetting::getValue('crm_auto_reply_mode', 'preview') ?: 'preview');
        $existing = AiDraft::where('draft_type', 'crm_reply')->where('source_ref', $id)->first();
        $threadPaused = (bool) ($existing?->auto_reply_paused ?? false);
        $needsHuman = (bool) ($validated['needs_human'] ?? false);
        $isNegative = strtolower((string) ($validated['sentiment'] ?? '')) === 'negative';

        $shouldAutoApprove = ($crmMode === 'always') && ! $threadPaused && ! $needsHuman && ! $isNegative;
        $status = $shouldAutoApprove ? 'approved' : 'ai_draft';

        $draft = AiDraft::updateOrCreate(
            ['draft_type' => 'crm_reply', 'source_ref' => $id],
            [
                'department'        => 'crm',
                'platform'          => strip_tags((string) ($validated['platform'] ?? 'unknown')),
                'source_type'       => str_starts_with($id, 'inq-') ? 'website_inquiry' : (str_starts_with($id, 'email-') ? 'email_message' : 'external'),
                'customer_name'     => strip_tags((string) ($validated['customer_name'] ?? 'Customer')),
                'customer_message'  => trim((string) ($validated['message'] ?? '')),
                'status'            => $status,
                'auto_reply_paused' => $crmMode === 'stopped' ? true : $threadPaused,
                'category'          => $validated['category'] ?? null,
                'sentiment'         => $validated['sentiment'] ?? null,
                'urgency'           => $validated['urgency'] ?? null,
                'needs_human'       => $needsHuman,
                'reasons'           => $validated['reasons'] ?? null,
                'payload'           => [
                    'product_model'    => $validated['product_model'] ?? '',
                    'order_id'         => $validated['order_id'] ?? '',
                    'questions_to_ask' => $validated['questions_to_ask'] ?? [],
                ],
                'draft_content'     => trim($validated['draft_reply']),
                'final_content'     => $shouldAutoApprove ? trim($validated['draft_reply']) : null,
                'reviewed_by'       => $shouldAutoApprove ? 'auto-approved' : null,
                'reviewed_at'       => $shouldAutoApprove ? now() : null,
            ]
        );

        if ($shouldAutoApprove && AiSetting::isAutomationEnabled()) {
            \App\Jobs\DispatchN8nWebhookJob::dispatch('crm-send-reply', [
                'draft_id'      => $draft->id,
                'message_id'    => $id,
                'platform'      => $draft->platform,
                'customer_name' => $draft->customer_name,
                'customer_email'=> $draft->customer_email,
                'reply_text'    => $draft->final_content,
                'auto_approved' => true,
            ], 'auto-approved');
        }

        $token = $request->attributes->get('n8n_service_token');
        AiAuditLog::record(
            'token:' . ($token?->name ?? 'n8n'),
            $shouldAutoApprove ? 'n8n.crm.auto_approved_and_sent' : 'n8n.crm.draft_saved',
            'ai_draft',
            (string) $draft->id,
            ['message_id' => $id, 'platform' => $draft->platform, 'status' => $status, 'auto_approved' => $shouldAutoApprove]
        );

        return response()->json([
            'success'       => true,
            'draft_id'      => $draft->id,
            'status'        => $status,
            'sent'          => $shouldAutoApprove,
            'auto_approved' => $shouldAutoApprove,
        ]);
    }

    /**
     * POST /api/messages/{id}/escalate
     * Flags message for CRM supervisor with escalation reasons (never auto-sent).
     */
    public function escalateMessage(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'platform'         => ['nullable', 'string', 'max:60'],
            'customer_name'    => ['nullable', 'string', 'max:150'],
            'message'          => ['nullable', 'string', 'max:10000'],
            'product_model'    => ['nullable', 'string', 'max:150'],
            'order_id'         => ['nullable', 'string', 'max:100'],
            'category'         => ['nullable', 'string', 'max:60'],
            'sentiment'        => ['nullable', 'string', 'max:30'],
            'urgency'          => ['nullable', 'string', 'max:30'],
            'reasons'          => ['nullable', 'string', 'max:2000'],
            'draft_reply'      => ['nullable', 'string', 'max:10000'],
            'questions_to_ask' => ['nullable', 'array'],
        ]);

        $draft = AiDraft::updateOrCreate(
            ['draft_type' => 'crm_reply', 'source_ref' => $id],
            [
                'department'       => 'crm',
                'platform'         => strip_tags((string) ($validated['platform'] ?? 'unknown')),
                'source_type'      => str_starts_with($id, 'inq-') ? 'website_inquiry' : (str_starts_with($id, 'email-') ? 'email_message' : 'external'),
                'customer_name'    => strip_tags((string) ($validated['customer_name'] ?? 'Customer')),
                'customer_message' => trim((string) ($validated['message'] ?? '')),
                'status'           => 'escalated',
                'category'         => $validated['category'] ?? 'complaint',
                'sentiment'        => $validated['sentiment'] ?? 'negative',
                'urgency'          => $validated['urgency'] ?? 'high',
                'needs_human'      => true,
                'reasons'          => $validated['reasons'] ?? 'Flagged for CRM supervisor review.',
                'payload'          => [
                    'product_model'    => $validated['product_model'] ?? '',
                    'order_id'         => $validated['order_id'] ?? '',
                    'questions_to_ask' => $validated['questions_to_ask'] ?? [],
                ],
                'draft_content'    => trim((string) ($validated['draft_reply'] ?? '')),
            ]
        );

        $token = $request->attributes->get('n8n_service_token');
        AiAuditLog::record(
            'token:' . ($token?->name ?? 'n8n'),
            'n8n.crm.escalated',
            'ai_draft',
            (string) $draft->id,
            ['message_id' => $id, 'urgency' => $draft->urgency, 'reasons' => $draft->reasons]
        );

        return response()->json([
            'success'   => true,
            'draft_id'  => $draft->id,
            'status'    => 'escalated',
            'escalated' => true,
        ]);
    }

    /**
     * POST /api/n8n/events
     * Mirrors n8n AI events directly into dgt-system ai_events table for real-time dashboards.
     */
    public function recordAiEvent(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'workflow'      => ['required', 'string', 'max:120'],
            'department'    => ['required', 'in:crm,digital'],
            'platform'      => ['nullable', 'string', 'max:60'],
            'ref_id'        => ['nullable', 'string', 'max:120'],
            'category'      => ['nullable', 'string', 'max:60'],
            'sentiment'     => ['nullable', 'string', 'max:30'],
            'urgency'       => ['nullable', 'string', 'max:30'],
            'needs_human'   => ['nullable', 'boolean'],
            'qc_passed'     => ['nullable', 'boolean'],
            'qc_issues'     => ['nullable', 'array'],
            'status'        => ['required', 'string', 'max:40'],
            'model'         => ['nullable', 'string', 'max:100'],
            'latency_ms'    => ['nullable', 'integer'],
            'input_tokens'  => ['nullable', 'integer'],
            'output_tokens' => ['nullable', 'integer'],
        ]);

        $event = AiEvent::create(array_merge($validated, ['created_at' => now()]));

        return response()->json(['success' => true, 'event_id' => $event->id], 201);
    }
}
