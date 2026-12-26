
<?php
/*
|--------------------------------------------------------------------------
| JETPACK ELECTRIC RIDE - SECURITY
|--------------------------------------------------------------------------
*/

// Prevent direct output before security headers.
if (headers_sent()) {
    exit('Security error: Headers already sent.');
}

// Detect HTTPS automatically.
// This allows HTTP on localhost and HTTPS on a real hosting server.
$isHTTPS = (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)
);

// Security headers.
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');

// Do not cache private pages.
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');

// Session security settings.
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.use_trans_sid', '0');

if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/jetpack_electric_ride/',
        'domain' => '',
        'secure' => $isHTTPS,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

/*
|--------------------------------------------------------------------------
| CSRF PROTECTION
|--------------------------------------------------------------------------
*/

function jetpack_csrf_token() {

    if (empty($_SESSION['jetpack_csrf_token'])) {
        $_SESSION['jetpack_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['jetpack_csrf_token'];
}

function jetpack_csrf_field() {

    return '<input type="hidden" name="csrf_token" value="' .
        htmlspecialchars(jetpack_csrf_token(), ENT_QUOTES, 'UTF-8') .
        '">';
}

function jetpack_verify_csrf() {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token)
        || empty($_SESSION['jetpack_csrf_token'])
        || !hash_equals($_SESSION['jetpack_csrf_token'], $token)
    ) {
        http_response_code(403);
        exit('Yêu cầu không hợp lệ. Vui lòng tải lại trang và thử lại.');
    }
}

/*
|--------------------------------------------------------------------------
| ADMIN ACCESS PROTECTION
|--------------------------------------------------------------------------
*/

function jetpack_require_login() {

    if (empty($_SESSION['user_role'])) {
        header('Location: /jetpack_electric_ride/login.php');
        exit;
    }
}

function jetpack_require_admin() {

    if (($_SESSION['user_role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Bạn không có quyền truy cập trang này.');
    }
}

/*
|--------------------------------------------------------------------------
| INPUT VALIDATION
|--------------------------------------------------------------------------
*/

function jetpack_clean_input($value) {

    if (!is_string($value)) {
        return '';
    }

    return trim($value);
}

/*
|--------------------------------------------------------------------------
| OUTPUT ESCAPING
|--------------------------------------------------------------------------
*/

function jetpack_safe_output($value) {

    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}
