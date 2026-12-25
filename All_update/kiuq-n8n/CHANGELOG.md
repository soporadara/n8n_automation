# Changelog — `All_update/kiuq-n8n`

All modifications made during localhost verification and integration are tracked here. Original workflow files are preserved unmodified in `workflows/.originals/`.

## 2026-12-14 — Phase 1 (Localhost Bring-Up)

1. **Created `.env.local`** (from `.env.local.example`)
   - Generated a cryptographically random 64-hex `N8N_ENCRYPTION_KEY` (permissions `0600`, not committed or printed).
2. **Added `mock/package.json` (`{"type": "commonjs"}`)**
   - **Why:** Parent repo `dgt-system/package.json` sets `"type": "module"`, which caused `node mock/server.js` to fail natively with `ReferenceError: require is not defined in ES module scope`. Adding `mock/package.json` fixes native Node execution without modifying `mock/server.js` or breaking Docker.
3. **Backed up original workflows to `workflows/.originals/`**
   - Preserved original `workflows/local/` and `workflows/production/` before any edits.
4. **Switched AI nodes in `workflows/local/` and `workflows/production/` from Claude to Gemini (`gemini-3.5-flash-lite`)**
   - **Why:** User does not have an Anthropic key yet; verified `gemini-3.5-flash-lite` via `https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent` with `httpHeaderAuth` (`x-goog-api-key`) and `generationConfig.responseMimeType = "application/json"`.
   - Also added real `latency_ms` timing (`Date.now() - startedAt`) and Gemini token usage (`usageMetadata.promptTokenCount` / `candidatesTokenCount`) to `Log AI Event` in workflows 1 & 2.
5. **Added `webhookId` to all 3 webhook nodes in `workflows/local/` and `workflows/production/`**
   - **Why:** Original workflow JSONs omitted `webhookId` on `n8n-nodes-base.webhook` (v2), causing n8n 1.123.105 to register paths as `<workflowId>/<nodeName>/<path>` instead of `/webhook/new-product`, `/webhook/inbox-message`, and `/webhook/ai-event` (returning 404). Adding `webhookId` fixed live webhook registration cleanly.
6. **Updated local mock API URL in `workflows/local/`**
   - Replaced Docker hostname `http://mock:3000` with `http://127.0.0.1:3000` so native localhost n8n reaches the local mock server directly. (Docker `deploy/` and `workflows/production/` remain unaffected.)
7. **Verified PostgreSQL `kiuq_control` schema & seed**
   - Executed `db/schema.sql` and `db/seed_people.sql` against PostgreSQL 18.4 with `ON_ERROR_STOP=1`: 0 SQL errors; 9 tables, 3 views, 13 roles, 16 permissions, 35 staff, 58 user_roles, 98 cross-review pairs created; confirmed `audit_log` trigger blocks both `UPDATE` and `DELETE` (`audit_log is append-only`).
8. **Imported encrypted credentials + all 4 local workflows & verified end-to-end (`tests/run-tests.sh`)**
   - `new-product` (`TY-100 (sample)`): passed QC (`qc_passed=t`), created 4 kanban tasks (`Graphic`, `Video`, `Listing`, `Content`), logged `ai_events` row (`1582 ms`, `196/398` tokens).
   - `inbox-normal` (`MSG-1001`): fetched product, saved draft via `/api/messages/MSG-1001/draft`, logged `ai_events` row (`1292 ms`).
   - `inbox-complaint` (`MSG-1002`): escalated via `/api/messages/MSG-1002/escalate`, logged `ai_events` row (`1182 ms`), and fired `/alert` (`status=escalated urgency=high`).
