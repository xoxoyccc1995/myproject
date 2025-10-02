<?php
include 'config.php';

// ตรวจสอบ id
if (!isset($_GET['id'])) {
    die("❌ ไม่พบรหัสสินค้า <a href='manage_products.php'>กลับหน้าจัดการสินค้า</a>");
}

$id = intval($_GET['id']);

// ลบสินค้า
$stmt = $conn->prepare("DELETE FROM products WHERE product_id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $message = "✅ ลบสินค้าเรียบร้อยแล้ว";
} else {
    $message = "❌ เกิดข้อผิดพลาด: " . $conn->error;
}

$stmt->close();
$conn->close();
?>