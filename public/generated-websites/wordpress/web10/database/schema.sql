-- ============================================================================
-- TYPHON SPIDER ONE Walking Excavator (web10) — Complete Website Database Schema & Initial Seed
-- Domain: web10.local | Class: Class 1 | Mode: landing | Platform: wordpress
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
('site_slug', 'web10'),
('brand_name', 'TYPHON SPIDER ONE Walking Excavator'),
('domain', 'web10.local'),
('website_class', 'Class 1'),
('site_mode', 'landing'),
('ecwid_store_id', '80100025'),
('ecwid_clean_urls', 'true');

INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-SPIDER','New TYPHON Spider One Mini Excavator - Konstructz Series with Honda GX390 EPA Engine, Towable Design and Full 360-Degree Rotation','TYPHON Mini Excavator','SKU: TYPH-SPIDER',4610.59,'868827561','["Engine: Honda GX390"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868827561\/6557827572.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868827561\/6557826617.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868827561\/6557827560.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868827561\/6557830752.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868827561\/6557827788.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868827561\/6557827566.jpg"]','Meet the TYPHON Spider One from the KONSTRUCTZ SERIES, an EPA Certified compact mini spider excavator built to get real work done in the tightest spaces. Its small frame and dependable Honda engine give you full digging capability where larger machines simply can''t reach. 01. Built to Fit Anywhere Precision engineered for space-restricted projects, the TYPHON Spider One fits where conventional');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-0113','TYPHON TERROR ONE STORM 1 Ton Mini Excavator Trench Digger with Hydraulic Oil Cooler Canopy & Wide Bucket Ideal for Garden, Farm, Park & Road Work Digging, Drilling, Bull-Dozing','TYPHON Attachment','SKU: TYPH-0113',5248.95,'793075010','["Weight: 1 Ton","Power: 13.5hp","Open ROPS Canopy","Hydraulic Thumb"]','[]','Comes with Canopy, Hydraulic Thumb Clip, Hydraulic Oil Cooler, 13.5hp B&S engine. Introducing the TYPHON TERROR ONE STORM Mini Excavator – a 1-ton trench digger equipped with a canopy and a hydraulic thumb clip, designed for small construction projects. This compact powerhouse is engineered for easy maneuverability and superior performance in various settings, including farms, gardens, public');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-0112','TYPHON TERROR ONE Mini Excavator – 1.1 Ton','TYPHON Mini Excavator','SKU: TYPH-0112',7348.95,'697795689','["Weight: 1 Ton"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/697795689\/4555807915.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/697795689\/4555807688.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/697795689\/4555807960.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/697795689\/4555852259.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/697795689\/4555852506.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/697795689\/4555807945.jpg"]','TYPHON TERROR ONE Mini Excavator – 1.1 Ton: Compact, powerful, and efficient for digging, trenching, and landscaping in tight job site conditions.');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-111','TYPHON TERROR ONE STORM Mini Excavator – 1 Ton','TYPHON Mini Excavator','SKU: TYPH-111',6886.74,'658835501','["Weight: 1 Ton"]','[]','TYPHON TERROR ONE STORM Mini Excavator – 1 Ton: Compact, efficient, and versatile for tight-space digging, landscaping, and small construction jobs.');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-PA03','All-in-One 12 PCS Attachment Set Tool Fits 2-3 ton Mini Excavator Terror XXV','TYPHON Attachment','SKU: TYPH-PA03',6298.95,'781178089','["Weight: 3 ton"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/781178089\/5870973450.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/781178089\/5162956340.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/781178089\/5162997008.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/781178089\/5162956345.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/781178089\/5162997038.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/781178089\/5162956325.jpg"]','12-in-1 Mini Excavator Attachment Combo This ultimate attachment package is designed to maximize the versatility of your mini excavator. The set includes 12 essential tools : quick coupler, 250mm trenching bucket, 1000mm plain bucket, rake, ripper, grapple, auger, 800mm tilting bucket, pallet fork, hammer, tree digging blade, and hedge trimmer. Whether you need to dig, rake, rip, lift, cut,');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-5006','Skid Steer Loader 4-in-1 Bucket Attachment USA','TYPHON Attachment','SKU: TYPH-5006',2898.00,'554137955','["TYPHON Genuine USA Stock","1-Year Warranty","48-State Freight"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/554137955\/5870933775.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/554137955\/3603062409.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/554137955\/3856748420.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/554137955\/5038229721.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/554137955\/3603015246.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/554137955\/3834143701.jpg"]','Skid Steer Loader 4-in-1 Bucket Attachment USA – Versatile tool for digging, dozing, loading & grading. Boosts efficiency on landscaping & construction sites.');