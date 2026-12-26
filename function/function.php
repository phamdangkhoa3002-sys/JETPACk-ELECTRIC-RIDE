<?php
require_once __DIR__ . '/../config/cons.php';



function getAllProducts($conn) {

    $sql = "SELECT * FROM sanpham
            WHERE TrangThai = 1
            ORDER BY MaSP DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProductsByType($conn, $type) {

    $sql = "SELECT * FROM sanpham
            WHERE TrangThai = 1
            AND LoaiXe = :type
            ORDER BY MaSP DESC";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':type' => $type
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function formatPrice($price) {

    return number_format($price, 0, ',', '.') . ' VNĐ';
}
function escapeHTML($value) {

    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>


