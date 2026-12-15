<?php
declare(strict_types=1);

require_once __DIR__ . '/admin_layout.php';
require_once __DIR__ . '/product_helpers.php';
staff_require_login();

$search = trim((string) ($_GET['q'] ?? ''));
$notice = trim((string) ($_SESSION['staff_notice'] ?? ''));
unset($_SESSION['staff_notice']);

$products = [];
$error = '';

try {
    if ($search === '') {
        $statement = database()->query(
            'SELECT id, name, category, price, stock, image_url, image_alt
             FROM products
             ORDER BY display_order, name'
        );
    } else {
        $statement = database()->prepare(
            'SELECT id, name, category, price, stock, image_url, image_alt
             FROM products
             WHERE id LIKE ? OR name LIKE ? OR category LIKE ?
             ORDER BY display_order, name'
        );

        $term = '%' . $search . '%';
        $statement->execute([$term, $term, $term]);
    }

    $products = $statement->fetchAll();
} catch (PDOException $exception) {
    error_log('OnlineShop product list: ' . $exception->getMessage());
    $error = 'The product list is unavailable. Check the local database setup.';
}

staff_admin_header('Products');
?>

<div class="staff-admin-toolbar-row">
    <form class="staff-admin-search" method="get" action="product_list.php">
        <label class="sr-only" for="product-search">Search products</label>
        <input
            id="product-search"
            name="q"
            type="search"
            value="<?= staff_escape($search) ?>"
            placeholder="Search name, ID, or category"
        >
        <button class="staff-admin-button" type="submit">Search</button>

        <?php if ($search !== '') { ?>
            <a class="staff-admin-button" href="product_list.php">Clear</a>
        <?php } ?>
    </form>

    <a class="staff-admin-button staff-admin-button-primary" href="product_add.php">
        Add product <span aria-hidden="true">+</span>
    </a>
</div>

<?php if ($notice !== '') { ?>
    <p class="staff-admin-notice" role="status">
        <?= staff_escape($notice) ?>
    </p>
<?php } ?>

<?php if ($error !== '') { ?>
    <p class="staff-admin-error" role="alert">
        <?= staff_escape($error) ?>
    </p>
<?php } ?>

<?php if (count($products) === 0 && $error === '') { ?>
    <div class="staff-admin-empty">
        <?= $search === ''
            ? 'No products yet. Add the first product to the catalog.'
            : 'No products match that search.' ?>
    </div>
<?php } elseif (count($products) > 0) { ?>
    <div class="staff-admin-table-wrap">
        <table class="staff-admin-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($products as $product) { ?>
                    <tr>
                        <td>
                            <img
                                src="<?= staff_escape(staff_product_image_src($product['image_url'])) ?>"
                                alt="<?= staff_escape($product['image_alt']) ?>"
                                loading="lazy"
                            >
                        </td>
                        <td>
                            <strong><?= staff_escape($product['name']) ?></strong>
                            <br>
                            <small><?= staff_escape($product['id']) ?></small>
                        </td>
                        <td><?= staff_escape($product['category']) ?></td>
                        <td>$<?= number_format((float) $product['price'], 2) ?></td>
                        <td><?= (int) $product['stock'] ?></td>
                        <td>
                            <div class="staff-admin-row-actions">
                                <a href="product_disp.php?id=<?= rawurlencode($product['id']) ?>">View</a>
                                <a href="product_edit.php?id=<?= rawurlencode($product['id']) ?>">Edit</a>
                                <a
                                    class="staff-admin-delete-link"
                                    href="product_delete.php?id=<?= rawurlencode($product['id']) ?>"
                                >Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
<?php } ?>

<?php staff_admin_footer(); ?>