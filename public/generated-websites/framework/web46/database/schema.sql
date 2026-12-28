-- ============================================================================
-- TYPHON TERROR XVII PRO Mini Excavator Direct (web46) — Complete Website Database Schema & Initial Seed
-- Domain: web46.local | Class: Class 1 | Mode: ecommerce | Platform: framework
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
('site_slug', 'web46'),
('brand_name', 'TYPHON TERROR XVII PRO Mini Excavator Direct'),
('domain', 'web46.local'),
('website_class', 'Class 1'),
('site_mode', 'ecommerce'),
('ecwid_store_id', '80100025'),
('ecwid_clean_urls', 'true');

INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('320','CAT 320 Excavator','Flagship Skid Steer','Best Seller · 4 Colors',185000.00,'689120101','["Weight: 1,400 kg","Engine: 25 HP Kubota D1105","Lift Cap: 900 lb","Tracks: Triangular Rubber"]','["..\/_assets\/loader-yellow.png","..\/_assets\/v900-compact-track-loader-hero.webp","..\/_assets\/v900-kubota-d1105-engine.webp","..\/_assets\/v900-hydraulic-system.webp","..\/_assets\/v900-triangular-track-system.webp"]','Commercial-grade stand-on compact track loader powered by an EPA-certified Japanese Kubota D1105 diesel engine with universal quick-attach plate.');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('S650','Bobcat S650 Skid Steer','Mini Excavator','Kubota D1105 · 6,000 lb',65000.00,'689120102','["Weight: 2,700 kg","Engine: 25 HP Kubota","Dig Depth: 2.85 m","Cab: Enclosed ROPS"]','["..\/_assets\/terror-iii-model.png","..\/_assets\/excavator-crisp.png","..\/_assets\/kuvuo-27-cab-and-controls.webp","..\/_assets\/v900-hydraulic-valve-inset.webp","..\/_assets\/v900-protective-side-guards.webp"]','Precision-engineered compact mini excavator built for residential trenching, utility work, and landscaping with smooth pilot joystick controls.');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('8FG30','Toyota 3t Forklift','Wheel Loader','4WD Articulated',28000.00,'689120103','["Weight: 3,800 kg","Engine: 50 HP Diesel","Bucket: 0.8 m\u00b3","Colors: 4 Editions"]','["..\/_assets\/loader-red.png","..\/_assets\/loader-blue.png","..\/_assets\/loader-green.png","..\/_assets\/v900-lifting-capacity-poster.webp","..\/_assets\/v900-delivery-4colors.jpg"]','Heavy-duty articulated 4WD front-end wheel loader with high-visibility cabin, hydraulic quick-coupler, and heavy pallet fork compatibility.');
INSERT INTO site_products (sku, name, category, badge, price_usd, ecwid_product_id, specs_json, images_json, description) VALUES ('A10VO','Hydraulic Pump Parts','Forklift','3-Stage Mast · Side-Shift',3500.00,'689120104','["Capacity: 3,000 kg","Mast: 3-Stage 4.5 m","Side-Shift: Included","Warranty: 1-Year USA"]','["..\/_assets\/fork-yellow.jpg","..\/_assets\/fork-red.jpg","..\/_assets\/fork-blue.jpg","..\/_assets\/v900-promo.webp","..\/_assets\/about-team-2.jpg"]','Commercial warehouse and yard counterbalance forklift engineered for continuous pallet handling, high-lift stacking, and low maintenance cost.');