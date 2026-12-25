# Hostinger VPS (Ubuntu 24.04) & Future VPS Migration Checklist (Phase 4)

Verified against `deploy/docker-compose.yml`, `deploy/Caddyfile`, `deploy/.env.example`, and `workflows/production/*.json`.

## 1. Hostinger VPS Initial Deployment (Ubuntu 24.04)
1. **Provision VPS:** Recommended 2–4 vCPU, 4–8 GB RAM, 40–80 GB NVMe, Ubuntu 24.04.
2. **Point DNS first:** Create an `A` record `n8n.yourdomain.com -> YOUR_VPS_IP` (Caddy needs live DNS to issue HTTPS certificates).
3. **Install Docker & Firewall:**
   ```bash
   ssh root@YOUR_VPS_IP
   apt update && apt install -y docker.io docker-compose-v2 ufw
   ufw allow OpenSSH && ufw allow 80 && ufw allow 443 && ufw enable
   ```
4. **Copy `deploy/` to `/opt/kiuq` & configure `.env`:**
   ```bash
   scp -r All_update/kiuq-n8n/deploy root@YOUR_VPS_IP:/opt/kiuq
   ssh root@YOUR_VPS_IP
   cd /opt/kiuq && cp .env.example .env && chmod 600 .env && nano .env
   ```
   - Set `N8N_DOMAIN=n8n.yourdomain.com`
   - Generate strong `DB_PASSWORD` and `N8N_ENCRYPTION_KEY` (`openssl rand -hex 32`) — **back up `N8N_ENCRYPTION_KEY` in a password manager; never change it after first start.**
   - Set `ADMIN_IPS` (office/VPN IPs) and `BACKEND_IPS` (your `dgt-system` server IP).
5. **Start stack:** `docker compose up -d && docker compose ps` (Postgres, n8n, Caddy all healthy).
6. **Configure `dgt-system`:**
   - Run `php artisan migrate --force && php artisan db:seed --class=AiControlPlaneSeeder --force`.
   - Open `dgt-system` → **n8n → Tokens & Settings** → generate a hashed Service Token (scopes: `products:read`, `tasks:write`, `messages:write`, `events:write`).
   - Set `.env` on `dgt-system`: `AI_AUTOMATION_ENABLED=true`, `N8N_BASE_URL=https://n8n.yourdomain.com`, `N8N_EDITOR_URL=https://n8n.yourdomain.com`, `N8N_WEBHOOK_SECRET=<strong-random-secret>`.
7. **Configure n8n (`https://n8n.yourdomain.com`):**
   - Create owner account + enable 2FA.
   - Add 3 credentials:
     1. `Gemini API` (Header Auth: `x-goog-api-key` = rotated Gemini key) — or `Anthropic` (`x-api-key`) if switching to Claude.
     2. `KIUQ Control DB` (Postgres: host `postgres`, db `kiuq_control`, user/pass from `.env`, SSL disabled).
     3. `DGT System Service Token` (Header Auth: `Authorization` = `Bearer <token-from-step-6>`).
   - Import `workflows/production/*.json` (replace `YOUR-KANBAN-DOMAIN`, `YOUR-CRM-DOMAIN`, `YOUR-PRODUCT-HUB-DOMAIN`, `YOUR-ALERT-WEBHOOK-URL`, and `CHANGE_ME_SECRET` with your real domain & `N8N_WEBHOOK_SECRET`), attach credentials, and **Activate** all 4 workflows.

## 2. Moving Later to Another VPS (Zero-Loss Migration)
1. **Back up on OLD VPS:**
   ```bash
   cd /opt/kiuq
   docker compose exec -T postgres pg_dumpall -U kiuq > backup.sql
   docker run --rm -v kiuq_n8n_data:/d -v "$PWD":/b alpine tar czf /b/n8n_data.tgz -C /d .
   ```
2. **Transfer securely** (`backup.sql`, `n8n_data.tgz`, and `.env` with the **EXACT SAME `N8N_ENCRYPTION_KEY`**!) to `/opt/kiuq` on the NEW VPS.
3. **Restore on NEW VPS:**
   ```bash
   cd /opt/kiuq
   docker compose up -d postgres
   docker compose exec -T postgres psql -U kiuq -d postgres < backup.sql
   docker volume create kiuq_n8n_data
   docker run --rm -v kiuq_n8n_data:/d -v "$PWD":/b alpine tar xzf /b/n8n_data.tgz -C /d
   docker compose up -d
   ```
4. **Cut over DNS** (`n8n.yourdomain.com -> NEW_VPS_IP`) and update `BACKEND_IPS` in `.env` if the backend IP changed.
