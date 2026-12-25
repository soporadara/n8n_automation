# KIUQ Automation Guide — How It Works & What You Can Connect

> **Core Rule:** **AI drafts, humans approve, everything is logged.**
> Nothing is ever sent to a customer or published to eBay, Amazon, Walmart, or a website without a human click (unless you explicitly enable auto-publish later for low-risk tasks).

---

## 1. How the Automation Works (End-to-End)

```text
[DGT System / Channels]
  (New Product, Website Form, Email, eBay Message, Schedule)
          │
          ▼  (Queued webhook with x-webhook-secret)
     [n8n Studio]  ──►  12 Active Workflows (Visual Node Editor)
          │
          ├──► Fetches real specs from DGT System (GET /api/products)
          ├──► Calls AI (Gemini 3.5 Flash Lite / Claude) to draft & classify
          ├──► Runs Automated QC (title <=80 chars, no invented numbers, no scripts)
          ├──► Saves Draft / Escalation / Kanban Tasks back to DGT System
          └──► Logs every run (tokens, latency, status) to Postgres ai_events + Alerts
          │
          ▼
[DGT System -> n8n -> AI Drafts & Reviews]
  Human clicks: Approve / Edit & Approve / Reject (with reason)
  Maker != Checker enforced (Production A <-> Production B)
  Every action recorded in append-only Audit Log
```

### Where to Control Everything Inside `dgt-system`
Open the **`n8n`** sidebar menu under **Automation**:
1. **Dashboard** (`/n8n`) — CRM & Digital AI quality stats (7/30 days, escalations, QC fails, approval rate, latency, tokens).
2. **AI Drafts & Reviews** (`/n8n/reviews`) — Your team's Approve / Edit / Reject inbox.
3. **Workflows** (`/n8n/workflows`) — Full embedded **n8n Studio** (create/edit visual workflows, inspect Executions, add Credentials, or click **Open Standalone ↗**).
4. **Access & Roles** (`/n8n/access`) — Assign roles with optional expiry + Production A/B team mapping.
5. **Tokens & Settings** (`/n8n/settings`) — Master kill switch (`AI_AUTOMATION_ENABLED`), service tokens, target Kanban board.
6. **Audit Log** (`/n8n/audit-log`) — Tamper-proof append-only record of every action and denied access.

---

## 2. Can You Connect Websites, Email, and eBay?

### A. Websites — **YES (100% Supported)**
You can connect your websites in **3 ways**:
1. **Website Contact/Quote Forms → CRM AI Drafts:** Already wired! When a website submits an inquiry to `dgt-system` (`/api/v1/inquiries`), `WebsiteInquiry::created` automatically triggers n8n `/webhook/inbox-message` → AI classifies + drafts a reply or escalates complaints to a CRM supervisor.
2. **Auto-Publishing Blogs & Pages:** n8n has built-in **WordPress** and **HTTP Request** nodes (plus your `dgt-system` Central Blog API). After a Content Writer approves an AI blog draft from **Workflow 5 (Content & SEO Blog Pipeline)**, n8n can schedule/publish it directly to WordPress or your custom Laravel/PHP websites.
3. **Automated Website & Ecwid QC:** **Workflow 8 (Website & Ecwid QC Checker)** fetches any live URL, checks HTTP 200, `<title>`, meta description, placeholder text (`Lorem Ipsum`), and Ecwid checkout code, then creates a Pass or `[QC FIX]` task.

### B. Email — **YES (100% Supported)**
- **Inbound Emails:** `dgt-system` already hooks `EmailMessage::created` (IMAP inbox) to trigger n8n `/webhook/inbox-message` → AI drafts a reply or escalates urgent complaints.
- **Native n8n Email Nodes:** Inside **n8n → Workflows → Credentials**, you can also connect **Gmail**, **Microsoft Outlook / 365**, or any **IMAP / SMTP** mailbox (like Hostinger email `@kiuq.com`) directly in 2 minutes.
- **Safety Rule:** AI only saves a draft in **AI Drafts & Reviews** — a human agent reviews and clicks Approve before sending.

### C. eBay (plus Amazon & Walmart) — **YES (via Official APIs)**
- **eBay:** Connect via an **eBay Developer OAuth 2.0** credential in n8n:
  - **Buyer Messages:** Pull incoming eBay buyer messages on a 2–5 minute schedule → send to **Workflow 2 (CRM Inbox AI Draft Reply)** → normal questions become drafts, damage/refund/dispute messages escalate immediately to Vuochnea / Manuth.
  - **Listings:** After Chhay / Sokha / Listing Specialist approves an AI listing draft from **Workflow 1 (New Product Launch)** or **Workflow 10 (Marketplace Listing Optimizer)**, n8n can push the title, bullets, HTML, and specs to eBay's **Inventory / Trading API**.
- **Amazon (SP-API) & Walmart (Marketplace API):** Supported via n8n HTTP Request + OAuth credentials using the exact same "AI drafts → Listing Owner approves → API publishes" workflow.

---

## 3. Can It Create Websites Automatically?

**YES — 80% to 90% automated using Template-Based Auto-Build** (the exact strategy in `IMPROVED_WORKFLOW.md`):

### What n8n + AI Can Do Automatically
1. Take a new brand/domain brief (brand name, niche, target machines, colors, Ecwid Store ID).
2. Clone one of KIUQ's **3–5 locked, pre-tested website templates** (WordPress or Laravel/HTML template).
3. AI automatically generates:
   - Homepage hero, About Us, Contact, FAQ, and Service pages (using only verified product hub specs).
   - Product catalog descriptions & SEO metadata (`<title>`, meta description, schema markup).
   - Initial **10–20 SEO Pillar & Sub-Blog posts** (just like your Rafvex Auto-Blog engine).
4. Push pages & posts via WordPress REST API / SSH / Hostinger API and embed the **Ecwid checkout widget**.
5. Run **Workflow 8 (Website & Ecwid QC Checker)** automatically to verify every page loads `200 OK` with no broken metadata.

### What Humans Still Do (Final 10–15%)
- Upload/verify final brand logo & real machine photos.
- Test one real **Ecwid checkout flow** & payment gateway.
- Connect the live domain DNS/SSL and click **Final QC Approve**.

---

## 4. What Other Digital Media Work Can Be Automated?

| Digital Media Team | Automation Level | What Can Be Automated in n8n | What Humans Still Do |
|---|---|---|---|
| **Content & SEO Blogs** | **~90%** | Keyword clustering, Pillar + Sub-blog drafting, internal/external links, meta tags, FAQ schema, scheduled publishing (**Workflow 5**) | Fact-check technical claims, final editorial approval |
| **Marketplace Listings** *(eBay / Amazon / Walmart)* | **~85%** | eBay title (≤80 chars), 5 bullets, clean HTML, keywords, compliance/number QC, auditing old listings (**Workflows 1 & 10**) | Approve final pricing, shipping rules & click Publish |
| **SMM (Social Media)** | **~80%** | Weekly 7-day content calendars, platform-specific captions (FB/TikTok/IG/YT Shorts), hooks, hashtags, scheduled posting via Meta/TikTok APIs (**Workflow 6**) | Approve brand tone, reply to viral comments, engage live |
| **Website Team** | **~75–85%** | Template cloning, AI page copy, product/blog population, automated uptime/SEO/Ecwid QC checks (**Workflow 8**) | Brand visuals, Ecwid payment testing, domain DNS |
| **Graphic Design** | **~60–70%** | Creative briefs, banner headlines/callouts (**Workflow 7**), AI background removal/lifestyle mockups (Gemini/Canva/Bria API), auto-resizing & WebP compression | Final brand typography, high-precision spec infographics |
| **Video Production** | **~40–50%** | 15s Reels/TikTok scripts, shot lists (**Workflow 7**), auto-subtitles/captions, AI voiceovers, thumbnail text ideas | Filming real excavators/machinery, motion graphics editing |
| **QC & Cross-Review** | **~70%** | Automated rule checks (banned phrases, invented numbers, `<script>`, broken URLs, Ecwid check) + auto-assigning Team A ↔ Team B (**Workflow 9**) | Final human sign-off before anything goes live |
| **Reporting & Supervision** | **~95%** | Real-time escalation alerts (**Workflow 3**), Daily 08:00 quality report (**Workflow 4**), Weekly Saturday executive digest (**Workflow 12**), Audit Log | Weekly prompt tuning & coaching based on rejected/edited drafts |

---

## 5. Step-by-Step Channel Implementation Playbook (eBay, Email, Websites, Amazon/Walmart, SMM)

Before connecting any external channel, complete **Step 0** once inside `dgt-system`:

### Step 0 — One-Time Bridge Setup (`dgt-system` ↔ `n8n`)
1. Open **`dgt-system` → n8n → Tokens & Settings** (`http://127.0.0.1:8000/n8n/settings`):
   - Check **Enable Outbound n8n Automation (`AI_AUTOMATION_ENABLED`)** → **Save Settings**.
   - Under **Create Inbound Service Token**, name it `n8n-production`, check all 4 scopes (`products:read`, `tasks:write`, `messages:write`, `events:write`) → click **Generate Hashed Token** → copy the `kiuq_n8n_...` token once.
2. Open **`dgt-system` → n8n → Workflows** (`http://127.0.0.1:8000/n8n/workflows`) → click **Credentials** → **Add Credential**:
   - Type: **Header Auth** · Name: `DGT System Service Token`
   - Header Name: `Authorization` · Value: `Bearer kiuq_n8n_<your-token>`
3. In `dgt-system` `.env`, set:
   ```env
   AI_AUTOMATION_ENABLED=true
   N8N_BASE_URL=https://n8n.yourdomain.com
   N8N_EDITOR_URL=https://n8n.yourdomain.com
   N8N_WEBHOOK_SECRET=<strong-random-64-char-secret>
   ```

---

### A. How to Connect **eBay** (Buyer Messages + Listing Publishing)

#### What You Need
- An **eBay Developer Account** (`https://developer.ebay.com`) → Create an Application Keyset (Production) to get:
  - `App ID (Client ID)`
  - `Cert ID (Client Secret)`
  - `RuName` (OAuth Redirect URI pointing to `https://n8n.yourdomain.com/rest/oauth2-credential/callback`)

#### Step-by-Step in n8n
1. **Add eBay OAuth2 Credential:**
   - Go to **n8n → Workflows → Credentials → Add Credential → OAuth2 API** (name it `eBay Production API`):
     - Authorization URL: `https://auth.ebay.com/oauth2/authorize`
     - Access Token URL: `https://api.ebay.com/identity/v1/oauth2/token`
     - Scopes:
       - `https://api.ebay.com/oauth/api_scope/sell.inventory` *(create/update listings)*
       - `https://api.ebay.com/oauth/api_scope/sell.fulfillment.readonly` *(read orders)*
       - `https://api.ebay.com/oauth/api_scope/commerce.notification.subscription` *(buyer message/order alerts)*
     - Click **Connect my account** and sign in with your Typhon/KIUQ eBay seller account.
2. **Inbound eBay Buyer Messages → CRM AI Drafts:**
   - In n8n, create a small poller workflow (Schedule Trigger every **3 minutes**) → HTTP Request to eBay `GetMyMessages` (Trading API) or Post-Order API for unread messages → forward each new message to `POST /webhook/inbox-message` (`platform: "ebay"`, `message_id`, `customer_name`, `message`, `product_model`, `order_id`).
   - **Workflow 2** automatically looks up the machine specs from `dgt-system` (`/api/products`), drafts a safe reply (no invented prices/warranties), and:
     - Normal questions → saved to **`dgt-system` → n8n → AI Drafts & Reviews** (`status = ai_draft`).
     - Damage / refund / dispute / angry tone → flagged as **`ESCALATED`** for Vuochnea / Manuth + real-time alert!
3. **Human Approve → Send Reply / Publish Listing to eBay:**
   - When an agent clicks **Approve** or **Edit & Approve** in **`dgt-system` → n8n → AI Drafts & Reviews**, `dgt-system` records `ai_reviews` + `ai_audit_log`.
   - To make Approve **actually send the reply or publish the listing to eBay**, add an outbound n8n webhook (`POST /webhook/ebay-publish` or `/webhook/ebay-send-reply`) triggered *only* inside `N8nWorkspaceController::decideDraft()` after human approval:
     - For CRM reply: n8n calls eBay `AddMemberMessageRTQ` (Trading API) with the human-approved `final_content`.
     - For Listing: n8n calls eBay Inventory API (`PUT /sell/inventory/v1/inventory_item/{sku}` → `POST /sell/inventory/v1/offer` → `POST /sell/inventory/v1/offer/{offerId}/publish`).

---

### B. How to Connect **Email** (Hostinger `@kiuq.com`, Gmail, or Outlook)

#### Option 1 — Already Built Into `dgt-system` (IMAP Inbox Sync)
- `dgt-system` already has `EmailAccount` + `EmailMessage` (powered by `webklex/laravel-imap`) AND we already hooked `EmailMessage::created` in `AppServiceProvider.php`!
- Whenever a new `INBOX` email syncs into `dgt-system`, it automatically dispatches `DispatchN8nWebhookJob('inbox-message', ...)` → n8n drafts a reply or escalates it → appears in **n8n → AI Drafts & Reviews**.

#### Option 2 — Direct n8n Email Trigger + Reply Sender (Zero Extra Code)
1. **Add Email Credentials in n8n → Workflows → Credentials:**
   - **Hostinger / Custom Domain (`@kiuq.com`):**
     - **IMAP Credential** (read incoming emails): Host `imap.hostinger.com`, Port `993`, SSL `ON`, User `sales@kiuq.com`, Password = mailbox password.
     - **SMTP Credential** (send approved replies): Host `smtp.hostinger.com`, Port `465`, SSL `ON`, User `sales@kiuq.com`, Password = mailbox password.
   - **Gmail / Google Workspace:** Choose **Gmail OAuth2** in n8n and click **Sign in with Google**.
   - **Outlook / Microsoft 365:** Choose **Microsoft Outlook OAuth2** in n8n.
2. **Connect Inbound Email → Workflow 2:**
   - Add an **Email Trigger (IMAP)** or **Gmail Trigger** node in n8n → connect it to `POST /webhook/inbox-message` (`platform: "email"`, `message_id`, `customer_name`, `message`, `product_model: subject`).
3. **Human Approve → Send Email Reply:**
   - Agent reviews the AI draft in **`dgt-system` → n8n → AI Drafts & Reviews** and clicks **Approve** or **Edit & Approve**.
   - `dgt-system` fires `POST /webhook/email-send-reply` (with `to`, `subject`, `in_reply_to`, `final_content`) → n8n's **Send Email (SMTP / Gmail)** node sends the human-approved reply and logs it to `ai_audit_log`.

---

### C. How to Connect **Websites** (WordPress, Laravel/PHP Sites, & Ecwid)

1. **Website Forms → CRM AI Drafts (Already Live!):**
   - Point any website contact/quote form to `dgt-system`'s existing endpoint `POST /api/v1/inquiries` (with your Website Connector token).
   - `WebsiteInquiry::created` automatically triggers n8n `/webhook/inbox-message` → AI drafts a quote response or escalates urgent inquiries.
2. **Auto-Publish Approved SEO Blogs to WordPress:**
   - In WordPress: Users → Profile → **Application Passwords** → create `n8n-kiuq`.
   - In **n8n → Credentials**: Add **WordPress API** (`url: https://yoursite.com`, username, application password).
   - After a Content Writer approves a draft from **Workflow 5 (Content & SEO Blog Pipeline)**, n8n's **WordPress → Create Post** node publishes (or schedules) the approved HTML + SEO meta.
3. **Auto-Publish to Custom Laravel/PHP Sites (`dgt-system` Central Blog):**
   - `dgt-system` already exposes `/api/v1/websites/{website}/posts` and `WebsiteBlogPostService`. Approved drafts from Workflow 5 can be saved directly as scheduled `WebsitePost` records!
4. **Ecwid Store Integration (Product Sync & QC):**
   - In Ecwid Admin → Apps → Custom App token (`read_catalog`, `update_catalog`, `read_orders`).
   - Use n8n HTTP Request (`https://app.ecwid.com/api/v3/{STORE_ID}/products`) to sync approved new product titles/descriptions from **Workflow 1**, and run **Workflow 8 (Website & Ecwid QC Checker)** after every site update.

---

### D. How to Connect **Amazon, Walmart & Social Media (SMM)**

- **Amazon Seller Central (SP-API):** Register an LWA (Login with Amazon) app → add OAuth2 credential in n8n → pull Buyer-Seller messages into Workflow 2 and push approved listing feeds (`POST /feeds/2021-06-30/feeds`) after Voucky approves in **AI Drafts & Reviews**.
- **Walmart Marketplace:** Generate `Client ID` + `Client Secret` in Walmart Developer Portal → add OAuth2 credential in n8n → push approved items via `POST /v3/feeds?feedType=item`.
- **Social Media (Facebook, Instagram, TikTok, YouTube Shorts):**
  - After SMM approves the weekly calendar from **Workflow 6**, connect **Facebook Graph API**, **Instagram Business**, or **Buffer / Metricool** credential in n8n to auto-schedule all 7 days of posts at your chosen Phnom Penh times.

---

### E. Summary Checklist to Go Live Safely
1. **Always keep Human-in-the-Loop ON:** Every outbound send/publish webhook (eBay reply, Email send, WordPress publish, SMM post) must ONLY be triggered from `N8nWorkspaceController::decideDraft()` **after** a human with the right permission clicks **Approve** or **Edit & Approve**.
2. **Test on 1 sandbox/internal mailbox first** before connecting live customer eBay/Email accounts.
3. **Keep `AI_AUTOMATION_ENABLED` handy:** One toggle in **n8n → Tokens & Settings** immediately pauses all outbound triggers if anything looks unexpected.
