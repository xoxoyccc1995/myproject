<?php
session_start();
include 'config.php';

// รับ order_id จาก URL
$order_id = intval($_GET['order_id'] ?? 0);
$customer_id = $_SESSION['customer_id'] ?? 0;

if(!$order_id || !$customer_id){
    die("❌ ไม่พบคำสั่งซื้อหรือคุณยังไม่ได้เข้าสู่ระบบ");
}

// --- ดึงคำสั่งซื้อ ---
$stmt_order = $conn->prepare("
    SELECT * FROM orders 
    WHERE order_id=? AND customer_id=?
");
$stmt_order->bind_param("ii", $order_id, $customer_id);
$stmt_order->execute();
$result_order = $stmt_order->get_result();
$order = $result_order->fetch_assoc();
$stmt_order->close();

if(!$order){
    die("❌ ไม่พบคำสั่งซื้อ");
}

// --- ดึงสินค้าใน order_items พร้อมรูป ---
$stmt_items = $conn->prepare("
    SELECT oi.*, p.image AS product_image
    FROM order_items oi
    LEFT JOIN products p ON oi.product_id = p.product_id
    WHERE oi.order_id=?
");
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$items = $stmt_items->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_items->close();
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>คำสั่งซื้อสำเร็จ #<?= $order_id ?></title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&family=Pacifico&display=swap" rel="stylesheet">
<style>
body {
    font-family:'Prompt',sans-serif;
    background: linear-gradient(135deg,#fff0f5,#f9f5ff);
    padding:20px;
    margin:0;
}

/* Container */
.container {
    max-width:850px;
    margin:auto;
    background:#ffffffdd;
    padding:30px;
    border-radius:25px;
    box-shadow:0 12px 25px rgba(0,0,0,0.08);
    position:relative;
    overflow:hidden;
    transition: transform 0.3s;
}
.container:hover {
    transform: scale(1.01);
}

/* Header */
h2,h3 {
    font-family:'Pacifico',cursive;
    color:#8e24aa;
    text-align:center;
}
h2 { font-size:32px; margin-bottom:10px; }
h3 { font-size:22px; margin-top:25px; margin-bottom:12px; }

/* ข้อความขอบคุณ */
.thankyou-text {
    text-align:center;
    font-size:18px;
    font-weight:500;
    color:#d81b60;
    margin-bottom:20px;
}

/* Table */
table {
    width:100%;
    border-collapse:separate;
    border-spacing:0 10px;
    margin-top:15px;
}
table th, table td {
    padding:12px;
    text-align:center;
    font-size:14px;
    border-radius:12px;
}
table th {
    background: #f8bbd0;
    color:#4a148c;
    font-weight:600;
}
table tr {
    background:#fff;
    box-shadow:0 3px 8px rgba(0,0,0,0.05);
    transition: 0.3s;
}
table tr:hover {
    transform: scale(1.01);
    box-shadow:0 6px 15px rgba(0,0,0,0.1);
}

/* Product image */
.product-img {
    width:50px;
    height:50px;
    border-radius:12px;
    object-fit:cover;
    transition: transform 0.3s;
}
.product-img:hover {
    transform: scale(1.1) rotate(-5deg);
}

/* Total */
.total {
    text-align:right;
    font-weight:bold;
    font-size:18px;
    margin-top:15px;
    color:#d81b60;
}

/* Buttons */
.button {
    display:inline-block;
    padding:10px 20px;
    margin:10px 5px;
    border-radius:25px;
    font-weight:600;
    text-decoration:none;
    text-align:center;
    cursor:pointer;
    transition: all 0.3s ease;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    font-size:14px;
}
.button:hover {
    transform: scale(1.05);
    box-shadow:0 6px 18px rgba(0,0,0,0.12);
}

/* ปุ่มคำสั่งซื้อเป็นสีชมพูเข้ม */
.btn-orders {
    background: linear-gradient(135deg,#d81b60,#8e24aa);
    color:#fff;
}
.btn-orders:hover {
    background: linear-gradient(225deg,#8e24aa,#d81b60);
}

/* ปุ่มหน้าแรกเป็นสีส้ม */
.btn-home {
    background: linear-gradient(135deg,#ff9800,#ffb74d);
    color:#fff;
}
.btn-home:hover {
    background: linear-gradient(225deg,#ffb74d,#ff9800);
}

/* Emoji floating */
.emoji-background {
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    z-index:-1;
    pointer-events:none;
    overflow:hidden;
}
.emoji-background span {
    position:absolute;
    top:-50px;
    font-size:20px;
    opacity:0.7;
    animation-name:floatDown;
    animation-timing-function:linear;
    animation-iteration-count:infinite;
}
@keyframes floatDown {
    0% { transform: translateY(0) rotate(0deg); opacity:0; }
    10% { opacity:1; }
    100% { transform: translateY(110vh) rotate(360deg); opacity:0; }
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
<h2>🎉 สั่งซื้อสำเร็จ!#<?= $order['order_id'] ?></h2>
<p class="thankyou-text">💖 ขอบคุณที่ใช้บริการ Pikunee Online 💖</p>

<h3>ข้อมูลผู้รับ</h3>
<p><strong>ชื่อ :</strong> <?= htmlspecialchars($order['receiver_name']) ?></p>
<p><strong>เบอร์โทร :</strong> <?= htmlspecialchars($order['phone']) ?></p>
<p><strong>ที่อยู่ :</strong> <?= nl2br(htmlspecialchars($order['address'])) ?></p>
<p><strong>ช่องทางชำระเงิน :</strong> <?= htmlspecialchars($order['payment_method']) ?></p>

<h3>รายการสินค้า</h3>
<table>
<tr>
<th>สินค้า</th>
<th>ชื่อ</th>
<th>ขนาด</th>
<th>สี</th>
<th>จำนวน</th>
<th>ราคา/ชิ้น</th>
<th>รวม</th>
</tr>
<?php foreach($items as $item): $subtotal = $item['price']*$item['quantity']; ?>
<tr>
<td><img src="images/<?= htmlspecialchars($item['product_image'] ?? 'default.png') ?>" class="product-img"></td>
<td><?= htmlspecialchars($item['product_name']) ?></td>
<td><?= htmlspecialchars($item['size']) ?></td>
<td><?= htmlspecialchars($item['color']) ?></td>
<td><?= intval($item['quantity']) ?></td>
<td><?= number_format($item['price'],2) ?> ฿</td>
<td><?= number_format($subtotal,2) ?> ฿</td>
</tr>
<?php endforeach; ?>
</table>

<div class="total">ยอดรวมทั้งหมด: <?= number_format($order['total_amount'],2) ?> ฿</div>

<div style="display:flex; justify-content:space-between; margin-top:20px;">
    <a href="my_orders.php" class="button btn-orders">📄 คำสั่งซื้อของฉัน</a>
    <a href="home.php" class="button btn-home">🏠 หน้าแรก</a>
</div>

</div>

</body>
</html>
