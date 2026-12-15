<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
customer_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Use the order history form to cancel an order.');
}

$returnToAccount = static function (string $message, string $type = 'error'): never {
    $_SESSION['customer_order_notice'] = $message;
    $_SESSION['customer_order_notice_type'] = $type;
    header('Location: account.php#customer-orders-title', true, 303);
    exit();
};

if (!customer_valid_csrf_token($_POST['csrf_token'] ?? null)) {
    $returnToAccount('Your session expired. Refresh the page and try again.');
}

$orderNumber = $_POST['order_number'] ?? '';
if (!is_string($orderNumber) || !preg_match('/^[A-Z0-9-]{1,32}$/D', $orderNumber)) {
    $returnToAccount('The order number is invalid.');
}

$pdo = null;
try {
    $pdo = database();
    $pdo->beginTransaction();

    $orderStatement = $pdo->prepare(
        'SELECT id, status, stock_reserved
         FROM orders
         WHERE order_number = ? AND customer_id = ?
         FOR UPDATE'
    );
    $orderStatement->execute([$orderNumber, (int) $_SESSION['customer_id']]);
    $order = $orderStatement->fetch();

    if (!$order) {
        $pdo->rollBack();
        $returnToAccount('That order was not found in your account.');
    }

    if ($order['status'] === 'cancelled') {
        $pdo->rollBack();
        $returnToAccount('This order has already been cancelled.', 'notice');
    }

    if ($order['status'] !== 'demo') {
        $pdo->rollBack();
        $returnToAccount('This order can no longer be cancelled.');
    }

    if ((bool) $order['stock_reserved']) {
        $itemsStatement = $pdo->prepare(
            'SELECT product_id, quantity
             FROM order_items
             WHERE order_id = ? AND product_id IS NOT NULL
             ORDER BY product_id
             FOR UPDATE'
        );
        $itemsStatement->execute([(int) $order['id']]);
        $stockStatement = $pdo->prepare(
            'UPDATE products SET stock = stock + ? WHERE id = ?'
        );

        foreach ($itemsStatement->fetchAll() as $item) {
            $stockStatement->execute([(int) $item['quantity'], $item['product_id']]);
        }
    }

    $cancelStatement = $pdo->prepare(
        "UPDATE orders
         SET status = 'cancelled', stock_reserved = 0
         WHERE id = ? AND customer_id = ? AND status = 'demo'"
    );
    $cancelStatement->execute([
        (int) $order['id'],
        (int) $_SESSION['customer_id'],
    ]);

    if ($cancelStatement->rowCount() !== 1) {
        throw new RuntimeException('The order status changed before cancellation completed.');
    }

    $pdo->commit();
    $returnToAccount('Order ' . $orderNumber . ' cancelled. No payment or refund was processed.', 'notice');
} catch (Throwable $error) {
    if ($pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('OnlineShop order cancellation: ' . $error->getMessage());
    $returnToAccount('We could not cancel that order right now. Please try again.');
}
