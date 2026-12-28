-- ============================================================================
-- TYPHON Vigor Commercial Forklifts (web34) — Complete Website Database Schema & Initial Seed
-- Domain: web34.local | Class: Class 1 | Mode: ecommerce | Platform: framework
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
('site_slug', 'web34'),
('brand_name', 'TYPHON Vigor Commercial Forklifts'),
('domain', 'web34.local'),
('website_class', 'Class 1'),
('site_mode', 'ecommerce'),
('ecwid_store_id', '80100025'),
('ecwid_clean_urls', 'true');

INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-0614B','New 2025 TYPHON VIGOR 3.0 Blue Electric Forklift 3 Ton','TYPHON Forklift','SKU: TYPH-0614B',13648.95,'722911370','["Weight: 3 Ton"]','[]','New 2025 TYPHON VIGOR 3.0 Blue Electric Forklift—3Ton: Eco-friendly, compact, and powerful for efficient heavy-duty lifting and material handling.');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-0612B','New 2025 TYPHON VIGOR 2 Blue Electric Forklift 2 Ton Lifter','TYPHON Forklift','SKU: TYPH-0612B',11548.74,'722911350','["Weight: 2 Ton"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/722911350\/4754993631.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/722911350\/4755975133.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/722911350\/4766240647.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/722911350\/4766252066.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/722911350\/4766240642.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/722911350\/4754931464.jpg"]','New 2025 TYPHON VIGOR 2 Blue Electric Forklift – 2 Ton Lifter: Compact, eco‑friendly, and powerful for smooth material handling in tight U.S. warehouses');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-0611B','New 2025 TYPHON VIGOR 1.5 Blue Electric Forklift 1.5 Ton','TYPHON Forklift','SKU: TYPH-0611B',10498.95,'722911348','["Weight: 5 Ton"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/722911348\/4754993581.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/722911348\/4755973648.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/722911348\/4766252046.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/722911348\/4766240632.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/722911348\/4754993571.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/722911348\/4754993591.jpg"]','New 2025 TYPHON VIGOR 1.5 Blue Electric Forklift – 1.5 Ton: Compact, eco-friendly, and efficient for smooth lifting and material handling operations.');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-0613B','New 2025 TYPHON VIGOR 1.5 Electric Forklift—1.5 Ton','TYPHON Forklift','SKU: TYPH-0613B',12598.95,'722902104','["Weight: 5 Ton"]','[]','New 2025 TYPHON VIGOR 1.5 Electric Forklift—1.5 Ton, eco-friendly, compact, and powerful for efficient lifting and material handling in tight warehouse spaces.');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-0611','New 2025 TYPHON VIGOR 1.5 Electric Forklift 1.5 Ton','TYPHON Forklift','SKU: TYPH-0611',11338.74,'715997755','["Weight: 5 Ton"]','[]','New 2025 TYPHON VIGOR 1.5 Electric Forklift—1.5 Ton, an efficient, eco-friendly, and compact solution for lifting and material handling in tight spaces.');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-0612','New 2025 TYPHON VIGOR 2 Electric Forklift 2 Ton Lifter','TYPHON Forklift','SKU: TYPH-0612',12598.74,'715997254','["Weight: 2 Ton"]','[]','New 2025 TYPHON VIGOR 2 Electric Forklift – 2 Ton Lifter: Eco-friendly, compact, and powerful for efficient lifting and material handling tasks.');