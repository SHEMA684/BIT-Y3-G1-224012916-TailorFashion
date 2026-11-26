USE tailor_fashion;
-- Run ONCE on an existing database (keeps all your data). Not needed after a fresh schema.sql import.
ALTER TABLE tailors ADD COLUMN photo VARCHAR(255) NULL;
ALTER TABLE orders  ADD COLUMN photo VARCHAR(255) NULL;
