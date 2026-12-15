ALTER TABLE orders
  MODIFY status ENUM('demo', 'cancelled') NOT NULL DEFAULT 'demo';

SET @stock_reserved_exists = (
  SELECT COUNT(*)
  FROM information_schema.columns
  WHERE table_schema = DATABASE()
    AND table_name = 'orders'
    AND column_name = 'stock_reserved'
);

SET @stock_reserved_migration = IF(
  @stock_reserved_exists = 0,
  'ALTER TABLE orders ADD COLUMN stock_reserved TINYINT(1) NOT NULL DEFAULT 0 AFTER customer_id',
  'SELECT 1'
);

PREPARE stock_reserved_statement FROM @stock_reserved_migration;
EXECUTE stock_reserved_statement;
DEALLOCATE PREPARE stock_reserved_statement;
