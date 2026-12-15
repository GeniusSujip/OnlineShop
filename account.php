<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
customer_require_login();

$orderNotice = trim((string) ($_SESSION['customer_order_notice'] ?? ''));
$orderNoticeType = ($_SESSION['customer_order_notice_type'] ?? '') === 'notice' ? 'notice' : 'error';
unset($_SESSION['customer_order_notice'], $_SESSION['customer_order_notice_type']);

$orders = [];
$orderError = '';
try {
    $statement = database()->prepare(
        'SELECT o.id, o.order_number, o.status, o.total, o.created_at,
                oi.product_name, oi.unit_price, oi.quantity
         FROM orders o
         LEFT JOIN order_items oi ON oi.order_id = o.id
         WHERE o.customer_id = ?
         ORDER BY o.created_at DESC, o.id DESC, oi.id ASC'
    );
    $statement->execute([$_SESSION['customer_id']]);
    foreach ($statement->fetchAll() as $row) {
        $orderId = (int) $row['id'];
        if (!isset($orders[$orderId])) {
            $orders[$orderId] = [
                'number' => $row['order_number'],
                'status' => $row['status'],
                'total' => (float) $row['total'],
                'createdAt' => $row['created_at'],
                'items' => [],
            ];
        }
        if ($row['product_name'] !== null) {
            $orders[$orderId]['items'][] = [
                'name' => $row['product_name'],
                'unitPrice' => (float) $row['unit_price'],
                'quantity' => (int) $row['quantity'],
            ];
        }
    }
} catch (PDOException $exception) {
    error_log('OnlineShop customer order history: ' . $exception->getMessage());
    $orderError = 'Your order history is temporarily unavailable. Please try again later.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your account and orders | OnlineShop</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="../assets/css/customer-auth.css?v=2">
</head>
<body class="customer-auth-page">
    <header class="customer-auth-header">
        <a class="wordmark" href="../index.html">Online<span>Shop</span><i>.</i></a>
        <a class="customer-back-link" href="../index.html">Back to the shop</a>
    </header>
    <main class="customer-account-main">
        <section class="customer-account-overview">
            <div>
                <p class="eyebrow">Customer account</p>
                <h1>Hello, <?= customer_escape($_SESSION['customer_name']) ?>.</h1>
                <p class="customer-account-lede">Your details and demo orders, all in one place.</p>
            </div>
            <form method="post" action="logout.php">
                <input type="hidden" name="csrf_token" value="<?= customer_escape(customer_csrf_token()) ?>">
                <button class="customer-signout-button" type="submit">Sign out</button>
            </form>
            <dl class="customer-account-details">
                <div><dt>Customer ID</dt><dd><?= (int) $_SESSION['customer_id'] ?></dd></div>
                <div><dt>Email</dt><dd><?= customer_escape($_SESSION['customer_email']) ?></dd></div>
            </dl>
        </section>

        <section class="customer-orders-section" aria-labelledby="customer-orders-title">
            <div class="customer-orders-heading">
                <div><p class="eyebrow">Your activity</p><h2 id="customer-orders-title">Order history</h2></div>
                <a class="customer-shop-link" href="../index.html#products">Continue shopping <span aria-hidden="true">→</span></a>
            </div>
            <?php if ($orderNotice !== '') { ?>
                <p class="customer-order-<?= customer_escape($orderNoticeType) ?>" role="status"><?= customer_escape($orderNotice) ?></p>
            <?php } ?>
            <?php if ($orderError !== '') { ?>
                <p class="customer-order-error" role="alert"><?= customer_escape($orderError) ?></p>
            <?php } elseif (count($orders) === 0) { ?>
                <div class="customer-orders-empty">
                    <span class="customer-orders-empty-mark" aria-hidden="true">✳</span>
                    <h3>Your next good find starts here.</h3>
                    <p>Demo orders placed while signed in will show up here.</p>
                    <a class="button button-dark" href="../index.html#products">Explore the collection <span aria-hidden="true">→</span></a>
                </div>
            <?php } else { ?>
                <div class="customer-order-list">
                    <?php foreach ($orders as $order) {
                        $timestamp = strtotime($order['createdAt']);
                        $formattedDate = $timestamp === false ? $order['createdAt'] : date('M j, Y · g:i a', $timestamp);
                    ?>
                        <article class="customer-order">
                            <header class="customer-order-header">
                                <div><span class="customer-order-label">Order</span><h3><?= customer_escape($order['number']) ?></h3></div>
                                <div class="customer-order-total"><span><?= customer_escape($formattedDate) ?></span><strong>$<?= number_format($order['total'], 2) ?></strong></div>
                            </header>
                            <div class="customer-order-items">
                                <?php foreach ($order['items'] as $item) { ?>
                                    <div class="customer-order-item">
                                        <span><?= customer_escape($item['name']) ?> <small>× <?= $item['quantity'] ?></small></span>
                                        <strong>$<?= number_format($item['unitPrice'] * $item['quantity'], 2) ?></strong>
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="customer-order-status-row">
                                <div class="customer-order-status-copy">
                                    <span class="customer-order-status-badge <?= $order['status'] === 'cancelled' ? 'is-cancelled' : 'is-demo' ?>">
                                        <span aria-hidden="true"></span><?= $order['status'] === 'cancelled' ? 'Cancelled' : 'Demo order' ?>
                                    </span>
                                    <span class="customer-order-payment-note">No payment was processed</span>
                                </div>
                                <?php if ($order['status'] === 'demo') { ?>
                                    <form method="post" action="cancel-order.php" onsubmit="return confirm('Cancel this demo order? No payment or refund will be processed.');">
                                        <input type="hidden" name="csrf_token" value="<?= customer_escape(customer_csrf_token()) ?>">
                                        <input type="hidden" name="order_number" value="<?= customer_escape($order['number']) ?>">
                                        <button class="customer-cancel-order-button" type="submit" aria-label="Cancel demo order <?= customer_escape($order['number']) ?>">
                                            <span aria-hidden="true">×</span>Cancel demo order
                                        </button>
                                    </form>
                                <?php } ?>
                            </div>
                        </article>
                    <?php } ?>
                </div>
            <?php } ?>
        </section>
    </main>
    <footer class="customer-auth-footer">OnlineShop · Customer account</footer>
</body>
</html>