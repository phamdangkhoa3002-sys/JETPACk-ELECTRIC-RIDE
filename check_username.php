
<?php
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

function usernameResponse($available, $message, $status = 200) {
    http_response_code($status);

    echo json_encode([
        'available' => $available,
        'message' => $message
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

// Only allow GET requests.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    usernameResponse(false, 'Phương thức không hợp lệ.', 405);
}

// Check that username is a string.
$username = $_GET['username'] ?? '';

if (!is_string($username)) {
    usernameResponse(false, 'Tên đăng nhập không hợp lệ.');
}

$username = trim($username);

// Validate username.
if (!preg_match('/^[A-Za-z0-9_]{4,30}$/', $username)) {
    usernameResponse(false, 'Tên đăng nhập không hợp lệ.');
}

try {

    $stmt = $conn->prepare(
        "SELECT COUNT(*) FROM tai_khoan
         WHERE TenDangNhap = :username"
    );

    $stmt->execute([
        ':username' => $username
    ]);

    $available = ((int)$stmt->fetchColumn() === 0);

    usernameResponse(
        $available,
        $available ? 'Có thể sử dụng.' : 'Đã tồn tại.'
    );

} catch (PDOException $e) {

    error_log('[JETPACK SECURITY] Username check failed: ' . $e->getMessage());

    usernameResponse(false, 'Không thể kiểm tra lúc này. Vui lòng thử lại.', 500);
}
