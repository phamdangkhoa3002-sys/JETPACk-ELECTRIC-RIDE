<?php
require_once __DIR__ . '/../security.php';
jetpack_require_admin();

require_once __DIR__ . '/../function/function.php';

function am_e($v) { return jetpack_safe_output($v ?? ''); }
function am_upload($file) {
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($file['error'] !== UPLOAD_ERR_OK) throw new Exception('Có lỗi khi tải ảnh lên.');
    if ($file['size'] > 5 * 1024 * 1024) throw new Exception('Mỗi ảnh tối đa 5MB.');
    $mime = mime_content_type($file['tmp_name']);
    $types = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
    if (!isset($types[$mime])) throw new Exception('Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.');
    $dir = __DIR__ . '/../assets/images/accessories/';
    if (!is_dir($dir) && !mkdir($dir, 0775, true)) throw new Exception('Không thể tạo thư mục ảnh phụ kiện.');
    $name = uniqid('accessory_', true) . '.' . $types[$mime];
    if (!move_uploaded_file($file['tmp_name'], $dir . $name)) throw new Exception('Không thể lưu ảnh.');
    return 'assets/images/accessories/' . $name;
}
function am_img($path) { return '../' . ltrim((string)$path, '/'); }

$message = '';
$error = '';
$accessories = [];
$editing = null;
$gallery = [];
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        jetpack_verify_csrf();
        $action = jetpack_clean_input($_POST['action'] ?? '');

        if ($action === 'save') {
            $id = (int)($_POST['MaPK'] ?? 0);
            $name = trim($_POST['TenPK'] ?? '');
            $category = trim($_POST['DanhMuc'] ?? '');
            $brand = trim($_POST['ThuongHieu'] ?? '');
            $price = (float)($_POST['Gia'] ?? 0);
            $oldPrice = trim($_POST['GiaCu'] ?? '') === '' ? null : (float)$_POST['GiaCu'];
            $stock = (int)($_POST['SoLuong'] ?? 0);
            $short = trim($_POST['MoTaNgan'] ?? '');
            $description = trim($_POST['MoTa'] ?? '');
            $status = (int)($_POST['TrangThai'] ?? 1);
            if ($name === '' || $category === '') throw new Exception('Vui lòng nhập tên phụ kiện và danh mục.');
            if ($price < 0 || ($oldPrice !== null && $oldPrice < 0) || $stock < 0) throw new Exception('Giá và số lượng không được âm.');

            $conn->beginTransaction();
            $newMain = am_upload($_FILES['HinhAnh'] ?? []);
            if ($id > 0) {
                $check = $conn->prepare('SELECT MaPK FROM phukien WHERE MaPK = ?');
                $check->execute([$id]);
                if (!$check->fetch()) throw new Exception('Không tìm thấy phụ kiện cần sửa.');
                $sql = 'UPDATE phukien SET TenPK=?, DanhMuc=?, ThuongHieu=?, Gia=?, GiaCu=?, SoLuong=?, MoTaNgan=?, MoTa=?, TrangThai=?';
                $params = [$name,$category,$brand,$price,$oldPrice,$stock,$short,$description,$status];
                if ($newMain !== null) { $sql .= ', HinhAnh=?'; $params[] = $newMain; }
                $sql .= ' WHERE MaPK=?'; $params[] = $id;
                $conn->prepare($sql)->execute($params);
                $savedId = $id;
            } else {
                $conn->prepare('INSERT INTO phukien (TenPK,DanhMuc,ThuongHieu,HinhAnh,Gia,GiaCu,SoLuong,MoTaNgan,MoTa,TrangThai) VALUES (?,?,?,?,?,?,?,?,?,?)')
                    ->execute([$name,$category,$brand,$newMain,$price,$oldPrice,$stock,$short,$description,$status]);
                $savedId = (int)$conn->lastInsertId();
            }

            if (!empty($_FILES['GalleryImages']['name']) && is_array($_FILES['GalleryImages']['name'])) {
                $getOrder = $conn->prepare('SELECT COALESCE(MAX(ThuTu),0) FROM phukien_hinhanh WHERE MaPK=?');
                $getOrder->execute([$savedId]);
                $order = (int)$getOrder->fetchColumn();
                $insert = $conn->prepare('INSERT INTO phukien_hinhanh (MaPK,HinhAnh,MoTaHinh,ThuTu) VALUES (?,?,?,?)');
                foreach ($_FILES['GalleryImages']['name'] as $i => $unused) {
                    if ($_FILES['GalleryImages']['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
                    $file = ['name'=>$_FILES['GalleryImages']['name'][$i], 'type'=>$_FILES['GalleryImages']['type'][$i], 'tmp_name'=>$_FILES['GalleryImages']['tmp_name'][$i], 'error'=>$_FILES['GalleryImages']['error'][$i], 'size'=>$_FILES['GalleryImages']['size'][$i]];
                    $img = am_upload($file);
                    $caption = trim($_POST['GalleryCaptions'][$i] ?? '');
                    $insert->execute([$savedId,$img,$caption,++$order]);
                }
            }
            $conn->commit();
            $_SESSION['jetpack_csrf_token'] = bin2hex(random_bytes(32));
            header('Location: accessory_manage.php?edit=' . $savedId . '&saved=1'); exit;
        }

        if ($action === 'delete_image') {
            $conn->prepare('DELETE FROM phukien_hinhanh WHERE MaHinh=? AND MaPK=?')->execute([(int)($_POST['MaHinh'] ?? 0),(int)($_POST['MaPK'] ?? 0)]);
            $_SESSION['jetpack_csrf_token'] = bin2hex(random_bytes(32));
            header('Location: accessory_manage.php?edit=' . (int)($_POST['MaPK'] ?? 0)); exit;
        }
        if ($action === 'toggle') {
            $conn->prepare('UPDATE phukien SET TrangThai=IF(TrangThai=1,0,1) WHERE MaPK=?')->execute([(int)($_POST['MaPK'] ?? 0)]);
            $_SESSION['jetpack_csrf_token'] = bin2hex(random_bytes(32));
            header('Location: accessory_manage.php?message=status'); exit;
        }
        if ($action === 'delete') {
            $conn->prepare('DELETE FROM phukien WHERE MaPK=?')->execute([(int)($_POST['MaPK'] ?? 0)]);
            $_SESSION['jetpack_csrf_token'] = bin2hex(random_bytes(32));
            header('Location: accessory_manage.php?message=deleted'); exit;
        }
    }

    $editId = (int)($_GET['edit'] ?? 0);
    if ($editId > 0) {
        $q = $conn->prepare('SELECT * FROM phukien WHERE MaPK=?'); $q->execute([$editId]); $editing = $q->fetch(PDO::FETCH_ASSOC);
        if ($editing) { $q = $conn->prepare('SELECT * FROM phukien_hinhanh WHERE MaPK=? ORDER BY ThuTu,MaHinh'); $q->execute([$editId]); $gallery = $q->fetchAll(PDO::FETCH_ASSOC); }
    }
    $accessories = $conn->query('SELECT * FROM phukien ORDER BY MaPK DESC')->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    if ($conn->inTransaction()) $conn->rollBack();

    // Do not expose database or server details to visitors.
    error_log('JETPACK ACCESSORY MANAGE ERROR: ' . $e->getMessage());
    $error = ($e instanceof PDOException)
        ? 'Đã xảy ra lỗi khi xử lý dữ liệu. Vui lòng thử lại.'
        : $e->getMessage();

    try {
        $accessories = $conn->query('SELECT * FROM phukien ORDER BY MaPK DESC')->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $ignored) {
        $accessories = [];
    }
}
if (isset($_GET['saved'])) $message = 'Đã lưu thông tin phụ kiện thành công.';
if (($_GET['message'] ?? '') === 'status') $message = 'Đã cập nhật trạng thái phụ kiện.';
if (($_GET['message'] ?? '') === 'deleted') $message = 'Đã xóa phụ kiện.';
$total = count($accessories); $active = 0; $inStock = 0;
foreach ($accessories as $a) { if ((int)$a['TrangThai'] === 1) $active++; if ((int)$a['SoLuong'] > 0) $inStock++; }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quản lý phụ kiện | JETPACK ELECTRIC RIDE</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0}body{font-family:Arial,sans-serif;background:#F5FAFC;color:#172B3A}.top{background:#172B3A;color:#fff;padding:20px 4%;display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap}.top h1{font-size:21px}.top a{color:#fff;text-decoration:none}.wrap{max-width:1450px;margin:auto;padding:28px 4% 55px}.stats{display:grid;grid-template-columns:repeat(3,1fr);gap:15px;margin-bottom:20px}.stat,.panel{background:#fff;border:1px solid #E5EDF1;border-radius:11px;padding:20px}.stat span{font-size:13px;color:#71818B}.stat strong{display:block;font-size:27px;color:#00AFC8;margin-top:6px}.layout{display:grid;grid-template-columns:minmax(310px,390px) minmax(0,1fr);gap:20px;align-items:start}.panel h2{font-size:19px;margin-bottom:17px;padding-bottom:12px;border-bottom:2px solid #14E5F9}.field{margin-bottom:13px}.field label{display:block;font-weight:bold;font-size:13px;margin-bottom:6px}.field input,.field textarea,.field select{width:100%;padding:10px;border:1px solid #D9E4E9;border-radius:6px;font:14px Arial}.field textarea{min-height:90px;resize:vertical}.cols{display:grid;grid-template-columns:1fr 1fr;gap:10px}.help,.muted{font-size:12px;color:#7C8B94;margin-top:5px;line-height:1.5}.preview{width:150px;height:105px;object-fit:contain;background:#F2F6F8;border:1px solid #E3EBEF;border-radius:6px;display:block;margin:8px 0}.btn{border:0;border-radius:6px;padding:9px 12px;font-size:12px;font-weight:bold;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px}.primary{background:#14E5F9;color:#102B35}.light{background:#EAF8FA;color:#007F92}.warn{background:#FFF5E2;color:#966000}.danger{background:#FFF0F0;color:#B42318}.dark{background:#172B3A;color:#fff}.actions{display:flex;gap:6px;flex-wrap:wrap;margin-top:15px}.notice{padding:12px 14px;border-radius:7px;margin-bottom:16px;font-size:14px}.success{background:#E8F8EE;color:#187A3A}.error{background:#FFF0F0;color:#B42318}.table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse;min-width:700px}th,td{padding:11px 9px;border-bottom:1px solid #E8EEF1;text-align:left;font-size:13px;vertical-align:middle}th{background:#F4F9FB;color:#52636E;font-size:11px;text-transform:uppercase}td img{width:62px;height:54px;object-fit:contain;background:#F2F6F8;border-radius:5px}.pname{font-weight:bold}.price{color:#00AFC8;font-weight:bold;white-space:nowrap}.pill{padding:5px 8px;border-radius:20px;font-size:11px;font-weight:bold}.on{background:#E7F8ED;color:#16803D}.off{background:#F0F1F2;color:#66737B}.gallery{display:grid;grid-template-columns:repeat(2,1fr);gap:9px;margin:10px 0}.gallery-card{border:1px solid #E3EBEF;border-radius:7px;padding:7px}.gallery-card img{width:100%;height:90px;object-fit:contain;background:#F3F7F9}.gallery-card p{font-size:11px;color:#657681;margin:5px 0}.empty{text-align:center;padding:35px;color:#7A8992}.list-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;gap:10px}@media(max-width:1000px){.layout{grid-template-columns:1fr}}@media(max-width:600px){.wrap{padding:18px 12px}.stats{grid-template-columns:1fr}.cols{grid-template-columns:1fr}.panel{padding:15px}.top{padding:17px 14px}.top h1{font-size:18px}}
</style>
</head>
<body>
<header class="top"><h1><i class="fa-solid fa-screwdriver-wrench"></i> QUẢN LÝ PHỤ KIỆN</h1><a href="quantri.php"><i class="fa-solid fa-arrow-left"></i> Quay lại quản trị</a></header>
<main class="wrap">
<?php if ($message): ?><div class="notice success"><i class="fa-solid fa-circle-check"></i> <?= am_e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="notice error"><i class="fa-solid fa-circle-exclamation"></i> <?= am_e($error) ?></div><?php endif; ?>
<div class="stats"><div class="stat"><span>Tổng phụ kiện</span><strong><?= $total ?></strong></div><div class="stat"><span>Đang hiển thị</span><strong><?= $active ?></strong></div><div class="stat"><span>Còn hàng</span><strong><?= $inStock ?></strong></div></div>
<div class="layout">
<section class="panel" id="form">
<h2><i class="fa-solid <?= $editing ? 'fa-pen-to-square' : 'fa-plus' ?>"></i> <?= $editing ? 'Chỉnh sửa phụ kiện' : 'Thêm phụ kiện mới' ?></h2>
<form method="POST" enctype="multipart/form-data">
<?= jetpack_csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="MaPK" value="<?= (int)($editing['MaPK'] ?? 0) ?>">
<div class="field"><label>Tên phụ kiện *</label><input name="TenPK" required maxlength="255" value="<?= am_e($editing['TenPK'] ?? '') ?>" placeholder="Ví dụ: Mũ bảo hiểm xe điện"></div>
<div class="field"><label>Danh mục *</label><input name="DanhMuc" required maxlength="150" value="<?= am_e($editing['DanhMuc'] ?? '') ?>" placeholder="Ví dụ: Phụ kiện an toàn"></div>
<div class="field"><label>Thương hiệu</label><input name="ThuongHieu" maxlength="150" value="<?= am_e($editing['ThuongHieu'] ?? '') ?>"></div>
<div class="cols"><div class="field"><label>Giá bán (VNĐ) *</label><input type="number" name="Gia" min="0" step="1000" required value="<?= am_e($editing['Gia'] ?? '0') ?>"></div><div class="field"><label>Giá cũ (VNĐ)</label><input type="number" name="GiaCu" min="0" step="1000" value="<?= am_e($editing['GiaCu'] ?? '') ?>"></div></div>
<div class="field"><label>Số lượng tồn kho</label><input type="number" name="SoLuong" min="0" value="<?= am_e($editing['SoLuong'] ?? '0') ?>"></div>
<div class="field"><label>Mô tả ngắn</label><textarea name="MoTaNgan"><?= am_e($editing['MoTaNgan'] ?? '') ?></textarea></div>
<div class="field"><label>Mô tả chi tiết</label><textarea name="MoTa" style="min-height:120px"><?= am_e($editing['MoTa'] ?? '') ?></textarea></div>
<div class="field"><label>Ảnh đại diện</label><?php if (!empty($editing['HinhAnh'])): ?><img class="preview" src="<?= am_e(am_img($editing['HinhAnh'])) ?>" alt="Ảnh hiện tại"><?php endif; ?><input type="file" name="HinhAnh" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"><p class="help">JPG, PNG hoặc WEBP, tối đa 5MB. Để trống để giữ ảnh cũ.</p></div>
<div class="field"><label>Ảnh bổ sung (có thể chọn nhiều)</label><input type="file" name="GalleryImages[]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple><p class="help">Ảnh bổ sung được lưu vào bảng phukien_hinhanh.</p></div>

<div class="field"><label>Trạng thái</label><select name="TrangThai"><option value="1" <?= !isset($editing['TrangThai']) || (int)$editing['TrangThai']===1?'selected':'' ?>>Đang hiển thị</option><option value="0" <?= isset($editing['TrangThai']) && (int)$editing['TrangThai']===0?'selected':'' ?>>Đang ẩn</option></select></div>
<div class="actions"><button class="btn primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> <?= $editing ? 'Lưu thay đổi' : 'Thêm phụ kiện' ?></button><?php if ($editing): ?><a class="btn dark" href="accessory_manage.php">Hủy chỉnh sửa</a><?php endif; ?></div>
</form>
<?php if ($editing && $gallery): ?><label style="font-size:13px;font-weight:bold">Ảnh thư viện hiện tại</label><div class="gallery"><?php foreach ($gallery as $img): ?><div class="gallery-card"><img src="<?= am_e(am_img($img['HinhAnh'])) ?>" alt="Ảnh phụ kiện"><p><?= am_e($img['MoTaHinh'] ?: 'Ảnh bổ sung') ?></p><form method="POST" onsubmit="return confirm('Xóa ảnh này?')"><?= jetpack_csrf_field() ?><input type="hidden" name="action" value="delete_image"><input type="hidden" name="MaPK" value="<?= (int)$editing['MaPK'] ?>"><input type="hidden" name="MaHinh" value="<?= (int)$img['MaHinh'] ?>"><button class="btn danger" type="submit"><i class="fa-solid fa-trash"></i> Xóa ảnh</button></form></div><?php endforeach; ?></div><?php endif; ?>
</section>
<section class="panel">
<div class="list-head"><h2 style="border:0;padding:0;margin:0"><i class="fa-solid fa-boxes-stacked"></i> Danh sách phụ kiện</h2><span class="muted"><?= $total ?> sản phẩm</span></div>
<?php if (!$accessories): ?><div class="empty"><i class="fa-solid fa-box-open fa-2x"></i><h3 style="margin:10px">Chưa có phụ kiện</h3><p>Thêm phụ kiện bằng biểu mẫu bên trái.</p></div><?php else: ?>
<div class="table-wrap"><table><thead><tr><th>Ảnh</th><th>Thông tin</th><th>Giá</th><th>Tồn kho</th><th>Trạng thái</th><th>Thao tác</th></tr></thead><tbody>
<?php foreach ($accessories as $item): ?><tr><td><?php if ($item['HinhAnh']): ?><img src="<?= am_e(am_img($item['HinhAnh'])) ?>" alt="Ảnh phụ kiện"><?php else: ?><i class="fa-regular fa-image" style="font-size:25px;color:#9AAAB4"></i><?php endif; ?></td><td><div class="pname"><?= am_e($item['TenPK']) ?></div><div class="muted">Mã: <?= (int)$item['MaPK'] ?> · <?= am_e($item['DanhMuc']) ?></div></td><td class="price"><?= number_format((float)$item['Gia'],0,',','.') ?> đ</td><td><?= (int)$item['SoLuong'] > 0 ? number_format((int)$item['SoLuong']) : '<span style="color:#B7791F">Hết hàng</span>' ?></td><td><?php if ((int)$item['TrangThai']===1): ?><span class="pill on">Đang hiển thị</span><?php else: ?><span class="pill off">Đang ẩn</span><?php endif; ?></td><td><div class="actions"><a class="btn light" href="accessory_manage.php?edit=<?= (int)$item['MaPK'] ?>#form"><i class="fa-solid fa-pen"></i> Sửa</a><form method="POST"><?= jetpack_csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="MaPK" value="<?= (int)$item['MaPK'] ?>"><button class="btn warn" type="submit"><?= (int)$item['TrangThai']===1?'Ẩn':'Hiện' ?></button></form><form method="POST" onsubmit="return confirm('Bạn chắc chắn muốn xóa phụ kiện này? Ảnh thư viện trong cơ sở dữ liệu cũng sẽ bị xóa.')"><?= jetpack_csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="MaPK" value="<?= (int)$item['MaPK'] ?>"><button class="btn danger" type="submit"><i class="fa-solid fa-trash"></i> Xóa</button></form></div></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?>
</section>
</div>
</main>
</body></html>
