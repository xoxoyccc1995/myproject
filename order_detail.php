<?php
session_start();
include 'config.php';

$order_id = intval($_GET['order_id'] ?? 0);
$customer_id = $_SESSION['customer_id'] ?? 0;

// --- ดึงคำสั่งซื้อ ---
$stmt_order = $conn->prepare("SELECT order_id, customer_id, receiver_name, phone, address, payment_method, total_amount 
                              FROM orders WHERE order_id=? AND customer_id=?");
$stmt_order->bind_param("ii", $order_id, $customer_id);
$stmt_order->execute();
$stmt_order->bind_result($oid, $cid, $rname, $phone, $addr, $pmethod, $total);
if ($stmt_order->fetch()) {
    $order = [
        'order_id' => $oid,
        'customer_id' => $cid,
        'receiver_name' => $rname,
        'phone' => $phone,
        'address' => $addr,
        'payment_method' => $pmethod,
        'total_amount' => $total
    ];
}
$stmt_order->close();


if (!$order) {
    die("❌ ไม่พบคำสั่งซื้อ: order_id=$order_id, customer_id=$customer_id");
}


// --- ดึงสินค้าใน order_items พร้อมรูป ---
$stmt_items = $conn->prepare("
    SELECT oi.*, p.image AS product_image
    FROM order_items oi
    LEFT JOIN products p ON oi.product_id = p.product_id
    WHERE oi.order_id = ?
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
<title>รายละเอียดคำสั่งซื้อ #<?= $order_id ?></title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&family=Pacifico&display=swap" rel="stylesheet">
<style>
body {
    font-family:'Prompt',sans-serif;
    background: linear-gradient(135deg,#fde2ec,#f3e5f5);
    padding:20px;
}

/* Container */
.container {
    max-width:900px;
    margin:auto;
    background:#fff0f5; /* โทนชมพู-ม่วง */
    padding:30px;
    border-radius:25px;
    box-shadow:0 12px 30px rgba(0,0,0,0.1);
}

/* Header */
h2,h3 {
    color:#8e24aa;
    font-family:'Pacifico',cursive;
    margin-bottom:15px;
}
h2::before { content:"📦 "; }
h2::after { content:" ✨"; }
h3::before { content:"💖 "; }

/* Table */
table {
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}
th, td {
    border-bottom:1px solid #f3e5f5;
    padding:12px;
    text-align:center;
}
th {
    background: linear-gradient(135deg,#f8bbd0,#f48fb1);
    color:#fff;
    font-weight:600;
}
tr:hover {
    background:#ffe6f0;
    transform: scale(1.01);
    transition: all 0.3s;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

/* Product image */
.product-img {
    width:60px;
    border-radius:12px;
    transition:0.3s;
}
.product-img:hover { transform: scale(1.1); }

.button {
    display:inline-block;
    padding:8px 16px; /* ทำให้ปุ่มสั้นลง */
    margin:5px;
    border-radius:20px;
    font-weight:600;
    text-decoration:none;
    transition:0.3s;
    box-shadow:0 6px 12px rgba(0,0,0,0.15);
}
.button:hover {
    transform: scale(1.08) rotate(-1deg);
    box-shadow:0 8px 16px rgba(0,0,0,0.2);
}

/* สีปุ่ม */
.btn-back {
    background: linear-gradient(135deg,#ffb74d,#ffa726); /* สีส้ม */
    color:#fff;
}
.btn-home {
    background: linear-gradient(135deg,#e57373,#d32f2f); /* สีแดง */
    color:#fff;
}
.btn-orders {
    background: linear-gradient(135deg,#fff3e0,#ffe0b2); /* สีครีม */
    color:#d81b60;
}


/* Total */
.total {
    text-align:right;
    font-weight:bold;
    color:#d81b60;
    font-size:18px;
    margin-top:15px;
}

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

<a href="javascript:history.back()" class="button btn-back"
   style="position:fixed; top:20px; left:20px; z-index:100;">
   🔙 ย้อนกลับ
</a>

<div class="container">
<h2>รายละเอียดคำสั่งซื้อ #<?= $order_id ?></h2>

<h3>ข้อมูลผู้รับ</h3>
<p><strong>ชื่อผู้รับ :</strong> <?= htmlspecialchars($order['receiver_name']) ?></p>
        <p><strong>เบอร์โทร :</strong> <?= htmlspecialchars($order['phone']) ?></p>
        <p><strong>ที่อยู่ :</strong> <?= nl2br(htmlspecialchars($order['address'])) ?></p>
        <p><strong>ช่องทางการชำระ :</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
        <p><strong>ยอดรวม :</strong> <?= number_format($order['total_amount'], 2) ?> บาท</p>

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

<div class="total">รวมทั้งหมด: <?= number_format($order['total_amount'],2) ?> ฿</div>

<!-- ปุ่ม -->
<div style="display:flex; justify-content:space-between; margin-top:20px;">
    <a href="my_orders.php" class="button btn-orders">📄 คำสั่งซื้อของฉัน</a>
    <a href="home.php" class="button btn-home">🏠 หน้าแรก</a>
</div>

</div>
</body>
</html>