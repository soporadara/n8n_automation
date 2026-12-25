# Implementation prompt (paste into Claude Code, Cursor, or give to your developer)

Replace the [BRACKETS] first. Open the prompt inside the repository of your existing system.

---

You are a senior full-stack engineer. Integrate an n8n automation layer into our EXISTING company system without rewriting it.

## Context
KIUQ.COM CO., LTD sells heavy equipment (mini excavators, skid steers, wheel loaders, forklifts) on eBay, Walmart, Amazon and our own websites (Ecwid checkout). Two departments: Digital Media (graphic, video, content, listings, websites, SMM, QC) and CRM (call centres, eBay platform team, logistics). Our system already has: [LIST: product data hub, CRM/inbox, kanban board, user login. Stack: e.g. Laravel / Node / Django + MySQL/Postgres].

## Already built (in ./kiuq-n8n)
- docker-compose.local.yml (n8n + Postgres + mock API), db/schema.sql (roles, permissions, role_permissions, user_roles, service_tokens, ai_events, ai_reviews, append-only audit_log, views v_user_permissions and v_ai_daily), db/seed_people.sql (staff + roles from our org chart).
- n8n workflows (workflows/production): 1 new-product-launch, 2 crm-inbox-ai-draft-reply, 3 ai-monitor-event-logger, 4 ai-monitor-daily-report.
- n8n webhooks: POST /webhook/new-product, /webhook/inbox-message, /webhook/ai-event. All require header `x-webhook-secret`.

## First: inspect and report (do not code yet)
1. Read our codebase. Summarise: framework, auth/session method, user + role tables, how kanban tasks, CRM messages and products are stored, existing APIs.
2. Propose a short integration plan and list any assumption you need confirmed. Wait for my OK.

## Then implement, in this order, with tests for each
1. **Permission layer.** Map our users to `user_roles.user_id`. Add middleware/helper `can(user, permission)` using `v_user_permissions`. Protect every approve/send/publish/admin route. Deny by default.
2. **Outbound triggers to n8n.** On product created -> POST /webhook/new-product (fields: model, category, specs, images). On CRM message received -> POST /webhook/inbox-message (message_id, platform, customer_name, message, product_model, order_id). Send `x-webhook-secret` from an env var, retry 3x with backoff, never block the user's request (use a queue/background job).
3. **Inbound endpoints that n8n calls** (authenticate with a service token, store only its hash in `service_tokens`):
   - GET /api/products?model=  -> product JSON
   - POST /api/tasks           -> create kanban task from {title, team, role, due, notes, draft?}
   - POST /api/messages/{id}/draft     -> save AI draft on the message (status "ai_draft", NOT sent)
   - POST /api/messages/{id}/escalate  -> flag for supervisor with reasons
4. **Review UI.** On a message with an AI draft: Approve & send / Edit & send / Reject (reason). Each action writes `ai_reviews` and `audit_log`. Same for listing drafts on the task. Enforce `crm.reply.approve`, `digital.listing.approve`. A user must never approve their own work (use v_cross_reviewers for digital QC).
5. **Super admin screens** (permission admin.users.manage / admin.*): users, role assignment with optional expiry, service tokens (create/revoke), AI settings, audit log viewer (admin.audit.read). Every change -> audit_log.
6. **Dashboards.** CRM supervisor and Digital supervisor pages reading v_ai_daily and ai_events (last 7/30 days, escalations, QC failures, approval rate, latency, tokens). Super admin sees both.

## Rules
- AI output is never sent to a customer or published to a marketplace without a human approval in this version.
- No secrets in code or git; use env vars. Validate and sanitize all webhook input. Parameterised SQL only. Rate-limit the inbound API.
- Keep changes small, reversible and behind a feature flag `AI_AUTOMATION_ENABLED`.
- Provide: migration files, tests, a README section, and a rollback plan.
- Ask before changing existing tables or behaviour.

## Acceptance tests
- A crm_agent cannot open admin pages or approve listings (403) and every denial is logged.
- Complaint message -> escalated to supervisor; normal message -> draft only.
- New product -> 4 kanban tasks, or one QC-FIX task if checks fail.
- Disabling AI_AUTOMATION_ENABLED stops all outbound calls with no errors in the UI.
- audit_log rows cannot be updated or deleted.
