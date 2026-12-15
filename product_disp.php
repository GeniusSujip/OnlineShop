<?php
declare(strict_types=1);

require_once __DIR__ . '/admin_layout.php';
require_once __DIR__ . '/product_helpers.php';
staff_require_login();

$id = staff_product_input($_GET, 'id');
$product = false;
if (preg_match('/^[a-z0-9-]{1,80}$/D', $id)) {
    try {
        $statement = database()->prepare('SELECT * FROM products WHERE id = ?');
        $statement->execute([$id]);
        $product = $statement->fetch();
    } catch (PDOException $exception) {
        error_log('OnlineShop product detail: ' . $exception->getMessage());
    }
}

if (!$product) {
    http_response_code(404);
    staff_admin_header('Product details');
    ?><p class="staff-admin-error" role="alert">That product could not be found.</p><?php
    staff_admin_footer();
    exit();
}

staff_admin_header('Product details');
?>
<section class="staff-admin-detail">
    <img src="<?= staff_escape(staff_product_image_src($product['image_url'])) ?>" alt="<?= staff_escape($product['image_alt']) ?>">
    <div>
        <div class="staff-admin-toolbar">
            <a class="staff-admin-button staff-admin-button-primary" href="product_edit.php?id=<?= rawurlencode($product['id']) ?>">Edit product</a>
            <a class="staff-admin-button staff-admin-button-danger" href="product_delete.php?id=<?= rawurlencode($product['id']) ?>">Delete</a>
            <a class="staff-admin-button" href="product_list.php">Back to products</a>
        </div>
        <h2 class="staff-admin-detail-title"><?= staff_escape($product['name']) ?></h2>
        <dl>
            <dt>Product ID</dt><dd><?= staff_escape($product['id']) ?></dd>
            <dt>Category</dt><dd><?= staff_escape($product['category']) ?></dd>
            <dt>Price</dt><dd>$<?= number_format((float) $product['price'], 2) ?></dd>
            <dt>Compare-at</dt><dd><?= $product['compare_at'] === null ? 'Not set' : '$' . number_format((float) $product['compare_at'], 2) ?></dd>
            <dt>Stock</dt><dd><?= (int) $product['stock'] ?></dd>
            <dt>Badge</dt><dd><?= $product['badge'] === '' ? 'None' : staff_escape($product['badge']) ?></dd>
            <dt>Material</dt><dd><?= $product['material'] === '' ? 'Not set' : staff_escape($product['material']) ?></dd>
            <dt>New arrival</dt><dd><?= (bool) $product['is_new'] ? 'Yes' : 'No' ?></dd>
            <dt>Rating</dt><dd><?= number_format((float) $product['rating'], 1) ?> / 5 (<?= (int) $product['reviews'] ?> reviews)</dd>
        </dl>
        <p class="staff-admin-detail-description"><?= staff_escape($product['description']) ?></p>
    </div>
</section>
<?php staff_admin_footer(); ?>