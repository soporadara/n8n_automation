# kiuQ Automation — 24/7 Hosting on Your Existing Windows Laptop (WSL2 + Wi-Fi + AnyDesk)

No ISO download, no USB stick, no wiping Windows!  
We use **Windows + built-in WSL2 (Ubuntu 24.04)** so your existing **AnyDesk on Windows** works immediately AND every Linux script (`kiuq-autonomous-runner.sh`, `SIGSTOP`/`SIGCONT` break pause-resume, `systemd`, `n8n`, `agy` CLI) runs 100% natively.

---

## Step 1 (1 Command in Windows PowerShell as Administrator)

Right-click **Start → Terminal (Admin)** (or **PowerShell as Administrator**) and run:

```powershell
wsl --install -d Ubuntu-24.04
```

Restart Windows once if prompted, set a quick Ubuntu username/password when the Ubuntu window pops up, and you're ready!

---

## Step 2 — Copy-Paste Master Prompt (Paste Into Antigravity on Your Windows Laptop)

```text
You are setting up my existing Windows 10/11 laptop (which already has AnyDesk installed) as a 24/7 always-on Wi-Fi host for my `kiuQ Automation` repository (https://github.com/soporadara/n8n_automation.git) using WSL2 Ubuntu 24.04.

Execute every step carefully in order and verify each step:

STEP 1 — WINDOWS 24/7 POWER, LID-CLOSE & WI-FI KEEP-AWAKE (PowerShell Admin)
- Disable sleep and hibernation on AC power so the laptop stays online 24/7:
  powercfg /change standby-timeout-ac 0
  powercfg /change hibernate-timeout-ac 0
  powercfg /change disk-timeout-ac 0
  powercfg /setacvalueindex SCHEME_CURRENT SUB_BUTTONS LIDACTION 0
  powercfg /setactive SCHEME_CURRENT
- Enable systemd inside WSL2 by writing `/etc/wsl.conf` inside Ubuntu:
  [boot]
  systemd=true
- Ensure WSL2 does NOT auto-shutdown idle background services by writing `%USERPROFILE%\.wslconfig`:
  [wsl2]
  vmIdleTimeout=-1
  networkingMode=mirrored
- Run `wsl --shutdown` once so the new WSL config takes effect.

STEP 2 — INSTALL RUNTIME INSIDE WSL2 UBUNTU 24.04
Inside WSL2 (`wsl -d Ubuntu-24.04`):
- Run `sudo apt update && sudo apt upgrade -y`
- Install: git, curl, unzip, zip, sqlite3, postgresql, postgresql-contrib, php8.3, php8.3-cli, php8.3-sqlite3, php8.3-pgsql, php8.3-mbstring, php8.3-xml, php8.3-curl, php8.3-zip, php8.3-gd, php8.3-bcmath, composer, build-essential.
- Install Node.js 20 LTS (NodeSource) and install `n8n` globally (`sudo npm install -g n8n`).
- Set timezone to Cambodia Time: `sudo timedatectl set-timezone Asia/Phnom_Penh` (or `sudo ln -sf /usr/share/zoneinfo/Asia/Phnom_Penh /etc/localtime`).

STEP 3 — CLONE & BOOTSTRAP `kiuQ Automation` INSIDE WSL2
- Clone `https://github.com/soporadara/n8n_automation.git` into `~/kiuq_automation` (or `git pull origin main` if already cloned).
- Run `composer install --no-interaction`.
- Create `.env` from `.env.example` with:
  - `APP_NAME="kiuQ Automation"`
  - `APP_TIMEZONE=Asia/Phnom_Penh`
  - `DB_CONNECTION=sqlite`
  - `N8N_STUDIO_URL=http://127.0.0.1:5679`
- Create `database/database.sqlite`, run `php artisan key:generate`, `php artisan migrate --force`, and verify my admin user (`soporadara@kiuq.com`) exists.
- Run `chmod +x scripts/kiuq-autonomous-runner.sh` and `chmod -R 775 storage bootstrap/cache public/generated-websites`.

STEP 4 — POSTGRESQL DATABASE FOR n8n (`:5679`)
- Start PostgreSQL (`sudo systemctl enable --now postgresql`), create role `kiuq` with password `local_dev_password`, and create database `n8n` owned by `kiuq`.
- Import workflows from `All_update/kiuq-n8n/workflows/impossible-machinery/`.

STEP 5 — ANTIGRAVITY (`agy` CLI) INSIDE WSL2
- Check if `agy` CLI is installed inside WSL2 (`which agy` or `~/.local/bin/agy`). If not installed or not signed in, install it and guide me to sign in so full-access background website & blog generation works.

STEP 6 — AUTO-START SYSTEMD SERVICES + WINDOWS BOOT TASK
Inside WSL2, create and enable 3 systemd services running as my WSL user (`$USER`) with `Restart=always` and `RestartSec=5`:
1. `kiuq-web.service`: `php artisan serve --host=0.0.0.0 --port=8095` in `~/kiuq_automation`
2. `kiuq-scheduler.service`: `php artisan schedule:work` in `~/kiuq_automation` (with `HOME`, `PATH` including `~/.local/bin`, and `TZ=Asia/Phnom_Penh`)
3. `kiuq-n8n.service`: `n8n start` with `N8N_HOST=0.0.0.0`, `N8N_PORT=5679`, `GENERIC_TIMEZONE=Asia/Phnom_Penh`, `TZ=Asia/Phnom_Penh`, `DB_TYPE=postgresdb` (`127.0.0.1:5432`, db `n8n`, user `kiuq`).

On Windows (PowerShell Admin):
- Create a Windows Scheduled Task `KIUQ-WSL-AutoStart` that runs `wsl.exe -d Ubuntu-24.04 --exec /bin/true` at Windows startup so WSL2 + all 3 systemd services boot automatically every time Windows turns on!
- Open Windows Defender Firewall inbound TCP ports `8095` and `5679` for Private/Local Wi-Fi:
  New-NetFirewallRule -DisplayName "kiuQ Automation Web 8095" -Direction Inbound -Protocol TCP -LocalPort 8095 -Action Allow
  New-NetFirewallRule -DisplayName "kiuQ n8n Studio 5679" -Direction Inbound -Protocol TCP -LocalPort 5679 -Action Allow
- If `networkingMode=mirrored` is not supported on this Windows build, also configure `netsh interface portproxy` forwarding Windows `0.0.0.0:8095` -> WSL IP `:8095` and `0.0.0.0:5679` -> WSL IP `:5679`.

STEP 7 — VERIFY & PRINT ACCESS LINKS
- Verify all 3 systemd services are `active (running)` inside WSL2.
- Verify `http://127.0.0.1:8095/login` and `http://127.0.0.1:5679/` return HTTP 200 from Windows PowerShell.
- Print my Windows laptop's Wi-Fi IPv4 address so I can open `http://<WINDOWS_WIFI_IP>:8095` from my main Mac/phone AND monitor via AnyDesk!
```
