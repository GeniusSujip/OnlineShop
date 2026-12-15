USE "onlineshop";

SET @customer_column_exists = (
  SELECT COUNT(*)
  FROM information_schema.columns
  WHERE table_schema = DATABASE()
    AND table_name = 'orders'
    AND column_name = 'customer_id'
);

SET @customer_column_migration = IF(
  @customer_column_exists = 0,
  'ALTER TABLE orders ADD COLUMN customer_id BIGINT UNSIGNED NULL',
  'SELECT 1'
);

PREPARE customer_column_statement FROM @customer_column_migration;
EXECUTE customer_column_statement;
DEALLOCATE PREPARE customer_column_statement;

SET @customer_index_exists = (
  SELECT COUNT(*)
  FROM information_schema.statistics
  WHERE table_schema = DATABASE()
    AND table_name = 'orders'
    AND index_name = 'idx_orders_customer_created'
);

SET @customer_index_migration = IF(
  @customer_index_exists = 0,
  'CREATE INDEX idx_orders_customer_created ON orders (customer_id, created_at)',
  'SELECT 1'
);

PREPARE customer_index_statement FROM @customer_index_migration;
EXECUTE customer_index_statement;
DEALLOCATE PREPARE customer_index_statement;

SET @customer_foreign_key_exists = (
  SELECT COUNT(*)
  FROM information_schema.table_constraints
  WHERE constraint_schema = DATABASE()
    AND table_name = 'orders'
    AND constraint_name = 'fk_orders_customer'
);

SET @customer_foreign_key_migration = IF(
  @customer_foreign_key_exists = 0,
  'ALTER TABLE orders ADD CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id) REFERENCES customers (id) ON DELETE SET NULL',
  'SELECT 1'
);

PREPARE customer_foreign_key_statement FROM @customer_foreign_key_migration;
EXECUTE customer_foreign_key_statement;
DEALLOCATE PREPARE customer_foreign_key_statement;