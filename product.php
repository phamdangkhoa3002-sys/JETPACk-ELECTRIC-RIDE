<?php
require_once 'function/function.php';

/*
|--------------------------------------------------------------------------
| PRODUCT CATEGORY + SORT
|--------------------------------------------------------------------------
| Only one vehicle category is displayed at a time.
| Supported categories: car / bike
*/

$type = $_GET['type'] ?? 'car';
$type = is_string($type) ? $type : 'car';

$categories = [
    'car' => [
        'db_type' => 'Ô tô điện',
        'title' => 'Ô tô điện',
        'eyebrow' => 'EXPLORE OUR ELECTRIC CARS',
        'icon' => 'fa-car-side',
        'empty_title' => 'Chưa có ô tô điện',
        'empty_text' => 'Hiện tại chưa có sản phẩm nào trong danh mục ô tô điện.'
    ],
    'bike' => [
        'db_type' => 'Xe máy điện',
        'title' => 'Xe máy điện',
        'eyebrow' => 'EXPLORE OUR ELECTRIC MOTORCYCLES',
        'icon' => 'fa-motorcycle',
        'empty_title' => 'Chưa có xe máy điện',
        'empty_text' => 'Hiện tại chưa có sản phẩm nào trong danh mục xe máy điện.'
    ]
];

if (!isset($categories[$type])) {
    $type = 'car';
}

$sort = $_GET['sort'] ?? 'default';
$sort = is_string($sort) ? $sort : 'default';

$allowedSorts = ['default', 'price_low', 'price_high', 'name_asc', 'name_desc', 'brand'];
if (!in_array($sort, $allowedSorts, true)) {
    $sort = 'default';
}

$currentCategory = $categories[$type];
$products = getProductsByType($conn, $currentCategory['db_type']);

if (!is_array($products)) {
    $products = [];
}

/* Sort the selected category only. */
if ($sort !== 'default') {
    usort($products, function ($a, $b) use ($sort) {
        switch ($sort) {
            case 'price_low':
                return (float)($a['Gia'] ?? 0) <=> (float)($b['Gia'] ?? 0);

            case 'price_high':
                return (float)($b['Gia'] ?? 0) <=> (float)($a['Gia'] ?? 0);

            case 'name_asc':
                return strcasecmp((string)($a['TenSP'] ?? ''), (string)($b['TenSP'] ?? ''));

            case 'name_desc':
                return strcasecmp((string)($b['TenSP'] ?? ''), (string)($a['TenSP'] ?? ''));

            case 'brand':
                return strcasecmp((string)($a['HangXe'] ?? ''), (string)($b['HangXe'] ?? ''));

            default:
                return 0;
        }
    });
}

include 'includes/header.php';
?>

<link rel="stylesheet" href="assets/css/style.css">

<style>
/* =========================
   PRODUCT PAGE REVAMP
========================= */

.product-page {
    background: #fff;
    min-height: 60vh;
}

.product-heading {
    padding: 75px 20px 35px;
    text-align: center;
}

.product-heading .section-tag {
    display: inline-block;
    margin-bottom: 13px;
    color: #00B8D4;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2.2px;
}

.product-heading h1 {
    margin: 0;
    color: #172B3A;
    font-size: clamp(30px, 5vw, 48px);
    font-weight: 850;
    line-height: 1.15;
}

.product-heading h1 span {
    color: #00B8D4;
}

.product-heading p {
    max-width: 620px;
    margin: 16px auto 0;
    color: #687782;
    font-size: 15px;
    line-height: 1.7;
}

/* Category selector */
.product-toolbar {
    max-width: 1250px;
    margin: 0 auto;
    padding: 15px 25px 30px;
}

.product-category-nav {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    padding: 8px;
    margin: 0 auto 25px;
    width: fit-content;
    max-width: 100%;
    background: #F1F7F9;
    border: 1px solid #E1ECEF;
    border-radius: 16px;
}

.product-category-nav a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-width: 155px;
    padding: 13px 22px;
    border-radius: 11px;
    color: #52636D;
    background: transparent;
    text-decoration: none;
    font-size: 13px;
    font-weight: 800;
    transition: .25s ease;
}

.product-category-nav a i {
    color: #00AFC8;
    font-size: 16px;
}

.product-category-nav a:hover {
    color: #172B3A;
    background: #fff;
}

.product-category-nav a.active {
    color: #102B38;
    background: #fff;
    box-shadow: 0 4px 14px rgba(23, 43, 58, .09);
}

.product-category-nav a.active i {
    color: #00B8D4;
}

/* Mini sort bar */
.product-sort-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 15px 18px;
    border: 1px solid #E4EDF0;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 5px 18px rgba(23, 43, 58, .035);
}

.product-sort-info {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #687782;
    font-size: 13px;
}

.product-sort-info i {
    color: #00B8D4;
    font-size: 16px;
}

.product-sort-info strong {
    color: #172B3A;
}

.product-sort-form {
    display: flex;
    align-items: center;
    gap: 10px;
}

.product-sort-form label {
    color: #687782;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.product-sort-form select {
    min-width: 190px;
    padding: 10px 35px 10px 13px;
    border: 1px solid #DCE8EC;
    border-radius: 9px;
    outline: none;
    color: #172B3A;
    background: #F9FCFD;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.product-sort-form select:focus {
    border-color: #00B8D4;
    box-shadow: 0 0 0 3px rgba(0, 184, 212, .12);
}

/* Product category heading and grid */
.product-category-section {
    padding: 35px 8% 75px;
    background: #F5FAFC;
}

.product-category-inner {
    max-width: 1250px;
    margin: 0 auto;
}

.product-category-heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 28px;
}

.product-category-heading .result-label {
    display: block;
    margin-bottom: 9px;
    color: #00B8D4;
    font-size: 10px;
    font-weight: 850;
    letter-spacing: 2px;
}

.product-category-heading h2 {
    margin: 0;
    color: #172B3A;
    font-size: clamp(25px, 4vw, 35px);
    font-weight: 850;
}

.product-category-count {
    flex-shrink: 0;
    margin: 0 0 4px;
    color: #687782;
    font-size: 13px;
}

.product-category-count strong {
    color: #00AFC8;
    font-size: 17px;
}

/* Keep the existing site's product card classes */
.product-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
}

.product-card {
    min-width: 0;
    overflow: hidden;
    border: 1px solid #E7EEF1;
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 7px 24px rgba(23, 43, 58, .055);
    transition: transform .25s ease, box-shadow .25s ease;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 32px rgba(23, 43, 58, .11);
}

.product-image {
    position: relative;
    height: 230px;
    overflow: hidden;
    background: #F2F7F9;
}

.product-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 15px;
    transition: transform .35s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.045);
}

.product-type {
    position: absolute;
    top: 14px;
    left: 14px;
    padding: 7px 11px;
    border: 1px solid rgba(0, 184, 212, .18);
    border-radius: 30px;
    color: #087F91;
    background: rgba(255, 255, 255, .93);
    font-size: 10px;
    font-weight: 800;
}

.product-info {
    display: flex;
    flex-direction: column;
    padding: 20px;
}

.product-brand {
    margin-bottom: 7px;
    color: #00AFC8;
    font-size: 10px;
    font-weight: 850;
    letter-spacing: 1.4px;
    text-transform: uppercase;
}

.product-info h3 {
    min-height: 48px;
    margin: 0 0 15px;
    color: #172B3A;
    font-size: 19px;
    font-weight: 800;
    line-height: 1.35;
}

.product-price {
    padding-top: 13px;
    border-top: 1px solid #EDF2F4;
}

.product-price span {
    display: block;
    margin-bottom: 4px;
    color: #87949B;
    font-size: 11px;
}

.product-price h4 {
    margin: 0;
    color: #172B3A;
    font-size: 19px;
    font-weight: 850;
}

.product-button {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    margin-top: 18px;
    padding: 12px 16px;
    border: 0;
    border-radius: 9px;
    color: #102B38 !important;
    background: #14E5F9;
    text-decoration: none !important;
    font-size: 12px;
    font-weight: 850;
    transition: .25s ease;
}

.product-button:hover {
    color: #102B38 !important;
    background: #00C8DF;
    transform: translateY(-2px);
}

.product-button i {
    transition: transform .25s ease;
}

.product-button:hover i {
    transform: translateX(4px);
}

/* Empty state */
.product-category-empty {
    padding: 65px 20px;
    border: 1px dashed #C9DDE3;
    border-radius: 16px;
    text-align: center;
    background: #fff;
}

.product-category-empty i {
    margin-bottom: 15px;
    color: #00B8D4;
    font-size: 38px;
}

.product-category-empty h3 {
    margin-bottom: 8px;
    color: #172B3A;
    font-size: 20px;
    font-weight: 800;
}

.product-category-empty p {
    margin: 0;
    color: #687782;
    font-size: 13px;
}

@media (max-width: 992px) {
    .product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .product-category-section {
        padding-right: 5%;
        padding-left: 5%;
    }
}

@media (max-width: 600px) {
    .product-heading {
        padding: 55px 18px 25px;
    }

    .product-toolbar {
        padding: 10px 15px 25px;
    }

    .product-category-nav {
        display: grid;
        grid-template-columns: 1fr 1fr;
        width: 100%;
        gap: 5px;
        padding: 6px;
    }

    .product-category-nav a {
        min-width: 0;
        padding: 12px 8px;
        font-size: 11px;
    }

    .product-sort-bar {
        align-items: flex-start;
        flex-direction: column;
    }

    .product-sort-form {
        width: 100%;
        justify-content: space-between;
    }

    .product-sort-form select {
        min-width: 0;
        flex: 1;
    }

    .product-category-section {
        padding: 30px 15px 55px;
    }

    .product-category-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 8px;
    }

    .product-grid {
        grid-template-columns: 1fr;
        gap: 17px;
    }

    .product-image {
        height: 220px;
    }
}
</style>

<main class="product-page">

    <div class="product-toolbar">

        <!-- Chọn một danh mục để hiển thị -->
        <nav class="product-category-nav" aria-label="Danh mục xe">
            <a href="product.php?type=car"
               class="<?php echo $type === 'car' ? 'active' : ''; ?>"
               <?php echo $type === 'car' ? 'aria-current="page"' : ''; ?>>
                <i class="fa-solid fa-car-side"></i>
                Ô tô điện
            </a>

            <a href="product.php?type=bike"
               class="<?php echo $type === 'bike' ? 'active' : ''; ?>"
               <?php echo $type === 'bike' ? 'aria-current="page"' : ''; ?>>
                <i class="fa-solid fa-motorcycle"></i>
                Xe máy điện
            </a>
        </nav>

        <!-- Thanh sắp xếp nhỏ -->
        <div class="product-sort-bar">
            <div class="product-sort-info">
                <i class="fa-solid fa-layer-group"></i>
                <span>Danh mục: <strong><?php echo escapeHTML($currentCategory['title']); ?></strong></span>
                <span>·</span>
                <span><strong><?php echo count($products); ?></strong> sản phẩm</span>
            </div>

            <form class="product-sort-form" method="GET" action="product.php">
                <input type="hidden" name="type" value="<?php echo escapeHTML($type); ?>">

                <label for="productSort">
                    <i class="fa-solid fa-arrow-down-wide-short"></i>
                    Sắp xếp:
                </label>

                <select name="sort" id="productSort" onchange="this.form.submit()">
                    <option value="default" <?php echo $sort === 'default' ? 'selected' : ''; ?>>Mặc định</option>
                    <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Giá: thấp đến cao</option>
                    <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Giá: cao đến thấp</option>
                    <option value="name_asc" <?php echo $sort === 'name_asc' ? 'selected' : ''; ?>>Tên: A đến Z</option>
                    <option value="name_desc" <?php echo $sort === 'name_desc' ? 'selected' : ''; ?>>Tên: Z đến A</option>
                    <option value="brand" <?php echo $sort === 'brand' ? 'selected' : ''; ?>>Thương hiệu</option>
                </select>
            </form>
        </div>
    </div>

    <!-- Chỉ render danh mục đang được chọn -->
    <section class="product-category-section">
        <div class="product-category-inner">

            <div class="product-category-heading">
                <div>
                    <span class="result-label"><?php echo escapeHTML($currentCategory['eyebrow']); ?></span>
                    <h2><?php echo escapeHTML($currentCategory['title']); ?></h2>
                </div>
                <p class="product-category-count">
                    <strong><?php echo count($products); ?></strong>
                    sản phẩm
                </p>
            </div>

            <?php if (count($products) > 0) { ?>

                <div class="product-grid">
                    <?php foreach ($products as $sp) { ?>
                        <article class="product-card">

                            <div class="product-image">
                                <img
                                    src="<?php echo escapeHTML($sp['HinhAnh'] ?? ''); ?>"
                                    alt="<?php echo escapeHTML($sp['TenSP'] ?? 'Sản phẩm xe điện'); ?>"
                                    loading="lazy"
                                >

                                <span class="product-type">
                                    <?php echo escapeHTML($sp['LoaiXe'] ?? $currentCategory['title']); ?>
                                </span>
                            </div>

                            <div class="product-info">
                                <span class="product-brand">
                                    <?php echo escapeHTML($sp['HangXe'] ?? ''); ?>
                                </span>

                                <h3>
                                    <?php echo escapeHTML($sp['TenSP'] ?? ''); ?>
                                </h3>

                                <div class="product-price">
                                    <span>Giá bán từ</span>
                                    <h4><?php echo formatPrice($sp['Gia'] ?? 0); ?></h4>
                                </div>

                                <a
                                    href="productdetail.php?id=<?php echo (int)($sp['MaSP'] ?? 0); ?>"
                                    class="product-button"
                                >
                                    Xem chi tiết
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>

                        </article>
                    <?php } ?>
                </div>

            <?php } else { ?>

                <div class="product-category-empty">
                    <i class="fa-solid <?php echo escapeHTML($currentCategory['icon']); ?>"></i>
                    <h3><?php echo escapeHTML($currentCategory['empty_title']); ?></h3>
                    <p><?php echo escapeHTML($currentCategory['empty_text']); ?></p>
                </div>

            <?php } ?>

        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
