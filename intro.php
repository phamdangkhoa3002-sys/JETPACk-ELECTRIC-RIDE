
<?php
require_once __DIR__ . '/includes/header.php';
?>

<style>
/* =========================
   INTRODUCTION PAGE
========================= */


/* =========================
   INTRO HERO BACKGROUND
========================= */


/* =========================
   INTRO HERO
========================= */

.intro-hero {
    position: relative;
    min-height: 550px;

    display: flex;
    align-items: center;
    justify-content: center;

    background-image: url('/jetpack_electric_ride/assets/images/thumbup.png');
    background-size: cover;
    background-position: 40% center;
    background-repeat: no-repeat;

    overflow: hidden;
    text-align: center;
}

/* Dark overlay + black vignette */
.intro-hero-overlay {
    position: absolute;
    inset: 0;
    z-index: 1;

    background:
        radial-gradient(
            ellipse at center,
            rgba(0, 0, 0, 0.12) 15%,
            rgba(0, 0, 0, 0.35) 50%,
            rgba(0, 0, 0, 0.95) 100%
        ),
        linear-gradient(
            rgba(0, 0, 0, 0.25),
            rgba(0, 0, 0, 0.25)
        );
}

/* Centered text */
.intro-hero-content {
    position: relative;
    z-index: 2;

    width: 100%;
    max-width: 950px;
    padding: 80px 25px;

    margin: auto;
    text-align: center;
    color: #FFFFFF;
}

.intro-tag {
    display: inline-block;
    color: #14E5F9;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 3px;
    margin-bottom: 22px;
}

.intro-hero-content h1 {
    color: #FFFFFF;
    font-size: clamp(32px, 5vw, 58px);
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 25px;
}

.intro-hero-content h1 span {
    display: block;
    color: #14E5F9;
}

.intro-hero-content p {
    max-width: 720px;
    margin: 0 auto;

    color: rgba(255, 255, 255, 0.88);
    font-size: 17px;
    line-height: 1.8;
}

/* Mobile */
@media (max-width: 768px) {
    .intro-hero {
        min-height: 500px;
        background-position: 40% center;
    }

    .intro-hero-content {
        padding: 65px 20px;
    }

    .intro-hero-content p {
        font-size: 15px;
    }
}


/* Mobile */
@media (max-width: 768px) {
    .intro-hero {
        min-height: 450px;
        padding: 75px 25px;
        background-position: center;
    }

    .intro-hero p {
        font-size: 15px;
    }
}

/* GENERAL SECTION */

.intro-section {
    padding: 90px 8%;
}

.intro-container {
    max-width: 1200px;
    margin: auto;
}

.intro-section-tag {
    display: block;
    color: #00B8D4;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 3px;
    margin-bottom: 15px;
}

.intro-section h2 {
    font-size: clamp(28px, 4vw, 42px);
    font-weight: 800;
    line-height: 1.3;
    margin-bottom: 22px;
}

.intro-section h2 span {
    color: #00B8D4;
}

.intro-section p {
    color: #687782;
    font-size: 15px;
    line-height: 1.9;
}

/* ABOUT US */

.intro-about {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 65px;
}

.intro-about-visual {
    min-height: 380px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
    border-radius: 18px;
    background: linear-gradient(135deg, #E8FCFF, #C9F7FC);
}

.intro-about-visual i {
    font-size: 130px;
    color: #9af1ff;
    opacity: 0.85;
}

.intro-about-visual::after {
    position: absolute;
    bottom: 25px;
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 4px;
    color: #172B3A;
    opacity: 0.65;
}

/* MISSION & VISION */

.intro-purpose {
    background: #F5FAFC;
}

.intro-purpose-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
}

.intro-purpose-card {
    padding: 40px;
    background: #FFFFFF;
    border: 1px solid #E5EFF2;
    border-radius: 15px;
    transition: 0.3s ease;
}

.intro-purpose-card:hover {
    transform: translateY(-6px);
    border-color: #14E5F9;
    box-shadow: 0 15px 35px rgba(23, 43, 58, 0.07);
}

.intro-purpose-card i {
    font-size: 35px;
    color: #00B8D4;
    margin-bottom: 25px;
}

.intro-purpose-card h3 {
    font-size: 23px;
    font-weight: 800;
    margin-bottom: 15px;
}

/* CORE VALUES */

.intro-values-heading {
    text-align: center;
    max-width: 700px;
    margin: 0 auto 50px;
}

.intro-values-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.intro-value-card {
    text-align: center;
    padding: 35px 25px;
    border-radius: 15px;
    background: #F5FAFC;
    transition: 0.3s ease;
}

.intro-value-card:hover {
    transform: translateY(-6px);
    background: #E9FAFC;
}

.intro-value-card i {
    font-size: 38px;
    color: #00B8D4;
    margin-bottom: 20px;
}

.intro-value-card h3 {
    font-size: 19px;
    font-weight: 800;
    margin-bottom: 12px;
}


/* =========================
   FINAL CTA
========================= */

.intro-cta {
    position: relative;
    isolation: isolate;
    overflow: hidden;

    padding: 85px 20px;
    text-align: center;
    color: #FFFFFF;

    background-image: url('/jetpack_electric_ride/assets/images/snapgram.io_nm8xxyvjo3yv.jpg');
    background-size: cover;
    background-position: center 60%;
    background-repeat: no-repeat;
}

/* DARK GRADIENT OVERLAY */
.intro-cta-overlay {
    position: absolute;
    inset: 0;
    z-index: -1;
    pointer-events: none;

    background:
        radial-gradient(
            ellipse at center,
            rgba(0, 0, 0, 0.15) 10%,
            rgba(0, 0, 0, 0.45) 55%,
            rgba(0, 0, 0, 0.95) 100%
        ),
        rgba(0, 0, 0, 0.25);
}

/* CONTENT */
.intro-cta > *:not(.intro-cta-overlay) {
    position: relative;
    z-index: 1;
}

.intro-cta h2 {
    font-size: clamp(28px, 4vw, 42px);
    font-weight: 800;
    margin-bottom: 18px;
}

.intro-cta h2 span {
    color: #14E5F9;
}

.intro-cta p {
    color: #B9C7CE;
    margin-bottom: 30px;
    line-height: 1.8;
}

.intro-cta a {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 14px 30px;
    border-radius: 50px;
    background: #14E5F9;
    color: #080D12;
    text-decoration: none;
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 1px;
    transition: 0.3s ease;
}

.intro-cta a:hover {
    background: #FFFFFF;
    transform: translateY(-3px);
}

/* RESPONSIVE */

@media (max-width: 768px) {
    .intro-section {
        padding: 65px 6%;
    }

    .intro-about {
        grid-template-columns: 1fr;
        gap: 35px;
    }

    .intro-about-visual {
        min-height: 280px;
    }

    .intro-purpose-grid {
        grid-template-columns: 1fr;
    }

    .intro-values-grid {
        grid-template-columns: 1fr;
    }

    .intro-hero {
        min-height: 400px;
        padding: 80px 20px;
    }
}
</style>

<main class="intro-page">

    <!-- =========================
         HERO
    ========================== -->
<section class="intro-hero">

    <span class="intro-hero-overlay"></span>

    <div class="intro-hero-content">

        <span class="intro-tag">
            ABOUT JETPACK ELECTRIC RIDE
        </span>

        <h1>
            DI CHUYỂN THÔNG MINH.
            <span>SỐNG XANH MỖI NGÀY.</span>
        </h1>

        <p>
            Chào mừng bạn đến với JETPACK ELECTRIC RIDE.
            Cùng khám phá những giải pháp di chuyển bằng điện,
            hướng đến một tương lai hiện đại, tiện lợi và bền vững hơn.
        </p>

    </div>

</section>


    <!-- =========================
         ABOUT US
    ========================== -->

    <section class="intro-section">

        <div class="intro-container intro-about">

            <div class="intro-about-visual">

    <img src="/jetpack_electric_ride/assets/images/logo.png">

            </div>

            <div class="intro-about-content">

                <span class="intro-section-tag">
                    WHO WE ARE
                </span>

                <h2>
                    Về <span>chúng tôi.</span>
                </h2>

                <p>
                    JETPACK ELECTRIC RIDE là website giới thiệu và
                    kinh doanh các phương tiện di chuyển sử dụng năng lượng điện,
                    bao gồm ô tô điện và xe máy điện.
                </p>

                <p>
                    Chúng tôi hướng đến việc mang lại một không gian trực tuyến
                    giúp khách hàng dễ dàng tìm hiểu thông tin sản phẩm,
                    tham khảo thông số kỹ thuật, khám phá các thiết kế
                    và lựa chọn phương tiện phù hợp với nhu cầu của mình.
                </p>

                <p>
                    Với định hướng phát triển gắn liền cùng xu hướng
                    giao thông hiện đại, JETPACK ELECTRIC RIDE mong muốn
                    góp phần lan tỏa lối sống xanh và nâng cao trải nghiệm
                    di chuyển trong cuộc sống hằng ngày.
                </p>

            </div>

        </div>

    </section>


    <!-- =========================
         MISSION & VISION
    ========================== -->

    <section class="intro-section intro-purpose">

        <div class="intro-container">

            <div class="intro-purpose-grid">

                <div class="intro-purpose-card">

                    <i class="fa-solid fa-bullseye"></i>

                    <h3>Sứ mệnh</h3>

                    <p>
                        Cung cấp thông tin sản phẩm rõ ràng, trực quan
                        và thuận tiện, giúp khách hàng tiếp cận các phương tiện
                        điện một cách dễ dàng hơn. Đồng thời, khuyến khích
                        xu hướng sử dụng phương tiện thân thiện với môi trường.
                    </p>

                </div>


                <div class="intro-purpose-card">

                    <i class="fa-solid fa-eye"></i>

                    <h3>Tầm nhìn</h3>

                    <p>
                        Hướng đến việc xây dựng một nền tảng trực tuyến
                        hiện đại, nơi khách hàng có thể khám phá, tìm hiểu
                        và lựa chọn các phương tiện điện phù hợp,
                        góp phần thúc đẩy xu hướng giao thông xanh trong tương lai.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- =========================
         CORE VALUES
    ========================== -->

    <section class="intro-section">

        <div class="intro-container">

            <div class="intro-values-heading">

                <span class="intro-section-tag">
                    OUR CORE VALUES
                </span>

                <h2>
                    Giá trị <span>cốt lõi.</span>
                </h2>

                <p>
                    Những giá trị định hướng cho cách chúng tôi xây dựng
                    và phát triển JETPACK ELECTRIC RIDE.
                </p>

            </div>


            <div class="intro-values-grid">

                <div class="intro-value-card">

                    <i class="fa-solid fa-lightbulb"></i>

                    <h3>Đổi mới</h3>

                    <p>
                        Không ngừng cập nhật xu hướng công nghệ
                        và mang đến trải nghiệm tìm hiểu sản phẩm hiện đại.
                    </p>

                </div>


                <div class="intro-value-card">

                    <i class="fa-solid fa-leaf"></i>

                    <h3>Bền vững</h3>

                    <p>
                        Hướng đến những giải pháp di chuyển sử dụng năng lượng điện,
                        góp phần xây dựng môi trường sống xanh hơn.
                    </p>

                </div>


                <div class="intro-value-card">

                    <i class="fa-solid fa-handshake"></i>

                    <h3>Tận tâm</h3>

                    <p>
                        Đề cao sự rõ ràng, thuận tiện và trải nghiệm
                        của khách hàng trong quá trình tìm hiểu sản phẩm.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- =========================
         FINAL CTA
    ========================== -->

    <section class="intro-cta">

        <span class="intro-cta-overlay"></span>

        <h2>
            KHÁM PHÁ TƯƠNG LAI
            <span>DI CHUYỂN.</span>
        </h2>

        <p>
            Tìm hiểu những mẫu xe điện và lựa chọn hành trình
            phù hợp với phong cách của bạn.
        </p>

        <a href="product.php">
            KHÁM PHÁ SẢN PHẨM
            <i class="fa-solid fa-arrow-right"></i>
        </a>

    </section>

</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
