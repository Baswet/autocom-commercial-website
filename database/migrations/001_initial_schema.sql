-- AutoCom initial schema. Tokens are translated per driver by app/Core/Migrator.php
-- {{PK}} auto-increment primary key, {{TABLE_OPTS}} MySQL table options, {{BOOL}} boolean column type

CREATE TABLE users (
  id {{PK}},
  email VARCHAR(190) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role VARCHAR(30) NOT NULL DEFAULT 'owner',
  is_active {{BOOL}} NOT NULL DEFAULT 1,
  last_login_at DATETIME NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL
) {{TABLE_OPTS}};

CREATE TABLE categories (
  id {{PK}},
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(140) NOT NULL UNIQUE,
  description TEXT NULL,
  icon VARCHAR(40) NULL,
  image_path VARCHAR(255) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_published {{BOOL}} NOT NULL DEFAULT 0,
  seo_title VARCHAR(160) NULL,
  seo_description VARCHAR(300) NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL
) {{TABLE_OPTS}};
CREATE INDEX idx_categories_pub ON categories (is_published, sort_order);

CREATE TABLE products (
  id {{PK}},
  name VARCHAR(200) NOT NULL,
  slug VARCHAR(220) NOT NULL UNIQUE,
  brand VARCHAR(100) NULL,
  model VARCHAR(120) NULL,
  sku VARCHAR(80) NULL,
  category_id INT NULL,
  short_description VARCHAR(400) NULL,
  description TEXT NULL,
  specs TEXT NULL,
  keywords VARCHAR(400) NULL,
  price DECIMAL(12,2) NULL,
  currency VARCHAR(3) NOT NULL DEFAULT 'KES',
  availability VARCHAR(20) NOT NULL DEFAULT 'on_request',
  is_featured {{BOOL}} NOT NULL DEFAULT 0,
  is_new {{BOOL}} NOT NULL DEFAULT 0,
  warranty TEXT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'draft',
  is_demo {{BOOL}} NOT NULL DEFAULT 0,
  source_notes TEXT NULL,
  seo_title VARCHAR(160) NULL,
  seo_description VARCHAR(300) NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL
) {{TABLE_OPTS}};
CREATE INDEX idx_products_status ON products (status, is_demo, created_at);
CREATE INDEX idx_products_category ON products (category_id, status);
CREATE INDEX idx_products_flags ON products (is_featured, is_new, status);
CREATE INDEX idx_products_name ON products (name);
CREATE INDEX idx_products_brand ON products (brand);

CREATE TABLE product_images (
  id {{PK}},
  product_id INT NOT NULL,
  path_large VARCHAR(255) NOT NULL,
  path_small VARCHAR(255) NOT NULL,
  width INT NOT NULL,
  height INT NOT NULL,
  alt_text VARCHAR(250) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL
) {{TABLE_OPTS}};
CREATE INDEX idx_images_product ON product_images (product_id, sort_order);

CREATE TABLE hero_slides (
  id {{PK}},
  eyebrow VARCHAR(80) NULL,
  headline VARCHAR(160) NOT NULL,
  body VARCHAR(400) NULL,
  primary_label VARCHAR(60) NULL,
  primary_url VARCHAR(255) NULL,
  secondary_label VARCHAR(60) NULL,
  secondary_url VARCHAR(255) NULL,
  image_path VARCHAR(255) NULL,
  image_alt VARCHAR(200) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active {{BOOL}} NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL
) {{TABLE_OPTS}};

CREATE TABLE promotions (
  id {{PK}},
  title VARCHAR(160) NOT NULL,
  description VARCHAR(500) NULL,
  starts_at DATETIME NULL,
  ends_at DATETIME NULL,
  is_approved {{BOOL}} NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL
) {{TABLE_OPTS}};

CREATE TABLE promotion_products (
  id {{PK}},
  promotion_id INT NOT NULL,
  product_id INT NOT NULL,
  previous_price DECIMAL(12,2) NULL
) {{TABLE_OPTS}};
CREATE INDEX idx_promo_products ON promotion_products (promotion_id, product_id);
CREATE INDEX idx_promo_products_p ON promotion_products (product_id);

CREATE TABLE enquiries (
  id {{PK}},
  reference VARCHAR(20) NOT NULL UNIQUE,
  type VARCHAR(30) NOT NULL,
  name VARCHAR(120) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  email VARCHAR(190) NULL,
  product_interest VARCHAR(200) NULL,
  message TEXT NOT NULL,
  consent {{BOOL}} NOT NULL DEFAULT 0,
  status VARCHAR(20) NOT NULL DEFAULT 'new',
  ip_hash VARCHAR(64) NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL
) {{TABLE_OPTS}};
CREATE INDEX idx_enquiries_status ON enquiries (status, created_at);
CREATE INDEX idx_enquiries_type ON enquiries (type);

CREATE TABLE enquiry_items (
  id {{PK}},
  enquiry_id INT NOT NULL,
  product_id INT NULL,
  product_name VARCHAR(200) NOT NULL,
  quantity INT NOT NULL DEFAULT 1
) {{TABLE_OPTS}};
CREATE INDEX idx_enquiry_items ON enquiry_items (enquiry_id);

CREATE TABLE enquiry_notes (
  id {{PK}},
  enquiry_id INT NOT NULL,
  user_id INT NOT NULL,
  note TEXT NOT NULL,
  created_at DATETIME NOT NULL
) {{TABLE_OPTS}};
CREATE INDEX idx_enquiry_notes ON enquiry_notes (enquiry_id);

CREATE TABLE settings (
  setting_key VARCHAR(80) NOT NULL PRIMARY KEY,
  setting_value TEXT NULL,
  is_verified {{BOOL}} NOT NULL DEFAULT 0,
  updated_at DATETIME NOT NULL
) {{TABLE_OPTS}};

CREATE TABLE audit_log (
  id {{PK}},
  user_id INT NULL,
  action VARCHAR(60) NOT NULL,
  entity VARCHAR(40) NULL,
  entity_id INT NULL,
  details VARCHAR(500) NULL,
  ip_hash VARCHAR(64) NULL,
  created_at DATETIME NOT NULL
) {{TABLE_OPTS}};
CREATE INDEX idx_audit_created ON audit_log (created_at);

CREATE TABLE rate_limits (
  id {{PK}},
  bucket VARCHAR(120) NOT NULL,
  created_at DATETIME NOT NULL
) {{TABLE_OPTS}};
CREATE INDEX idx_rate_bucket ON rate_limits (bucket, created_at);
