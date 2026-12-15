<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
staff_session_start();

if (staff_is_logged_in()) {
    header('Location: dashboard.php');
    exit();
}

$username = '';
$error = '';
$notice = isset($_GET['logged_out']) ? 'You have been signed out.' : '';

try {
    if (!staff_account_exists()) {
        header('Location: register.php');
        exit();
    }
} catch (PDOException $exception) {
    error_log('OnlineShop staff login: ' . $exception->getMessage());
    $error = 'Staff sign-in is unavailable. Check the local database setup.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInput = $_POST['username'] ?? '';
    $username = is_string($usernameInput) ? strtolower(trim($usernameInput)) : '';
    $password = $_POST['password'] ?? '';

    if (!staff_valid_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = 'This form expired. Refresh the page and try again.';
    } elseif (!is_string($usernameInput) || !preg_match('/^[a-zA-Z0-9_]{4,20}$/D', $username) || !is_string($password)) {
        $error = 'The username or password is incorrect.';
    } else {
        try {
            $statement = database()->prepare(
                'SELECT id, username, password_hash FROM staff_users WHERE username = ? LIMIT 1'
            );
            $statement->execute([$username]);
            $staffUser = $statement->fetch();

            if ($staffUser && password_verify($password, $staffUser['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['staff_id'] = (int) $staffUser['id'];
                $_SESSION['staff_username'] = $staffUser['username'];
                header('Location: dashboard.php');
                exit();
            }

            $error = 'The username or password is incorrect.';
        } catch (PDOException $exception) {
            error_log('OnlineShop staff login: ' . $exception->getMessage());
            $error = 'Staff sign-in is unavailable. Check the local database setup.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staff sign in | OnlineShop</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="../assets/css/staff-auth.css">
</head>
<body class="staff-auth-page">
    <header class="staff-auth-header">
        <a class="wordmark" href="../index.html">Online<span>Shop</span><i>.</i></a>
        <a class="staff-back-link" href="../index.html">Back to the shop</a>
    </header>
    <main class="staff-auth-main">
        <p class="eyebrow">Staff access</p>
        <h1>Welcome back.</h1>
        <p class="staff-auth-intro">Sign in to your OnlineShop staff account.</p>

        <?php if ($notice !== '') { ?><p class="staff-auth-notice" role="status"><?= staff_escape($notice) ?></p><?php } ?>
        <?php if ($error !== '') { ?><p class="staff-auth-error" role="alert"><?= staff_escape($error) ?></p><?php } ?>

        <form class="staff-auth-form" method="post" action="login.php">
            <input type="hidden" name="csrf_token" value="<?= staff_escape(staff_csrf_token()) ?>">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" minlength="4" maxlength="20" autocomplete="username" value="<?= staff_escape($username) ?>" required>

            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>

            <button class="button button-dark staff-auth-submit" type="submit">Sign in <span aria-hidden="true">→</span></button>
        </form>
        <p class="staff-auth-footnote">This staff sign-in is for the local learning project.</p>
    </main>
    <footer class="staff-auth-footer">OnlineShop · Staff area</footer>
</body>
</html>