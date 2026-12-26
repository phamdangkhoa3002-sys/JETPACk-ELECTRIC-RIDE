<?php
require_once __DIR__ . '/function/function.php';

$category = trim($_GET['category'] ?? '');

if ($category !== '') {
    $stmt = $conn->prepare("SELECT * FROM phukien WHERE TrangThai = 1 AND DanhMuc = :category ORDER BY MaPK DESC");
    $stmt->execute([':category' => $category]);
} else {
    $stmt = $conn->query("SELECT * FROM phukien WHERE TrangThai = 1 ORDER BY MaPK DESC");
}
$accessories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categoryStmt = $conn->query("SELECT DISTINCT DanhMuc FROM phukien WHERE TrangThai = 1 AND DanhMuc IS NOT NULL AND DanhMuc <> '' ORDER BY DanhMuc");
$categories = $categoryStmt->fetchAll(PDO::FETCH_COLUMN);

include __DIR__ . '/includes/header.php';
?>

<style>
.accessory-page{background:#F5FAFC;min-height:70vh;padding:55px 0 75px}
.accessory-container{width:min(1200px,92%);margin:auto}
.accessory-heading{margin-bottom:28px}
.accessory-heading span{color:#00B8D4;font-size:12px;font-weight:800;letter-spacing:2px}
.accessory-heading h1{color:#172B3A;font-size:clamp(28px,4vw,42px);font-weight:800;margin:8px 0}
.accessory-heading p{color:#687782}
.accessory-filter{display:flex;flex-wrap:wrap;gap:10px;margin:25px 0 30px}
.accessory-filter a{color:#40515C;background:#fff;border:1px solid #E1EAF0;border-radius:30px;padding:9px 17px;text-decoration:none;font-size:14px;font-weight:600}
.accessory-filter a:hover,.accessory-filter a.active{color:#102B35;background:#DDFBFF;border-color:#14E5F9}
.accessory-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:20px}
.accessory-card{background:#fff;border:1px solid #E8EFF3;border-radius:13px;overflow:hidden;text-decoration:none;color:inherit;transition:.2s}
.accessory-card:hover{transform:translateY(-5px);box-shadow:0 12px 28px #172b3a1a;color:inherit}
.accessory-card-image{height:220px;background:#F0F5F7;display:flex;align-items:center;justify-content:center;overflow:hidden}
.accessory-card-image img{width:100%;height:100%;object-fit:cover}
.accessory-no-image{color:#9AAAB4;font-size:42px}
.accessory-card-info{padding:16px}
.accessory-card-info h3{color:#172B3A;font-size:16px;font-weight:700;line-height:1.45;min-height:46px;margin:0 0 9px}
.accessory-card-category{color:#7A8A94;font-size:12px;margin-bottom:10px}
.accessory-card-price{color:#00AFC8;font-size:18px;font-weight:800}
.accessory-card-old-price{color:#9AA5AC;font-size:12px;text-decoration:line-through;margin-left:6px}
.accessory-card-button{display:block;text-align:center;background:#14E5F9;color:#102B35;border-radius:7px;padding:10px;margin-top:14px;font-size:13px;font-weight:800}
.accessory-empty{background:#fff;border:1px dashed #C9D8DF;border-radius:12px;padding:45px 20px;text-align:center;color:#687782}
@media(max-width:992px){.accessory-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:700px){.accessory-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.accessory-card-image{height:165px}.accessory-card-info{padding:12px}.accessory-card-info h3{font-size:14px}.accessory-card-price{font-size:16px}}
@media(max-width:380px){.accessory-grid{grid-template-columns:1fr}}
</style>

<main class="accessory-page">
 <div class="accessory-container">
  <div class="accessory-heading">
   <span>JETPACK ELECTRIC RIDE</span>
   <h1>Phụ kiện xe điện</h1>
   <p>Khám phá các phụ kiện giúp hành trình của bạn tiện lợi và an toàn hơn.</p>
  </div>

  <div class="accessory-filter">
   <a href="accessory.php" class="<?= $category === '' ? 'active' : '' ?>">Tất cả phụ kiện</a>
   <?php foreach ($categories as $itemCategory): ?>
    <a href="accessory.php?category=<?= urlencode($itemCategory) ?>" class="<?= $category === $itemCategory ? 'active' : '' ?>">
     <?= escapeHTML($itemCategory) ?>
    </a>
   <?php endforeach; ?>
  </div>

  <?php if (count($accessories) > 0): ?>
   <div class="accessory-grid">
    <?php foreach ($accessories as $item): ?>
     <a class="accessory-card" href="accessorydetail.php?id=<?= (int)$item['MaPK'] ?>">
      <div class="accessory-card-image">
       <?php if (!empty($item['HinhAnh'])): ?>
        <img src="<?= escapeHTML($item['HinhAnh']) ?>" alt="<?= escapeHTML($item['TenPK']) ?>">
       <?php else: ?>
        <i class="fa-regular fa-image accessory-no-image"></i>
       <?php endif; ?>
      </div>
      <div class="accessory-card-info">
       <div class="accessory-card-category"><?= escapeHTML($item['DanhMuc']) ?></div>
       <h3><?= escapeHTML($item['TenPK']) ?></h3>
       <div>
        <span class="accessory-card-price"><?= formatPrice($item['Gia']) ?></span>
        <?php if (!empty($item['GiaCu']) && $item['GiaCu'] > $item['Gia']): ?>
         <span class="accessory-card-old-price"><?= formatPrice($item['GiaCu']) ?></span>
        <?php endif; ?>
       </div>
       <span class="accessory-card-button">Xem chi tiết</span>
      </div>
     </a>
    <?php endforeach; ?>
   </div>
  <?php else: ?>
   <div class="accessory-empty">
    <i class="fa-solid fa-box-open fa-2x mb-3"></i>
    <h3>Chưa có phụ kiện</h3>
    <p>Danh mục này hiện chưa có sản phẩm. Vui lòng quay lại sau.</p>
   </div>
  <?php endif; ?>
 </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
