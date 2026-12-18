-- 1 = the indicative price came from the research seed (the seed may refresh or withdraw it);
-- 0 = entered or confirmed by AutoCom staff in the admin (the seed never touches it).
ALTER TABLE products ADD COLUMN market_price_seeded INTEGER NOT NULL DEFAULT 0;
-- Prices present before this migration were all written by the research seed (no admin edits yet).
UPDATE products SET market_price_seeded = 1 WHERE market_price IS NOT NULL AND listing_type = 'catalogue';
