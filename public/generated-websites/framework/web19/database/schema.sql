-- ============================================================================
-- TYPHON StoneKrusher K1 Mobile Crusher (web19) — Complete Website Database Schema & Initial Seed
-- Domain: web19.local | Class: Class 1 | Mode: ecommerce | Platform: framework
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
('site_slug', 'web19'),
('brand_name', 'TYPHON StoneKrusher K1 Mobile Crusher'),
('domain', 'web19.local'),
('website_class', 'Class 1'),
('site_mode', 'ecommerce'),
('ecwid_store_id', '80100025'),
('ecwid_clean_urls', 'true');

INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-K3','TYPHON STONEKRUSHER K3 Tracked Jaw Crusher – 24.8 HP Kubota D1105, 5–10 TPH, Self-Propelled Mobile Rock Crusher','TYPHON Heavy Equipment','SKU: TYPH-K3',25159.82,'865511272','["Engine: Kubota D1105","Power: 24.8 HP"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865511272\/6259240736.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865511272\/6259256173.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865511272\/6259240718.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865511272\/6259249428.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865511272\/6259240724.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865511272\/6259249434.jpg"]','Crush material right where the work is happening. The TYPHON STONEKRUSHER K3 is a compact, self-propelled tracked stone crusher from the KONSTRUCTZ SERIES. Unlike tow-behind crushers, it drives itself across the site for fast, flexible crushing wherever you need it. 1. Compact Dimensions, Practical Mobility The TYPHON STONEKRUSHER K3 pairs a rugged Jaw Crusher with a compact build at 4 tons,');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-K1','TYPHON STONEKRUSHER K1 Compact Rock Crusher  Honda GX390 Towable Jaw Crusher Konstructz Series','TYPHON Heavy Equipment','SKU: TYPH-K1',8699.00,'865508276','["Weight: 1ton","Engine: Honda GX390"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865508276\/6502163238.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865508276\/6502163220.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865508276\/6502195002.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865508276\/6502161246.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865508276\/6502163214.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865508276\/6502163226.jpg"]','Meet the TYPHON STONEKRUSHER K1, a compact 1ton rock crusher in the Konstructz Series, engineered for efficient on-site material processing. Its trailer-mounted design, strong crushing performance, and integrated conveyor allow suitable rock to be processed into usable aggregate directly at the jobsite, reducing material hauling and handling while making better use of excavated stone. 1. Engine');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-K2','TYPHON STONEKRUSHER K2  Konstructz Series Tracked Jaw Crusher 22.1 HP Honda GX690 Heavy-Duty Rock & Concrete','TYPHON Heavy Equipment','SKU: TYPH-K2',10999.00,'865478525','["Engine: Honda GX690","Power: 22.1 HP"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865478525\/6557826535.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865478525\/6557818720.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865478525\/6557823881.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865478525\/6557819944.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865478525\/6557823893.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865478525\/6557823911.jpg"]','The TYPHON STONEKRUSHER K2 - Konstructz Series is a compact tracked jaw crusher engineered to bring crushing capability directly to the jobsite. Combining a EPA Certified Honda GX690 gasoline engine, hydraulic crawler drive, integrated conveyor, and adjustable crushing output, the K2 is built for contractors and operators who need a practical solution for processing rock, stone, concrete, and');