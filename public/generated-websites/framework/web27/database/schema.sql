-- ============================================================================
-- TYPHON STOMP V900 Track Loader Direct (web27) — Complete Website Database Schema & Initial Seed
-- Domain: web27.local | Class: Class 1 | Mode: landing | Platform: framework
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
('site_slug', 'web27'),
('brand_name', 'TYPHON STOMP V900 Track Loader Direct'),
('domain', 'web27.local'),
('website_class', 'Class 1'),
('site_mode', 'landing'),
('ecwid_store_id', '80100025'),
('ecwid_clean_urls', 'true');

INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-V900G','TYPHON STOMP V900 1.4 Ton Mini Skid Steer Track Loader - EPA Kubota D1105 25HP Diesel Power, 3-Pump Hydraulic System & Dual Auxiliary','TYPHON Skid Steer Loader','SKU: TYPH-V900G',11499.00,'876040265','["Weight: 4 Ton","Engine: Kubota D1105","Power: 25HP"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/876040265\/6382809202.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/876040265\/6382817386.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/876040265\/6382817316.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/876040265\/6382817333.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/876040265\/6382807440.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/876040265\/6382817327.jpg"]','The TYPHON STOMP V900 Mini Track Loader delivers professional-grade performance in a compact, maneuverable design. Powered by a 25 HP Kubota D1105 three-cylinder, water-cooled diesel engine and weighing approximately 1.4 tons, it combines dependable power, impressive lifting capability, and advanced hydraulic versatility for demanding jobs. With an overall width of just 35.9 inches, the V900');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-V900Y','TYPHON STOMP V900  1.4-Ton Compact Track Loader Skid Steer with 25HP Kubota Diesel Engine 1,102 lb Max Load','TYPHON Skid Steer Loader','SKU: TYPH-V900Y',11499.00,'849060904','["Weight: 1,102 lb","Engine: Kubota Diesel","Power: 25HP"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/849060904\/5894215156.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/849060904\/5926533101.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/849060904\/5894215198.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/849060904\/5926532852.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/849060904\/5984980245.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/849060904\/5926532858.jpg"]','Powered by the Kubota D1105 25HP three-cylinder water-cooled diesel engine and built to a 1.4-ton operating weight, the Typhon Stomp V900 is a professional-grade mini track loader that delivers genuine commercial capability where full-size equipment simply doesn''t fit. At just 35.9 inches wide, it easily passes through standard gates and confined work areas while providing the lifting power,');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-V900B','Brand New TYPHON STOMP V900  Mini Track Loader  Kubota D1105 25HP Diesel  Stand-On Skid Steer EPA / EU Stage V','TYPHON Skid Steer Loader','SKU: TYPH-V900B',11499.00,'849057653','["Engine: Kubota D1105","Power: 25HP"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/849057653\/5927664003.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/849057653\/5926532816.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/849057653\/5926533590.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/849057653\/5926533584.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/849057653\/5926534340.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/849057653\/5985288580.jpg"]','Powered by the Kubota D1105 25HP three-cylinder water-cooled diesel engine and built to a 1.4-ton operating weight, the Typhon Stomp V900 is a professional-grade mini track loader that delivers genuine commercial capability where full-size equipment simply doesn''t fit. At just 35.9 inches wide, it easily passes through standard gates and confined work areas while providing the lifting power,');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-V900R','Brand New TYPHON STOMP V900 1.4 Ton Mini Track Loader Skid Steer w Dual Auxiliary Hydraulics & Kubota D1105 25HP USA Engine','TYPHON Skid Steer Loader','SKU: TYPH-V900R',11499.00,'849053936','["Weight: 4 Ton","Engine: Kubota D1105","Power: 25HP"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/849053936\/5894148739.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/849053936\/5926533602.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/849053936\/5894227035.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/849053936\/5926533608.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/849053936\/5926533094.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/849053936\/5985288526.jpg"]','Powered by the Kubota D1105 25HP three-cylinder water-cooled diesel engine and built to a 1.4-ton operating weight, the Typhon Stomp V900 is a professional-grade mini track loader that delivers genuine commercial capability where full-size equipment simply doesn''t fit. At just 35.9 inches wide, it easily passes through standard gates and confined work areas while providing the lifting power,');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-0501R PRO','TYPHON STOMP 501 PRO Compact Skid Steer Loader - 23 HP at 3600 RPM Briggs & Stratton EPA Certified Engine with 992 lb of Maximum Lifting Force','TYPHON Skid Steer Loader','SKU: TYPH-0501R PRO',8083.95,'868932729','["Weight: 992 lb","Engine: Briggs & Stratton","Power: 23 HP"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868932729\/6297757114.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868932729\/6377322042.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868932729\/6297772638.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868932729\/6297700968.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868932729\/6307951537.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868932729\/6297722161.jpg"]','Some jobs don''t wait, and neither should your machine. The TYPHON STOMP 501 PRO in commanding Red brings raw power and tight-space agility to every worksite, so you can push through tough material moves that stall larger, clumsier equipment. At an operating weight of 2000 lb, it plants itself firmly for stable lifting yet stays nimble enough to work where full-size loaders never fit. The bold Red');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-0502R PRO','TYPHON STOMP 502 PRO Compact Skid Steer Loader - EPA Certified Honda GX690 22.1 HP, 992 lb Max Lift, Stand-On with Professional 3-pump / 3-valve system','TYPHON Skid Steer Loader','SKU: TYPH-0502R PRO',8083.95,'868926703','["Weight: 992 lb","Engine: Honda GX690","Power: 22.1 HP"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868926703\/6297591735.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868926703\/6377307191.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868926703\/6297656156.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868926703\/6307943283.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868926703\/6297687548.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/868926703\/6297656162.jpg"]','When access is tight but the workload is not, the STOMP 502 PRO is ready to go to work. From landscaping and material handling to construction and property maintenance, this compact powerhouse delivers the power, hydraulic performance, lifting strength, and maneuverability you need to get the job done faster. EPA Certified for the U.S. market, the STOMP 502 PRO is built to deliver dependable');