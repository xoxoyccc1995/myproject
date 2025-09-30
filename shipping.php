<?php
session_start();
if(!isset($_SESSION['customer_id'])) header("Location: login.php");

// โหลด cart: มาจาก session
if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){
    $cart = $_SESSION['cart'];
} else {
    die("❌ ตะกร้าว่าง ไม่มีสินค้า");
}

// ถ้า submit ฟอร์ม shipping
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['receiver_name'])){
    // สร้าง session สำหรับ checkout
    $_SESSION['checkout'] = [
        'cart' => $cart,
        'receiver_name'=>$_POST['receiver_name'],
        'phone'=>$_POST['phone'],
        'address'=>$_POST['address'],
        'payment_method'=>$_POST['payment_method']
    ];

    header("Location: checkout.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ที่อยู่จัดส่ง</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&display=swap" rel="stylesheet">
<style>
body {
    font-family:'Prompt',sans-serif;
    background: linear-gradient(135deg,#ffe0f0,#fff5f8);
    padding:20px; 
    margin:0;
}

/* กล่อง Container */ 
.container{ 
    max-width:600px; 
    margin:auto; 
    background:#fff; 
    padding:25px; 
    border-radius:25px; 
    box-shadow:0 8px 20px rgba(0,0,0,0.1); 
    position:relative; }


/* Header */
h2{
    text-align:center;
    color:#d81b60;
    margin-bottom:20px;
}


/* Inputs ให้อยู่ตรงกลาง */
input, textarea, select {
    display: block;          /* ทำให้ element เป็น block เพื่อจัด margin */
    margin: 10px auto;       /* auto ด้านซ้ายและขวา = จัดกลางแนวนอน */
    width: 90%;
    max-width: 500px;
    padding: 12px;
    border-radius: 10px;
    border: 1px solid #f3c1d5;
    outline: none;
    transition: 0.3s;
    box-sizing: border-box;
}

input:focus, textarea:focus, select:focus {
    border-color: #d81b60;
    box-shadow: 0 0 8px rgba(216,27,96,0.2);
}

.button {
    display: inline-block;
    padding: 12px 28px;
    border-radius: 25px;
    font-weight: 600;
    text-decoration: none;
    font-size: 16px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    cursor: pointer;
    position: relative;
}

/* ปุ่มกลับไปตะกร้า สีชมพู */
.btn-back {
    background: linear-gradient(135deg,#ffb6c1,#ff80ab);
    color: #fff;
}
.btn-back:hover {
    background: linear-gradient(225deg,#ff80ab,#ff4081);
    transform: translateY(-4px) scale(1.05);
    box-shadow: 0 8px 20px rgba(0,0,0,0.25);
}

/* ปุ่มตรวจสอบคำสั่งซื้อ สีเขียว */
.btn-confirm {
    background: linear-gradient(135deg,#a8e6a3,#00c853);
    color: #fff;
}
.btn-confirm:hover {
    background: linear-gradient(225deg,#00c853,#69f0ae);
    transform: translateY(-4px) scale(1.05);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
}

/* เอฟเฟกต์น่ารักๆ เพิ่มฟองอากาศบน hover */
.btn-back::after, .btn-confirm::after {
    content: '';
    position: absolute;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: rgba(255,255,255,0.6);
    top: 50%;
    left: 50%;
    pointer-events: none;
    transform: translate(-50%, -50%) scale(0);
    transition: transform 0.4s ease, opacity 0.4s ease;
}
.button:hover::after {
    transform: translate(-50%, -50%) scale(3);
    opacity: 0;
}



/* Emoji Background */
.emoji-bg{
    position:fixed;
    top:0;left:0;width:100%;height:100%;
    z-index:-1;
    pointer-events:none;
    overflow:hidden;
}
.emoji-bg span{
    position:absolute;
    top:-50px;
    font-size:20px;
    opacity:0.8;
    animation-name:floatDown;
    animation-timing-function: linear;
    animation-iteration-count: infinite;
}
@keyframes floatDown{
    0% { transform: translateY(0) rotate(0deg); opacity:0; }
    10%{ opacity:1; }
    100%{ transform: translateY(110vh) rotate(360deg); opacity:0; }
}
</style>
</head>
<body>

<!-- Emoji น่ารักๆ ลอยหลัง -->
<div class="emoji-bg">
<?php
$emojis = ['🌸','💖','✨','🌷','🌟','💐','🌺','🍃','🌼','💫','🌈','🌹'];
for($i=0;$i<30;$i++){
    $emoji = $emojis[array_rand($emojis)];
    $left = rand(0,100);
    $size = rand(16,28);
    $duration = rand(8,15);
    $delay = rand(0,5000)/1000;
    echo "<span style='left:{$left}%; font-size:{$size}px; animation-duration:{$duration}s; animation-delay:{$delay}s;'>{$emoji}</span>";
}
?>
</div>

<div class="container">
<h2>📦 กรอกที่อยู่จัดส่ง</h2>
<form action="" method="post">

<?php foreach($cart as $key=>$item): ?>
<input type="hidden" name="cart[<?= $key ?>][product_id]" value="<?= $item['product_id'] ?>">
<input type="hidden" name="cart[<?= $key ?>][name]" value="<?= htmlspecialchars($item['name']) ?>">
<input type="hidden" name="cart[<?= $key ?>][price]" value="<?= $item['price'] ?>">
<input type="hidden" name="cart[<?= $key ?>][size]" value="<?= $item['size'] ?>">
<input type="hidden" name="cart[<?= $key ?>][color]" value="<?= $item['color'] ?>">
<input type="hidden" name="cart[<?= $key ?>][quantity]" value="<?= $item['quantity'] ?>">
<input type="hidden" name="cart[<?= $key ?>][image]" value="<?= htmlspecialchars($item['image'] ?? '') ?>">
<?php endforeach; ?>

<input type="text" name="receiver_name" placeholder="ชื่อผู้รับ" required>
<input type="text" name="phone" placeholder="เบอร์โทรศัพท์" required>
<textarea name="address" placeholder="ที่อยู่จัดส่ง" required></textarea>
<select name="payment_method" required>
<option value="">-- เลือกช่องทางชำระเงิน --</option>
<option value="cod">เก็บเงินปลายทาง (COD)</option>
<option value="bank_transfer">โอนเงินผ่านธนาคาร</option>
</select>

<div class="button-row" style="display:flex; justify-content:space-between; margin-top:20px;">
    <a href="cart.php" class="button btn-back">🔙 กลับไปตะกร้า</a>
    <button type="submit" class="button btn-confirm">✅ ตรวจสอบคำสั่งซื้อ</button>
</div>
</form>
</div>
</body>
</html>