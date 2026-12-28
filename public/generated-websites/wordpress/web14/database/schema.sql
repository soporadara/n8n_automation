-- ============================================================================
-- TYPHON TERROR XIX Heavy Compact Excavator (web14) — Complete Website Database Schema & Initial Seed
-- Domain: web14.local | Class: Class 1 | Mode: ecommerce | Platform: wordpress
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
('site_slug', 'web14'),
('brand_name', 'TYPHON TERROR XIX Heavy Compact Excavator'),
('domain', 'web14.local'),
('website_class', 'Class 1'),
('site_mode', 'ecommerce'),
('ecwid_store_id', '80100025'),
('ecwid_clean_urls', 'true');

INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-1902','TYPHON TERROR XIX Prestige AC/Heater Cabin Mini Excavator 4200lbs 20.4 HP Kubota D902 with Boom Swing, Retractable Tracks','TYPHON Mini Excavator','SKU: TYPH-1902',16999.00,'799468415','["Weight: 4200lbs","Engine: Kubota D902","Power: 20.4 HP","Enclosed Cabin \u00b7 A\/C & Heat"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/799468415\/5676873416.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/799468415\/6204138970.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/799468415\/5676873314.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/799468415\/5676866825.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/799468415\/5676866843.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/799468415\/5676866837.jpg"]','sites, orchards, gardens, farms, landscaping, and any job that requires consistent productivity, agility, and maneuverability in constrained spaces. TYPHON TERROR XIX Prestige Key Feature: 1. Ideal for Tight-Space Tasks: The TERROR XIX Prestige mini excavator is engineered for confined locations and precise operation. Its retractable tracks (1000–1300 mm), boom swing, and rotary motors allow');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-1901 PRO','TYPHON TERROR XIX STORM Mini Excavator – 4000lbs Trench Digger with Boom Swing, Canopy, Retractable Tracks','TYPHON Mini Excavator','SKU: TYPH-1901 PRO',15499.00,'657733569','["Weight: 4000lbs","Open ROPS Canopy","Boom Swing"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/657733569\/5346351519.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/657733569\/5372815658.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/657733569\/5372815622.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/657733569\/5372815628.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/657733569\/5420511713.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/657733569\/5372777494.jpg"]','Designed for Small Projects: The TYPHON TERROR XIX STORM yard excavator was specially engineered for small construction projects, featuring a compact but reliable design that ensures easy maneuverability in small areas, including farms, gardens, public spaces, parks, orchards, farms, and more! Wide Range of Uses: Thanks to its compact and user-friendly design as well as a flexible swing boom, this');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-0121G PRO','TYPHON TERROR XI 1.1 Ton Mini Excavator with Briggs & Stratton USA Engine, Hydraulic Oil Cooler, Boom Swing & Double-Sided Throttle Valve','TYPHON Mini Excavator','SKU: TYPH-0121G PRO',5999.00,'871445017','["Weight: 1 Ton","Engine: Briggs & Stratton","Power: 13.5 HP","Boom Swing"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/871445017\/6324002626.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/871445017\/6323965434.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/871445017\/6323965440.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/871445017\/6323965446.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/871445017\/6323992555.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/871445017\/6323980205.jpg"]','The TYPHON Terror XI 1.1 Ton Mini Excavator is a compact digging machine designed for landscaping, property maintenance, trenching, garden projects, and light construction work. Powered by a 13.5 HP Briggs & Stratton engine, it combines practical digging performance with a narrow 33.46-inch overall width, making it suitable for confined spaces where larger excavators may be difficult to maneuver.');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-1701G Pro','TYPHON TERROR XVII PRO 3,800 lb Mini Excavator - EPA Certified Kubota D902 Diesel Engine with Hydraulic oil cooler and Boom Swing','TYPHON Mini Excavator','SKU: TYPH-1701G Pro',11999.00,'869391129','["Weight: 3,800 lb","Engine: Kubota D902","Open ROPS Canopy","Boom Swing"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/869391129\/6304346287.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/869391129\/6304296248.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/869391129\/6304354504.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/869391129\/6304346281.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/869391129\/6304354510.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/869391129\/6304296242.jpg"]','Meet the TYPHON TERROR XVII PRO, a 3,800 lb mini excavator built for demanding construction, landscaping, agriculture, forestry, demolition, and property-improvement work. With a reliable Kubota diesel engine, protected hydraulics, precise controls, and a comfortable operator station, it delivers the stability, digging power, and attachment versatility needed to keep tough jobs moving. 01. Kubota');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-30','TYPHON TERROR III 6000 lb Mini Excavator with Kubota Diesel Retractable Tracks','TYPHON Mini Excavator','SKU: TYPH-30',28999.00,'866208511','["Weight: 6000 lb","Engine: Kubota Diesel","Enclosed Cabin \u00b7 A\/C & Heat"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/866208511\/6271899513.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/866208511\/6271878239.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/866208511\/6271870212.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/866208511\/6271878245.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/866208511\/6271878249.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/866208511\/6271899501.jpg"]','Shop the TYPHON TERROR III 6000 lb mini excavator with Kubota D1105 diesel, retractable rubber tracks, zero-tail swing, 360° rotation and AC/heater cabin.');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-40','TYPHON Terror IV PROPACT Series - 9,000 lb Mini Excavator with Kubota D1703 3-Cylinder Diesel Engine, AC/Heater Cabin, Dual Speed Control & Metal Track','TYPHON Mini Excavator','SKU: TYPH-40',38999.00,'866207523','["Weight: 9,000 lb","Engine: Kubota D1703","Enclosed Cabin \u00b7 A\/C & Heat"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/866207523\/6271899723.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/866207523\/6271896224.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/866207523\/6271901619.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/866207523\/6271899705.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/866207523\/6271896242.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/866207523\/6271899711.jpg"]','Compact 9,000 lb Terror IV mini excavator with Kubota diesel, Zero Tail Swing & AC/heater cabin. Built for tight-space digging. Get a quote today.');