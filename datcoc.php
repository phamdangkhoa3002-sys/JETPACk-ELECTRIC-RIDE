<?php
// Apply shared security headers and secure session settings before output.
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/config/cons.php';

// Validate the shared CSRF token for every POST request.
jetpack_verify_csrf();

/* Fixed demo deposit. Change this amount here when needed. */
define('DEPOSIT_AMOUNT', 5000000);

function dc_e($v) { return jetpack_safe_output($v); }
function dc_money($v) { return number_format((float)$v, 0, ',', '.') . ' VNĐ'; }
function dc_image($v) {
    $v = trim((string)$v);
    if ($v === '') return 'assets/images/no-image.jpg';
    if (preg_match('~^https?://~i', $v)) return $v;
    $v = str_replace('\\', '/', ltrim($v, '/'));
    $folder = basename(__DIR__) . '/';
    if (strpos($v, $folder) === 0) $v = substr($v, strlen($folder));
    if (strpos($v, 'assets/') === 0) return $v;
    if (strpos($v, 'products/') === 0) return 'assets/images/' . $v;
    return 'assets/images/products/' . basename($v);
}
function dc_go($url) { header('Location: ' . $url); exit; }

$csrf = jetpack_csrf_token();
$error = '';

$productId = (int)($_GET['id'] ?? $_POST['MaSP'] ?? $_GET['product_id'] ?? 0);
if ($productId < 1) { http_response_code(400); exit('Thiếu mã sản phẩm. Hãy mở trang đặt cọc từ trang chi tiết xe.'); }

try {
    $q = $conn->prepare("SELECT MaSP, TenSP, LoaiXe, HangXe, HinhAnh, Gia, TrangThai FROM sanpham WHERE MaSP = ? AND TrangThai = 1 LIMIT 1");
    $q->execute([$productId]);
    $product = $q->fetch(PDO::FETCH_ASSOC);
    if (!$product) { http_response_code(404); exit('Sản phẩm không tồn tại hoặc không được kinh doanh.'); }

    $q = $conn->prepare("SELECT MaMau, TenMau, MaHex, HinhAnh FROM sanpham_mau WHERE MaSP = ? ORDER BY MaMau");
    $q->execute([$productId]);
    $colors = $q->fetchAll(PDO::FETCH_ASSOC);
 } catch (PDOException $e) {
    error_log('[JETPACK DEPOSIT] Product data query failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Không thể tải dữ liệu sản phẩm. Vui lòng thử lại sau.');
}

$name = $product['TenSP'];
$price = (float)$product['Gia'];
$image = dc_image($product['HinhAnh'] ?? '');
$selectionKey = 'dc_color_' . $productId;
$selection = $_SESSION[$selectionKey] ?? null;
$reservation = null;
$code = trim((string)($_GET['reservation'] ?? ''));
$step = 1;
$paid = false;

if ($code !== '') {
    $q = $conn->prepare("SELECT * FROM datcoc_xe WHERE MaDatCoc = ? AND MaSP = ? LIMIT 1");
    $q->execute([$code, $productId]);
    $reservation = $q->fetch(PDO::FETCH_ASSOC);
    if ($reservation) {
        $step = 3;
        $paid = ($reservation['TrangThai'] === 'Da thanh toan');
    } else {
        $error = 'Không tìm thấy phiếu đặt cọc.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = jetpack_clean_input($_POST['action'] ?? '');

    if ($action === 'choose_color') {
        if ($colors) {
            $colorId = (int)($_POST['MaMau'] ?? 0);
            $chosen = null;

            foreach ($colors as $color) {
                if ((int)$color['MaMau'] === $colorId) {
                    $chosen = $color;
                    break;
                }
            }

            if (!$chosen) {
                $error = 'Vui lòng chọn màu xe hợp lệ.';
            } else {
                $_SESSION[$selectionKey] = [
                    'MaMau' => (int)$chosen['MaMau'],
                    'TenMau' => $chosen['TenMau'],
                    'MaHex' => $chosen['MaHex'],
                    'HinhAnh' => $chosen['HinhAnh']
                ];
                dc_go('datcoc.php?id=' . $productId . '&step=2');
            }
        } else {
            $_SESSION[$selectionKey] = [
                'MaMau' => null,
                'TenMau' => 'Màu tiêu chuẩn',
                'MaHex' => '#D9E2E8'
            ];
            dc_go('datcoc.php?id=' . $productId . '&step=2');
        }
    } elseif ($action === 'submit_customer') {
        $selection = $_SESSION[$selectionKey] ?? null;

        if (!$selection) {
            $error = 'Vui lòng chọn màu xe trước.';
            $step = 1;
        } else {
            $customer = [
                'name' => jetpack_clean_input($_POST['HoTen'] ?? ''),
                'email' => jetpack_clean_input($_POST['Email'] ?? ''),
                'phone' => jetpack_clean_input($_POST['SoDienThoai'] ?? ''),
                'address' => jetpack_clean_input($_POST['DiaChi'] ?? ''),
                'cccd' => jetpack_clean_input($_POST['CCCD'] ?? ''),
                'note' => jetpack_clean_input($_POST['GhiChu'] ?? '')
            ];

            if (
                $customer['name'] === '' ||
                $customer['email'] === '' ||
                $customer['phone'] === '' ||
                $customer['address'] === ''
            ) {
                $error = 'Vui lòng điền họ tên, email, số điện thoại và địa chỉ.';
                $step = 2;
            } elseif (!filter_var($customer['email'], FILTER_VALIDATE_EMAIL)) {
                $error = 'Email không hợp lệ.';
                $step = 2;
            } elseif (!preg_match('/^[0-9+\s().-]{9,20}$/', $customer['phone'])) {
                $error = 'Số điện thoại không hợp lệ.';
                $step = 2;
            } elseif (
                mb_strlen($customer['name']) > 150 ||
                mb_strlen($customer['email']) > 150 ||
                mb_strlen($customer['address']) > 255 ||
                mb_strlen($customer['cccd']) > 30 ||
                mb_strlen($customer['note']) > 1000
            ) {
                $error = 'Một hoặc nhiều thông tin vượt quá độ dài cho phép.';
                $step = 2;
            } else {
                try {
                    $newCode = 'JPR-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
                    $q = $conn->prepare(
                        "INSERT INTO datcoc_xe
                        (MaDatCoc, MaSP, TenSP, GiaXe, MaMau, TenMau, HoTen, Email, SoDienThoai, DiaChi, CCCD, GhiChu, TienDatCoc, TrangThai, PhuongThucThanhToan, NgayDat)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Cho thanh toan', 'Demo', NOW())"
                    );
                    $q->execute([
                        $newCode, $productId, $name, $price,
                        $selection['MaMau'], $selection['TenMau'],
                        $customer['name'], $customer['email'], $customer['phone'],
                        $customer['address'], $customer['cccd'] ?: null,
                        $customer['note'] ?: null, DEPOSIT_AMOUNT
                    ]);

                    unset($_SESSION[$selectionKey]);
                    unset($_SESSION['jetpack_csrf_token']);
                    jetpack_csrf_token();

                    dc_go('datcoc.php?id=' . $productId . '&reservation=' . urlencode($newCode));
                } catch (PDOException $e) {
                    error_log('[JETPACK DEPOSIT] Reservation insert failed: ' . $e->getMessage());
                    $error = 'Không thể tạo phiếu đặt cọc. Vui lòng thử lại sau.';
                    $step = 2;
                }
            }
        }
    } elseif ($action === 'demo_payment') {
        $payCode = jetpack_clean_input($_POST['MaDatCoc'] ?? '');

        if (
            !$reservation ||
            $reservation['TrangThai'] !== 'Cho thanh toan' ||
            !hash_equals((string)$reservation['MaDatCoc'], $payCode)
        ) {
            $error = 'Phiếu đặt cọc không hợp lệ hoặc đã được xử lý.';
            $step = 3;
        } else {
            try {
                $q = $conn->prepare(
                    "UPDATE datcoc_xe
                     SET TrangThai = 'Da thanh toan',
                         PhuongThucThanhToan = 'Demo',
                         NgayThanhToan = NOW()
                     WHERE MaDatCoc = ? AND MaSP = ? AND TrangThai = 'Cho thanh toan'"
                );
                $q->execute([$payCode, $productId]);

                if ($q->rowCount() !== 1) {
                    $error = 'Phiếu đặt cọc không còn ở trạng thái chờ thanh toán.';
                    $step = 3;
                } else {
                    unset($_SESSION['jetpack_csrf_token']);
                    jetpack_csrf_token();
                    dc_go('datcoc.php?id=' . $productId . '&reservation=' . urlencode($payCode));
                }
            } catch (PDOException $e) {
                error_log('[JETPACK DEPOSIT] Demo payment update failed: ' . $e->getMessage());
                $error = 'Không thể cập nhật thanh toán. Vui lòng thử lại sau.';
                $step = 3;
            }
        }
    } else {
        $error = 'Thao tác không hợp lệ. Vui lòng thử lại.';
    }
}

if (!$reservation && (int)($_GET['step'] ?? 1) === 2 && $selection) $step = 2;
if ($reservation) {
    $selectedColorName = $reservation['TenMau'];
    $displayImage = $image;
    foreach ($colors as $c) {
        if (!empty($reservation['MaMau']) && (int)$c['MaMau'] === (int)$reservation['MaMau']) {
            $displayImage = dc_image($c['HinhAnh'] ?? '') ?: $image;
            break;
        }
    }
} else {
    $selectedColorName = $selection['TenMau'] ?? 'Chưa chọn';
    $displayImage = !empty($selection['HinhAnh']) ? dc_image($selection['HinhAnh']) : $image;
    if (!$selection && !empty($colors)) {
        $displayImage = dc_image($colors[0]['HinhAnh'] ?? '') ?: $image;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Đặt cọc xe | JETPACK ELECTRIC RIDE</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
:root{--cyan:#14e5f9;--blue:#00b8d4;--navy:#172b3a;--text:#60717b;--muted:#87969e;--bg:#f4f8fa;--line:#e3ebef}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--navy)}
a{text-decoration:none}.topbar{background:#fff;border-bottom:1px solid var(--line);padding:17px 6%}
.brand{font-size:18px;font-weight:900;letter-spacing:1px;color:var(--navy)}.brand span{color:var(--blue)}
.back{font-size:13px;font-weight:700;color:var(--text)}.back:hover{color:var(--blue)}
.wrap{width:min(1180px,92%);margin:45px auto 75px}.heading{text-align:center;margin-bottom:32px}
.eyebrow{font-size:11px;letter-spacing:3px;font-weight:900;color:#00aeca}.heading h1{font-size:clamp(29px,4vw,43px);font-weight:900;margin:10px 0}.heading p{font-size:14px;color:var(--text);margin:0}
.steps{max-width:760px;margin:0 auto 32px;display:grid;grid-template-columns:repeat(3,1fr);position:relative}
.steps:before{content:"";position:absolute;left:17%;right:17%;top:19px;height:2px;background:#dce7eb}
.step{text-align:center;position:relative;z-index:1;color:#9aa8af;font-size:12px;font-weight:800}
.stepnum{width:39px;height:39px;border-radius:50%;display:grid;place-items:center;margin:0 auto 8px;background:#e6eef1;color:#80919a;border:4px solid var(--bg)}
.step.active,.step.done{color:var(--navy)}.step.active .stepnum,.step.done .stepnum{background:var(--cyan);color:#082b34}
.layout{display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:24px;align-items:start}
.panel,.summary{background:#fff;border:1px solid var(--line);border-radius:16px;box-shadow:0 12px 35px rgba(23,43,58,.045)}
.panel{padding:30px}.panel h2{font-size:23px;font-weight:900;margin:0 0 7px}.sub{font-size:13px;color:var(--text);margin-bottom:24px}
.preview{width:100%;height:230px;object-fit:contain;background:#f5f8f9;border-radius:12px;padding:12px;margin-bottom:22px}
.colorgrid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.coloroption{position:relative;cursor:pointer}
.coloroption input{position:absolute;opacity:0}.colorcard{display:flex;align-items:center;gap:12px;padding:15px;border:1px solid var(--line);border-radius:11px;min-height:75px}
.coloroption input:checked+.colorcard{border:2px solid var(--blue);background:#f1fcfe}.swatch{width:34px;height:34px;border-radius:50%;border:1px solid #0002;flex:0 0 34px}
.colorname{font-size:13px;font-weight:800}.check{margin-left:auto;color:var(--blue);opacity:0}.coloroption input:checked+.colorcard .check{opacity:1}
.label{display:block;font-size:12px;font-weight:800;margin:0 0 7px}.field{width:100%;min-height:46px;padding:11px 13px;border:1px solid #dce6ea;border-radius:9px;font-size:13px;outline:none;color:var(--navy)}
.field:focus{border-color:var(--blue);box-shadow:0 0 0 3px #00b8d41a}textarea.field{min-height:90px;resize:vertical}.group{margin-bottom:16px}
.summary{padding:22px;position:sticky;top:18px}.summary h3{font-size:16px;font-weight:900;margin:0 0 16px}.sumimg{width:100%;height:140px;object-fit:contain;background:#f5f8f9;border-radius:10px;margin-bottom:14px}
.sumname{font-size:16px;font-weight:900}.sumtype{font-size:12px;color:var(--muted);margin-top:4px}.sumline{display:flex;justify-content:space-between;gap:12px;margin-top:14px;font-size:12px;color:var(--text)}
.sumline strong{color:var(--navy);text-align:right}.total{border-top:1px solid var(--line);margin-top:17px;padding-top:15px;font-size:12px;color:var(--text)}
.total strong{display:block;color:var(--blue);font-size:24px;margin-top:5px}.note{padding:12px;margin-top:15px;background:#f2fbfd;border-radius:9px;color:#52717b;font-size:11px;line-height:1.6}
.btnmain{width:100%;min-height:48px;border:0;border-radius:9px;background:var(--cyan);color:#092e37;font-size:13px;font-weight:900;display:flex;align-items:center;justify-content:center;gap:9px;margin-top:20px}
.btnmain:hover{background:#00c9e2;color:#092e37}.btnlight{background:#edf3f5;color:var(--navy)}.btnlight:hover{background:#dfe9ed;color:var(--navy)}
.alertbox{padding:13px 15px;border-radius:9px;margin-bottom:18px;font-size:13px;background:#fff0f1;color:#8d2630;border:1px solid #ffd5d9}
.paybox{padding:21px;border:1px solid var(--line);border-radius:12px;background:#fbfdfe}.demo{display:inline-block;background:#fff4d9;color:#8a5a00;border-radius:30px;padding:6px 10px;font-size:10px;font-weight:900;letter-spacing:1px}
.amount{font-size:31px;font-weight:900;color:var(--blue);margin:7px 0}.details{width:100%;border-collapse:collapse;margin-top:18px}
.details td{padding:10px 0;border-bottom:1px solid var(--line);font-size:12px;overflow-wrap:anywhere}.details td:first-child{width:40%;color:var(--muted)}.details td:last-child{text-align:right;font-weight:700}
.complete{text-align:center}.successmark{width:68px;height:68px;border-radius:50%;display:grid;place-items:center;background:#e4f8ed;color:#1b9b58;font-size:29px;margin:0 auto 18px}
.code{display:inline-block;background:#f0f6f8;padding:10px 15px;border-radius:8px;font-weight:900;letter-spacing:1px;margin:12px 0}.footer{text-align:center;padding:22px;color:var(--muted);font-size:11px}
@media(max-width:900px){.layout{grid-template-columns:1fr}.summary{position:static}}
@media(max-width:576px){.wrap{margin-top:28px}.panel{padding:20px 16px}.colorgrid{grid-template-columns:1fr}.step{font-size:10px}.steps:before{left:16%;right:16%}}
</style>
</head>
<body>
<header class="topbar"><div class="d-flex justify-content-between align-items-center">
<a class="brand" href="index.php">JETPACK <span>ELECTRIC RIDE</span></a>
<a class="back" href="productdetail.php?id=<?php echo (int)$productId; ?>"><i class="fa-solid fa-arrow-left me-2"></i>Quay lại sản phẩm</a>
</div></header>

<main class="wrap">
<div class="heading"><span class="eyebrow">JETPACK ELECTRIC RIDE</span><h1>Đặt cọc xe của bạn</h1><p>Hoàn tất thông tin để giữ chỗ cho chiếc xe bạn yêu thích.</p></div>

<div class="steps">
<div class="step <?php echo $step===1?'active':($step>1?'done':''); ?>"><div class="stepnum"><?php echo $step>1?'<i class="fa-solid fa-check"></i>':'01'; ?></div>Chọn màu xe</div>
<div class="step <?php echo $step===2?'active':($step>2?'done':''); ?>"><div class="stepnum"><?php echo $step>2?'<i class="fa-solid fa-check"></i>':'02'; ?></div>Thông tin</div>
<div class="step <?php echo $step===3?'active':''; ?>"><div class="stepnum">03</div>Thanh toán</div>
</div>

<?php if($error!==''): ?><div class="alertbox"><i class="fa-solid fa-circle-exclamation me-2"></i><?php echo dc_e($error); ?></div><?php endif; ?>

<div class="layout">
<section class="panel">

<?php if($step===1): ?>
<h2>Chọn màu xe</h2><p class="sub">Hãy chọn màu sắc bạn muốn đặt cọc.</p>
<img id="colorPreview" class="preview" src="<?php echo dc_e($displayImage); ?>" alt="<?php echo dc_e($name); ?>" onerror="this.onerror=null;this.src='assets/images/no-image.jpg';">
<form method="post">
<?php echo jetpack_csrf_field(); ?><input type="hidden" name="MaSP" value="<?php echo (int)$productId; ?>"><input type="hidden" name="action" value="choose_color">
<?php if($colors): ?><div class="colorgrid">
<?php foreach($colors as $i=>$c): ?><label class="coloroption">
<input type="radio" name="MaMau" value="<?php echo (int)$c['MaMau']; ?>" data-image="<?php echo dc_e(dc_image($c['HinhAnh'] ?? '') ?: $image); ?>" data-color-name="<?php echo dc_e($c['TenMau']); ?>" <?php echo (($selection && (int)($selection['MaMau'] ?? 0)===(int)$c['MaMau']) || (!$selection && $i===0))?'checked':''; ?> required>
<span class="colorcard"><span class="swatch" style="background:<?php echo dc_e($c['MaHex']?:'#D9E2E8'); ?>"></span><span class="colorname"><?php echo dc_e($c['TenMau']); ?></span><i class="fa-solid fa-circle-check check"></i></span>
</label><?php endforeach; ?>
</div><?php else: ?><div class="alert alert-info small">Sản phẩm chưa có danh sách màu riêng. Bạn có thể tiếp tục với màu tiêu chuẩn.</div><?php endif; ?>
<button class="btnmain" type="submit">Tiếp tục <i class="fa-solid fa-arrow-right"></i></button>
</form>

<?php elseif($step===2): ?>
<h2>Thông tin khách hàng</h2><p class="sub">Nhập thông tin để tạo phiếu đặt cọc và liên hệ xác nhận.</p>
<form method="post">
<?php echo jetpack_csrf_field(); ?><input type="hidden" name="MaSP" value="<?php echo (int)$productId; ?>"><input type="hidden" name="action" value="submit_customer">
<div class="group"><label class="label">Họ và tên *</label><input class="field" name="HoTen" maxlength="150" required placeholder="Nhập họ và tên"></div>
<div class="row">
<div class="col-md-6"><div class="group"><label class="label">Email *</label><input class="field" type="email" name="Email" maxlength="150" required placeholder="example@email.com"></div></div>
<div class="col-md-6"><div class="group"><label class="label">Số điện thoại *</label><input class="field" type="tel" name="SoDienThoai" maxlength="20" required placeholder="Nhập số điện thoại"></div></div>
</div>
<div class="group"><label class="label">Địa chỉ *</label><input class="field" name="DiaChi" maxlength="255" required placeholder="Số nhà, đường, phường/xã, tỉnh/thành"></div>
<div class="group"><label class="label">CCCD / CMND <span class="text-muted fw-normal">(Không bắt buộc)</span></label><input class="field" name="CCCD" maxlength="30" placeholder="Nhập số giấy tờ nếu cần"></div>
<div class="group"><label class="label">Ghi chú thêm</label><textarea class="field" name="GhiChu" maxlength="1000" placeholder="Yêu cầu hoặc thông tin bổ sung..."></textarea></div>
<div class="d-flex gap-2"><a class="btnmain btnlight" href="datcoc.php?id=<?php echo (int)$productId; ?>"><i class="fa-solid fa-arrow-left"></i> Quay lại</a><button class="btnmain" type="submit">Tiếp tục thanh toán <i class="fa-solid fa-arrow-right"></i></button></div>
</form>

<?php elseif($step===3 && $reservation): ?>
<?php if($paid): ?>
<div class="complete"><div class="successmark"><i class="fa-solid fa-check"></i></div><span class="eyebrow">ĐẶT CỌC THÀNH CÔNG</span><h2 class="mt-2 fw-bold">Cảm ơn bạn đã đặt cọc!</h2><p class="text-muted small">Giao dịch demo đã được ghi nhận trong hệ thống.</p><div class="code"><?php echo dc_e($reservation['MaDatCoc']); ?></div><p class="text-muted small">Vui lòng lưu mã đặt cọc để tra cứu.</p><a class="btnmain" href="index.php">Về trang chủ <i class="fa-solid fa-arrow-right"></i></a></div>
<?php else: ?>
<h2>Xác nhận & thanh toán</h2><p class="sub">Kiểm tra thông tin trước khi xác nhận đặt cọc.</p>
<div class="paybox"><span class="demo">DEMO PAYMENT</span><div class="small text-muted mt-3">Số tiền đặt cọc cố định</div><div class="amount"><?php echo dc_money($reservation['TienDatCoc']); ?></div><p class="small text-muted mb-0">Đây là thanh toán mô phỏng để kiểm thử website. Không có tiền thật được chuyển.</p></div>
<table class="details">
<tr><td>Mã đặt cọc</td><td><?php echo dc_e($reservation['MaDatCoc']); ?></td></tr>
<tr><td>Sản phẩm</td><td><?php echo dc_e($reservation['TenSP']); ?></td></tr>
<tr><td>Màu xe</td><td><?php echo dc_e($reservation['TenMau']); ?></td></tr>
<tr><td>Khách hàng</td><td><?php echo dc_e($reservation['HoTen']); ?></td></tr>
<tr><td>Email</td><td><?php echo dc_e($reservation['Email']); ?></td></tr>
<tr><td>Số điện thoại</td><td><?php echo dc_e($reservation['SoDienThoai']); ?></td></tr>
<tr><td>Địa chỉ</td><td><?php echo dc_e($reservation['DiaChi']); ?></td></tr>
<tr><td>Trạng thái</td><td>Chờ thanh toán</td></tr>
</table>
<form method="post" onsubmit="return confirm('Xác nhận thanh toán demo cho phiếu đặt cọc này?');">
<?php echo jetpack_csrf_field(); ?><input type="hidden" name="action" value="demo_payment"><input type="hidden" name="MaSP" value="<?php echo (int)$productId; ?>"><input type="hidden" name="MaDatCoc" value="<?php echo dc_e($reservation['MaDatCoc']); ?>">
<button class="btnmain" type="submit"><i class="fa-solid fa-lock"></i> Xác nhận thanh toán demo</button>
</form>
<a class="btnmain btnlight mt-2" href="index.php">Để sau, quay về trang chủ</a>
<?php endif; ?>
<?php else: ?>
<h2>Không thể tiếp tục</h2><p class="sub">Vui lòng bắt đầu lại quy trình đặt cọc.</p><a class="btnmain" href="datcoc.php?id=<?php echo (int)$productId; ?>">Bắt đầu lại</a>
<?php endif; ?>
</section>

<aside class="summary">
<h3>Thông tin xe</h3>
<img id="summaryPreview" class="sumimg" src="<?php echo dc_e($displayImage); ?>" alt="<?php echo dc_e($name); ?>" onerror="this.onerror=null;this.src='assets/images/no-image.jpg';">
<div class="sumname"><?php echo dc_e($name); ?></div>
<div class="sumtype"><?php echo dc_e($product['HangXe']??''); ?><?php echo !empty($product['LoaiXe'])?' · '.dc_e($product['LoaiXe']):''; ?></div>
<div class="sumline"><span>Giá niêm yết</span><strong><?php echo dc_money($price); ?></strong></div>
<div class="sumline"><span>Màu xe</span><strong id="summaryColorName"><?php echo dc_e($selectedColorName); ?></strong></div>
<div class="total">Số tiền đặt cọc<strong><?php echo dc_money($reservation['TienDatCoc']??DEPOSIT_AMOUNT); ?></strong></div>
<div class="note"><i class="fa-solid fa-circle-info me-1"></i>Số tiền đặt cọc được cấu hình cố định trong bản demo. Đây chưa phải hệ thống thanh toán trực tuyến thực tế.</div>
</aside>
</div>
</main>
<footer class="footer">© <?php echo date('Y'); ?> JETPACK ELECTRIC RIDE. All rights reserved.</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const colorInputs = document.querySelectorAll('input[name="MaMau"]');
    const preview = document.getElementById('colorPreview');
    const summaryPreview = document.getElementById('summaryPreview');
    const summaryColorName = document.getElementById('summaryColorName');

    function updateColorPreview(input) {
        if (!input) return;
        const image = input.dataset.image;
        const colorName = input.dataset.colorName;

        if (image) {
            if (preview) preview.src = image;
            if (summaryPreview) summaryPreview.src = image;
        }
        if (summaryColorName && colorName) {
            summaryColorName.textContent = colorName;
        }
    }

    colorInputs.forEach(function (input) {
        input.addEventListener('change', function () {
            updateColorPreview(this);
        });
    });

    const checkedColor = document.querySelector('input[name="MaMau"]:checked');
    if (checkedColor) updateColorPreview(checkedColor);
});
</script>
</body>
</html>
