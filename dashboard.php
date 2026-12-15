<?php
declare(strict_types=1);

require_once __DIR__ . '/admin_layout.php';
staff_require_login();

$productCount = 0;
$orderCount = 0;
$error = '';
try {
    $productCount = (int) database()->query('SELECT COUNT(*) FROM products')->fetchColumn();
    $orderCount = (int) database()->query('SELECT COUNT(*) FROM orders')->fetchColumn();
} catch (PDOException $exception) {
    error_log('OnlineShop staff dashboard: ' . $exception->getMessage());
    $error = 'Some dashboard totals are unavailable. Check the local database setup.';
}

staff_admin_header('Overview', 'dashboard');
?>
<p class="staff-admin-intro">Welcome, <?= staff_escape($_SESSION['staff_username']) ?>. Manage your catalog and review demo orders.</p>
<?php if ($error !== '') { ?><p class="staff-admin-error" role="alert"><?= staff_escape($error) ?></p><?php } ?>
<section class="staff-admin-stats" aria-label="Store summary">
    <div><span>Products</span><strong><?= $productCount ?></strong><a href="product_list.php">Manage products <span aria-hidden="true">→</span></a></div>
    <div><span>All orders</span><strong><?= $orderCount ?></strong><a href="orders.php">Review orders <span aria-hidden="true">→</span></a></div>
</section>
<a class="staff-admin-button staff-admin-button-primary" href="../index.html">View storefront</a>
<?php staff_admin_footer(); ?>