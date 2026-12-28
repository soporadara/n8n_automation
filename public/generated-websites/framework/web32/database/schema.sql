-- ============================================================================
-- TYPHON MZVT Zero-Radius Tri-Loader (web32) — Complete Website Database Schema & Initial Seed
-- Domain: web32.local | Class: Class 1 | Mode: landing | Platform: framework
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
('site_slug', 'web32'),
('brand_name', 'TYPHON MZVT Zero-Radius Tri-Loader'),
('domain', 'web32.local'),
('website_class', 'Class 1'),
('site_mode', 'landing'),
('ecwid_store_id', '80100025'),
('ecwid_clean_urls', 'true');

INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-MZVT','New TYPHON MZVT Compact Tri-Wheel Loader 22.1 HP Honda GX690 V-Twin Gas Engine, 360° Steering, 772 lb Load Capacity','TYPHON Wheel Loader','SKU: TYPH-MZVT',7999.00,'868827559','["Weight: 772 lb","Engine: Honda GX690","Power: 22.1 HP"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868827559\/6294397622.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868827559\/6294381094.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868827559\/6294402343.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868827559\/6294402349.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868827559\/6294397586.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868827559\/6294451800.jpg"]','The TYPHON MZVT combines a EPA Certified 22.1 HP Honda GX690 V-Twin engine with 360° steering for precise operation in tight work areas. With 772 lb lifting capacity, a 7.06 ft³ bucket, and 7.5 MPH travel speed, it delivers strong productivity for demanding material-handling tasks. Its hydrostatic drive, 4-function joystick, and 5.5 GPM hydraulic system provide smooth, responsive control for');