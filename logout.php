
<?php
require_once __DIR__ . '/auth.php';

// Logout must use POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Phương thức không hợp lệ.');
}

// Verify CSRF token.
// This function is provided by security.php.
jetpack_verify_csrf();

// Clear session data.
$_SESSION = [];

// Delete the session cookie using the same settings.
if (ini_get('session.use_cookies')) {

    $params = session_get_cookie_params();

    setcookie(session_name(), '', [
        'expires' => time() - 42000,
        'path' => $params['path'],
        'domain' => $params['domain'],
        'secure' => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite'] ?? 'Lax'
    ]);
}

// Destroy session.
session_destroy();

// Return to homepage.
header('Location: index.php');
exit;
