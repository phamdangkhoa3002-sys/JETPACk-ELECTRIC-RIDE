<?php
/*
|--------------------------------------------------------------------------
| JETPACK ELECTRIC RIDE - ACCOUNT AUTHENTICATION
|--------------------------------------------------------------------------
| Include this file before any HTML output.
| security.php must be loaded first so session settings are applied
| before PHP starts the session.
*/

require_once __DIR__ . '/security.php';
require_once __DIR__ . '/config/cons.php';

/*
|--------------------------------------------------------------------------
| OUTPUT ESCAPING
|--------------------------------------------------------------------------
*/

function accountEscape($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/*
|--------------------------------------------------------------------------
| ACCOUNT CSRF PROTECTION
|--------------------------------------------------------------------------
| Kept for compatibility with your existing login/signup forms.
| Forms using accountCsrfToken() must validate with accountCheckCsrf().
*/

function accountCsrfToken() {
    if (empty($_SESSION['account_csrf'])) {
        $_SESSION['account_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['account_csrf'];
}

function accountCheckCsrf() {
    if (
        !isset($_POST['csrf_token'], $_SESSION['account_csrf'])
        || !is_string($_POST['csrf_token'])
        || !hash_equals($_SESSION['account_csrf'], $_POST['csrf_token'])
    ) {
        return false;
    }

    return true;
}

/*
|--------------------------------------------------------------------------
| LOGIN STATUS
|--------------------------------------------------------------------------
*/

function isLoggedIn() {
    return !empty($_SESSION['user_id']);
}

/*
|--------------------------------------------------------------------------
| REQUIRE LOGIN
|--------------------------------------------------------------------------
*/

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /jetpack_electric_ride/login.php');
        exit;
    }
}

/*
|--------------------------------------------------------------------------
| ROLE PROTECTION
|--------------------------------------------------------------------------
*/

function requireRole($role) {
    requireLogin();

    if (($_SESSION['user_role'] ?? '') !== $role) {
        http_response_code(403);
        exit('Bạn không có quyền truy cập trang này.');
    }
}
?>
