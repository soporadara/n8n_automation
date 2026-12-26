# ImpossibleMachinery — Setup & Verification Checklist

> **Safety Defaults:** Every workflow defaults to `Asia/Phnom_Penh` (`19:00` UTC+7), supports `"dry_run": true`, publishes to WordPress as **`draft`** first, opens Git changes only on **`feat/ai-*`** Draft PRs (`auto_activate_plugin: false`), and routes uncovered social channels to a **Telegram/Slack Ready-to-Post pack** (never browser macros or OS-login automation).

---

## 1. Import Workflows & Bind Credentials

Import all 6 workflow JSONs from `All_update/kiuq-n8n/workflows/impossible-machinery/` into n8n (`http://localhost:5679` local or production n8n):

| Workflow File | ID | Webhook / Schedule |
|---|---|---|
| `im-01-blog-engine-docs-drive.json` | `imWf01BlogEngine` | `POST /webhook/im-blog-generate` · Daily `19:00` ICT |
| `im-02-google-docs-drive-writer.json` | `imWf02GDocsWrite` | `POST /webhook/im-gdocs-write` (sub-workflow) |
| `im-03-social-hub-1900-ict.json` | `imWf03SocialHub1` | `POST /webhook/im-social-hub` · Daily `19:00` ICT |
| `im-04-multi-site-publisher.json` | `imWf04MultiPub01` | `POST /webhook/im-publish-site` |
| `im-05-code-plugin-landing-agent.json` | `imWf05CodeAgent1` | `POST /webhook/im-code-agent` |
| `im-06-weekly-content-production-planner.json` | `imWf06WkPlanner1` | `POST /webhook/im-weekly-planner` · Sun `19:00` ICT |

### Replace Placeholder Credentials in n8n
- [ ] `REPLACE_GEMINI_CRED_ID` → Header Auth (`x-goog-api-key`) for Gemini API
- [ ] `REPLACE_LARAVEL_TOKEN_CRED_ID` → Header Auth (`Authorization: Bearer <token>`) for Laravel `/api/products` & `/api/tasks`
- [ ] `REPLACE_GDRIVE_CRED_ID` → Google Drive OAuth2 (`drive.file` + `drive.readonly` scopes)
- [ ] `REPLACE_GDOCS_CRED_ID` → Google Docs OAuth2 (`documents` scope)
- [ ] `REPLACE_WP_APP_CRED_ID` → HTTP Basic Auth (WordPress username + Application Password)
- [ ] `REPLACE_GITHUB_CRED_ID` → Header Auth (`Authorization: Bearer <fine-grained-PAT>` with `contents:write` + `pull_requests:write`, **no admin/push-to-main**)
- [ ] `REPLACE_SOCIAL_SCHEDULER_CRED_ID` *(optional)* → Header Auth for Buffer/Metricool or channel API; leave `IM_SOCIAL_ENABLED_CHANNELS=` empty to keep all 7 channels in Ready-to-Post pack mode until APIs are ready.

### Required Environment Variables (n8n host)
- [ ] `TZ=Asia/Phnom_Penh` and `GENERIC_TIMEZONE=Asia/Phnom_Penh`
- [ ] `N8N_BASE_URL=http://localhost:5679` (or production HTTPS URL)
- [ ] `N8N_WEBHOOK_SECRET=<strong-secret>`
- [ ] `GEMINI_TEXT_MODEL=gemini-2.5-flash`
- [ ] `IM_DRIVE_BLOGS_FOLDER_ID=<dedicated-ImpossibleMachinery-blogs-folder-id>` *(do NOT reuse KPI folder `0ABMMrlO8u4DgUk9PVA`)*
- [ ] `IM_DRIVE_SOCIAL_FOLDER_ID=<dedicated-social-assets-folder-id>`
- [ ] `TELEGRAM_BOT_TOKEN` + `IM_TELEGRAM_SOCIAL_CHAT_ID` and/or `IM_SLACK_SOCIAL_WEBHOOK_URL`

---

## 2. Step A — Dry-Run Verification (`dry_run: true`, Zero External Writes)

Run each webhook with `"dry_run": true` first and inspect the n8n execution output:

```bash
export N8N_URL="http://localhost:5679"
export WH_SECRET="local-secret"

# 1) Blog Engine dry-run (verifies Stone Crusher contractor structure + 3 image prompts)
curl -s -X POST "$N8N_URL/webhook/im-blog-generate" \
  -H "x-webhook-secret: $WH_SECRET" -H "content-type: application/json" \
  -d '{
    "dry_run": true,
    "idempotency_key": "im-dryrun-stone-crusher-20261226",
    "topic": "What Contractors Should Know Before Buying a Stone Crusher",
    "product_sku": "IM-SC400",
    "product_name": "ImpossibleMachinery IM-SC400 Portable Jaw Crusher",
    "equipment_category": "Stone Crusher"
  }' | jq '{qc_passed, qc_issues, seo_title: .blog.seo_title, image_slots: [.blog.images[].slot]}'

# 2) Social Hub dry-run (verifies 19:00 +07:00, all 7 channels, zero browser macros)
curl -s -X POST "$N8N_URL/webhook/im-social-hub" \
  -H "x-webhook-secret: $WH_SECRET" -H "content-type: application/json" \
  -d '{
    "dry_run": true,
    "idempotency_key": "im-dryrun-social-20261226",
    "source_blog_slug": "what-contractors-should-know-before-buying-a-stone-crusher",
    "product_sku": "IM-SC400"
  }' | jq '{tz: .fanout.timezone, time: .fanout.scheduled_at_iso, policy: .fanout.automation_policy, channels: [.fanout.channels[] | {channel, delivery_mode}]}'

# 3) Code/Plugin Agent dry-run (verifies repo-first read, feat/ai-* branch, auto_activate_plugin:false, security gate)
curl -s -X POST "$N8N_URL/webhook/im-code-agent" \
  -H "x-webhook-secret: $WH_SECRET" -H "content-type: application/json" \
  -d '{
    "dry_run": true,
    "artifact_type": "wordpress_plugin",
    "feature_slug": "spec-table-shortcode",
    "target_repo": {"owner": "soporadara", "repo": "n8n_automation", "base_branch": "main"},
    "spec": "Read-only shortcode rendering verified machinery specs table with esc_html escaping."
  }' | jq '{qc_passed, qc_issues, branch: .manifest.branch_name, safety: .manifest.deployment_safety}'
```

**Dry-Run Pass Criteria:**
- [ ] `qc_passed: true` and `qc_issues: []` on all calls.
- [ ] Blog includes `Key Takeaway:` callouts, `Conclusion`, `Frequently Asked Questions`, and exact 3 image slots (`hero_studio`, `jobsite_in_use`, `detail_attachment_discharge`).
- [ ] Social Hub returns `scheduled_at_iso` ending in `T19:00:00+07:00`, all 7 channels, and `allow_browser_macro: false`.
- [ ] Code Agent returns `branch_name` starting with `feat/ai-` and `deployment_safety.auto_activate_plugin: false`.
- [ ] Zero Docs created, zero WP posts created, zero Telegram/Slack messages sent, zero Git branches pushed.

---

## 3. Step B — Draft-Only Live Test (`dry_run: false`)

1. **Google Docs & Drive Archive Test:**
   - Re-run `/webhook/im-blog-generate` with `"dry_run": false` and a test `idempotency_key`.
   - [ ] Confirm a Google Doc (or new tab when `google_doc_batch.mode = "multi_tab_batch"`) appears inside `IM_DRIVE_BLOGS_FOLDER_ID` with the blog + 3 image prompts appendix.
2. **WordPress Draft-Only Test:**
   - Send the generated `blog` object to `POST /webhook/im-publish-site` with `"site": {"adapter": "wordpress", "wp_base_url": "https://staging.example.com"}` and **omit `allow_schedule`**.
   - [ ] Confirm WordPress creates a post with **`status: "draft"`** (never `"publish"`).
3. **Social Ready-to-Post Pack Test:**
   - Keep `IM_SOCIAL_ENABLED_CHANNELS=` empty (or enable only 1 test channel) and run `/webhook/im-social-hub` with `"dry_run": false`.
   - [ ] Confirm uncovered channels arrive in Telegram/Slack with caption + hashtags + Drive link + 19:00 ICT slot.
4. **Code/Plugin PR Test (Staging Repo):**
   - Run `/webhook/im-code-agent` with `"dry_run": false` targeting a staging/test repo.
   - [ ] Confirm a **Draft PR** opens from `feat/ai-...` with the PR checklist and zero direct commits to `main`.

---

## 4. Step C — Idempotency Key Verification

- [ ] **Google Docs Writer:** Send the exact same payload and `idempotency_key` to `POST /webhook/im-gdocs-write` twice. Second call MUST return `"deduplicated": true` with the same `document_id` (no duplicate Doc created in Drive).
- [ ] **WordPress Publisher:** Send the exact same `slug` + `idempotency_key` to `POST /webhook/im-publish-site` twice. Second call MUST hit `skip_write: true` (`reason: "duplicate_slug"`) and NOT create a second WP draft.
- [ ] **Schema & Workflow Static Validation:** Run `php scripts/validate-impossible-machinery.php` (verifies valid JSON syntax, `Asia/Phnom_Penh` timezone, 19:00 schedules, `jsCode` syntax via `node --check`, and schema structure across all 6 workflows and 3 schemas).
