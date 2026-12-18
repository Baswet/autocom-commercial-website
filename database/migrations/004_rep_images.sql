-- A genuine, openly licensed photo of the same KIND of product, shown only where no photo
-- of the exact model is available. The product page captions it as a similar model.
ALTER TABLE products ADD COLUMN rep_image VARCHAR(255) NULL;
ALTER TABLE products ADD COLUMN rep_credit VARCHAR(255) NULL;
