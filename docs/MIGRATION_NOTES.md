# Migration Notes — ImpossibleMachinery Automation Upgrade

> Documents every gap, mismatch, or broken assumption discovered during Step 1 repo inspection. Existing working workflows in `All_update/kiuq-n8n/workflows/local/` and `workflows/production/` are preserved intact while upgraded ImpossibleMachinery workflows are introduced cleanly in `All_update/kiuq-n8n/workflows/impossible-machinery/` (and existing Laravel schedules updated safely).

---

## 1. Missing or Broken Patterns Discovered in Existing Repo

### 1.1 Unset Workflow-Level Timezone & Non-19:00 Schedules
- **Observed:** Every legacy workflow JSON (`1-*.json` .. `14-*.json`) sets only `"settings": { "executionOrder": "v1" }` without `"timezone": "Asia/Phnom_Penh"`. Scheduled crons ran at `07:30` daily (Website Auto-Builder) and `08:30` Mondays (SMM Calendar); `routes/console.php` also ran at `07:30` and defaulted content production to `08:00`.
- **Action Taken:**
  - All new/upgraded ImpossibleMachinery workflows explicitly declare `"timezone": "Asia/Phnom_Penh"` in workflow `settings` and pin daily/weekly triggers to `19:00` (`0 19 * * *` daily, `0 19 * * 0` weekly planner).
  - Updated `routes/console.php` and `N8nWorkspaceController.php` default content schedule time to `19:00` `Asia/Phnom_Penh` (keeping existing saved DB overrides respectful unless changed).

### 1.2 Hardcoded Ports (`5678`), Mock URLs (`127.0.0.1:3000`), and Secrets (`local-secret`)
- **Observed:** Legacy local JSONs hardcode `http://localhost:5678/webhook/ai-event`, `http://127.0.0.1:3000/api/tasks`, and `'local-secret'`. Since the local KIUQ n8n instance runs on port `5679` (to avoid colliding with `com.cosmosabyss.n8n` on `5678`), hardcoded `5678` causes `Log AI Event` calls to hit the wrong n8n instance!
- **Action Taken:** All upgraded ImpossibleMachinery workflows read `$env.N8N_BASE_URL` (default `http://localhost:5679`), `$env.IM_API_BASE_URL` (default `http://127.0.0.1:8095`), and `$env.N8N_WEBHOOK_SECRET` (fallback `REPLACE_WITH_WEBHOOK_SECRET`), eliminating hardcoded port/secret drift.
- **Note for Existing Legacy Workflows:** When importing legacy JSONs from `workflows/local/`, update their `Log AI Event` URL from `5678` to `5679` (or set `$env.N8N_BASE_URL`).

### 1.3 Gemini Model Name Drift (`gemini-3.5-flash-lite` vs `gemini-2.5-flash`)
- **Observed:** Legacy workflow JSONs call `https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent`, whereas `.env` specifies `GEMINI_TEXT_MODEL=gemini-2.5-flash`.
- **Action Taken:** Upgraded ImpossibleMachinery workflows parameterize the model via `{{ $env.GEMINI_TEXT_MODEL || 'gemini-2.5-flash' }}` so switching models requires only a single env var change with zero workflow edits.

### 1.4 Missing Idempotency Keys & Dry-Run / Draft-Only Guards
- **Observed:** Re-sending the same webhook payload to legacy `blog-brief`, `smm-calendar`, or `website-builder` creates duplicate Kanban tasks, duplicate drafts, and duplicate AI runs. There was no `dry_run` mode for safe verification.
- **Action Taken:**
  - Every upgraded workflow computes or accepts an `idempotency_key` (SHA-256 of normalized topic/slug/date/channel or caller-supplied key) and checks `ai_events` / Drive / WordPress metadata before writing.
  - Every upgraded workflow supports `"dry_run": true` to run prompt generation + strict schema validation without creating Docs, posting to social channels, publishing to WordPress, or pushing git branches.

### 1.5 Blog Engine Lacked Google Docs/Drive Integration & Contractor Style Contract
- **Observed:** Legacy `5-digital-seo-blog-pipeline.json` returned raw `article_html` + `image_urls` and saved only to `/api/tasks`. It had no Google Drive folder archival, no Google Docs multi-tab batch writing, no contractor-focused ImpossibleMachinery structure (`Key Takeaway:` callouts, bulleted specs, `Conclusion`, `Frequently Asked Questions`), and no 3 product-attached image prompts.
- **Action Taken:**
  - Added dedicated **Google Docs & Drive Blog Writer** sub-workflow (`imWf02GDocsWrite`) supporting both single-doc creation and multi-tab equipment/dated batch docs (via Google Docs REST API v1 `addDocumentTab` / `batchUpdate` with `tabId`) inside Drive archive folders.
  - Built upgraded **ImpossibleMachinery Blog Engine** (`imWf01BlogEngine`) enforcing the exact "Stone Crusher" contractor style + 3 product-attached image prompts validated against `schemas/blog-with-images.schema.json`.

### 1.6 Social Hub Lacked Modular 7-Channel Routing & Ready-to-Post Fallback
- **Observed:** Legacy `6-digital-smm-weekly-calendar.json` listed 7 platforms (Facebook, Instagram, X, Tumblr, YouTube, Pinterest, TikTok) in a prompt only, without API/scheduler dispatch or fallback packaging.
- **Action Taken:**
  - Built **ImpossibleMachinery Social Hub (19:00 ICT)** (`imWf03SocialHub1`) that validates against `schemas/social-fanout.schema.json`, checks per-channel API/scheduler readiness (`IM_SOCIAL_ENABLED_CHANNELS`), routes enabled channels to modular API/scheduler adapters (Meta Graph / Buffer / Metricool / YouTube Data API / Pinterest API), and routes ALL uncovered channels to a formatted **Telegram & Slack "Ready-to-Post" pack** (caption + hashtags + Drive link + image/video prompt).
  - **Explicit Security Policy:** Zero browser-macro, Playwright/Puppeteer social login, or OS-level GUI automation is used anywhere.

### 1.7 Missing Multi-Site Publisher & Repo-Aware Code/Plugin/Landing-Page PR Agent
- **Observed:** No n8n workflows existed for publishing drafts to WordPress REST API (with media upload + featured/inline attachment) or Git-backed custom sites, nor for safely generating WordPress plugins / custom code / 1-page landing pages via PRs.
- **Action Taken:**
  - Built **Multi-Site Publisher** (`imWf04MultiPub01`) with two clean adapters:
    1. **WordPress REST API** — uploads the 3 product images to `/wp-json/wp/v2/media`, replaces inline image placeholders with uploaded media URLs, sets `featured_media`, and creates a **`draft`** post first (`status: "draft"`, or `"future"` only when `allow_schedule: true` and `scheduled_gmt` is explicitly provided).
    2. **Git-Backed / Custom Site Adapter** — dispatches either a signed custom-site webhook or opens a GitHub PR with Markdown/MDX + frontmatter + images.
  - Built **Code / Plugin / Landing-Page Agent** (`imWf05CodeAgent1`) that:
    1. Reads the target repository tree + key existing files first via GitHub Contents/Trees API.
    2. Generates strictly validated output (`schemas/code-plugin-manifest.schema.json`).
    3. Runs static PHP/JS/HTML security & escaping hygiene checks (`ABSPATH` guard, `esc_html`/`esc_attr`/`esc_url`/`wp_kses_post`, nonce verification, blocks `eval`/`exec`/`shell_exec`/`unserialize`/`<script>` injection).
    4. Commits files onto a new `feat/ai-<slug>-<YYYYMMDD>` branch and opens a Pull Request with a mandatory human review checklist.
    5. Hard-enforces `auto_activate: false` — **never** activates plugins on production.

### 1.8 Missing Weekly Content & Production Planner
- **Observed:** No workflow read recent slugs/Docs + product catalog to propose deduplicated weekly topics, angles, and photo/video shot lists.
- **Action Taken:** Built **Weekly Content & Production Planner** (`imWf06WkPlanner1`) pinned to Sunday `19:00 Asia/Phnom_Penh` (`0 19 * * 0`) + manual webhook trigger.

### 1.9 Missing `Database\Seeders\AiControlPlaneSeeder` (Pre-Existing)
- **Observed:** `tests/Feature/N8nAiAutomationTest.php` calls `$this->seed(AiControlPlaneSeeder::class)`, which was omitted when this standalone repo was extracted from `dgt-system` (the pre-seeded `database/database.sqlite` is used instead).
- **Action Taken:** Documented here without modifying existing test architecture; all n8n workflow JSONs and JSON Schemas are validated via standalone verification scripts documented in `docs/SETUP_AND_VERIFICATION.md`.

---

## 2. Non-Destructive Preservation Guarantee

- Legacy workflows in `All_update/kiuq-n8n/workflows/local/` and `All_update/kiuq-n8n/workflows/production/` were **not deleted**.
- Existing Laravel Digital AI Hub routes, `AiWebsiteBuilderService`, and SQLite data remain fully functional.
- All new ImpossibleMachinery workflows live cleanly in `All_update/kiuq-n8n/workflows/impossible-machinery/` with placeholder credential IDs and env vars so they can be imported side-by-side and dry-run tested before switching production traffic.
