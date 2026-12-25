# Deploy on Hostinger (then move to another VPS later)

**Important:** n8n needs a **VPS** (Docker/Node process). Normal Hostinger shared/web hosting, where your websites live, cannot run it.
Minimum 1 vCPU / 2 GB RAM / 20 GB SSD; for business use start with 2-4 vCPU, 4-8 GB RAM, 40-80 GB NVMe. Ubuntu 24.04.

## Option A - Hostinger "n8n" template (fastest)
1. hPanel -> VPS -> new plan -> choose the **n8n on Ubuntu 24.04** template (confirm availability in hPanel).
2. Point `n8n.yourdomain.com` (A record) to the VPS IP.
3. Open n8n, create owner, import `workflows/production/*.json`.
4. Postgres/audit database: SSH in, install Docker if missing, then run only the `postgres` service from `deploy/docker-compose.yml`, or use the full stack (Option B).

## Option B - this package's hardened stack (recommended; identical on any VPS)
```bash
ssh root@YOUR_VPS_IP
apt update && apt install -y docker.io docker-compose-v2 ufw
ufw allow OpenSSH && ufw allow 80 && ufw allow 443 && ufw enable
# copy the deploy/ folder here (scp -r deploy root@IP:/opt/kiuq)
cd /opt/kiuq && cp .env.example .env && nano .env     # domain, passwords, ADMIN_IPS, BACKEND_IPS
docker compose up -d
```
Then follow README steps 1-5 (credentials, import `workflows/production`, activate).
DNS must point to the VPS before first start so Caddy can issue the HTTPS certificate.

## Moving to a new VPS later
1. Old server: `docker compose exec postgres pg_dumpall -U kiuq > backup.sql` and `docker run --rm -v kiuq_n8n_data:/d -v $PWD:/b alpine tar czf /b/n8n_data.tgz -C /d .`
2. Copy `backup.sql`, `n8n_data.tgz`, `.env` (same `N8N_ENCRYPTION_KEY`!) to the new server.
3. New server: `docker compose up -d postgres`, restore `backup.sql`, extract `n8n_data` into the volume, `docker compose up -d`.
4. Change DNS; set `BACKEND_IPS` to the new backend addresses.
