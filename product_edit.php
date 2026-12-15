<?php
declare(strict_types=1);

require_once __DIR__ . '/admin_layout.php';
require_once __DIR__ . '/product_helpers.php';
staff_require_login();

$id = staff_product_input($_GET, 'id');
if (!preg_match('/^[a-z0-9-]{1,80}$/D', $id)) {
    http_response_code(400);
    staff_admin_header('Edit product');
    ?><p class="staff-admin-error" role="alert">The product ID is invalid.</p><?php
    staff_admin_footer();
    exit();
}

try {
    $statement = database()->prepare('SELECT * FROM products WHERE id = ?');
    $statement->execute([$id]);
    $product = $statement->fetch();
} catch (PDOException $exception) {
    error_log('OnlineShop product edit: ' . $exception->getMessage());
    $product = false;
}

if (!$product) {
    http_response_code(404);
    staff_admin_header('Edit product');
    ?><p class="staff-admin-error" role="alert">That product could not be found.</p><?php
    staff_admin_footer();
    exit();
}

$values = [
    'id' => $product['id'], 'name' => $product['name'], 'category' => $product['category'],
    'price' => (string) $product['price'], 'compare_at' => $product['compare_at'] === null ? '' : (string) $product['compare_at'],
    'stock' => (string) $product['stock'], 'badge' => $product['badge'],
    'description' => $product['description'], 'material' => $product['material'],
    'image_alt' => $product['image_alt'], 'is_new' => (bool) $product['is_new'],
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!staff_valid_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'This form expired. Refresh the page and try again.';
    }

    [$values, $validationErrors] = staff_product_form_values($_POST, false);
    $values['id'] = $product['id'];
    $errors = array_merge($errors, $validationErrors);
    $image = ['url' => $product['image_url'], 'error' => null, 'uploaded' => false];

    if (count($errors) === 0) {
        $image = staff_product_image(
            $_FILES['image'] ?? null,
            staff_product_input($_POST, 'image_url'),
            $product['image_url']
        );
        if ($image['error'] !== null) {
            $errors[] = $image['error'];
        }
    }

    if (count($errors) === 0) {
        try {
            $statement = database()->prepare(
                'UPDATE products
                 SET name = ?, category = ?, price = ?, compare_at = ?, stock = ?, badge = ?,
                     description = ?, material = ?, image_url = ?, image_alt = ?, is_new = ?
                 WHERE id = ?'
            );
            $statement->execute([
                $values['name'], $values['category'], $values['price'], $values['compare_at'],
                $values['stock'], $values['badge'], $values['description'], $values['material'],
                $image['url'], $values['image_alt'], (int) $values['is_new'], $product['id'],
            ]);
            if ($product['image_url'] !== $image['url']) {
                staff_remove_product_image($product['image_url']);
            }
            $_SESSION['staff_notice'] = 'Product changes saved.';
            header('Location: product_list.php');
            exit();
        } catch (PDOException $exception) {
            if ($image['uploaded']) {
                staff_remove_product_image((string) $image['url']);
            }
            error_log('OnlineShop product edit: ' . $exception->getMessage());
            $errors[] = 'The product changes could not be saved. Check the database and try again.';
        }
    }
}

staff_admin_header('Edit product');
?>
<?php if (count($errors) > 0) { ?>
    <div class="staff-admin-error" role="alert">
        <?php foreach ($errors as $error) { ?><p><?= staff_escape($error) ?></p><?php } ?>
    </div>
<?php } ?>
<?php staff_render_product_form($values, false, staff_csrf_token(), $product['image_url']); ?>
<?php staff_admin_footer(); ?>