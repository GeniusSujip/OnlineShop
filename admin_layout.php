<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function staff_admin_header(string $title, string $active = 'products'): void
{
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= staff_escape($title) ?> | OnlineShop Staff</title>
        <link rel="stylesheet" href="../style.css">
        <link rel="stylesheet" href="../assets/css/staff-admin.css">
    </head>
    <body class="staff-admin-page">
        <header class="staff-admin-header">
            <a class="wordmark" href="dashboard.php">Online<span>Shop</span><i>.</i></a>
            <nav class="staff-admin-nav" aria-label="Staff navigation">
                <a class="<?= $active === 'dashboard' ? 'is-active' : '' ?>" href="dashboard.php">Overview</a>
                <a class="<?= $active === 'products' ? 'is-active' : '' ?>" href="product_list.php">Products</a>
                <a class="<?= $active === 'orders' ? 'is-active' : '' ?>" href="orders.php">Orders</a>
            </nav>
            <div class="staff-admin-user">
                <span><?= staff_escape($_SESSION['staff_username'] ?? '') ?></span>
                <form method="post" action="logout.php">
                    <input type="hidden" name="csrf_token" value="<?= staff_escape(staff_csrf_token()) ?>">
                    <button type="submit">Sign out</button>
                </form>
            </div>
        </header>
        <main class="staff-admin-main">
            <div class="staff-admin-page-heading">
                <div>
                    <p class="eyebrow">Staff workspace</p>
                    <h1><?= staff_escape($title) ?></h1>
                </div>
            </div>
    <?php
}

function staff_admin_footer(): void
{
    ?>
        </main>
        <footer class="staff-admin-footer">OnlineShop · Staff area</footer>
    </body>
    </html>
    <?php
}