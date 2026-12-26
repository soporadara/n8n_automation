# Repository Context — ImpossibleMachinery / KIUQ n8n Automation

> Generated from full codebase scan before applying the ImpossibleMachinery automation upgrade.

---

## 1. System Architecture

| Layer | Location / Runtime | Role |
|---|---|---|
| **Laravel Control Plane** | Root (`/`, port `8095` local, `APP_URL=http://127.0.0.1:8095`) | Auth, RBAC (`ai_roles`, `ai_permissions`), Digital AI Hub (`/n8n/digital`), Live Monitor (`/n8n/monitor`), Review Queue (`/n8n/reviews`), Embedded n8n Studio (`/n8n/workflows`), Website Factory (`AiWebsiteBuilderService` + `AgyCliService`), Audit Log (`ai_audit_log` append-only). |
| **Database (App)** | `database/database.sqlite` (SQLite portable) + `database/n8n_automation.sql` | Stores users, `ai_events`, `ai_drafts`, `ai_reviews`, `ai_settings`, `ai_service_tokens`, `ai_audit_log`, boards/cards, products. |
| **n8n Workflows Engine** | `All_update/kiuq-n8n/` (local KIUQ instance on `http://localhost:5679`; Docker compose defaults to `5678`) | Executes AI workflows, scheduled jobs, webhooks, and Postgres `kiuq_control` event logging. |
| **Control DB (n8n)** | PostgreSQL 16/18 (`kiuq_control` + `n8n` databases; `All_update/kiuq-n8n/db/schema.sql`) | RBAC views (`v_user_permissions`, `v_cross_reviewers`), `ai_events`, `ai_reviews`, `v_ai_daily`, immutable `audit_log`. |
| **Local Mock API** | `All_update/kiuq-n8n/mock/server.js` (`http://127.0.0.1:3000`) | Local stub for `/api/products`, `/api/tasks`, `/alert`, logging full JSON outputs to `.runtime/outputs.jsonl`. |

---

## 2. Naming Conventions

### Workflows (`All_update/kiuq-n8n/workflows/`)
- **Directory structure:**
  - `workflows/local/` — local dev JSONs (`1-*.json` through `14-*.json`), targeting `127.0.0.1:3000` and `local-secret`.
  - `workflows/production/` — production JSONs with `YOUR-*` placeholders and `CHANGE_ME_SECRET`.
  - `workflows/.originals/` — unmodified backups of original workflows 1–4.
  - `workflows/impossible-machinery/` *(added in upgrade)* — upgraded, parameterized ImpossibleMachinery workflows with explicit `Asia/Phnom_Penh` timezone, placeholder credentials, idempotency keys, and dry-run/draft-only safety guards.
- **Workflow IDs:** 16-char alphanumeric (e.g., `kiuqWf05SeoBlog1`, `kiuqWf06SmmCal01`, `kiuqWf08WebQc001`, `kiuqWf13WebBld01`). New ImpossibleMachinery workflows follow `imWf<NN><ShortName>` (e.g., `imWf01BlogEngine`, `imWf02GDocsWrite`, `imWf03SocialHub1`, `imWf04MultiPub01`, `imWf05CodeAgent1`, `imWf06WkPlanner1`).
- **Webhook IDs:** `kiuq-wh-<slug>-<NNNN>` (new workflows use `im-wh-<slug>-<NNNN>`).
- **Workflow Display Names:** Legacy `KIUQ - Digital: <Title>`; upgraded `ImpossibleMachinery - <Domain>: <Title>`.
- **Database Tables:** Control-plane tables in Laravel use `ai_*` prefix; Postgres `kiuq_control` uses unprefixed `roles`, `permissions`, `ai_events`, `ai_reviews`, `audit_log`, `v_cross_reviewers`, `v_ai_daily`.

---

## 3. Existing Credentials & Auth Patterns

| Credential / Secret | Type | Current ID / Env Var | Usage |
|---|---|---|---|
| **Gemini API** | `httpHeaderAuth` (`x-goog-api-key`) | n8n cred `kiuq-gemini-cred` (`Gemini API`); Laravel `.env` `GEMINI_API_KEY` | Calls Gemini REST `generateContent` with `responseMimeType: "application/json"`. |
| **KIUQ Control DB** | `postgres` | n8n cred `kiuq-pg-cred` (`KIUQ Control DB`); `DB_USER` / `DB_PASSWORD` | Inserts into `ai_events`, queries `v_cross_reviewers`. |
| **Outbound Webhook Auth** | Header `x-webhook-secret` | Laravel `N8N_WEBHOOK_SECRET` (local: `local-secret`, prod: `CHANGE_ME_SECRET`) | Checked at the start of every webhook Code node (`headers['x-webhook-secret']`). |
| **Inbound Laravel API Token** | `Authorization: Bearer <token>` | Hashed SHA-256 in `ai_service_tokens` (`VerifyN8nServiceToken`) | Scopes: `products:read`, `tasks:write`, `events:write`. |
| **Google OAuth / Service Account** | OAuth2 / Service Account | `config/services.php`: `GOOGLE_SERVICE_ACCOUNT_PATH`, `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI` | Existing Laravel Google OAuth config (`allowed_domains: ['kiuq.com', 'kiuq']`); **not yet wired into n8n workflows**. |
| **Telegram** | Bot Token | `config/services.php`: `TELEGRAM_BOT_TOKEN`, `TELEGRAM_BOT_USERNAME=dgtsystem_bot`, `TELEGRAM_WEBHOOK_SECRET` | Defined in Laravel config; **not yet wired into n8n workflows**. |
| **Slack** | Bot OAuth / Webhook | `config/services.php`: `SLACK_BOT_USER_OAUTH_TOKEN`, `SLACK_BOT_USER_DEFAULT_CHANNEL`; `config/logging.php`: `LOG_SLACK_WEBHOOK_URL` | Defined in Laravel config; **not yet wired into n8n workflows**. |

---

## 4. Existing Webhooks & API Endpoints

### Active n8n Webhooks (Digital Media — CRM Removed)
| Workflow | ID | Webhook Path | Status |
|---|---|---|---|
| New Product Launch Pipeline | `1B8bBJT64i0SIJkD` | `POST /webhook/new-product` | Active |
| Event Logger & Alerts (Internal) | `92t6ZBpmMnqDUBkB` | `POST /webhook/ai-event` | Active (called by all workflows) |
| Content & SEO Blog Pipeline | `kiuqWf05SeoBlog1` | `POST /webhook/blog-brief` | Active (upgraded in Step 3) |
| SMM Weekly Social Calendar | `kiuqWf06SmmCal01` | `POST /webhook/smm-calendar` | Active (upgraded in Step 2) |
| Graphic & Video Creative Brief | `kiuqWf07Creatv01` | `POST /webhook/creative-brief` | Active |
| Website & Ecwid QC Checker | `kiuqWf08WebQc001` | `POST /webhook/website-qc` | Active |
| Cross-Squad QC Router | `kiuqWf09CrossQc1` | `POST /webhook/cross-qc` | Active |
| Marketplace Listing Optimizer | `kiuqWf10OptList1` | `POST /webhook/optimize-listing` | Active |
| Website Auto-Builder & Ecwid Clean-URL | `kiuqWf13WebBld01` | `POST /webhook/website-builder` | Active |

*(Legacy CRM & digest workflows `2`, `4`, `11`, `12`, `14` were removed from the active n8n runtime and Laravel UI; original JSONs remain archived in `workflows/local/`, `workflows/production/`, and `.removed_backup/`.)*

### Laravel Inbound API (`routes/api.php`)
- `GET /api/products?model=...` (`products:read`)
- `POST /api/tasks` (`tasks:write`)
- `POST /api/n8n/events` (`events:write`)

### Laravel Web Routes (`routes/web.php`)
- `/n8n` (Dashboard), `/n8n/digital` (Digital AI Hub + `POST /launch`, `POST /content-schedule`, `GET /monitor-status`), `/n8n/monitor` (Live Monitor), `/n8n/reviews` (Review Queue + `POST /{draft}/decide`), `/n8n/drafts/{draft}/doc` & `/docx`, `/n8n/workflows`, `/n8n/access`, `/n8n/settings`, `/n8n/audit-log`.

---

## 5. Timezone Configuration Audit

| Component | Current Setting | Notes |
|---|---|---|
| Docker Compose (`local` & `deploy`) | `GENERIC_TIMEZONE=Asia/Phnom_Penh`, `TZ=Asia/Phnom_Penh` | Correct container TZ. |
| Laravel Scheduler (`routes/console.php`) | `->timezone('Asia/Phnom_Penh')` | Previously ran Website Factory at `07:30` and Content Schedule default `08:00`; upgraded to `19:00` (7:00 PM Cambodia time). |
| Legacy n8n Workflow JSONs | `settings.timezone` **UNSET** (`{"executionOrder": "v1"}`) | Relied solely on host env; crons were `30 7 * * *` (07:30) and `30 8 * * 1` (Mon 08:30). All upgraded workflows explicitly set `"timezone": "Asia/Phnom_Penh"` and pin schedules to `19:00` (`0 19 * * *` / weekly `0 19 * * 0`). |

---

## 6. Drive, Docs & Sheet IDs Found in Repo

| Resource | Existing Config Key | Existing Value / Status |
|---|---|---|
| **Staff KPI Drive Folder** | `GOOGLE_KPI_DRIVE_FOLDER_ID` (`config/services.php:66`) | `0ABMMrlO8u4DgUk9PVA` (*Staffs KPI @ KiuQ.com*) — **HR/KPI only; DO NOT reuse for ImpossibleMachinery blogs/assets.** |
| **Blogs Google Sheet Apps Script** | `GOOGLE_BLOGS_APPS_SCRIPT_URL`, `GOOGLE_BLOGS_API_SECRET` (`config/services.php:55-59`) | Env placeholders only (no hardcoded Sheet ID). |
| **ImpossibleMachinery Blogs Drive Root** | `IM_DRIVE_BLOGS_FOLDER_ID` *(new)* | Placeholder `REPLACE_WITH_DRIVE_BLOGS_FOLDER_ID` (must be configured before live run). |
| **ImpossibleMachinery Social Assets Drive Root** | `IM_DRIVE_SOCIAL_FOLDER_ID` *(new)* | Placeholder `REPLACE_WITH_DRIVE_SOCIAL_FOLDER_ID`. |
| **ImpossibleMachinery Content Index Sheet** | `IM_CONTENT_INDEX_SHEET_ID` *(new, optional)* | Placeholder `REPLACE_WITH_CONTENT_INDEX_SHEET_ID` (used by Weekly Planner & idempotency check). |
| **Ecwid Store ID** | `AiWebsiteBuilderService` / `13-digital-website-auto-builder.json` | `80100025` (existing default store ID). |
| **Image Host Base** | `5-digital-seo-blog-pipeline.json` | `https://lightcyan-weasel-711536.hostingersite.com/storage/` (configurable via `IM_MEDIA_BASE_URL`). |
