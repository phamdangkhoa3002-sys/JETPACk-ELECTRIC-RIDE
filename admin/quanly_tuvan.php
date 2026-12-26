<?php
require_once __DIR__ . '/../security.php';
jetpack_require_admin();

require_once __DIR__ . '/../auth.php';

// Handle status changes and deletion.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate the shared CSRF token before processing any action.
    jetpack_verify_csrf();

    $action = jetpack_clean_input($_POST['action'] ?? '');
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        header('Location: quanly_tuvan.php?error=invalid');
        exit;
    }

    try {
        if ($action === 'update_status') {
            $allowedStatuses = ['Moi', 'DangXuLy', 'DaLienHe', 'HoanThanh'];
            $status = $_POST['TrangThai'] ?? '';

            if (!in_array($status, $allowedStatuses, true)) {
                header('Location: quanly_tuvan.php?error=status');
                exit;
            }

            $stmt = $conn->prepare(
                "UPDATE lienhe_tuvan
                 SET TrangThai = :status, NgayCapNhat = NOW()
                 WHERE MaLienHe = :id"
            );
            $stmt->execute([
                ':status' => $status,
                ':id' => $id
            ]);

            header('Location: quanly_tuvan.php?updated=1');
            exit;
        }

        if ($action === 'delete') {
            $stmt = $conn->prepare(
                "DELETE FROM lienhe_tuvan WHERE MaLienHe = :id"
            );
            $stmt->execute([':id' => $id]);

            header('Location: quanly_tuvan.php?deleted=1');
            exit;
        }

    } catch (PDOException $e) {
        error_log('[JETPACK ADMIN] Consultation management error: ' . $e->getMessage());
        header('Location: quanly_tuvan.php?error=database');
        exit;
    }
}

function tvEscape($value): string {
    return jetpack_safe_output($value ?? '');
}

$statusLabels = [
    'Moi' => 'Mới tiếp nhận',
    'DangXuLy' => 'Đang xử lý',
    'DaLienHe' => 'Đã liên hệ',
    'HoanThanh' => 'Hoàn thành'
];

$statusClasses = [
    'Moi' => 'status-new',
    'DangXuLy' => 'status-processing',
    'DaLienHe' => 'status-contacted',
    'HoanThanh' => 'status-done'
];

$search = jetpack_clean_input($_GET['q'] ?? '');
$filterStatus = jetpack_clean_input($_GET['status'] ?? '');

if (!array_key_exists($filterStatus, $statusLabels)) {
    $filterStatus = '';
}

try {
    // Summary counters.
    $stats = [
        'total' => (int)$conn->query("SELECT COUNT(*) FROM lienhe_tuvan")->fetchColumn(),
        'Moi' => 0,
        'DangXuLy' => 0,
        'DaLienHe' => 0,
        'HoanThanh' => 0
    ];

    $countStmt = $conn->query(
        "SELECT TrangThai, COUNT(*) AS total
         FROM lienhe_tuvan
         GROUP BY TrangThai"
    );

    while ($countRow = $countStmt->fetch(PDO::FETCH_ASSOC)) {
        $key = (string)$countRow['TrangThai'];
        if (array_key_exists($key, $stats)) {
            $stats[$key] = (int)$countRow['total'];
        }
    }

    // Search by name, phone, email, or vehicle.
    $sql = "SELECT MaLienHe, HoTen, SoDienThoai, Email, LoaiXe, TenXe,
                   KenhLienHe, ThoiGianLienHe, NoiDung, TrangThai,
                   NgayGui, NgayCapNhat
            FROM lienhe_tuvan
            WHERE 1 = 1";
    $params = [];

    if ($search !== '') {
        $sql .= " AND (
            HoTen LIKE :q1 OR SoDienThoai LIKE :q2 OR
            Email LIKE :q3 OR TenXe LIKE :q4
        )";
        $like = '%' . $search . '%';
        $params[':q1'] = $like;
        $params[':q2'] = $like;
        $params[':q3'] = $like;
        $params[':q4'] = $like;
    }

    if ($filterStatus !== '') {
        $sql .= " AND TrangThai = :status";
        $params[':status'] = $filterStatus;
    }

    $sql .= " ORDER BY NgayGui DESC, MaLienHe DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log('[JETPACK ADMIN] Consultation list error: ' . $e->getMessage());
    http_response_code(500);
    exit('Không thể tải danh sách tư vấn. Vui lòng kiểm tra kết nối cơ sở dữ liệu.');
}

function tvCsrfField(): string {
    return jetpack_csrf_field();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý tư vấn | JETPACK ELECTRIC RIDE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --jet-cyan: #14cfe2;
            --jet-dark: #172b3a;
            --jet-muted: #71808a;
            --jet-bg: #f5fafc;
        }

        body {
            margin: 0;
            background: var(--jet-bg);
            color: var(--jet-dark);
            font-family: Arial, sans-serif;
        }

        .page-wrap {
            max-width: 1450px;
            margin: 0 auto;
            padding: 32px 22px 55px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 26px;
        }

        .page-title h1 {
            font-size: clamp(25px, 3vw, 34px);
            font-weight: 800;
            margin: 0 0 7px;
        }

        .page-title p {
            color: var(--jet-muted);
            margin: 0;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 11px 16px;
            border-radius: 10px;
            background: #fff;
            border: 1px solid #dce8ed;
            color: var(--jet-dark);
            text-decoration: none;
            font-weight: 700;
        }

        .back-btn:hover { background: #eefbfc; color: #007f91; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 22px;
        }

        .stat-card, .content-card {
            background: #fff;
            border: 1px solid #e5eef2;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(20, 55, 75, .045);
        }

        .stat-card { padding: 19px; }
        .stat-label { color: var(--jet-muted); font-size: 13px; font-weight: 700; }
        .stat-number { font-size: 29px; font-weight: 800; margin-top: 7px; }
        .stat-icon {
            width: 38px; height: 38px; display: grid; place-items: center;
            border-radius: 11px; background: #e9fbfd; color: #008da1;
            margin-bottom: 13px;
        }

        .content-card { padding: 22px; }
        .filter-row {
            display: flex; gap: 12px; flex-wrap: wrap;
            align-items: center; margin-bottom: 18px;
        }
        .filter-row .form-control, .filter-row .form-select {
            min-height: 43px; border-radius: 9px; border-color: #dce6eb;
        }
        .btn-search {
            min-height: 43px; border: 0; border-radius: 9px;
            padding: 0 17px; background: var(--jet-cyan);
            color: #09212b; font-weight: 800;
        }

        .table-wrap { overflow-x: auto; }
        .table { min-width: 1050px; vertical-align: middle; margin-bottom: 0; }
        .table thead th {
            background: #f4f9fb; color: #536875; font-size: 12px;
            text-transform: uppercase; letter-spacing: .4px;
            white-space: nowrap; padding: 14px 12px; border-bottom: 1px solid #e5eef2;
        }
        .table tbody td { padding: 15px 12px; border-color: #edf2f5; }
        .customer-name { font-weight: 800; color: var(--jet-dark); }
        .sub-text { display: block; color: var(--jet-muted); font-size: 12px; margin-top: 4px; }
        .status-pill {
            display: inline-block; padding: 6px 10px; border-radius: 30px;
            font-size: 12px; font-weight: 800; white-space: nowrap;
        }
        .status-new { background: #fff3d8; color: #946200; }
        .status-processing { background: #e5f1ff; color: #1558a6; }
        .status-contacted { background: #e9e5ff; color: #5942a5; }
        .status-done { background: #e2f7eb; color: #187344; }

        .detail-box {
            margin-top: 9px; padding: 12px; border-radius: 9px;
            background: #f7fafb; color: #536875; font-size: 13px;
            line-height: 1.65; max-width: 360px; white-space: normal;
        }
        .detail-box summary { cursor: pointer; color: #007f91; font-weight: 700; }
        .detail-box p { margin: 8px 0 0; overflow-wrap: anywhere; }
        .action-form { display: flex; gap: 7px; align-items: center; min-width: 210px; }
        .action-form .form-select { min-width: 135px; font-size: 12px; }
        .btn-save {
            border: 0; border-radius: 8px; padding: 8px 10px;
            background: #e5f9fb; color: #007f91;
        }
        .btn-delete {
            border: 0; border-radius: 8px; padding: 8px 10px;
            background: #fff0f0; color: #c03939;
        }
        .empty-state { text-align: center; padding: 55px 15px; color: var(--jet-muted); }
        .empty-state i { font-size: 35px; color: #9bb4bf; margin-bottom: 12px; }
        .alert { border-radius: 10px; }

        @media (max-width: 1050px) {
            .stats-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (max-width: 600px) {
            .page-wrap { padding: 22px 12px 40px; }
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
            .stat-card { padding: 14px; }
            .stat-number { font-size: 24px; }
            .content-card { padding: 14px; }
        }
    </style>
</head>
<body>
<div class="page-wrap">

    <div class="topbar">
        <div class="page-title">
            <h1><i class="fa-solid fa-headset me-2" style="color:#00aabd"></i>Quản lý tư vấn</h1>
            <p>Quản lý yêu cầu tư vấn được gửi từ khách hàng.</p>
        </div>
        <a class="back-btn" href="quantri.php">
            <i class="fa-solid fa-arrow-left"></i> Quay lại quản trị
        </a>
    </div>

    <?php if (isset($_GET['updated'])): ?>
        <div class="alert alert-success"><i class="fa-solid fa-circle-check me-2"></i>Cập nhật trạng thái thành công.</div>
    <?php elseif (isset($_GET['deleted'])): ?>
        <div class="alert alert-success"><i class="fa-solid fa-circle-check me-2"></i>Đã xóa yêu cầu tư vấn.</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-danger">Không thể thực hiện thao tác. Vui lòng kiểm tra lại và thử lại.</div>
    <?php endif; ?>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-inbox"></i></div>
            <div class="stat-label">Tổng yêu cầu</div>
            <div class="stat-number"><?= number_format($stats['total']) ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-bell"></i></div>
            <div class="stat-label">Mới tiếp nhận</div>
            <div class="stat-number"><?= number_format($stats['Moi']) ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-spinner"></i></div>
            <div class="stat-label">Đang xử lý</div>
            <div class="stat-number"><?= number_format($stats['DangXuLy']) ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-phone-volume"></i></div>
            <div class="stat-label">Đã liên hệ</div>
            <div class="stat-number"><?= number_format($stats['DaLienHe']) ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
            <div class="stat-label">Hoàn thành</div>
            <div class="stat-number"><?= number_format($stats['HoanThanh']) ?></div>
        </div>
    </div>

    <section class="content-card">
        <form method="GET" class="filter-row">
            <div class="flex-grow-1" style="min-width:220px">
                <input class="form-control" type="search" name="q"
                       value="<?= tvEscape($search) ?>"
                       placeholder="Tìm tên, số điện thoại, email hoặc mẫu xe...">
            </div>
            <div style="min-width:190px">
                <select class="form-select" name="status">
                    <option value="">Tất cả trạng thái</option>
                    <?php foreach ($statusLabels as $value => $label): ?>
                        <option value="<?= tvEscape($value) ?>" <?= $filterStatus === $value ? 'selected' : '' ?>>
                            <?= tvEscape($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn-search" type="submit"><i class="fa-solid fa-magnifying-glass me-1"></i> Tìm kiếm</button>
            <a class="btn btn-outline-secondary" style="min-height:43px;display:flex;align-items:center;border-radius:9px"
               href="quanly_tuvan.php">Đặt lại</a>
        </form>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <strong>Danh sách yêu cầu (<?= count($requests) ?>)</strong>
            <small class="text-muted">Sắp xếp theo thời gian gửi mới nhất</small>
        </div>

        <?php if (!$requests): ?>
            <div class="empty-state">
                <i class="fa-regular fa-folder-open d-block"></i>
                <strong>Chưa có yêu cầu tư vấn</strong>
                <div class="small mt-1">Các yêu cầu từ biểu mẫu liên hệ sẽ xuất hiện tại đây.</div>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Khách hàng</th>
                        <th>Xe quan tâm</th>
                        <th>Kênh liên hệ</th>
                        <th>Ngày gửi</th>
                        <th>Trạng thái</th>
                        <th>Cập nhật</th>
                        <th>Thao tác</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($requests as $request):
                        $currentStatus = (string)($request['TrangThai'] ?? 'Moi');
                        $statusLabel = $statusLabels[$currentStatus] ?? $currentStatus;
                        $statusClass = $statusClasses[$currentStatus] ?? 'status-new';
                    ?>
                        <tr>
                            <td><strong>#<?= (int)$request['MaLienHe'] ?></strong></td>
                            <td>
                                <span class="customer-name"><?= tvEscape($request['HoTen']) ?></span>
                                <span class="sub-text"><i class="fa-solid fa-phone me-1"></i><?= tvEscape($request['SoDienThoai']) ?></span>
                                <?php if (!empty($request['Email'])): ?>
                                    <span class="sub-text"><i class="fa-solid fa-envelope me-1"></i><?= tvEscape($request['Email']) ?></span>
                                <?php endif; ?>
                                <details class="detail-box">
                                    <summary>Xem nội dung tư vấn</summary>
                                    <p><strong>Thời gian thuận tiện:</strong> <?= tvEscape($request['ThoiGianLienHe'] ?: 'Chưa cung cấp') ?></p>
                                    <p><strong>Nội dung:</strong><br><?= nl2br(tvEscape($request['NoiDung'] ?: 'Không có nội dung')) ?></p>
                                    <p><strong>Cập nhật lần cuối:</strong> <?= tvEscape($request['NgayCapNhat'] ?: 'Chưa cập nhật') ?></p>
                                </details>
                            </td>
                            <td>
                                <strong><?= tvEscape($request['TenXe'] ?: 'Chưa chọn mẫu xe') ?></strong>
                                <span class="sub-text"><?= tvEscape($request['LoaiXe'] ?: 'Chưa xác định loại xe') ?></span>
                            </td>
                            <td><?= tvEscape($request['KenhLienHe']) ?></td>
                            <td><?= tvEscape($request['NgayGui']) ?></td>
                            <td><span class="status-pill <?= tvEscape($statusClass) ?>"><?= tvEscape($statusLabel) ?></span></td>
                            <td>
                                <form method="POST" class="action-form">
                                    <?= tvCsrfField() ?>
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="id" value="<?= (int)$request['MaLienHe'] ?>">
                                    <select class="form-select form-select-sm" name="TrangThai" aria-label="Trạng thái">
                                        <?php foreach ($statusLabels as $value => $label): ?>
                                            <option value="<?= tvEscape($value) ?>" <?= $currentStatus === $value ? 'selected' : '' ?>>
                                                <?= tvEscape($label) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button class="btn-save" type="submit" title="Lưu trạng thái">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa yêu cầu tư vấn #<?= (int)$request['MaLienHe'] ?>?');">
                                    <?= tvCsrfField() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$request['MaLienHe'] ?>">
                                    <button class="btn-delete" type="submit" title="Xóa yêu cầu">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
</body>
</html>
