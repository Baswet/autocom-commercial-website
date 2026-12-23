-- Promotional prices that switch on and off with the campaign dates, customer reviews and optional stock counts.
-- promo_price is the price customers pay while the promotion is approved and within its dates;
-- outside them the product's normal price applies again automatically.
ALTER TABLE promotion_products ADD COLUMN promo_price DECIMAL(12,2) NULL;
ALTER TABLE promotions ADD COLUMN is_flash {{BOOL}} NOT NULL DEFAULT 0;
ALTER TABLE products ADD COLUMN stock_qty INT NULL;

CREATE TABLE reviews (
  id {{PK}},
  product_id INT NOT NULL,
  customer_id INT NOT NULL,
  rating INT NOT NULL,
  title VARCHAR(120) NULL,
  body TEXT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'pending',
  verified {{BOOL}} NOT NULL DEFAULT 0,
  admin_note VARCHAR(255) NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL
) {{TABLE_OPTS}};
CREATE UNIQUE INDEX idx_reviews_unique ON reviews (product_id, customer_id);
CREATE INDEX idx_reviews_product ON reviews (product_id, status);
