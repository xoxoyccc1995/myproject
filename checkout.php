<?php
session_start();
include 'config.php';

// ตรวจสอบ session checkout
if(!isset($_SESSION['checkout'])){
    header("Location: shipping.php");
    exit;
}

$checkout = $_SESSION['checkout'];
$cart = $checkout['cart'] ?? [];
$receiver_name = $checkout['receiver_name'] ?? '';
$phone = $checkout['phone'] ?? '';
$address = $checkout['address'] ?? '';
$payment_method = $checkout['payment_method'] ?? '';

$total = 0;
foreach($cart as $item){
    $total += $item['price'] * $item['quantity'];
}

// ถ้ากดปุ่มยืนยันคำสั่งซื้อ
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['confirm_order'])){
    $customer_id = $_SESSION['customer_id'];

    // --- บันทึก orders ---
    $stmt_order = $conn->prepare("
        INSERT INTO orders (customer_id, receiver_name, phone, address, payment_method, total_amount)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt_order->bind_param("issssd", $customer_id, $receiver_name, $phone, $address, $payment_method, $total);
    $stmt_order->execute();
    $order_id = $stmt_order->insert_id;
    $stmt_order->close();

    // --- บันทึก order_items ---
    $stmt_item = $conn->prepare("
        INSERT INTO order_items (order_id, product_id, product_name, size, color, quantity, price)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    foreach($cart as $item){
        $stmt_item->bind_param(
            "iisssid",
            $order_id,
            $item['product_id'],
            $item['name'],
            $item['size'],
            $item['color'],
            $item['quantity'],
            $item['price']
        );
        $stmt_item->execute();
    }
    $stmt_item->close();

    // --- ล้าง session ---
    unset($_SESSION['checkout']);

    // --- ไปหน้า success ---
    header("Location: success.php?order_id=".$order_id);
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ตรวจสอบคำสั่งซื้อ</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&display=swap" rel="stylesheet">
<style>
body {
    font-family:'Prompt', sans-serif;
    background: linear-gradient(135deg,#fde2ec,#f3e5f5);
    margin:0; padding:20px;
}

/* Container */
.container {
    max-width: 800px;
    margin: 40px auto;
    background: #fff;
    padding: 30px 25px;
    border-radius: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

/* Headers */
h2 {
    text-align:center;
    color:#8e24aa;
    margin-bottom: 20px;
}
h3 {
    color:#d81b60;
    margin-bottom:10px;
}

/* Table */
table {
    width:100%;
    border-collapse:collapse;
    margin-bottom:20px;
}
th, td {
    border-bottom:1px solid #f3e5f5;
    padding:12px;
    text-align:center;
}
th {
    background: #f8bbd0;
    color:#fff;
    font-weight:600;
    border-radius:8px;
}
tr:hover {
    background:#ffe6f0;
    transform: scale(1.01);
    transition: all 0.2s;
}

/* Buttons */
button {
    width:100%;
    padding:12px;
    font-size:16px;
    font-weight:600;
    border:none;
    border-radius:20px;
    cursor:pointer;
    background: linear-gradient(135deg,#ffb6c1,#ff69b4);
    color:white;
    transition:0.3s;
    margin-top:10px;
}
button:hover {
    background: linear-gradient(135deg,#ff69b4,#f48fb1);
    transform: scale(1.05);
}

/* Links */
a {
    text-decoration:none;
    color:#d81b60;
    font-weight:500;
    transition:0.2s;
}
a:hover { color:#ad1457; }

/* Emoji Background */
.emoji-background {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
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

/* Images in table */
td img {
    width:50px; border-radius:10px;
}
</style>
</head>
<body>

<!-- Emoji background -->
<div class="emoji-background">
<?php
$emojis = ['🌸','✨','💖','🌷','🌟','💐','🌺','🍃','🌼','💫','🌈','💎','🌻','🌹'];
for($i=0;$i<30;$i++){
    $emoji = $emojis[array_rand($emojis)];
    $left = rand(0,100);
    $size = rand(14,28);
    $duration = rand(8,15);
    $delay = rand(0,5000)/1000;
    echo "<span style='left:{$left}%; font-size:{$size}px; animation-duration:{$duration}s; animation-delay:{$delay}s;'>{$emoji}</span>";
}
?>
</div>

<div class="container">
<h2>🛒 ตรวจสอบคำสั่งซื้อ</h2>

<h3>ข้อมูลผู้รับ</h3>
<p>ชื่อ: <strong><?= htmlspecialchars($receiver_name) ?></strong></p>
<p>เบอร์: <strong><?= htmlspecialchars($phone) ?></strong></p>
<p>ที่อยู่: <strong><?= nl2br(htmlspecialchars($address)) ?></strong></p>
<p>ช่องทางชำระเงิน: <strong><?= htmlspecialchars($payment_method) ?></strong></p>

<h3>รายการสินค้า</h3>
<table>
<tr><th>สินค้า</th><th>ชื่อ</th><th>ขนาด</th><th>สี</th><th>จำนวน</th><th>ราคา/ชิ้น</th><th>รวม</th></tr>
<?php foreach($cart as $item):
$subtotal = $item['price'] * $item['quantity'];
$image = $item['image'] ?? 'no-image.png';
?>
<tr>
<td><img src="images/<?= htmlspecialchars($image) ?>" alt=""></td>
<td><?= htmlspecialchars($item['name']) ?></td>
<td><?= htmlspecialchars($item['size']?:'-') ?></td>
<td><?= htmlspecialchars($item['color']?:'-') ?></td>
<td><?= intval($item['quantity']) ?></td>
<td><?= number_format($item['price'],2) ?> ฿</td>
<td><?= number_format($subtotal,2) ?> ฿</td>
</tr>
<?php endforeach; ?>
<tr>
<td colspan="6" style="text-align:right; font-weight:600;">รวมทั้งหมด</td>
<td style="font-weight:600; color:#d81b60;"><?= number_format($total,2) ?> ฿</td>
</tr>
</table>

<form method="post">
    <button type="submit" name="confirm_order">✅ ยืนยันคำสั่งซื้อ</button>
</form>

<p style="text-align:center; margin-top:15px;">
    <a href="shipping.php">✏️ แก้ไขที่อยู่จัดส่ง</a> | 
    <a href="cart.php">🛒 แก้ไขตะกร้า</a>
</p>
</div>

</body>
</html>
