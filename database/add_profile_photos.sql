USE tailor_fashion;
-- Run ONCE on an existing database to add customer and user profile photos.
ALTER TABLE customers ADD COLUMN photo VARCHAR(255) NULL;
ALTER TABLE users ADD COLUMN photo VARCHAR(255) NULL;
