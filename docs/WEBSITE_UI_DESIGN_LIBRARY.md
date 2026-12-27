# Website UI Design Library & Live Portfolio Reference

> Persistent design memory for the ImpossibleMachinery / KIUQ Website Factory (`AiWebsiteBuilderService.php`).

---

## 1. Live Website Portfolio Inventory (Captured from Uploaded Dashboard Screenshots)

| Class | Live Domains (`Status: Live`) | Maintenance Domains | Primary Owners |
|---|---|---|---|
| **1st Class** | `americancompactors.*`, `americanexcavators.org`, `machinery.org`, `miniexcavator.org`, `newexcavatorsforsale.*` | `electricforklift.org`, `newdiggerforsale.com`, `newexcavator.com` | Mr. Dara (Head), Mr. Samnang |
| **2nd Class** | `roadroller.org`, `wheelloaders.org` | `americanforklift.org`, `americanminiexcavators.*`, `machineryusa.online`, `newscissorlift.com`, `skidsteers.org` | Ms. SokHeang, Mr. Samnang, Ms. Sor, Mr. Dara (Head) |
| **5th Class** | `kuvuo.com`, `stonekrusher.com`, `thunderdump.com` | `groundripper.com`, `konstructz.com` | Ms. SokHeang, Mr. Samnang, Ms. Sor, Mr. Dara (Head) |
| **7th Class** | `machineryeu.com`, `stunningmachinery.com` | `happymachinery.com`, `machine2u.com`, `machineryvillage.com` | Mr. Dara (Head), Ms. SokHeang, Ms. Sor, Mr. Samnang |
| **8th Class** | `1excavator.com`, `heavyequipment.wiki`, `mzvt.com` | `skidsteers.online` | Ms. Sor, Mr. Dara (Head), Mr. Samnang, Ms. SokHeang |
| **9th Class** | `excavators.org`, `loader2u.com`, `minexcavator.com` | `liftscissor.com` | Ms. Sor, Mr. Dara (Head), Ms. SokHeang, Mr. Samnang |

### Live Chrome Visual Inspection Status
- **Status:** Pending Chrome Remote Debugging (`chrome://inspect/#remote-debugging` → `DevToolsActivePort` not yet active when browser subagent attempted to attach).
- **Next Step:** Once Remote Debugging is enabled in Chrome, run the live visual audit across all Live domains above and append per-site layout notes, exact color tokens, navigation items, and hero/product-grid screenshots here to expand the builder's design presets.

---

## 2. Active Builder Design Archetypes (`AiWebsiteBuilderService::designArchetypes()`)

1. **`alpine_white` — Alpine White (Swiss Industrial):** Crisp `#ffffff` / `#f8fafc` surface, cobalt `#2563eb` accent, `Plus Jakarta Sans` + `Inter`, top light header, high-trust B2B catalog feel.
2. **`caterpillar_bold` — Heavy Duty Orange (Construction Magazine):** Bold `#111111` black + `#ea580c` safety orange, `Oswald` uppercase industrial headings, sharp `6px` steel corners.
3. **`emerald_pro` — Editorial Stone & Forest (Luxury Direct):** Warm stone `#f5f4f0`, deep forest `#06201a`, emerald `#10b981`, `Playfair Display` serif authority.
4. **`steel_crimson` — American Steel & Crimson (Split Showroom):** Deep navy `#0b162c` + split showroom hero + `#dc2626` crimson CTAs, `Outfit` display typography.
5. **`carbon_studio` — Carbon Studio & Gold (Blueprint Dark):** Deep carbon `#050914`, `#f59e0b` amber gold accent, `Space Grotesk` technical typography, interactive 4-color studio + engineering hotspot pins.

---

## 3. Shared Storefront Conversion Architecture (All Generated `web1`, `web2`, ...)

- **Sequential Naming:** Auto-created as `web1`, `web2`, `web3`... (`public/generated-websites/webN`), with Brand Name, Domain, Class, and Ecwid Store ID editable anytime after creation.
- **2 Platform Options:**
  - **Framework:** Multi-page HTML/CSS/JS + React/Vite scaffold + `.htaccess` + `database/schema.sql`.
  - **WordPress + Plugins:** Full WordPress theme (`wp-theme/webN/`) + bundled `wp-content/plugins/im-machinery-showcase/` plugin + `wp-plugins-manifest.json` + staging `setup-plugins.sh` (`auto_activate: false`) + `database/schema.sql` + `database/wordpress_seed.sql`.
- **Front Products → "See More" → Store Script:** Curated front-page 5-photo product cards with Quick Inspect modal and **"See More →"** buttons routing directly to `shop.html?q=<SKU>` (Full-Menu E-Commerce) or `#ecwid-store` (1-Page Landing) powered by Ecwid Clean URLs (`cleanUrls: true`, zero `#!`) or any custom store embed script.
