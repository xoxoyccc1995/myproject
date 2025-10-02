<?php
include 'config.php'; // ไฟล์เชื่อมต่อฐานข้อมูล clothing_system

// ตรวจสอบว่าเป็นโหมด "แก้ไข" หรือไม่
$edit_mode = false;
$product = [
    'name' => '',
    'description' => '',
    'size' => '',
    'color' => '',
    'price' => '',
    'category' => '',
    'image' => 'default.png'
];

if (isset($_GET['id'])) {
    $edit_mode = true;
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM products WHERE product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        echo "ไม่พบสินค้าที่ต้องการแก้ไข";
        exit;
    }
    $stmt->close();
}

// เมื่อกดบันทึก
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $size = $_POST['size'];
    $color = $_POST['color'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    // อัปโหลดรูป (ถ้ามี)
    $image = $product['image']; // ค่าเริ่มต้น (ตอนแก้ไขใช้รูปเดิม)
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "images/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    }

    if ($edit_mode) {
        // ใช้ prepared statement ปลอดภัยกว่า
        $stmt = $conn->prepare("UPDATE products 
            SET name=?, description=?, size=?, color=?, price=?, category=?, image=? 
            WHERE product_id=?");
        $stmt->bind_param("sssssdsi", $name, $description, $size, $color, $price, $category, $image, $id);

        if ($stmt->execute()) {
            $msg = "✅ แก้ไขสินค้าสำเร็จ!";
        } else {
            $msg = "❌ เกิดข้อผิดพลาด: " . $stmt->error;
        }
        $stmt->close();
    }

    // เสร็จแล้วกลับไปหน้าจัดการสินค้า
    header("Location: manage_product.php?msg=" . urlencode($msg));
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>✏️ แก้ไขสินค้า - Pikunee Online</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&display=swap" rel="stylesheet">
<style>
body {
    font-family:'Prompt',sans-serif;
    background: linear-gradient(135deg,#fde2ec,#f3e5f5);
    margin:0;
    padding:30px;
    position: relative;
    overflow-x: hidden;
}
form {
    max-width:600px;
    margin:20px auto;
    background:#fff;
    padding:25px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(135, 50, 64, 0.1);
    position: relative;
    z-index: 1;
}
h2 {
    text-align:center;
    color:#8e24aa;
    margin-bottom:20px;
    font-size:28px;
}
label {
    font-weight:600;
    display:block;
    margin-top:12px;
    color:#8e24aa;
}
input, textarea {
    width:90%;
    padding:10px;
    margin-top:6px;
    border:1px solid #ccc;
    border-radius:10px;
    font-size:14px;
    transition:0.3s;
}
input:focus, textarea:focus { border-color:#d81b60; box-shadow:0 0 8px #d81b6033; outline:none; }

/* ปุ่มบันทึกริมขวา */
.submit-btn-wrapper {
    text-align:right;
    margin-top:15px;
}

select {
    width: 93%;             /* กว้างเต็มฟอร์ม */
    padding: 10px;           /* เหมือน input */
    margin-top: 6px;
    border: 1px solid #ccc;
    border-radius: 10px;
    font-size: 14px;
    transition: 0.3s;
    box-sizing: border-box;
    height: 42px;            /* ความสูงเท่า input */
    background-color: #fff;
}

select:focus {
    border-color: #d81b60;
    box-shadow: 0 0 8px #d81b6033;
    outline: none;
}


button {
    background: linear-gradient(135deg,#81d4fa,#29b6f6);
    border:none;
    padding:12px 24px;
    border-radius:25px;
    font-weight:600;
    cursor:pointer;
    margin-top:15px;
    color:#fff;
    font-size:16px;
    transition:all 0.3s;
}
button:hover {
    background: linear-gradient(225deg,#29b6f6,#81d4fa);
    transform:scale(1.05) translateY(-2px);
    box-shadow:0 6px 15px rgba(0,0,0,0.25);
}
.back-home {
    display:inline-block;
    background: linear-gradient(135deg,#ffe0b2,#ffcc80);
    color:#ff8800;
    font-weight:600;
    padding:10px 20px;
    border-radius:25px;
    text-decoration:none;
    font-size:16px;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
    transition:0.3s;
    margin-bottom:20px;
}
.back-home:hover {
    background: linear-gradient(135deg,#ffd699,#ffb74d);
    color:#fff;
    transform: scale(1.05);
}
.current-img {
    display:block;
    margin:15px auto;
    width:100%;          /* ขยายเต็มความกว้างฟอร์ม */
    height:auto;          /* ให้สัดส่วนคงเดิม */
    max-height:1000px;     /* ปรับสูงสุดเพื่อไม่ให้ใหญ่เกินไป */
    object-fit:cover;
    border-radius:20px;   /* มุมโค้ง */
    box-shadow:0 6px 20px rgba(0,0,0,0.25);
    transition: transform 0.3s, box-shadow 0.3s;
}
.current-img:hover {
    transform: scale(1.03);
    box-shadow:0 8px 25px rgba(0,0,0,0.35);
}


/* Emoji Background */
.emoji-background {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
    pointer-events: none;
    overflow: hidden;
}
.emoji-background span {
    position: absolute;
    top: -50px;
    opacity:0.8;
    font-size: 20px;
    animation-name: floatDown;
    animation-timing-function: linear;
    animation-iteration-count: infinite;
}
@keyframes floatDown {
    0% { transform: translateY(0) rotate(0deg); opacity:0; }
    10% { opacity:1; }
    100% { transform: translateY(110vh) rotate(360deg); opacity:0; }
}
</style>
</head>
<body>
<!-- Emoji Background -->
<div class="emoji-background">
<?php
$emojis = ['✨','🌸','🌟','💖','🌷','💫','🌈','💎','🌺','🌻'];
for($i=0;$i<25;$i++){
    $emoji = $emojis[array_rand($emojis)];
    $left = rand(0,100);
    $size = rand(18,30);
    $duration = rand(6,12);
    $delay = rand(0,5000)/1000;
    echo "<span style='left:{$left}%; font-size:{$size}px; animation-duration:{$duration}s; animation-delay:{$delay}s;'>{$emoji}</span>";
}
?>
</div>

<h2>✏️ แก้ไขสินค้า</h2>
<form method="post" enctype="multipart/form-data">
    <label>ชื่อสินค้า</label>
    <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
    
    <label>รายละเอียด</label>
    <textarea name="description"><?= htmlspecialchars($product['description']) ?></textarea>
    
    <label>ไซส์</label>
    <input type="text" name="size" value="<?= htmlspecialchars($product['size']) ?>">
    
    <label>สี</label>
    <input type="text" name="color" value="<?= htmlspecialchars($product['color'] ?? '') ?>">
    
    <label>ราคา</label>
    <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>
    
    <label>หมวดหมู่</label>
    <input type="text" name="category" value="<?= htmlspecialchars($product['category']) ?>" placeholder="พิมพ์หมวดหมู่เองได้">

    <label>รูปภาพ</label>
    <input type="file" name="image">
    <label>รูปปัจจุบัน</label>
    <img src="images/<?= htmlspecialchars($product['image']) ?>" width="120" class="current-img">
    
    <div class="submit-btn-wrapper">
        <button type="submit">💾 บันทึกการแก้ไข</button>
    </div>
</form>

  <!-- ปุ่มย้อนกลับ -->
<div style="text-align:center; margin-top:20px;">
    <a href="manage_product.php" class="back-home">🔙 ย้อนกลับ</a>
</div>

</div>
</body>
</html>
