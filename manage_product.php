<?php
session_start();
include 'config.php';

// ---------------- เพิ่มสินค้า ----------------
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $size = $_POST['size'];
    $color = $_POST['color'];
    $price = $_POST['price'];
    $category = $_POST['category'] ?? '';


    $image = "default.png";
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "images/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image);
    }

    $stmt = $conn->prepare("UPDATE products SET name=?, description=?, size=?, color=?, price=?, category=?, image=? WHERE product_id=?");
    $stmt->bind_param("sssssdsi", $name, $description, $size, $color, $price, $category, $image, $id);
    $stmt->execute();
    $stmt->close();

    $_SESSION['success'] = "✅ เพิ่มสินค้าเรียบร้อย";
    header("Location: manage_product.php");
    exit;
}

// ---------------- แก้ไขสินค้า ----------------
if (isset($_POST['edit'])) {
    $id = $_POST['product_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $size = $_POST['size'];
    $color = $_POST['color'];
    $price = $_POST['price'];
    $category = $_POST['category'] ?? '';


    $image = $_POST['current_image'];
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "images/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image);
    }

    $stmt = $conn->prepare("UPDATE products SET name=?, description=?, size=?, color=?, price=?, category=?, image=? WHERE product_id=?");
    $stmt->bind_param("sssssdsi", $name, $description, $size, $color, $price, $category, $image, $id);
    $stmt->execute();
    $stmt->close();

    $_SESSION['success'] = "✅ แก้ไขสินค้าเรียบร้อย";
    header("Location: manage_product.php");
    exit;
}

// ---------------- ลบสินค้า ----------------
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM products WHERE product_id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        $_SESSION['success'] = "❌ ลบสินค้าเรียบร้อย";
    } else {
        $_SESSION['success'] = "⚠️ ID สินค้าไม่ถูกต้อง";
    }
    header("Location: manage_product.php");
    exit;
}

// ---------------- ดึงรายการสินค้า ----------------
$sql = "SELECT * FROM products ORDER BY created_at ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>📋 จัดการสินค้า - Pikunee Online</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&display=swap" rel="stylesheet">
<style>
body {
    font-family:'Prompt',sans-serif;
    background:linear-gradient(135deg,#fde2ec,#f3e5f5);
    margin:0;
    padding:30px;
}
.container {
    max-width:1100px;
    margin:auto;
    background:#fff;
    padding:30px;
    border-radius:25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}
h2 { text-align:center; color:#6a1b9a; margin-bottom:20px; font-size:28px; }
.message {
    text-align:center;
    padding:12px;
    background:#dcedc8;
    color:#33691e;
    border-radius:12px;
    margin-bottom:15px;
    font-weight:600;
}
.back-btn, .add-btn {
    display:inline-block;
    padding:10px 22px;
    border-radius:25px;
    font-weight:600;
    text-decoration:none;
    font-size:16px;
    box-shadow:0 4px 12px rgba(0,0,0,0.2);
    transition:0.3s;
}
.back-btn {
    background:linear-gradient(135deg,#ffe0b2,#ffcc80);
    color:#ff8800;
}
.back-btn:hover { background:linear-gradient(135deg,#ffd699,#ffb74d); color:#fff; transform:scale(1.05); }
.add-btn {
    background: linear-gradient(135deg,#f48fb1,#ec407a);
    color:#fff;
    position:relative;
}
.add-btn:hover {
    background: linear-gradient(225deg,#ec407a,#f48fb1);
    transform: scale(1.08) translateY(-2px);
    box-shadow:0 6px 16px rgba(0,0,0,0.35);
}
.add-btn::after {
    content:'';
    position:absolute;
    top:-2px; left:-2px; right:-2px; bottom:-2px;
    border-radius:25px;
    border:2px solid rgba(255,255,255,0.5);
    opacity:0;
    transition:0.3s;
}
.add-btn:hover::after { opacity:1; }

/* ตาราง */
table { width:100%; border-collapse:collapse; margin-top:20px; font-size:14px; }
table th, table td { border-bottom:1px solid #eee; padding:12px; text-align:center; }
table th { background:#f8bbd0; color:#4a148c; font-weight:600; }
img { width:70px; border-radius:12px; }

/* ปุ่มแก้ไข/ลบ */
.action-btn {
    display:inline-block;
    padding:6px 14px;
    border-radius:20px;
    font-size:14px;
    font-weight:600;
    text-decoration:none;
    margin-left:5px;
    transition: all 0.3s ease;
    box-shadow:0 4px 12px rgba(0,0,0,0.2);
}
.edit-btn {
    background: linear-gradient(135deg,#81d4fa,#29b6f6);
    color:#fff;
}
.edit-btn:hover { background: linear-gradient(225deg,#29b6f6,#81d4fa); transform:scale(1.05); }
.delete-btn {
    background: linear-gradient(135deg,#ef9a9a,#e57373);
    color:#fff;
}
.delete-btn:hover { background: linear-gradient(225deg,#e57373,#ef9a9a); transform:scale(1.05); }

/* Responsive */
@media(max-width:900px) {
    table th, table td { font-size:12px; padding:8px; }
    .back-btn, .add-btn { padding:8px 18px; font-size:14px; }
}
</style>
</head>
<body>
<div class="container">
<h2>📋 จัดการสินค้า</h2>

<?php if(isset($_SESSION['success'])): ?>
<div class="message"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <a href="home.php" class="back-btn">🏠 หน้าแรก</a>
    <a href="add_product.php" class="add-btn">➕ เพิ่มสินค้า</a>
</div>

<table>
<tr>
<th>รหัส</th>
<th>รูปภาพ</th>
<th>ชื่อสินค้า</th>
<th>รายละเอียด</th>
<th>ไซส์</th>
<th>สี</th>
<th>ราคา</th>
<th>หมวดหมู่</th>
<th>จัดการ</th>
</tr>
<?php if($result->num_rows>0): ?>
<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= $row['product_id'] ?></td>
<td><img src="images/<?= htmlspecialchars($row['image']) ?>" alt=""></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['description']) ?></td>
<td><?= htmlspecialchars($row['size']) ?></td>
<td><?= !empty($row['color']) ? htmlspecialchars($row['color']) : 'ยังไม่ได้กำหนด' ?></td>
<td><?= number_format($row['price'],2) ?> ฿</td>
<td>
<?php 
if(!empty($row['category'])){
    echo htmlspecialchars($row['category']); 
}else{
    echo 'ยังไม่ได้กำหนด';
}
?>
</td>

<td style="text-align:right;">
    <a href="edit_product.php?id=<?= $row['product_id'] ?>" class="action-btn edit-btn">✏️ แก้ไข</a>
    <a href="manage_product.php?delete=<?= $row['product_id'] ?>" class="action-btn delete-btn" onclick="return confirm('ลบสินค้านี้หรือไม่?')">❌ ลบ</a>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="9" class="empty">ไม่มีสินค้า</td></tr>
<?php endif; ?>
</table>
</div>
</body>
</html>
