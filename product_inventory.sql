USE onlineshop;

SET @stock_column_exists = (
  SELECT COUNT(*)
  FROM information_schema.columns
  WHERE table_schema = DATABASE()
    AND table_name = 'products'
    AND column_name = 'stock'
);

SET @stock_migration = IF(
  @stock_column_exists = 0,
  'ALTER TABLE products ADD COLUMN stock INT UNSIGNED NOT NULL DEFAULT 100',
  'SELECT 1'
);

PREPARE stock_statement FROM @stock_migration;
EXECUTE stock_statement;
DEALLOCATE PREPARE stock_statement;