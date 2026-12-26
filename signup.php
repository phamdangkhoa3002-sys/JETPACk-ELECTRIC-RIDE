<?php
require_once __DIR__ . '/auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Reject arrays or unexpected values instead of passing them to string functions.
    $rawUsername = $_POST['username'] ?? '';
    $rawEmail = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (
        !is_string($rawUsername) ||
        !is_string($rawEmail) ||
        !is_string($password) ||
        !is_string($confirmPassword)
    ) {
        $errors[] = 'Dữ liệu đăng ký không hợp lệ.';
    } else {
        $username = trim($rawUsername);
        $email = trim($rawEmail);

        if (!accountCheckCsrf()) {
            $errors[] = 'Phiên làm việc không hợp lệ. Vui lòng tải lại trang.';
        }

        if (!preg_match('/^[A-Za-z0-9_]{4,30}$/', $username)) {
            $errors[] = 'Tên đăng nhập phải có 4–30 ký tự, chỉ gồm chữ không dấu, số và dấu gạch dưới.';
        }

        if (
            $email === '' ||
            strlen($email) > 150 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $errors[] = 'Địa chỉ email không hợp lệ (tối đa 150 ký tự).';
        }

        if (
            strlen($password) < 8 ||
            !preg_match('/[A-Z]/', $password) ||
            !preg_match('/[0-9]/', $password)
        ) {
            $errors[] = 'Mật khẩu phải có ít nhất 8 ký tự, gồm ít nhất 1 chữ in hoa và 1 chữ số.';
        }

        if ($password !== $confirmPassword) {
            $errors[] = 'Mật khẩu xác nhận không khớp.';
        }
    }

    // Check username availability on the server; the browser check is only a convenience.
    if (!$errors) {
        try {
            $check = $conn->prepare(
                "SELECT COUNT(*) FROM tai_khoan WHERE TenDangNhap = :username"
            );
            $check->execute([':username' => $username]);

            if ((int)$check->fetchColumn() > 0) {
                $errors[] = 'Tên đăng nhập này đã tồn tại. Vui lòng chọn tên khác.';
            }
        } catch (PDOException $e) {
            $errors[] = 'Không thể kiểm tra thông tin đăng ký lúc này. Vui lòng thử lại.';
        }
    }

    if (!$errors) {
        try {
            $checkEmail = $conn->prepare(
                "SELECT COUNT(*) FROM tai_khoan WHERE Email = :email"
            );
            $checkEmail->execute([':email' => $email]);

            if ((int)$checkEmail->fetchColumn() > 0) {
                $errors[] = 'Email này đã được sử dụng.';
            }
        } catch (PDOException $e) {
            $errors[] = 'Không thể kiểm tra thông tin đăng ký lúc này. Vui lòng thử lại.';
        }
    }

    if (!$errors) {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            if ($hash === false) {
                throw new RuntimeException('Password hashing failed.');
            }

            // Role is fixed on the server; users cannot register as administrators.
            $insert = $conn->prepare(
                "INSERT INTO tai_khoan (TenDangNhap, Email, MatKhau, VaiTro)
                 VALUES (:username, :email, :password, 'khach hang')"
            );

            $insert->execute([
                ':username' => $username,
                ':email' => $email,
                ':password' => $hash
            ]);

            // Prevent reuse of the same form token after successful registration.
            unset($_SESSION['account_csrf']);

            header('Location: login.php?registered=1');
            exit;

        } catch (PDOException $e) {
            // Database unique constraints should also protect username and email.
            $errors[] = 'Không thể tạo tài khoản. Tên đăng nhập hoặc email có thể đã được sử dụng.';
        } catch (RuntimeException $e) {
            $errors[] = 'Không thể bảo mật mật khẩu lúc này. Vui lòng thử lại.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký | JETPACK ELECTRIC RIDE</title>
        <link rel="icon" type="image/png" href="/jetpack_electric_ride/assets/images/favicon-16x16.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;background:linear-gradient(135deg,#07131c,#102b38 58%,#087d91);font-family:Arial,sans-serif;display:flex;align-items:center;justify-content:center;padding:24px}
        .auth-wrap{width:100%;max-width:510px}
        .brand{color:#fff;text-align:center;margin-bottom:22px;font-weight:800;letter-spacing:1.5px}
        .brand span{color:#14e5f9}
        .auth-card{background:#fff;border-radius:22px;padding:36px;box-shadow:0 22px 65px #0005}
        .auth-icon{width:58px;height:58px;border-radius:17px;background:#e7fbfd;color:#00a9bd;display:grid;place-items:center;font-size:24px;margin:0 auto 18px}
        h1{text-align:center;font-size:27px;font-weight:800;color:#172b3a;margin-bottom:8px}
        .subtitle{text-align:center;color:#71808a;margin-bottom:24px}
        .form-label{font-weight:700;color:#243746}
        .form-control{padding:11px 13px;border-radius:11px;border:1px solid #dce5e9}
        .form-control:focus{border-color:#14cfe2;box-shadow:0 0 0 .2rem #14e5f933}
        .btn-main{background:#10cfe2;color:#09232c;border:0;border-radius:11px;padding:13px;font-weight:800}
        .btn-main:hover{background:#00b8cc;color:#09232c}
        .auth-links{text-align:center;color:#6d7b84;margin-top:20px;font-size:14px}
        .auth-links a{color:#009caf;font-weight:700;text-decoration:none}
        .back-link{display:block;text-align:center;color:#d7faff;text-decoration:none;margin-top:20px;font-size:14px}
        .hint{font-size:12px;color:#71808a;margin-top:6px}
        .status{font-size:13px;margin-top:6px;min-height:18px}
        .alert{border-radius:11px;font-size:14px}
    </style>
</head>
<body>
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-icon"><i class="fa-solid fa-user-plus"></i></div>
        <h1>Tạo tài khoản</h1>
        <p class="subtitle">Đăng ký để trải nghiệm JETPACK ELECTRIC RIDE.</p>

        <?php if ($errors): ?>
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    <?php foreach ($errors as $error): ?>
                        <li><?= accountEscape($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="signup.php" id="signupForm">
            <input type="hidden" name="csrf_token" value="<?= accountEscape(accountCsrfToken()) ?>">

            <div class="mb-3">
                <label class="form-label" for="username">Tên đăng nhập</label>
                <input class="form-control" type="text" id="username" name="username"
                       value="<?= accountEscape($username) ?>" minlength="4" maxlength="30"
                       pattern="[A-Za-z0-9_]{4,30}" autocomplete="username" required>
                <div class="hint">4–30 ký tự, dùng chữ không dấu, số hoặc dấu gạch dưới.</div>
                <div class="status" id="usernameStatus" aria-live="polite"></div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" type="email" id="email" name="email"
                       value="<?= accountEscape($email) ?>" maxlength="150" autocomplete="email" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Mật khẩu</label>
                <input class="form-control" type="password" id="password" name="password"
                       minlength="8" autocomplete="new-password" required>
                <div class="hint">Ít nhất 8 ký tự, có ít nhất 1 chữ in hoa và 1 chữ số.</div>
            </div>

            <div class="mb-4">
                <label class="form-label" for="confirm_password">Xác nhận mật khẩu</label>
                <input class="form-control" type="password" id="confirm_password" name="confirm_password"
                       minlength="8" autocomplete="new-password" required>
            </div>

            <button class="btn btn-main w-100" type="submit">TẠO TÀI KHOẢN</button>
        </form>

        <div class="auth-links">
            Đã có tài khoản? <a href="login.php">Đăng nhập</a>
        </div>
    </div>
    <a class="back-link" href="index.php"><i class="fa-solid fa-arrow-left me-1"></i> Quay lại trang chủ</a>
</div>

<script>
const usernameInput = document.getElementById('username');
const usernameStatus = document.getElementById('usernameStatus');
let usernameTimer;

usernameInput.addEventListener('input', function () {
    clearTimeout(usernameTimer);
    const username = this.value.trim();

    if (username.length === 0) {
        usernameStatus.textContent = '';
        return;
    }

    if (!/^[A-Za-z0-9_]{4,30}$/.test(username)) {
        usernameStatus.textContent = 'Tên đăng nhập phải có 4–30 ký tự hợp lệ.';
        usernameStatus.style.color = '#dc3545';
        return;
    }

    usernameStatus.textContent = 'Đang kiểm tra...';
    usernameStatus.style.color = '#71808a';

    usernameTimer = setTimeout(async () => {
        try {
            const response = await fetch('check_username.php?username=' + encodeURIComponent(username));
            const result = await response.json();

            if (usernameInput.value.trim() !== username) return;

            usernameStatus.textContent = result.available
                ? 'Tên đăng nhập có thể sử dụng.'
                : 'Tên đăng nhập đã tồn tại.';
            usernameStatus.style.color = result.available ? '#138a4b' : '#dc3545';
        } catch (error) {
            usernameStatus.textContent = 'Không thể kiểm tra lúc này. Hệ thống sẽ kiểm tra khi đăng ký.';
            usernameStatus.style.color = '#71808a';
        }
    }, 350);
});

document.getElementById('signupForm').addEventListener('submit', function (event) {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;

    if (!/[A-Z]/.test(password) || !/[0-9]/.test(password) || password.length < 8) {
        event.preventDefault();
        alert('Mật khẩu cần ít nhất 8 ký tự, có chữ in hoa và chữ số.');
        return;
    }

    if (password !== confirmPassword) {
        event.preventDefault();
        alert('Mật khẩu xác nhận không khớp.');
    }
});
</script>
</body>
</html>
