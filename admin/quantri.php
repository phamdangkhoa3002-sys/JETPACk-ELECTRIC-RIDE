<?php

// =========================
// SECURITY AND DATABASE
// =========================

require_once __DIR__ . '/../security.php';

// Only administrators can access this page.
jetpack_require_admin();

require_once __DIR__ . '/../function/function.php';


// =========================
// DASHBOARD STATISTICS
// =========================

// Total products
$stmt = $conn->prepare("SELECT COUNT(*) FROM sanpham");
$stmt->execute();
$totalProducts = $stmt->fetchColumn();

// Active products
$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM sanpham
    WHERE TrangThai = 1
");
$stmt->execute();
$activeProducts = $stmt->fetchColumn();

// Count electric cars
$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM sanpham
    WHERE LoaiXe = 'Ô tô điện'
");
$stmt->execute();
$totalCars = $stmt->fetchColumn();

// Count electric motorcycles
$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM sanpham
    WHERE LoaiXe = 'Xe máy điện'
");
$stmt->execute();
$totalBikes = $stmt->fetchColumn();


// =========================
// LATEST PRODUCTS
// =========================

$stmt = $conn->prepare("
    SELECT *
    FROM sanpham
    ORDER BY MaSP DESC
    LIMIT 5
");

$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>JETPACK - Quản trị</title>

    <link rel="icon" type="image/png"
          href="/jetpack_electric_ride/assets/images/favicon-16x16.png">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

/* =========================
   GENERAL
========================= */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #F5FAFC;
    color: #172B3A;
}

a {
    text-decoration: none;
    color: inherit;
}

/* =========================
   SIDEBAR
========================= */

.admin-sidebar {
    width: 250px;
    height: 100vh;
    background: #080D12;
    color: #FFFFFF;
    position: fixed;
    top: 0;
    left: 0;
    padding: 25px 18px;
}

.admin-logo {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 10px 25px;
    border-bottom: 1px solid #26343D;
}

.admin-logo img {
    width: 120px;
    height: 45px;
    object-fit: contain;
}

.sidebar-title {
    color: #84939D;
    font-size: 11px;
    font-weight: bold;
    letter-spacing: 1.5px;
    margin: 30px 10px 12px;
}

.sidebar-menu {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.sidebar-menu a {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 13px 15px;
    border-radius: 7px;
    color: #B8C5CC;
    font-size: 14px;
    transition: 0.3s;
}

.sidebar-menu a i {
    width: 18px;
    text-align: center;
}

.sidebar-menu a:hover,
.sidebar-menu a.active {
    background: #14E5F9;
    color: #172B3A;
}

.sidebar-bottom {
    position: absolute;
    bottom: 25px;
    left: 18px;
    right: 18px;
}

.sidebar-bottom a {
    display: block;
    padding: 13px;
    color: #B8C5CC;
    font-size: 14px;
}

.sidebar-bottom a:hover {
    color: #14E5F9;
}

/* =========================
   MAIN CONTENT
========================= */

.admin-main {
    margin-left: 250px;
    padding: 30px;
}

/* TOP BAR */

.admin-topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 35px;
}

.admin-topbar h1 {
    font-size: 25px;
    margin-bottom: 7px;
}

.admin-topbar p {
    font-size: 13px;
    color: #687782;
}

.admin-user {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #FFFFFF;
    padding: 10px 15px;
    border-radius: 8px;
    border: 1px solid #E5EFF2;
}

.admin-user i {
    color: #00B8D4;
    font-size: 20px;
}

/* =========================
   STATISTIC CARDS
========================= */

.admin-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 30px;
}

.stat-card {
    background: #FFFFFF;
    padding: 22px;
    border-radius: 10px;
    border: 1px solid #E5EFF2;
    display: flex;
    align-items: center;
    gap: 15px;
}

.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.stat-blue {
    background: #E4F6FA;
    color: #00B8D4;
}

.stat-green {
    background: #E5F7EE;
    color: #20A464;
}

.stat-purple {
    background: #EEE9FA;
    color: #7955C7;
}

.stat-info p {
    color: #687782;
    font-size: 12px;
    margin-bottom: 7px;
}

.stat-info h2 {
    font-size: 25px;
}

/* =========================
   PRODUCT TABLE
========================= */

.admin-section {
    background: #FFFFFF;
    border: 1px solid #E5EFF2;
    border-radius: 10px;
    padding: 22px;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
}

.section-header h2 {
    font-size: 18px;
}

.section-header a {
    background: #14E5F9;
    color: #172B3A;
    padding: 10px 15px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: bold;
}

.section-header a:hover {
    background: #00B8D4;
    color: #FFFFFF;
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th {
    background: #F5FAFC;
    color: #687782;
    font-size: 12px;
    text-align: left;
    padding: 14px 12px;
}

td {
    padding: 15px 12px;
    border-bottom: 1px solid #EDF1F3;
    font-size: 13px;
}

tr:last-child td {
    border-bottom: none;
}

.status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}

.status-active {
    background: #E5F7EE;
    color: #20A464;
}

.status-hidden {
    background: #FCEAEA;
    color: #D9534F;
}

.product-name {
    font-weight: bold;
    color: #172B3A;
}

.empty-table {
    text-align: center;
    padding: 35px;
    color: #687782;
}

/* =========================
   RESPONSIVE
========================= */

@media (max-width: 1100px) {
    .admin-stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {

    .admin-sidebar {
        width: 65px;
        padding: 20px 8px;
    }

    .admin-logo {
        justify-content: center;
        padding: 0 0 25px;
    }

    .sidebar-title,
    .sidebar-menu span,
    .sidebar-bottom span {
        display: none;
    }

    .sidebar-menu a {
        justify-content: center;
        padding: 14px 5px;
    }

    .sidebar-bottom {
        left: 8px;
        right: 8px;
    }

    .sidebar-bottom a {
        text-align: center;
    }

    .admin-main {
        margin-left: 65px;
        padding: 20px 12px;
    }

    .admin-topbar h1 {
        font-size: 20px;
    }

    .admin-user span {
        display: none;
    }
}

@media (max-width: 480px) {

    .admin-stats {
        grid-template-columns: 1fr;
    }

    .admin-topbar {
        gap: 10px;
    }

    .section-header {
        gap: 10px;
    }

    .section-header h2 {
        font-size: 15px;
    }
}

    </style>
</head>

<body>

<!-- =========================
     SIDEBAR
========================= -->

<aside class="admin-sidebar">

    <div class="admin-logo">
        <img src="images/logo.png" alt="JETPACK Logo">
    </div>

    <p class="sidebar-title">QUẢN LÝ</p>

    <nav class="sidebar-menu">

        <a href="quantri.php" class="active">
            <i class="fa-solid fa-chart-line"></i>
            <span>Tổng quan</span>
        </a>

        <a href="edit.php">
            <i class="fa-solid fa-box"></i>
            <span>Quản lý sản phẩm</span>
        </a>

        <a href="accessory_manage.php">
            <i class="fa-solid fa-screwdriver-wrench"></i>
            <span>Quản lý phụ kiện</span>
        </a>

        <a href="qlydonhang.php">
            <i class="fa-solid fa-receipt"></i>
            <span>Quản lý đơn hàng</span>
        </a>

        <a href="thongke.php">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Thống kê</span>
        </a>

        <a href="quanly_tuvan.php">
            <i class="fa-solid fa-headset"></i>
            <span>Quản lý tư vấn</span>
        </a>

    </nav>

    <div class="sidebar-bottom">

        <a href="../index.php">
            <i class="fa-solid fa-house"></i>
            <span>Về trang chủ</span>
        </a>

    </div>

</aside>


<!-- =========================
     MAIN CONTENT
========================= -->

<main class="admin-main">

    <!-- TOP BAR -->

    <div class="admin-topbar">

        <div>
            <h1>Tổng quan quản trị</h1>
            <p>Chào mừng đến với hệ thống quản lý JETPACK ELECTRIC RIDE.</p>
        </div>

        <div class="admin-user">
            <i class="fa-solid fa-circle-user"></i>
            <span>Quản trị viên</span>
        </div>

    </div>


    <!-- =========================
         STATISTICS
    ========================= -->

    <div class="admin-stats">

        <!-- TOTAL PRODUCTS -->

        <div class="stat-card">

            <div class="stat-icon stat-blue">
                <i class="fa-solid fa-box"></i>
            </div>

            <div class="stat-info">
                <p>Tổng sản phẩm</p>
                <h2><?php echo (int)$totalProducts; ?></h2>
            </div>

        </div>


        <!-- ACTIVE PRODUCTS -->

        <div class="stat-card">

            <div class="stat-icon stat-green">
                <i class="fa-solid fa-check-circle"></i>
            </div>

            <div class="stat-info">
                <p>Sản phẩm đang bán</p>
                <h2><?php echo (int)$activeProducts; ?></h2>
            </div>

        </div>


        <!-- VEHICLE TYPES -->

        <div class="stat-card">

            <div class="stat-icon stat-purple">
                <i class="fa-solid fa-car-side"></i>
            </div>

            <div class="stat-info">
                <p>Ô tô / Xe máy điện</p>
                <h2>
                    <?php echo (int)$totalCars . ' / ' . (int)$totalBikes; ?>
                </h2>
            </div>

        </div>

    </div>


    <!-- =========================
         LATEST PRODUCTS
    ========================= -->

    <section class="admin-section">

        <div class="section-header">

            <h2>Sản phẩm mới cập nhật</h2>

            <a href="edit.php">
                <i class="fa-solid fa-plus"></i>
                Quản lý sản phẩm
            </a>

        </div>


        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Mã SP</th>
                        <th>Tên sản phẩm</th>
                        <th>Loại xe</th>
                        <th>Giá bán</th>
                        <th>Hãng xe</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($products) > 0) { ?>

                        <?php foreach ($products as $sp) { ?>

                            <tr>

                                <td>
                                    #<?php echo (int)$sp['MaSP']; ?>
                                </td>

                                <td class="product-name">
                                    <?php echo escapeHTML($sp['TenSP']); ?>
                                </td>

                                <td>
                                    <?php echo escapeHTML($sp['LoaiXe']); ?>
                                </td>

                                <td>
                                    <?php echo formatPrice($sp['Gia']); ?>
                                </td>

                                <td>
                                    <?php echo escapeHTML($sp['HangXe']); ?>
                                </td>

                                <td>

                                    <?php if ($sp['TrangThai'] == 1) { ?>

                                        <span class="status status-active">
                                            Đang bán
                                        </span>

                                    <?php } else { ?>

                                        <span class="status status-hidden">
                                            Đã ẩn
                                        </span>

                                    <?php } ?>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="6" class="empty-table">
                                Chưa có sản phẩm nào trong cơ sở dữ liệu.
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>
</html>

