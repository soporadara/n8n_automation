# KIUQ n8n Automation Package

Localhost first -> Hostinger VPS -> (later) another VPS. Same files for all three.

## What is inside
| Path | Purpose |
|---|---|
| `docker-compose.local.yml` | n8n + Postgres + mock API on your own PC |
| `mock/server.js` | Fake kanban / CRM / product hub so you can test without touching real systems |
| `db/schema.sql`, `db/seed_people.sql` | Roles, permissions, audit log, AI monitoring tables, staff from the org chart |
| `workflows/local/` | 4 n8n workflows pointing at the mock API |
| `workflows/production/` | Same 4 workflows with `YOUR-...` placeholders for real systems |
| `tests/` | Sample payloads + `run-tests.sh` |
| `deploy/` | Hardened server stack (Caddy HTTPS, IP lock) for Hostinger / VPS |
| `docs/` | Improved workflow, implementation prompt, Hostinger guide |

## Run on localhost (15 minutes)
Requires Docker Desktop (Windows/Mac) or Docker Engine (Linux).

```bash
cp .env.local.example .env.local        # edit DB_PASSWORD; set N8N_ENCRYPTION_KEY (openssl rand -hex 32)
docker compose -f docker-compose.local.yml --env-file .env.local up -d
docker compose -f docker-compose.local.yml ps          # all 3 should be "running"
```
1. Open http://localhost:5678 and create the owner account.
2. **Credentials** -> New -> *Header Auth*: Name `x-api-key`, Value = your Anthropic API key. Call it `Anthropic`.
3. **Credentials** -> New -> *Postgres*: Host `postgres`, Database `kiuq_control`, User/Password from `.env.local`, SSL off. Call it `KIUQ Control DB`.
4. **Import** the 4 files from `workflows/local/` (Workflows -> top-right menu -> Import from file).
5. Open each workflow: select the credential on the *Claude* nodes (1, 2) and *Postgres* nodes (3, 4). Save, then **Activate** all four.
6. Test: `./tests/run-tests.sh` then `docker compose -f docker-compose.local.yml logs mock --tail 60`
   - You should see 4 kanban tasks created for the product, a draft saved for the normal message, an escalation for the complaint, and alerts.
   - Check the database: `docker compose -f docker-compose.local.yml exec postgres psql -U kiuq -d kiuq_control -c "select workflow,status,created_at from ai_events order by id desc limit 10;"`

Reset everything: `docker compose -f docker-compose.local.yml down -v`

## Using the n8n folder you downloaded
I cannot see files on your computer. Upload it to the chat if you want me to look. In the meantime:
- **If it is the n8n source code (git clone):** you do not need it. The Docker image above is the same software and is the supported way to run it.
- **If it is exported workflows (.json files):** import them in step 4, or upload them and I will merge them into this package.
- **If it is an existing n8n data folder (`.n8n`):** copy it only together with its original `N8N_ENCRYPTION_KEY`, otherwise saved credentials cannot be read.

## Connecting your real system (after localhost works)
Change the URLs in `workflows/production/*.json` (KANBAN, CRM, PRODUCT-HUB, ALERT) and replace `CHANGE_ME_SECRET` everywhere. From a system on your PC use `http://host.docker.internal:<port>` instead of `localhost`. See `docs/IMPLEMENTATION_PROMPT.md`.

## Go-live checklist
- [ ] Secrets changed (`CHANGE_ME_SECRET`, DB password, encryption key backed up)
- [ ] Real API URLs set; mock removed
- [ ] AI drafts require human approval before sending/publishing
- [ ] Super admins use 2FA; editor locked to admin IPs
- [ ] Daily off-server backup of Postgres + n8n_data
