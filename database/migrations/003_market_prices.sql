-- Indicative Kenyan market prices researched from other retailers.
-- Kept apart from products.price (AutoCom's own confirmed price) so the two are never confused.
ALTER TABLE products ADD COLUMN market_price DECIMAL(12,2) NULL;
ALTER TABLE products ADD COLUMN market_price_source VARCHAR(190) NULL;
ALTER TABLE products ADD COLUMN market_price_url VARCHAR(500) NULL;
ALTER TABLE products ADD COLUMN market_price_date VARCHAR(10) NULL;
