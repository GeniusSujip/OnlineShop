<?php
declare(strict_types=1);

require_once __DIR__ . '/../customer/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    json_response(405, ['error' => 'Use GET to load the customer session.']);
}

header('Cache-Control: no-store, private');
customer_session_start();
$authenticated = customer_is_logged_in();

json_response(200, [
    'authenticated' => $authenticated,
    'csrfToken' => customer_csrf_token(),
    'name' => $authenticated ? $_SESSION['customer_name'] : null,
]);