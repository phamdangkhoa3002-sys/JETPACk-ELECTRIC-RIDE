<?php
require_once __DIR__ . '/function/function.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("SELECT * FROM phukien WHERE MaPK = :id AND TrangThai = 1 LIMIT 1");
$stmt->execute([':id' => $id]);
$accessory = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$accessory) {
    http_response_code(404);
    include __DIR__ . '/includes/header.php';
    echo '<div style="max-width:900px;margin:70px auto;padding:30px;text-align:center"><h2>Không tìm thấy phụ kiện</h2><p>Sản phẩm có thể đã bị ẩn hoặc không còn tồn tại.</p><a href="accessory.php">Quay lại phụ kiện</a></div>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$imageStmt = $conn->prepare("SELECT HinhAnh, MoTaHinh FROM phukien_hinhanh WHERE MaPK = :id ORDER BY ThuTu ASC, MaHinh ASC");
$imageStmt->execute([':id' => $id]);
$extraImages = $imageStmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/includes/header.php';
?>

<style>
.accessory-detail-page{background:#F5FAFC;padding:35px 0 70px;min-height:70vh}
.accessory-detail-container{width:min(1180px,93%);margin:auto}
.accessory-breadcrumb{color:#81909A;font-size:13px;margin-bottom:20px}
.accessory-breadcrumb a{color:#00AFC8;text-decoration:none}
.accessory-product-box,.accessory-description-box{background:#fff;border:1px solid #E8EFF3;border-radius:12px;padding:25px}
.accessory-product-layout{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.05fr);gap:35px}
.accessory-main-image{width:100%;height:430px;background:#F1F6F8;border-radius:9px;overflow:hidden;display:flex;align-items:center;justify-content:center}
.accessory-main-image img{width:100%;height:100%;object-fit:contain}
.accessory-main-image .no-image{color:#9AAAB4;font-size:55px}
.accessory-thumbnails{display:flex;gap:10px;overflow-x:auto;padding:13px 2px 3px}
.accessory-thumb{width:76px;height:76px;flex:0 0 76px;border:2px solid transparent;border-radius:7px;background:#F1F6F8;padding:3px;cursor:pointer;overflow:hidden}
.accessory-thumb.active,.accessory-thumb:hover{border-color:#14CFE3}
.accessory-thumb img{width:100%;height:100%;object-fit:cover}
.accessory-product-category{color:#00AFC8;font-size:12px;font-weight:800;letter-spacing:1px;text-transform:uppercase}
.accessory-product-info h1{color:#172B3A;font-size:clamp(23px,3vw,32px);font-weight:800;line-height:1.35;margin:10px 0 15px}
.accessory-short-description{color:#687782;line-height:1.7;margin-bottom:22px}
.accessory-price-panel{background:#F0FCFE;border-radius:8px;padding:20px;margin-bottom:23px}
.accessory-current-price{color:#00AFC8;font-size:clamp(25px,3vw,34px);font-weight:800}
.accessory-old-price{color:#98A5AD;font-size:15px;text-decoration:line-through;margin-left:10px}
.accessory-info-row{display:grid;grid-template-columns:125px 1fr;gap:12px;padding:12px 0;border-bottom:1px solid #EDF1F3;font-size:14px}
.accessory-info-row:last-of-type{border-bottom:0}
.accessory-info-label{color:#87949C}
.accessory-info-value{color:#263C49;font-weight:600}
.accessory-stock-low{color:#D97706}
.accessory-action-row{display:flex;flex-wrap:wrap;gap:12px;margin-top:25px}
.accessory-action-row a{display:inline-flex;align-items:center;justify-content:center;gap:8px;border-radius:7px;padding:12px 20px;text-decoration:none;font-weight:700;font-size:14px}
.accessory-back-button{background:#14E5F9;color:#102B35}
.accessory-back-button:hover{background:#00C8DE;color:#102B35}
.accessory-contact-button{background:#fff;border:1px solid #DCE7EC;color:#40515C}
.accessory-contact-button:hover{border-color:#14CFE3;color:#00AFC8}
.accessory-purchase-note{color:#7A8992;font-size:13px;margin-top:18px;line-height:1.7}
.accessory-description-box{margin-top:22px}
.accessory-description-box h2{color:#172B3A;font-size:21px;font-weight:800;padding-bottom:15px;border-bottom:1px solid #EDF1F3;margin-bottom:18px}
.accessory-full-description{color:#586A75;line-height:1.9;white-space:pre-line}
@media(max-width:800px){.accessory-product-layout{grid-template-columns:1fr;gap:25px}.accessory-main-image{height:340px}}
@media(max-width:520px){.accessory-product-box,.accessory-description-box{padding:16px}.accessory-main-image{height:270px}.accessory-info-row{grid-template-columns:105px 1fr}}
</style>

<main class="accessory-detail-page">
 <div class="accessory-detail-container">
  <div class="accessory-breadcrumb">
   <a href="index.php">Trang chủ</a> / <a href="accessory.php">Phụ kiện xe</a> / <?= escapeHTML($accessory['TenPK']) ?>
  </div>

  <section class="accessory-product-box">
   <div class="accessory-product-layout">
    <div class="accessory-gallery">
     <div class="accessory-main-image">
      <?php if (!empty($accessory['HinhAnh'])): ?>
       <img id="mainAccessoryImage" src="<?= escapeHTML($accessory['HinhAnh']) ?>" alt="<?= escapeHTML($accessory['TenPK']) ?>">
      <?php else: ?>
       <i class="fa-regular fa-image no-image"></i>
      <?php endif; ?>
     </div>

     <?php if (!empty($accessory['HinhAnh']) || count($extraImages) > 0): ?>
      <div class="accessory-thumbnails">
       <?php if (!empty($accessory['HinhAnh'])): ?>
        <button type="button" class="accessory-thumb active" onclick="changeAccessoryImage(this)">
         <img src="<?= escapeHTML($accessory['HinhAnh']) ?>" alt="Ảnh chính">
        </button>
       <?php endif; ?>
       <?php foreach ($extraImages as $image): ?>
        <button type="button" class="accessory-thumb" onclick="changeAccessoryImage(this)">
         <img src="<?= escapeHTML($image['HinhAnh']) ?>" alt="<?= escapeHTML($image['MoTaHinh']) ?>">
        </button>
       <?php endforeach; ?>
      </div>
     <?php endif; ?>
    </div>

    <div class="accessory-product-info">
     <div class="accessory-product-category"><?= escapeHTML($accessory['DanhMuc']) ?></div>
     <h1><?= escapeHTML($accessory['TenPK']) ?></h1>

     <?php if (!empty($accessory['MoTaNgan'])): ?>
      <p class="accessory-short-description"><?= nl2br(escapeHTML($accessory['MoTaNgan'])) ?></p>
     <?php endif; ?>

     <div class="accessory-price-panel">
      <span class="accessory-current-price"><?= formatPrice($accessory['Gia']) ?></span>
      <?php if (!empty($accessory['GiaCu']) && $accessory['GiaCu'] > $accessory['Gia']): ?>
       <span class="accessory-old-price"><?= formatPrice($accessory['GiaCu']) ?></span>
      <?php endif; ?>
     </div>

     <div class="accessory-info-row">
      <span class="accessory-info-label">Thương hiệu</span>
      <span class="accessory-info-value"><?= !empty($accessory['ThuongHieu']) ? escapeHTML($accessory['ThuongHieu']) : 'Đang cập nhật' ?></span>
     </div>
     <div class="accessory-info-row">
      <span class="accessory-info-label">Danh mục</span>
      <span class="accessory-info-value"><?= escapeHTML($accessory['DanhMuc']) ?></span>
     </div>
     <div class="accessory-info-row">
      <span class="accessory-info-label">Tình trạng</span>
      <span class="accessory-info-value">
       <?php if ((int)$accessory['SoLuong'] > 0): ?>Còn hàng<?php else: ?><span class="accessory-stock-low">Tạm hết hàng</span><?php endif; ?>
      </span>
     </div>
     <div class="accessory-info-row">
      <span class="accessory-info-label">Số lượng</span>
      <span class="accessory-info-value"><?= number_format((int)$accessory['SoLuong']) ?> sản phẩm</span>
     </div>

     <div class="accessory-action-row">
      <a href="accessory.php" class="accessory-back-button"><i class="fa-solid fa-arrow-left"></i> Xem phụ kiện khác</a>
      <a href="lienhe.php" class="accessory-contact-button"><i class="fa-regular fa-comment-dots"></i> Liên hệ cửa hàng</a>
     </div>
     <p class="accessory-purchase-note">Khách hàng vui lòng liên hệ cửa hàng để được tư vấn về sản phẩm, tình trạng hàng và hướng dẫn đặt mua.</p>
    </div>
   </div>
  </section>

  <section class="accessory-description-box">
   <h2>Thông tin sản phẩm</h2>
   <div class="accessory-full-description">
    <?php if (!empty($accessory['MoTa'])): ?>
     <?= nl2br(escapeHTML($accessory['MoTa'])) ?>
    <?php else: ?>
     Thông tin chi tiết của sản phẩm đang được cập nhật.
    <?php endif; ?>
   </div>
  </section>
 </div>
</main>

<script>
function changeAccessoryImage(button) {
    const thumbnailImage = button.querySelector('img');
    const mainImage = document.getElementById('mainAccessoryImage');
    if (!thumbnailImage || !mainImage) return;
    mainImage.src = thumbnailImage.src;
    document.querySelectorAll('.accessory-thumb').forEach(function(item) {
        item.classList.remove('active');
    });
    button.classList.add('active');
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
