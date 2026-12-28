-- ============================================================================
-- TYPHON Road Roller Compactor USA (web53) — Complete Website Database Schema & Initial Seed
-- Domain: web53.local | Class: Class 1 | Mode: ecommerce | Platform: wordpress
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
('site_slug', 'web53'),
('brand_name', 'TYPHON Road Roller Compactor USA'),
('domain', 'web53.local'),
('website_class', 'Class 1'),
('site_mode', 'ecommerce'),
('ecwid_store_id', '80100025'),
('ecwid_clean_urls', 'true');

INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-0901N','TYPHON Fury 10 Mini Road Roller 1Ton Hydraulic oil B&S 13.5hp gas USA air-cooled','TYPHON Heavy Equipment','SKU: TYPH-0901N',6613.95,'808980252','["Weight: 1Ton","Power: 13.5hp"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/808980252\/5519289457.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/808980252\/5519289359.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/808980252\/5519288872.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/808980252\/5519288848.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/808980252\/5519289389.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/808980252\/5519288908.jpg"]','The TYPHON Fury 10 road roller delivers reliable and efficient compaction on asphalt, soil, and gravel. It features a 1-ton operating weight, providing the perfect balance of power and maneuverability for small-to-medium jobs, designed for road construction, paving, and landscaping, its compact footprint allows smooth operation in confined spaces while maintaining excellent stability. Powered by a');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-0903','TYPHON FURY 20 Mini Road Roller 2Ton Hydraulic Oil Vibratory B&S 23hp USA engine','TYPHON Heavy Equipment','SKU: TYPH-0903',12598.95,'805409009','["Weight: 2Ton","Power: 23hp"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/805409009\/5493861569.png","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/805409009\/5493838829.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/805409009\/5493856778.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/805409009\/5493861503.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/805409009\/5493861563.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/805409009\/5493838871.png"]','The TYPHON Fury 20 Road Roller delivers consistent, effective compaction across asphalt, soil, and gravel. Engineered for road building and landscaping, its sturdy design offers a small footprint for effortless maneuvering. This roller combines powerful hydraulic drive and advanced vibration technology to improve efficiency and reduce the number of passes required. With a high climbing ability and');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-0902N','TYPHON FURY 15 Mini Road Roller 1.5Ton 13.5 hp B&S Gas Engine Hydraulic Steering','TYPHON Heavy Equipment','SKU: TYPH-0902N',8398.95,'804841692','["Weight: 5Ton","Power: 13.5 hp"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/804841692\/5493838811.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/804841692\/5493838763.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/804841692\/5493499133.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/804841692\/5493557396.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/804841692\/5493837106.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/804841692\/5493837112.jpg"]','The TYPHON Fury 15 road roller provides consistent, efficient compaction for roads, highways, driveways, and construction sites. Its durable drums, hydraulic two-wheel drive, and vibration system ensure smooth, uniform compaction on asphalt, soil, and gravel. Powered by a reliable engine, it delivers stable performance, precise control, and ease of operation. User-friendly controls, hydraulic');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-0113','TYPHON TERROR ONE STORM 1 Ton Mini Excavator Trench Digger with Hydraulic Oil Cooler Canopy & Wide Bucket Ideal for Garden, Farm, Park & Road Work Digging, Drilling, Bull-Dozing','TYPHON Attachment','SKU: TYPH-0113',5248.95,'793075010','["Weight: 1 Ton","Power: 13.5hp","Open ROPS Canopy","Hydraulic Thumb"]','[]','Comes with Canopy, Hydraulic Thumb Clip, Hydraulic Oil Cooler, 13.5hp B&S engine. Introducing the TYPHON TERROR ONE STORM Mini Excavator – a 1-ton trench digger equipped with a canopy and a hydraulic thumb clip, designed for small construction projects. This compact powerhouse is engineered for easy maneuverability and superior performance in various settings, including farms, gardens, public');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-0915','TYPHON FURY 1.5 Ton Vibratory Compactor Asphalt Roller USA','TYPHON Heavy Equipment','SKU: TYPH-0915',16378.74,'674523025','["Weight: 5 Ton"]','[]','TYPHON FURY 1.5 Ton Vibratory Compactor Asphalt Roller USA – Powerful and compact for soil and asphalt compaction in roads, driveways, and job sites.');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-0906','TYPHON 10hp EPA B&S FURY Walk behind Vibratory Roller','TYPHON Heavy Equipment','SKU: TYPH-0906',5248.95,'601207310','["Power: 10hp"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/601207310\/5871000024.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/601207310\/3954791468.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/601207310\/3954909360.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/601207310\/3954729499.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/601207310\/3954909375.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/601207310\/3954791473.jpg"]','TYPHON 10HP EPA B&S FURY Walk-Behind Vibratory Roller—Compact and powerful for asphalt and soil compaction in driveways, paths, and small job sites.');