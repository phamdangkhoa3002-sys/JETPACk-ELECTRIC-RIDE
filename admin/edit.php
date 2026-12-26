<?php
require_once __DIR__ . '/../security.php';
jetpack_require_admin();

require_once __DIR__ . '/../function/function.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $stmt = $conn->query("SELECT * FROM sanpham ORDER BY MaSP DESC");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <!DOCTYPE html>
    <html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Chọn sản phẩm | JETPACK ELECTRIC RIDE</title>
        <style>
            *{box-sizing:border-box;margin:0;padding:0}
            body{font-family:Arial,sans-serif;background:#F5FAFC;color:#172B3A;padding:35px 5%}
            .container{max-width:1100px;margin:auto}
            .heading{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:25px;flex-wrap:wrap}
            h1{font-size:25px}
            .back-button{background:#172B3A;color:white;padding:11px 17px;border-radius:7px;text-decoration:none}
            .product-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:20px}
            .product-card{background:white;border-radius:12px;overflow:hidden;box-shadow:0 3px 15px rgba(0,0,0,.05)}
            .product-card img{width:100%;height:170px;object-fit:cover;background:#EAF1F4}
            .product-info{padding:18px}
            .product-info h3{margin-bottom:8px;font-size:18px}
            .product-info p{color:#687782;font-size:14px;margin-bottom:8px}
            .price{color:#009FB5!important;font-weight:bold}
            .edit-button{display:block;text-align:center;background:#14E5F9;color:#172B3A;padding:11px;border-radius:7px;text-decoration:none;font-weight:bold;margin-top:15px}
            .empty{background:white;padding:30px;border-radius:10px;text-align:center;color:#687782}
            .btn-add {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    background: #14E5F9;
    color: #172B3A;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: 0.3s;
}

.btn-add:hover {
    background: #00B8D4;
    color: white;
}
        </style>
    </head>
    <body>
    <div class="container">
        <div class="heading">
            <h1>CHỌN SẢN PHẨM CẦN CHỈNH SỬA</h1>
            <a href="quantri.php" class="back-button">Quay lại quản trị</a>
            <a href="add.php" class="btn-add">
    <i class="fa-solid fa-plus"></i>
    Thêm sản phẩm
</a>
        </div>
        <?php if (empty($products)): ?>
            <div class="empty"><h3>Chưa có sản phẩm nào!</h3><p>Bảng sanpham hiện chưa có dữ liệu.</p></div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $sp): ?>
                    <div class="product-card">
                        <?php if (!empty($sp['HinhAnh'])): ?>
                            <img src="../<?= htmlspecialchars($sp['HinhAnh'], ENT_QUOTES, 'UTF-8') ?>" alt="Ảnh sản phẩm">
                        <?php else: ?>
                            <img src="../assets/images/no-image.jpg" alt="Chưa có ảnh">
                        <?php endif; ?>
                        <div class="product-info">
                            <h3><?= htmlspecialchars($sp['TenSP'] ?? '', ENT_QUOTES, 'UTF-8') ?></h3>
                            <p>Mã sản phẩm: <?= (int)$sp['MaSP'] ?></p>
                            <p><?= htmlspecialchars($sp['HangXe'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                            <p class="price"><?= number_format((float)$sp['Gia'], 0, ',', '.') ?> VNĐ</p>
                            <p>Trạng thái: <?= !empty($sp['TrangThai']) ? 'Đang hiển thị' : 'Đang ẩn' ?></p>
                            <a href="edit.php?id=<?= (int)$sp['MaSP'] ?>" class="edit-button">CHỈNH SỬA SẢN PHẨM</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    </body>
    </html>
    <?php
    exit;
}

$stmt = $conn->prepare("SELECT * FROM sanpham WHERE MaSP = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product) {
    die("Không tìm thấy sản phẩm với mã: " . $id);
}

$stmt = $conn->prepare("SELECT * FROM sanpham_section WHERE MaSP = ? ORDER BY ThuTu ASC, MaSection ASC");
$stmt->execute([$id]);
$sections = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT * FROM sanpham_mau WHERE MaSP = ? ORDER BY MaMau ASC");
$stmt->execute([$id]);
$colors = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT * FROM sanpham_hinhanh WHERE MaSP = ? ORDER BY MaHinh ASC");
$stmt->execute([$id]);
$galleryImages = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT * FROM sanpham_nhomthongso WHERE MaSP = ? ORDER BY SoThuTu ASC, MaNhom ASC");
$stmt->execute([$id]);
$groups = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($groups as &$group) {
    $stmt = $conn->prepare("SELECT * FROM sanpham_thongso WHERE MaNhom = ? ORDER BY SoThuTu ASC, MaThongSo ASC");
    $stmt->execute([$group['MaNhom']]);
    $group['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
unset($group);

function editEscape($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Chỉnh sửa sản phẩm | JETPACK ELECTRIC RIDE</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:Arial,sans-serif;background:#F5FAFC;color:#172B3A}
.page-header{background:#172B3A;color:#fff;padding:22px 4%;display:flex;justify-content:space-between;align-items:center;gap:15px}
.page-header h1{font-size:22px}
.page-header a{color:#fff;text-decoration:none}
.editor-layout{width:100%;max-width:1150px;margin:auto;padding:30px 25px}
.editor-card{background:#fff;border-radius:12px;padding:25px;margin-bottom:22px;box-shadow:0 3px 15px rgba(0,0,0,.04)}
.editor-card h2{font-size:20px;margin-bottom:20px;padding-bottom:13px;border-bottom:2px solid #14E5F9}
.card-help{color:#687782;font-size:13px;line-height:1.6;margin:-8px 0 18px}
.field{margin-bottom:16px}
.field label{display:block;font-size:14px;font-weight:bold;margin-bottom:7px}
.field input,.field textarea,.field select{width:100%;padding:11px 12px;border:1px solid #DCE5EA;border-radius:7px;font-size:14px;font-family:inherit;outline:none;background:#fff}
.field input:focus,.field textarea:focus,.field select:focus{border-color:#00B8D4}
.field textarea{min-height:90px;resize:vertical}
.two-columns{display:grid;grid-template-columns:1fr 1fr;gap:15px}
.item-box{border:1px solid #DCE5EA;border-radius:10px;padding:18px;margin-bottom:16px;background:#FBFDFE}
.item-heading{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:15px}
.item-heading h3{font-size:16px}
.remove-button{background:#FFF0F0;color:#D33;border:0;border-radius:6px;padding:8px 11px;cursor:pointer}
.add-button,.save-button{border:0;border-radius:7px;padding:12px 17px;cursor:pointer;font-weight:bold}
.add-button{background:#E5FAFD;color:#008DA3}
.save-button{background:#14BFD3;color:#102A35;width:100%;font-size:16px;margin:10px 0 35px}
.save-button:hover{background:#14E5F9}
.image-current{display:block;max-width:220px;max-height:130px;object-fit:cover;border-radius:7px;margin:8px 0 12px;border:1px solid #e3ebef}
.image-note{font-size:12px;color:#687782;margin-top:6px}
.spec-row{display:grid;grid-template-columns:1fr 1fr auto;gap:8px;margin-bottom:9px}
.spec-row input{min-width:0;padding:10px;border:1px solid #DCE5EA;border-radius:6px}
.saved-message{background:#E5F8EC;color:#187A3A;padding:13px;border-radius:7px;margin-bottom:20px}
.color-preview{width:38px;height:38px;border:1px solid #ccd5da;border-radius:50%;display:inline-block;vertical-align:middle;margin:5px}
.section-item,.group-item{background:#FBFDFE}
@media(max-width:650px){.two-columns,.spec-row{grid-template-columns:1fr}.page-header{align-items:flex-start;flex-direction:column}.editor-layout{padding:20px 12px}.editor-card{padding:17px}}
</style>
</head>
<body>
<header class="page-header">
    <h1><i class="fa-solid fa-pen-to-square"></i> CHỈNH SỬA SẢN PHẨM</h1>
    <a href="quantri.php"><i class="fa-solid fa-arrow-left"></i> Quay lại quản trị</a>
</header>

<main class="editor-layout">
<?php if (isset($_GET['saved'])): ?>
    <div class="saved-message"><i class="fa-solid fa-circle-check"></i> Lưu thông tin sản phẩm thành công!</div>
<?php endif; ?>

<form action="editfunction.php" method="POST" enctype="multipart/form-data">
<?= jetpack_csrf_field() ?>
<input type="hidden" name="MaSP" value="<?= $id ?>">

<!-- 01 BASIC INFORMATION -->
<section class="editor-card">
<h2>01. Thông tin sản phẩm</h2>
<div class="field"><label>Tên sản phẩm</label><input type="text" name="TenSP" value="<?= editEscape($product['TenSP']) ?>" required></div>
<div class="two-columns">
    <div class="field"><label>Loại xe</label>
        <select name="LoaiXe">
            <?php foreach (['Ô tô điện','Xe máy điện','Xe đạp điện'] as $type): ?>
                <option value="<?= editEscape($type) ?>" <?= ($product['LoaiXe'] ?? '') === $type ? 'selected' : '' ?>><?= editEscape($type) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field"><label>Hãng xe</label><input type="text" name="HangXe" value="<?= editEscape($product['HangXe']) ?>"></div>
</div>
<div class="two-columns">
    <div class="field"><label>Giá bán (VNĐ)</label><input type="number" name="Gia" min="0" step="1000" value="<?= editEscape($product['Gia']) ?>"></div>
    <div class="field"><label>Trạng thái sản phẩm</label>
        <select name="TrangThai">
            <option value="1" <?= !empty($product['TrangThai']) ? 'selected' : '' ?>>Đang hiển thị</option>
            <option value="0" <?= empty($product['TrangThai']) ? 'selected' : '' ?>>Đang ẩn</option>
        </select>
    </div>
</div>
<div class="field">
    <label>Ảnh đại diện / ảnh chính sản phẩm</label>
    <?php if (!empty($product['HinhAnh'])): ?><img class="image-current" src="../<?= editEscape($product['HinhAnh']) ?>" alt="Ảnh hiện tại"><?php endif; ?>
    <input type="file" name="HeroImage" accept="image/jpeg,image/png,image/webp">
    <p class="image-note">Ảnh này cũng được dùng làm ảnh chính của sản phẩm. Để trống nếu muốn giữ ảnh hiện tại.</p>
</div>
</section>

<!-- 02 HERO -->
<section class="editor-card">
<h2>02. Hero section</h2>
<div class="field"><label>Tiêu đề lớn</label><input type="text" name="TieuDeHero" value="<?= editEscape($product['TieuDeHero']) ?>"></div>
<div class="field"><label>Mô tả hero</label><textarea name="MoTaHero"><?= editEscape($product['MoTaHero']) ?></textarea></div>
<div class="two-columns">
    <div class="field"><label>Quãng đường di chuyển</label><input type="text" name="QuangDuong" value="<?= editEscape($product['QuangDuong']) ?>"></div>
    <div class="field"><label>Công suất tối đa</label><input type="text" name="CongSuatToiDa" value="<?= editEscape($product['CongSuatToiDa']) ?>"></div>
</div>
<div class="field"><label>Bảo hành</label><input type="text" name="BaoHanh" value="<?= editEscape($product['BaoHanh']) ?>"></div>
</section>

<!-- 03 EXTRA PRODUCT DESCRIPTIONS -->
<section class="editor-card">
<h2>03. Nội dung mô tả bổ sung</h2>
<p class="card-help">Các trường này tương ứng với MoTa2 đến MoTa7 trong bảng sanpham. Bạn có thể để trống nếu không sử dụng.</p>
<?php for ($n = 2; $n <= 7; $n++): $field = 'MoTa' . $n; ?>
    <div class="field">
        <label>Mô tả <?= $n ?> (<?= $field ?>)</label>
        <textarea name="<?= $field ?>" placeholder="Nhập nội dung cho phần mô tả <?= $n ?>..."><?= editEscape($product[$field] ?? '') ?></textarea>
    </div>
<?php endfor; ?>
</section>

<!-- 04 COLORS -->
<section class="editor-card">
<h2>04. Màu sắc sản phẩm</h2>
<p class="card-help">Quản lý tên màu, mã màu và ảnh tương ứng. Ảnh màu được lưu trong bảng sanpham_mau.</p>
<div id="colors-container">
<?php foreach ($colors as $i => $color): ?>
    <div class="item-box color-item">
        <input type="hidden" name="color_id[]" value="<?= (int)$color['MaMau'] ?>">
        <div class="item-heading"><h3>Màu sản phẩm <?= $i + 1 ?></h3><button type="button" class="remove-button" onclick="removeItem(this)">Xóa màu</button></div>
        <div class="two-columns">
            <div class="field"><label>Tên màu</label><input type="text" name="color_name[]" value="<?= editEscape($color['TenMau']) ?>" placeholder="Ví dụ: Rose Pink"></div>
            <div class="field"><label>Mã màu HEX</label><input type="color" name="color_hex[]" value="<?= editEscape($color['MaHex'] ?: '#FFFFFF') ?>"></div>
        </div>
        <?php if (!empty($color['HinhAnh'])): ?><img class="image-current" src="../<?= editEscape($color['HinhAnh']) ?>" alt="Ảnh màu hiện tại"><?php endif; ?>
        <div class="field"><label>Ảnh màu / ảnh xe theo màu</label><input type="file" name="color_image[]" accept="image/jpeg,image/png,image/webp"><p class="image-note">Để trống để giữ ảnh hiện tại.</p></div>
    </div>
<?php endforeach; ?>
</div>
<button type="button" class="add-button" onclick="addColor()"><i class="fa-solid fa-plus"></i> Thêm màu</button>
</section>

<!-- 05 GALLERY / CAROUSEL -->
<section class="editor-card">
<h2>05. Ảnh carousel và thư viện ảnh</h2>
<p class="card-help">Thêm nhiều ảnh cho carousel ngoại thất hoặc nội thất. Mỗi ảnh có thể có chú thích riêng. Các ảnh này được lưu trong bảng sanpham_hinhanh.</p>
<div id="gallery-container">
<?php foreach ($galleryImages as $i => $image): ?>
    <div class="item-box gallery-item">
        <input type="hidden" name="image_id[]" value="<?= (int)$image['MaHinh'] ?>">
        <div class="item-heading"><h3>Ảnh thư viện <?= $i + 1 ?></h3><button type="button" class="remove-button" onclick="removeItem(this)">Xóa ảnh</button></div>
        <div class="two-columns">
            <div class="field"><label>Nhóm ảnh / carousel</label>
                <select name="image_group[]">
                    <option value="exterior" <?= ($image['NhomAnh'] ?? '') === 'exterior' ? 'selected' : '' ?>>Ngoại thất (exterior)</option>
                    <option value="interior" <?= ($image['NhomAnh'] ?? '') === 'interior' ? 'selected' : '' ?>>Nội thất (interior)</option>
                </select>
            </div>
            <div class="field"><label>Chú thích ảnh</label><input type="text" name="image_caption[]" value="<?= editEscape($image['MoTaHinh']) ?>" placeholder="Ví dụ: Thiết kế ngoại thất"></div>
        </div>
        <?php if (!empty($image['HinhAnh'])): ?><img class="image-current" src="../<?= editEscape($image['HinhAnh']) ?>" alt="Ảnh carousel hiện tại"><?php endif; ?>
        <div class="field"><label>Thay ảnh / tải ảnh mới</label><input type="file" name="image_file[]" accept="image/jpeg,image/png,image/webp"><p class="image-note">Để trống để giữ ảnh hiện tại.</p></div>
    </div>
<?php endforeach; ?>
</div>
<button type="button" class="add-button" onclick="addGalleryImage()"><i class="fa-solid fa-plus"></i> Thêm ảnh carousel</button>
</section>

<!-- 06 CONTENT SECTIONS -->
<section class="editor-card">
<h2>06. Các section nội dung</h2>
<p class="card-help">Mỗi section có thể có tiêu đề, mô tả, kiểu bố cục và một ảnh nền/ảnh section. Xóa section khỏi biểu mẫu sẽ xóa dữ liệu section đó khi lưu.</p>
<div id="sections-container">
<?php foreach ($sections as $i => $section): ?>
    <div class="item-box section-item">
        <input type="hidden" name="section_id[]" value="<?= (int)$section['MaSection'] ?>">
        <div class="item-heading"><h3>Section <?= $i + 1 ?></h3><button type="button" class="remove-button" onclick="removeItem(this)">Xóa section</button></div>
        <div class="field"><label>Section key</label><input type="text" name="section_key[]" value="<?= editEscape($section['SectionKey']) ?>" placeholder="Ví dụ: exterior, interior, features"></div>
        <div class="field"><label>Tiêu đề nhỏ</label><input type="text" name="section_small_title[]" value="<?= editEscape($section['TieuDeNho']) ?>"></div>
        <div class="field"><label>Tiêu đề chính</label><input type="text" name="section_title[]" value="<?= editEscape($section['TieuDe']) ?>"></div>
        <div class="field"><label>Tiêu đề phụ</label><input type="text" name="section_subtitle[]" value="<?= editEscape($section['PhuDe']) ?>"></div>
        <div class="field"><label>Mô tả</label><textarea name="section_description[]"><?= editEscape($section['MoTa']) ?></textarea></div>
        <div class="two-columns">
            <div class="field"><label>Kiểu hiển thị</label>
                <select name="section_layout[]">
                    <?php foreach (['default'=>'Mặc định','wide'=>'Ảnh rộng','split'=>'Ảnh và nội dung','gallery'=>'Thư viện ảnh','cards'=>'Các thẻ hình ảnh'] as $value=>$label): ?>
                        <option value="<?= $value ?>" <?= ($section['KieuHienThi'] ?? '') === $value ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field"><label>Thứ tự hiển thị</label><input type="number" name="section_order[]" value="<?= (int)$section['ThuTu'] ?>"></div>
        </div>
        <?php if (!empty($section['HinhNen'])): ?><img class="image-current" src="../<?= editEscape($section['HinhNen']) ?>" alt="Ảnh section hiện tại"><?php endif; ?>
        <div class="field"><label>Ảnh section / ảnh nền</label><input type="file" name="section_image[]" accept="image/jpeg,image/png,image/webp"><p class="image-note">Mỗi section hiện hỗ trợ một ảnh HinhNen. Để trống để giữ ảnh cũ.</p></div>
        <div class="field"><label>Trạng thái</label>
            <select name="section_status[]">
                <option value="1" <?= !empty($section['TrangThai']) ? 'selected' : '' ?>>Hiển thị</option>
                <option value="0" <?= empty($section['TrangThai']) ? 'selected' : '' ?>>Ẩn</option>
            </select>
        </div>
    </div>
<?php endforeach; ?>
</div>
<button type="button" class="add-button" onclick="addSection()"><i class="fa-solid fa-plus"></i> Thêm section</button>
</section>

<!-- 07 TECHNICAL SPECS -->
<section class="editor-card">
<h2>07. Thông số kỹ thuật</h2>
<p class="card-help">Tạo nhiều nhóm thông số và thêm các dòng tên / giá trị bên trong từng nhóm.</p>
<div id="groups-container">
<?php foreach ($groups as $i => $group): ?>
    <div class="item-box group-item">
        <input type="hidden" name="group_id[]" value="<?= (int)$group['MaNhom'] ?>">
        <div class="item-heading"><h3>Nhóm thông số <?= $i + 1 ?></h3><button type="button" class="remove-button" onclick="removeItem(this)">Xóa nhóm</button></div>
        <div class="field"><label>Tên nhóm</label><input type="text" name="group_name[]" value="<?= editEscape($group['TenNhom']) ?>" required></div>
        <div class="spec-list">
            <?php foreach ($group['items'] as $item): ?>
                <div class="spec-row">
                    <input type="text" name="spec_name[<?= $i ?>][]" value="<?= editEscape($item['TenThongSo']) ?>" placeholder="Tên thông số">
                    <input type="text" name="spec_value[<?= $i ?>][]" value="<?= editEscape($item['GiaTri']) ?>" placeholder="Giá trị">
                    <button type="button" class="remove-button" onclick="removeItem(this)">Xóa</button>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="add-button" onclick="addSpec(this)">Thêm thông số</button>
    </div>
<?php endforeach; ?>
</div>
<button type="button" class="add-button" onclick="addGroup()"><i class="fa-solid fa-plus"></i> Thêm nhóm thông số</button>
</section>

<button type="submit" class="save-button"><i class="fa-solid fa-floppy-disk"></i> LƯU TẤT CẢ THAY ĐỔI</button>
</form>
</main>

<script>
function removeItem(button) {
    const item = button.closest('.item-box, .spec-row');
    if (!item) return;
    if (confirm('Bạn có chắc muốn xóa mục này?')) {
        item.remove();
        reindexGroups();
    }
}

function addColor() {
    document.getElementById('colors-container').insertAdjacentHTML('beforeend', `
    <div class="item-box color-item">
        <input type="hidden" name="color_id[]" value="0">
        <div class="item-heading"><h3>Màu mới</h3><button type="button" class="remove-button" onclick="removeItem(this)">Xóa màu</button></div>
        <div class="two-columns">
            <div class="field"><label>Tên màu</label><input type="text" name="color_name[]" placeholder="Tên màu"></div>
            <div class="field"><label>Mã màu HEX</label><input type="color" name="color_hex[]" value="#FFFFFF"></div>
        </div>
        <div class="field"><label>Ảnh màu</label><input type="file" name="color_image[]" accept="image/jpeg,image/png,image/webp"></div>
    </div>`);
}

function addGalleryImage() {
    document.getElementById('gallery-container').insertAdjacentHTML('beforeend', `
    <div class="item-box gallery-item">
        <input type="hidden" name="image_id[]" value="0">
        <div class="item-heading"><h3>Ảnh carousel mới</h3><button type="button" class="remove-button" onclick="removeItem(this)">Xóa ảnh</button></div>
        <div class="two-columns">
            <div class="field"><label>Nhóm ảnh / carousel</label><select name="image_group[]"><option value="exterior">Ngoại thất (exterior)</option><option value="interior">Nội thất (interior)</option></select></div>
            <div class="field"><label>Chú thích ảnh</label><input type="text" name="image_caption[]" placeholder="Chú thích ảnh"></div>
        </div>
        <div class="field"><label>Chọn ảnh</label><input type="file" name="image_file[]" accept="image/jpeg,image/png,image/webp" required></div>
    </div>`);
}

function addSection() {
    document.getElementById('sections-container').insertAdjacentHTML('beforeend', `
    <div class="item-box section-item">
        <input type="hidden" name="section_id[]" value="0">
        <div class="item-heading"><h3>Section mới</h3><button type="button" class="remove-button" onclick="removeItem(this)">Xóa section</button></div>
        <div class="field"><label>Section key</label><input type="text" name="section_key[]" placeholder="Ví dụ: design, features"></div>
        <div class="field"><label>Tiêu đề nhỏ</label><input type="text" name="section_small_title[]"></div>
        <div class="field"><label>Tiêu đề chính</label><input type="text" name="section_title[]"></div>
        <div class="field"><label>Tiêu đề phụ</label><input type="text" name="section_subtitle[]"></div>
        <div class="field"><label>Mô tả</label><textarea name="section_description[]"></textarea></div>
        <div class="two-columns">
            <div class="field"><label>Kiểu hiển thị</label><select name="section_layout[]"><option value="default">Mặc định</option><option value="wide">Ảnh rộng</option><option value="split">Ảnh và nội dung</option><option value="gallery">Thư viện ảnh</option><option value="cards">Các thẻ hình ảnh</option></select></div>
            <div class="field"><label>Thứ tự</label><input type="number" name="section_order[]" value="0"></div>
        </div>
        <div class="field"><label>Ảnh section</label><input type="file" name="section_image[]" accept="image/jpeg,image/png,image/webp"></div>
        <div class="field"><label>Trạng thái</label><select name="section_status[]"><option value="1">Hiển thị</option><option value="0">Ẩn</option></select></div>
    </div>`);
}

function addGroup() {
    document.getElementById('groups-container').insertAdjacentHTML('beforeend', `
    <div class="item-box group-item">
        <input type="hidden" name="group_id[]" value="0">
        <div class="item-heading"><h3>Nhóm thông số mới</h3><button type="button" class="remove-button" onclick="removeItem(this)">Xóa nhóm</button></div>
        <div class="field"><label>Tên nhóm</label><input type="text" name="group_name[]" required></div>
        <div class="spec-list"></div>
        <button type="button" class="add-button" onclick="addSpec(this)">Thêm thông số</button>
    </div>`);
    reindexGroups();
}

function reindexGroups() {
    document.querySelectorAll('.group-item').forEach((group, index) => {
        group.dataset.groupIndex = index;
        group.querySelectorAll('.spec-row').forEach(row => {
            const nameInput = row.querySelector('input[placeholder="Tên thông số"]');
            const valueInput = row.querySelector('input[placeholder="Giá trị"]');
            if (nameInput) nameInput.name = `spec_name[${index}][]`;
            if (valueInput) valueInput.name = `spec_value[${index}][]`;
        });
    });
}

function addSpec(button) {
    const group = button.closest('.group-item');
    const index = Number(group.dataset.groupIndex);
    group.querySelector('.spec-list').insertAdjacentHTML('beforeend', `
    <div class="spec-row">
        <input type="text" name="spec_name[${index}][]" placeholder="Tên thông số">
        <input type="text" name="spec_value[${index}][]" placeholder="Giá trị">
        <button type="button" class="remove-button" onclick="removeItem(this)">Xóa</button>
    </div>`);
}
reindexGroups();
</script>
</body>
</html>
