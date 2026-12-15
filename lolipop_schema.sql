
CREATE TABLE IF NOT EXISTS products (
  id VARCHAR(80) PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  category VARCHAR(60) NOT NULL,
  price DECIMAL(10, 2) NOT NULL,
  compare_at DECIMAL(10, 2) NULL,
  rating DECIMAL(2, 1) NOT NULL DEFAULT 0,
  reviews INT UNSIGNED NOT NULL DEFAULT 0,
  badge VARCHAR(80) NOT NULL DEFAULT '',
  description TEXT NOT NULL,
  material VARCHAR(160) NOT NULL DEFAULT '',
  image_url VARCHAR(1000) NOT NULL,
  image_alt VARCHAR(255) NOT NULL,
  is_new TINYINT(1) NOT NULL DEFAULT 0,
  display_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  stock INT UNSIGNED NOT NULL DEFAULT 100,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS customers (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(254) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  order_number VARCHAR(32) NOT NULL UNIQUE,
  status ENUM('demo', 'cancelled') NOT NULL DEFAULT 'demo',
  total DECIMAL(10, 2) NOT NULL,
  customer_id BIGINT UNSIGNED NULL,
  stock_reserved TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_orders_customer_created (customer_id, created_at),
  CONSTRAINT fk_orders_customer
    FOREIGN KEY (customer_id) REFERENCES customers (id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  order_id BIGINT UNSIGNED NOT NULL,
  product_id VARCHAR(80) NULL,
  product_name VARCHAR(160) NOT NULL,
  unit_price DECIMAL(10, 2) NOT NULL,
  quantity TINYINT UNSIGNED NOT NULL,
  CONSTRAINT fk_order_items_order
    FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
  CONSTRAINT fk_order_items_product
    FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO products
  (id, name, category, price, compare_at, rating, reviews, badge, description, material,
   image_url, image_alt, is_new, display_order)
VALUES
  ('linen-cushion', 'Washed Linen Cushion', 'Home', 42.00, 56.00, 4.9, 28,
   'A LITTLE FAVORITE',
   'A relaxed, breathable linen cushion cover in a warm, natural tone. Finished with a hidden zip and made to get softer with every season.',
   '100% European flax linen',
   'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?auto=format&fit=crop&w=900&q=82',
   'Natural linen cushion on a softly textured chair', 0, 1),
  ('everyday-tote', 'Everyday Canvas Tote', 'Accessories', 38.00, NULL, 4.8, 41,
   'MADE TO GO',
   'Your all-day, every-day carryall. A sturdy cotton canvas body, an easy shoulder drop, and just enough room for the things you need.',
   'Recycled cotton canvas',
   'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=900&q=82',
   'Minimal canvas tote bag in a neutral color', 1, 2),
  ('ceramic-vase', 'Sunday Ceramic Vase', 'Home', 54.00, NULL, 5.0, 19,
   'SMALL BATCH',
   'A hand-finished stoneware vase with a softly sculptural shape. Lovely on its own, even lovelier with a few garden stems.',
   'Hand-glazed stoneware',
   'https://images.unsplash.com/photo-1578500494198-246f612d3b3d?auto=format&fit=crop&w=900&q=82',
   'Sculptural ceramic vase with a simple branch', 0, 3),
  ('botanical-candle', 'Quiet Hours Candle', 'Wellness', 32.00, NULL, 4.9, 36,
   'SLOW DOWN',
   'A gentle blend of cedar, soft citrus, and a little quiet. Poured in small batches for the moments you want to make your own.',
   'Soy wax · 45-hour burn',
   'https://images.unsplash.com/photo-1603006905003-be475563bc59?auto=format&fit=crop&w=900&q=82',
   'A softly glowing candle on a warm neutral surface', 1, 4),
  ('daily-journal', 'The Daily Pause Journal', 'Wellness', 24.00, NULL, 4.7, 22,
   'A FRESH PAGE',
   'A considered little place for lists, thoughts, and ideas. 160 pages of smooth, responsibly sourced paper with a soft-touch cover.',
   'Recycled paper · 160 pages',
   'https://images.unsplash.com/photo-1517842645767-c639042777db?auto=format&fit=crop&w=900&q=82',
   'Open notebook and pen on a simple desk', 0, 5),
  ('weekend-mug', 'Slow Morning Mug', 'Home', 28.00, NULL, 4.9, 31,
   'MADE BY HAND',
   'A comforting, palm-sized mug with a satisfying weight and a softly speckled glaze. Each one has its own tiny character.',
   'Hand-thrown ceramic',
   'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?auto=format&fit=crop&w=900&q=82',
   'Handmade ceramic mug filled with a warm drink', 0, 6),
  ('everyday-scarf', 'Soft Loop Scarf', 'Accessories', 46.00, 58.00, 4.8, 17,
   'A SOFTER LAYER',
   'A light, beautifully draping scarf for in-between days. Easy to wrap, easy to wear, and made to go with just about everything.',
   'Organic cotton blend',
   'https://images.unsplash.com/photo-1601924994987-69e26d50dc26?auto=format&fit=crop&w=900&q=82',
   'Soft neutral scarf folded on a light background', 0, 7),
  ('hand-balm', 'Garden Hands Balm', 'Wellness', 19.00, NULL, 4.9, 25,
   'POCKET-SIZED JOY',
   'A small, comforting balm made with plant oils and a fresh, green scent. Keep one by the sink, in your bag, or wherever a little care helps.',
   'Plant-based · 50 ml',
   'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=900&q=82',
   'Minimal skincare bottle with botanical details', 0, 8)
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  category = VALUES(category),
  price = VALUES(price),
  compare_at = VALUES(compare_at),
  rating = VALUES(rating),
  reviews = VALUES(reviews),
  badge = VALUES(badge),
  description = VALUES(description),
  material = VALUES(material),
  image_url = VALUES(image_url),
  image_alt = VALUES(image_alt),
  is_new = VALUES(is_new),
  display_order = VALUES(display_order);

CREATE TABLE IF NOT EXISTS staff_users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(20) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
