<?php
// Load the shared authentication/security layer before reading session data.
require_once __DIR__ . '/../auth.php';

$isLoggedIn = !empty($_SESSION['user_id']);
$username = $_SESSION['username'] ?? '';
$role = $_SESSION['user_role'] ?? '';
$baseUrl = '/jetpack_electric_ride';
?>

<!-- Header layout and account-button styling -->
<style>
    /* Keep the header compact while giving each area its own space. */
    .site-header .container.navbar {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr) auto;
        align-items: center;
        column-gap: clamp(12px, 1.8vw, 26px);
        min-height: 76px;
    }

    .site-header .logo {
        flex-shrink: 0;
        margin: 0;
    }

    /* Navigation links share the available middle space evenly. */
    .site-header .nav-menu {
        display: flex;
        align-items: center;
        justify-content: space-evenly;
        gap: clamp(7px, 1vw, 16px);
        min-width: 0;
        margin: 0;
        padding: 0;
    }

    .site-header .nav-menu > a,
    .site-header .nav-dropdown > a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 9px 5px;
        color: inherit;
        font-size: clamp(12px, 0.92vw, 14px);
        font-weight: 600;
        line-height: 1.25;
        text-decoration: none;
        white-space: nowrap;
    }

    .site-header .nav-menu > a:hover,
    .site-header .nav-dropdown > a:hover {
        color: #00aebe;
    }

    .site-header .nav-dropdown {
        position: relative;
        flex-shrink: 0;
    }

    .site-header .dropdown-menu-custom {
        z-index: 1000;
    }

    /* Compact account controls on the right. */
    .site-header .auth-buttons {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: nowrap;
        gap: 6px;
        min-width: 0;
    }

    .site-header .auth-buttons a,
    .site-header .auth-buttons button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 11px;
        border: 1px solid transparent;
        border-radius: 22px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
        text-decoration: none;
        white-space: nowrap;
        transition: 0.2s ease;
    }

    .site-header .auth-buttons .btn-login {
        color: #172B3A;
        background: transparent;
        border-color: #14BFD2;
    }

    .site-header .auth-buttons .btn-login:hover {
        color: #172B3A;
        background: #DDFBFE;
    }

    .site-header .auth-buttons .btn-signup,
    .site-header .auth-buttons .btn-admin {
        color: #172B3A;
        background: #14E5F9;
        border-color: #14E5F9;
    }

    .site-header .auth-buttons .btn-signup:hover,
    .site-header .auth-buttons .btn-admin:hover {
        color: #102B38;
        background: #00C4D8;
        border-color: #00C4D8;
    }

    .site-header .auth-buttons .btn-logout {
        color: #fff;
        background: #172B3A;
        border-color: #172B3A;
    }

    .site-header .auth-buttons .btn-logout:hover {
        background: #30495B;
        border-color: #30495B;
    }

    .site-header .auth-buttons .logout-form {
        display: inline-flex;
        margin: 0;
    }

    .site-header .auth-buttons button.btn-logout {
        font-family: inherit;
        cursor: pointer;
    }

    .site-header .welcome-user {
        max-width: 125px;
        overflow: hidden;
        color: #172B3A;
        font-size: 12px;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Slightly tighter desktop layout on smaller laptop screens. */
    @media (max-width: 1200px) and (min-width: 992px) {
        .site-header .container.navbar {
            column-gap: 10px;
        }

        .site-header .nav-menu {
            gap: 4px;
        }

        .site-header .nav-menu > a,
        .site-header .nav-dropdown > a {
            font-size: 12px;
            padding-left: 3px;
            padding-right: 3px;
        }

        .site-header .auth-buttons a,
        .site-header .auth-buttons button {
            padding: 7px 8px;
            font-size: 11px;
        }
    }

    /* Keep the existing mobile-menu behavior; only make account controls wrap neatly. */
    @media (max-width: 991px) {
        .site-header .container.navbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 8px;
        }

        .site-header .auth-buttons {
            order: 3;
            width: 100%;
            justify-content: center;
            padding: 5px 0 10px;
        }

        .site-header .welcome-user {
            max-width: 160px;
        }
    }

    @media (max-width: 420px) {
        .site-header .auth-buttons {
            gap: 5px;
        }

        .site-header .auth-buttons a,
        .site-header .auth-buttons button {
            padding: 7px 9px;
            font-size: 11px;
        }
    }
</style>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Header</title>

    <link rel="icon" type="image/png"
          href="/jetpack_electric_ride/assets/images/favicon-16x16.png">

    <link rel="stylesheet" href="/jetpack_electric_ride/assets/css/style.css">
</head>

<header class="site-header">



    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <div class="container navbar">

        <!-- Logo -->
        <a href="<?= $baseUrl ?>/index.php" class="logo">
            <span class="logo-icon">
                <img src="<?= $baseUrl ?>/assets/images/logo.png"
                     alt="JETPACK Logo">
            </span>
        </a>

        <!-- Navigation -->
        <nav class="nav-menu" id="navMenu">

            <a href="<?= $baseUrl ?>/intro.php">Giới thiệu</a>

            <div class="nav-dropdown">
                <a href="<?= $baseUrl ?>/product.php">
                    Sản phẩm
                    <i class="fa-solid fa-chevron-down"></i>
                </a>

                <div class="dropdown-menu-custom">
                    <a href="<?= $baseUrl ?>/product.php?type=car">
                        Tất cả ô tô điện
                    </a>

                    <a href="<?= $baseUrl ?>/product.php?type=bike">
                        Tất cả xe máy điện
                    </a>
                </div>
            </div>

            <a href="<?= $baseUrl ?>/accessory.php">Phụ kiện xe</a>
            <a href="<?= $baseUrl ?>/aftersales.php">Hậu mãi</a>
            <a href="<?= $baseUrl ?>/pin_tram_sac.php">Pin &amp; Trạm sạc</a>
            <a href="<?= $baseUrl ?>/luu_tru_nang_luong.php">Tiết kiệm năng lượng</a>

        </nav>

        <!-- Account buttons -->
        <div class="auth-buttons">

            <?php if (!$isLoggedIn): ?>

                <a href="<?= $baseUrl ?>/login.php" class="btn-login">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    Đăng nhập
                </a>

                <a href="<?= $baseUrl ?>/signup.php" class="btn-signup">
                    <i class="fa-solid fa-user-plus"></i>
                    Đăng ký
                </a>

            <?php else: ?>

                <span class="welcome-user">
                    Xin chào, <?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>
                </span>

                <?php if ($role === 'admin'): ?>
                    <a href="<?= $baseUrl ?>/admin/quantri.php" class="btn-admin">
                        <i class="fa-solid fa-gauge"></i>
                        Quản trị
                    </a>
                <?php endif; ?>

                <form action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/logout.php"
                      method="POST"
                      class="logout-form">
                    <?= function_exists('jetpack_csrf_field') ? jetpack_csrf_field() : '' ?>

                    <button type="submit" class="btn-logout">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Đăng xuất
                    </button>
                </form>

            <?php endif; ?>

        </div>

        <!-- Mobile menu button -->
        <button class="mobile-menu-btn" id="mobileMenuBtn"
                type="button" aria-label="Mở menu">
            <i class="fa-solid fa-bars"></i>
        </button>

    </div>
</header>
