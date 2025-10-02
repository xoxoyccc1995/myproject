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
    $sql = "SELECT * FROM products WHERE product_id = $id";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        echo "ไม่พบสินค้าที่ต้องการแก้ไข";
        exit;
    }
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
        // อัปเดตข้อมูล
        $sql = "UPDATE products 
                SET name='$name', description='$description', size='$size', color='$color',
                    price='$price', category='$category', image='$image'
                WHERE product_id=$id";
        if ($conn->query($sql) === TRUE) {
            $msg = "✅ แก้ไขสินค้าสำเร็จ!";
        } else {
            $msg = "❌ เกิดข้อผิดพลาด: " . $conn->error;
        }
    } else {
        // เพิ่มข้อมูลใหม่
        $sql = "INSERT INTO products (name, description, size, color, price, category, image)
                VALUES ('$name','$description','$size','$color','$price','$category','$image')";
        if ($conn->query($sql) === TRUE) {
            $msg = "✅ เพิ่มสินค้าสำเร็จ!";
        } else {
            $msg = "❌ เกิดข้อผิดพลาด: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title><?= $edit_mode ? "แก้ไขสินค้า" : "เพิ่มสินค้าใหม่" ?></title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&family=Pacifico&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Prompt', sans-serif;
    background-color: #fde2ec;
    margin: 0; padding: 20px;
    position: relative;
    overflow-x: hidden;
}

/* Emoji Background */
.emoji-background {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    z-index: -1;
    pointer-events: none;
    overflow: hidden;
}
.emoji-background span {
    position: absolute;
    top: -50px;
    opacity: 0.8;
    font-size: 20px;
    animation-name: floatDown;
    animation-timing-function: linear;
    animation-iteration-count: infinite;
}
@keyframes floatDown {
    0% { transform: translateY(0) rotate(0deg); opacity: 0; }
    10% { opacity: 1; }
    100% { transform: translateY(110vh) rotate(360deg); opacity: 0; }
}

h2 {
    font-family: 'Pacifico', cursive;
    color: #8e24aa;
    text-align: center;
    font-size: 32px;
    margin-bottom: 30px;
}

form {
    max-width: 500px;
    margin: 0 auto;
    background: #fff;
    padding: 25px;
    border-radius: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

label { font-weight:500; color:#555; display:block; margin-top:10px; }

input[type=text], input[type=number], textarea {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ddd;
    border-radius: 15px;
    font-size: 14px;
    box-sizing: border-box;
}

/* ปรับ select ให้ตรงกับ input */
select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ddd;
    border-radius: 15px;
    font-size: 14px;
    box-sizing: border-box;
    height: 44px;           /* ความสูงเท่ากับ input */
    line-height: 20px;      /* ให้ข้อความตรงกลาง */
    background-color: #fff; /* ป้องกัน select โปร่งแสง */
}

textarea {
    resize: vertical;
}

a.back-home {
    display:inline-block;
    margin-bottom:15px;
    padding:8px 18px;
    border-radius:25px;
    font-weight:600;
    text-decoration:none;
    background: linear-gradient(135deg,#ffe0b2,#ffcc80);
    color:#FF8800;
    box-shadow:0 4px 10px rgba(255,136,0,0.4);
    transition: all 0.3s ease;
}
a.back-home:hover {
    background: linear-gradient(225deg,#fb8c00,#ffb74d);
    color:#fff;
    transform: scale(1.05);
}


button {
    padding: 10px 25px;
    border: none;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    background: linear-gradient(135deg,#f8bbd0,#f48fb1);
    color: #fff;
    box-shadow: 0 4px 10px rgba(244,143,177,0.4);
    transition: all 0.3s ease;
    font-size: 16px;
}

button:hover {
    background: linear-gradient(225deg,#f48fb1,#ec407a);
    transform: scale(1.05);
    box-shadow: 0 8px 15px rgba(244,143,177,0.5);
}

.button-container {
    text-align: right;  /* ชิดขวา */
    margin-top: 15px;
}


a.back-link {
    display: inline-block;
    margin-top: 15px;
    text-decoration: none;
    color: #ff4081;
    font-weight: 600;
}

a.back-link:hover {
    text-decoration: underline;
}

img.preview {
    display: block;
    width: 100%;    /* เต็มกรอบฟอร์ม */
    height: auto;
    border-radius: 15px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    margin-top: 10px;
}


.msg {
    text-align: center;
    font-size: 16px;
    margin-bottom: 15px;
}
.msg.success { color: green; }
.msg.error { color: red; }
</style>
</head>
<body>

<!-- Emoji Background -->
<div class="emoji-background">
<?php
$emojis = ['✨','🌸','🌟','💖','🌷','💫','🌈','💎','🌺','🌻'];
for($i=0;$i<15;$i++){
    $emoji = $emojis[array_rand($emojis)];
    $left = rand(0,100);
    $size = rand(18,30);
    $duration = rand(6,12);
    $delay = rand(0,5000)/1000;
    echo "<span style='left:{$left}%; font-size:{$size}px; animation-duration:{$duration}s; animation-delay:{$delay}s;'>{$emoji}</span>";
}
?>
</div>

<!-- ปุ่มย้อนกลับ -->
<a href="manage_product.php" class="back-home">🔙 ย้อนกลับ</a>

<h2><?= $edit_mode ? "แก้ไขสินค้า" : "เพิ่มสินค้าใหม่" ?></h2>


<?php if(isset($msg)): ?>
    <div class="msg <?= strpos($msg,'✅')!==false?'success':'error' ?>"><?= $msg ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <label>ชื่อสินค้า </label>
    <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

    <label>รายละเอียด </label>
    <textarea name="description"><?= htmlspecialchars($product['description']) ?></textarea>
    
    <label>ไซส์:</label>
    <select name="size" class="select-style">
        <option value="S">S</option>
        <option value="M">M</option>
        <option value="L">L</option>
        <option value="XL">XL</option>
        <option value="S,M,L,XL">S,M,L,XL</option>
    </select>

    <label>สี:</label>
    <input type="text" name="color" value="<?= htmlspecialchars($product['color']) ?>">

    <label>ราคา </label>
    <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>

    <label>หมวดหมู่</label>
    <input type="text" name="category" value="<?= htmlspecialchars($product['category']) ?>" placeholder="พิมพ์หมวดหมู่เองได้">

    <label>รูปภาพ</label>
    <input type="file" name="image">

    <?php if ($edit_mode && !empty($product['image'])): ?>
        <div class="image-preview">
            <p>รูปปัจจุบัน:</p>
            <img src="<?= 'images/' . htmlspecialchars($product['image']) ?>" class="preview">
        </div>
    <?php endif; ?>

    <div class="button-container">
    <button type="submit">
        <?php echo $edit_mode ? "บันทึกการแก้ไข" : "เพิ่มสินค้า"; ?>
    </button>
</div>

</form>


</body>
</html>
