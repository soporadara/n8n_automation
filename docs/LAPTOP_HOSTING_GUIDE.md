# kiuQ Automation — 24/7 Dedicated Laptop Hosting Guide (Ubuntu + Wi-Fi + AnyDesk)

## 1. Best OS Choice (Verdict)

| Option | Recommendation | Why |
|---|---|---|
| **Ubuntu Desktop 24.04 LTS (Native Install)** | **BEST (Recommended)** | 100% of CPU & RAM, native Linux `systemd` auto-start services, native `SIGSTOP`/`SIGCONT` break pause-resume, full desktop UI for **AnyDesk**, rock-solid 24/7 Wi-Fi uptime. |
| **Dual-Boot (Keep Windows + Ubuntu Desktop)** | Good alternative | Use this only if you still need Windows occasionally on that laptop. |
| **Virtual Machine (VirtualBox / VMware)** | **Not recommended** | Wastes 30–40% RAM/CPU, pauses when host sleeps, breaks Wi-Fi LAN port access. |
| **Windows Only (WSL2)** | Fallback only | Works, but Windows auto-updates/reboots & WSL2 idle-sleep disrupt 24/7 autonomous shifts. |

> **Why Ubuntu *Desktop* (and not Server)?** Because you want **AnyDesk** GUI remote control AND easy browser access right on the laptop! Inside Ubuntu Desktop you still do all hosting in the terminal with `systemd` services.

---

## 2. Important Laptop Settings for 24/7 Wi-Fi + AnyDesk

1. **Use Xorg (X11) instead of Wayland** so AnyDesk works reliably with **Unattended Access** and even when the screen is locked or lid is closed:
   - Edit `/etc/gdm3/custom.conf` → uncomment `WaylandEnable=false` and reboot.
2. **Prevent Laptop Sleep / Lid-Close Suspend:**
   - Edit `/etc/systemd/logind.conf`:
     ```ini
     HandleLidSwitch=ignore
     HandleLidSwitchExternalPower=ignore
     HandleLidSwitchDocked=ignore
     IdleAction=ignore
     ```
   - Run: `sudo systemctl mask sleep.target suspend.target hibernate.target hybrid-sleep.target`
3. **Keep Wi-Fi Always Awake (disable Wi-Fi power-save):**
   - Create `/etc/NetworkManager/conf.d/default-wifi-powersave-on.conf`:
     ```ini
     [connection]
     wifi.powersave = 2
     ```
4. **Access Dashboard From ANY Device on Your Wi-Fi (Phone / Main Mac) Without Even Opening AnyDesk:**
   - Bind Laravel to `0.0.0.0:8095` instead of `127.0.0.1:8095`.
   - Find laptop LAN IP (`hostname -I`), e.g. `192.168.1.50`.
   - Open **`http://192.168.1.50:8095/n8n/monitor`** from your main laptop or phone!
   - *(Optional)* Install **Tailscale** (`curl -fsSL https://tailscale.com/install.sh | sh`) to open your dashboard securely from anywhere in the world!

---

## 3. Copy-Paste Master AI Prompt (Run on Your Ubuntu Laptop)

Paste this entire prompt into **Antigravity** (or any AI coding assistant) on your Ubuntu 24.04 laptop after installing Ubuntu:

```text
You are setting up my dedicated Ubuntu 24.04 LTS laptop as a 24/7 always-on Wi-Fi host for my `kiuQ Automation` repository (https://github.com/soporadara/n8n_automation.git) with AnyDesk remote control.

Execute every step carefully in order and verify each step before moving on:

STEP 1 — SYSTEM PACKAGES & RUNTIME (PHP 8.3, COMPOSER, NODE 20, POSTGRESQL, GIT)
- Run `sudo apt update && sudo apt upgrade -y`
- Install: git, curl, unzip, zip, sqlite3, postgresql, postgresql-contrib, php8.3, php8.3-cli, php8.3-sqlite3, php8.3-pgsql, php8.3-mbstring, php8.3-xml, php8.3-curl, php8.3-zip, php8.3-gd, php8.3-bcmath, composer, build-essential, ufw.
- Install Node.js 20 LTS (via NodeSource) and install `n8n` globally (`sudo npm install -g n8n`).
- Verify `php -v`, `composer -V`, `node -v`, `n8n --version`, and `psql --version`.

STEP 2 — PREVENT SLEEP, KEEP WI-FI AWAKE & CONFIGURE ANYDESK (XORG)
- Disable sleep/suspend/hibernate:
  `sudo systemctl mask sleep.target suspend.target hibernate.target hybrid-sleep.target`
- Configure `/etc/systemd/logind.conf` with `HandleLidSwitch=ignore` and `HandleLidSwitchExternalPower=ignore`, then restart `systemd-logind`.
- Disable Wi-Fi power saving in `/etc/NetworkManager/conf.d/wifi-powersave-off.conf` (`[connection]\nwifi.powersave = 2`) and restart NetworkManager.
- Ensure Xorg is enabled in `/etc/gdm3/custom.conf` (`WaylandEnable=false`) so AnyDesk unattended access never shows a black screen.
- Check if AnyDesk is installed; if not, install the official AnyDesk `.deb` package and verify `systemctl is-active anydesk`.
- Set timezone to Cambodia Time: `sudo timedatectl set-timezone Asia/Phnom_Penh`.

STEP 3 — CLONE & BOOTSTRAP `kiuQ Automation`
- Clone `https://github.com/soporadara/n8n_automation.git` into `~/kiuq_automation` (if already cloned, pull latest `main`).
- Run `composer install --no-interaction`.
- Create `.env` from `.env.example`, set:
  - `APP_NAME="kiuQ Automation"`
  - `APP_TIMEZONE=Asia/Phnom_Penh`
  - `DB_CONNECTION=sqlite`
  - `N8N_STUDIO_URL=http://127.0.0.1:5679`
- Create `database/database.sqlite`, run `php artisan key:generate`, `php artisan migrate --force`, and seed the admin account (`soporadara@kiuq.com`) if not present.
- Ensure `chmod +x scripts/kiuq-autonomous-runner.sh` and `chmod -R 775 storage bootstrap/cache public/generated-websites`.

STEP 4 — POSTGRESQL DATABASE FOR LOCAL n8n (`:5679`)
- Create PostgreSQL role `kiuq` with password `local_dev_password` and database `n8n` owned by `kiuq`.
- Import the workflows from `All_update/kiuq-n8n/workflows/impossible-machinery/` into local n8n.

STEP 5 — INSTALL ANTIGRAVITY (`agy` CLI) & SIGN IN
- Verify if `agy` CLI is installed (`which agy` or `~/.local/bin/agy`).
- If not installed, guide me to install and sign in to `agy` CLI so full-access background website & blog generation works.

STEP 6 — CREATE 3 AUTO-START SYSTEMD SERVICES (SURVIVE REBOOTS & POWER LOSS)
Create and enable these 3 systemd services running as my Linux user (`$USER`), with `Restart=always` and `RestartSec=5`:
1. `kiuq-web.service`: runs `php artisan serve --host=0.0.0.0 --port=8095` in `~/kiuq_automation`
2. `kiuq-scheduler.service`: runs `php artisan schedule:work` in `~/kiuq_automation` (with `HOME`, `PATH` including `~/.local/bin`, and `TZ=Asia/Phnom_Penh`)
3. `kiuq-n8n.service`: runs `n8n start` on `N8N_HOST=0.0.0.0`, `N8N_PORT=5679`, `GENERIC_TIMEZONE=Asia/Phnom_Penh`, `TZ=Asia/Phnom_Penh`, `DB_TYPE=postgresdb` (connecting to `127.0.0.1:5432`, db `n8n`, user `kiuq`).

STEP 7 — FIREWALL & LAN ACCESS VERIFICATION
- Open LAN ports in UFW: `sudo ufw allow 8095/tcp` and `sudo ufw allow 5679/tcp` (if UFW is enabled).
- Verify all 3 systemd services are `active (running)`.
- Curl `http://127.0.0.1:8095/login` and `http://127.0.0.1:5679/` and confirm HTTP 200.
- Print my laptop's Wi-Fi LAN IP address so I can open `http://<LAPTOP_IP>:8095` from my main computer/phone AND control the laptop via AnyDesk.
```

---

## 4. Quick Manual One-Shot Commands (If You Prefer Running Directly in Terminal)

```bash
# 1. Timezone & No-Sleep + Wi-Fi Always-On
sudo timedatectl set-timezone Asia/Phnom_Penh
sudo systemctl mask sleep.target suspend.target hibernate.target hybrid-sleep.target
printf "[connection]\nwifi.powersave = 2\n" | sudo tee /etc/NetworkManager/conf.d/wifi-powersave-off.conf
sudo sed -i 's/^#WaylandEnable=false/WaylandEnable=false/' /etc/gdm3/custom.conf

# 2. Core Dependencies
sudo apt update && sudo apt install -y git curl unzip zip sqlite3 postgresql postgresql-contrib \
  php8.3 php8.3-cli php8.3-sqlite3 php8.3-pgsql php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip php8.3-gd php8.3-bcmath composer
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install -y nodejs
sudo npm install -g n8n

# 3. Clone kiuQ Automation
git clone https://github.com/soporadara/n8n_automation.git ~/kiuq_automation
cd ~/kiuq_automation
composer install --no-interaction
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate --force
chmod +x scripts/kiuq-autonomous-runner.sh
```

After running the services, open **`http://<YOUR_LAPTOP_WIFI_IP>:8095`** from any device on your Wi-Fi, or connect via **AnyDesk** anytime to monitor Live Monitor, File Manager, and Real-Time Alerts!
