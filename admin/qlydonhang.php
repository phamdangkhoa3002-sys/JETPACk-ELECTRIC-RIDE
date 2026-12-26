<?php
require_once __DIR__ . '/../security.php';
jetpack_require_admin();

require_once __DIR__ . '/../config/cons.php';

function qd_e($value) {
    return jetpack_safe_output($value ?? '');
}
function qd_money($value) {
    return number_format((float)$value, 0, ',', '.') . ' VNĐ';
}
function qd_status_class($status) {
    if ($status === 'Da thanh toan') return 'paid';
    if ($status === 'Da huy') return 'cancelled';
    return 'pending';
}
function qd_status_text($status) {
    if ($status === 'Da thanh toan') return 'Đã thanh toán';
    if ($status === 'Da huy') return 'Đã hủy';
    return 'Chờ thanh toán';
}

$message = '';
$error = '';

// Process order-management actions.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate the shared CSRF token before changing any data.
    jetpack_verify_csrf();

    $action = jetpack_clean_input($_POST['action'] ?? '');
    $orderCode = jetpack_clean_input($_POST['MaDatCoc'] ?? '');
    $actionSucceeded = false;

    try {
        if ($action === 'update_status') {
            $newStatus = jetpack_clean_input($_POST['TrangThai'] ?? '');
            $allowed = ['Cho thanh toan', 'Da thanh toan', 'Da huy'];

            if ($orderCode === '' || !in_array($newStatus, $allowed, true)) {
                $error = 'Thông tin cập nhật không hợp lệ.';
            } else {
                if ($newStatus === 'Da thanh toan') {
                    $stmt = $conn->prepare(
                        "UPDATE datcoc_xe
                         SET TrangThai = ?, NgayThanhToan = COALESCE(NgayThanhToan, NOW())
                         WHERE MaDatCoc = ?"
                    );
                    $stmt->execute([$newStatus, $orderCode]);
                } else {
                    $stmt = $conn->prepare(
                        "UPDATE datcoc_xe
                         SET TrangThai = ?, NgayThanhToan = NULL
                         WHERE MaDatCoc = ?"
                    );
                    $stmt->execute([$newStatus, $orderCode]);
                }

                if ($stmt->rowCount() >= 0) {
                    $message = 'Đã cập nhật trạng thái đơn hàng.';
                    $actionSucceeded = true;
                }
            }
        } elseif ($action === 'delete') {
            if ($orderCode === '') {
                $error = 'Không tìm thấy mã đơn hàng.';
            } else {
                $stmt = $conn->prepare("DELETE FROM datcoc_xe WHERE MaDatCoc = ?");
                $stmt->execute([$orderCode]);
                $message = $stmt->rowCount() ? 'Đã xóa đơn hàng.' : 'Đơn hàng không tồn tại.';
                $actionSucceeded = (bool)$stmt->rowCount();
            }
        } else {
            $error = 'Thao tác không hợp lệ.';
        }

        // Rotate the shared token after a successful change.
        if ($actionSucceeded) {
            $_SESSION['jetpack_csrf_token'] = bin2hex(random_bytes(32));
        }
    } catch (Throwable $e) {
        error_log('JETPACK ORDER MANAGEMENT ERROR: ' . $e->getMessage());
        $error = 'Không thể thực hiện thao tác. Vui lòng thử lại.';
    }
}

$keyword = jetpack_clean_input($_GET['q'] ?? '');
$statusFilter = jetpack_clean_input($_GET['status'] ?? '');
$allowedFilters = ['', 'Cho thanh toan', 'Da thanh toan', 'Da huy'];
if (!in_array($statusFilter, $allowedFilters, true)) $statusFilter = '';

try {
    $stats = [
        'total' => (int)$conn->query("SELECT COUNT(*) FROM datcoc_xe")->fetchColumn(),
        'pending' => (int)$conn->query("SELECT COUNT(*) FROM datcoc_xe WHERE TrangThai = 'Cho thanh toan'")->fetchColumn(),
        'paid' => (int)$conn->query("SELECT COUNT(*) FROM datcoc_xe WHERE TrangThai = 'Da thanh toan'")->fetchColumn(),
        'cancelled' => (int)$conn->query("SELECT COUNT(*) FROM datcoc_xe WHERE TrangThai = 'Da huy'")->fetchColumn()
    ];

    $sql = "SELECT * FROM datcoc_xe WHERE 1=1";
    $params = [];

    if ($keyword !== '') {
        $sql .= " AND (MaDatCoc LIKE ? OR HoTen LIKE ? OR Email LIKE ? OR SoDienThoai LIKE ? OR TenSP LIKE ?)";
        $like = '%' . $keyword . '%';
        array_push($params, $like, $like, $like, $like, $like);
    }
    if ($statusFilter !== '') {
        $sql .= " AND TrangThai = ?";
        $params[] = $statusFilter;
    }
    $sql .= " ORDER BY NgayDat DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $stats = ['total' => 0, 'pending' => 0, 'paid' => 0, 'cancelled' => 0];
    $orders = [];
    error_log('JETPACK ORDER LIST ERROR: ' . $e->getMessage());
    $error = 'Không thể tải dữ liệu đơn hàng. Vui lòng kiểm tra lại cơ sở dữ liệu.';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quản lý đơn hàng | JETPACK ELECTRIC RIDE</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
:root{--cyan:#14e5f9;--blue:#00b8d4;--navy:#172b3a;--text:#637681;--line:#e5edf0;--bg:#f4f8fa}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--navy)}
.site-header{background:#102330;color:#fff;padding:17px 5%;display:flex;align-items:center;justify-content:space-between;gap:18px;box-shadow:0 3px 14px #10233012}
.logo{font-weight:900;font-size:17px;letter-spacing:.7px}
.logo span{color:var(--cyan)}
.back{color:var(--navy);font-size:12px;font-weight:800;text-decoration:none;background:#fff;border:1px solid #ffffff40;padding:11px 15px;border-radius:9px;white-space:nowrap;transition:.2s}
.back:hover{background:var(--cyan);border-color:var(--cyan);color:#102330}
.main{width:min(1500px,100%);margin:0 auto;padding:30px;min-height:calc(100vh - 66px)}
.top{display:flex;justify-content:space-between;align-items:center;margin-bottom:27px;gap:15px}
.top h1{font-size:27px;font-weight:900;margin:0}.top p{font-size:13px;color:var(--text);margin:6px 0 0}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:15px;margin-bottom:22px}
.stat{background:#fff;border:1px solid var(--line);border-radius:13px;padding:19px;display:flex;align-items:center;gap:14px}
.stat-icon{width:43px;height:43px;border-radius:11px;display:grid;place-items:center;background:#e8fbfd;color:#00a9c2;font-size:17px}
.stat small{display:block;color:var(--text);font-size:11px;font-weight:700}.stat strong{display:block;font-size:25px;margin-top:3px}
.panel{background:#fff;border:1px solid var(--line);border-radius:14px;overflow:hidden}
.panel-head{padding:20px 22px;border-bottom:1px solid var(--line);display:flex;justify-content:space-between;align-items:center;gap:15px}
.panel-head h2{font-size:17px;font-weight:900;margin:0}.count{font-size:11px;color:var(--text)}
.filters{padding:16px 22px;display:flex;gap:10px;flex-wrap:wrap;border-bottom:1px solid var(--line)}
.filters input,.filters select{height:42px;border:1px solid var(--line);border-radius:8px;padding:0 12px;font-size:12px;outline:none;background:#fff;color:var(--navy)}
.filters input{flex:1;min-width:220px}.filters select{min-width:180px}
.btn-search{height:42px;border:0;border-radius:8px;padding:0 17px;background:var(--cyan);font-size:12px;font-weight:900;color:#12313a}
.table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse;min-width:1050px}
th{background:#f8fbfc;color:#71828b;font-size:10px;letter-spacing:.7px;text-transform:uppercase;padding:14px 13px;text-align:left;white-space:nowrap}
td{padding:14px 13px;border-top:1px solid #edf2f4;font-size:12px;vertical-align:middle}
.code{font-weight:900;color:#009eb8;white-space:nowrap}.customer{font-weight:800}.muted{color:#83929a;font-size:11px;margin-top:4px}
.status{display:inline-block;border-radius:30px;padding:6px 9px;font-size:10px;font-weight:900;white-space:nowrap}
.status.pending{background:#fff4d9;color:#946200}.status.paid{background:#e4f8ed;color:#18864d}.status.cancelled{background:#ffebed;color:#b33240}
.status-form{display:flex;gap:5px;min-width:185px}.status-form select{min-width:0;flex:1;height:34px;border:1px solid var(--line);border-radius:6px;font-size:10px;padding:0 5px}
.btn-mini{border:0;border-radius:6px;padding:0 9px;background:#e9fafd;color:#008da4;font-size:11px}
.btn-delete{border:0;background:#fff0f1;color:#c33a47;border-radius:7px;width:31px;height:31px}
.empty{text-align:center;padding:50px 20px;color:var(--text);font-size:13px}
.alert-custom{border-radius:9px;padding:12px 15px;font-size:12px;margin-bottom:16px}
@media(max-width:1100px){.stats{grid-template-columns:repeat(2,1fr)}.main{padding:22px}}
@media(max-width:700px){.site-header{padding:14px 17px;align-items:flex-start}.logo{font-size:14px}.back{font-size:11px;padding:9px 11px}.main{padding:17px}.stats{grid-template-columns:1fr 1fr}.top h1{font-size:21px}.top{align-items:flex-start}}
@media(max-width:430px){.site-header{flex-direction:column;align-items:stretch}.back{text-align:center}.stats{grid-template-columns:1fr}.filters input{min-width:100%}}
</style>
</head>
<body>
<header class="site-header">
    <div class="logo">JETPACK <span>ELECTRIC RIDE</span></div>
    <a class="back" href="quantri.php"><i class="fa-solid fa-arrow-left me-2"></i>Quay lại trang quản trị</a>
</header>

<main class="main">
    <div class="top">
        <div><h1>Quản lý đơn hàng</h1><p>Theo dõi và cập nhật các phiếu đặt cọc xe của khách hàng.</p></div>
    </div>

    <?php if ($message !== ''): ?><div class="alert alert-success alert-custom"><?php echo qd_e($message); ?></div><?php endif; ?>
    <?php if ($error !== ''): ?><div class="alert alert-danger alert-custom"><?php echo qd_e($error); ?></div><?php endif; ?>

    <section class="stats">
        <div class="stat"><div class="stat-icon"><i class="fa-solid fa-clipboard-list"></i></div><div><small>TỔNG ĐƠN HÀNG</small><strong><?php echo $stats['total']; ?></strong></div></div>
        <div class="stat"><div class="stat-icon"><i class="fa-solid fa-clock"></i></div><div><small>CHỜ THANH TOÁN</small><strong><?php echo $stats['pending']; ?></strong></div></div>
        <div class="stat"><div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div><div><small>ĐÃ THANH TOÁN</small><strong><?php echo $stats['paid']; ?></strong></div></div>
        <div class="stat"><div class="stat-icon"><i class="fa-solid fa-ban"></i></div><div><small>ĐÃ HỦY</small><strong><?php echo $stats['cancelled']; ?></strong></div></div>
    </section>

    <section class="panel">
        <div class="panel-head"><h2><i class="fa-solid fa-list-check me-2 text-info"></i>Danh sách đơn đặt cọc</h2><span class="count"><?php echo count($orders); ?> kết quả</span></div>
        <form class="filters" method="get">
            <input type="search" name="q" value="<?php echo qd_e($keyword); ?>" placeholder="Tìm mã đơn, tên khách, SĐT, email, tên xe...">
            <select name="status">
                <option value="">Tất cả trạng thái</option>
                <option value="Cho thanh toan" <?php echo $statusFilter==='Cho thanh toan'?'selected':''; ?>>Chờ thanh toán</option>
                <option value="Da thanh toan" <?php echo $statusFilter==='Da thanh toan'?'selected':''; ?>>Đã thanh toán</option>
                <option value="Da huy" <?php echo $statusFilter==='Da huy'?'selected':''; ?>>Đã hủy</option>
            </select>
            <button class="btn-search" type="submit"><i class="fa-solid fa-magnifying-glass me-1"></i> Tìm kiếm</button>
            <a class="back" href="qlydonhang.php">Đặt lại</a>
        </form>

        <?php if (!$orders): ?>
            <div class="empty"><i class="fa-regular fa-folder-open fa-2x mb-3 d-block"></i>Chưa có đơn hàng phù hợp.</div>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr>
                    <th>Mã đơn</th><th>Khách hàng</th><th>Thông tin xe</th><th>Tiền đặt cọc</th><th>Ngày đặt</th><th>Trạng thái</th><th>Cập nhật trạng thái</th><th>Xóa</th>
                </tr></thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><span class="code"><?php echo qd_e($order['MaDatCoc']); ?></span><div class="muted"><?php echo qd_e($order['PhuongThucThanhToan']); ?></div></td>
                        <td><div class="customer"><?php echo qd_e($order['HoTen']); ?></div><div class="muted"><?php echo qd_e($order['SoDienThoai']); ?></div><div class="muted"><?php echo qd_e($order['Email']); ?></div></td>
                        <td><div class="customer"><?php echo qd_e($order['TenSP']); ?></div><div class="muted">Màu: <?php echo qd_e($order['TenMau']); ?></div><div class="muted">Giá xe: <?php echo qd_money($order['GiaXe']); ?></div></td>
                        <td><strong><?php echo qd_money($order['TienDatCoc']); ?></strong></td>
                        <td><?php echo qd_e(date('d/m/Y H:i', strtotime($order['NgayDat']))); ?></td>
                        <td><span class="status <?php echo qd_status_class($order['TrangThai']); ?>"><?php echo qd_status_text($order['TrangThai']); ?></span>
                            <?php if (!empty($order['NgayThanhToan'])): ?><div class="muted">TT: <?php echo qd_e(date('d/m/Y H:i', strtotime($order['NgayThanhToan']))); ?></div><?php endif; ?>
                        </td>
                        <td>
                            <form class="status-form" method="post">
                                <?= jetpack_csrf_field() ?>
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="MaDatCoc" value="<?php echo qd_e($order['MaDatCoc']); ?>">
                                <select name="TrangThai">
                                    <option value="Cho thanh toan" <?php echo $order['TrangThai']==='Cho thanh toan'?'selected':''; ?>>Chờ thanh toán</option>
                                    <option value="Da thanh toan" <?php echo $order['TrangThai']==='Da thanh toan'?'selected':''; ?>>Đã thanh toán</option>
                                    <option value="Da huy" <?php echo $order['TrangThai']==='Da huy'?'selected':''; ?>>Đã hủy</option>
                                </select>
                                <button class="btn-mini" type="submit" title="Lưu"><i class="fa-solid fa-check"></i></button>
                            </form>
                        </td>
                        <td>
                            <form method="post" onsubmit="return confirm('Bạn có chắc muốn xóa đơn <?php echo qd_e($order['MaDatCoc']); ?>? Thao tác này không thể hoàn tác.');">
                                <?= jetpack_csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="MaDatCoc" value="<?php echo qd_e($order['MaDatCoc']); ?>">
                                <button class="btn-delete" type="submit" title="Xóa đơn"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="8" style="background:#fbfdfe;padding:10px 14px 13px">
                            <details>
                                <summary style="cursor:pointer;color:#71828b;font-size:11px;font-weight:800">Xem thông tin chi tiết khách hàng</summary>
                                <div class="row g-2 mt-2 small">
                                    <div class="col-md-4"><b>Địa chỉ:</b> <?php echo qd_e($order['DiaChi']); ?></div>
                                    <div class="col-md-4"><b>CCCD/CMND:</b> <?php echo qd_e($order['CCCD'] ?: 'Không cung cấp'); ?></div>
                                    <div class="col-md-4"><b>Ghi chú:</b> <?php echo qd_e($order['GhiChu'] ?: 'Không có'); ?></div>
                                </div>
                            </details>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
