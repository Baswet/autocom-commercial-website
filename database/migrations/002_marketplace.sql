-- Marketplace release: category tree, catalogue listings, customer accounts, cart orders, wishlist.
-- Additive only: no existing column, row or table is changed or removed.

ALTER TABLE categories ADD COLUMN parent_id INT NULL;
ALTER TABLE categories ADD COLUMN filter_keys VARCHAR(400) NULL;
CREATE INDEX idx_categories_parent ON categories (parent_id, sort_order);

-- listing_type: 'stock' = confirmed AutoCom stock; 'catalogue' = researched listing, price/stock confirmed on order
ALTER TABLE products ADD COLUMN listing_type VARCHAR(20) NOT NULL DEFAULT 'stock';
ALTER TABLE products ADD COLUMN item_condition VARCHAR(30) NOT NULL DEFAULT 'New';
CREATE INDEX idx_products_listing ON products (listing_type, status);

-- Photo credit for openly licensed images (author, licence, source)
ALTER TABLE product_images ADD COLUMN credit VARCHAR(500) NULL;

-- hero = main carousel; side = small tiles beside it; strip = full-width banner between rails
ALTER TABLE hero_slides ADD COLUMN placement VARCHAR(20) NOT NULL DEFAULT 'hero';
ALTER TABLE hero_slides ADD COLUMN theme VARCHAR(20) NULL;

CREATE TABLE customers (
  id {{PK}},
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  phone VARCHAR(30) NULL,
  password_hash VARCHAR(255) NOT NULL,
  town VARCHAR(80) NULL,
  address VARCHAR(255) NULL,
  is_active {{BOOL}} NOT NULL DEFAULT 1,
  last_login_at DATETIME NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL
) {{TABLE_OPTS}};

CREATE TABLE orders (
  id {{PK}},
  reference VARCHAR(20) NOT NULL UNIQUE,
  customer_id INT NULL,
  name VARCHAR(120) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  email VARCHAR(190) NULL,
  delivery_method VARCHAR(20) NOT NULL DEFAULT 'pickup',
  town VARCHAR(80) NULL,
  address VARCHAR(255) NULL,
  payment_method VARCHAR(30) NOT NULL DEFAULT 'pay_on_collection',
  notes TEXT NULL,
  items_subtotal DECIMAL(12,2) NULL,
  unpriced_items INT NOT NULL DEFAULT 0,
  delivery_fee DECIMAL(12,2) NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'pending',
  admin_note TEXT NULL,
  ip_hash VARCHAR(64) NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL
) {{TABLE_OPTS}};
CREATE INDEX idx_orders_customer ON orders (customer_id, created_at);
CREATE INDEX idx_orders_status ON orders (status, created_at);

CREATE TABLE order_items (
  id {{PK}},
  order_id INT NOT NULL,
  product_id INT NULL,
  product_name VARCHAR(200) NOT NULL,
  product_slug VARCHAR(220) NULL,
  unit_price DECIMAL(12,2) NULL,
  quantity INT NOT NULL DEFAULT 1
) {{TABLE_OPTS}};
CREATE INDEX idx_order_items ON order_items (order_id);

CREATE TABLE wishlist (
  id {{PK}},
  customer_id INT NOT NULL,
  product_id INT NOT NULL,
  created_at DATETIME NOT NULL
) {{TABLE_OPTS}};
CREATE UNIQUE INDEX idx_wishlist_unique ON wishlist (customer_id, product_id);
