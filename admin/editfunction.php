<?php
require_once __DIR__ . '/../security.php';
jetpack_require_admin();

require_once __DIR__ . '/../function/function.php';

// Only accept POST requests.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: quantri.php");
    exit;
}

// Verify CSRF token before processing any changes.
jetpack_verify_csrf();

$id = (int)($_POST['MaSP'] ?? 0);
if ($id <= 0) {
    die("Mã sản phẩm không hợp lệ.");
}

/* Upload image and return its relative path. */
function editUploadImage($file) {
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("Có lỗi khi tải ảnh lên.");
    }

    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        throw new Exception("Ảnh không được lớn hơn 5MB.");
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $info = getimagesize($file['tmp_name']);
    if (!$info || !isset($allowed[$info['mime']])) {
        throw new Exception("Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.");
    }

    $folder = __DIR__ . '/../assets/images/products/';
    if (!is_dir($folder) && !mkdir($folder, 0775, true)) {
        throw new Exception("Không thể tạo thư mục lưu ảnh.");
    }

    $filename = uniqid('product_', true) . '.' . $allowed[$info['mime']];
    if (!move_uploaded_file($file['tmp_name'], $folder . $filename)) {
        throw new Exception("Không thể lưu ảnh.");
    }

    return 'assets/images/products/' . $filename;
}

/* Read one file from a multiple-file input. */
function editGetArrayFile($files, $index) {
    if (
        !isset($files['error'][$index]) ||
        $files['error'][$index] === UPLOAD_ERR_NO_FILE
    ) {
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

try {
    $conn->beginTransaction();

    // 01. Basic product information.
    $stmt = $conn->prepare(
        "UPDATE sanpham SET
            TenSP = :ten,
            LoaiXe = :loai,
            HangXe = :hang,
            Gia = :gia,
            QuangDuong = :quangduong,
            CongSuatToiDa = :congsuat,
            BaoHanh = :baohanh,
            TieuDeHero = :tieude,
            MoTaHero = :mota,
            TrangThai = :trangthai
         WHERE MaSP = :id"
    );

    $stmt->execute([
        ':ten' => trim($_POST['TenSP'] ?? ''),
        ':loai' => $_POST['LoaiXe'] ?? '',
        ':hang' => trim($_POST['HangXe'] ?? ''),
        ':gia' => max(0, (float)($_POST['Gia'] ?? 0)),
        ':quangduong' => trim($_POST['QuangDuong'] ?? ''),
        ':congsuat' => trim($_POST['CongSuatToiDa'] ?? ''),
        ':baohanh' => trim($_POST['BaoHanh'] ?? ''),
        ':tieude' => trim($_POST['TieuDeHero'] ?? ''),
        ':mota' => trim($_POST['MoTaHero'] ?? ''),
        ':trangthai' => (int)($_POST['TrangThai'] ?? 1) ? 1 : 0,
        ':id' => $id
    ]);

    // 02. Additional product descriptions.
    $descriptionFields = ['MoTa2', 'MoTa3', 'MoTa4', 'MoTa5', 'MoTa6', 'MoTa7'];
    $updates = [];
    $params = [':id' => $id];

    foreach ($descriptionFields as $field) {
        if (array_key_exists($field, $_POST)) {
            $updates[] = "$field = :$field";
            $params[":$field"] = trim($_POST[$field]);
        }
    }

    if ($updates) {
        $stmt = $conn->prepare("UPDATE sanpham SET " . implode(', ', $updates) . " WHERE MaSP = :id");
        $stmt->execute($params);
    }

    // 03. Main / hero image.
    if (isset($_FILES['HeroImage']) && $_FILES['HeroImage']['error'] !== UPLOAD_ERR_NO_FILE) {
        $image = editUploadImage($_FILES['HeroImage']);
        $stmt = $conn->prepare("UPDATE sanpham SET HinhAnh = ? WHERE MaSP = ?");
        $stmt->execute([$image, $id]);
    }

    // 04. Sections, including their individual HinhNen image.
    $sectionIds = $_POST['section_id'] ?? [];
    $sectionKeys = $_POST['section_key'] ?? [];
    $smallTitles = $_POST['section_small_title'] ?? [];
    $titles = $_POST['section_title'] ?? [];
    $subtitles = $_POST['section_subtitle'] ?? [];
    $descriptions = $_POST['section_description'] ?? [];
    $layouts = $_POST['section_layout'] ?? [];
    $orders = $_POST['section_order'] ?? [];
    $statuses = $_POST['section_status'] ?? [];
    $savedSections = [];

    foreach ($sectionIds as $i => $rawSectionId) {
        $sectionId = (int)$rawSectionId;

        $data = [
            $sectionKeys[$i] ?? '',
            $smallTitles[$i] ?? '',
            $titles[$i] ?? '',
            $subtitles[$i] ?? '',
            $descriptions[$i] ?? '',
            $layouts[$i] ?? 'default',
            (int)($orders[$i] ?? $i),
            (int)($statuses[$i] ?? 0)
        ];

        if ($sectionId > 0) {
            $stmt = $conn->prepare(
                "UPDATE sanpham_section SET
                    SectionKey = ?, TieuDeNho = ?, TieuDe = ?,
                    PhuDe = ?, MoTa = ?, KieuHienThi = ?,
                    ThuTu = ?, TrangThai = ?
                 WHERE MaSection = ? AND MaSP = ?"
            );
            $stmt->execute(array_merge($data, [$sectionId, $id]));
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO sanpham_section
                    (MaSP, SectionKey, TieuDeNho, TieuDe, PhuDe, MoTa, KieuHienThi, ThuTu, TrangThai)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute(array_merge([$id], $data));
            $sectionId = (int)$conn->lastInsertId();
        }

        $savedSections[] = $sectionId;

        $file = editGetArrayFile($_FILES['section_image'] ?? [], $i);
        if ($file) {
            $image = editUploadImage($file);
            $stmt = $conn->prepare(
                "UPDATE sanpham_section SET HinhNen = ? WHERE MaSection = ? AND MaSP = ?"
            );
            $stmt->execute([$image, $sectionId, $id]);
        }
    }

    // Delete sections removed from the editor. The form always submits section_id[].
    $stmt = $conn->prepare("SELECT MaSection FROM sanpham_section WHERE MaSP = ?");
    $stmt->execute([$id]);
    $oldSections = $stmt->fetchAll(PDO::FETCH_COLUMN);
    $deleteSection = $conn->prepare("DELETE FROM sanpham_section WHERE MaSection = ? AND MaSP = ?");

    foreach ($oldSections as $oldId) {
        if (!in_array((int)$oldId, $savedSections, true)) {
            $deleteSection->execute([$oldId, $id]);
        }
    }

    // 05. Product colors and their images.
    {
        $savedColors = [];
$colorIds = $_POST['color_id'] ?? [];
        $colorNames = $_POST['color_name'] ?? [];
        $colorHexes = $_POST['color_hex'] ?? [];

        foreach ($colorIds as $i => $rawColorId) {
            $colorId = (int)$rawColorId;
            $name = trim($colorNames[$i] ?? '');
            $hex = trim($colorHexes[$i] ?? '#FFFFFF');

            if ($name === '') {
                if ($colorId > 0) {
                    continue;
                }
                continue;
            }

            if (!preg_match('/^#[0-9a-fA-F]{6}$/', $hex)) {
                $hex = '#FFFFFF';
            }

            $file = editGetArrayFile($_FILES['color_image'] ?? [], $i);
            $newImage = $file ? editUploadImage($file) : null;

            if ($colorId > 0) {
                $stmt = $conn->prepare(
                    "UPDATE sanpham_mau SET TenMau = ?, MaHex = ? WHERE MaMau = ? AND MaSP = ?"
                );
                $stmt->execute([$name, $hex, $colorId, $id]);

                if ($newImage) {
                    $stmt = $conn->prepare(
                        "UPDATE sanpham_mau SET HinhAnh = ? WHERE MaMau = ? AND MaSP = ?"
                    );
                    $stmt->execute([$newImage, $colorId, $id]);
                }
            } else {
                $stmt = $conn->prepare(
                    "INSERT INTO sanpham_mau (MaSP, TenMau, MaHex, HinhAnh) VALUES (?, ?, ?, ?)"
                );
                $stmt->execute([$id, $name, $hex, $newImage]);
                $colorId = (int)$conn->lastInsertId();
            }

            $savedColors[] = $colorId;
        }

        $stmt = $conn->prepare("SELECT MaMau FROM sanpham_mau WHERE MaSP = ?");
        $stmt->execute([$id]);
        $oldColors = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $deleteColor = $conn->prepare("DELETE FROM sanpham_mau WHERE MaMau = ? AND MaSP = ?");

        foreach ($oldColors as $oldId) {
            if (!in_array((int)$oldId, $savedColors, true)) {
                $deleteColor->execute([$oldId, $id]);
            }
        }
    }

    // 06. Exterior / interior carousel and gallery images.
 {
        $savedImages = [];
$imageIds = $_POST['image_id'] ?? [];
        $imageGroups = $_POST['image_group'] ?? [];
        $captions = $_POST['image_caption'] ?? [];

        foreach ($imageIds as $i => $rawImageId) {
            $imageId = (int)$rawImageId;
            $group = $imageGroups[$i] ?? 'exterior';

            if (!in_array($group, ['exterior', 'interior'], true)) {
                $group = 'exterior';
            }

            $caption = trim($captions[$i] ?? '');
            $file = editGetArrayFile($_FILES['image_file'] ?? [], $i);
            $newImage = $file ? editUploadImage($file) : null;

            if ($imageId > 0) {
                $stmt = $conn->prepare(
                    "UPDATE sanpham_hinhanh SET NhomAnh = ?, MoTaHinh = ? WHERE MaHinh = ? AND MaSP = ?"
                );
                $stmt->execute([$group, $caption, $imageId, $id]);

                if ($newImage) {
                    $stmt = $conn->prepare(
                        "UPDATE sanpham_hinhanh SET HinhAnh = ? WHERE MaHinh = ? AND MaSP = ?"
                    );
                    $stmt->execute([$newImage, $imageId, $id]);
                }
                $savedImages[] = $imageId;
            } elseif ($newImage) {
                $stmt = $conn->prepare(
                    "INSERT INTO sanpham_hinhanh (MaSP, NhomAnh, HinhAnh, MoTaHinh) VALUES (?, ?, ?, ?)"
                );
                $stmt->execute([$id, $group, $newImage, $caption]);
                $savedImages[] = (int)$conn->lastInsertId();
            }
        }

        $stmt = $conn->prepare("SELECT MaHinh FROM sanpham_hinhanh WHERE MaSP = ?");
        $stmt->execute([$id]);
        $oldImages = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $deleteImage = $conn->prepare("DELETE FROM sanpham_hinhanh WHERE MaHinh = ? AND MaSP = ?");

        foreach ($oldImages as $oldId) {
            if (!in_array((int)$oldId, $savedImages, true)) {
                $deleteImage->execute([$oldId, $id]);
            }
        }
    }

    // 07. Technical specification groups and rows.
    $groupIds = $_POST['group_id'] ?? [];
    $groupNames = $_POST['group_name'] ?? [];
    $specNames = $_POST['spec_name'] ?? [];
    $specValues = $_POST['spec_value'] ?? [];
    $savedGroups = [];

    foreach ($groupIds as $i => $rawGroupId) {
        $groupId = (int)$rawGroupId;
        $groupName = trim($groupNames[$i] ?? '');

        if ($groupName === '') {
            continue;
        }

        if ($groupId > 0) {
            $stmt = $conn->prepare(
                "UPDATE sanpham_nhomthongso SET TenNhom = ?, SoThuTu = ? WHERE MaNhom = ? AND MaSP = ?"
            );
            $stmt->execute([$groupName, $i, $groupId, $id]);
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO sanpham_nhomthongso (MaSP, TenNhom, SoThuTu) VALUES (?, ?, ?)"
            );
            $stmt->execute([$id, $groupName, $i]);
            $groupId = (int)$conn->lastInsertId();
        }

        $savedGroups[] = $groupId;

        $stmt = $conn->prepare("DELETE FROM sanpham_thongso WHERE MaNhom = ?");
        $stmt->execute([$groupId]);

        $names = $specNames[$i] ?? [];
        $values = $specValues[$i] ?? [];

        foreach ($names as $j => $name) {
            $name = trim($name);
            if ($name === '') {
                continue;
            }

            $stmt = $conn->prepare(
                "INSERT INTO sanpham_thongso (MaNhom, TenThongSo, GiaTri, SoThuTu) VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$groupId, $name, $values[$j] ?? '', $j]);
        }
    }

    $stmt = $conn->prepare("SELECT MaNhom FROM sanpham_nhomthongso WHERE MaSP = ?");
    $stmt->execute([$id]);
    $oldGroups = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($oldGroups as $oldId) {
        if (!in_array((int)$oldId, $savedGroups, true)) {
            $stmt = $conn->prepare("DELETE FROM sanpham_thongso WHERE MaNhom = ?");
            $stmt->execute([$oldId]);

            $stmt = $conn->prepare("DELETE FROM sanpham_nhomthongso WHERE MaNhom = ? AND MaSP = ?");
            $stmt->execute([$oldId, $id]);
        }
    }

$conn->commit();

// Generate a new CSRF token after a successful update.
$_SESSION['jetpack_csrf_token'] = bin2hex(random_bytes(32));

header("Location: edit.php?id=" . $id . "&saved=1");
exit;

}catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log("JETPACK EDIT PRODUCT ERROR: " . $e->getMessage());

    die("Có lỗi xảy ra khi cập nhật sản phẩm. Vui lòng kiểm tra lại dữ liệu.");
}
?>