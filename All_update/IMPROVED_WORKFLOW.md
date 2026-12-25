# Improved KIUQ Workflow

Principle: **AI drafts, humans approve, everything is logged.** Nobody approves their own work.

## A. New product -> live listings and content
1. Product is added to the **product data hub** (model, specs, images, price rules).
2. Hub calls n8n `POST /webhook/new-product`.
3. **AI** writes eBay title, bullets, HTML description, keywords, social caption using only hub facts.
4. **Automatic QC** rejects: title > 80 chars, banned phrases, scripts in HTML, numbers not present in hub data.
5. Fail -> task "[QC FIX]" to the listing owner. Pass -> 4 kanban tasks (Graphic, Video, Listing, Content) with due dates.
6. **Listing owner** for the platform approves/edits (eBay: Chhay/Sokha/Vuochnea team; Amazon: Voucky; others assigned by Somalika).
7. **Cross-squad QC**: a reviewer from the *other* Production Team checks listing text, images, video (Team A <-> Team B).
8. Publish -> SMM schedules the approved social post. Every step writes to `ai_events` / `ai_reviews` / `audit_log`.

## B. CRM inbox
1. Message arrives (eBay, Walmart, Amazon, email, website chat, call note) in your CRM.
2. CRM calls n8n `POST /webhook/inbox-message`.
3. n8n loads the product from the hub; **AI** classifies (category, sentiment, urgency) and drafts a reply.
4. **Routing**:
   - Complaint, refund, damage, dispute, negative sentiment, high urgency, or AI unsure -> **escalated** to the supervisor (Raksa / Manuth / Svieta / Vuochnea by channel).
   - Everything else -> **draft** saved for the platform team (eBay team, Call Centre 1/2). Shipping -> Logistic (Kai, Sophorn).
5. Agent approves / edits / rejects. Only a human sends. Decision saved to `ai_reviews`.

## C. Websites
1. One **owner squad** builds sites from 3-5 locked templates (AI fills brand, products, blogs).
2. Other staff only add content; they do not rebuild layouts.
3. QC checks links, images, Ecwid checkout, then the domain is connected.

## D. Blogs and social
Keyword research -> AI outline + draft -> internal/external links, images from your server -> QC -> WordPress scheduled publish. Weekly social calendar produced one week ahead; captions drafted per platform; SMM schedules. (Next workflows to build.)

## E. AI monitoring
- Every AI output -> `ai_events`. Alerts for escalations, QC fails, high urgency, slow/error.
- **Daily 08:00 report** per department: outputs, escalations, QC failures, % approved untouched, edited, rejected, latency, tokens.
- Weekly: Somalika/Manuth review rejected+edited samples and improve prompts. Owner: **AI Ops** role.

## F. Access control
| Who | Role | Can |
|---|---|---|
| Dennis, HL | super_admin | everything incl. roles, AI settings, audit |
| Dara | user_admin | create users/assign roles only |
| Melvin | auditor | read reports + audit |
| Manuth, Raksa, Svieta, Vuochnea | crm_supervisor | see CRM AI, handle escalations, approve |
| CRM staff | crm_agent | review/send AI drafts |
| Somalika | digital_supervisor | see digital AI, approve, publish |
| Sopordara, Kim | digital_supervisor + qc_lead | team supervision + cross-team QC |
| Production staff | listing / content / graphic_video / website / smm | only their own permissions |
Add one person as **ai_ops** (and a backup). Keep >= 2 super admins.

## What changed vs today
1. Website work: single owner squad + templates (was ~10 people with "Website").
2. Maker != checker: cross-squad QC.
3. Named approver per platform (Walmart, Shopify, Alt. Platform team still unassigned).
4. CRM: channel routing + AI drafts + automatic escalation.
5. Monitoring and audit: supervisors read one report instead of checking every task.
