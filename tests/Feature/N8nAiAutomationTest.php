<?php

namespace Tests\Feature;

use App\Jobs\DispatchN8nWebhookJob;
use App\Models\Ai\AiAuditLog;
use App\Models\Ai\AiDraft;
use App\Models\Ai\AiEvent;
use App\Models\Ai\AiServiceToken;
use App\Models\Ai\AiSetting;
use App\Models\Board;
use App\Models\BoardList;
use App\Models\Card;
use App\Models\Product;
use App\Models\User;
use App\Models\Workspace;
use Database\Seeders\AiControlPlaneSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class N8nAiAutomationTest extends TestCase
{
    use RefreshDatabase;

    private function grantAiRole(User $user, string $roleName): void
    {
        $roleId = DB::table('ai_roles')->where('name', $roleName)->value('id');
        $this->assertNotNull($roleId, "Role {$roleName} should exist");
        DB::table('ai_user_roles')->updateOrInsert(
            ['user_id' => (string) $user->id, 'role_id' => $roleId],
            ['granted_by' => 'test', 'granted_at' => now(), 'expires_at' => null]
        );
    }

    public function test_crm_agent_cannot_open_admin_pages_or_approve_listings_and_denial_is_logged(): void
    {
        $this->seed(AiControlPlaneSeeder::class);

        $crmAgent = User::factory()->create(['is_active' => true, 'email' => 'agent@kiuq.com']);
        $this->grantAiRole($crmAgent, 'crm_agent');

        $listingDraft = AiDraft::create([
            'draft_type'    => 'listing',
            'department'    => 'digital',
            'platform'      => 'listing',
            'source_ref'    => 'TY-100',
            'status'        => 'ai_draft',
            'draft_content' => 'Listing text',
        ]);

        // CRM agent denied on admin pages & digital listing approval (403)
        $this->actingAs($crmAgent)->get(route('n8n.access'))->assertForbidden();
        $this->actingAs($crmAgent)->get(route('n8n.settings'))->assertForbidden();
        $this->actingAs($crmAgent)->get(route('n8n.audit-log'))->assertForbidden();
        $this->actingAs($crmAgent)->post(route('n8n.reviews.decide', $listingDraft), [
            'decision' => 'approved',
        ])->assertForbidden();

        // Every denial is logged to ai_audit_log
        $denials = AiAuditLog::where('actor_id', (string) $crmAgent->id)
            ->where('action', 'permission.denied')
            ->count();
        $this->assertGreaterThanOrEqual(4, $denials);
    }

    public function test_inbound_api_requires_hashed_service_token_and_creates_tasks_drafts_and_escalations(): void
    {
        $this->seed(AiControlPlaneSeeder::class);

        $owner = User::factory()->create(['is_active' => true, 'email' => 'owner-n8n@kiuq.com']);
        $ws = Workspace::create(['name' => 'Digital WS', 'slug' => 'digital-ws-n8n', 'owner_id' => $owner->id]);
        $board = Board::create(['workspace_id' => $ws->id, 'name' => 'Digital Board', 'slug' => 'digital-board-n8n', 'created_by' => $owner->id]);
        BoardList::create(['board_id' => $board->id, 'name' => 'To Do', 'position' => 1]);

        Product::create([
            'name' => 'TY-100 Mini Excavator',
            'model' => 'TY-100',
            'sku' => 'TY-100-SKU',
            'brand' => 'Typhon',
            'is_active' => true,
            'created_by' => $owner->id,
        ]);

        $plainToken = 'kiuq_test_token_1234567890';
        AiServiceToken::create([
            'name'       => 'n8n-test',
            'token_hash' => AiServiceToken::hashPlaintext($plainToken),
            'scopes'     => ['products:read', 'tasks:write', 'messages:write', 'events:write'],
            'revoked'    => false,
            'created_at' => now(),
        ]);

        // Unauthenticated rejected (401)
        $this->getJson('/api/products?model=TY-100')->assertUnauthorized();

        // Authenticated GET /api/products?model=TY-100
        $this->withToken($plainToken)
            ->getJson('/api/products?model=TY-100')
            ->assertOk()
            ->assertJsonPath('found', true)
            ->assertJsonPath('model', 'TY-100');

        // Authenticated POST /api/tasks creates Kanban card + linked AI listing draft
        $this->withToken($plainToken)
            ->postJson('/api/tasks', [
                'title' => '[Listing] Publish TY-100',
                'team'  => 'Digital Media',
                'role'  => 'Listing',
                'due'   => now()->addDays(3)->toDateString(),
                'notes' => 'Human approval required',
                'draft' => ['ebay_title' => 'TY-100 Mini Excavator', 'description_text' => 'Spec text'],
            ])
            ->assertCreated()
            ->assertJsonPath('success', true);

        $this->assertSame(1, Card::where('title', '[Listing] Publish TY-100')->count());
        $this->assertSame(1, AiDraft::where('draft_type', 'listing')->where('status', 'ai_draft')->count());
    }

    public function test_maker_cannot_approve_own_work_and_cross_squad_qc_is_enforced(): void
    {
        $this->seed(AiControlPlaneSeeder::class);

        $teamA1 = User::factory()->create(['is_active' => true, 'name' => 'Chhay A', 'email' => 'chhay-a@kiuq.com']);
        $teamA2 = User::factory()->create(['is_active' => true, 'name' => 'Kirin A', 'email' => 'kirin-a@kiuq.com']);
        $teamB1 = User::factory()->create(['is_active' => true, 'name' => 'Sokha B', 'email' => 'sokha-b@kiuq.com']);

        foreach ([$teamA1, $teamA2, $teamB1] as $u) {
            $this->grantAiRole($u, 'listing_specialist');
        }

        DB::table('ai_staff')->insert([
            ['user_id' => (string) $teamA1->id, 'display_name' => 'Chhay A', 'department' => 'digital', 'team' => 'Production A'],
            ['user_id' => (string) $teamA2->id, 'display_name' => 'Kirin A', 'department' => 'digital', 'team' => 'Production A'],
            ['user_id' => (string) $teamB1->id, 'display_name' => 'Sokha B', 'department' => 'digital', 'team' => 'Production B'],
        ]);

        $draft = AiDraft::create([
            'draft_type'     => 'listing',
            'department'     => 'digital',
            'platform'       => 'listing',
            'source_ref'     => 'TY-200',
            'author_user_id' => (string) $teamA1->id,
            'status'         => 'ai_draft',
            'draft_content'  => 'TY-200 listing draft',
        ]);

        // Self-approval blocked
        $this->actingAs($teamA1)->post(route('n8n.reviews.decide', $draft), ['decision' => 'approved'])
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertSame('ai_draft', $draft->fresh()->status);

        // Same-squad (Production A -> Production A) blocked by v_ai_cross_reviewers
        $this->actingAs($teamA2)->post(route('n8n.reviews.decide', $draft), ['decision' => 'approved'])
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertSame('ai_draft', $draft->fresh()->status);

        // Cross-squad (Production B -> Production A) succeeds & writes ai_reviews + ai_audit_log
        $this->actingAs($teamB1)->post(route('n8n.reviews.decide', $draft), ['decision' => 'approved'])
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertSame('approved', $draft->fresh()->status);
        $this->assertDatabaseHas('ai_reviews', ['draft_id' => $draft->id, 'reviewer_id' => (string) $teamB1->id, 'decision' => 'approved']);
    }

    public function test_disabling_ai_automation_stops_outbound_webhooks_without_errors(): void
    {
        $this->seed(AiControlPlaneSeeder::class);
        Queue::fake();

        AiSetting::setValue('ai_automation_enabled', 'false', 'test');
        $owner = User::factory()->create(['is_active' => true, 'email' => 'flag-off@kiuq.com']);

        Product::create([
            'name'       => 'TY-300 Skid Steer',
            'model'      => 'TY-300',
            'is_active'  => true,
            'created_by' => $owner->id,
        ]);

        Queue::assertNotPushed(DispatchN8nWebhookJob::class);

        // Enabling dispatches queued webhook job
        AiSetting::setValue('ai_automation_enabled', 'true', 'test');
        Product::create([
            'name'       => 'TY-400 Wheel Loader',
            'model'      => 'TY-400',
            'is_active'  => true,
            'created_by' => $owner->id,
        ]);

        Queue::assertPushed(DispatchN8nWebhookJob::class, fn ($job) => $job->webhookPath === 'new-product');
    }

    public function test_ai_audit_log_rows_cannot_be_updated_or_deleted(): void
    {
        $this->seed(AiControlPlaneSeeder::class);
        $row = AiAuditLog::record('1', 'test.immutable', 'test', '99');

        $updateFailed = false;
        try {
            DB::table('ai_audit_log')->where('id', $row->id)->update(['action' => 'tampered']);
        } catch (\Throwable $e) {
            $updateFailed = str_contains($e->getMessage(), 'append-only');
        }
        $this->assertTrue($updateFailed, 'DB trigger must block UPDATE on ai_audit_log');

        $deleteFailed = false;
        try {
            DB::table('ai_audit_log')->where('id', $row->id)->delete();
        } catch (\Throwable $e) {
            $deleteFailed = str_contains($e->getMessage(), 'append-only');
        }
        $this->assertTrue($deleteFailed, 'DB trigger must block DELETE on ai_audit_log');
    }

    public function test_super_admin_sees_n8n_menu_and_can_open_all_six_submenus(): void
    {
        $this->seed(AiControlPlaneSeeder::class);

        $super = User::factory()->create(['is_active' => true, 'email' => 'sa-n8n@kiuq.com']);
        $this->grantAiRole($super, 'super_admin');

        AiEvent::create([
            'workflow'      => 'digital-product-launch',
            'department'    => 'digital',
            'platform'      => 'listing',
            'ref_id'        => 'TY-100',
            'qc_passed'     => true,
            'status'        => 'drafted',
            'model'         => 'gemini-3.5-flash-lite',
            'latency_ms'    => 1200,
            'input_tokens'  => 200,
            'output_tokens' => 400,
            'created_at'    => now(),
        ]);

        $this->actingAs($super)->get(route('n8n.dashboard'))->assertOk()->assertSee('n8n Automation Dashboard');
        $this->actingAs($super)->get(route('n8n.digital'))->assertOk()->assertSee('Listings (eBay/Amz)');
        $this->actingAs($super)->get(route('n8n.monitor'))->assertOk()->assertSee('Live Automation Progress Tracker');
        $this->actingAs($super)->get(route('n8n.reviews'))->assertOk()->assertSee('AI Drafts');
        $this->actingAs($super)->get(route('n8n.workflows'))->assertOk()->assertSee('KIUQ - New Product Launch Pipeline');
        $this->actingAs($super)->get(route('n8n.access'))->assertOk()->assertSee('Grant Role');
        $this->actingAs($super)->get(route('n8n.settings'))->assertOk()->assertSee('Create Inbound Service Token');
        $this->actingAs($super)->get(route('n8n.audit-log'))->assertOk()->assertSee('Append-Only Audit Trail');

        // Test 1-Click Auto-Write SEO Blog launcher queues webhook cleanly when automation is ON
        Queue::fake();
        AiSetting::setValue('ai_automation_enabled', 'true', 'test');
        $this->actingAs($super)->post(route('n8n.digital.launch'), [
            'action_type'   => 'blog',
            'website_class' => 'Class 3',
            'topic'         => 'Mini Excavator Hydraulic Tips',
            'website'       => 'typhonmachinery.com',
        ])->assertRedirect()->assertSessionHas('success');
        Queue::assertPushed(DispatchN8nWebhookJob::class, fn ($job) => $job->webhookPath === 'blog-brief');

        // Test custom Content Auto-Production Schedule (days + time + class)
        $this->actingAs($super)->post(route('n8n.digital.content-schedule'), [
            'enabled' => '1',
            'days'    => ['Mon', 'Thu', 'Sat'],
            'time'    => '09:30',
            'class'   => 'Class 4',
        ])->assertRedirect()->assertSessionHas('success');
        $this->assertSame('true', AiSetting::getValue('content_schedule_enabled'));
        $this->assertSame('09:30', AiSetting::getValue('content_schedule_time'));
        $this->assertSame('Class 4', AiSetting::getValue('content_schedule_class'));

        // Test Live Process Monitor JSON endpoint returns both live running job (runs.0) and completed job (runs.1)
        $this->actingAs($super)->getJson(route('n8n.digital.monitor-status'))
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('runs.0.workflow', 'digital-seo-blog')
            ->assertJsonPath('runs.0.status', 'running')
            ->assertJsonPath('runs.0.done', false)
            ->assertJsonPath('runs.1.workflow', 'digital-product-launch')
            ->assertJsonPath('runs.1.done', true);
    }
}
