-- TYPHON STOMP X1300 Flagship Storefront (web21) SQL Schema
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sku VARCHAR(64) NOT NULL UNIQUE,
  name VARCHAR(255) NOT NULL,
  series VARCHAR(64) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  engine VARCHAR(128) NOT NULL,
  weight_lbs INT NOT NULL,
  hinge_pin_in DECIMAL(5,1) NOT NULL,
  body_width_in DECIMAL(5,1) NOT NULL,
  hydraulics VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (sku, name, series, price, engine, weight_lbs, hinge_pin_in, body_width_in, hydraulics) VALUES
('TYPH-X1300', 'TYPHON STOMP X1300 Vertical-Lift Mini Skid Steer (Red Series)', 'Red Series', 13899.00, 'Japanese Kubota D1105 25 HP EPA Diesel', 3040, 92.6, 35.4, 'Italian HANSA Closed-Loop 3-Pump / 3-Valve + Dedicated Oil Radiator'),
('TYPH-X1300BLUE', 'TYPHON STOMP X1300 Vertical-Lift Mini Skid Steer (Blue Series)', 'Blue Series', 13899.00, 'Japanese Kubota D1105 25 HP EPA Diesel', 3040, 92.6, 35.4, 'Italian HANSA Closed-Loop 3-Pump / 3-Valve + Dedicated Oil Radiator');

CREATE TABLE IF NOT EXISTS freight_quotes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(160) NOT NULL,
  phone VARCHAR(60) NOT NULL,
  email VARCHAR(180) NOT NULL,
  zip_code VARCHAR(20) NOT NULL,
  sku VARCHAR(64) DEFAULT 'TYPH-X1300',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
