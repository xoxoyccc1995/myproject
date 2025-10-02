<?php
session_start();
include 'config.php'; // เชื่อมต่อฐานข้อมูล

// ถ้าไม่มีตะกร้า ให้สร้าง array ว่าง
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ดึงข้อมูลสินค้า
$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>สินค้าทั้งหมด - Pikunee Online</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&family=Pacifico&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Prompt', sans-serif;
    background-color: #fde2ec;
    margin:0; padding:20px;
}

/* Title */
h2 {
    color: #8e24aa;
    text-align:center;
    font-family:'Pacifico', cursive;
    margin-bottom:30px;
    font-size:32px;
}

/* Grid สินค้า */
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 25px;
}

/* Card สินค้า */
.product-card {
    background:#fff;
    border-radius:20px;
    padding:15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    text-align:center;
    transition: transform 0.3s, box-shadow 0.3s;
    position: relative;
}
.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}

.product-details {
    display: none; /* ซ่อนตาม default */
    margin-top:10px;
}

/* รูปสินค้า */
.product-card img {
    width:100%; 
    height:220px; 
    object-fit:cover; 
    border-radius:15px;
    margin-bottom:12px;
    transition: transform 0.3s;
}
.product-card img:hover {
    transform: scale(1.05);
}

/* ชื่อและราคา */
.product-name {
    font-weight:600; 
    margin:8px 0; 
    color:#444; 
    font-size:16px;
}
.product-price {
    color:#ec407a; 
    font-weight:700; 
    margin-bottom:12px; 
    font-size:18px;
}

/* ปุ่ม */
button, a.button {
    padding:8px 18px;
    border:none;
    border-radius:25px;
    font-weight:600;
    cursor:pointer;
    transition: all 0.3s ease;
    display:inline-block;
    margin:5px 2px;
    text-decoration:none;
}

/* ปุ่มชมพู */
.btn-pink {
    background: linear-gradient(135deg,#f8bbd0,#f48fb1);
    color:#fff;
    box-shadow: 0 4px 10px rgba(244,143,177,0.4);
}
.btn-pink:hover {
    background: linear-gradient(225deg,#f48fb1,#ec407a);
    transform: scale(1.08);
    box-shadow: 0 8px 15px rgba(244,143,177,0.5);
}

/* ปุ่มส้ม (ย้อนกลับ) */
.btn-orange {
    background: linear-gradient(135deg,#ffe0b2,#ffcc80);
    color:#FF8800;
}
.btn-orange:hover {
    background: linear-gradient(225deg,#fb8c00,#ffb74d);
    color:#fff;
    transform: scale(1.07);
}

.back-btn {
    position: fixed;
    bottom: 20px;
    left: 20px;
    z-index: 100;
}

.bottom-actions {
    text-align: center;
    margin-top: 40px;
    margin-bottom: 30px;
}

/* ปุ่มแก้ไข */
.btn-blue {
    background: linear-gradient(135deg,#bbdefb,#64b5f6);
    color:#0d47a1;
    padding:12px 25px;
    border-radius:30px;
    text-decoration:none;
    font-weight:600;
    margin:0 8px;
    display:inline-block;
    transition: all 0.3s;
    box-shadow: 0 4px 12px rgba(100,181,246,0.4);
}
.btn-blue:hover {
    background: linear-gradient(225deg,#2196f3,#64b5f6);
    color:#fff;
    transform: scale(1.07);
}

/* ปุ่มเพิ่มสินค้า */
.btn-green {
    background: linear-gradient(135deg,#c8e6c9,#81c784);
    color:#1b5e20;
    padding:12px 25px;
    border-radius:30px;
    text-decoration:none;
    font-weight:600;
    margin:0 8px;
    display:inline-block;
    transition: all 0.3s;
    box-shadow: 0 4px 12px rgba(129,199,132,0.4);
}
.btn-green:hover {
    background: linear-gradient(225deg,#43a047,#81c784);
    color:#fff;
    transform: scale(1.07);
}

/* สไตล์ select */
.select-style {
    padding:6px 10px;
    border-radius:12px;
    border:1px solid #ddd;
    margin:5px 0 10px;
    width:100%;
    font-size:14px;
    background:#fff;
    cursor:pointer;
    transition: 0.3s;
}
.select-style:hover {
    border-color:#f48fb1;
    box-shadow:0 2px 8px rgba(244,143,177,0.3);
}

/* จำนวนแบบปุ่ม + / - */
.quantity-container {
    display:flex;
    justify-content:center;
    align-items:center;
    margin-bottom:10px;
}
.qty-btn {
    background: linear-gradient(135deg,#b3e5fc,#81d4fa);
    border:none;
    color:#004d80;
    font-size:18px;
    padding:4px 10px;
    border-radius:12px;
    cursor:pointer;
    margin:0 5px;
    transition: all 0.3s;
}
.qty-btn:hover {
    background: linear-gradient(225deg,#29b6f6,#4fc3f7);
    color:#fff;
}
.qty-input {
    width:50px;
    text-align:center;
    border-radius:12px;
    border:1px solid #ddd;
    font-size:16px;
    padding:4px;
    
    /* ซ่อนแถบเพิ่ม/ลดของ number input */
    -moz-appearance: textfield;       /* Firefox */
    -webkit-appearance: none;         /* Chrome, Safari, Edge */
}
.qty-input::-webkit-outer-spin-button,
.qty-input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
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

<!-- ปุ่มกลับหน้าหลัก + ตะกร้าสินค้า -->
<div class="button-container" style="text-align:left; margin-top:30px; display:flex; gap:10px;">
    <a href="home.php" class="button btn-orange">🔙 ย้อนกลับ</a>
    <a href="cart.php" class="button btn-pink">🛒 ตะกร้าสินค้า (<?= count($_SESSION['cart']) ?>)</a>
</div>


<h2>สินค้าทั้งหมด</h2>

<div class="product-grid">
<?php if ($result && $result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="product-card">
            <!-- ลิงก์ไปหน้าดีเทล -->
            <a href="product_detail.php?id=<?= $row['product_id'] ?>" style="text-decoration:none; color:inherit;">
                <img src="images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                <div class="product-name"><?= htmlspecialchars($row['name']) ?></div>
            </a>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p style="text-align:center; width:100%;">ไม่มีสินค้าในระบบ</p>
<?php endif; ?>
</div>

<script>
function changeQty(btn, op){
    const input = btn.parentElement.querySelector('.qty-input');
    let val = parseInt(input.value);
    if(op === '+') val++;
    else if(op === '-' && val>1) val--;
    input.value = val;
}
</script>

<script>
function changeQty(btn, op){
    const input = btn.parentElement.querySelector('.qty-input');
    let val = parseInt(input.value);
    if(op === '+') val++;
    else if(op === '-' && val>1) val--;
    input.value = val;
}

// toggle รายละเอียดเมื่อคลิกรูป
document.querySelectorAll('.product-card img').forEach(img => {
    img.addEventListener('click', () => {
        const details = img.closest('.product-card').querySelector('.product-details');
        if(details.style.display === 'none' || details.style.display === ''){
            details.style.display = 'block';
        } else {
            details.style.display = 'none';
        }
    });
});
</script>

<!-- ปุ่มแก้ไข ด้านล่าง -->
<div class="bottom-actions">
    <a href="manage_product.php" class="btn-blue">✏️ แก้ไขสินค้า</a>
</div>


</body>
</html>
