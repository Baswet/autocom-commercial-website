-- Refurbished Universe: verified refurbishment details. A product is refurbished when item_condition = 'Refurbished'.
-- Every field is optional and is shown to customers only when staff have entered it.
ALTER TABLE products ADD COLUMN refurb_grade VARCHAR(20) NULL;
ALTER TABLE products ADD COLUMN refurb_dept VARCHAR(20) NULL;
ALTER TABLE products ADD COLUMN inspection_status VARCHAR(190) NULL;
ALTER TABLE products ADD COLUMN battery_health INT NULL;
ALTER TABLE products ADD COLUMN warranty_months INT NULL;
ALTER TABLE products ADD COLUMN included_accessories TEXT NULL;
ALTER TABLE products ADD COLUMN cosmetic_notes TEXT NULL;
ALTER TABLE products ADD COLUMN refurb_description TEXT NULL;
CREATE INDEX idx_products_condition ON products (item_condition);
