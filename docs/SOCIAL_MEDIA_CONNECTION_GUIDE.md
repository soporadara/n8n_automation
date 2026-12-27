# ImpossibleMachinery — Production Quality & 7-Channel Social Media Connection Guide

> Updated: 2026-12-27 · Timezone: **`Asia/Phnom_Penh` (UTC+7, 19:00 Daily)**  
> Live Management UI: `http://127.0.0.1:8095/n8n/social` · `http://127.0.0.1:8095/n8n/blogs` · `http://127.0.0.1:8095/n8n/access`

---

## 1. How Quality Is Guaranteed Across Every Deliverable

### A. Websites (`/n8n/digital` + macOS Finder `/n8n/file-manager`)
- **Sequential & Clean Folder Organization:** Auto-named `web1`, `web2`, `web3`... inside prepared `/framework/` and `/wordpress/` directories.
- **2 Platform Options Only:**
  - **Framework:** Responsive multi-page HTML/CSS/JS + React/Vite scaffold + `.htaccess` + `database/schema.sql`.
  - **WordPress + Plugins:** Custom WordPress theme + bundled `im-machinery-showcase` plugin + `wp-plugins-manifest.json` + staging `setup-plugins.sh` (`auto_activate: false` — never auto-activates on production) + `database/schema.sql` + `database/wordpress_seed.sql`.
- **Storefront Conversion Standard:** Front-page 5-photo machinery cards + Quick Inspect modal + **"See More →"** buttons wired directly into `shop.html?q=<SKU>` or inline store script with Ecwid `cleanUrls: true` (zero `#!` hashbangs).
- **Post-Creation Editing & Full Export:** Edit Brand, Domain, Class, and Ecwid Store ID anytime in the Finder Inspector or Editable Table, edit any code/SQL file live, and download single-site, `/framework`, `/wordpress`, or `All Websites` `.zip` archives.

### B. SEO Blogs & Google Docs (`/n8n/blogs`)
- **Contractor Editorial Standard (Stone Crusher Style):** Practical, safety-aware prose with zero hype, clear H2 sections, **"Key Takeaway:"** callouts, bulleted verified machinery specs, **Conclusion**, and **Frequently Asked Questions**.
- **3 Product-Attached Image Prompts:** Every blog includes inline placeholders + exact prompts for (1) Hero/Studio SKU shot, (2) Jobsite/In-Use shot, and (3) Detail/Attachment/Discharge shot.
- **Draft-First Publishing & Archive:** Validated against `schemas/blog-with-images.schema.json`, archived to Google Docs/Drive (`im-02` + `im-03`), pushed to WordPress as **`status: draft`** (`im-04`), and downloadable as `.docx` after Maker ≠ Checker review.

### C. 7-Channel Social Media Posts (`/n8n/social`)
- **Pinned Schedule:** Runs daily at **19:00 `Asia/Phnom_Penh` (UTC+7)** via `All_update/kiuq-n8n/workflows/impossible-machinery/im-01-social-hub-1900-ict.json`.
- **Zero Duplicate Posts:** Every daily run generates a deterministic SHA-256 `idempotency_key` (`im-social-YYYY-MM-DD-SKU`).
- **Strict Policy Gate (`allow_browser_macro: false`):** Never uses browser macros or OS-level password/login automation that risks account bans.

---

## 2. How the 7-Channel Social Media Automation Works

```
[19:00 Asia/Phnom_Penh Trigger or 1-Click Launch]
        │
        ▼
[1. Load Machine SKU + Blog CTA + Google Drive Media Folder]
        │
        ▼
[2. Gemini AI Generates 7 Platform-Native Posts]
   (Facebook, Instagram, X, Pinterest, YouTube Shorts, TikTok, Tumblr)
        │
        ▼
[3. Strict Schema Validation (schemas/social-fanout.schema.json)]
        │
        ▼
[4. Modular Channel Router (IM_SOCIAL_ENABLED_CHANNELS)]
   ├──► API-Connected Channels ──► Scheduled via Official API / Scheduler at 19:00 +07:00
   └──► Uncovered Channels     ──► Delivered to Telegram & Slack as "Ready-to-Post Pack"
                                   (Copy-paste hook + caption + hashtags + Drive media link)
```

---

## 3. Step-by-Step: How to Connect Each Social Media Platform

Open **n8n Studio** (`http://localhost:5679`) → **Credentials** → **Add Credential**, and also check/uncheck your active API channels in **`/n8n/social`**:

### Option A — Fastest 1-Key Setup (Recommended for All 7 Channels at Once)
Instead of applying for 7 separate developer apps, connect **1 unified scheduler API** (such as **Buffer**, **Metricool**, or **Postiz**):
1. Connect your 7 ImpossibleMachinery social accounts inside Buffer / Metricool / Postiz using their official OAuth screens.
2. Copy your scheduler webhook/API endpoint + Bearer token.
3. Set in `All_update/kiuq-n8n/.env.local`:
   - `IM_SOCIAL_SCHEDULER_WEBHOOK=https://api.your-scheduler.com/v1/schedule`
   - `IM_SOCIAL_SCHEDULER_TOKEN=<your-token>`
   - `IM_SOCIAL_ENABLED_CHANNELS=facebook,instagram,x,pinterest,youtube,tiktok,tumblr`
4. Run a dry-run test in `/n8n/social` to verify scheduled drafts appear in your scheduler queue at **19:00 +07:00**.

### Option B — Direct Official APIs (Per Platform)
1. **Facebook Page + Instagram Business (1 Meta App covers both):**
   - Go to `https://developers.facebook.com` → Create Business App → Add **Facebook Login for Business** + **Instagram Graph API**.
   - Generate a permanent **System User Access Token** in Meta Business Suite with scopes: `pages_show_list`, `pages_read_engagement`, `pages_manage_posts`, `instagram_basic`, `instagram_content_publish`.
   - Save in n8n Credentials (**Facebook Graph API**) and set `IM_FB_PAGE_ID` & `IM_IG_USER_ID`.
2. **Pinterest:**
   - Go to `https://developers.pinterest.com` → Create App → request `pins:write` & `boards:read`.
   - Save Bearer Token in n8n + set `IM_PINTEREST_BOARD_ID`.
3. **YouTube Shorts:**
   - In Google Cloud Console (same project as Google Docs & Drive!), enable **YouTube Data API v3**.
   - Add OAuth2 Client ID & Secret in n8n Credentials → **YouTube OAuth2 API**.
4. **X (Twitter):**
   - Go to `https://developer.x.com` → Create Project/App → enable OAuth 2.0 Read+Write → connect in n8n **X OAuth2 API**.
5. **TikTok & Tumblr (Safe Hybrid Mode):**
   - TikTok's Content Posting API requires app review/audit. While pending (or for Tumblr), leave them **unchecked** in `/n8n/social` → n8n automatically sends them at **19:00 ICT** into your **Telegram & Slack Ready-to-Post Pack** with exact caption, hashtags, and direct Google Drive video/photo link!
6. **Telegram & Slack Ready-to-Post Pack (2-Minute Setup):**
   - **Telegram:** Message `@BotFather` → `/newbot` → copy `IM_TELEGRAM_BOT_TOKEN`. Add the bot to your team group and copy `IM_TELEGRAM_CHAT_ID` (e.g. `-100...`).
   - **Slack:** Create an Incoming Webhook in your Slack workspace for `#impossible-machinery-social` → copy `IM_SLACK_WEBHOOK_URL`.

---

## 4. Login & User Security Summary (`/n8n/access`)
- **Create Users & Manage Access:** Create new accounts directly in `/n8n/access` with strong hashed passwords (bcrypt), squad mapping (`Production A` / `Production B`), and deny-by-default RBAC roles.
- **Brute-Force & Account Lockout:** Login rate-limits at **5 attempts/min** per email+IP and automatically locks accounts for **5 minutes** after 5 failed passwords (admins can unlock or reset passwords in 1 click).
- **Suspend / Activate:** Suspending a user immediately blocks login (self-suspension of your own admin account is prevented).
- **Security Headers + Append-Only Audit Log:** Every web response sets `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, and `Permissions-Policy`. All logins, failed attempts, user creations, password resets, and role changes are recorded permanently in `ai_audit_log`.
