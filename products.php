<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    json_response(405, ['error' => 'Use GET to load products.']);
}

try {
    $statement = database()->query(
        'SELECT id, name, category, price, compare_at AS compareAt, rating, reviews,
                badge, description, material, image_url AS image, image_alt AS imageAlt,
            is_new AS isNew, stock
         FROM products
         ORDER BY display_order, name'
    );

    $products = array_map(static function (array $product): array {
        $product['price'] = (float) $product['price'];
        $product['compareAt'] = $product['compareAt'] === null
            ? null
            : (float) $product['compareAt'];
        $product['rating'] = (float) $product['rating'];
        $product['reviews'] = (int) $product['reviews'];
        $product['isNew'] = (bool) $product['isNew'];
        $product['stock'] = (int) $product['stock'];
        return $product;
    }, $statement->fetchAll());

    json_response(200, ['products' => $products]);
} catch (PDOException $error) {
    error_log('OnlineShop products API: ' . $error->getMessage());
    json_response(503, ['error' => 'The product catalog is unavailable. Check the local database setup.']);
}
