<?php
// Load security settings first so headers and session settings are applied
// before the page outputs any HTML.
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/config/cons.php';

// Verify the shared security.php CSRF token on every POST request.
jetpack_verify_csrf();

$errors = [];
$success = false;
$fields = [
    'HoTen' => '', 'SoDienThoai' => '', 'Email' => '',
    'LoaiXe' => '', 'TenXe' => '', 'KenhLienHe' => 'Điện thoại',
    'ThoiGianLienHe' => '', 'NoiDung' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['website'])) {
        $errors[] = 'Không thể gửi yêu cầu. Vui lòng thử lại.';
    }
    // Read submitted values safely; ignore non-string input such as arrays.
    foreach ($fields as $key => $default) {
        $fields[$key] = jetpack_clean_input($_POST[$key] ?? $default);
    }

    if ($fields['HoTen'] === '' || mb_strlen($fields['HoTen']) > 150) {
        $errors[] = 'Vui lòng nhập họ tên (tối đa 150 ký tự).';
    }

    $phone = preg_replace('/[\s.\-]/', '', $fields['SoDienThoai']);
    if (!preg_match('/^(\+84|0)[0-9]{9,10}$/', $phone)) {
        $errors[] = 'Số điện thoại chưa đúng định dạng. Ví dụ: 0901234567.';
    }

    if ($fields['Email'] !== '' &&
        (!filter_var($fields['Email'], FILTER_VALIDATE_EMAIL) || mb_strlen($fields['Email']) > 150)) {
        $errors[] = 'Email không hợp lệ.';
    }

    if (!in_array($fields['LoaiXe'], ['', 'Ô tô điện', 'Xe máy điện', 'Xe đạp điện', 'Chưa xác định'], true)) {
        $errors[] = 'Loại xe không hợp lệ.';
    }
    if (!in_array($fields['KenhLienHe'], ['Điện thoại', 'Email', 'Zalo'], true)) {
        $errors[] = 'Kênh liên hệ không hợp lệ.';
    }
    if (mb_strlen($fields['TenXe']) > 150 ||
        mb_strlen($fields['ThoiGianLienHe']) > 100 ||
        mb_strlen($fields['NoiDung']) > 2000) {
        $errors[] = 'Vui lòng kiểm tra độ dài nội dung đã nhập.';
    }

    if (!$errors) {
        try {
            $sql = "INSERT INTO lienhe_tuvan
                (HoTen, SoDienThoai, Email, LoaiXe, TenXe, KenhLienHe,
                 ThoiGianLienHe, NoiDung, TrangThai, NgayGui)
                VALUES
                (:HoTen, :SoDienThoai, :Email, :LoaiXe, :TenXe, :KenhLienHe,
                 :ThoiGianLienHe, :NoiDung, 'Moi', NOW())";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':HoTen' => $fields['HoTen'],
                ':SoDienThoai' => $phone,
                ':Email' => $fields['Email'] ?: null,
                ':LoaiXe' => $fields['LoaiXe'] ?: null,
                ':TenXe' => $fields['TenXe'] ?: null,
                ':KenhLienHe' => $fields['KenhLienHe'],
                ':ThoiGianLienHe' => $fields['ThoiGianLienHe'] ?: null,
                ':NoiDung' => $fields['NoiDung'] ?: null
            ]);
            $success = true;
            foreach ($fields as $key => $value) {
                $fields[$key] = ($key === 'KenhLienHe') ? 'Điện thoại' : '';
            }
            // Rotate the shared CSRF token after a successful submission.
            unset($_SESSION['jetpack_csrf_token']);
            jetpack_csrf_token();
        } catch (PDOException $e) {
            $errors[] = 'Hệ thống chưa thể lưu yêu cầu. Vui lòng thử lại sau.';
        }
    }
}

function lienHeEscape($value) {
    return jetpack_safe_output($value);
}

include __DIR__ . '/includes/header.php';
?>

<style>
.contact-page{background:#f5fafc;color:#172b3a;padding-bottom:75px}
.contact-hero{position:relative;overflow:hidden;padding:85px 20px 75px;color:#fff;background:radial-gradient(circle at 82% 20%,rgba(20,229,249,.25),transparent 30%),linear-gradient(120deg,#08131d,#123247 58%,#087d91)}
.contact-hero-inner{position:relative;z-index:1;max-width:1140px;margin:auto}
.contact-tag{display:inline-block;color:#14e5f9;font-size:12px;font-weight:800;letter-spacing:2px;margin-bottom:15px}
.contact-hero h1{max-width:720px;font-size:clamp(34px,5vw,58px);font-weight:800;line-height:1.12;margin:0 0 18px}
.contact-hero h1 span{color:#14e5f9}
.contact-hero p{max-width:650px;color:rgba(255,255,255,.78);font-size:16px;line-height:1.8;margin:0}
.contact-wrap{max-width:1140px;margin:-35px auto 0;padding:0 18px;position:relative;z-index:2}
.contact-layout{display:grid;grid-template-columns:minmax(0,1.55fr) minmax(270px,.8fr);gap:24px;align-items:start}
.contact-form-card,.contact-info-card{background:#fff;border:1px solid #e6eef2;border-radius:18px;box-shadow:0 16px 45px rgba(20,55,75,.08)}
.contact-form-card{padding:32px}.contact-info-card{padding:28px}
.contact-heading{margin-bottom:25px}.contact-heading h2{font-size:25px;font-weight:800;margin:0 0 8px}
.contact-heading p,.contact-info-card>p{color:#71808a;line-height:1.7;margin:0}
.contact-form .form-label{color:#263b49;font-size:14px;font-weight:700;margin-bottom:8px}
.contact-form .form-control,.contact-form .form-select{min-height:48px;border:1px solid #dce6eb;border-radius:10px;padding:11px 13px;box-shadow:none}
.contact-form textarea.form-control{min-height:125px;resize:vertical}
.contact-form .form-control:focus,.contact-form .form-select:focus{border-color:#14cfe2;box-shadow:0 0 0 3px rgba(20,207,226,.12)}
.contact-submit{border:0;border-radius:10px;background:#14cfe2;color:#09212b;font-weight:800;padding:14px 24px;transition:.2s}
.contact-submit:hover{background:#00b8d4;transform:translateY(-2px)}
.contact-info-card h3{font-size:21px;font-weight:800;margin:0 0 12px}
.contact-info-item{display:flex;gap:14px;margin:21px 0;align-items:flex-start}
.contact-info-icon{width:43px;height:43px;flex:0 0 43px;display:grid;place-items:center;color:#008da1;background:#e7fbfd;border-radius:12px}
.contact-info-item strong{display:block;font-size:14px;margin-bottom:4px}
.contact-info-item span{color:#71808a;font-size:13px;line-height:1.6}
.contact-note{background:#f0fbfc;border:1px solid #d5f4f7;border-radius:12px;padding:16px;color:#46616d;font-size:13px;line-height:1.65;margin-top:25px}
.contact-alert{border-radius:10px}.contact-required{color:#dc3545}
@media(max-width:850px){.contact-layout{grid-template-columns:1fr}}
@media(max-width:576px){.contact-hero{padding:65px 18px}.contact-form-card,.contact-info-card{padding:22px 18px}.contact-wrap{padding:0 12px}}
</style>

<main class="contact-page">
    <section class="contact-hero">
        <div class="contact-hero-inner">
            <span class="contact-tag">JETPACK ELECTRIC RIDE · CUSTOMER CARE</span>
            <h1>Bạn cần tư vấn?<br><span>Chúng tôi luôn sẵn sàng.</span></h1>
            <p>Để lại thông tin, đội ngũ JETPACK ELECTRIC RIDE sẽ liên hệ hỗ trợ bạn tìm hiểu sản phẩm, lựa chọn mẫu xe và giải đáp thắc mắc.</p>
        </div>
    </section>

    <div class="contact-wrap">
        <div class="contact-layout">
            <section class="contact-form-card">
                <div class="contact-heading">
                    <h2>Gửi yêu cầu tư vấn</h2>
                    <p>Các mục có dấu <span class="contact-required">*</span> là bắt buộc.</p>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success contact-alert"><i class="fa-solid fa-circle-check me-2"></i>Gửi yêu cầu thành công! Chúng tôi sẽ liên hệ với bạn sớm nhất.</div>
                <?php endif; ?>
                <?php if ($errors): ?>
                    <div class="alert alert-danger contact-alert">
                        <strong>Vui lòng kiểm tra lại:</strong>
                        <ul class="mb-0 mt-2"><?php foreach ($errors as $error): ?><li><?= lienHeEscape($error) ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" class="contact-form">
                    <?= jetpack_csrf_field() ?>
                    <div style="position:absolute;left:-9999px" aria-hidden="true">
                        <label for="website">Website</label><input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="HoTen">Họ và tên <span class="contact-required">*</span></label>
                            <input class="form-control" id="HoTen" name="HoTen" maxlength="150" required placeholder="Nhập họ và tên" value="<?= lienHeEscape($fields['HoTen']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="SoDienThoai">Số điện thoại <span class="contact-required">*</span></label>
                            <input class="form-control" type="tel" id="SoDienThoai" name="SoDienThoai" maxlength="20" required placeholder="0901234567" value="<?= lienHeEscape($fields['SoDienThoai']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="Email">Email</label>
                            <input class="form-control" type="email" id="Email" name="Email" maxlength="150" placeholder="example@email.com" value="<?= lienHeEscape($fields['Email']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="LoaiXe">Loại xe quan tâm</label>
                            <select class="form-select" id="LoaiXe" name="LoaiXe">
                                <option value="">-- Chọn loại xe --</option>
                                <?php foreach (['Ô tô điện','Xe máy điện','Xe đạp điện','Chưa xác định'] as $type): ?>
                                    <option value="<?= lienHeEscape($type) ?>" <?= $fields['LoaiXe'] === $type ? 'selected' : '' ?>><?= lienHeEscape($type) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="TenXe">Mẫu xe quan tâm</label>
                            <input class="form-control" id="TenXe" name="TenXe" maxlength="150" placeholder="Ví dụ: VF 3, VF 5..." value="<?= lienHeEscape($fields['TenXe']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="KenhLienHe">Muốn được liên hệ qua</label>
                            <select class="form-select" id="KenhLienHe" name="KenhLienHe">
                                <?php foreach (['Điện thoại','Zalo','Email'] as $channel): ?>
                                    <option value="<?= lienHeEscape($channel) ?>" <?= $fields['KenhLienHe'] === $channel ? 'selected' : '' ?>><?= lienHeEscape($channel) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="ThoiGianLienHe">Thời gian thuận tiện để liên hệ</label>
                            <input class="form-control" id="ThoiGianLienHe" name="ThoiGianLienHe" maxlength="100" placeholder="Ví dụ: 8:00 - 17:00, các ngày trong tuần" value="<?= lienHeEscape($fields['ThoiGianLienHe']) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="NoiDung">Nội dung cần tư vấn</label>
                            <textarea class="form-control" id="NoiDung" name="NoiDung" maxlength="2000" placeholder="Bạn muốn tìm hiểu thêm thông tin gì về xe?"><?= lienHeEscape($fields['NoiDung']) ?></textarea>
                        </div>
                        <div class="col-12 d-flex flex-wrap align-items-center gap-3 mt-4">
                            <button type="submit" class="contact-submit">Gửi yêu cầu tư vấn <i class="fa-solid fa-arrow-right ms-2"></i></button>
                            <small class="text-muted">Thông tin được sử dụng để hỗ trợ tư vấn.</small>
                        </div>
                    </div>
                </form>
            </section>

            <aside class="contact-info-card">
                <h3>Kết nối với chúng tôi</h3>
                <p>Đội ngũ tư vấn sẵn sàng hỗ trợ bạn trong quá trình tìm hiểu và lựa chọn xe điện.</p>
                <div class="contact-info-item">
                    <div class="contact-info-icon"><i class="fa-solid fa-phone"></i></div>
                    <div><strong>Hotline tư vấn</strong><span>Để lại số điện thoại trong biểu mẫu, chúng tôi sẽ liên hệ lại.</span></div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-info-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div><strong>Email</strong><span>Cung cấp email để nhận thông tin tư vấn.</span></div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-info-icon"><i class="fa-solid fa-car-side"></i></div>
                    <div><strong>Tư vấn sản phẩm</strong><span>Thông tin mẫu xe, màu sắc, tính năng và giá bán.</span></div>
                </div>
                <div class="contact-note"><i class="fa-solid fa-circle-info me-1"></i>Đây là biểu mẫu tiếp nhận yêu cầu tư vấn trên website. Vui lòng nhập thông tin chính xác để việc hỗ trợ được thuận tiện.</div>
            </aside>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
