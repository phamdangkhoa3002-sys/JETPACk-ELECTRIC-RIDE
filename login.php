<?php
require_once __DIR__ . '/auth.php';

// If the user is already logged in, send them to the homepage.
// Admins can open the dashboard using the Quản trị button in the header.
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedUsername = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Only accept normal text values from the login form.
    if (!is_string($submittedUsername) || !is_string($password)) {
        $error = 'Dữ liệu đăng nhập không hợp lệ.';
    } else {
        $username = trim($submittedUsername);

        if (!accountCheckCsrf()) {
            $error = 'Phiên làm việc không hợp lệ. Vui lòng tải lại trang.';
        } elseif ($username === '' || $password === '') {
            $error = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.';
        } else {
        $stmt = $conn->prepare(
            "SELECT MaTaiKhoan, TenDangNhap, Email, MatKhau, VaiTro
             FROM tai_khoan
             WHERE TenDangNhap = :username
             LIMIT 1"
        );
        $stmt->execute([':username' => $username]);
        $account = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($account && password_verify($password, $account['MatKhau'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = (int)$account['MaTaiKhoan'];
            $_SESSION['username'] = $account['TenDangNhap'];
            $_SESSION['user_email'] = $account['Email'];
            $_SESSION['user_role'] = $account['VaiTro'];

            // Both admin and customers return to the public homepage after login.
            header('Location: index.php');
            exit;
        } else {
            $error = 'Tên đăng nhập hoặc mật khẩu không chính xác.';
        }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập | JETPACK ELECTRIC RIDE</title>
        <link rel="icon" type="image/png" href="/jetpack_electric_ride/assets/images/favicon-16x16.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;background:linear-gradient(135deg,#07131c,#102b38 58%,#087d91);font-family:Arial,sans-serif;display:flex;align-items:center;justify-content:center;padding:24px}
        .auth-wrap{width:100%;max-width:460px}
        .brand{color:#fff;text-align:center;margin-bottom:22px;font-weight:800;letter-spacing:1.5px}
        .brand span{color:#14e5f9}
        .auth-card{background:#fff;border-radius:22px;padding:38px;box-shadow:0 22px 65px #0005}
        .auth-icon{width:58px;height:58px;border-radius:17px;background:#e7fbfd;color:#00a9bd;display:grid;place-items:center;font-size:24px;margin:0 auto 18px}
        h1{text-align:center;font-size:27px;font-weight:800;color:#172b3a;margin-bottom:8px}
        .subtitle{text-align:center;color:#71808a;margin-bottom:26px}
        .form-label{font-weight:700;color:#243746}
        .form-control{padding:12px 14px;border-radius:11px;border:1px solid #dce5e9}
        .form-control:focus{border-color:#14cfe2;box-shadow:0 0 0 .2rem #14e5f933}
        .btn-main{background:#10cfe2;color:#09232c;border:0;border-radius:11px;padding:13px;font-weight:800}
        .btn-main:hover{background:#00b8cc;color:#09232c}
        .auth-links{text-align:center;color:#6d7b84;margin-top:22px;font-size:14px}
        .auth-links a{color:#009caf;font-weight:700;text-decoration:none}
        .back-link{display:block;text-align:center;color:#d7faff;text-decoration:none;margin-top:20px;font-size:14px}
        .alert{border-radius:11px;font-size:14px}
    </style>
</head>
<body>
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-icon"><i class="fa-solid fa-right-to-bracket"></i></div>
        <h1>Đăng nhập</h1>
        <p class="subtitle">Chào mừng bạn quay trở lại!</p>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?= accountEscape($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <input type="hidden" name="csrf_token" value="<?= accountEscape(accountCsrfToken()) ?>">
            <div class="mb-3">
                <label class="form-label" for="username">Tên đăng nhập</label>
                <input class="form-control" type="text" id="username" name="username"
                       value="<?= accountEscape($username) ?>" autocomplete="username" required>
            </div>
            <div class="mb-4">
                <label class="form-label" for="password">Mật khẩu</label>
                <input class="form-control" type="password" id="password" name="password"
                       autocomplete="current-password" required>
            </div>
            <button class="btn btn-main w-100" type="submit">ĐĂNG NHẬP</button>
        </form>

        <div class="auth-links">
            Chưa có tài khoản? <a href="signup.php">Đăng ký ngay</a>
        </div>
    </div>
    <a class="back-link" href="index.php"><i class="fa-solid fa-arrow-left me-1"></i> Quay lại trang chủ</a>
</div>
</body>
</html>
