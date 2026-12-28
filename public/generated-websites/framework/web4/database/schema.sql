-- ============================================================================
-- TERROR XVII STORM Direct (web4) — Complete Website Database Schema & Initial Seed
-- Domain: web4.local | Class: Class 1 | Mode: landing | Platform: framework
-- Compatible with MySQL 8+ / MariaDB / PostgreSQL / SQLite
-- ============================================================================

CREATE TABLE IF NOT EXISTS site_settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS site_products (
    id INTEGER PRIMARY KEY AUTO_INCREMENT,
    sku VARCHAR(64) NOT NULL UNIQUE,
    name VARCHAR(200) NOT NULL,
    category VARCHAR(100) NOT NULL,
    badge VARCHAR(100),
    price_usd DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    ecwid_product_id VARCHAR(64),
    specs_json TEXT,
    images_json TEXT,
    description TEXT,
    is_featured TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS site_blog_posts (
    id INTEGER PRIMARY KEY AUTO_INCREMENT,
    slug VARCHAR(160) NOT NULL UNIQUE,
    seo_title VARCHAR(180) NOT NULL,
    meta_description VARCHAR(255),
    body_html LONGTEXT,
    status VARCHAR(20) NOT NULL DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS site_quote_inquiries (
    id INTEGER PRIMARY KEY AUTO_INCREMENT,
    customer_name VARCHAR(150) NOT NULL,
    customer_email VARCHAR(180) NOT NULL,
    product_sku VARCHAR(64),
    delivery_zip VARCHAR(32),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_slug', 'web4'),
('brand_name', 'TERROR XVII STORM Direct'),
('domain', 'web4.local'),
('website_class', 'Class 1'),
('site_mode', 'landing'),
('ecwid_store_id', '80100025'),
('ecwid_clean_urls', 'true');

INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TERROR XVII STORM','TYPHON TERROR XVII STORM — Canopy Edition','Flagship 1.8T Mini Excavator','Kubota D902 · 86.5" Dig',12900.00,'689120201','["Weight: 3,800 lb (1.7T)","Engine: 15.8\/20.4 HP Kubota D902","Dig Depth: 86.5 in","Hydraulics: 2,610 PSI Dual Aux"]','["..\/_assets\/terror-iii-model.png","..\/_assets\/excavator-crisp.png","..\/_assets\/kuvuo-27-cab-and-controls.webp","..\/_assets\/v900-hydraulic-valve-inset.webp","..\/_assets\/v900-protective-side-guards.webp"]','Commercial 1.7–1.8 ton mini excavator powered by an EPA-certified Japanese Kubota D902 3-cylinder diesel engine, 14 kN breakout force, hydraulic pilot joysticks, compact tail swing, 16-inch bucket, dozer blade, and hydraulic thumb clip.');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TERROR XVII STORM CABIN','TYPHON TERROR XVII STORM — Enclosed Cabin AC','All-Weather Cabin Excavator','Enclosed ROPS Cabin · 4,000 lb',15800.00,'689120202','["Weight: 4,000 lb (1.8T)","Engine: Kubota D902 Diesel","Dig Depth: 86.5 in","Controls: Pilot Joysticks"]','["..\/_assets\/kuvuo-27-cab-and-controls.webp","..\/_assets\/terror-iii-model.png","..\/_assets\/excavator-crisp.png","..\/_assets\/v900-hydraulic-system.webp","..\/_assets\/v900-kubota-d1105-engine.webp"]','All-season enclosed cabin configuration of the TERROR XVII STORM with high-visibility glass, pilot controls, dual auxiliary hydraulic circuits, and standard 400mm bucket + thumb.');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TERROR XVII STORM BUNDLE','TERROR XVII STORM Pro Contractor Bundle','Excavator + 4 Attachments','Thumb + Auger + 2 Buckets',14600.00,'689120203','["Dual Aux: 2,610 PSI","Includes: Hydraulic Thumb","Includes: Post-Hole Auger","Warranty: 1-Year USA"]','["..\/_assets\/excavator-crisp.png","..\/_assets\/v900-hydraulic-valve-inset.webp","..\/_assets\/terror-iii-model.png","..\/_assets\/v900-triangular-track-system.webp","..\/_assets\/v900-delivery-4colors.jpg"]','Jobsite-ready TERROR XVII STORM bundle with factory-mounted hydraulic thumb, narrow utility trenching bucket, 16-inch digging bucket, and hydraulic auger kit.');