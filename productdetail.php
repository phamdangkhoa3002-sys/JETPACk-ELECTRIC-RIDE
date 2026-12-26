<?php
require_once __DIR__ . '/function/function.php';

/* =========================================================
   PRODUCT DETAIL
   Dynamic content from sanpham, sanpham_mau,
   sanpham_hinhanh, sanpham_section and technical spec tables.
========================================================= */

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    http_response_code(404);
    die("Sản phẩm không hợp lệ.");
}

/* PRODUCT */
$stmt = $conn->prepare(
    "SELECT * FROM sanpham WHERE MaSP = :id AND TrangThai = 1 LIMIT 1"
);
$stmt->execute([':id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    http_response_code(404);
    die("Không tìm thấy sản phẩm hoặc sản phẩm hiện không được hiển thị.");
}

/* COLORS */
$stmt = $conn->prepare(
    "SELECT * FROM sanpham_mau WHERE MaSP = :id ORDER BY MaMau ASC"
);
$stmt->execute([':id' => $id]);
$colors = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* GALLERY */
$stmt = $conn->prepare(
    "SELECT * FROM sanpham_hinhanh
     WHERE MaSP = :id
     ORDER BY MaHinh ASC"
);
$stmt->execute([':id' => $id]);
$allImages = $stmt->fetchAll(PDO::FETCH_ASSOC);

$exteriorImages = [];
$interiorImages = [];

foreach ($allImages as $image) {
    $group = strtolower(trim($image['NhomAnh'] ?? ''));

    if ($group === 'exterior') {
        $exteriorImages[] = $image;
    } elseif ($group === 'interior') {
        $interiorImages[] = $image;
    }
}

/* DYNAMIC CONTENT SECTIONS */
$stmt = $conn->prepare(
    "SELECT * FROM sanpham_section
     WHERE MaSP = :id
     ORDER BY ThuTu ASC, MaSection ASC"
);
$stmt->execute([':id' => $id]);
$sections = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Hide disabled sections if TrangThai is available */
$sections = array_values(array_filter($sections, function ($section) {
    return !array_key_exists('TrangThai', $section)
        || $section['TrangThai'] === null
        || (int)$section['TrangThai'] === 1;
}));

/* DYNAMIC TECHNICAL SPECIFICATIONS */
$stmt = $conn->prepare(
    "SELECT
        n.MaNhom,
        n.TenNhom,
        n.SoThuTu AS ThuTuNhom,
        t.MaThongSo,
        t.TenThongSo,
        t.GiaTri,
        t.SoThuTu AS ThuTuThongSo
     FROM sanpham_nhomthongso n
     LEFT JOIN sanpham_thongso t ON t.MaNhom = n.MaNhom
     WHERE n.MaSP = :id
     ORDER BY n.SoThuTu ASC, n.MaNhom ASC,
              t.SoThuTu ASC, t.MaThongSo ASC"
);
$stmt->execute([':id' => $id]);
$specRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$specGroups = [];
foreach ($specRows as $row) {
    $groupId = $row['MaNhom'];

    if (!isset($specGroups[$groupId])) {
        $specGroups[$groupId] = [
            'name' => $row['TenNhom'],
            'items' => []
        ];
    }

    if (!empty($row['TenThongSo']) || !empty($row['GiaTri'])) {
        $specGroups[$groupId]['items'][] = [
            'name' => $row['TenThongSo'],
            'value' => $row['GiaTri']
        ];
    }
}

/* OUTPUT HELPERS */
function pdText($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function pdImage($value)
{
    $value = trim((string)($value ?? ''));

    if ($value === '') {
        return pdFallbackImage();
    }

    // Allow remote image URLs if the database intentionally stores one.
    if (preg_match('~^https?://~i', $value)) {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    // Normalize paths saved from pages inside /admin.
    $value = str_replace('\\', '/', $value);
    $value = preg_replace('~^(\./)+~', '', $value);

    while (strpos($value, '../') === 0) {
        $value = substr($value, 3);
    }

    // Convert an absolute Windows path to a project-relative image path.
    $assetPosition = stripos($value, 'assets/');
    if ($assetPosition !== false) {
        $value = substr($value, $assetPosition);
    }

    $value = ltrim($value, '/');

    $candidates = [$value];

    // If only a filename was saved, check common product image folders.
    if (strpos($value, '/') === false) {
        $candidates[] = 'assets/images/products/' . $value;
        $candidates[] = 'assets/images/' . $value;
    }

    foreach ($candidates as $candidate) {
        if (is_file(__DIR__ . '/' . $candidate)) {
            return htmlspecialchars($candidate, ENT_QUOTES, 'UTF-8');
        }
    }

    // Keep the normalized stored path as a final attempt.
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function pdFallbackImage()
{
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="700" viewBox="0 0 1200 700"><rect width="1200" height="700" fill="#edf5f7"/><g fill="none" stroke="#9bb8c0" stroke-width="8" opacity=".8"><rect x="455" y="235" width="290" height="190" rx="18"/><circle cx="535" cy="300" r="28"/><path d="M475 395l95-85 65 55 45-38 55 68"/></g><text x="600" y="490" text-anchor="middle" font-family="Arial,sans-serif" font-size="30" fill="#607780">IMAGE NOT AVAILABLE</text></svg>';
    return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($svg);
}

function pdValue($value, $fallback = '')
{
    $value = trim((string)($value ?? ''));
    return $value !== '' ? $value : $fallback;
}

function pdPrice($price)
{
    if ($price === null || $price === '' || !is_numeric($price)) {
        return 'Liên hệ';
    }

    return number_format((float)$price, 0, ',', '.') . ' VNĐ';
}

function pdIsCar($product)
{
    $type = mb_strtolower((string)($product['LoaiXe'] ?? ''), 'UTF-8');
    return (strpos($type, 'ô tô') !== false || strpos($type, 'oto') !== false);
}

$productName = pdValue($product['TenSP'] ?? '', 'Sản phẩm');
$brand = pdValue($product['HangXe'] ?? '', 'JETPACK ELECTRIC RIDE');
$heroTitle = pdValue($product['TieuDeHero'] ?? '', $productName);
$heroDescription = pdValue(
    $product['MoTaHero'] ?? '',
    'Khám phá thiết kế, công nghệ và trải nghiệm di chuyển cùng ' . $productName . '.'
);
$vehicleLabel = pdValue($product['LoaiXe'] ?? '', 'Phương tiện điện');
$heroImage = pdImage($product['HinhAnh'] ?? '');
$priceText = pdPrice($product['Gia'] ?? null);
$isCar = pdIsCar($product);

$descriptionFields = [
    ['value' => $product['MoTa2'] ?? '', 'tag' => 'YOUR STYLE, YOUR CHOICE'],
    ['value' => $product['MoTa3'] ?? '', 'tag' => 'DESIGN & EXPERIENCE'],
    ['value' => $product['MoTa4'] ?? '', 'tag' => 'DESIGNED FOR YOU'],
    ['value' => $product['MoTa5'] ?? '', 'tag' => 'PERFORMANCE'],
    ['value' => $product['MoTa6'] ?? '', 'tag' => 'DETAILS THAT MATTER'],
    ['value' => $product['MoTa7'] ?? '', 'tag' => 'COMFORT & CONVENIENCE']
];

require_once __DIR__ . '/includes/header.php';
?>



<style>
/* Product detail improvements. Existing product-detail classes are retained
   so the page continues to work with the project's current style.css. */
.pd-dynamic-page { overflow: hidden; color: #172B3A; background: #fff; }
.pd-dynamic-page img { max-width: 100%; }
.pd-dynamic-page .product-hero { position: relative; min-height: 610px; overflow: hidden; background: #08131a; }
.pd-dynamic-page .product-hero-image { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
.pd-dynamic-page .product-hero-overlay { position: absolute; inset: 0; background: linear-gradient(90deg,rgba(5,13,18,.96) 0%,rgba(5,13,18,.82) 35%,rgba(5,13,18,.20) 78%,rgba(5,13,18,.08) 100%); }
.pd-dynamic-page .product-hero-content { position: relative; z-index: 2; width: min(1180px,calc(100% - 44px)); margin: auto; padding: 120px 0 100px; color: #fff; }
.pd-dynamic-page .product-hero-tag,.pd-dynamic-page .section-tag { color: #00B8D4; font-size: 11px; font-weight: 850; letter-spacing: 2px; text-transform: uppercase; }
.pd-dynamic-page .product-hero-content h1 { margin: 18px 0 12px; color: #fff; font-size: clamp(42px,6vw,72px); line-height: 1; font-weight: 900; letter-spacing: -2px; }
.pd-dynamic-page .product-hero-content h2 { max-width: 650px; margin: 0 0 22px; color: rgba(255,255,255,.88); font-size: clamp(20px,3vw,30px); font-weight: 600; }
.pd-dynamic-page .product-hero-price { color: rgba(255,255,255,.7); font-size: 14px; }
.pd-dynamic-page .product-hero-price strong { color: #14E5F9; font-size: 23px; }
.pd-dynamic-page .product-hero-description { max-width: 580px; color: rgba(255,255,255,.72); font-size: 14px; line-height: 1.9; }
.pd-dynamic-page .product-test-button { display: inline-flex; align-items: center; gap: 12px; margin-top: 20px; padding: 15px 23px; border: 1px solid #14E5F9; background: #14E5F9; color: #08212B; font-size: 11px; font-weight: 900; letter-spacing: .8px; text-decoration: none; transition: .25s; }
.pd-dynamic-page .product-test-button:hover { border-color: #fff; background: #fff; color: #08212B; transform: translateY(-3px); }
.pd-dynamic-page .product-detail-container { width: min(1180px,calc(100% - 44px)); margin: auto; }
.pd-dynamic-page .product-spec-section { padding: 90px 0; background: #F5FAFC; }
.pd-dynamic-page .product-spec-section .product-detail-container { display: grid; grid-template-columns: 1fr 1fr; gap: 55px; align-items: center; }
.pd-dynamic-page .product-spec-content h2 { margin: 15px 0 30px; color: #172B3A; font-size: clamp(30px,4vw,46px); line-height: 1.1; font-weight: 900; letter-spacing: -1.5px; }
.pd-dynamic-page .product-spec-content h2 span { color: #00B8D4; }
.pd-dynamic-page .product-spec-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.pd-dynamic-page .product-spec-item { min-height: 112px; padding: 20px; border: 1px solid #E2ECEF; background: #fff; }
.pd-dynamic-page .product-spec-item h3 { margin: 0 0 9px; color: #009FB8; font-size: 20px; font-weight: 900; overflow-wrap: anywhere; }
.pd-dynamic-page .product-spec-item span { color: #687782; font-size: 11px; }
.pd-dynamic-page .product-spec-image { min-height: 390px; }
.pd-dynamic-page .product-spec-image img { width: 100%; height: 390px; object-fit: cover; }
.pd-dynamic-page .product-desc-heading { width: min(850px,calc(100% - 40px)); margin: 0 auto 38px; text-align: center; }
.pd-dynamic-page .product-desc-heading h2 { margin: 13px 0; color: #172B3A; font-size: clamp(28px,4vw,43px); line-height: 1.12; font-weight: 900; letter-spacing: -1.2px; }
.pd-dynamic-page .product-desc-heading p { color: #687782; font-size: 13px; line-height: 1.8; }
.pd-dynamic-page .product-desc-2,.pd-dynamic-page .product-desc-3,.pd-dynamic-page .product-desc-7 { padding: 90px 0; }
.pd-dynamic-page .product-desc-2 { background: #fff; }
.pd-dynamic-page .color-display { position: relative; width: min(1050px,calc(100% - 50px)); height: clamp(260px,48vw,520px); margin: auto; background: #F3F8FA; }
.pd-dynamic-page .color-display img { width: 100%; height: 100%; object-fit: contain; }
.pd-dynamic-page .color-display h3 { position: absolute; left: 25px; bottom: 20px; margin: 0; color: #172B3A; font-size: 15px; font-weight: 850; }
.pd-dynamic-page .color-selector { display: flex; justify-content: center; gap: 13px; margin-top: 25px; }
.pd-dynamic-page .color-selector-button { width: 28px; height: 28px; padding: 0; border: 3px solid #fff; border-radius: 50%; background: var(--color,#ddd); box-shadow: 0 0 0 1px #cbd7dc; cursor: pointer; }
.pd-dynamic-page .color-selector-button.selected { box-shadow: 0 0 0 2px #00AFC8; }
.pd-dynamic-page .color-name { margin: 12px 0 0; text-align: center; color: #52636c; font-size: 12px; }
.pd-dynamic-page .product-feature-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; width: min(1180px,calc(100% - 44px)); margin: auto; }
.pd-dynamic-page .product-feature-card { position: relative; min-height: 300px; overflow: hidden; background: #eaf1f3; }
.pd-dynamic-page .product-feature-card img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s; }
.pd-dynamic-page .product-feature-card:hover img { transform: scale(1.04); }
.pd-dynamic-page .feature-card-overlay { position: absolute; inset: auto 0 0; padding: 50px 22px 20px; color: #fff; background: linear-gradient(transparent,rgba(4,17,24,.85)); }
.pd-dynamic-page .feature-card-overlay span,.pd-dynamic-page .product-feature-wide-overlay span { color: #14E5F9; font-size: 10px; font-weight: 850; letter-spacing: 1.6px; }
.pd-dynamic-page .feature-card-overlay h3 { margin: 7px 0 0; color: #fff; font-size: 17px; font-weight: 850; }
.pd-dynamic-page .product-dynamic-sections { padding: 20px 0 80px; }
.pd-dynamic-page .pd-section { padding: 70px 0; }
.pd-dynamic-page .pd-section:nth-child(even) { background: #F5FAFC; }
.pd-dynamic-page .pd-section-inner { width: min(1180px,calc(100% - 44px)); margin: auto; }
.pd-dynamic-page .pd-section h2 { margin: 12px 0 14px; color: #172B3A; font-size: clamp(27px,4vw,42px); line-height: 1.1; font-weight: 900; }
.pd-dynamic-page .pd-section p { color: #687782; font-size: 14px; line-height: 1.9; white-space: normal; }
.pd-dynamic-page .pd-section-image { display: block; width: 100%; max-height: 560px; margin-top: 25px; object-fit: cover; }
.pd-dynamic-page .pd-layout-split .pd-section-inner { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center; }
.pd-dynamic-page .pd-layout-split .pd-section-image { margin: 0; }
.pd-dynamic-page .pd-layout-wide .pd-section-image { max-height: 600px; }
.pd-dynamic-page .technical-spec-section { padding: 90px 0; background: #F5FAFC; }
.pd-dynamic-page .technical-spec-container { width: min(1180px,calc(100% - 44px)); margin: auto; }
.pd-dynamic-page .technical-spec-heading { margin-bottom: 35px; text-align: center; }
.pd-dynamic-page .technical-spec-heading h2 { margin: 12px 0; color: #172B3A; font-size: clamp(30px,4vw,44px); font-weight: 900; }
.pd-dynamic-page .technical-spec-heading h2 span { color: #00B8D4; }
.pd-dynamic-page .technical-spec-heading p,.pd-dynamic-page .technical-spec-note { color: #687782; font-size: 12px; line-height: 1.8; }
.pd-dynamic-page .technical-spec-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; }
.pd-dynamic-page .technical-spec-card { padding: 25px; border: 1px solid #E1EAED; background: #fff; }
.pd-dynamic-page .technical-spec-card-heading { display: flex; align-items: center; gap: 13px; padding-bottom: 17px; border-bottom: 1px solid #E6EEF0; }
.pd-dynamic-page .technical-spec-card-heading span { color: #00AFC8; font-size: 12px; font-weight: 900; }
.pd-dynamic-page .technical-spec-card-heading h3 { margin: 0; color: #172B3A; font-size: 16px; font-weight: 900; }
.pd-dynamic-page .technical-spec-row { display: flex; justify-content: space-between; gap: 15px; padding: 14px 0; border-bottom: 1px solid #EDF1F2; font-size: 11px; }
.pd-dynamic-page .technical-spec-row span { color: #687782; }
.pd-dynamic-page .technical-spec-row strong { color: #172B3A; text-align: right; overflow-wrap: anywhere; }
.pd-dynamic-page .technical-spec-note { margin-top: 20px; }
.pd-dynamic-page .product-final-cta { padding: 85px 22px; text-align: center; color: #fff; background: linear-gradient(110deg,#091922,#123846); }
.pd-dynamic-page .product-final-cta > span { color: #14E5F9; font-size: 10px; font-weight: 850; letter-spacing: 2px; }
.pd-dynamic-page .product-final-cta h2 { margin: 17px 0; color: #fff; font-size: clamp(30px,4.5vw,48px); line-height: 1.1; font-weight: 900; }
.pd-dynamic-page .product-gallery-empty { width: min(900px,calc(100% - 44px)); margin: 0 auto; padding: 28px; text-align: center; color: #687782; background: #F5FAFC; font-size: 13px; }
@media(max-width:850px) {
    .pd-dynamic-page .product-spec-section .product-detail-container { grid-template-columns: 1fr; gap: 30px; }
    .pd-dynamic-page .product-spec-image { min-height: 280px; }
    .pd-dynamic-page .product-spec-image img { height: 300px; }
    .pd-dynamic-page .technical-spec-grid { grid-template-columns: 1fr 1fr; }
}
@media(max-width:600px) {
    .pd-dynamic-page .product-hero { min-height: 560px; }
    .pd-dynamic-page .product-hero-content { width: calc(100% - 34px); padding: 100px 0 70px; }
    .pd-dynamic-page .product-hero-overlay { background: linear-gradient(90deg,rgba(5,13,18,.92),rgba(5,13,18,.48)),linear-gradient(0deg,rgba(5,13,18,.5),transparent); }
    .pd-dynamic-page .product-spec-grid,.pd-dynamic-page .product-feature-grid,.pd-dynamic-page .technical-spec-grid { grid-template-columns: 1fr; }
    .pd-dynamic-page .product-feature-card img { height: 280px; }
    .pd-dynamic-page .pd-layout-split .pd-section-inner { grid-template-columns: 1fr; }
    .pd-dynamic-page .product-desc-2,.pd-dynamic-page .product-desc-3,.pd-dynamic-page .product-desc-7,.pd-dynamic-page .product-spec-section,.pd-dynamic-page .technical-spec-section { padding: 65px 0; }
    .pd-dynamic-page .technical-spec-card { padding: 20px; }
}

/* ==========================================
   PRODUCT STORY
========================================== */

.pd-story {
    padding: 110px 7%;
    background: #f5f9fb;
    overflow: hidden;
}

.pd-story-header {
    max-width: 850px;
    margin: 0 auto 65px;
    text-align: center;
}

.pd-story-eyebrow {
    display: inline-block;
    margin-bottom: 18px;
    color: #00aeca;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 3px;
    text-transform: uppercase;
}

.pd-story-header h2 {
    margin: 0 0 18px;
    color: #172b3a;
    font-size: clamp(32px, 4vw, 52px);
    font-weight: 800;
    line-height: 1.15;
}

.pd-story-header h2 span {
    color: #00bcd4;
}

.pd-story-header p {
    max-width: 650px;
    margin: auto;
    color: #687782;
    font-size: 16px;
    line-height: 1.8;
}


/* PRODUCT HIGHLIGHTS */

.pd-highlight-list {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
    max-width: 1250px;
    margin: 0 auto 90px;
}

.pd-highlight-item {
    min-height: 125px;
    padding: 25px 27px;
    background: #fff;
    border: 1px solid #e5eef2;
    border-radius: 14px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 15px;
    transition: transform .3s ease, box-shadow .3s ease;
}

.pd-highlight-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(20, 55, 75, .08);
}

.pd-highlight-line {
    width: 38px;
    height: 4px;
    background: #14cce5;
    border-radius: 5px;
}

.pd-highlight-item h3 {
    margin: 0;
    color: #172b3a;
    font-size: 17px;
    font-weight: 750;
    line-height: 1.5;
}


/* CUSTOM STORY SECTIONS */

.pd-story-content {
    max-width: 1400px;
    margin: auto;
    display: flex;
    flex-direction: column;
    gap: 35px;
}

.pd-story-card {
    display: grid;
    grid-template-columns: minmax(0, .85fr) minmax(0, 1.15fr);
    align-items: center;
    gap: 65px;
    min-height: 430px;
    padding: 45px;
    background: #fff;
    border: 1px solid #e7eff2;
    border-radius: 20px;
    overflow: hidden;
}

.pd-story-card.pd-story-reverse {
    grid-template-columns: minmax(0, 1.15fr) minmax(0, .85fr);
}

.pd-story-reverse .pd-story-text {
    order: 2;
}

.pd-story-reverse .pd-story-visual {
    order: 1;
}

.pd-story-text {
    padding: 15px;
}

.pd-story-label {
    display: inline-block;
    margin-bottom: 20px;
    color: #00aeca;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.pd-story-text h2 {
    margin: 0 0 18px;
    color: #172b3a;
    font-size: clamp(27px, 3vw, 40px);
    font-weight: 800;
    line-height: 1.2;
}

.pd-story-text h3 {
    margin: 0 0 18px;
    color: #00aeca;
    font-size: 19px;
    font-weight: 650;
    line-height: 1.5;
}

.pd-story-text p {
    margin: 0;
    color: #687782;
    font-size: 15px;
    line-height: 1.9;
    white-space: normal;
}

.pd-story-visual {
    width: 100%;
    height: 340px;
    border-radius: 14px;
    overflow: hidden;
    background: #edf3f5;
}

.pd-story-visual img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .6s ease;
}

.pd-story-card:hover .pd-story-visual img {
    transform: scale(1.04);
}


/* ==========================================
   INTERIOR GALLERY
========================================== */

.pd-gallery-section {
    padding: 110px 7%;
    background: #fff;
}

.pd-gallery-header {
    max-width: 1400px;
    margin: 0 auto 40px;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 40px;
}

.pd-gallery-header h2 {
    max-width: 700px;
    margin: 0;
    color: #172b3a;
    font-size: clamp(30px, 4vw, 45px);
    font-weight: 800;
    line-height: 1.2;
}

.pd-gallery-header p {
    max-width: 400px;
    margin: 0;
    color: #687782;
    font-size: 15px;
    line-height: 1.8;
}

.pd-gallery-carousel {
    max-width: 1400px;
    margin: auto;
    border-radius: 20px;
    overflow: hidden;
    background: #101820;
}

.pd-gallery-slide {
    position: relative;
    width: 100%;
    height: min(650px, 55vw);
    min-height: 350px;
    background: #101820;
}

.pd-gallery-slide::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to top,
        rgba(0, 0, 0, .78),
        rgba(0, 0, 0, .05) 55%,
        transparent
    );
    pointer-events: none;
}

.pd-gallery-slide img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.pd-gallery-overlay {
    position: absolute;
    z-index: 2;
    left: 7%;
    right: 7%;
    bottom: 65px;
    color: #fff;
}

.pd-gallery-overlay span {
    color: #9ceefa;
    font-size: 12px;
    font-weight: 750;
    letter-spacing: 2px;
}

.pd-gallery-divider {
    margin: 0 8px;
    opacity: .6;
}

.pd-gallery-overlay h3 {
    margin: 12px 0 0;
    color: #fff;
    font-size: clamp(25px, 4vw, 42px);
    font-weight: 800;
}

.pd-gallery-carousel .carousel-indicators {
    z-index: 3;
}

.pd-gallery-carousel .carousel-control-prev,
.pd-gallery-carousel .carousel-control-next {
    z-index: 3;
    width: 8%;
}


/* ==========================================
   RESPONSIVE
========================================== */

@media (max-width: 900px) {

    .pd-story,
    .pd-gallery-section {
        padding: 75px 5%;
    }

    .pd-highlight-list {
        grid-template-columns: 1fr;
        margin-bottom: 55px;
    }

    .pd-story-card,
    .pd-story-card.pd-story-reverse {
        grid-template-columns: 1fr;
        gap: 25px;
        padding: 25px;
    }

    .pd-story-reverse .pd-story-text,
    .pd-story-reverse .pd-story-visual {
        order: initial;
    }

    .pd-story-visual {
        height: 350px;
    }

    .pd-gallery-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }

    .pd-gallery-slide {
        height: 480px;
    }
}

@media (max-width: 576px) {

    .pd-story,
    .pd-gallery-section {
        padding: 60px 18px;
    }

    .pd-story-header {
        margin-bottom: 40px;
    }

    .pd-story-card,
    .pd-story-card.pd-story-reverse {
        padding: 18px;
        border-radius: 14px;
    }

    .pd-story-text {
        padding: 8px;
    }

    .pd-story-visual {
        height: 240px;
    }

    .pd-gallery-carousel {
        border-radius: 12px;
    }

    .pd-gallery-slide {
        height: 360px;
        min-height: 300px;
    }

    .pd-gallery-overlay {
        bottom: 45px;
    }
}

</style>



<main class="pd-dynamic-page">

    <!-- HERO -->
    <section class="product-hero">
        <img
            src="<?php echo $heroImage; ?>"
            alt="<?php echo pdText($productName); ?>"
            class="product-hero-image"
            onerror="this.onerror=null;this.src='<?php echo pdFallbackImage(); ?>';"
        >
        <div class="product-hero-overlay"></div>

        <div class="product-hero-content">
            <span class="product-hero-tag"><?php echo pdText($brand); ?> / <?php echo pdText($vehicleLabel); ?></span>
            <h1><?php echo pdText($productName); ?></h1>
            <h2><?php echo pdText($heroTitle); ?></h2>
            <p class="product-hero-price">Giá từ <strong><?php echo pdText($priceText); ?></strong></p>
            <p class="product-hero-description"><?php echo nl2br(pdText($heroDescription)); ?></p>
            <a href="lienhe.php" class="product-test-button">
                LIÊN HỆ TƯ VẤN <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="datcoc.php?id=<?php echo (int)$product['MaSP']; ?>"
   class="product-test-button">
    ĐẶT CỌC NGAY
</a>
        </div>
    </section>

    <!-- OVERVIEW / MAIN INFORMATION -->
    <section class="product-spec-section">
        <div class="product-detail-container">
            <div class="product-spec-content">
                <span class="section-tag"><?php echo pdText(strtoupper($brand)); ?> / OVERVIEW</span>
                <h2>
                    <?php echo $isCar ? 'Khám phá hành trình' : 'Khám phá trải nghiệm'; ?><br>
                    <span><?php echo pdText($productName); ?>.</span>
                </h2>

                <div class="product-spec-grid">
                    <?php
                    $overviewItems = [
                        ['label' => 'Quãng đường di chuyển', 'value' => $product['QuangDuong'] ?? ''],
                        ['label' => 'Công suất tối đa', 'value' => $product['CongSuatToiDa'] ?? ''],
                        ['label' => 'Bảo hành xe', 'value' => $product['BaoHanh'] ?? ''],
                        ['label' => 'Giá bán từ', 'value' => $priceText]
                    ];
                    foreach ($overviewItems as $item):
                        $value = trim((string)$item['value']);
                        if ($value === '') {
                            continue;
                        }
                    ?>
                        <div class="product-spec-item">
                            <h3><?php echo pdText($value); ?></h3>
                            <span><?php echo pdText($item['label']); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="product-spec-image">
                <img
                    src="<?php echo $heroImage; ?>"
                    alt="<?php echo pdText($productName); ?>"
                    onerror="this.onerror=null;this.src='<?php echo pdFallbackImage(); ?>';"
                >
            </div>
        </div>
    </section>

    <!-- COLORS -->
    <?php if (!empty($colors)): ?>
    <section class="product-desc-2">
        <div class="product-desc-heading">
            <span class="section-tag">YOUR STYLE, YOUR COLOR</span>
            <h2><?php echo pdText(pdValue($product['MoTa2'] ?? '', 'Chọn màu sắc phù hợp với phong cách của bạn.')); ?></h2>
            <p>Lựa chọn màu sắc thể hiện cá tính riêng của bạn.</p>
        </div>

        <div id="productColorCarousel" class="carousel slide" data-bs-ride="false">
            <div class="carousel-inner">
                <?php foreach ($colors as $index => $color): ?>
                    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                        <div class="color-display">
                            <img
                                src="<?php echo pdImage($color['HinhAnh'] ?? ''); ?>"
                                alt="<?php echo pdText($color['TenMau'] ?? 'Màu xe'); ?>"
                                onerror="this.onerror=null;this.src='<?php echo pdFallbackImage(); ?>';"
                            >
                            <h3><?php echo pdText($color['TenMau'] ?? ''); ?></h3>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (count($colors) > 1): ?>
                <button class="carousel-control-prev" type="button" data-bs-target="#productColorCarousel" data-bs-slide="prev" aria-label="Màu trước">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#productColorCarousel" data-bs-slide="next" aria-label="Màu tiếp theo">
                    <span class="carousel-control-next-icon"></span>
                </button>
            <?php endif; ?>
        </div>

        <?php if (count($colors) > 1): ?>
        <div class="color-selector">
            <?php foreach ($colors as $index => $color): ?>
                <?php
                $hex = trim((string)($color['MaHex'] ?? '#dddddd'));
                if (!preg_match('/^#[0-9a-fA-F]{3,8}$/', $hex)) {
                    $hex = '#dddddd';
                }
                ?>
                <button
                    type="button"
                    class="color-selector-button <?php echo $index === 0 ? 'selected' : ''; ?>"
                    data-index="<?php echo $index; ?>"
                    style="--color: <?php echo pdText($hex); ?>;"
                    title="<?php echo pdText($color['TenMau'] ?? ''); ?>"
                    aria-label="<?php echo pdText($color['TenMau'] ?? ''); ?>"
                ></button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <p class="color-name" id="productColorName"><?php echo pdText($colors[0]['TenMau'] ?? ''); ?></p>
    </section>
    <?php endif; ?>

    <!-- EXTERIOR GALLERY -->
    <?php if (!empty($exteriorImages)): ?>
    <section class="product-desc-3">
        <div class="product-desc-heading">
            <span class="section-tag">DESIGN & DETAILS</span>
            <h2><?php echo pdText(pdValue($product['MoTa3'] ?? '', 'Khám phá thiết kế ' . $productName)); ?></h2>
        </div>

        <div class="product-feature-grid">
            <?php foreach ($exteriorImages as $index => $image): ?>
                <div class="product-feature-card">
                    <img
                        src="<?php echo pdImage($image['HinhAnh'] ?? ''); ?>"
                        alt="<?php echo pdText($image['MoTaHinh'] ?? $productName); ?>"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='<?php echo pdFallbackImage(); ?>';"
                    >
                    <div class="feature-card-overlay">
                        <span><?php echo pdText($brand); ?> / <?php echo sprintf('%02d', $index + 1); ?></span>
                        <h3><?php echo pdText(pdValue($image['MoTaHinh'] ?? '', 'Chi tiết sản phẩm')); ?></h3>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>


<!-- ==========================================
     PRODUCT STORY & CUSTOM SECTIONS
========================================== -->

<?php
$storyHighlights = [];

foreach (array_slice($descriptionFields, 2, 3) as $description) {
    $value = trim((string)($description['value'] ?? ''));

    if ($value !== '') {
        $storyHighlights[] = $value;
    }
}

/* Prepare custom sections */
$visibleSections = [];

if (!empty($sections)) {
    foreach ($sections as $section) {
        $smallTitle = trim((string)($section['TieuDeNho'] ?? ''));
        $sectionTitle = trim((string)($section['TieuDe'] ?? ''));
        $subtitle = trim((string)($section['PhuDe'] ?? ''));
        $description = trim((string)($section['MoTa'] ?? ''));
        $sectionImage = trim((string)($section['HinhNen'] ?? ''));

        if (
            $sectionTitle === '' &&
            $subtitle === '' &&
            $description === '' &&
            $sectionImage === ''
        ) {
            continue;
        }

        $visibleSections[] = [
            'smallTitle' => $smallTitle,
            'title' => $sectionTitle,
            'subtitle' => $subtitle,
            'description' => $description,
            'image' => $sectionImage
        ];
    }
}
?>

<?php if (!empty($storyHighlights) || !empty($visibleSections)): ?>

<section class="pd-story">

    <!-- STORY INTRODUCTION -->
    <div class="pd-story-header">
        <span class="pd-story-eyebrow">KHÁM PHÁ <?php echo pdText($productName); ?></span>

        <h2>
            Thiết kế tạo nên <span>khác biệt.</span>
        </h2>

        <p>
            Khám phá những điểm nổi bật làm nên trải nghiệm của
            <?php echo pdText($productName); ?>.
        </p>
    </div>

    <!-- PRODUCT HIGHLIGHTS -->
    <?php if (!empty($storyHighlights)): ?>
    <div class="pd-highlight-list">
        <?php foreach ($storyHighlights as $highlight): ?>
            <div class="pd-highlight-item">
                <span class="pd-highlight-line"></span>
                <h3><?php echo pdText($highlight); ?></h3>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- CUSTOM SECTIONS FROM ADMIN -->
    <?php if (!empty($visibleSections)): ?>
    <div class="pd-story-content">

        <?php foreach ($visibleSections as $index => $section): ?>

            <?php
            $hasImage = $section['image'] !== '';
            $reverse = ($index % 2 !== 0);

            $layoutClass = $reverse ? 'pd-story-reverse' : '';

            $title = $section['title'];
            $subtitle = $section['subtitle'];
            $smallTitle = $section['smallTitle'];
            $description = $section['description'];
            ?>

            <article class="pd-story-card <?php echo $layoutClass; ?>">

                <!-- TEXT CONTENT -->
                <div class="pd-story-text">

                    <?php if ($smallTitle !== ''): ?>
                        <span class="pd-story-label">
                            <?php echo pdText($smallTitle); ?>
                        </span>
                    <?php endif; ?>

                    <?php if ($title !== ''): ?>
                        <h2><?php echo pdText($title); ?></h2>
                    <?php endif; ?>

                    <?php if ($subtitle !== ''): ?>
                        <h3><?php echo pdText($subtitle); ?></h3>
                    <?php endif; ?>

                    <?php if ($description !== ''): ?>
                        <p><?php echo nl2br(pdText($description)); ?></p>
                    <?php endif; ?>

                </div>

                <!-- IMAGE -->
                <?php if ($hasImage): ?>
                    <div class="pd-story-visual">
                        <img
                            src="<?php echo pdImage($section['image']); ?>"
                            alt="<?php echo pdText($title ?: $productName); ?>"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='<?php echo pdFallbackImage(); ?>';"
                        >
                    </div>
                <?php endif; ?>

            </article>

        <?php endforeach; ?>

    </div>
    <?php endif; ?>

</section>

<?php endif; ?>


<!-- ==========================================
     INTERIOR & DETAIL GALLERY
========================================== -->

<?php if (!empty($interiorImages)): ?>

<section class="pd-gallery-section">

    <div class="pd-gallery-header">

        <div>
            <span class="pd-story-eyebrow">DETAILS & FEATURES</span>

            <h2>
                <?php echo pdText(
                    pdValue($product['MoTa7'] ?? '', 'Khám phá từng chi tiết')
                ); ?>
            </h2>
        </div>

        <p>
            Những hình ảnh thể hiện rõ hơn thiết kế và các chi tiết
            nổi bật của <?php echo pdText($productName); ?>.
        </p>

    </div>


    <div
        id="productInteriorCarousel"
        class="carousel slide carousel-fade pd-gallery-carousel"
        data-bs-ride="<?php echo count($interiorImages) > 1 ? 'carousel' : 'false'; ?>"
        data-bs-interval="4500"
        data-bs-pause="false"
        data-bs-wrap="true"
    >

        <?php if (count($interiorImages) > 1): ?>
        <div class="carousel-indicators">
            <?php foreach ($interiorImages as $index => $image): ?>
                <button
                    type="button"
                    data-bs-target="#productInteriorCarousel"
                    data-bs-slide-to="<?php echo $index; ?>"
                    class="<?php echo $index === 0 ? 'active' : ''; ?>"
                    aria-label="Ảnh <?php echo $index + 1; ?>"
                ></button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>


        <div class="carousel-inner">

            <?php foreach ($interiorImages as $index => $image): ?>

                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">

                    <div class="pd-gallery-slide">

                        <img
                            src="<?php echo pdImage($image['HinhAnh'] ?? ''); ?>"
                            alt="<?php echo pdText($image['MoTaHinh'] ?? $productName); ?>"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='<?php echo pdFallbackImage(); ?>';"
                        >

                        <div class="pd-gallery-overlay">

                            <span>
                                <?php echo pdText($brand); ?>
                                <span class="pd-gallery-divider">/</span>
                                <?php echo sprintf('%02d', $index + 1); ?>
                            </span>

                            <h3>
                                <?php echo pdText(
                                    pdValue(
                                        $image['MoTaHinh'] ?? '',
                                        'Chi tiết sản phẩm'
                                    )
                                ); ?>
                            </h3>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>


        <?php if (count($interiorImages) > 1): ?>

            <button
                class="carousel-control-prev"
                type="button"
                data-bs-target="#productInteriorCarousel"
                data-bs-slide="prev"
                aria-label="Ảnh trước"
            >
                <span class="carousel-control-prev-icon"></span>
            </button>

            <button
                class="carousel-control-next"
                type="button"
                data-bs-target="#productInteriorCarousel"
                data-bs-slide="next"
                aria-label="Ảnh tiếp theo"
            >
                <span class="carousel-control-next-icon"></span>
            </button>

        <?php endif; ?>

    </div>

</section>

<?php endif; ?>


    <!-- TECHNICAL SPECIFICATIONS FROM DATABASE -->
    <?php
    $hasSpecifications = false;
    foreach ($specGroups as $group) {
        if (!empty($group['items'])) {
            $hasSpecifications = true;
            break;
        }
    }
    ?>

    <?php if ($hasSpecifications): ?>
    <section class="technical-spec-section" id="technical-spec">
        <div class="technical-spec-container">
            <div class="technical-spec-heading">
                <span class="section-tag"><?php echo pdText(strtoupper($brand)); ?> / TECHNICAL INFORMATION</span>
                <h2>Thông số <span>kỹ thuật.</span></h2>
                <p>Các thông số được cập nhật theo thông tin sản phẩm trong hệ thống.</p>
            </div>

            <div class="technical-spec-grid">
                <?php $groupNumber = 0; ?>
                <?php foreach ($specGroups as $group): ?>
                    <?php if (empty($group['items'])) continue; ?>
                    <?php $groupNumber++; ?>
                    <div class="technical-spec-card">
                        <div class="technical-spec-card-heading">
                            <span><?php echo sprintf('%02d', $groupNumber); ?></span>
                            <h3><?php echo pdText(pdValue($group['name'], 'Thông số khác')); ?></h3>
                        </div>

                        <div class="technical-spec-list">
                            <?php foreach ($group['items'] as $spec): ?>
                                <div class="technical-spec-row">
                                    <span><?php echo pdText($spec['name']); ?></span>
                                    <strong><?php echo pdText($spec['value']); ?></strong>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <p class="technical-spec-note">* Thông số hiển thị theo dữ liệu được nhập trong trang quản trị.</p>
        </div>
    </section>
    <?php endif; ?>

    <!-- FINAL CTA -->
    <section class="product-final-cta">
        <span>YOUR NEXT JOURNEY STARTS HERE</span>
        <h2>Sẵn sàng trải nghiệm<br><?php echo pdText($productName); ?>?</h2>
        <a href="lienhe.php" class="product-test-button">
            LIÊN HỆ TƯ VẤN <i class="fa-solid fa-arrow-right"></i>
        </a>
    </section>

</main>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const carouselElement = document.getElementById("productColorCarousel");
    const buttons = document.querySelectorAll(".color-selector-button");
    const colorName = document.getElementById("productColorName");

    if (!carouselElement || !buttons.length || typeof bootstrap === "undefined") {
        return;
    }

    const names = <?php
        echo json_encode(
            array_values(array_map(function ($color) {
                return (string)($color['TenMau'] ?? '');
            }, $colors)),
            JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
        );
    ?>;

    const carousel = bootstrap.Carousel.getOrCreateInstance(carouselElement, {
        interval: false,
        ride: false
    });

    buttons.forEach(function (button) {
        button.addEventListener("click", function () {
            carousel.to(Number(button.dataset.index));
        });
    });

    carouselElement.addEventListener("slid.bs.carousel", function (event) {
        buttons.forEach(function (button) {
            button.classList.toggle(
                "selected",
                Number(button.dataset.index) === event.to
            );
        });

        if (colorName && names[event.to] !== undefined) {
            colorName.textContent = names[event.to];
        }
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
