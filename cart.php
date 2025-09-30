<?php
session_start();
$cart = $_SESSION['cart'] ?? [];

// ลบสินค้า
if(isset($_GET['delete'])){
    $key = $_GET['delete'];
    if(isset($_SESSION['cart'][$key])){
        unset($_SESSION['cart'][$key]);
        $_SESSION['success'] = "ลบสินค้าเรียบร้อย";
    }
    header("Location: cart.php");
    exit;
}

// คำนวณรวมทั้งหมด
$total = 0;
foreach($cart as $item){
    $total += $item['price'] * $item['quantity'];
}

$prev_page = $_SERVER['HTTP_REFERER'] ?? 'home.php'; // ถ้าไม่มีหน้าก่อนหน้า ให้กลับไปหน้า home
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ตะกร้าสินค้า - Pikunee Online</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&display=swap" rel="stylesheet">
<style>
body {
    font-family:'Prompt',sans-serif;
    background: linear-gradient(135deg,#fde2ec,#f3e5f5);
    margin:0;
    padding:30px;
}

/* ปุ่มย้อนกลับริมซ้ายสุด */
.back-btn {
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
.back-btn:hover {
    background: linear-gradient(135deg,#ffd699,#ffb74d);
    color:#fff;
    transform: scale(1.05);
}

/* Container */
.container {
    max-width:900px;
    margin:auto;
    background:#fff;
    padding:25px;
    border-radius:25px;
    box-shadow:0 8px 25px rgba(0,0,0,0.1);
    position:relative;
}

/* Header */
h2 {
    text-align:center;
    color:#6a1b9a;
    margin-bottom:20px;
}

/* Table */
table {
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}
table th, table td {
    border-bottom:1px solid #eee;
    padding:12px;
    text-align:center;
}
table th {
    background:#f8bbd0;
    color:#4a148c;
}
img {
    width:70px;
    border-radius:10px;
}

/* Action Buttons */
.action-btn {
    display:inline-block;
    padding:6px 12px;
    border:none;
    border-radius:10px;
    font-size:13px;
    cursor:pointer;
    text-decoration:none;
    margin:2px;
}
.edit-btn { background:#81d4fa; color:#01579b;}
.edit-btn:hover { background:#29b6f6; color:white;}
.delete-btn { background:#ef9a9a; color:#b71c1c;}
.delete-btn:hover { background:#e53935; color:white;}

/* Buttons Container */
.buttons-wrapper {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:20px;
}

/* Checkout Button */
.checkout-btn {
    flex:0 0 220px;
    padding:12px 24px;
    border:none;
    border-radius:25px;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    background: linear-gradient(135deg,#a8e6a3,#ffffff);
    color:#1b5e20;
    text-align:center;
    text-decoration:none;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
    transition:0.3s;
}
.checkout-btn:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow:0 6px 16px rgba(0,0,0,0.25);
}

/* More Button (เลือกดูสินค้า) */
.more-btn {
    padding:8px 14px;
    border-radius:20px;
    font-size:14px;
    font-weight:500;
    text-decoration:none;
    background:#ffe6f0;
    color:#d81b60;
    transition:0.3s;
}
.more-btn:hover {
    background:#f48fb1;
    color:white;
    transform:scale(1.05);
}

/* Messages */
.message {
    text-align:center;
    padding:10px;
    background:#dcedc8;
    color:#33691e;
    border-radius:10px;
    margin-bottom:15px;
}

/* Empty Cart */
.empty {
    text-align:center;
    padding:30px;
    color:#888;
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
$emojis = ['✨','🌸','🌟','💖','🌷','💫','🌈','💎','🌺','🌻'];
for($i=0;$i<20;$i++){
    $emoji = $emojis[array_rand($emojis)];
    $left = rand(0,100);
    $size = rand(18,30);
    $duration = rand(6,12);
    $delay = rand(0,5000)/1000;
    echo "<span style='left:{$left}%; font-size:{$size}px; animation-duration:{$duration}s; animation-delay:{$delay}s;'>{$emoji}</span>";
}
?>
</div>

<!-- ปุ่มย้อนกลับ + หน้าแรก -->
<div style="margin-bottom:20px; display:flex; gap:10px;">
    <a href="javascript:history.back()" class="back-btn">🔙 ย้อนกลับ</a>
    <a href="home.php" class="back-btn">🏠 หน้าแรก</a>
</div>

<div class="container">
    <h2>🛒 ตะกร้าสินค้า</h2>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="message"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if(count($cart) === 0): ?>
        <div class="empty">ตะกร้าของคุณยังว่างอยู่</div>
        <a href="product_list.php" class="more-btn" style="float:right;margin-top:10px;">🛒 เลือกซื้อสินค้าเพิ่มเติม</a>
    <?php else: ?>
        <table>
            <tr>
                <th>สินค้า</th>
                <th>ชื่อ</th>
                <th>ขนาด</th>
                <th>สี</th>
                <th>จำนวน</th>
                <th>ราคา/ชิ้น</th>
                <th>รวม</th>
                <th>จัดการ</th>
            </tr>
            <?php foreach($cart as $key=>$item): 
                $subtotal = $item['price'] * $item['quantity'];
            ?>
            <tr>
                <td><img src="images/<?= htmlspecialchars($item['image']) ?>" alt=""></td>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= htmlspecialchars($item['size'] ?? '-') ?></td>
                <td><?= htmlspecialchars($item['color'] ?? '-') ?></td>
                <td><?= intval($item['quantity']) ?></td>
                <td><?= number_format($item['price'],2) ?> ฿</td>
                <td><?= number_format($subtotal,2) ?> ฿</td>
                <td>
                    <a href="edit_cart.php?key=<?= $key ?>" class="action-btn edit-btn">✏️</a>
                    <a href="cart.php?delete=<?= $key ?>" class="action-btn delete-btn" onclick="return confirm('คุณแน่ใจว่าจะลบสินค้าออกจากตะกร้า?')">❌</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="6" style="text-align:right;font-weight:bold;">รวมทั้งหมด</td>
                <td colspan="2" style="font-weight:bold;"><?= number_format($total,2) ?> ฿</td>
            </tr>
        </table>

       <!-- ปุ่มอยู่ใน wrapper -->
<div class="buttons-wrapper" style="justify-content:space-between; align-items:center; margin-top:20px;">

    <!-- ปุ่มเลือกซื้อสินค้าเพิ่มเติม ฝั่งขวา -->
    <div style="flex:1; display:flex; justify-content:flex-end;">
        <a href="product_list.php" class="more-btn">🛒 เลือกซื้อสินค้าเพิ่มเติม</a>
    </div>
</div>

<div style="text-align:center; margin:30px 0;">
    <a href="shipping.php" class="checkout-btn">✅ ดำเนินการสั่งซื้อ</a>
</div>


    <?php endif; ?>
</div>

</body>
</html>
