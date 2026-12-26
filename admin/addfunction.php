<?php
require_once __DIR__ . '/../security.php';
jetpack_require_admin();

require_once __DIR__ . '/../function/function.php';

// Only accept POST requests.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add.php');
    exit;
}

// Verify the CSRF token before processing the submitted data.
jetpack_verify_csrf();

function addUploadImage($file) {
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Có lỗi khi tải ảnh lên.');
    }

    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        throw new Exception('Ảnh không được lớn hơn 5MB.');
    }

    $folder = __DIR__ . '/../assets/images/products/';

    if (!is_dir($folder) && !mkdir($folder, 0775, true)) {
        throw new Exception('Không thể tạo thư mục lưu ảnh.');
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $info = getimagesize($file['tmp_name']);

    if (!$info || !isset($allowed[$info['mime']])) {
        throw new Exception('Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.');
    }

    $filename = uniqid('product_', true) . '.' . $allowed[$info['mime']];

    if (!move_uploaded_file($file['tmp_name'], $folder . $filename)) {
        throw new Exception('Không thể lưu ảnh.');
    }

    return 'assets/images/products/' . $filename;
}

function addGetArrayFile($files, $index) {
    if (!isset($files['error'][$index]) || $files['error'][$index] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    return [
        'name' => $files['name'][$index] ?? '',
        'type' => $files['type'][$index] ?? '',
        'tmp_name' => $files['tmp_name'][$index] ?? '',
        'error' => $files['error'][$index],
        'size' => $files['size'][$index] ?? 0
    ];
}

// Basic product validation.
$tenSP = jetpack_clean_input($_POST['TenSP'] ?? '');
$loaiXe = jetpack_clean_input($_POST['LoaiXe'] ?? '');
$giaRaw = $_POST['Gia'] ?? '';

$allowedTypes = ['Ô tô điện', 'Xe máy điện', 'Xe đạp điện'];

if (
    $tenSP === ''
    || !in_array($loaiXe, $allowedTypes, true)
    || !is_numeric($giaRaw)
    || (float)$giaRaw < 0
) {
    http_response_code(400);
    exit('Thông tin sản phẩm không hợp lệ. Vui lòng quay lại và kiểm tra các trường bắt buộc.');
}

$trangThai = (($_POST['TrangThai'] ?? '1') === '0') ? 0 : 1;

try {
    $conn->beginTransaction();

    // 01. Create the main product record.
    $heroImage = addUploadImage($_FILES['HeroImage'] ?? []);

    $stmt = $conn->prepare(
        "INSERT INTO sanpham (
            TenSP, LoaiXe, HangXe, HinhAnh, Gia,
            QuangDuong, CongSuatToiDa, BaoHanh,
            TieuDeHero, MoTaHero,
            MoTa2, MoTa3, MoTa4, MoTa5, MoTa6, MoTa7,
            TrangThai
        ) VALUES (
            :ten, :loai, :hang, :hinhanh, :gia,
            :quangduong, :congsuat, :baohanh,
            :tieude, :motahero,
            :mota2, :mota3, :mota4, :mota5, :mota6, :mota7,
            :trangthai
        )"
    );

    $stmt->execute([
        ':ten' => $tenSP,
        ':loai' => $loaiXe,
        ':hang' => jetpack_clean_input($_POST['HangXe'] ?? ''),
        ':hinhanh' => $heroImage,
        ':gia' => (float)$giaRaw,
        ':quangduong' => jetpack_clean_input($_POST['QuangDuong'] ?? ''),
        ':congsuat' => jetpack_clean_input($_POST['CongSuatToiDa'] ?? ''),
        ':baohanh' => jetpack_clean_input($_POST['BaoHanh'] ?? ''),
        ':tieude' => jetpack_clean_input($_POST['TieuDeHero'] ?? ''),
        ':motahero' => jetpack_clean_input($_POST['MoTaHero'] ?? ''),
        ':mota2' => jetpack_clean_input($_POST['MoTa2'] ?? ''),
        ':mota3' => jetpack_clean_input($_POST['MoTa3'] ?? ''),
        ':mota4' => jetpack_clean_input($_POST['MoTa4'] ?? ''),
        ':mota5' => jetpack_clean_input($_POST['MoTa5'] ?? ''),
        ':mota6' => jetpack_clean_input($_POST['MoTa6'] ?? ''),
        ':mota7' => jetpack_clean_input($_POST['MoTa7'] ?? ''),
        ':trangthai' => $trangThai
    ]);

    $productId = (int)$conn->lastInsertId();

    // 02. Product colors.
    $colorNames = $_POST['color_name'] ?? [];
    $colorHexes = $_POST['color_hex'] ?? [];

    foreach ($colorNames as $i => $rawName) {
        $name = jetpack_clean_input($rawName);

        if ($name === '') {
            continue;
        }

        $hex = jetpack_clean_input($colorHexes[$i] ?? '#FFFFFF');

        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $hex)) {
            $hex = '#FFFFFF';
        }

        $imageFile = addGetArrayFile($_FILES['color_image'] ?? [], $i);
        $colorImage = $imageFile ? addUploadImage($imageFile) : null;

        $stmt = $conn->prepare(
            "INSERT INTO sanpham_mau (MaSP, TenMau, MaHex, HinhAnh)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([$productId, $name, $hex, $colorImage]);
    }

    // 03. Gallery / carousel images.
    $imageGroups = $_POST['image_group'] ?? [];
    $imageCaptions = $_POST['image_caption'] ?? [];

    foreach ($imageGroups as $i => $rawGroup) {
        $imageFile = addGetArrayFile($_FILES['image_file'] ?? [], $i);

        if (!$imageFile) {
            continue;
        }

        $group = in_array($rawGroup, ['exterior', 'interior'], true)
            ? $rawGroup
            : 'exterior';

        $imagePath = addUploadImage($imageFile);
        $caption = jetpack_clean_input($imageCaptions[$i] ?? '');

        $stmt = $conn->prepare(
            "INSERT INTO sanpham_hinhanh
                (MaSP, NhomAnh, HinhAnh, MoTaHinh)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([$productId, $group, $imagePath, $caption]);
    }

    // 04. Product content sections.
    $sectionKeys = $_POST['section_key'] ?? [];
    $smallTitles = $_POST['section_small_title'] ?? [];
    $sectionTitles = $_POST['section_title'] ?? [];
    $sectionSubtitles = $_POST['section_subtitle'] ?? [];
    $sectionDescriptions = $_POST['section_description'] ?? [];
    $sectionLayouts = $_POST['section_layout'] ?? [];
    $sectionOrders = $_POST['section_order'] ?? [];
    $sectionStatuses = $_POST['section_status'] ?? [];

    foreach ($sectionKeys as $i => $rawKey) {
        $key = jetpack_clean_input($rawKey);
        $smallTitle = jetpack_clean_input($smallTitles[$i] ?? '');
        $title = jetpack_clean_input($sectionTitles[$i] ?? '');
        $subtitle = jetpack_clean_input($sectionSubtitles[$i] ?? '');
        $description = jetpack_clean_input($sectionDescriptions[$i] ?? '');

        $sectionFile = addGetArrayFile($_FILES['section_image'] ?? [], $i);

        if (
            $key === ''
            && $smallTitle === ''
            && $title === ''
            && $subtitle === ''
            && $description === ''
            && !$sectionFile
        ) {
            continue;
        }

        $validLayouts = ['default', 'wide', 'split', 'gallery', 'cards'];

        $layout = in_array($sectionLayouts[$i] ?? 'default', $validLayouts, true)
            ? $sectionLayouts[$i]
            : 'default';

        $order = (int)($sectionOrders[$i] ?? $i);
        $status = (int)($sectionStatuses[$i] ?? 1) ? 1 : 0;

        $background = $sectionFile ? addUploadImage($sectionFile) : null;

        $stmt = $conn->prepare(
            "INSERT INTO sanpham_section
                (MaSP, SectionKey, TieuDeNho, TieuDe, PhuDe,
                 MoTa, KieuHienThi, ThuTu, TrangThai, HinhNen)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $productId,
            $key,
            $smallTitle,
            $title,
            $subtitle,
            $description,
            $layout,
            $order,
            $status,
            $background
        ]);
    }

    // 05. Technical specification groups and their rows.
    $groupNames = $_POST['group_name'] ?? [];
    $specNames = $_POST['spec_name'] ?? [];
    $specValues = $_POST['spec_value'] ?? [];

    foreach ($groupNames as $i => $rawGroupName) {
        $groupName = jetpack_clean_input($rawGroupName);

        if ($groupName === '') {
            continue;
        }

        $stmt = $conn->prepare(
            "INSERT INTO sanpham_nhomthongso (MaSP, TenNhom, SoThuTu)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([$productId, $groupName, $i]);

        $groupId = (int)$conn->lastInsertId();

        $names = $specNames[$i] ?? [];
        $values = $specValues[$i] ?? [];

        foreach ($names as $j => $rawSpecName) {
            $specName = jetpack_clean_input($rawSpecName);

            if ($specName === '') {
                continue;
            }

            $specValue = jetpack_clean_input($values[$j] ?? '');

            $stmt = $conn->prepare(
                "INSERT INTO sanpham_thongso
                    (MaNhom, TenThongSo, GiaTri, SoThuTu)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->execute([
                $groupId,
                $specName,
                $specValue,
                $j
            ]);
        }
    }

    // Save all database changes.
    $conn->commit();

    // Rotate the CSRF token after successful submission.
    $_SESSION['jetpack_csrf_token'] = bin2hex(random_bytes(32));

    header('Location: edit.php?id=' . $productId . '&saved=1');
    exit;

} catch (Throwable $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    // Keep detailed error information in the server log.
    error_log('[JETPACK ADD PRODUCT] ' . $e->getMessage());

    http_response_code(500);

    echo '<!DOCTYPE html>
    <html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Lỗi thêm sản phẩm</title>
    </head>
    <body style="font-family:Arial,sans-serif;background:#F5FAFC;color:#172B3A;padding:30px">
        <h2>Không thể thêm sản phẩm</h2>
        <p>Đã xảy ra lỗi trong quá trình lưu dữ liệu. Vui lòng kiểm tra lại thông tin và thử lại.</p>
        <p><a href="add.php">Quay lại biểu mẫu</a></p>
    </body>
    </html>';
}
