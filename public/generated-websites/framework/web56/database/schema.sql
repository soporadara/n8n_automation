-- ============================================================================
-- TYPHON TERROR XVII PRO Mini Excavator Direct (web56) — Complete Website Database Schema & Initial Seed
-- Domain: web56.local | Class: Class 1 | Mode: ecommerce | Platform: framework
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
('site_slug', 'web56'),
('brand_name', 'TYPHON TERROR XVII PRO Mini Excavator Direct'),
('domain', 'web56.local'),
('website_class', 'Class 1'),
('site_mode', 'ecommerce'),
('ecwid_store_id', '80100025'),
('ecwid_clean_urls', 'true');

INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-1701G Pro','TYPHON TERROR XVII PRO 3,800 lb Mini Excavator - EPA Certified Kubota D902 Diesel Engine with Hydraulic oil cooler and Boom Swing','TYPHON Mini Excavator','SKU: TYPH-1701G Pro',11999.00,'869391129','["Weight: 3,800 lb","Engine: Kubota D902","Open ROPS Canopy","Boom Swing"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/869391129\/6304346287.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/869391129\/6304296248.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/869391129\/6304354504.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/869391129\/6304346281.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/869391129\/6304354510.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/869391129\/6304296242.jpg"]','Meet the TYPHON TERROR XVII PRO, a 3,800 lb mini excavator built for demanding construction, landscaping, agriculture, forestry, demolition, and property-improvement work. With a reliable Kubota diesel engine, protected hydraulics, precise controls, and a comfortable operator station, it delivers the stability, digging power, and attachment versatility needed to keep tough jobs moving. 01. Kubota');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-1702G Pro','TYPHON TERROR XVII PRO Prestige 4,000 lb Mini Excavator with Kubota D902 Diesel Engine, Boom Swing, A/C & Heater','TYPHON Mini Excavator','SKU: TYPH-1702G Pro',13499.00,'866207519','["Weight: 4,000 lb","Engine: Kubota D902","Enclosed Cabin \u00b7 A\/C & Heat","Boom Swing"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/866207519\/6271865735.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/866207519\/6271865723.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/866207519\/6271865729.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/866207519\/6271870056.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/866207519\/6271870062.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/866207519\/6271878109.jpg"]','The TYPHON TERROR XVII PRO PRESTIGE combines trusted Kubota diesel power, a premium climate-controlled cabin, advanced hydraulics, strong digging capability, and attachment versatility into one professional compact excavator. Whether you''re handling construction, trenching, landscaping, utility work, property development, or material handling, the TERROR XVII PRO PRESTIGE is built to help you work');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-1702B Pro','TYPHON TERROR XVII PRO Prestige Edition – Enclosed Mini Excavator with AC, Heater & Ergonomic Comfort','TYPHON Mini Excavator','SKU: TYPH-1702B Pro',13499.00,'846539503','["Weight: 4000 lb","Enclosed Cabin \u00b7 A\/C & Heat"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/846539503\/5874802223.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/846539503\/5874802132.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/846539503\/5874802144.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/846539503\/5874802138.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/846539503\/5874805392.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/846539503\/5874802150.jpg"]','Introducing the new TYPHON TERROR XVII PRO Prestige Edition. With an operating weight of 4000 lb, this enclosed-cabin mini excavator brings the stability, strength, and toughness your hardest jobs demand. Upgraded protection, refined hydraulics, and a fully enclosed operator station work together to take on punishing conditions with confidence. Reinforced components and added hydraulic shielding');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-1702R Pro','TYPHON TERROR XVII PRO Prestige Edition  4000 lb Enclosed Mini Excavator with Kubota Power & Advanced Hydraulics','TYPHON Mini Excavator','SKU: TYPH-1702R Pro',13499.00,'846539501','["Weight: 4000 lb","Engine: Kubota Power","Enclosed Cabin \u00b7 A\/C & Heat"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/846539501\/5874805308.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/846539501\/5874805254.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/846539501\/5874805260.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/846539501\/5874802030.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/846539501\/5874802024.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/846539501\/5874805266.jpg"]','Introducing the new TYPHON TERROR XVII PRO Prestige Edition. With an operating weight of 4,000 lb, this enclosed-cabin mini excavator brings the stability, strength, and toughness your hardest jobs demand. Upgraded protection, refined hydraulics, and a fully enclosed operator station work together to take on punishing conditions with confidence. Reinforced components and added hydraulic shielding');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-1702Y Pro','TYPHON TERROR XVII PRO Prestige Edition Mini Excavator 4000LB Kubota D902 Diesel, Enclosed Cab with AC/Heat, Hydraulic Thumb','TYPHON Mini Excavator','SKU: TYPH-1702Y Pro',13499.00,'846532763','["Weight: 4000LB","Engine: Kubota D902","Enclosed Cabin \u00b7 A\/C & Heat","Hydraulic Thumb"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/846532763\/5874781804.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/846532763\/5874756236.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/846532763\/5874781755.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/846532763\/5874781761.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/846532763\/5874757156.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/846532763\/5874781773.jpg"]','Introducing the new TYPHON TERROR XVII PRO Prestige Edition. With an operating weight of 4000 lb, this enclosed-cabin mini excavator brings the stability, strength, and toughness your hardest jobs demand. Upgraded protection, refined hydraulics, and a fully enclosed operator station work together to take on punishing conditions with confidence. Reinforced components and added hydraulic shielding');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-1701B Pro','New TYPHON TERROR XVII PRO 3800 lb Mini Excavator – Kubota Diesel, Premium Hydraulics, 14kN Dig Force, Boom Swing','TYPHON Mini Excavator','SKU: TYPH-1701B Pro',11999.00,'845375002','["Weight: 3800 lb","Engine: Kubota Diesel","Power: 14kN","Open ROPS Canopy"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/845375002\/5858787376.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/845375002\/5858477983.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/845375002\/5858787256.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/845375002\/5858471244.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/845375002\/5858787262.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/845375002\/5858801775.jpg"]','Meet the New TYPHON TERROR XVII PRO with an operating weight of 3,800 lb, this mini excavator delivers the stability, power, and durability required for demanding jobs. Featuring upgraded protection, refined hydraulics, and enhanced operator comfort, this machine is engineered to tackle tough conditions with confidence. Reinforced components and hydraulic protection help maximize uptime, while the');