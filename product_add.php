<?php
declare(strict_types=1);

require_once __DIR__ . '/admin_layout.php';
require_once __DIR__ . '/product_helpers.php';
staff_require_login();

$values = [
    'id' => '', 'name' => '', 'category' => '', 'price' => '', 'compare_at' => '',
    'stock' => '0', 'badge' => '', 'description' => '', 'material' => '',
    'image_alt' => '', 'is_new' => false,
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!staff_valid_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'This form expired. Refresh the page and try again.';
    }

    [$values, $validationErrors] = staff_product_form_values($_POST, true);
    $errors = array_merge($errors, $validationErrors);
    $image = ['url' => null, 'error' => null, 'uploaded' => false];

    if (count($errors) === 0) {
        $image = staff_product_image($_FILES['image'] ?? null, staff_product_input($_POST, 'image_url'));
        if ($image['error'] !== null) {
            $errors[] = $image['error'];
        }
    }

    if (count($errors) === 0) {
        try {
            $pdo = database();
            $displayOrder = (int) $pdo->query('SELECT COALESCE(MAX(display_order), 0) + 1 FROM products')->fetchColumn();
            $statement = $pdo->prepare(
                'INSERT INTO products
                    (id, name, category, price, compare_at, stock, badge, description, material,
                     image_url, image_alt, is_new, display_order)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $statement->execute([
                $values['id'], $values['name'], $values['category'], $values['price'],
                $values['compare_at'], $values['stock'], $values['badge'], $values['description'],
                $values['material'], $image['url'], $values['image_alt'], (int) $values['is_new'],
                $displayOrder,
            ]);
            $_SESSION['staff_notice'] = 'Product added to the catalog.';
            header('Location: product_list.php');
            exit();
        } catch (PDOException $exception) {
            if ($image['uploaded']) {
                staff_remove_product_image((string) $image['url']);
            }
            error_log('OnlineShop product add: ' . $exception->getMessage());
            $errors[] = 'The product could not be saved. Check that the product ID is unique and the database is available.';
        }
    }
}

staff_admin_header('Add product');
?>
<?php if (count($errors) > 0) { ?>
    <div class="staff-admin-error" role="alert">
        <?php foreach ($errors as $error) { ?><p><?= staff_escape($error) ?></p><?php } ?>
    </div>
<?php } ?>
<?php staff_render_product_form($values, true, staff_csrf_token()); ?>
<?php staff_admin_footer(); ?>