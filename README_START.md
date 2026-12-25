# KIUQ n8n AI Automation (Standalone)

Everything needed is included inside this folder — code, `vendor/`, database (`database/database.sqlite` + `database/n8n_automation.sql`), n8n workflows & Docker stack (`All_update/kiuq-n8n/`), and generated websites (`public/generated-websites/`).

## Quick Start (Mac or Windows)

1. Open Terminal / Command Prompt inside this `n8n_automation` folder.
2. Start the web app:
   ```bash
   php artisan serve --host=127.0.0.1 --port=8095
   ```
3. Open in your browser:
   - **URL**: `http://127.0.0.1:8095`
   - **Database**: Works automatically out of the box using `database/database.sqlite` (no MySQL setup required; `database/n8n_automation.sql` is also included if you want to import into another database).

## Optional: Start n8n Workflows Engine (Docker)
```bash
cd All_update/kiuq-n8n
docker compose -f docker-compose.local.yml --env-file .env.local up -d
```
Then open n8n Studio at `http://localhost:5678` (or directly inside the **Workflows & Studio** menu of this app).
