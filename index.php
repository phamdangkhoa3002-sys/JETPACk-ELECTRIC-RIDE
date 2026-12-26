<?php
// =========================
// LOAD PRODUCTS
// =========================
require_once __DIR__ . '/function/function.php';

// Load only active electric cars and electric motorcycles.
// This follows the same product data and fields used by product.php.
$carProducts = getProductsByType($conn, 'Ô tô điện');
$motorcycleProducts = getProductsByType($conn, 'Xe máy điện');

// Keep the homepage compact.
$featuredCars = array_slice($carProducts, 0, 4);
$featuredMotorcycles = array_slice($motorcycleProducts, 0, 4);

// Use up to three products in each large product carousel.
$carSlides = array_slice($carProducts, 0, 3);
$motorcycleSlides = array_slice($motorcycleProducts, 0, 3);

// Safe image output. Product images are stored in sanpham.HinhAnh.
function homeProductImage($image) {
    $image = trim((string)($image ?? ''));
    return $image !== '' ? htmlspecialchars($image, ENT_QUOTES, 'UTF-8') : '';
}

function homeProductText($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<?php
// Lấy tối đa 4 phụ kiện nổi bật
$featuredAccessoriesStmt = $conn->query("
    SELECT MaPK, TenPK, DanhMuc, HinhAnh, Gia, GiaCu, SoLuong
    FROM phukien
    WHERE TrangThai = 1
    ORDER BY (SoLuong > 0) DESC, MaPK DESC
    LIMIT 4
");

$featuredAccessories = $featuredAccessoriesStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JETPACK ELECTRIC RIDE - Xe Điện Chính Hãng</title>
    <meta name="description" content="JETPACK ELECTRIC RIDE - Khám phá các dòng ô tô điện và xe máy điện hiện đại.">
    <meta name="theme-color" content="#14E5F9">
    <link rel="icon" type="image/png" href="/jetpack_electric_ride/assets/images/favicon-16x16.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        /* Small homepage-only fixes. Main appearance still uses assets/css/style.css. */
        .home-product-image {
            position: relative;
            overflow: hidden;
        }

        .home-product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .home-product-image .home-image-fallback {
            display: none;
            width: 100%;
            height: 100%;
            min-height: 210px;
            place-items: center;
            color: #14bcd0;
            font-size: 3rem;
            background: linear-gradient(135deg, #eefcff, #dff8fc);
        }

        .home-product-card .product-info {
            display: flex;
            flex-direction: column;
            height: 300px;
        }

        .home-product-card .product-bottom {
            margin-top: auto;
        }

        .home-product-card .product-bottom a {
            text-decoration: none;
        }

        .home-product-empty {
            width: 100%;
            padding: 38px 20px;
            text-align: center;
            border: 1px dashed #cbdde2;
            border-radius: 16px;
            background: #f8fcfd;
        }

        .home-product-empty i {
            color: #13bfd3;
            font-size: 2rem;
            margin-bottom: 12px;
        }

        .home-product-empty h3 {
            font-size: 1.15rem;
            margin-bottom: 8px;
        }

        .home-product-empty p {
            color: #687782;
            margin: 0;
        }

        .home-slide-product-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-top: 12px;
            text-decoration: none;
        }

        .home-slide-product-link:hover {
            opacity: .85;
        }

        @media (max-width: 767px) {
            .home-product-image .home-image-fallback {
                min-height: 180px;
            }
        }

        
    </style>
</head>

<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<!-- =========================
     MAIN BANNER CAROUSEL
========================== -->
<section id="mainCarousel"
         class="carousel slide carousel-fade"
         data-bs-ride="carousel"
         data-bs-interval="4000"
         data-bs-pause="false"
         data-bs-wrap="true">

    <div class="carousel-indicators">
        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0"
                class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"
                aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"
                aria-label="Slide 3"></button>
    </div>

    <div class="carousel-inner">
        <div class="carousel-item active">
            <a href="product.php" aria-label="Khám phá các dòng xe điện">
                <img src="/jetpack_electric_ride/assets/images/vinfast_vf8_mountain_lake_home_charging_drgnfly_1920x1140.jpg"
                     class="d-block w-100 carousel-img"
                     alt="Ô tô điện VinFast bên hồ"
                     fetchpriority="high">
                <div class="carousel-caption">
                    <span class="section-tag">JETPACK ELECTRIC RIDE</span>
                    <h2>Di chuyển theo cách của tương lai.</h2>
                    <p>Khám phá những mẫu xe điện hiện đại cho hành trình mới.</p>
                </div>
            </a>
        </div>

        <div class="carousel-item">
            <a href="product.php" aria-label="Xem danh mục xe điện">
                <img src="/jetpack_electric_ride/assets/images/vf-vf9-deepocean-onroad-1.jpg"
                     class="d-block w-100 carousel-img"
                     alt="Xe điện trên đường">
                <div class="carousel-caption">
                    <span class="section-tag">ELECTRIC PERFORMANCE</span>
                    <h2>Mạnh mẽ trong từng hành trình.</h2>
                    <p>Thiết kế hiện đại, tiện nghi và hướng đến tương lai xanh.</p>
                </div>
            </a>
        </div>

        <div class="carousel-item">
            <a href="intro.php" aria-label="Tìm hiểu về JETPACK ELECTRIC RIDE">
                <img src="/jetpack_electric_ride/assets/images/vinfast_vf8_blue_vf9_black_citydrive_1920x1140.jpg"
                     class="d-block w-100 carousel-img"
                     alt="Các dòng xe điện trong thành phố">
                <div class="carousel-caption">
                    <span class="section-tag">DISCOVER JETPACK</span>
                    <h2>Cùng hướng đến tương lai xanh.</h2>
                    <p>Lựa chọn phương tiện phù hợp với phong cách sống của bạn.</p>
                </div>
            </a>
        </div>
    </div>

    <button class="carousel-control-prev" type="button"
            data-bs-target="#mainCarousel" data-bs-slide="prev"
            aria-label="Ảnh trước">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button"
            data-bs-target="#mainCarousel" data-bs-slide="next"
            aria-label="Ảnh tiếp theo">
        <span class="carousel-control-next-icon"></span>
    </button>
</section>


<!-- =========================
     HERO SECTION
========================== -->
<section class="hero">
    <div class="container hero-content">

        <div class="hero-text">
            <span class="section-tag">
                <i class="fa-solid fa-bolt"></i>
                THE FUTURE IS ELECTRIC
            </span>

            <h1>
                RIDE THE FUTURE.
                <span>GO ELECTRIC.</span>
            </h1>

            <p>
                Khám phá thế hệ xe điện mới.
                Phong cách hiện đại, vận hành mạnh mẽ,
                đồng hành cùng hành trình xanh của bạn.
            </p>

            <div class="hero-buttons">
                <a href="product.php" class="btn-primary">
                    Khám phá danh mục ngay
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="hero-stats">
                <div>
                    <h3>100%</h3>
                    <p>Electric</p>
                </div>
                <div>
                    <h3>2</h3>
                    <p>Dòng xe chính</p>
                </div>
                <div>
                    <h3>∞</h3>
                    <p>New Journeys</p>
                </div>
            </div>
        </div>

     <div class="hero-visual">
    <img src="/jetpack_electric_ride/assets/images/vinfast-app.webp"
         alt="Phương tiện điện JETPACK ELECTRIC RIDE"
         loading="lazy">
</div>

    </div>
</section>


<!-- =========================
     ABOUT US & VEHICLE CATEGORIES
========================== -->
<section class="about-us section-padding" id="about-us">
    <div class="container">

        <div class="about-heading">
            <span class="section-tag">WHO WE ARE</span>

            <h2>
                Giới thiệu về <span>chúng tôi.</span>
            </h2>

            <p>
                JETPACK ELECTRIC RIDE đồng hành cùng bạn trên hành trình
                hướng đến tương lai xanh, mang đến những phương tiện
                điện hiện đại, tiện lợi và thân thiện với môi trường.
            </p>
        </div>

        <div id="aboutCarousel"
             class="carousel slide carousel-fade"
             data-bs-ride="carousel"
             data-bs-interval="4500"
             data-bs-pause="false"
             data-bs-wrap="true">

            <div class="carousel-indicators">
                <button type="button" data-bs-target="#aboutCarousel" data-bs-slide-to="0"
                        class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#aboutCarousel" data-bs-slide-to="1"
                        aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#aboutCarousel" data-bs-slide-to="2"
                        aria-label="Slide 3"></button>
            </div>

            <div class="carousel-inner">

                <div class="carousel-item active">
                    <div class="about-slide">
                        <img src="/jetpack_electric_ride/assets/images/vfca-vf8-august-lease-1920x1080.png"
                             alt="Tầm nhìn di chuyển xanh" loading="lazy">
                        <div class="about-slide-overlay">
                            <span>01 / OUR VISION</span>
                            <h3>Hướng đến tương lai xanh</h3>
                            <p>Khuyến khích sử dụng phương tiện điện trong cuộc sống hiện đại.</p>
                        </div>
                    </div>
                </div>

                <div class="carousel-item">
                    <div class="about-slide">
                        <img src="/jetpack_electric_ride/assets/images/technology.webp"
                             alt="Công nghệ xe điện" loading="lazy">
                        <div class="about-slide-overlay">
                            <span>02 / OUR COLLECTION</span>
                            <h3>Đa dạng lựa chọn</h3>
                            <p>Khám phá các dòng ô tô điện và xe máy điện phù hợp với bạn.</p>
                        </div>
                    </div>
                </div>

                <div class="carousel-item">
                    <div class="about-slide">
                        <img src="/jetpack_electric_ride/assets/images/208a2434-enhanced-nr-2-ret-655b97572566f.avif"
                             alt="Di chuyển bền vững" loading="lazy">
                        <div class="about-slide-overlay">
                            <span>03 / OUR COMMITMENT</span>
                            <h3>Di chuyển bền vững</h3>
                            <p>Cùng xây dựng thói quen di chuyển tiện lợi và thân thiện hơn với môi trường.</p>
                        </div>
                    </div>
                </div>

            </div>

            <button class="carousel-control-prev" type="button"
                    data-bs-target="#aboutCarousel" data-bs-slide="prev"
                    aria-label="Ảnh trước">
                <span class="carousel-control-prev-icon"></span>
            </button>

            <button class="carousel-control-next" type="button"
                    data-bs-target="#aboutCarousel" data-bs-slide="next"
                    aria-label="Ảnh tiếp theo">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>

        <div class="about-category-divider">
            <span></span>
            <a href="intro.php" class="explore-more-btn">
                KHÁM PHÁ THÊM
                <i class="fa-solid fa-arrow-right"></i>
            </a>
            <span></span>
        </div>

    </div>
</section>


<!-- =========================
     ELECTRIC CAR ADVANTAGES CAROUSEL
========================== -->

<section id="productCarousel"
         class="carousel slide carousel-fade"
         data-bs-ride="carousel"
         data-bs-interval="3500"
         data-bs-pause="false"
         data-bs-wrap="true">

    <!-- CAROUSEL INDICATORS -->
    <div class="carousel-indicators">
        <button type="button"
                data-bs-target="#productCarousel"
                data-bs-slide-to="0"
                class="active"
                aria-current="true"
                aria-label="Tiết kiệm chi phí"></button>

        <button type="button"
                data-bs-target="#productCarousel"
                data-bs-slide-to="1"
                aria-label="Thân thiện môi trường"></button>

        <button type="button"
                data-bs-target="#productCarousel"
                data-bs-slide-to="2"
                aria-label="Vận hành êm ái"></button>

        <button type="button"
                data-bs-target="#productCarousel"
                data-bs-slide-to="3"
                aria-label="Công nghệ hiện đại"></button>
    </div>

    <div class="carousel-inner">

        <!-- SLIDE 1: COST SAVING -->
        <div class="carousel-item active">
            <div class="product-slide">
                <div class="product-slide-text">
                    <span>SMART SAVING</span>

                    <h2>Tiết kiệm chi phí mỗi hành trình.</h2>

                    <p>
                        Sử dụng điện năng thay cho nhiên liệu truyền thống,
                        giúp tối ưu chi phí vận hành và giảm nhu cầu bảo dưỡng
                        động cơ trong quá trình sử dụng.
                    </p>

                    <a href="product.php" class="slide-button">
                        Khám phá xe điện
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

 <div class="product-slide-image">
    <img src="/jetpack_electric_ride/assets/images/dark-blue-hexagon-digital-hitech-backgroundabstract-shape-shiny-hexagonal-frame-design-concept-converted-recovered_544963-2202.avif"
         alt="Xe điện tiết kiệm chi phí"
         loading="lazy">
</div>

            </div>
        </div>

        <!-- SLIDE 2: ENVIRONMENT -->
        <div class="carousel-item">
            <div class="product-slide">

                <div class="product-slide-text">
                    <span>GREEN LIVING</span>

                    <h2>Di chuyển xanh. Tương lai sạch.</h2>

                    <p>
                        Xe điện không tạo khí thải từ ống xả trong quá trình
                        vận hành, góp phần giảm ô nhiễm không khí tại đô thị
                        và hướng đến lối sống bền vững.
                    </p>

                    <a href="intro.php" class="slide-button">
                        Tìm hiểu thêm
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

     
 <div class="product-slide-image">
    <img src="/jetpack_electric_ride/assets/images/8972183_1583213442_eco friendly.png"
         loading="lazy">
</div>


            </div>
        </div>

        <!-- SLIDE 3: QUIET OPERATION -->
        <div class="carousel-item">
            <div class="product-slide">

                <div class="product-slide-text">
                    <span>SILENT PERFORMANCE</span>

                    <h2>Vận hành êm ái. Tăng trải nghiệm lái.</h2>

                    <p>
                        Động cơ điện hoạt động với độ rung và tiếng ồn thấp,
                        mang đến cảm giác lái nhẹ nhàng và thoải mái hơn
                        trong những chuyến đi hằng ngày.
                    </p>

                    <a href="product.php" class="slide-button">
                        Xem các mẫu xe
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

           <div class="product-slide-image">
    <img src="/jetpack_electric_ride/assets/images/Electric-car.jpg"
         loading="lazy">
</div>


            </div>
        </div>

        <!-- SLIDE 4: TECHNOLOGY -->
        <div class="carousel-item">
            <div class="product-slide">

                <div class="product-slide-text">
                    <span>SMART TECHNOLOGY</span>

                    <h2>Công nghệ hiện đại trong từng chuyển động.</h2>

                    <p>
                        Hệ thống truyền động điện, quản lý pin và các tính năng
                        hỗ trợ thông minh giúp nâng cao trải nghiệm sử dụng
                        và sự tiện lợi trên mỗi hành trình.
                    </p>

                    <a href="pin_tram_sac.php" class="slide-button">
                        Khám phá công nghệ
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

           <div class="product-slide-image">
    <img src="/jetpack_electric_ride/assets/images/0x0.webp"
         loading="lazy">
</div>

            </div>
        </div>

    </div>

    <!-- PREVIOUS BUTTON -->
    <button class="carousel-control-prev"
            type="button"
            data-bs-target="#productCarousel"
            data-bs-slide="prev"
            aria-label="Slide trước">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <!-- NEXT BUTTON -->
    <button class="carousel-control-next"
            type="button"
            data-bs-target="#productCarousel"
            data-bs-slide="next"
            aria-label="Slide tiếp theo">
        <span class="carousel-control-next-icon"></span>
    </button>

</section>

<!-- =========================
     FEATURED ELECTRIC CARS
========================== -->
<section class="products section-padding" id="car-products">
    <div class="container">

        <div class="section-heading">
            <div>
                <span class="section-tag">ELECTRIC CAR COLLECTION</span>
                <h2>Ô tô điện <span>nổi bật.</span></h2>
            </div>

            <a href="product.php" class="view-all">
                Xem tất cả
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <?php if (count($featuredCars) > 0) { ?>
            <div class="product-grid">
                <?php foreach ($featuredCars as $sp) { ?>
                
                    <div class="product-card home-product-card">

                        <div class="product-image home-product-image">
                            <?php if (!empty($sp['HinhAnh'])) { ?>
                                <img src="<?php echo homeProductImage($sp['HinhAnh']); ?>"
                                     alt="<?php echo homeProductText($sp['TenSP']); ?>"
                                     loading="lazy"
                                     onerror="this.style.display='none';this.nextElementSibling.style.display='grid';">
                                <div class="home-image-fallback"><i class="fa-solid fa-car-side"></i></div>
                            <?php } else { ?>
                                <div class="home-image-fallback" style="display:grid;"><i class="fa-solid fa-car-side"></i></div>
                            <?php } ?>
                            <span class="product-type">Ô tô điện</span>
                        </div>

                        <div class="product-info">
                            
                            <span class="product-brand"><?php echo homeProductText($sp['HangXe']); ?></span>
                            <h3><?php echo homeProductText($sp['TenSP']); ?></h3>
                            <div class="product-price">
                                <span>Giá bán từ</span>
                                <h4><?php echo formatPrice($sp['Gia']); ?></h4>
                            </div>
                            <div class="product-bottom">
                                <a href="productdetail.php?id=<?php echo (int)$sp['MaSP']; ?>"
                                   class="product-button">
                                    Xem chi tiết
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="home-product-empty">
                <i class="fa-solid fa-car-side"></i>
                <h3>Chưa có ô tô điện</h3>
                <p>Các sản phẩm ô tô điện đang hiển thị sẽ xuất hiện tại đây.</p>
            </div>
        <?php } ?>

    </div>

    <!-- =========================
     EXPLORE MORE PRODUCTS
========================== -->
<div class="about-category-divider">
    <a href="product.php" class="explore-products-btn">
        Khám phá thêm sản phẩm
        <i class="fa-solid fa-arrow-right"></i>
    </a>
</div>

</section>


<!-- =========================
     ELECTRIC MOTORCYCLE ADVANTAGES CAROUSEL
========================== -->

<section id="productCarousel-2"
         class="carousel slide carousel-fade"
         data-bs-ride="carousel"
         data-bs-interval="3500"
         data-bs-pause="false"
         data-bs-wrap="true">

    <!-- CAROUSEL INDICATORS -->
    <div class="carousel-indicators">
        <button type="button"
                data-bs-target="#productCarousel-2"
                data-bs-slide-to="0"
                class="active"
                aria-current="true"
                aria-label="Linh hoạt di chuyển"></button>

        <button type="button"
                data-bs-target="#productCarousel-2"
                data-bs-slide-to="1"
                aria-label="Dễ dàng đỗ xe"></button>

        <button type="button"
                data-bs-target="#productCarousel-2"
                data-bs-slide-to="2"
                aria-label="Tăng tốc mượt mà"></button>

        <button type="button"
                data-bs-target="#productCarousel-2"
                data-bs-slide-to="3"
                aria-label="Tiện lợi mỗi ngày"></button>
    </div>

    <div class="carousel-inner">

        <!-- SLIDE 1: FLEXIBLE MOVEMENT -->
        <div class="carousel-item active">
            <div class="product-slide-2">

                <div class="product-slide-text-2">
                    <span>FLEXIBLE CITY RIDING</span>

                    <h2>Linh hoạt trên mọi nẻo đường.</h2>

                    <p>
                        Thiết kế gọn gàng giúp xe máy điện dễ dàng di chuyển
                        qua những con phố đông đúc, ngõ nhỏ và khu vực đô thị,
                        phù hợp với nhịp sống năng động.
                    </p>

                    <a href="product.php" class="slide-button-2">
                        Khám phá xe máy điện
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                 <div class="product-slide-image">
    <img src="/jetpack_electric_ride/assets/images/Docify_8ff86a6e-a4fe-4bd4-8c77-e091f4647412.avif"
         loading="lazy">
</div>

            </div>
        </div>

        <!-- SLIDE 2: EASY PARKING -->
        <div class="carousel-item">
            <div class="product-slide-2">

                <div class="product-slide-text-2">
                    <span>COMPACT & CONVENIENT</span>

                    <h2>Nhỏ gọn. Dễ dàng đỗ xe.</h2>

                    <p>
                        Kiểu dáng gọn nhẹ giúp việc dắt xe, quay đầu và
                        tìm chỗ đỗ trở nên thuận tiện hơn, đặc biệt tại
                        những khu vực có không gian hạn chế.
                    </p>

                    <a href="product.php" class="slide-button-2">
                        Tìm mẫu xe phù hợp
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
               <div class="product-slide-image">
    <img src="/jetpack_electric_ride/assets/images/the_electric_motorcycle_market_is_booming_offering_a_wide_variety_of_models_and_types._1.webp"
         loading="lazy">
</div>

            </div>
        </div>

        <!-- SLIDE 3: SMOOTH ACCELERATION -->
        <div class="carousel-item">
            <div class="product-slide-2">

                <div class="product-slide-text-2">
                    <span>SMOOTH ACCELERATION</span>

                    <h2>Tăng tốc mượt mà. Làm chủ hành trình.</h2>

                    <p>
                        Động cơ điện cung cấp mô-men xoắn tức thời,
                        giúp xe phản hồi nhanh khi tăng tốc và mang lại
                        cảm giác di chuyển linh hoạt trong phố.
                    </p>

                    <a href="product.php" class="slide-button-2">
                        Xem các dòng xe
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
               <div class="product-slide-image">
    <img src="/jetpack_electric_ride/assets/images/1795081909843_rasad-1_6afec277baecd.webp"
         loading="lazy">
</div>

            </div>
        </div>

        <!-- SLIDE 4: DAILY CONVENIENCE -->
        <div class="carousel-item">
            <div class="product-slide-2">

                <div class="product-slide-text-2">
                    <span>EVERYDAY COMPANION</span>

                    <h2>Người bạn đồng hành mỗi ngày.</h2>

                    <p>
                        Phù hợp cho những chuyến đi học, đi làm,
                        mua sắm và di chuyển hằng ngày. Xe máy điện
                        mang đến giải pháp đi lại tiện lợi cho cuộc sống hiện đại.
                    </p>

                    <a href="product.php" class="slide-button-2">
                        Khám phá ngay
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
               <div class="product-slide-image">
    <img src="/jetpack_electric_ride/assets/images/f96854bbf91976472f08-read-only-1768527748401537474080-1768552216491930666724.webp"
         loading="lazy">
</div>

            </div>
        </div>

    </div>

    <!-- PREVIOUS BUTTON -->
    <button class="carousel-control-prev"
            type="button"
            data-bs-target="#productCarousel-2"
            data-bs-slide="prev"
            aria-label="Slide trước">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <!-- NEXT BUTTON -->
    <button class="carousel-control-next"
            type="button"
            data-bs-target="#productCarousel-2"
            data-bs-slide="next"
            aria-label="Slide tiếp theo">
        <span class="carousel-control-next-icon"></span>
    </button>

</section>


<!-- =========================
     FEATURED ELECTRIC MOTORCYCLES
========================== -->
<section class="products section-padding" id="bike-products">
    <div class="container">

        <div class="section-heading">
            <div>
                <span class="section-tag">ELECTRIC MOTORCYCLE COLLECTION</span>
                <h2>Xe máy điện <span>nổi bật.</span></h2>
            </div>

            <a href="product.php?type=Xe%20máy%20điện" class="view-all">
                Xem tất cả
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <?php if (count($featuredMotorcycles) > 0) { ?>
            <div class="product-grid">
                <?php foreach ($featuredMotorcycles as $sp) { ?>
                    <div class="product-card home-product-card">

                        <div class="product-image home-product-image">
                            <?php if (!empty($sp['HinhAnh'])) { ?>
                                <img src="<?php echo homeProductImage($sp['HinhAnh']); ?>"
                                     alt="<?php echo homeProductText($sp['TenSP']); ?>"
                                     loading="lazy"
                                     onerror="this.style.display='none';this.nextElementSibling.style.display='grid';">
                                <div class="home-image-fallback"><i class="fa-solid fa-motorcycle"></i></div>
                            <?php } else { ?>
                                <div class="home-image-fallback" style="display:grid;"><i class="fa-solid fa-motorcycle"></i></div>
                            <?php } ?>
                            <span class="product-type">Xe máy điện</span>
                        </div>

                        <div class="product-info">
                            <span class="product-brand"><?php echo homeProductText($sp['HangXe']); ?></span>
                            <h3><?php echo homeProductText($sp['TenSP']); ?></h3>
                            <div class="product-price">
                                <span>Giá bán từ</span>
                                <h4><?php echo formatPrice($sp['Gia']); ?></h4>
                            </div>
                            <div class="product-bottom">
                                <a href="productdetail.php?id=<?php echo (int)$sp['MaSP']; ?>"
                                   class="product-button">
                                    Xem chi tiết
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="home-product-empty">
                <i class="fa-solid fa-motorcycle"></i>
                <h3>Chưa có xe máy điện</h3>
                <p>Các sản phẩm xe máy điện đang hiển thị sẽ xuất hiện tại đây.</p>
            </div>
        <?php } ?>

    </div>


<!-- =========================
     EXPLORE MORE PRODUCTS
========================== -->
<div class="about-category-divider">
    <a href="product.php" class="explore-products-btn">
        Khám phá thêm sản phẩm
        <i class="fa-solid fa-arrow-right"></i>
    </a>
</div>

</section>


<!-- =========================
     VEHICLE SHOWCASE
========================== -->
<section class="vehicle-showcase" id="categories">

    <div class="container">

        <!-- SECTION HEADING -->
        <div class="showcase-heading">
            <span class="section-tag">DISCOVER YOUR NEXT RIDE</span>

            <h2>
                Find your <span>freedom.</span>
            </h2>

            <p>
                Hai dòng xe điện. Một tương lai di chuyển xanh hơn.
                Khám phá phương tiện phù hợp với hành trình của bạn.
            </p>
        </div>

        <!-- VEHICLE SHOWCASE LIST -->
        <div class="vehicle-showcase-list">

            <!-- ELECTRIC CARS -->
            <div class="vehicle-showcase-item car-showcase">

                <div class="showcase-image">
                    <img src="/jetpack_electric_ride/assets/images/111778-electric-car.png"
                         alt="Ô tô điện"
                         loading="lazy">
                </div>

                <div class="showcase-overlay"></div>

                <div class="showcase-content">
                    <span class="showcase-number">01 / ELECTRIC CARS</span>

                    <h3>Ô tô điện</h3>

                    <p>
                        Không gian tiện nghi, công nghệ hiện đại
                        và trải nghiệm lái xe đầy cảm hứng.
                    </p>

                    <a href="product.php?type=Ô%20tô%20điện"
                       class="showcase-btn">
                        KHÁM PHÁ Ô TÔ ĐIỆN
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>


            </div>


            <!-- ELECTRIC MOTORBIKES -->
            <div class="vehicle-showcase-item bike-showcase">

                <div class="showcase-image">
                    <img src="/jetpack_electric_ride/assets/images/cool-motorcycle.png"
                         alt="Xe máy điện"
                         loading="lazy">
                </div>

                <div class="showcase-overlay"></div>

                <div class="showcase-content">
                    <span class="showcase-number">02 / ELECTRIC MOTORBIKES</span>

                    <h3>Xe máy điện</h3>

                    <p>
                        Nhỏ gọn, linh hoạt và tiết kiệm,
                        sẵn sàng đồng hành trên mọi cung đường.
                    </p>

                    <a href="product.php?type=Xe%20máy%20điện"
                       class="showcase-btn">
                        KHÁM PHÁ XE MÁY ĐIỆN
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>


            </div>

        </div>

        <!-- BOTTOM NOTE -->
        <div class="showcase-footer">
            <span>JETPACK ELECTRIC RIDE</span>
            <span>MOVE TOWARDS A GREENER FUTURE.</span>
        </div>

    </div>

</section>



<!-- =========================
     FEATURED ACCESSORIES
========================== -->

<section class="featured-accessories section-padding">
    <div class="featured-accessories-container">

        <div class="featured-accessories-heading">
            <div>
                <span class="section-tag">JETPACK ACCESSORIES</span>

                <h2>
                    Phụ kiện <span>nổi bật.</span>
                </h2>

                <p>
                    Hoàn thiện trải nghiệm di chuyển với những phụ kiện
                    tiện ích dành cho phương tiện điện của bạn.
                </p>
            </div>

            <a href="accessory.php" class="featured-accessories-viewall">
                Xem tất cả phụ kiện
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <?php if (!empty($featuredAccessories)): ?>

            <div class="featured-accessories-grid">

                <?php foreach ($featuredAccessories as $item): ?>

                    <a href="accessorydetail.php?id=<?= (int)$item['MaPK'] ?>"
                       class="featured-accessory-card">

                        <div class="featured-accessory-image">

                            <?php if (!empty($item['HinhAnh'])): ?>

                                <img
                                    src="<?= escapeHTML($item['HinhAnh']) ?>"
                                    alt="<?= escapeHTML($item['TenPK']) ?>"
                                    loading="lazy"
                                >

                            <?php else: ?>

                                <i class="fa-regular fa-image"></i>

                            <?php endif; ?>

                            <?php if ((int)$item['SoLuong'] > 0): ?>
                                <span class="featured-accessory-badge">
                                    NỔI BẬT
                                </span>
                            <?php else: ?>
                                <span class="featured-accessory-badge out-of-stock">
                                    TẠM HẾT HÀNG
                                </span>
                            <?php endif; ?>

                        </div>

                        <div class="featured-accessory-info">

                            <span class="featured-accessory-category">
                                <?= escapeHTML($item['DanhMuc']) ?>
                            </span>

                            <h3>
                                <?= escapeHTML($item['TenPK']) ?>
                            </h3>

                            <div class="featured-accessory-price">

                                <strong>
                                    <?= formatPrice($item['Gia']) ?>
                                </strong>

                                <?php if (
                                    !empty($item['GiaCu']) &&
                                    $item['GiaCu'] > $item['Gia']
                                ): ?>

                                    <del>
                                        <?= formatPrice($item['GiaCu']) ?>
                                    </del>

                                <?php endif; ?>

                            </div>

                            <div class="featured-accessory-link">
                                Khám phá sản phẩm
                                <i class="fa-solid fa-arrow-right"></i>
                            </div>

                        </div>

                    </a>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="featured-accessories-empty">
                <i class="fa-solid fa-box-open"></i>
                <h3>Chưa có phụ kiện nổi bật</h3>
                <p>Các sản phẩm phụ kiện sẽ được cập nhật sớm.</p>
            </div>

        <?php endif; ?>

    </div>
</section>


<!-- =========================
     WHY JETPACK
========================== -->
<section class="about section-padding" id="about">
    <div class="container about-content">

        <div class="about-icon">
            <i class="fa-solid fa-bolt"></i>
        </div>

        <div class="about-text">
            <span class="section-tag">WHY JETPACK?</span>

            <h2>
                Không chỉ là phương tiện.
                <span>Đó là phong cách sống.</span>
            </h2>

            <p>
                JETPACK ELECTRIC RIDE hướng đến những
                giải pháp di chuyển hiện đại, tiện lợi
                và thân thiện với môi trường.
            </p>

            <a href="intro.php" class="btn-primary">
                Tìm hiểu về chúng tôi
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

    </div>
</section>


<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>

</body>
</html>

