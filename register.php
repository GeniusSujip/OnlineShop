<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
staff_session_start();

if (staff_is_logged_in()) {
    header('Location: dashboard.php');
    exit();
}

$username = '';
$errors = [];
$staffId = null;

try {
    if (staff_account_exists()) {
        header('Location: login.php');
        exit();
    }
} catch (PDOException $exception) {
    error_log('OnlineShop staff registration: ' . $exception->getMessage());
    $errors[] = 'Registration is unavailable. Check the local database setup.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && count($errors) === 0) {
    $usernameInput = $_POST['username'] ?? '';
    $username = is_string($usernameInput) ? strtolower(trim($usernameInput)) : '';
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    if (!staff_valid_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'This form expired. Refresh the page and try again.';
    }
    if (!is_string($usernameInput) || !preg_match('/^[a-zA-Z0-9_]{4,20}$/D', $username)) {
        $errors[] = 'Choose a username with 4 to 20 letters, numbers, or underscores.';
    }
    if (!is_string($password) || strlen($password) < 8) {
        $errors[] = 'Choose a password with at least 8 characters.';
    }
    if (!is_string($passwordConfirm) || $password !== $passwordConfirm) {
        $errors[] = 'The password confirmation does not match.';
    }

    if (count($errors) === 0) {
        try {
            $pdo = database();
            $lock = $pdo->query("SELECT GET_LOCK('onlineshop_staff_registration', 5)")->fetchColumn();
            if ((int) $lock !== 1) {
                $errors[] = 'Registration is busy. Please try again.';
            } else {
                try {
                    if (staff_account_exists()) {
                        $errors[] = 'A staff account already exists. Sign in instead.';
                    } else {
                        $statement = $pdo->prepare(
                            'INSERT INTO staff_users (username, password_hash) VALUES (?, ?)'
                        );
                        $statement->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
                        $staffId = (int) $pdo->lastInsertId();
                    }
                } finally {
                    $pdo->query("SELECT RELEASE_LOCK('onlineshop_staff_registration')");
                }
            }
        } catch (PDOException $exception) {
            error_log('OnlineShop staff registration: ' . $exception->getMessage());
            $errors[] = 'Could not create the staff account. Check the local database setup.';
        }
    }

    if ($staffId !== null) {
        session_regenerate_id(true);
        $_SESSION['staff_id'] = $staffId;
        $_SESSION['staff_username'] = $username;
        header('Location: dashboard.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create staff account | OnlineShop</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="../assets/css/staff-auth.css">
</head>
<body class="staff-auth-page">
    <header class="staff-auth-header">
        <a class="wordmark" href="../index.html">Online<span>Shop</span><i>.</i></a>
        <a class="staff-back-link" href="../index.html">Back to the shop</a>
    </header>
    <main class="staff-auth-main">
        <p class="eyebrow">First-time setup</p>
        <h1>Create your staff account.</h1>
        <p class="staff-auth-intro">Registration is available only until the first staff account is created.</p>

        <?php if (count($errors) > 0) { ?>
            <div class="staff-auth-error" role="alert">
                <?php foreach ($errors as $error) { ?><p><?= staff_escape($error) ?></p><?php } ?>
            </div>
        <?php } ?>

        <form class="staff-auth-form" method="post" action="register.php">
            <input type="hidden" name="csrf_token" value="<?= staff_escape(staff_csrf_token()) ?>">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" minlength="4" maxlength="20" autocomplete="username" value="<?= staff_escape($username) ?>" required>

            <label for="password">Password</label>
            <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>

            <label for="password-confirm">Confirm password</label>
            <input id="password-confirm" name="password_confirm" type="password" minlength="8" autocomplete="new-password" required>

            <button class="button button-dark staff-auth-submit" type="submit">Create account <span aria-hidden="true">→</span></button>
        </form>
        <p class="staff-auth-footnote">Use this setup only on your local XAMPP project.</p>
    </main>
    <footer class="staff-auth-footer">OnlineShop · Staff area</footer>
</body>
</html>