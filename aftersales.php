<?php
require_once __DIR__ . '/includes/header.php';
?>

<style>
/* =========================================
   AFTER-SALES PAGE
   Styles are scoped to avoid changing other pages.
========================================= */

.after-sales-page {
    color: #172B3A;
    background: #FFFFFF;
    overflow: hidden;
}

.after-sales-page * {
    box-sizing: border-box;
}

.after-sales-page a {
    text-decoration: none;
}

.as-container {
    width: min(1180px, calc(100% - 40px));
    margin: 0 auto;
}

.as-hero {
    position: relative;
    min-height: 520px;
    display: flex;
    align-items: center;
    color: #FFFFFF;
    background:
        linear-gradient(90deg, rgba(5, 15, 23, .96) 0%, rgba(5, 15, 23, .83) 48%, rgba(5, 15, 23, .25) 100%),
        url("/jetpack_electric_ride/assets/images/aftersale.png") center/cover no-repeat, #101D27;
    background-position: center 100%;

}

.as-hero-content {
    max-width: 680px;
    padding: 90px 0;
}

.as-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: #14E5F9;
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.as-eyebrow::before {
    content: "";
    width: 32px;
    height: 2px;
    background: #14E5F9;
}

.as-hero h1 {
    margin: 22px 0 18px;
    max-width: 650px;
    color: #FFFFFF;
    font-size: clamp(38px, 6vw, 68px);
    line-height: 1.04;
    font-weight: 850;
    letter-spacing: -1.8px;
}

.as-hero h1 span {
    color: #14E5F9;
}

.as-hero p {
    max-width: 570px;
    color: rgba(255,255,255,.78);
    font-size: 17px;
    line-height: 1.8;
}

.as-hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    margin-top: 30px;
}

.as-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    min-height: 48px;
    padding: 13px 23px;
    border: 1px solid #14E5F9;
    border-radius: 4px;
    background: #14E5F9;
    color: #10232D;
    font-size: 13px;
    font-weight: 800;
    letter-spacing: .5px;
    transition: .25s ease;
}

.as-btn:hover {
    background: #FFFFFF;
    border-color: #FFFFFF;
    color: #10232D;
    transform: translateY(-2px);
}

.as-btn-outline {
    background: transparent;
    color: #FFFFFF;
    border-color: rgba(255,255,255,.55);
}

.as-btn-outline:hover {
    background: #FFFFFF;
    color: #10232D;
    border-color: #FFFFFF;
}

.as-intro {
    padding: 85px 0 35px;
    text-align: center;
}

.as-section-tag {
    color: #00B8D4;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.as-intro h2,
.as-section-heading h2 {
    margin: 13px 0;
    color: #172B3A;
    font-size: clamp(28px, 4vw, 42px);
    font-weight: 850;
    letter-spacing: -1px;
}

.as-intro p,
.as-section-heading p {
    max-width: 720px;
    margin: 0 auto;
    color: #687782;
    font-size: 16px;
    line-height: 1.8;
}

.as-services {
    padding: 45px 0 90px;
}

.as-service-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
    margin-top: 42px;
}

.as-service-card {
    min-height: 230px;
    padding: 30px;
    border: 1px solid #E5EEF1;
    border-radius: 10px;
    background: #FFFFFF;
    box-shadow: 0 12px 35px rgba(23,43,58,.05);
    transition: .25s ease;
}

.as-service-card:hover {
    border-color: #14E5F9;
    transform: translateY(-5px);
    box-shadow: 0 18px 40px rgba(23,43,58,.09);
}

.as-service-icon {
    display: grid;
    place-items: center;
    width: 54px;
    height: 54px;
    margin-bottom: 22px;
    border-radius: 12px;
    background: #E8FCFE;
    color: #009FB8;
    font-size: 23px;
}

.as-service-card h3 {
    margin: 0 0 10px;
    color: #172B3A;
    font-size: 19px;
    font-weight: 800;
}

.as-service-card p {
    margin: 0;
    color: #687782;
    font-size: 14px;
    line-height: 1.75;
}

.as-process {
    padding: 85px 0;
    background: #F5FAFC;
}

.as-section-heading {
    text-align: center;
}

.as-steps {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
    margin-top: 48px;
}

.as-step {
    position: relative;
    padding: 30px;
    border-radius: 9px;
    background: #FFFFFF;
    border: 1px solid #E6EFF2;
}

.as-step-number {
    display: inline-block;
    margin-bottom: 20px;
    color: #00B8D4;
    font-size: 34px;
    line-height: 1;
    font-weight: 900;
}

.as-step h3 {
    margin: 0 0 10px;
    font-size: 19px;
    font-weight: 800;
}

.as-step p {
    margin: 0;
    color: #687782;
    font-size: 14px;
    line-height: 1.75;
}

.as-warranty {
    padding: 90px 0;
}

.as-warranty-panel {
    display: grid;
    grid-template-columns: 1.1fr .9fr;
    gap: 45px;
    align-items: center;
    padding: 55px;
    border-radius: 12px;
    background: #10232D;
    color: #FFFFFF;
}

.as-warranty-panel h2 {
    margin: 13px 0 16px;
    color: #FFFFFF;
    font-size: clamp(27px, 4vw, 40px);
    font-weight: 850;
}

.as-warranty-panel p {
    color: rgba(255,255,255,.72);
    line-height: 1.8;
}

.as-warranty-list {
    display: grid;
    gap: 14px;
}

.as-warranty-item {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    padding: 16px;
    border: 1px solid rgba(255,255,255,.13);
    border-radius: 7px;
    color: rgba(255,255,255,.88);
    line-height: 1.6;
}

.as-warranty-item i {
    margin-top: 4px;
    color: #14E5F9;
}

.as-faq {
    padding: 80px 0 90px;
    background: #F5FAFC;
}

.as-faq-list {
    max-width: 850px;
    margin: 40px auto 0;
}

.as-faq details {
    margin-bottom: 12px;
    padding: 20px 23px;
    border: 1px solid #E2ECEF;
    border-radius: 7px;
    background: #FFFFFF;
}

.as-faq summary {
    position: relative;
    padding-right: 25px;
    color: #172B3A;
    font-weight: 800;
    cursor: pointer;
    list-style: none;
}

.as-faq summary::-webkit-details-marker {
    display: none;
}

.as-faq summary::after {
    content: "+";
    position: absolute;
    top: -4px;
    right: 0;
    color: #00B8D4;
    font-size: 24px;
}

.as-faq details[open] summary::after {
    content: "−";
}

.as-faq details p {
    margin: 15px 0 0;
    color: #687782;
    font-size: 14px;
    line-height: 1.8;
}

.as-contact {
    padding: 85px 0;
    text-align: center;
}

.as-contact-box {
    max-width: 800px;
    margin: 0 auto;
}

.as-contact h2 {
    margin: 13px 0;
    color: #172B3A;
    font-size: clamp(28px, 4vw, 42px);
    font-weight: 850;
}

.as-contact p {
    margin: 0 auto 25px;
    color: #687782;
    line-height: 1.8;
}

.as-contact-note {
    margin-top: 17px !important;
    font-size: 12px;
}

@media (max-width: 900px) {
    .as-service-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .as-warranty-panel {
        grid-template-columns: 1fr;
        padding: 38px;
    }
}

@media (max-width: 650px) {
    .as-hero {
        min-height: 480px;
        background-position: 62% center;
    }

    .as-hero-content {
        padding: 75px 0;
    }

    .as-hero p {
        font-size: 15px;
    }

    .as-service-grid,
    .as-steps {
        grid-template-columns: 1fr;
    }

    .as-intro,
    .as-services,
    .as-process,
    .as-warranty,
    .as-faq,
    .as-contact {
        padding-top: 60px;
        padding-bottom: 60px;
    }

    .as-warranty-panel {
        padding: 27px;
    }

    .as-btn {
        width: 100%;
    }
}
</style>

<main class="after-sales-page">

    <!-- =========================================
         HERO
    ========================================== -->
    <section class="as-hero">
        <div class="as-container">
            <div class="as-hero-content">
                <span class="as-eyebrow">JETPACK AFTER-SALES CARE</span>

                <h1>
                    WE’RE HERE<br>
                    AFTER THE <span>RIDE.</span>
                </h1>

                <p>
                    Hành trình của bạn không dừng lại sau khi mua xe.
                    JETPACK ELECTRIC RIDE luôn đồng hành cùng bạn trong
                    quá trình sử dụng, bảo dưỡng và chăm sóc phương tiện.
                </p>

                <div class="as-hero-actions">
                    <a href="#as-services" class="as-btn">
                        KHÁM PHÁ DỊCH VỤ
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <a href="#as-contact" class="as-btn as-btn-outline">
                        LIÊN HỆ HỖ TRỢ
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================
         INTRO
    ========================================== -->
    <section class="as-intro">
        <div class="as-container">
            <span class="as-section-tag">CARE BEYOND THE PURCHASE</span>

            <h2>Chăm sóc tận tâm. An tâm trên mọi hành trình.</h2>

            <p>
                Chúng tôi tin rằng trải nghiệm sở hữu xe điện cần được hỗ trợ
                xuyên suốt. Từ kiểm tra định kỳ đến tư vấn bảo hành, mọi thông
                tin đều được trình bày rõ ràng để bạn dễ dàng tìm được sự hỗ trợ
                phù hợp.
            </p>
        </div>
    </section>

    <!-- =========================================
         SERVICE OPTIONS
    ========================================== -->
    <section class="as-services" id="as-services">
        <div class="as-container">
            <div class="as-section-heading">
                <span class="as-section-tag">OUR SUPPORT SERVICES</span>
                <h2>Dịch vụ hậu mãi</h2>
                <p>
                    Những hỗ trợ cần thiết giúp phương tiện của bạn luôn
                    trong trạng thái vận hành tốt.
                </p>
            </div>

            <div class="as-service-grid">

                <article class="as-service-card">
                    <div class="as-service-icon">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </div>
                    <h3>Bảo dưỡng định kỳ</h3>
                    <p>
                        Kiểm tra tổng quát và bảo dưỡng theo khuyến nghị
                        của nhà sản xuất để duy trì khả năng vận hành ổn định.
                    </p>
                </article>

                <article class="as-service-card">
                    <div class="as-service-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3>Chính sách bảo hành</h3>
                    <p>
                        Hỗ trợ tra cứu thông tin bảo hành và hướng dẫn
                        khách hàng về các điều kiện áp dụng.
                    </p>
                </article>

                <article class="as-service-card">
                    <div class="as-service-icon">
                        <i class="fa-solid fa-toolbox"></i>
                    </div>
                    <h3>Sửa chữa kỹ thuật</h3>
                    <p>
                        Tiếp nhận thông tin về sự cố và hướng dẫn khách hàng
                        tìm kiếm phương án kiểm tra, sửa chữa phù hợp.
                    </p>
                </article>

                <article class="as-service-card">
                    <div class="as-service-icon">
                        <i class="fa-solid fa-battery-full"></i>
                    </div>
                    <h3>Tư vấn pin và sạc</h3>
                    <p>
                        Chia sẻ hướng dẫn sử dụng, sạc và bảo quản pin
                        nhằm hỗ trợ kéo dài tuổi thọ thiết bị.
                    </p>
                </article>

                <article class="as-service-card">
                    <div class="as-service-icon">
                        <i class="fa-solid fa-gears"></i>
                    </div>
                    <h3>Phụ tùng và phụ kiện</h3>
                    <p>
                        Tư vấn lựa chọn phụ tùng, phụ kiện tương thích
                        với từng dòng xe.
                    </p>
                </article>

                <article class="as-service-card">
                    <div class="as-service-icon">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <h3>Hỗ trợ khách hàng</h3>
                    <p>
                        Giải đáp thắc mắc trong quá trình sử dụng và
                        tiếp nhận các yêu cầu hỗ trợ sau mua hàng.
                    </p>
                </article>

            </div>
        </div>
    </section>

    <!-- =========================================
         HOW IT WORKS
    ========================================== -->
    <section class="as-process">
        <div class="as-container">
            <div class="as-section-heading">
                <span class="as-section-tag">SIMPLE SUPPORT PROCESS</span>
                <h2>Nhận hỗ trợ chỉ với 3 bước</h2>
                <p>
                    Quy trình đơn giản giúp bạn biết mình cần làm gì
                    khi cần hỗ trợ sau khi mua xe.
                </p>
            </div>

            <div class="as-steps">
                <article class="as-step">
                    <span class="as-step-number">01</span>
                    <h3>Liên hệ với chúng tôi</h3>
                    <p>
                        Chuẩn bị thông tin xe và mô tả vấn đề bạn đang gặp phải,
                        sau đó liên hệ bộ phận hỗ trợ.
                    </p>
                </article>

                <article class="as-step">
                    <span class="as-step-number">02</span>
                    <h3>Tiếp nhận yêu cầu</h3>
                    <p>
                        Nhân viên tiếp nhận thông tin, tư vấn hướng xử lý
                        và hướng dẫn các bước tiếp theo.
                    </p>
                </article>

                <article class="as-step">
                    <span class="as-step-number">03</span>
                    <h3>Kiểm tra và hỗ trợ</h3>
                    <p>
                        Thực hiện kiểm tra hoặc kết nối bạn với đơn vị
                        dịch vụ phù hợp theo tình trạng thực tế.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <!-- =========================================
         WARRANTY INFORMATION
    ========================================== -->
    <section class="as-warranty">
        <div class="as-container">
            <div class="as-warranty-panel">
                <div>
                    <span class="as-eyebrow">WARRANTY &amp; PEACE OF MIND</span>
                    <h2>Hiểu rõ quyền lợi bảo hành của bạn.</h2>
                    <p>
                        Thời hạn và điều kiện bảo hành có thể khác nhau
                        tùy theo dòng xe, bộ phận và chính sách của nhà sản xuất.
                        Hãy kiểm tra tài liệu đi kèm xe hoặc liên hệ bộ phận
                        hỗ trợ để được tư vấn chính xác.
                    </p>
                    <a href="#as-contact" class="as-btn">
                        CẦN TƯ VẤN BẢO HÀNH?
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="as-warranty-list">
                    <div class="as-warranty-item">
                        <i class="fa-solid fa-file-circle-check"></i>
                        <span>Kiểm tra sổ bảo hành và giấy tờ mua xe.</span>
                    </div>

                    <div class="as-warranty-item">
                        <i class="fa-solid fa-car-side"></i>
                        <span>Cung cấp mẫu xe và thông tin nhận diện phương tiện.</span>
                    </div>

                    <div class="as-warranty-item">
                        <i class="fa-solid fa-clipboard-list"></i>
                        <span>Mô tả tình trạng hoặc bộ phận cần được kiểm tra.</span>
                    </div>

                    <div class="as-warranty-item">
                        <i class="fa-solid fa-circle-info"></i>
                        <span>Điều kiện áp dụng được xác nhận theo chính sách tương ứng.</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================
         FAQ
    ========================================== -->
    <section class="as-faq">
        <div class="as-container">
            <div class="as-section-heading">
                <span class="as-section-tag">HELP CENTER</span>
                <h2>Câu hỏi thường gặp</h2>
                <p>
                    Một số thông tin cơ bản giúp bạn chủ động hơn
                    trong quá trình sử dụng xe điện.
                </p>
            </div>

            <div class="as-faq-list">
                <details>
                    <summary>Khi nào tôi nên bảo dưỡng xe điện?</summary>
                    <p>
                        Bạn nên tham khảo lịch bảo dưỡng trong tài liệu hướng dẫn
                        của mẫu xe đang sử dụng. Lịch kiểm tra có thể khác nhau
                        tùy dòng xe và điều kiện vận hành.
                    </p>
                </details>

                <details>
                    <summary>Tôi cần chuẩn bị gì khi yêu cầu bảo hành?</summary>
                    <p>
                        Hãy chuẩn bị thông tin mẫu xe, giấy tờ mua xe hoặc sổ
                        bảo hành (nếu có), cùng mô tả rõ tình trạng cần kiểm tra.
                    </p>
                </details>

                <details>
                    <summary>Làm thế nào để sử dụng và sạc pin đúng cách?</summary>
                    <p>
                        Hãy sử dụng bộ sạc phù hợp, tuân thủ hướng dẫn của nhà
                        sản xuất và tránh để pin trong môi trường không phù hợp.
                        Luôn ưu tiên tài liệu hướng dẫn đi kèm xe.
                    </p>
                </details>

                <details>
                    <summary>Tôi có thể mua thêm phụ kiện cho xe ở đâu?</summary>
                    <p>
                        Bạn có thể tham khảo danh mục phụ kiện trên website
                        hoặc liên hệ bộ phận hỗ trợ để được tư vấn về khả năng
                        tương thích với mẫu xe của mình.
                    </p>
                </details>

                <details>
                    <summary>Nếu xe gặp sự cố khi đang di chuyển thì sao?</summary>
                    <p>
                        Hãy ưu tiên dừng xe tại vị trí an toàn, tránh tự ý tháo
                        lắp các bộ phận điện và liên hệ đơn vị hỗ trợ phù hợp
                        để được hướng dẫn.
                    </p>
                </details>
            </div>
        </div>
    </section>

    <!-- =========================================
         CONTACT CTA
    ========================================== -->
    <section class="as-contact" id="as-contact">
        <div class="as-container">
            <div class="as-contact-box">
                <span class="as-section-tag">WE ARE READY TO HELP</span>
                <h2>Bạn cần chúng tôi hỗ trợ?</h2>
                <p>
                    Đừng ngần ngại liên hệ với JETPACK ELECTRIC RIDE
                    để được giải đáp thắc mắc về sản phẩm và dịch vụ sau bán hàng.
                </p>

                <a href="lienhe.php" class="as-btn">
                    LIÊN HỆ JETPACK
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

                <p class="as-contact-note">
                    Vui lòng cập nhật đường dẫn liên hệ theo đúng mục liên hệ
                    đang có trên website của bạn.
                </p>
            </div>
        </div>
    </section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
