# KIUQ `dgt-system` ↔ `n8n` Integration Plan (Phase 2)

> **Status:** Draft awaiting approval before Phase 3 implementation.
> **Branch for Phase 3:** `feature/ai-automation`
> **Core Principle:** **AI drafts, humans approve, everything is logged.** Deny by default. Zero destructive changes to existing `dgt-system` tables.

---

## 1. Dedicated `n8n` Menu & Sub-Menus Inside `dgt-system`

Per your request, all n8n automation screens will live **directly inside `dgt-system`** under a new top-level collapsible sidebar menu named **`n8n`** (`resources/views/layouts/app.blade.php`), strictly permission-gated via `can($user, $permission)` (users with no n8n permissions will not see the menu at all):

| Menu / Sub-Menu | Route | Required Permission(s) | Purpose |
|---|---|---|---|
| **n8n** *(Main Group)* | — | Any `n8n` / AI permission | Collapsible sidebar section with live pending-review badge |
| ↳ **Dashboard** | `/n8n` | `crm.stats.view` or `digital.stats.view` or `admin.*` | CRM & Digital Supervisor dashboards (`v_ai_daily` + `ai_events`, 7/30-day charts, escalations, QC fail rate, approval rate, latency, tokens). Super Admin & Auditor see both; CRM Supervisor sees CRM; Digital Supervisor sees Digital. |
| ↳ **AI Drafts & Reviews** | `/n8n/reviews` | `crm.ai.view` or `digital.ai.view` or `qc.review` | Review queue for AI-drafted CRM replies & Digital listing drafts: **Approve & Save/Send**, **Edit & Approve**, **Reject (with reason)**. Writes `ai_reviews` + `audit_log`. Enforces **maker ≠ checker** (`v_cross_reviewers`, nobody can approve their own work). |
| ↳ **Workflows** | `/n8n/workflows` | `admin.ai.configure` or `super_admin` | Embedded/linked n8n Studio viewer + live health status of all 4 workflows + manual test-trigger panel (respecting `AI_AUTOMATION_ENABLED`). |
| ↳ **Access & Roles** | `/n8n/access` | `admin.users.manage` | Assign/revoke n8n control-plane roles (`super_admin`, `user_admin`, `ai_ops`, `crm_supervisor`, `crm_agent`, `digital_supervisor`, `listing_specialist`, `content_writer`, `graphic_video`, `website_builder`, `smm`, `qc_lead`, `auditor`) with optional `expires_at` and staff team/squad mapping (`Production A` / `Production B`). |
| ↳ **Tokens & Settings** | `/n8n/settings` | `admin.tokens.manage` or `admin.ai.configure` | Create/revoke hashed `service_tokens` (one-time plaintext reveal on creation), toggle `AI_AUTOMATION_ENABLED`, configure n8n base URL, webhook secret reference, target Kanban board/list, and AI model/rules. |
| ↳ **Audit Log** | `/n8n/audit-log` | `admin.audit.read` | Read-only filterable viewer for append-only `audit_log` (actor, role, action, resource, IP, JSON detail, timestamp). |

---

## 2. User ID Mapping (`dgt-system.users` ↔ `user_roles` & `staff`)

- **Canonical Key:** Every row in `ai_user_roles.user_id` and `ai_staff.user_id` stores **`(string) $user->id`** (Laravel `users.id` as string, matching `text` in `schema.sql`), **never** mutable email/name strings.
- **Seed & Auto-Link Strategy:**
  - Add a `staff_key` column (e.g. `somalika`, `sopordara`, `kim`, `chhay`, `voucky`, `samnang`, `heang`, `sreypich`, `sor`, `sarak`, `pich`, `kanha`, `sokha`, `seyhak`, `dennis`, `hl`, `melvin`, `manuth`, etc.) on `ai_staff` so the seeder matches existing `dgt-system` users by `username` / `email` and links their numeric `users.id`.
  - Existing `super-admin` users in `dgt-system` (e.g. `#1 Super Administrator`) are automatically seeded with `super_admin` in the control plane so you are never locked out.
  - **Compatibility with existing Spatie roles:** We do **not** alter `dgt-system`'s existing Spatie `roles` / `permissions` tables. The new permission helper `AiPermissionService::can(User $user, string $permission): bool` queries `v_ai_user_permissions` (or `kiuq_control.v_user_permissions` when Postgres control DB is configured), **denies by default**, and logs every `403` denial to `audit_log`.

---

## 3. Mapping Existing Tables & Endpoints to n8n Calls

### A. Outbound Triggers (`dgt-system` → n8n)
All outbound calls run via a queued Laravel Job (`DispatchN8nWebhookJob`, `tries = 3`, exponential backoff `[10s, 30s, 90s]`, `timeout = 15s`, header `x-webhook-secret` from `config('services.n8n.webhook_secret')`). When `AI_AUTOMATION_ENABLED=false`, the job short-circuits silently with zero UI errors.

| Event in `dgt-system` | Source Model / Hook | n8n Webhook | Payload Fields |
|---|---|---|---|
| **New Product Created** | `Product::created` observer (or explicit trigger button) | `POST /webhook/new-product` | `product_id`, `model` (`$product->model ?: $product->name`), `category` (`$product->category_name`), `specs` (structured array from `brand`, `year`, `condition`, `price`, `currency`, `description`), `images` (`[$product->image_url]`) |
| **New CRM Inbox Message** | `WebsiteInquiry::created` & `EmailMessage::created` observers | `POST /webhook/inbox-message` | `message_id` (namespaced e.g. `inq-123` or `email-456`), `platform` (`website` / `email` / `ebay`), `customer_name`, `message`, `product_model`, `order_id` |

### B. Inbound Endpoints (`n8n` → `dgt-system`)
All inbound endpoints live under `/api/n8n/*` (and aliased at `/api/products`, `/api/tasks`, `/api/messages/{id}/draft`, `/api/messages/{id}/escalate` to match `IMPLEMENTATION_PROMPT.md` & `workflows/production/*.json`), protected by:
1. `VerifyN8nServiceToken` middleware — validates `Authorization: Bearer <token>` against SHA-256 `token_hash` in `ai_service_tokens` (`revoked = false`) and checks required scope (`products:read`, `tasks:write`, `messages:write`).
2. Rate limiting (`throttle:120,1`).
3. Strict Laravel FormRequest validation + HTML/input sanitization.

| Endpoint | Scope | Action in `dgt-system` (No Existing Table Altered) |
|---|---|---|
| `GET /api/products?model=` | `products:read` | Queries existing `products` table by `model` / `sku` / `name` (parameterised Eloquent query) and returns clean JSON `{id, model, sku, category, brand, year, condition, price, currency, specs, images, shipping}`. |
| `POST /api/tasks` | `tasks:write` | Creates a real Kanban `Card` in the configured Digital Media `Board` + `BoardList` (stored in `ai_settings`, defaulting to the active Digital planning board's first list), sets `title`, `description` (notes), `due_at`/`deadline` (`due`), `label` (`role`), and if `draft` is present creates a linked `ai_drafts` record (`draft_type = 'listing'`, `status = 'ai_draft'`) for human approval! |
| `POST /api/messages/{id}/draft` | `messages:write` | Creates/updates an `ai_drafts` record (`draft_type = 'crm_reply'`, `source_ref = $id`, `status = 'ai_draft'`, **never auto-sent**) + writes `audit_log`. |
| `POST /api/messages/{id}/escalate` | `messages:write` | Creates/updates an `ai_drafts` record (`status = 'escalated'`, `urgency`, `sentiment`, `escalation_reasons`, `draft_reply`) + notifies CRM supervisors in-app + writes `audit_log`. |

---

## 4. Exact Migrations to Add (Zero Changes to Existing Tables)

All new tables use the `ai_` prefix (cleanly isolated from existing `dgt-system` tables) and support **MySQL, SQLite, and PostgreSQL**, with optional live read/write sync to PostgreSQL `kiuq_control` via `N8N_CONTROL_DB_CONNECTION`:

1. `2026_12_15_100000_create_ai_rbac_and_staff_tables.php`:
   - `ai_roles` (`id`, `name` unique, `department`, `description`)
   - `ai_permissions` (`id`, `code` unique, `description`)
   - `ai_role_permissions` (`role_id`, `permission_id`)
   - `ai_user_roles` (`user_id`, `role_id`, `granted_by`, `granted_at`, `expires_at`)
   - `ai_staff` (`user_id` PK, `staff_key` unique, `display_name`, `department`, `team`, `squad`, `reports_to`, `platform_owner` JSON, `skills` JSON)
   - `ai_service_tokens` (`id`, `name` unique, `token_hash`, `scopes` JSON, `revoked`, `last_used_at`, `created_by`, `created_at`)
   - Views: `v_ai_user_permissions`, `v_ai_cross_reviewers` (SQLite/MySQL/Postgres compatible)
2. `2026_12_15_100100_create_ai_monitoring_drafts_and_audit_tables.php`:
   - `ai_events` (same columns & indexes as `All_update/kiuq-n8n/db/schema.sql`)
   - `ai_reviews` (`id`, `event_id` nullable FK, `draft_id` nullable FK, `reviewer_id`, `decision` `approved|edited|rejected`, `reason`, `reviewed_at`)
   - `ai_drafts` (`id`, `draft_type` `crm_reply|listing`, `department` `crm|digital`, `platform`, `source_type`, `source_ref`, `card_id` nullable, `ai_event_id` nullable, `author_user_id` nullable, `status` `ai_draft|escalated|approved|edited_approved|rejected`, `category`, `sentiment`, `urgency`, `needs_human`, `reasons`, `payload` JSON, `final_content` longText, `reviewed_by`, `reviewed_at`, timestamps)
   - `ai_audit_log` (append-only: `id`, `created_at`, `actor_id`, `actor_role`, `action`, `resource`, `resource_id`, `ip`, `detail` JSON) + **DB triggers** (`ai_audit_log_no_update`, `ai_audit_log_no_delete`) raising an error on any `UPDATE` or `DELETE`!
   - `ai_settings` (`key` PK, `value` text, `updated_by`, `updated_at`)
   - View: `v_ai_daily` (fixing the double-count edge case by aggregating reviews in a subquery)

---

## 5. Feature Flag & Rollback Plan

### Feature Flag
- `.env`: `AI_AUTOMATION_ENABLED=false` (default safe OFF until configured)
- Additional env vars (no secrets in git):
  - `N8N_BASE_URL=http://localhost:5678`
  - `N8N_WEBHOOK_SECRET=`
  - `N8N_EDITOR_URL=http://localhost:5678` (for Super Admin Workflows screen)
  - `N8N_CONTROL_DB_CONNECTION=` (optional `pgsql` connection name if pointing directly to remote `kiuq_control`)

### Rollback Plan (Zero Data Loss, 100% Reversible)
1. **Instant Kill Switch (<5s):** Set `AI_AUTOMATION_ENABLED=false` in `.env` (or toggle OFF in **n8n → Tokens & Settings**). All outbound triggers stop immediately with zero UI errors.
2. **Revoke Inbound Access (<5s):** Revoke active service tokens in **n8n → Tokens & Settings** (all inbound `/api/*` calls return `401`).
3. **Full Code Rollback:** Since Phase 3 runs on git branch `feature/ai-automation` and touches zero existing table schemas, reverting is simply `git checkout main` + `php artisan migrate:rollback --step=2` (if desired).

---

## 6. Assumptions to Confirm Before Phase 3

1. **Kanban Target Board for New Product Tasks (`POST /api/tasks`):** Should new product tasks land on a configurable board chosen in **n8n → Tokens & Settings** (defaulting to the most recent active Digital Media planning board)?
2. **n8n Studio View (`/n8n/workflows`):** On localhost/VPS, should the **Workflows** sub-menu show live workflow status + quick test triggers + an "Open n8n Editor" button (and optional iframe when allowed by `X-Frame-Options`)?
3. **Existing Uncommitted Changes on `main`:** Your `dgt-system` repo currently has uncommitted edits from our recent work (Sheets, Private Board Complete, Reports). Before creating branch `feature/ai-automation`, should I branch directly from your current working state (preserving all your recent fixes) or commit them to `main` first?
