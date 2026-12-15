<?php
declare(strict_types=1);

require_once __DIR__ . '/admin_layout.php';
staff_require_login();

$searchValue = $_GET['q'] ?? '';
$search = is_string($searchValue) ? trim($searchValue) : '';
$statusValue = $_GET['status'] ?? 'all';
$statusFilter = is_string($statusValue) && in_array($statusValue, ['demo', 'cancelled'], true)
    ? $statusValue
    : 'all';
$pageValue = $_GET['page'] ?? '1';
$requestedPage = is_string($pageValue) && ctype_digit($pageValue) ? max(1, (int) $pageValue) : 1;
$pageSize = 20;

$orders = [];
$itemsByOrder = [];
$totalOrders = 0;
$error = '';

try {
    $conditions = [];
    $parameters = [];
    if ($statusFilter !== 'all') {
        $conditions[] = 'o.status = ?';
        $parameters[] = $statusFilter;
    }
    if ($search !== '') {
        $conditions[] = '(o.order_number LIKE ? OR c.name LIKE ? OR c.email LIKE ?)';
        $term = '%' . $search . '%';
        array_push($parameters, $term, $term, $term);
    }
    $whereSql = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);

    $countStatement = database()->prepare(
        'SELECT COUNT(*)
         FROM orders o
         LEFT JOIN customers c ON c.id = o.customer_id' . $whereSql
    );
    $countStatement->execute($parameters);
    $totalOrders = (int) $countStatement->fetchColumn();

    $totalPages = max(1, (int) ceil($totalOrders / $pageSize));
    $page = min($requestedPage, $totalPages);
    $offset = ($page - 1) * $pageSize;

    $orderStatement = database()->prepare(
        'SELECT o.id, o.order_number, o.status, o.total, o.created_at,
                c.name AS customer_name, c.email AS customer_email
         FROM orders o
         LEFT JOIN customers c ON c.id = o.customer_id' . $whereSql . '
         ORDER BY o.created_at DESC, o.id DESC
         LIMIT ? OFFSET ?'
    );
    foreach ($parameters as $index => $parameter) {
        $orderStatement->bindValue($index + 1, $parameter, PDO::PARAM_STR);
    }
    $orderStatement->bindValue(count($parameters) + 1, $pageSize, PDO::PARAM_INT);
    $orderStatement->bindValue(count($parameters) + 2, $offset, PDO::PARAM_INT);
    $orderStatement->execute();
    $orders = $orderStatement->fetchAll();

    if ($orders !== []) {
        $orderIds = array_map(static fn (array $order): int => (int) $order['id'], $orders);
        $placeholders = implode(', ', array_fill(0, count($orderIds), '?'));
        $itemStatement = database()->prepare(
            'SELECT order_id, product_name, unit_price, quantity
             FROM order_items
             WHERE order_id IN (' . $placeholders . ')
             ORDER BY order_id, id'
        );
        foreach ($orderIds as $index => $orderId) {
            $itemStatement->bindValue($index + 1, $orderId, PDO::PARAM_INT);
        }
        $itemStatement->execute();

        foreach ($itemStatement->fetchAll() as $item) {
            $itemsByOrder[(int) $item['order_id']][] = $item;
        }
    }
} catch (PDOException $exception) {
    error_log('OnlineShop staff orders: ' . $exception->getMessage());
    $error = 'Orders are temporarily unavailable. Please check the database connection and try again.';
}

$totalPages = max(1, (int) ceil($totalOrders / $pageSize));
$page = min($requestedPage, $totalPages);
$firstResult = $totalOrders === 0 ? 0 : (($page - 1) * $pageSize) + 1;
$lastResult = min($page * $pageSize, $totalOrders);

staff_admin_header('Orders', 'orders');
?>

<form class="staff-order-filters" method="get" action="orders.php">
    <label class="sr-only" for="order-search">Search orders</label>
    <input
        id="order-search"
        name="q"
        type="search"
        value="<?= staff_escape($search) ?>"
        placeholder="Search order number, customer, or email"
    >
    <label class="sr-only" for="order-status">Filter by status</label>
    <select id="order-status" name="status">
        <option value="all" <?= $statusFilter === 'all' ? 'selected' : '' ?>>All statuses</option>
        <option value="demo" <?= $statusFilter === 'demo' ? 'selected' : '' ?>>Demo</option>
        <option value="cancelled" <?= $statusFilter === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
    </select>
    <button class="staff-admin-button staff-admin-button-primary" type="submit">Find orders</button>
    <?php if ($search !== '' || $statusFilter !== 'all') { ?>
        <a class="staff-admin-button" href="orders.php">Clear</a>
    <?php } ?>
</form>

<?php if ($error !== '') { ?>
    <p class="staff-admin-error" role="alert"><?= staff_escape($error) ?></p>
<?php } else { ?>
    <p class="staff-order-results" role="status">
        <?= $totalOrders === 0
            ? 'No orders found'
            : 'Showing ' . $firstResult . '–' . $lastResult . ' of ' . $totalOrders . ' orders' ?>
    </p>

    <?php if ($orders === []) { ?>
        <div class="staff-admin-empty">
            <?= $search !== '' || $statusFilter !== 'all'
                ? 'No orders match your search. Try another order number, customer, or status.'
                : 'No orders have been placed yet.' ?>
        </div>
    <?php } else { ?>
        <div class="staff-order-list">
            <?php foreach ($orders as $order) {
                $orderId = (int) $order['id'];
                $timestamp = strtotime($order['created_at']);
                $formattedDate = $timestamp === false ? (string) $order['created_at'] : date('M j, Y · g:i a', $timestamp);
                $isCancelled = $order['status'] === 'cancelled';
                $customerName = (string) ($order['customer_name'] ?? '');
                $customerEmail = (string) ($order['customer_email'] ?? '');
            ?>
                <article class="staff-order-card">
                    <header class="staff-order-card-header">
                        <div>
                            <span class="staff-order-label">Order</span>
                            <h2><?= staff_escape($order['order_number']) ?></h2>
                        </div>
                        <span class="staff-order-badge <?= $isCancelled ? 'is-cancelled' : 'is-demo' ?>">
                            <?= $isCancelled ? 'Cancelled' : 'Demo order' ?>
                        </span>
                    </header>
                    <div class="staff-order-summary">
                        <div>
                            <span>Customer</span>
                            <strong><?= staff_escape($customerName !== '' ? $customerName : 'Guest checkout') ?></strong>
                            <?php if ($customerEmail !== '') { ?>
                                <small><?= staff_escape($customerEmail) ?></small>
                            <?php } ?>
                        </div>
                        <div>
                            <span>Order date</span>
                            <strong><?= staff_escape($formattedDate) ?></strong>
                        </div>
                        <div>
                            <span>Order total</span>
                            <strong>$<?= number_format((float) $order['total'], 2) ?></strong>
                        </div>
                    </div>
                    <div class="staff-order-items">
                        <h3>Items</h3>
                        <?php if (empty($itemsByOrder[$orderId])) { ?>
                            <p class="staff-order-no-items">No item details are available for this order.</p>
                        <?php } else { ?>
                            <ul>
                                <?php foreach ($itemsByOrder[$orderId] as $item) { ?>
                                    <li>
                                        <span>
                                            <?= staff_escape($item['product_name']) ?>
                                            <small>× <?= (int) $item['quantity'] ?> at $<?= number_format((float) $item['unit_price'], 2) ?></small>
                                        </span>
                                        <strong>$<?= number_format((float) $item['unit_price'] * (int) $item['quantity'], 2) ?></strong>
                                    </li>
                                <?php } ?>
                            </ul>
                        <?php } ?>
                    </div>
                </article>
            <?php } ?>
        </div>

        <?php if ($totalPages > 1) { ?>
            <nav class="staff-order-pagination" aria-label="Order pages">
                <?php if ($page > 1) {
                    $previousUrl = 'orders.php?' . http_build_query([
                        'q' => $search,
                        'status' => $statusFilter,
                        'page' => $page - 1,
                    ]);
                ?>
                    <a class="staff-admin-button" href="<?= staff_escape($previousUrl) ?>">← Previous</a>
                <?php } else { ?>
                    <span></span>
                <?php } ?>
                <span>Page <?= $page ?> of <?= $totalPages ?></span>
                <?php if ($page < $totalPages) {
                    $nextUrl = 'orders.php?' . http_build_query([
                        'q' => $search,
                        'status' => $statusFilter,
                        'page' => $page + 1,
                    ]);
                ?>
                    <a class="staff-admin-button" href="<?= staff_escape($nextUrl) ?>">Next →</a>
                <?php } else { ?>
                    <span></span>
                <?php } ?>
            </nav>
        <?php } ?>
    <?php } ?>
<?php } ?>

<?php staff_admin_footer(); ?>
