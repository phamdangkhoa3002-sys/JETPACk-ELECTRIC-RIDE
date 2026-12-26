<?php
require_once __DIR__ . '/includes/header.php';
?>

<main class="energy-page">
    <!-- HERO -->
    <section class="energy-hero">
        <div class="energy-hero-glow"></div>
        <div class="energy-container energy-hero-content">
            <span class="energy-eyebrow"><i class="fa-solid fa-bolt"></i> ENERGY FOR A BETTER TOMORROW</span>
            <h1>Năng lượng được lưu trữ.<br><span>Giá trị được tích lũy.</span></h1>
            <p>Pin không chỉ giúp phương tiện di chuyển. Đó còn là nơi lưu trữ năng lượng để mỗi hành trình trở nên hiệu quả và tiết kiệm hơn.</p>
            <a href="#savings-calculator" class="energy-primary-btn">TÍNH KHOẢN TIẾT KIỆM <i class="fa-solid fa-arrow-down"></i></a>
            <div class="energy-hero-note"><span class="energy-pulse"></span> Tích lũy năng lượng cho từng chặng đường</div>
        </div>
        <div class="energy-hero-side-text">POWER · STORE · MOVE</div>
    </section>

    <!-- INTRO -->
    <section class="energy-intro energy-section">
        <div class="energy-container energy-intro-grid">
            <div class="energy-intro-copy">
                <span class="energy-kicker">01 / HIỂU VỀ NĂNG LƯỢNG</span>
                <h2>Một nguồn năng lượng.<br><span>Nhiều giá trị dài lâu.</span></h2>
                <p>Pin là bộ phận lưu trữ điện năng và cung cấp năng lượng cho động cơ điện. Khi được sạc và sử dụng hợp lý, hệ thống pin giúp phương tiện vận hành ổn định, giảm phụ thuộc vào nhiên liệu hóa thạch và tối ưu chi phí di chuyển.</p>
                <p>JETPACK ELECTRIC RIDE hướng đến trải nghiệm di chuyển hiện đại, trong đó năng lượng được sử dụng hiệu quả hơn qua từng chuyến đi.</p>
            </div>
            <div class="energy-battery-art" aria-label="Minh họa pin lưu trữ năng lượng">
                <div class="energy-orbit orbit-one"></div>
                <div class="energy-orbit orbit-two"></div>
                <div class="energy-battery"><div class="energy-battery-top"></div><div class="energy-battery-level"></div><i class="fa-solid fa-bolt"></i></div>
                <span class="energy-art-label label-top">ENERGY STORAGE</span>
                <span class="energy-art-label label-bottom">CHARGE YOUR FUTURE</span>
                <span class="energy-art-dot dot-one"></span><span class="energy-art-dot dot-two"></span>
            </div>
        </div>
    </section>

    <!-- BENEFITS -->
    <section class="energy-benefits energy-section">
        <div class="energy-container">
            <div class="energy-section-heading">
                <span class="energy-kicker">02 / GIÁ TRỊ CỦA PIN</span>
                <h2>Năng lượng tốt tạo nên <span>lợi ích thật.</span></h2>
                <p>Không chỉ là khả năng vận hành, hệ thống pin còn góp phần tạo nên trải nghiệm sử dụng thông minh hơn.</p>
            </div>
            <div class="energy-benefit-grid">
                <article class="energy-benefit-card">
                    <div class="energy-card-number">01</div><div class="energy-benefit-icon"><i class="fa-solid fa-wallet"></i></div>
                    <h3>Tối ưu chi phí</h3><p>Sử dụng điện thay cho xăng có thể giúp giảm chi phí năng lượng cho mỗi kilomet di chuyển, tùy điều kiện sử dụng và giá điện.</p>
                </article>
                <article class="energy-benefit-card featured">
                    <div class="energy-card-number">02</div><div class="energy-benefit-icon"><i class="fa-solid fa-battery-three-quarters"></i></div>
                    <h3>Lưu trữ hiệu quả</h3><p>Pin tích trữ điện năng để cung cấp cho động cơ, hỗ trợ phương tiện vận hành mà không cần đốt nhiên liệu trực tiếp.</p>
                </article>
                <article class="energy-benefit-card">
                    <div class="energy-card-number">03</div><div class="energy-benefit-icon"><i class="fa-solid fa-leaf"></i></div>
                    <h3>Di chuyển xanh hơn</h3><p>Phương tiện điện không phát thải khí xả tại ống xả, góp phần cải thiện chất lượng không khí tại khu vực lưu thông.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- CALCULATOR -->
    <section class="energy-calculator-section energy-section" id="savings-calculator">
        <div class="energy-container">
            <div class="energy-calculator-heading">
                <div><span class="energy-kicker">03 / YOUR SAVINGS, YOUR NUMBERS</span><h2>Thử tính khoản <span>tiết kiệm.</span></h2><p>Điều chỉnh các thông số bên dưới để ước tính chi phí năng lượng giữa xe điện và xe xăng.</p></div>
                <div class="energy-calculator-stamp"><i class="fa-solid fa-calculator"></i><span>SMART<br>CALCULATION</span></div>
            </div>
            <div class="energy-calculator-layout">
                <div class="energy-input-panel">
                    <div class="energy-input-group">
                        <label for="dailyDistance">Quãng đường di chuyển mỗi ngày <strong id="distanceValue">30 km</strong></label>
                        <input type="range" id="dailyDistance" min="5" max="200" step="5" value="30">
                        <div class="energy-range-labels"><span>5 km</span><span>200 km</span></div>
                    </div>
                    <div class="energy-input-group">
                        <label for="petrolConsumption">Mức tiêu thụ xe xăng <small>(lít / 100 km)</small></label>
                        <input type="number" id="petrolConsumption" min="1" max="20" step="0.1" value="2.5">
                    </div>
                    <div class="energy-input-group">
                        <label for="petrolPrice">Giá xăng <small>(VNĐ / lít)</small></label>
                        <input type="number" id="petrolPrice" min="1000" step="500" value="25000">
                    </div>
                    <div class="energy-input-group">
                        <label for="evConsumption">Mức tiêu thụ xe điện <small>(kWh / 100 km)</small></label>
                        <input type="number" id="evConsumption" min="1" max="50" step="0.1" value="4">
                    </div>
                    <div class="energy-input-group">
                        <label for="electricityPrice">Giá điện <small>(VNĐ / kWh)</small></label>
                        <input type="number" id="electricityPrice" min="100" step="100" value="3000">
                    </div>
                    <p class="energy-input-hint"><i class="fa-solid fa-circle-info"></i> Các mức giá mặc định chỉ mang tính minh họa. Hãy thay bằng chi phí thực tế của bạn.</p>
                    <button type="button" class="energy-reset-btn" id="resetCalculator"><i class="fa-solid fa-rotate-left"></i> ĐẶT LẠI THÔNG SỐ</button>
                </div>
                <div class="energy-result-panel" aria-live="polite">
                    <span class="energy-result-label">ƯỚC TÍNH TIẾT KIỆM MỖI NĂM</span>
                    <div class="energy-result-amount" id="yearlySavings">—</div>
                    <span class="energy-result-caption">so với phương tiện chạy xăng theo thông số bạn nhập</span>
                    <div class="energy-result-divider"></div>
                    <div class="energy-result-row"><span>Chi phí xe xăng / năm</span><strong id="yearlyPetrolCost">—</strong></div>
                    <div class="energy-result-row"><span>Chi phí xe điện / năm</span><strong id="yearlyElectricCost">—</strong></div>
                    <div class="energy-result-row"><span>Tiết kiệm trung bình / tháng</span><strong id="monthlySavings">—</strong></div>
                    <div class="energy-result-footnote">* Ước tính dựa trên 365 ngày sử dụng. Chưa bao gồm giá mua xe, bảo dưỡng, hao hụt khi sạc, phí sạc dịch vụ và các chi phí phát sinh khác.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW TO CARE -->
    <section class="energy-care energy-section">
        <div class="energy-container energy-care-grid">
            <div class="energy-care-title"><span class="energy-kicker">04 / SỬ DỤNG THÔNG MINH</span><h2>Giữ pin khỏe.<br><span>Giữ giá trị lâu.</span></h2><p>Thói quen sạc và bảo quản phù hợp giúp bạn sử dụng hệ thống pin hiệu quả hơn.</p></div>
            <div class="energy-care-list">
                <div class="energy-care-item"><span>01</span><div><h3>Ưu tiên hướng dẫn của nhà sản xuất</h3><p>Thực hiện quy trình sạc, bảo quản và kiểm tra pin theo tài liệu hướng dẫn của từng dòng xe.</p></div><i class="fa-solid fa-arrow-up-right-from-square"></i></div>
                <div class="energy-care-item"><span>02</span><div><h3>Sử dụng thiết bị sạc phù hợp</h3><p>Dùng bộ sạc và nguồn điện đáp ứng yêu cầu kỹ thuật; tránh sử dụng thiết bị không rõ nguồn gốc.</p></div><i class="fa-solid fa-arrow-up-right-from-square"></i></div>
                <div class="energy-care-item"><span>03</span><div><h3>Tránh môi trường khắc nghiệt</h3><p>Không tự ý tháo lắp pin. Hạn chế để pin tiếp xúc với nước, nhiệt độ quá cao hoặc va đập mạnh.</p></div><i class="fa-solid fa-arrow-up-right-from-square"></i></div>
                <div class="energy-care-item"><span>04</span><div><h3>Kiểm tra khi có dấu hiệu bất thường</h3><p>Nếu pin nóng bất thường, biến dạng hoặc có cảnh báo lỗi, hãy ngừng sử dụng và liên hệ đơn vị kỹ thuật.</p></div><i class="fa-solid fa-arrow-up-right-from-square"></i></div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="energy-final-cta">
        <div class="energy-container energy-final-content"><span class="energy-kicker">THE FUTURE IS ELECTRIC</span><h2>Đầu tư cho hôm nay.<br><span>Tiết kiệm cho ngày mai.</span></h2><p>Khám phá các dòng phương tiện điện và lựa chọn hành trình phù hợp với nhu cầu của bạn.</p><a href="product.php" class="energy-primary-btn">KHÁM PHÁ SẢN PHẨM <i class="fa-solid fa-arrow-right"></i></a></div>
        <div class="energy-cta-orb"></div>
    </section>
</main>

<style>
.energy-page{--e-cyan:#14e5f9;--e-blue:#00b8d4;--e-navy:#102b3b;--e-muted:#687782;--e-light:#f3f9fb;color:var(--e-navy);overflow:hidden}.energy-page *{box-sizing:border-box}.energy-container{width:min(1160px,calc(100% - 48px));margin:auto}.energy-section{padding:100px 0}.energy-hero{min-height:610px;position:relative;display:flex;align-items:center;background:radial-gradient(ellipse at 78% 50%,rgba(20,229,249,.17),transparent 34%),linear-gradient(115deg,#07131d 0%,#0b2635 58%,#102e3d 100%);color:#fff;overflow:hidden}.energy-hero:after{content:"";position:absolute;width:560px;height:560px;border:1px solid rgba(20,229,249,.16);border-radius:50%;right:8%;top:50%;transform:translateY(-50%);box-shadow:0 0 0 55px rgba(20,229,249,.025),0 0 0 110px rgba(20,229,249,.02)}.energy-hero-glow{position:absolute;width:360px;height:360px;right:18%;top:18%;border-radius:50%;background:rgba(20,229,249,.12);filter:blur(85px)}.energy-hero-content{position:relative;z-index:2;padding-top:75px;padding-bottom:75px}.energy-eyebrow,.energy-kicker{font-size:12px;font-weight:800;letter-spacing:2.2px}.energy-eyebrow{color:var(--e-cyan);display:flex;align-items:center;gap:10px}.energy-hero h1{font-size:clamp(42px,6vw,72px);line-height:1.08;letter-spacing:-2.5px;font-weight:850;margin:25px 0}.energy-hero h1 span,.energy-section-heading h2 span,.energy-intro-copy h2 span,.energy-calculator-heading h2 span,.energy-care-title h2 span,.energy-final-content h2 span{color:var(--e-blue)}.energy-hero-content>p{max-width:590px;color:#c0d1d9;line-height:1.85;font-size:16px;margin-bottom:30px}.energy-primary-btn{display:inline-flex;align-items:center;gap:18px;padding:16px 22px;background:var(--e-cyan);color:#06212d;text-decoration:none;font-size:12px;font-weight:900;letter-spacing:1px;border-radius:3px;transition:.25s}.energy-primary-btn:hover{background:#fff;color:#06212d;transform:translateY(-3px)}.energy-hero-note{margin-top:55px;color:#a5bbc5;font-size:12px;letter-spacing:.5px}.energy-pulse{display:inline-block;width:8px;height:8px;background:var(--e-cyan);border-radius:50%;margin-right:10px;box-shadow:0 0 0 6px rgba(20,229,249,.12)}.energy-hero-side-text{position:absolute;right:25px;bottom:45px;writing-mode:vertical-rl;letter-spacing:5px;font-size:10px;color:rgba(255,255,255,.35);z-index:2}.energy-kicker{color:#00a9c2}.energy-intro-grid{display:grid;grid-template-columns:1fr 1fr;gap:75px;align-items:center}.energy-intro-copy h2,.energy-section-heading h2,.energy-calculator-heading h2,.energy-care-title h2{font-size:clamp(34px,4vw,48px);line-height:1.15;letter-spacing:-1.5px;font-weight:850;margin:20px 0}.energy-intro-copy p,.energy-section-heading p,.energy-calculator-heading p,.energy-care-title p{color:var(--e-muted);line-height:1.9;font-size:15px}.energy-battery-art{height:390px;position:relative;display:flex;align-items:center;justify-content:center;background:linear-gradient(145deg,#effcff,#e5f7fa);border-radius:8px;overflow:hidden}.energy-orbit{position:absolute;border:1px solid rgba(0,184,212,.25);border-radius:50%;width:290px;height:290px}.orbit-two{width:360px;height:360px;border-style:dashed;opacity:.7}.energy-battery{position:relative;width:125px;height:205px;border:5px solid #0e3a4b;border-radius:19px;display:flex;align-items:center;justify-content:center;background:#fff;box-shadow:0 20px 50px rgba(0,100,130,.16);z-index:1}.energy-battery:after{content:"";position:absolute;top:-16px;width:42px;height:11px;border-radius:5px 5px 0 0;background:#0e3a4b}.energy-battery-top{position:absolute;inset:8px;border:1px solid rgba(0,184,212,.2);border-radius:10px}.energy-battery-level{position:absolute;bottom:9px;left:9px;right:9px;height:67%;border-radius:7px;background:linear-gradient(0deg,#14e5f9,#8cf5ff);opacity:.85}.energy-battery i{font-size:48px;color:#07516a;z-index:2}.energy-art-label{position:absolute;font-size:10px;letter-spacing:2px;font-weight:900;color:#328396}.label-top{top:45px;left:45px}.label-bottom{bottom:40px;right:35px}.energy-art-dot{position:absolute;width:10px;height:10px;background:#00b8d4;border-radius:50%;box-shadow:0 0 0 7px rgba(0,184,212,.1)}.dot-one{top:22%;right:23%}.dot-two{bottom:23%;left:20%}.energy-benefits{background:var(--e-light)}.energy-section-heading{text-align:center;max-width:700px;margin:0 auto 45px}.energy-benefit-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}.energy-benefit-card{position:relative;background:#fff;padding:34px 30px 38px;border:1px solid #e4eef1;min-height:280px;transition:.25s}.energy-benefit-card:hover{transform:translateY(-6px);box-shadow:0 18px 40px rgba(15,61,77,.08)}.energy-benefit-card.featured{background:#0c2938;color:#fff;border-color:#0c2938}.energy-card-number{position:absolute;right:25px;top:24px;color:#b6c9cf;font-size:12px;font-weight:800}.featured .energy-card-number{color:#5b7c89}.energy-benefit-icon{width:52px;height:52px;display:grid;place-items:center;background:#e5fbfe;color:#009db6;font-size:21px;border-radius:4px;margin-bottom:28px}.featured .energy-benefit-icon{background:rgba(20,229,249,.15);color:var(--e-cyan)}.energy-benefit-card h3{font-size:20px;font-weight:800;margin-bottom:12px}.energy-benefit-card p{font-size:14px;line-height:1.8;color:var(--e-muted);margin:0}.featured p{color:#b7cbd3}.energy-calculator-section{background:#fff}.energy-calculator-heading{display:flex;align-items:center;justify-content:space-between;gap:30px;margin-bottom:38px}.energy-calculator-heading>div:first-child{max-width:720px}.energy-calculator-heading h2{margin-bottom:12px}.energy-calculator-stamp{width:105px;height:105px;flex:none;border:1px solid #cceef2;border-radius:50%;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#009db6;gap:7px}.energy-calculator-stamp i{font-size:24px}.energy-calculator-stamp span{text-align:center;font-size:8px;font-weight:900;letter-spacing:1px}.energy-calculator-layout{display:grid;grid-template-columns:1.05fr .95fr;border:1px solid #e1edf0;box-shadow:0 20px 55px rgba(17,62,78,.07)}.energy-input-panel{padding:35px 38px}.energy-input-group{margin-bottom:23px}.energy-input-group label{display:flex;justify-content:space-between;gap:12px;align-items:center;font-size:13px;font-weight:800;margin-bottom:11px}.energy-input-group label small{font-weight:500;color:#81919a}.energy-input-group label strong{color:#009db6;white-space:nowrap}.energy-input-group input[type=number]{width:100%;padding:12px 13px;border:1px solid #d9e6e9;border-radius:3px;font:inherit;color:#183544;background:#fbfdfe;outline:none}.energy-input-group input:focus{border-color:#00b8d4;box-shadow:0 0 0 3px rgba(0,184,212,.1)}.energy-input-group input[type=range]{width:100%;accent-color:#00b8d4}.energy-range-labels{display:flex;justify-content:space-between;color:#93a2a9;font-size:10px;margin-top:3px}.energy-input-hint{font-size:11px;color:#778890;line-height:1.6;margin:4px 0 20px}.energy-input-hint i{color:#00a9c2;margin-right:5px}.energy-reset-btn{border:0;background:transparent;color:#078da3;font-size:11px;font-weight:900;letter-spacing:1px;padding:8px 0;cursor:pointer}.energy-reset-btn:hover{color:#07516a}.energy-result-panel{background:#0b2635;color:#fff;padding:42px 40px;display:flex;flex-direction:column;justify-content:center;position:relative;overflow:hidden}.energy-result-panel:after{content:"";position:absolute;width:260px;height:260px;border:1px solid rgba(20,229,249,.15);border-radius:50%;right:-110px;top:-100px;box-shadow:0 0 0 35px rgba(20,229,249,.025),0 0 0 70px rgba(20,229,249,.02)}.energy-result-label{font-size:11px;letter-spacing:2px;color:#a9c4ce;font-weight:800;position:relative;z-index:1}.energy-result-amount{font-size:clamp(35px,4vw,54px);font-weight:900;color:var(--e-cyan);letter-spacing:-2px;margin:15px 0 5px;position:relative;z-index:1;overflow-wrap:anywhere}.energy-result-caption{font-size:12px;color:#9db5bf;position:relative;z-index:1}.energy-result-divider{height:1px;background:rgba(255,255,255,.15);margin:30px 0 20px}.energy-result-row{display:flex;justify-content:space-between;gap:15px;padding:11px 0;border-bottom:1px solid rgba(255,255,255,.09);font-size:12px;color:#b6cbd3}.energy-result-row strong{color:#fff;text-align:right}.energy-result-row:last-of-type strong{color:var(--e-cyan)}.energy-result-footnote{font-size:10px;line-height:1.7;color:#829eaa;margin-top:22px}.energy-care{background:#f4fafb}.energy-care-grid{display:grid;grid-template-columns:.8fr 1.2fr;gap:75px}.energy-care-title h2{margin-bottom:15px}.energy-care-list{border-top:1px solid #d7e7eb}.energy-care-item{display:grid;grid-template-columns:42px 1fr 20px;gap:18px;align-items:start;padding:24px 0;border-bottom:1px solid #d7e7eb}.energy-care-item>span{font-size:12px;font-weight:900;color:#00a9c2;padding-top:4px}.energy-care-item h3{font-size:16px;font-weight:800;margin:0 0 7px}.energy-care-item p{font-size:13px;color:var(--e-muted);line-height:1.7;margin:0}.energy-care-item>i{color:#00a9c2;font-size:13px;padding-top:5px}.energy-final-cta{position:relative;overflow:hidden;background:#081b27;color:#fff;padding:90px 0}.energy-final-content{position:relative;z-index:2}.energy-final-content h2{font-size:clamp(38px,5vw,58px);font-weight:900;line-height:1.12;letter-spacing:-2px;margin:20px 0}.energy-final-content p{color:#b5c8d0;max-width:560px;line-height:1.8;margin-bottom:27px}.energy-cta-orb{position:absolute;width:430px;height:430px;border:1px solid rgba(20,229,249,.2);border-radius:50%;right:12%;top:50%;transform:translateY(-50%);box-shadow:0 0 0 50px rgba(20,229,249,.025),0 0 0 100px rgba(20,229,249,.02)}
@media(max-width:800px){.energy-section{padding:70px 0}.energy-hero{min-height:560px}.energy-hero:after{right:-230px}.energy-intro-grid,.energy-care-grid{grid-template-columns:1fr;gap:35px}.energy-battery-art{height:330px}.energy-benefit-grid{grid-template-columns:1fr}.energy-benefit-card{min-height:0}.energy-calculator-layout{grid-template-columns:1fr}.energy-calculator-heading{align-items:flex-start}.energy-care-grid{gap:25px}.energy-final-cta{padding:70px 0}.energy-cta-orb{right:-300px}}
@media(max-width:520px){.energy-container{width:min(100% - 32px,1160px)}.energy-hero h1{letter-spacing:-1.5px}.energy-hero-side-text{display:none}.energy-calculator-heading{gap:10px}.energy-calculator-stamp{width:72px;height:72px}.energy-calculator-stamp i{font-size:18px}.energy-calculator-stamp span{font-size:7px}.energy-input-panel,.energy-result-panel{padding:27px 22px}.energy-input-group label{align-items:flex-start;flex-direction:column;gap:5px}.energy-result-amount{font-size:36px}.energy-care-item{grid-template-columns:30px 1fr}.energy-care-item>i{display:none}}
</style>

<script>
(function () {
    const ids = ['dailyDistance', 'petrolConsumption', 'petrolPrice', 'evConsumption', 'electricityPrice'];
    const defaults = { dailyDistance: 30, petrolConsumption: 2.5, petrolPrice: 25000, evConsumption: 4, electricityPrice: 3000 };
    const get = id => document.getElementById(id);
    const money = value => Math.round(value).toLocaleString('vi-VN') + ' VNĐ';

    function calculate() {
        const distance = Math.max(0, Number(get('dailyDistance').value) || 0);
        const petrolUse = Math.max(0, Number(get('petrolConsumption').value) || 0);
        const petrolPrice = Math.max(0, Number(get('petrolPrice').value) || 0);
        const evUse = Math.max(0, Number(get('evConsumption').value) || 0);
        const electricityPrice = Math.max(0, Number(get('electricityPrice').value) || 0);
        const days = 365;
        const petrolYear = distance * days / 100 * petrolUse * petrolPrice;
        const electricYear = distance * days / 100 * evUse * electricityPrice;
        const savings = petrolYear - electricYear;

        get('distanceValue').textContent = distance.toLocaleString('vi-VN') + ' km';
        get('yearlySavings').textContent = (savings >= 0 ? '+' : '−') + money(Math.abs(savings));
        get('yearlyPetrolCost').textContent = money(petrolYear);
        get('yearlyElectricCost').textContent = money(electricYear);
        get('monthlySavings').textContent = (savings >= 0 ? '+' : '−') + money(Math.abs(savings / 12));
        get('yearlySavings').style.color = savings >= 0 ? '#14e5f9' : '#ffbd8a';
    }

    ids.forEach(id => get(id).addEventListener('input', calculate));
    get('resetCalculator').addEventListener('click', function () {
        ids.forEach(id => get(id).value = defaults[id]);
        calculate();
    });
    calculate();
})();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
