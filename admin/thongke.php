<?php
require_once __DIR__ . '/../security.php';
jetpack_require_admin();

require_once __DIR__ . '/../config/cons.php';

function tk_e($value) {
    return jetpack_safe_output($value ?? '');
}
function tk_money($value) {
    return number_format((float)$value, 0, ',', '.') . ' VNĐ';
}

$stats = [
    'cars' => 0,
    'motorcycles' => 0,
    'accessories' => 0,
    'orders' => 0,
    'pending' => 0,
    'paid' => 0,
    'cancelled' => 0,
    'revenue' => 0
];
$monthlyLabels = [];
$monthlyOrders = [];
$monthlyRevenue = [];
$recentOrders = [];
$error = '';

try {
    // Vehicle counts: intentionally exclude electric bicycles.
    $stats['cars'] = (int)$conn->query("SELECT COUNT(*) FROM sanpham WHERE LoaiXe = 'Ô tô điện' AND TrangThai = 1")->fetchColumn();
    $stats['motorcycles'] = (int)$conn->query("SELECT COUNT(*) FROM sanpham WHERE LoaiXe = 'Xe máy điện' AND TrangThai = 1")->fetchColumn();

    $stats['accessories'] = (int)$conn->query("SELECT COUNT(*) FROM phukien WHERE TrangThai = 1")->fetchColumn();
    $stats['orders'] = (int)$conn->query("SELECT COUNT(*) FROM datcoc_xe")->fetchColumn();
    $stats['pending'] = (int)$conn->query("SELECT COUNT(*) FROM datcoc_xe WHERE TrangThai = 'Cho thanh toan'")->fetchColumn();
    $stats['paid'] = (int)$conn->query("SELECT COUNT(*) FROM datcoc_xe WHERE TrangThai = 'Da thanh toan'")->fetchColumn();
    $stats['cancelled'] = (int)$conn->query("SELECT COUNT(*) FROM datcoc_xe WHERE TrangThai = 'Da huy'")->fetchColumn();
    $stats['revenue'] = (float)$conn->query("SELECT COALESCE(SUM(TienDatCoc), 0) FROM datcoc_xe WHERE TrangThai = 'Da thanh toan'")->fetchColumn();

    // Prepare the last six months, including months with no orders.
    $monthKeys = [];
    for ($i = 5; $i >= 0; $i--) {
        $month = new DateTime('first day of this month');
        $month->modify('-' . $i . ' months');
        $key = $month->format('Y-m');
        $monthKeys[] = $key;
        $monthlyLabels[$key] = 'Tháng ' . $month->format('m/Y');
        $monthlyOrders[$key] = 0;
        $monthlyRevenue[$key] = 0;
    }

    $startDate = $monthKeys[0] . '-01 00:00:00';
    $monthlyStmt = $conn->prepare(
        "SELECT DATE_FORMAT(NgayDat, '%Y-%m') AS Thang, COUNT(*) AS SoDon
         FROM datcoc_xe
         WHERE NgayDat >= ?
         GROUP BY DATE_FORMAT(NgayDat, '%Y-%m')"
    );
    $monthlyStmt->execute([$startDate]);
    foreach ($monthlyStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        if (isset($monthlyOrders[$row['Thang']])) {
            $monthlyOrders[$row['Thang']] = (int)$row['SoDon'];
        }
    }

    $revenueStmt = $conn->prepare(
        "SELECT DATE_FORMAT(NgayThanhToan, '%Y-%m') AS Thang, COALESCE(SUM(TienDatCoc), 0) AS DoanhThu
         FROM datcoc_xe
         WHERE TrangThai = 'Da thanh toan' AND NgayThanhToan >= ? AND NgayThanhToan IS NOT NULL
         GROUP BY DATE_FORMAT(NgayThanhToan, '%Y-%m')"
    );
    $revenueStmt->execute([$startDate]);
    foreach ($revenueStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        if (isset($monthlyRevenue[$row['Thang']])) {
            $monthlyRevenue[$row['Thang']] = (float)$row['DoanhThu'];
        }
    }

    $recentStmt = $conn->query(
        "SELECT MaDatCoc, HoTen, TenSP, TienDatCoc, TrangThai, NgayDat
         FROM datcoc_xe ORDER BY NgayDat DESC LIMIT 5"
    );
    $recentOrders = $recentStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('[JETPACK ADMIN] Statistics error: ' . $e->getMessage());
    $error = 'Không thể tải đầy đủ dữ liệu thống kê. Vui lòng kiểm tra kết nối cơ sở dữ liệu và thử lại.';
}

$chartLabels = array_values($monthlyLabels);
$chartOrderValues = array_values($monthlyOrders);
$chartRevenueValues = array_values($monthlyRevenue);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Thống kê | JETPACK ELECTRIC RIDE</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
:root{--cyan:#14e5f9;--blue:#00b8d4;--navy:#172b3a;--text:#687b85;--line:#e5edf0;--bg:#f4f8fa}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--navy)}
.header{height:auto;min-height:76px;background:#fff;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:15px;padding:15px max(5%, calc((100% - 1400px)/2))}
.brand{font-weight:900;font-size:17px;letter-spacing:.5px;color:var(--navy);text-decoration:none}.brand span{color:#00aeca}
.back-btn{display:inline-flex;align-items:center;gap:9px;padding:11px 15px;border:1px solid var(--line);border-radius:9px;color:var(--navy);font-size:12px;font-weight:800;text-decoration:none;background:#fff}.back-btn:hover{background:#eafcff;border-color:#bceef4}
.main{max-width:1400px;margin:auto;padding:30px 5% 50px}.page-title{display:flex;justify-content:space-between;align-items:end;gap:15px;margin-bottom:23px}.page-title h1{font-size:27px;font-weight:900;margin:0}.page-title p{font-size:13px;color:var(--text);margin:7px 0 0}
.alert-custom{border-radius:10px;font-size:12px;overflow-wrap:anywhere}
.stats-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:15px;margin-bottom:20px}.stat-card{background:#fff;border:1px solid var(--line);border-radius:13px;padding:18px;display:flex;align-items:center;gap:14px;min-width:0}.stat-icon{width:45px;height:45px;border-radius:12px;display:grid;place-items:center;font-size:18px;flex-shrink:0}.cyan{background:#e5fbfd;color:#00a8c0}.purple{background:#f0eaff;color:#7654c8}.green{background:#e7f8ee;color:#21965b}.orange{background:#fff3e4;color:#d88720}.stat-label{font-size:11px;color:var(--text);font-weight:700;margin:0 0 5px}.stat-value{font-size:23px;font-weight:900;margin:0;overflow-wrap:anywhere}.stat-note{font-size:10px;color:#8a9aa2;margin-top:4px}
.section-grid{display:grid;grid-template-columns:1.5fr 1fr;gap:17px;margin-bottom:18px}.panel{background:#fff;border:1px solid var(--line);border-radius:14px;padding:20px;min-width:0}.panel-title{font-size:16px;font-weight:900;margin:0 0 5px}.panel-subtitle{font-size:11px;color:var(--text);margin-bottom:17px}.chart-box{height:285px;position:relative}.table-panel{background:#fff;border:1px solid var(--line);border-radius:14px;overflow:hidden}.table-head{padding:19px 21px;border-bottom:1px solid var(--line)}.table-head h2{font-size:16px;font-weight:900;margin:0}.table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse;min-width:650px}th{background:#f8fbfc;color:#74858d;font-size:10px;letter-spacing:.6px;text-transform:uppercase;padding:13px 15px;text-align:left}td{padding:14px 15px;border-top:1px solid #edf2f4;font-size:12px;vertical-align:middle}.order-code{font-weight:900;color:#009eb8}.muted{color:#82929a;font-size:11px;margin-top:4px}.status{display:inline-block;padding:6px 9px;border-radius:30px;font-size:10px;font-weight:900;white-space:nowrap}.pending{background:#fff4d9;color:#946200}.paid{background:#e4f8ed;color:#18864d}.cancelled{background:#ffebed;color:#b33240}.empty{text-align:center;padding:30px;color:var(--text);font-size:12px}
@media(max-width:1050px){.stats-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.section-grid{grid-template-columns:1fr}}
@media(max-width:550px){.header{padding:13px 17px}.brand{font-size:13px}.back-btn{padding:9px 10px;font-size:10px}.main{padding:23px 15px 35px}.page-title h1{font-size:22px}.stats-grid{gap:10px}.stat-card{padding:13px;gap:10px}.stat-icon{width:38px;height:38px;font-size:15px}.stat-value{font-size:19px}.stat-label{font-size:10px}.panel{padding:15px}.chart-box{height:240px}}
</style>
</head>
<body>
<header class="header">
    <a class="brand" href="quantri.php">JETPACK <span>ELECTRIC RIDE</span></a>
    <a class="back-btn" href="quantri.php"><i class="fa-solid fa-arrow-left"></i> Quay lại quản trị</a>
</header>

<main class="main">
    <div class="page-title">
        <div>
            <h1>Thống kê</h1>
            <p>Tổng quan tình hình sản phẩm, đơn đặt cọc và doanh thu của cửa hàng.</p>
        </div>
        <span class="text-secondary small"><i class="fa-regular fa-calendar me-1"></i><?php echo date('d/m/Y'); ?></span>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-warning alert-custom"><?php echo tk_e($error); ?></div>
    <?php endif; ?>

    <section class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon cyan"><i class="fa-solid fa-car-side"></i></div>
            <div><p class="stat-label">Ô TÔ ĐIỆN</p><h2 class="stat-value"><?php echo number_format($stats['cars']); ?></h2><div class="stat-note">Sản phẩm đang hiển thị</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple"><i class="fa-solid fa-motorcycle"></i></div>
            <div><p class="stat-label">XE MÁY ĐIỆN</p><h2 class="stat-value"><?php echo number_format($stats['motorcycles']); ?></h2><div class="stat-note">Không tính xe đạp điện</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange"><i class="fa-solid fa-gears"></i></div>
            <div><p class="stat-label">PHỤ KIỆN</p><h2 class="stat-value"><?php echo number_format($stats['accessories']); ?></h2><div class="stat-note">Phụ kiện đang hiển thị</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fa-solid fa-receipt"></i></div>
            <div><p class="stat-label">TỔNG ĐƠN ĐẶT CỌC</p><h2 class="stat-value"><?php echo number_format($stats['orders']); ?></h2><div class="stat-note">Tất cả trạng thái</div></div>
        </div>
    </section>

    <section class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon green"><i class="fa-solid fa-wallet"></i></div>
            <div><p class="stat-label">TIỀN ĐẶT CỌC ĐÃ THU</p><h2 class="stat-value" style="font-size:19px"><?php echo tk_money($stats['revenue']); ?></h2><div class="stat-note">Chỉ tính đơn đã thanh toán</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange"><i class="fa-solid fa-clock"></i></div>
            <div><p class="stat-label">CHỜ THANH TOÁN</p><h2 class="stat-value"><?php echo number_format($stats['pending']); ?></h2><div class="stat-note">Đơn chưa hoàn tất thanh toán</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon cyan"><i class="fa-solid fa-circle-check"></i></div>
            <div><p class="stat-label">ĐÃ THANH TOÁN</p><h2 class="stat-value"><?php echo number_format($stats['paid']); ?></h2><div class="stat-note">Đơn đã thanh toán</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple"><i class="fa-solid fa-ban"></i></div>
            <div><p class="stat-label">ĐÃ HỦY</p><h2 class="stat-value"><?php echo number_format($stats['cancelled']); ?></h2><div class="stat-note">Đơn đã bị hủy</div></div>
        </div>
    </section>

    <section class="section-grid">
        <div class="panel">
            <h2 class="panel-title">Đơn đặt cọc trong 6 tháng gần nhất</h2>
            <div class="panel-subtitle">Số lượng đơn được tạo theo từng tháng</div>
            <div class="chart-box"><canvas id="ordersChart"></canvas></div>
        </div>
        <div class="panel">
            <h2 class="panel-title">Trạng thái đơn hàng</h2>
            <div class="panel-subtitle">Tỷ lệ đơn theo trạng thái hiện tại</div>
            <div class="chart-box"><canvas id="statusChart"></canvas></div>
        </div>
    </section>

    <section class="panel mb-3">
        <h2 class="panel-title">Tiền đặt cọc đã thu theo tháng</h2>
        <div class="panel-subtitle">Chỉ tính các đơn có trạng thái Đã thanh toán, dựa trên ngày thanh toán</div>
        <div class="chart-box"><canvas id="revenueChart"></canvas></div>
    </section>

    <section class="table-panel">
        <div class="table-head"><h2><i class="fa-solid fa-clock-rotate-left me-2" style="color:#00aeca"></i>Đơn đặt cọc gần đây</h2></div>
        <?php if (!$recentOrders): ?>
            <div class="empty">Chưa có dữ liệu đơn đặt cọc.</div>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Sản phẩm</th><th>Tiền đặt cọc</th><th>Ngày đặt</th><th>Trạng thái</th></tr></thead>
                <tbody>
                <?php foreach ($recentOrders as $order): ?>
                    <?php
                    $statusClass = $order['TrangThai'] === 'Da thanh toan' ? 'paid' : ($order['TrangThai'] === 'Da huy' ? 'cancelled' : 'pending');
                    $statusText = $order['TrangThai'] === 'Da thanh toan' ? 'Đã thanh toán' : ($order['TrangThai'] === 'Da huy' ? 'Đã hủy' : 'Chờ thanh toán');
                    ?>
                    <tr>
                        <td><span class="order-code"><?php echo tk_e($order['MaDatCoc']); ?></span></td>
                        <td><?php echo tk_e($order['HoTen']); ?></td>
                        <td><?php echo tk_e($order['TenSP']); ?></td>
                        <td><strong><?php echo tk_money($order['TienDatCoc']); ?></strong></td>
                        <td><?php echo tk_e(date('d/m/Y H:i', strtotime($order['NgayDat']))); ?></td>
                        <td><span class="status <?php echo $statusClass; ?>"><?php echo $statusText; ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </section>
</main>

<script>
const labels = <?php echo json_encode($chartLabels, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
const orderValues = <?php echo json_encode($chartOrderValues, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
const revenueValues = <?php echo json_encode($chartRevenueValues, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
const statusValues = <?php echo json_encode([$stats['pending'], $stats['paid'], $stats['cancelled']], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;

Chart.defaults.font.family = 'Arial, sans-serif';
Chart.defaults.color = '#687b85';

new Chart(document.getElementById('ordersChart'), {
    type: 'bar',
    data: { labels, datasets: [{ label: 'Số đơn', data: orderValues, backgroundColor: '#14cfe3', borderRadius: 7, maxBarThickness: 42 }] },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } } }
});

new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: { labels: ['Chờ thanh toán', 'Đã thanh toán', 'Đã hủy'], datasets: [{ data: statusValues, backgroundColor: ['#f2b84b', '#35b878', '#e8757e'], borderWidth: 0, hoverOffset: 5 }] },
    options: { responsive: true, maintainAspectRatio: false, cutout: '66%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 17, font: { size: 11 } } } } }
});

new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: { labels, datasets: [{ label: 'Tiền đặt cọc đã thu (VNĐ)', data: revenueValues, borderColor: '#00b8d4', backgroundColor: 'rgba(20,229,249,.15)', fill: true, tension: .35, pointRadius: 4, pointBackgroundColor: '#00aeca' }] },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { callbacks: { label: context => new Intl.NumberFormat('vi-VN').format(context.raw) + ' VNĐ' } } }, scales: { y: { beginAtZero: true, ticks: { callback: value => new Intl.NumberFormat('vi-VN', { notation: 'compact' }).format(value) } }, x: { grid: { display: false } } } }
});
</script>
</body>
</html>
