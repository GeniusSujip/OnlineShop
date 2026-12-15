<?php
declare(strict_types=1);

require_once __DIR__ . '/admin_layout.php';
require_once __DIR__ . '/product_helpers.php';
staff_require_login();

$id = staff_product_input($_GET, 'id');
$error = '';
$product = false;

if (!preg_match('/^[a-z0-9-]{1,80}$/D', $id)) {
    http_response_code(400);
    $error = 'The product ID is invalid.';
} else {
    try {
        $statement = database()->prepare('SELECT id, name, image_url FROM products WHERE id = ?');
        $statement->execute([$id]);
        $product = $statement->fetch();
        if (!$product) {
            http_response_code(404);
            $error = 'That product could not be found.';
        }
    } catch (PDOException $exception) {
        error_log('OnlineShop product delete: ' . $exception->getMessage());
        $error = 'The product could not be loaded. Check the local database setup.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $product) {
    if (!staff_valid_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = 'This form expired. Refresh the page and try again.';
    } else {
        try {
            $statement = database()->prepare('DELETE FROM products WHERE id = ?');
            $statement->execute([$product['id']]);
            staff_remove_product_image($product['image_url']);
            $_SESSION['staff_notice'] = 'Product deleted from the catalog.';
            header('Location: product_list.php');
            exit();
        } catch (PDOException $exception) {
            error_log('OnlineShop product delete: ' . $exception->getMessage());
            $error = 'The product could not be deleted. Try again.';
        }
    }
}

staff_admin_header('Delete product');
?>
<?php if ($error !== '') { ?><p class="staff-admin-error" role="alert"><?= staff_escape($error) ?></p><?php } ?>
<?php if ($product) { ?>
    <section class="staff-admin-delete-confirm">
        <p>Delete <strong><?= staff_escape($product['name']) ?></strong> from the catalog?</p>
        <p class="staff-admin-delete-note">Existing order records keep their saved product details. This action cannot be undone.</p>
        <form method="post" action="product_delete.php?id=<?= rawurlencode($product['id']) ?>">
            <input type="hidden" name="csrf_token" value="<?= staff_escape(staff_csrf_token()) ?>">
            <button class="staff-admin-button staff-admin-button-danger" type="submit">Delete product</button>
            <a class="staff-admin-button" href="product_list.php">Cancel</a>
        </form>
    </section>
<?php } ?>
<?php staff_admin_footer(); ?>