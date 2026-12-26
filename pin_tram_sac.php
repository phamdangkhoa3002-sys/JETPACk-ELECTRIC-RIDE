<?php
require_once __DIR__ . '/includes/header.php';
?>

<style>
/* =========================================================
   PIN & TRẠM SẠC — REVAMP
   CSS được giới hạn trong .charging-page để tránh ảnh hưởng
   đến các trang khác của website.
========================================================= */
.charging-page {
    --cp-cyan: #14E5F9;
    --cp-blue: #00B8D4;
    --cp-ink: #10232D;
    --cp-muted: #687782;
    --cp-pale: #F2F9FB;
    color: var(--cp-ink);
    background: #fff;
    overflow: hidden;
}
.charging-page *,
.charging-page *::before,
.charging-page *::after { box-sizing: border-box; }
.charging-page a { text-decoration: none; }
.cp-container { width: min(1180px, calc(100% - 44px)); margin: 0 auto; }
.cp-kicker {
    display: inline-flex; align-items: center; gap: 10px;
    color: var(--cp-blue); font-size: 11px; font-weight: 850;
    letter-spacing: 2.2px; text-transform: uppercase;
}
.cp-kicker::before { content: ""; width: 27px; height: 2px; background: currentColor; }
.cp-section-heading { max-width: 720px; margin: 0 auto 46px; text-align: center; }
.cp-section-heading h2 {
    margin: 13px 0 14px; color: var(--cp-ink);
    font-size: clamp(30px, 4vw, 46px); line-height: 1.08;
    font-weight: 850; letter-spacing: -1.7px;
}
.cp-section-heading p { margin: 0; color: var(--cp-muted); font-size: 15px; line-height: 1.85; }

/* HERO */
.cp-hero {
    position: relative; min-height: 650px; display: flex; align-items: center;
    color: #fff; background: #07151D;
}
.cp-hero::before {
    content: ""; position: absolute; inset: 0;
    background:
      linear-gradient(90deg, rgba(5,15,22,.98) 0%, rgba(5,15,22,.91) 42%, rgba(5,15,22,.30) 100%),
      url("/jetpack_electric_ride/assets/images/filters_quality(90).webp") center/cover no-repeat;
    opacity: .98;
}
.cp-hero::after {
    content: ""; position: absolute; inset: auto 0 0; height: 150px;
    background: linear-gradient(transparent, rgba(7,21,29,.95));
}
.cp-hero-inner {
    position: relative; z-index: 1; display: grid;
    grid-template-columns: 1.05fr .95fr; gap: 35px; align-items: center;
    padding: 95px 0 115px;
}
.cp-hero-copy { max-width: 650px; }
.cp-hero .cp-kicker { color: var(--cp-cyan); }
.cp-hero h1 {
    margin: 24px 0 20px; color: #fff;
    font-size: clamp(43px, 6.2vw, 76px); line-height: .99;
    letter-spacing: -3px; font-weight: 900;
}
.cp-hero h1 span { color: var(--cp-cyan); }
.cp-hero-copy > p { max-width: 560px; color: rgba(255,255,255,.74); font-size: 16px; line-height: 1.9; }
.cp-hero-actions { display: flex; flex-wrap: wrap; gap: 13px; margin-top: 30px; }
.cp-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 10px;
    min-height: 49px; padding: 14px 22px; border: 1px solid var(--cp-cyan);
    background: var(--cp-cyan); color: #08212B; font-size: 11px;
    font-weight: 900; letter-spacing: .8px; transition: .25s;
}
.cp-btn:hover { background: #fff; border-color: #fff; color: #08212B; transform: translateY(-3px); }
.cp-btn-ghost { color: #fff; background: transparent; border-color: rgba(255,255,255,.4); }
.cp-btn-ghost:hover { color: #08212B; }
.cp-hero-note { display: flex; align-items: center; gap: 10px; margin-top: 28px; color: rgba(255,255,255,.55); font-size: 11px; }
.cp-hero-note i { color: var(--cp-cyan); }

/* HERO ENERGY PANEL */
.cp-energy-panel {
    position: relative; max-width: 440px; width: 100%; justify-self: end;
    padding: 27px; border: 1px solid rgba(255,255,255,.17);
    background: linear-gradient(145deg, rgba(255,255,255,.13), rgba(255,255,255,.035));
    backdrop-filter: blur(13px); box-shadow: 0 25px 80px rgba(0,0,0,.25);
}
.cp-panel-top { display: flex; justify-content: space-between; align-items: center; color: rgba(255,255,255,.65); font-size: 10px; font-weight: 800; letter-spacing: 1.5px; }
.cp-live-dot { width: 7px; height: 7px; display: inline-block; margin-right: 7px; border-radius: 50%; background: var(--cp-cyan); box-shadow: 0 0 12px var(--cp-cyan); }
.cp-battery-graphic {
    position: relative; width: 210px; height: 112px; margin: 38px auto 26px;
    padding: 8px; border: 4px solid rgba(255,255,255,.8); border-radius: 14px;
}
.cp-battery-graphic::after {
    content: ""; position: absolute; top: 33px; right: -13px;
    width: 9px; height: 38px; border-radius: 0 5px 5px 0; background: rgba(255,255,255,.8);
}
.cp-battery-fill {
    width: 78%; height: 100%; border-radius: 5px;
    background: linear-gradient(90deg, #00B8D4, #14E5F9);
    box-shadow: 0 0 28px rgba(20,229,249,.35);
}
.cp-battery-percent { text-align: center; color: #fff; font-size: 40px; font-weight: 900; letter-spacing: -2px; }
.cp-battery-percent small { color: var(--cp-cyan); font-size: 12px; letter-spacing: 1px; }
.cp-panel-caption { margin: 5px 0 25px; text-align: center; color: rgba(255,255,255,.55); font-size: 11px; }
.cp-panel-stats { display: grid; grid-template-columns: 1fr 1fr; border-top: 1px solid rgba(255,255,255,.15); }
.cp-panel-stat { padding: 17px 8px 2px; }
.cp-panel-stat + .cp-panel-stat { border-left: 1px solid rgba(255,255,255,.15); padding-left: 20px; }
.cp-panel-stat strong { display: block; color: #fff; font-size: 17px; font-weight: 850; }
.cp-panel-stat span { display: block; margin-top: 4px; color: rgba(255,255,255,.48); font-size: 10px; }

/* INTRO STRIP */
.cp-intro-strip { position: relative; z-index: 2; margin-top: -35px; }
.cp-intro-grid { display: grid; grid-template-columns: repeat(3,1fr); background: #fff; box-shadow: 0 15px 55px rgba(13,45,58,.09); }
.cp-intro-item { display: flex; gap: 16px; align-items: center; padding: 25px 28px; }
.cp-intro-item + .cp-intro-item { border-left: 1px solid #E7EFF2; }
.cp-intro-icon { flex: 0 0 44px; width: 44px; height: 44px; display: grid; place-items: center; color: #009EB7; background: #E8FBFD; font-size: 18px; }
.cp-intro-item strong { display: block; margin-bottom: 4px; font-size: 13px; font-weight: 850; }
.cp-intro-item span { color: var(--cp-muted); font-size: 11px; line-height: 1.6; }

/* BATTERY STORY */
.cp-battery-section { padding: 115px 0 100px; }
.cp-battery-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 75px; align-items: center; }
.cp-battery-photo {
    position: relative; min-height: 500px; overflow: hidden;
    background: url("/jetpack_electric_ride/assets/images/battery.webp") center/cover no-repeat, #DDECEF;
}
.cp-battery-photo::after { content: ""; position: absolute; inset: 45% 0 0; background: linear-gradient(transparent, rgba(5,24,33,.72)); }
.cp-photo-label { position: absolute; z-index: 1; left: 25px; bottom: 24px; color: #fff; }
.cp-photo-label strong { display: block; font-size: 18px; font-weight: 850; }
.cp-photo-label span { color: rgba(255,255,255,.72); font-size: 11px; }
.cp-battery-copy h2 { margin: 14px 0 18px; color: var(--cp-ink); font-size: clamp(31px,4vw,45px); line-height: 1.08; letter-spacing: -1.7px; font-weight: 900; }
.cp-battery-copy > p { color: var(--cp-muted); font-size: 14px; line-height: 1.9; }
.cp-tech-list { display: grid; gap: 0; margin-top: 27px; border-top: 1px solid #E4ECEF; }
.cp-tech-row { display: grid; grid-template-columns: 42px 1fr; gap: 15px; padding: 17px 0; border-bottom: 1px solid #E4ECEF; }
.cp-tech-icon { width: 39px; height: 39px; display: grid; place-items: center; background: #E9FBFD; color: #009EB7; }
.cp-tech-row h3 { margin: 0 0 5px; color: var(--cp-ink); font-size: 14px; font-weight: 850; }
.cp-tech-row p { margin: 0; color: var(--cp-muted); font-size: 12px; line-height: 1.7; }

/* ENERGY FLOW */
.cp-flow-section { padding: 95px 0; background: #F3F9FB; }
.cp-flow-track { display: grid; grid-template-columns: repeat(4,1fr); gap: 0; margin-top: 55px; }
.cp-flow-step { position: relative; padding: 0 25px; text-align: center; }
.cp-flow-step:not(:last-child)::after {
    content: ""; position: absolute; top: 31px; left: calc(50% + 40px);
    width: calc(100% - 80px); border-top: 1px dashed #9ACBD2;
}
.cp-flow-icon { position: relative; z-index: 1; width: 64px; height: 64px; display: grid; place-items: center; margin: 0 auto 22px; border: 1px solid #BDECF1; border-radius: 50%; background: #fff; color: #009FB8; font-size: 22px; box-shadow: 0 7px 20px rgba(0,157,184,.08); }
.cp-flow-step h3 { margin: 0 0 9px; font-size: 15px; font-weight: 850; }
.cp-flow-step p { margin: 0; color: var(--cp-muted); font-size: 12px; line-height: 1.75; }

/* CHARGING OPTIONS */
.cp-options-section { padding: 100px 0; }
.cp-options-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
.cp-option-card { position: relative; min-height: 450px; overflow: hidden; color: #fff; background: #10232D; }
.cp-option-card::before { content: ""; position: absolute; inset: 0; background-position: center; background-size: cover; transition: transform .6s; }
.cp-option-card:hover::before { transform: scale(1.045); }
.cp-option-home::before { background-image: linear-gradient(0deg,rgba(5,17,24,.96),rgba(5,17,24,.05) 85%),url("/jetpack_electric_ride/assets/images/pexels-andersen-ev-1587213396-27355830.webp"); }
.cp-option-public::before { background-image: linear-gradient(0deg,rgba(5,17,24,.96),rgba(5,17,24,.05) 85%),url("/jetpack_electric_ride/assets/images/67d0c4eaff165e8cd094dde1_ev-charging-station-technician-training.webp"); }
.cp-option-content { position: absolute; z-index: 1; left: 32px; right: 32px; bottom: 30px; }
.cp-option-index { display: inline-block; margin-bottom: 12px; color: var(--cp-cyan); font-size: 11px; font-weight: 900; letter-spacing: 2px; }
.cp-option-content h3 { margin: 0 0 10px; color: #fff; font-size: 27px; font-weight: 900; }
.cp-option-content p { max-width: 460px; margin: 0; color: rgba(255,255,255,.72); font-size: 13px; line-height: 1.8; }
.cp-option-points { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 17px; }
.cp-option-points span { padding: 7px 10px; border: 1px solid rgba(255,255,255,.25); color: rgba(255,255,255,.85); font-size: 10px; }

/* SMART CHARGING */
.cp-smart-section { padding: 95px 0; color: #fff; background: #0B202A; }
.cp-smart-layout { display: grid; grid-template-columns: .9fr 1.1fr; gap: 65px; align-items: center; }
.cp-smart-copy .cp-kicker { color: var(--cp-cyan); }
.cp-smart-copy h2 { margin: 14px 0 18px; color: #fff; font-size: clamp(30px,4vw,44px); line-height: 1.08; letter-spacing: -1.5px; font-weight: 900; }
.cp-smart-copy p { color: rgba(255,255,255,.65); font-size: 14px; line-height: 1.9; }
.cp-smart-list { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.cp-smart-item { min-height: 135px; padding: 20px; border: 1px solid rgba(255,255,255,.13); background: rgba(255,255,255,.035); }
.cp-smart-item i { margin-bottom: 15px; color: var(--cp-cyan); font-size: 19px; }
.cp-smart-item h3 { margin: 0 0 7px; color: #fff; font-size: 13px; font-weight: 850; }
.cp-smart-item p { margin: 0; color: rgba(255,255,255,.56); font-size: 11px; line-height: 1.7; }

/* SAFETY */
.cp-safety-section { padding: 100px 0; }
.cp-safety-layout { display: grid; grid-template-columns: .75fr 1.25fr; gap: 65px; align-items: start; }
.cp-safety-copy h2 { margin: 14px 0; font-size: clamp(30px,4vw,42px); line-height: 1.1; letter-spacing: -1.5px; font-weight: 900; }
.cp-safety-copy p { color: var(--cp-muted); font-size: 14px; line-height: 1.9; }
.cp-safety-list { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.cp-safety-item { display: flex; gap: 12px; padding: 17px; border: 1px solid #E4ECEF; background: #fff; }
.cp-safety-item i { margin-top: 2px; color: #00A8C1; }
.cp-safety-item span { color: #50616B; font-size: 12px; line-height: 1.7; }

/* FAQ + CTA */
.cp-faq-section { padding: 90px 0; background: #F3F9FB; }
.cp-faq-list { max-width: 850px; margin: 0 auto; }
.cp-faq-list details { margin-bottom: 11px; padding: 20px 23px; border: 1px solid #E1EAED; background: #fff; }
.cp-faq-list summary { position: relative; padding-right: 28px; color: var(--cp-ink); font-size: 13px; font-weight: 850; cursor: pointer; list-style: none; }
.cp-faq-list summary::-webkit-details-marker { display: none; }
.cp-faq-list summary::after { content: "+"; position: absolute; right: 0; top: -5px; color: #00A8C1; font-size: 23px; }
.cp-faq-list details[open] summary::after { content: "−"; }
.cp-faq-list details p { margin: 14px 0 0; color: var(--cp-muted); font-size: 12px; line-height: 1.8; }
.cp-contact-section { padding: 85px 0; background: linear-gradient(110deg,#0B202A,#123846); color: #fff; }
.cp-contact-inner { display: flex; justify-content: space-between; align-items: center; gap: 30px; }
.cp-contact-copy .cp-kicker { color: var(--cp-cyan); }
.cp-contact-copy h2 { margin: 12px 0 9px; color: #fff; font-size: clamp(27px,3.5vw,39px); font-weight: 900; letter-spacing: -1px; }
.cp-contact-copy p { max-width: 650px; margin: 0; color: rgba(255,255,255,.65); font-size: 13px; line-height: 1.8; }
.cp-disclaimer { margin: 24px 0 0; color: rgba(255,255,255,.42); font-size: 10px; line-height: 1.7; }

@media (max-width: 950px) {
    .cp-hero-inner { grid-template-columns: 1fr .8fr; gap: 20px; }
    .cp-energy-panel { padding: 20px; }
    .cp-battery-layout { gap: 38px; }
    .cp-smart-layout,.cp-safety-layout { grid-template-columns: 1fr; gap: 35px; }
}
@media (max-width: 720px) {
    .cp-container { width: min(100% - 32px, 560px); }
    .cp-hero { min-height: auto; }
    .cp-hero-inner { grid-template-columns: 1fr; padding: 78px 0 85px; }
    .cp-hero h1 { font-size: clamp(42px, 12vw, 62px); letter-spacing: -2px; }
    .cp-energy-panel { justify-self: start; max-width: 390px; margin-top: 18px; }
    .cp-intro-grid { grid-template-columns: 1fr; }
    .cp-intro-item { padding: 18px 22px; }
    .cp-intro-item + .cp-intro-item { border-left: 0; border-top: 1px solid #E7EFF2; }
    .cp-battery-section,.cp-flow-section,.cp-options-section,.cp-smart-section,.cp-safety-section,.cp-faq-section { padding: 70px 0; }
    .cp-battery-layout { grid-template-columns: 1fr; gap: 32px; }
    .cp-battery-photo { min-height: 330px; }
    .cp-flow-track { grid-template-columns: 1fr 1fr; row-gap: 35px; }
    .cp-flow-step { padding: 0 10px; }
    .cp-flow-step::after { display: none; }
    .cp-options-grid { grid-template-columns: 1fr; }
    .cp-option-card { min-height: 390px; }
    .cp-safety-list,.cp-smart-list { grid-template-columns: 1fr 1fr; }
    .cp-contact-inner { align-items: flex-start; flex-direction: column; }
}
@media (max-width: 460px) {
    .cp-hero-actions { flex-direction: column; }
    .cp-btn { width: 100%; }
    .cp-safety-list,.cp-smart-list { grid-template-columns: 1fr; }
    .cp-flow-track { grid-template-columns: 1fr 1fr; }
    .cp-option-content { left: 22px; right: 22px; bottom: 23px; }
    .cp-option-content h3 { font-size: 23px; }
}
</style>

<main class="charging-page">

    <!-- HERO -->
    <section class="cp-hero">
        <div class="cp-container cp-hero-inner">
            <div class="cp-hero-copy">
                <span class="cp-kicker">ENERGY FOR THE NEXT JOURNEY</span>
                <h1>NĂNG LƯỢNG<br>CHO <span>TƯƠNG LAI.</span></h1>
                <p>
                    Khám phá công nghệ pin, giải pháp sạc và cách quản lý năng lượng
                    giúp mỗi hành trình di chuyển bằng điện trở nên thuận tiện,
                    chủ động và hiệu quả hơn.
                </p>
                <div class="cp-hero-actions">
                    <a href="#cp-battery" class="cp-btn">KHÁM PHÁ CÔNG NGHỆ PIN <i class="fa-solid fa-arrow-right"></i></a>
                    <a href="#cp-charging" class="cp-btn cp-btn-ghost">TÌM HIỂU GIẢI PHÁP SẠC</a>
                </div>
                <div class="cp-hero-note"><i class="fa-solid fa-bolt"></i> Năng lượng sạch hơn cho nhịp sống hiện đại</div>
            </div>

            <div class="cp-energy-panel" aria-label="Minh họa trạng thái pin">
                <div class="cp-panel-top">
                    <span><i class="cp-live-dot"></i> ENERGY SYSTEM</span>
                    <span>JETPACK E-RIDE</span>
                </div>
                <div class="cp-battery-graphic"><div class="cp-battery-fill"></div></div>
                <div class="cp-battery-percent">78<small>% ENERGY</small></div>
                <div class="cp-panel-caption">Hình minh họa mức năng lượng pin</div>
                <div class="cp-panel-stats">
                    <div class="cp-panel-stat"><strong><i class="fa-solid fa-battery-three-quarters"></i> BATTERY</strong><span>Lưu trữ năng lượng</span></div>
                    <div class="cp-panel-stat"><strong><i class="fa-solid fa-plug"></i> CHARGING</strong><span>Nạp năng lượng cho xe</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- QUICK INTRO -->
    <section class="cp-intro-strip">
        <div class="cp-container cp-intro-grid">
            <div class="cp-intro-item">
                <div class="cp-intro-icon"><i class="fa-solid fa-car-battery"></i></div>
                <div><strong>CÔNG NGHỆ PIN</strong><span>Nguồn năng lượng vận hành phương tiện điện</span></div>
            </div>
            <div class="cp-intro-item">
                <div class="cp-intro-icon"><i class="fa-solid fa-house-chimney"></i></div>
                <div><strong>SẠC TẠI NHÀ</strong><span>Chủ động bổ sung năng lượng mỗi ngày</span></div>
            </div>
            <div class="cp-intro-item">
                <div class="cp-intro-icon"><i class="fa-solid fa-charging-station"></i></div>
                <div><strong>TRẠM SẠC</strong><span>Thêm lựa chọn khi di chuyển xa</span></div>
            </div>
        </div>
    </section>

    <!-- BATTERY -->
    <section class="cp-battery-section" id="cp-battery">
        <div class="cp-container cp-battery-layout">
            <div class="cp-battery-photo" role="img" aria-label="Hình ảnh minh họa bộ pin xe điện">
            </div>
            <div class="cp-battery-copy">
                <span class="cp-kicker">01 / BATTERY TECHNOLOGY</span>
                <h2>Phía sau mỗi hành trình là một nguồn năng lượng.</h2>
                <p>
                    Pin là bộ phận lưu trữ điện năng và cung cấp năng lượng cho động cơ.
                    Dung lượng, cấu tạo, hệ thống quản lý pin và điều kiện vận hành
                    đều góp phần quyết định khả năng hoạt động của phương tiện.
                </p>
                <div class="cp-tech-list">
                    <div class="cp-tech-row">
                        <div class="cp-tech-icon"><i class="fa-solid fa-battery-full"></i></div>
                        <div><h3>Dung lượng pin (kWh)</h3><p>Cho biết lượng năng lượng pin có thể lưu trữ theo thông số kỹ thuật của nhà sản xuất.</p></div>
                    </div>
                    <div class="cp-tech-row">
                        <div class="cp-tech-icon"><i class="fa-solid fa-microchip"></i></div>
                        <div><h3>Hệ thống quản lý pin</h3><p>Theo dõi các thông số vận hành và hỗ trợ bảo vệ bộ pin theo thiết kế của phương tiện.</p></div>
                    </div>
                    <div class="cp-tech-row">
                        <div class="cp-tech-icon"><i class="fa-solid fa-route"></i></div>
                        <div><h3>Hiệu quả sử dụng năng lượng</h3><p>Tốc độ, tải trọng, địa hình, thời tiết và thói quen lái xe có thể ảnh hưởng đến quãng đường thực tế.</p></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW ENERGY MOVES -->
    <section class="cp-flow-section">
        <div class="cp-container">
            <div class="cp-section-heading">
                <span class="cp-kicker">HOW IT WORKS</span>
                <h2>Năng lượng được chuyển hóa như thế nào?</h2>
                <p>Từ nguồn điện đến chuyển động, hệ thống pin và động cơ phối hợp để đưa năng lượng đến bánh xe.</p>
            </div>
            <div class="cp-flow-track">
                <article class="cp-flow-step">
                    <div class="cp-flow-icon"><i class="fa-solid fa-plug"></i></div>
                    <h3>01. Nạp điện</h3>
                    <p>Nguồn điện được kết nối thông qua thiết bị sạc tương thích.</p>
                </article>
                <article class="cp-flow-step">
                    <div class="cp-flow-icon"><i class="fa-solid fa-car-battery"></i></div>
                    <h3>02. Lưu trữ</h3>
                    <p>Bộ pin lưu trữ năng lượng để cung cấp cho hệ thống xe.</p>
                </article>
                <article class="cp-flow-step">
                    <div class="cp-flow-icon"><i class="fa-solid fa-gears"></i></div>
                    <h3>03. Chuyển đổi</h3>
                    <p>Hệ thống điện điều phối năng lượng đến động cơ điện.</p>
                </article>
                <article class="cp-flow-step">
                    <div class="cp-flow-icon"><i class="fa-solid fa-bolt"></i></div>
                    <h3>04. Vận hành</h3>
                    <p>Động cơ tạo lực kéo giúp phương tiện di chuyển.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- CHARGING OPTIONS -->
    <section class="cp-options-section" id="cp-charging">
        <div class="cp-container">
            <div class="cp-section-heading">
                <span class="cp-kicker">02 / CHARGING SOLUTIONS</span>
                <h2>Sạc theo cách phù hợp với hành trình.</h2>
                <p>Tùy mẫu xe, thiết bị và điều kiện sử dụng, bạn có thể lựa chọn giải pháp sạc phù hợp với nhu cầu hằng ngày.</p>
            </div>
            <div class="cp-options-grid">
                <article class="cp-option-card cp-option-home">
                    <div class="cp-option-content">
                        <span class="cp-option-index">CHARGING 01 / AT HOME</span>
                        <h3>Sạc tại nhà</h3>
                        <p>Chủ động sạc xe tại nơi đỗ phù hợp, thuận tiện cho lịch trình sinh hoạt thường ngày.</p>
                        <div class="cp-option-points"><span>Chủ động thời gian</span><span>Thuận tiện hằng ngày</span><span>Cần nguồn điện phù hợp</span></div>
                    </div>
                </article>
                <article class="cp-option-card cp-option-public">
                    <div class="cp-option-content">
                        <span class="cp-option-index">CHARGING 02 / PUBLIC STATION</span>
                        <h3>Trạm sạc công cộng</h3>
                        <p>Bổ sung năng lượng khi cần di chuyển xa hoặc khi không thuận tiện sạc tại nhà.</p>
                        <div class="cp-option-points"><span>Nhiều lựa chọn địa điểm</span><span>Kiểm tra tương thích</span><span>Theo hướng dẫn tại trạm</span></div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- SMART CHARGING -->
    <section class="cp-smart-section">
        <div class="cp-container cp-smart-layout">
            <div class="cp-smart-copy">
                <span class="cp-kicker">03 / CHARGE SMARTER</span>
                <h2>Sạc thông minh. Sử dụng chủ động.</h2>
                <p>
                    Một thói quen sạc phù hợp giúp bạn quản lý phương tiện tốt hơn.
                    Hãy tham khảo sách hướng dẫn của đúng mẫu xe để biết giới hạn
                    sạc, thiết bị tương thích và khuyến nghị bảo quản pin.
                </p>
            </div>
            <div class="cp-smart-list">
                <article class="cp-smart-item"><i class="fa-solid fa-calendar-check"></i><h3>Lên kế hoạch sạc</h3><p>Chủ động kiểm tra mức pin và dự kiến quãng đường trước khi khởi hành.</p></article>
                <article class="cp-smart-item"><i class="fa-solid fa-plug-circle-check"></i><h3>Dùng đúng bộ sạc</h3><p>Chọn thiết bị và đầu nối đáp ứng thông số được nhà sản xuất khuyến nghị.</p></article>
                <article class="cp-smart-item"><i class="fa-solid fa-temperature-half"></i><h3>Quan tâm nhiệt độ</h3><p>Tuân thủ điều kiện nhiệt độ và môi trường sạc được hướng dẫn.</p></article>
                <article class="cp-smart-item"><i class="fa-solid fa-screwdriver-wrench"></i><h3>Bảo dưỡng đúng cách</h3><p>Kiểm tra định kỳ và liên hệ kỹ thuật viên khi có cảnh báo bất thường.</p></article>
            </div>
        </div>
    </section>

    <!-- SAFETY -->
    <section class="cp-safety-section">
        <div class="cp-container cp-safety-layout">
            <div class="cp-safety-copy">
                <span class="cp-kicker">04 / SAFETY FIRST</span>
                <h2>An toàn luôn là ưu tiên.</h2>
                <p>
                    Pin và thiết bị sạc cần được sử dụng đúng hướng dẫn.
                    Không tự ý tháo lắp, sửa chữa hoặc tiếp tục sạc khi phát hiện
                    dấu hiệu hư hỏng.
                </p>
            </div>
            <div class="cp-safety-list">
                <div class="cp-safety-item"><i class="fa-solid fa-check"></i><span>Sử dụng bộ sạc đúng chuẩn và tương thích với xe.</span></div>
                <div class="cp-safety-item"><i class="fa-solid fa-check"></i><span>Kiểm tra dây sạc, đầu nối trước khi sử dụng.</span></div>
                <div class="cp-safety-item"><i class="fa-solid fa-check"></i><span>Không sạc tại nơi ẩm ướt hoặc không đảm bảo an toàn.</span></div>
                <div class="cp-safety-item"><i class="fa-solid fa-check"></i><span>Không dùng pin, dây dẫn hoặc đầu nối có dấu hiệu hư hỏng.</span></div>
                <div class="cp-safety-item"><i class="fa-solid fa-check"></i><span>Không tự ý tháo mở hoặc can thiệp vào bộ pin.</span></div>
                <div class="cp-safety-item"><i class="fa-solid fa-check"></i><span>Liên hệ kỹ thuật viên nếu xe xuất hiện cảnh báo bất thường.</span></div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="cp-faq-section">
        <div class="cp-container">
            <div class="cp-section-heading">
                <span class="cp-kicker">NEED TO KNOW</span>
                <h2>Giải đáp về pin & trạm sạc.</h2>
                <p>Một số thông tin cơ bản giúp bạn tự tin hơn khi sử dụng phương tiện điện.</p>
            </div>
            <div class="cp-faq-list">
                <details><summary>Một lần sạc xe điện mất bao lâu?</summary><p>Thời gian sạc phụ thuộc vào dung lượng pin, mức pin hiện tại, công suất bộ sạc và khả năng tiếp nhận điện của phương tiện. Hãy xem thông số của từng mẫu xe để biết thời gian tham khảo.</p></details>
                <details><summary>Tôi có thể sử dụng bất kỳ bộ sạc nào không?</summary><p>Không nên. Hãy sử dụng bộ sạc và đầu nối tương thích, đáp ứng thông số kỹ thuật do nhà sản xuất khuyến nghị.</p></details>
                <details><summary>Quãng đường di chuyển thực tế có thể thay đổi không?</summary><p>Có. Tốc độ, tải trọng, địa hình, nhiệt độ, tình trạng pin và thói quen lái xe đều có thể ảnh hưởng đến mức tiêu thụ năng lượng.</p></details>
                <details><summary>Tôi nên làm gì nếu xe không nhận sạc?</summary><p>Kiểm tra thao tác kết nối theo hướng dẫn. Nếu vẫn không sạc được hoặc có cảnh báo bất thường, hãy ngừng thao tác và liên hệ bộ phận kỹ thuật.</p></details>
                <details><summary>Có thể sạc xe ngoài trời không?</summary><p>Chỉ sạc khi thiết bị, vị trí và điều kiện môi trường đáp ứng yêu cầu của nhà sản xuất và đơn vị vận hành trạm sạc. Không thao tác với đầu nối khi tay hoặc khu vực kết nối bị ướt.</p></details>
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section class="cp-contact-section">
        <div class="cp-container cp-contact-inner">
            <div class="cp-contact-copy">
                <span class="cp-kicker">READY FOR YOUR NEXT JOURNEY?</span>
                <h2>Chọn xe phù hợp. Làm chủ năng lượng.</h2>
                <p>Tìm hiểu thêm các dòng xe điện của JETPACK ELECTRIC RIDE hoặc liên hệ với chúng tôi để được tư vấn về sản phẩm và giải pháp sạc.</p>
                <p class="cp-disclaimer">Thông tin về loại pin, dung lượng, thời gian sạc, đầu nối và khả năng tương thích cần được xác nhận theo từng mẫu xe cụ thể.</p>
            </div>
            <a href="product.php" class="cp-btn">KHÁM PHÁ SẢN PHẨM <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
