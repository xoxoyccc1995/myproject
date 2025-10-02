<?php
// ป้องกัน Browser Cache
header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

session_start();
include 'config.php';

// ตรวจสอบ login
$customer_id = $_SESSION['customer_id'] ?? 0;
if(!$customer_id){
    header("Location: login.php");
    exit;
}

// ดึงคำสั่งซื้อใหม่จาก DB ทุกครั้ง
$stmt = $conn->prepare("SELECT * FROM orders WHERE customer_id=? ORDER BY order_id DESC");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();
$orders = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>คำสั่งซื้อของฉัน</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&family=Pacifico&display=swap" rel="stylesheet">
<style>
body{
    font-family:'Prompt',sans-serif;
    background: linear-gradient(135deg,#ffe0f0,#fff5f8);
    padding:20px;
    margin:0;
    overflow-x:hidden;
}

/* Container */
.container{
    max-width:950px;
    margin:auto;
    background:#ffffffdd;
    padding:30px;
    border-radius:25px;
    box-shadow:0 12px 30px rgba(0,0,0,0.15);
    position:relative;
    z-index:2;
    backdrop-filter: blur(6px);
}

/* Header */
h2{
    color:#d81b60;
    font-family:'Pacifico',cursive;
    margin-bottom:25px;
    text-align:center;
    font-size:2.2em;
}

/* Table */
table{
    width:100%;
    border-collapse:separate;
    border-spacing:0 10px;
}
th,td{
    padding:14px;
    text-align:center;
}
th{
    background: linear-gradient(135deg,#f48fb1,#ec407a);
    color:#fff;
    border-radius:12px 12px 0 0;
}
tr{
    background:#fff;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}
tr:hover{
    transform: scale(1.02);
    box-shadow:0 6px 16px rgba(0,0,0,0.15);
}

/* Button */
.button{
    padding:8px 18px;
    border-radius:20px;
    font-weight:600;
    text-decoration:none;
    transition:0.3s;
    background: linear-gradient(135deg,#81c784,#4caf50);
    color:#fff;
    display:inline-block;
}
.button:hover{
    transform: translateY(-3px) scale(1.05);
    box-shadow:0 8px 16px rgba(0,0,0,0.2);
}

/* ปุ่มกลับหน้าแรก */
.btn-home{
    background:linear-gradient(135deg,#ffcc80,#ff9800);
    color:#fff !important;
}

/* Emoji background */
.emoji-bg{
    position:fixed;
    top:0;left:0;width:100%;height:100%;
    z-index:1;
    pointer-events:none;
    overflow:hidden;
}
.emoji-bg span{
    position:absolute;
    top:-50px;
    font-size:22px;
    opacity:0.8;
    animation: floatDown linear infinite;
}
@keyframes floatDown{
    0% { transform: translateY(0) rotate(0deg); opacity:0; }
    10%{ opacity:1; }
    100%{ transform: translateY(110vh) rotate(360deg); opacity:0; }
}
</style>
</head>
<body>

<!-- Emoji background -->
<div class="emoji-bg">
<?php
$emojis = ['🌸','💖','✨','🛍️','🎀','💐','🌈','⭐','🍭','🦋'];
for($i=0;$i<25;$i++){
    $emoji = $emojis[array_rand($emojis)];
    $left = rand(0,100);
    $size = rand(18,28);
    $duration = rand(8,14);
    $delay = rand(0,5000)/1000;
    echo "<span style='left:{$left}%; font-size:{$size}px; animation-duration:{$duration}s; animation-delay:{$delay}s;'>{$emoji}</span>";
}
?>
</div>

<div class="container">
<h2>📄 คำสั่งซื้อของฉัน</h2>

<?php if(empty($orders)): ?>
<p style="text-align:center;color:#999;font-size:1.1em;">❌ คุณยังไม่มีคำสั่งซื้อ</p>
<?php else: ?>
<table>
<tr>
<th>หมายเลข</th>
<th>วันที่</th>
<th>ยอดรวม</th>
<th>สถานะ</th>
<th>การจัดการ</th>
</tr>
<?php foreach($orders as $order): ?>
<tr>
<td>#<?= $order['order_id'] ?></td>
<td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
<td><?= number_format($order['total_amount'],2) ?> ฿</td>
<td><?= htmlspecialchars($order['status']) ?></td>
<td>
    <a href="order_detail.php?order_id=<?= $order['order_id'] ?>" class="button">🔍 ดู</a>
    <a href="delete_order.php?order_id=<?= $order['order_id'] ?>" 
       class="button btn-delete" 
       onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบคำสั่งซื้อนี้?');">🗑️ ลบ</a>
</td>
</tr>
<?php endforeach; ?>
</table>

<?php endif; ?>

<div style="text-align:center; margin-top:30px;">
<a href="home.php" class="button btn-home">🏠 หน้าแรก</a>
</div>

</div>

</body>
</html>
