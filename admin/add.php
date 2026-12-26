
<?php
require_once __DIR__ . '/../security.php';
jetpack_require_admin();

require_once __DIR__ . '/../function/function.php';

function addEscape($value) {
    return jetpack_safe_output($value);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Thêm sản phẩm | JETPACK ELECTRIC RIDE</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:Arial,sans-serif;background:#F5FAFC;color:#172B3A}
.page-header{background:#172B3A;color:#fff;padding:22px 4%;display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap}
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
.cancel-button{display:inline-block;background:#687782;color:white;text-decoration:none;padding:12px 17px;border-radius:7px;font-weight:bold}
.image-note{font-size:12px;color:#687782;margin-top:6px;line-height:1.5}
.spec-row{display:grid;grid-template-columns:1fr 1fr auto;gap:8px;margin-bottom:9px}
.spec-row input{min-width:0;padding:10px;border:1px solid #DCE5EA;border-radius:6px}
.form-actions{display:flex;gap:12px;align-items:center;flex-wrap:wrap}
@media(max-width:650px){
    .two-columns,.spec-row{grid-template-columns:1fr}
    .page-header{align-items:flex-start;flex-direction:column}
    .editor-layout{padding:20px 12px}
    .editor-card{padding:17px}
}
</style>
</head>
<body>

<header class="page-header">
    <h1><i class="fa-solid fa-circle-plus"></i> THÊM SẢN PHẨM MỚI</h1>
    <a href="edit.php"><i class="fa-solid fa-arrow-left"></i> Quay lại danh sách sản phẩm</a>
</header>

<main class="editor-layout">

<form action="addfunction.php" method="POST" enctype="multipart/form-data">

    <?= jetpack_csrf_field() ?>

    <section class="editor-card">
        <h2>01. Thông tin sản phẩm</h2>

        <div class="field">
            <label>Tên sản phẩm *</label>
            <input type="text" name="TenSP" required maxlength="255">
        </div>

        <div class="two-columns">
            <div class="field">
                <label>Loại xe *</label>
                <select name="LoaiXe" required>
                    <option value="">-- Chọn loại xe --</option>
                    <?php foreach (['Ô tô điện','Xe máy điện','Xe đạp điện'] as $type): ?>
                        <option value="<?= addEscape($type) ?>"><?= addEscape($type) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label>Hãng xe</label>
                <input type="text" name="HangXe" maxlength="150">
            </div>
        </div>

        <div class="two-columns">
            <div class="field">
                <label>Giá bán (VNĐ) *</label>
                <input type="number" name="Gia" min="0" step="1" value="0" required>
            </div>

            <div class="field">
                <label>Trạng thái sản phẩm</label>
                <select name="TrangThai">
                    <option value="1">Đang hiển thị</option>
                    <option value="0">Đang ẩn</option>
                </select>
            </div>
        </div>

        <div class="field">
            <label>Ảnh đại diện / ảnh chính sản phẩm</label>
            <input type="file" name="HeroImage" accept="image/jpeg,image/png,image/webp">
            <p class="image-note">Chấp nhận JPG, PNG hoặc WEBP, tối đa 5MB.</p>
        </div>
    </section>

    <section class="editor-card">
        <h2>02. Hero section</h2>

        <div class="field">
            <label>Tiêu đề lớn</label>
            <input type="text" name="TieuDeHero" maxlength="255">
        </div>

        <div class="field">
            <label>Mô tả hero</label>
            <textarea name="MoTaHero"></textarea>
        </div>

        <div class="two-columns">
            <div class="field">
                <label>Quãng đường di chuyển</label>
                <input type="text" name="QuangDuong">
            </div>

            <div class="field">
                <label>Công suất tối đa</label>
                <input type="text" name="CongSuatToiDa">
            </div>
        </div>

        <div class="field">
            <label>Bảo hành</label>
            <input type="text" name="BaoHanh">
        </div>
    </section>

    <section class="editor-card">
        <h2>03. Nội dung mô tả bổ sung</h2>
        <p class="card-help">Các trường này tương ứng với MoTa2 đến MoTa7 trong bảng sanpham. Có thể để trống nếu chưa cần sử dụng.</p>

        <?php for ($n = 2; $n <= 7; $n++): ?>
            <div class="field">
                <label>Mô tả <?= $n ?> (MoTa<?= $n ?>)</label>
                <textarea name="MoTa<?= $n ?>" placeholder="Nhập nội dung cho phần mô tả <?= $n ?>..."></textarea>
            </div>
        <?php endfor; ?>
    </section>

    <section class="editor-card">
        <h2>04. Màu sắc sản phẩm</h2>
        <p class="card-help">Thêm tên màu, mã màu HEX và ảnh tương ứng. Mỗi màu sẽ được lưu trong bảng sanpham_mau.</p>

        <div id="colors-container"></div>

        <button type="button" class="add-button" onclick="addColor()">
            <i class="fa-solid fa-plus"></i> Thêm màu
        </button>
    </section>

    <section class="editor-card">
        <h2>05. Ảnh carousel và thư viện ảnh</h2>
        <p class="card-help">Thêm ảnh ngoại thất hoặc nội thất. Mỗi ảnh có thể có chú thích riêng.</p>

        <div id="gallery-container"></div>

        <button type="button" class="add-button" onclick="addGalleryImage()">
            <i class="fa-solid fa-plus"></i> Thêm ảnh carousel
        </button>
    </section>

    <section class="editor-card">
        <h2>06. Các section nội dung</h2>
        <p class="card-help">Tạo các section để hiển thị nội dung riêng trên trang chi tiết sản phẩm. Mỗi section hỗ trợ một ảnh nền/ảnh section.</p>

        <div id="sections-container"></div>

        <button type="button" class="add-button" onclick="addSection()">
            <i class="fa-solid fa-plus"></i> Thêm section
        </button>
    </section>

    <section class="editor-card">
        <h2>07. Thông số kỹ thuật</h2>
        <p class="card-help">Tạo các nhóm thông số, sau đó thêm tên thông số và giá trị cho từng nhóm.</p>

        <div id="groups-container"></div>

        <button type="button" class="add-button" onclick="addGroup()">
            <i class="fa-solid fa-plus"></i> Thêm nhóm thông số
        </button>
    </section>

    <div class="form-actions">
        <button type="submit" class="save-button">
            <i class="fa-solid fa-floppy-disk"></i> TẠO SẢN PHẨM
        </button>

        <a href="edit.php" class="cancel-button">
            <i class="fa-solid fa-xmark"></i> Hủy
        </a>
    </div>

</form>
</main>

<script>
function removeItem(button) {
    const item = button.closest('.item-box, .spec-row');

    if (item && confirm('Bạn có chắc muốn xóa mục này khỏi biểu mẫu?')) {
        item.remove();
        reindexGroups();
    }
}

function addColor() {
    document.getElementById('colors-container').insertAdjacentHTML('beforeend', `
    <div class="item-box color-item">
        <div class="item-heading">
            <h3>Màu sản phẩm mới</h3>
            <button type="button" class="remove-button" onclick="removeItem(this)">Xóa màu</button>
        </div>

        <div class="two-columns">
            <div class="field">
                <label>Tên màu</label>
                <input type="text" name="color_name[]" placeholder="Ví dụ: Rose Pink">
            </div>

            <div class="field">
                <label>Mã màu HEX</label>
                <input type="color" name="color_hex[]" value="#FFFFFF">
            </div>
        </div>

        <div class="field">
            <label>Ảnh màu / ảnh xe theo màu</label>
            <input type="file" name="color_image[]" accept="image/jpeg,image/png,image/webp">
            <p class="image-note">Tối đa 5MB mỗi ảnh.</p>
        </div>
    </div>`);
}

function addGalleryImage() {
    document.getElementById('gallery-container').insertAdjacentHTML('beforeend', `
    <div class="item-box gallery-item">
        <div class="item-heading">
            <h3>Ảnh carousel mới</h3>
            <button type="button" class="remove-button" onclick="removeItem(this)">Xóa ảnh</button>
        </div>

        <div class="two-columns">
            <div class="field">
                <label>Nhóm ảnh / carousel</label>
                <select name="image_group[]">
                    <option value="exterior">Ngoại thất (exterior)</option>
                    <option value="interior">Nội thất (interior)</option>
                </select>
            </div>

            <div class="field">
                <label>Chú thích ảnh</label>
                <input type="text" name="image_caption[]" placeholder="Ví dụ: Thiết kế ngoại thất">
            </div>
        </div>

        <div class="field">
            <label>Chọn ảnh *</label>
            <input type="file" name="image_file[]" accept="image/jpeg,image/png,image/webp" required>
        </div>
    </div>`);
}

function addSection() {
    document.getElementById('sections-container').insertAdjacentHTML('beforeend', `
    <div class="item-box section-item">
        <div class="item-heading">
            <h3>Section mới</h3>
            <button type="button" class="remove-button" onclick="removeItem(this)">Xóa section</button>
        </div>

        <div class="field">
            <label>Section key</label>
            <input type="text" name="section_key[]" placeholder="Ví dụ: design, features">
        </div>

        <div class="field">
            <label>Tiêu đề nhỏ</label>
            <input type="text" name="section_small_title[]">
        </div>

        <div class="field">
            <label>Tiêu đề chính</label>
            <input type="text" name="section_title[]">
        </div>

        <div class="field">
            <label>Tiêu đề phụ</label>
            <input type="text" name="section_subtitle[]">
        </div>

        <div class="field">
            <label>Mô tả</label>
            <textarea name="section_description[]"></textarea>
        </div>

        <div class="two-columns">
            <div class="field">
                <label>Kiểu hiển thị</label>
                <select name="section_layout[]">
                    <option value="default">Mặc định</option>
                    <option value="wide">Ảnh rộng</option>
                    <option value="split">Ảnh và nội dung</option>
                    <option value="gallery">Thư viện ảnh</option>
                    <option value="cards">Các thẻ hình ảnh</option>
                </select>
            </div>

            <div class="field">
                <label>Thứ tự hiển thị</label>
                <input type="number" name="section_order[]" value="0">
            </div>
        </div>

        <div class="field">
            <label>Ảnh section / ảnh nền</label>
            <input type="file" name="section_image[]" accept="image/jpeg,image/png,image/webp">
        </div>

        <div class="field">
            <label>Trạng thái</label>
            <select name="section_status[]">
                <option value="1">Hiển thị</option>
                <option value="0">Ẩn</option>
            </select>
        </div>
    </div>`);
}

function addGroup() {
    const container = document.getElementById('groups-container');

    container.insertAdjacentHTML('beforeend', `
    <div class="item-box group-item">
        <div class="item-heading">
            <h3>Nhóm thông số mới</h3>
            <button type="button" class="remove-button" onclick="removeItem(this)">Xóa nhóm</button>
        </div>

        <div class="field">
            <label>Tên nhóm</label>
            <input type="text" name="group_name[]" placeholder="Ví dụ: Động cơ và vận hành">
        </div>

        <div class="spec-list"></div>

        <button type="button" class="add-button" onclick="addSpec(this)">
            <i class="fa-solid fa-plus"></i> Thêm thông số
        </button>
    </div>`);

    reindexGroups();
}

function reindexGroups() {
    document.querySelectorAll('.group-item').forEach((group, index) => {
        group.dataset.groupIndex = index;

        group.querySelectorAll('.spec-row').forEach(row => {
            const nameInput = row.querySelector('.spec-name');
            const valueInput = row.querySelector('.spec-value');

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
        <input class="spec-name" type="text" name="spec_name[${index}][]" placeholder="Tên thông số">
        <input class="spec-value" type="text" name="spec_value[${index}][]" placeholder="Giá trị">
        <button type="button" class="remove-button" onclick="removeItem(this)">Xóa</button>
    </div>`);
}
</script>

</body>
</html>
