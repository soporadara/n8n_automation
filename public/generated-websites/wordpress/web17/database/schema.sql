-- ============================================================================
-- TYPHON KUVUO 4.0 Mini Excavator Hub (web17) — Complete Website Database Schema & Initial Seed
-- Domain: web17.local | Class: Class 1 | Mode: ecommerce | Platform: wordpress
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
('site_slug', 'web17'),
('brand_name', 'TYPHON KUVUO 4.0 Mini Excavator Hub'),
('domain', 'web17.local'),
('website_class', 'Class 1'),
('site_mode', 'ecommerce'),
('ecwid_store_id', '80100025'),
('ecwid_clean_urls', 'true');

INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-KUVUO25','TYPHON KUVUO 2.5 KONSTRUCTZ Series - 2.5 Ton Open Canopy Mini Excavator EPA Kubota D1105 Diesel Engine with Retractable Steel Tracks and Piston Pump','TYPHON Mini Excavator','SKU: TYPH-KUVUO25',19900.00,'877683286','["Weight: 5 Ton","Engine: Kubota D1105","Power: 19 HP","Open ROPS Canopy"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/877683286\/6405098886.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/877683286\/6405091474.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/877683286\/6405091480.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/877683286\/6405103258.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/877683286\/6405098874.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/877683286\/6405102525.jpg"]','The TYPHON KUVUO 2.5 KONSTRUCTZ Series Mini Excavator combines compact design with dependable excavation performance in a 5,000 lb operating weight. Powered by an EPA-certified Kubota D1105 three-cylinder diesel engine, it delivers 19 HP rated output and up to 25 HP, providing reliable power for demanding digging and lifting tasks. Designed for restricted access, the KUVUO 2.5 features retractable');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-KUVUO27','TYPHON KUVUO 2.7 Mini Excavator Konstructz Series - 2.7 Ton with Kubota D1105, Enclosed Cab A/C & Heater, Retractable Metal Tracks, Full Pilot Controls and 2 Speed Travel','TYPHON Mini Excavator','SKU: TYPH-KUVUO27',21900.00,'869810726','["Weight: 7 Ton","Engine: Kubota D1105","Enclosed Cabin \u00b7 A\/C & Heat"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/869810726\/6557827748.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/869810726\/6557836000.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/869810726\/6557830896.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/869810726\/6557827714.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/869810726\/6557827720.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/869810726\/6557827994.jpg"]','Introducing the TYPHON KUVUO 2.7 Mini Excavator, part of the KONSTRUCTZ Series, a 5,300 lbs mini excavator designed to bring power, comfort, versatility, and efficiency to small and medium construction projects. With its compact yet robust design, this machine is engineered for easy maneuverability in restricted spaces while delivering the performance needed for demanding excavation work. Its');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-KUVUO4','TYPHON KUVUO 4.0 four ton cabin mini excavator w Kubota D1703 Diesel engine Metal Tracks, Boom Swing, AC Heater, Hydraulic Control','TYPHON Mini Excavator','SKU: TYPH-KUVUO4',33999.00,'801841001','["Engine: Kubota D1703","Enclosed Cabin \u00b7 A\/C & Heat","Boom Swing"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/801841001\/5673965913.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/801841001\/5673594974.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/801841001\/5673596905.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/801841001\/5673596929.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/801841001\/5673596923.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/801841001\/5673596941.jpg"]','TYPHON KUVUO 4.0 mini excavator is a versatile and reliable machine designed to work efficiently in tight spaces. Its compact size and system allow smooth maneuvering through narrow areas, making it ideal for construction sites, farms, and urban projects. Built for strength and consistent performance, it handles digging, trenching, landscaping, and material handling with ease. The addition of boom');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-4015','TYPHON KUVUO 4.0 Hydraulic Hedge Trimmer Attachment for 4-Ton Mini Excavators – 48-Inch, 35mm Cutting Capacity','TYPHON Attachment','SKU: TYPH-4015',2526.00,'878693277','["TYPHON Genuine USA Stock","1-Year Warranty","48-State Freight"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/878693277\/6421797042.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/878693277\/6421796525.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/878693277\/6421767883.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/878693277\/6421767877.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/878693277\/6421767895.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/878693277\/6421737996.jpg"]','Designed for the TYPHON KUVUO 4.0 Mini Excavator, this hydraulic hedge trimmer attachment is built for trimming hedges, cutting shrubs, and maintaining overgrown vegetation. With a cutting capacity of up to 1.38 inches (35 mm) in diameter, it is suitable for landscaping, property maintenance, vegetation management, and other outdoor maintenance applications. The hydraulic cutting system delivers');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-4006','TYPHON Heavy-Duty Grapple Attachment for KUVUO 4.0 and Other 4 Ton Mini Excavator - Material Handling, Logs, Rocks & Debris','TYPHON Attachment','SKU: TYPH-4006',1996.00,'877815567','["Weight: 4 Ton"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/877815567\/6407572836.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/877815567\/6407436387.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/877815567\/6407532016.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/877815567\/6407532010.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/877815567\/6407459639.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/877815567\/6407436393.jpg"]','Designed for the TYPHON KUVUO 4.0 Mini Excavator, this Grapple Attachment is built for gripping, lifting, and handling irregular materials such as branches, logs, rocks, brush, and construction debris. It is suitable for land clearing, landscaping, construction, property maintenance, and other material-handling applications. The grapple design provides a secure grip on bulky and uneven materials,');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('TYPH-4010','800 mm Hydraulic Tilting Bucket Attachment USA For TYPHON KUVUO 4.0 and Other 4 Ton Mini Excavators','TYPHON Attachment','SKU: TYPH-4010',2002.00,'870844054','["Weight: 4 Ton"]','["https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/870844054\/6379417668.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/870844054\/6317808550.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/870844054\/6317806835.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/870844054\/6317789419.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/870844054\/6317781171.jpg","https:\/\/d2j6dbq0eux0bg.cloudfront.net\/images\/80100025\/products\/870844054\/6317789425.jpg"]','Designed for the TYPHON KUVUO 4.0 Mini Excavator, this 800 mm Tilting Bucket is built for grading, shaping, leveling, ditch cleaning, slope work, landscaping, and other applications where controlled bucket movement is important. The tilting design allows the bucket to adjust its working angle, helping operators create cleaner grades and work more effectively across uneven ground. With a 31.5-inch');