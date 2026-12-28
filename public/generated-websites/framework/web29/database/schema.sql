-- ============================================================================
-- TYPHON ThunderDump LIFT Tracked Dumper (web29) — Complete Website Database Schema & Initial Seed
-- Domain: web29.local | Class: Class 1 | Mode: landing | Platform: framework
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
('site_slug', 'web29'),
('brand_name', 'TYPHON ThunderDump LIFT Tracked Dumper'),
('domain', 'web29.local'),
('website_class', 'Class 1'),
('site_mode', 'landing'),
('ecwid_store_id', '80100025'),
('ecwid_clean_urls', 'true');

INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-TD02','TYPHON THUNDERDUMP 180 Wheeled Dumper Konstructz Series Honda GX390 2,866 lb Capacity','TYPHON Heavy Equipment','SKU: TYPH-TD02',6061.66,'865478804','["Weight: 2,866 lb","Engine: Honda GX390","Power: 11 HP"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865478804\/6502195994.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865478804\/6502213810.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865478804\/6502213816.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865478804\/6502213506.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865478804\/6502213512.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865478804\/6502195988.jpg"]','Move heavy materials efficiently across demanding jobsites with the TYPHON THUNDERDUMP 180 Wheeled Dumper, part of the TYPHON Konstructz Series. Powered by a dependable EPA Certified Honda GX390 11 HP engine, this compact all-terrain machine combines a 2,866 lb maximum load capacity, hydraulic high-tip dumping, and a 180° rotating hopper for fast, controlled unloading. Built for farms, orchards,');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-TD01','TYPHON ThunderDump Lift KONSTRUCTZ Series Tracked Dumper, 2,205 lb Load Capacity  Honda GX390 Gas Engine,','TYPHON Heavy Equipment','SKU: TYPH-TD01',6852.59,'865478524','["Weight: 2,205 lb","Engine: Honda GX390"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865478524\/6259125145.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865478524\/6259125121.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865478524\/6259110992.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865478524\/6259110998.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865478524\/6259125127.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/865478524\/6259137760.jpg"]','Meet the ThunderDump Lift from the KONSTRUCTZ SERIES, a compact hauler built to move demanding loads without demanding much space. Its small footprint and strong Honda engine let you get the job done in tight, hard-to-reach areas where bigger machines simply won''t fit. 1. Solid Build, Compact Size At just 1,940 lb, the machine strikes a smart balance between a solid, stable build and easy');