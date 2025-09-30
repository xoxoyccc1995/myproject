<?php
session_start();
include 'config.php';

// ตรวจสอบการ login
$loggedIn = isset($_SESSION['customer_id']);
$username = $loggedIn ? $_SESSION['username'] : '';

// ดึงสินค้าแนะนำ 4 ชิ้นล่าสุด
$result = $conn->query("SELECT * FROM products ORDER BY product_id DESC LIMIT 4");
$products = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pikunee Online</title>
<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Prompt:wght@400;500;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Prompt', sans-serif;
    background-color: #fde2ec;
    margin: 0;
    padding: 0;
    overflow-x: hidden;
    position: relative;
}

/* Header */
header {
    text-align: center;
    padding: 60px 20px 40px;
    background: linear-gradient(135deg, #fde2ec, #f3e5f5, #e0f7fa);
    border-bottom-left-radius: 25px;
    border-bottom-right-radius: 25px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    position: relative;
    overflow: hidden;
}
.user-info {
    display: inline-block;
    padding: 10px 20px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 20px;
    color: white;
    animation: gradientBG 6s ease-in-out infinite alternate, floatText 3s ease-in-out infinite;
    background: linear-gradient(135deg, #f48fb1, #ce93d8, #90caf9, #f48fb1);
    background-size: 400% 400%;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    margin-bottom: 15px;
}
@keyframes floatText {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}
@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
header h1 {
    font-family: 'Pacifico', cursive;
    font-size: 60px;
    color: #8e24aa;
    margin: 0;
    text-shadow: 2px 2px 6px rgba(0,0,0,0.08);
}
header p {
    font-size: 18px;
    margin-top: 10px;
    color: #555;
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
header > * { position: relative; z-index: 1; }
/* Logout button */
.logout-btn {
    position: fixed;
    top: 20px;
    right: 20px;
    background: linear-gradient(135deg, #f48fb1, #ce93d8, #90caf9);
    color: #fff;
    border: none;
    border-radius: 12px;
    padding: 8px 16px;
    font-weight: 500;
    cursor: pointer;
    transition: 0.3s;
    z-index: 9999;
}
.logout-btn:hover {
    background: linear-gradient(135deg, #ec407a, #ab47bc, #42a5f5);
    transform: scale(1.05);
}
/* Nav Menu */
nav {
    display: flex;
    justify-content: center;
    gap: 12px;
    margin: 20px 0;
    flex-wrap: wrap;
    position: relative;
    z-index: 5;
}
nav a, .dropbtn {
    text-decoration: none;
    color: #8e24aa;
    background-color: #f8bbd0;
    padding: 10px 16px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
nav a:hover, .dropbtn:hover {
    background-color: #f3c5d6;
    transform: scale(1.05);
}
/* Dropdown */
.dropdown { position: relative; display: inline-block; }
.dropbtn::after { content: " ▼"; font-size: 10px; transition: transform 0.3s ease; }
.dropdown-content {
    position: absolute;
    top: 50px;
    left: 0;
    background-color: #ffffff;
    min-width: 180px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    display: flex;
    flex-direction: column;
    opacity: 0;
    transform: translateY(-10px);
    pointer-events: none;
    transition: opacity 0.5s ease, transform 0.5s ease;
    z-index: 10;
}
.dropdown-content a {
    color: #8e24aa;
    padding: 12px 18px;
    text-decoration: none;
    font-size: 14px;
    border-radius: 8px;
    transition: all 0.3s ease;
}
.dropdown-content a:hover { background-color: #fff; color: #d81b60; transform: scale(1.05); }
.dropdown:focus-within .dropdown-content {
    opacity: 1; transform: translateY(0); pointer-events: auto;
}
.dropdown:focus-within .dropbtn::after { transform: rotate(180deg); }
/* Sections & Grid */
.section { max-width: 1000px; margin: 40px auto; padding: 20px; }
.section h2 { color: #8e24aa; text-align: center; margin-bottom: 25px; font-size: 28px; }
.grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; }
.card {
    background-color: #fff;
    border-radius: 20px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.12);
    text-align: center;
    overflow: hidden;
    padding: 15px;
    transition: transform 0.3s, box-shadow 0.3s;
}
.card:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}
.card img {
    width: 180px;
    height: 180px;
    object-fit: cover;
    border-radius: 15px;
    margin: 0 auto 12px;
    transition: transform 0.3s, box-shadow 0.3s;
}
.card img:hover {
    transform: scale(1.1);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
.card h3 { color: #8e24aa; margin: 8px 0; }
.card p { color: #555; margin-bottom: 12px; }

.card .btn {
    display: inline-block;
    margin-top: 8px;
    padding: 10px 20px;
    border-radius: 25px;
    font-weight: 600;
    text-decoration: none;
    color: #fff;
    background: linear-gradient(135deg, #f48fb1, #ce93d8);
    transition: all 0.3s ease;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
}

.card .btn:hover {
    background: linear-gradient(135deg, #ec407a, #ab47bc);
    transform: scale(1.05);
    box-shadow: 0 6px 16px rgba(0,0,0,0.15);
}

/* Footer */
footer { margin-top: 60px; background: linear-gradient(135deg, #f3e5f5, #e1bee7); padding: 20px 10px; text-align: center; border-top-left-radius: 25px; border-top-right-radius: 25px; box-shadow: 0 -4px 12px rgba(0,0,0,0.08); }
footer p { margin: 5px 0; font-size: 14px; color: #5e35b1; }
</style>
</head>
<body>

<header>
<?php if($loggedIn): ?>
    <div class="user-info">ยินดีต้อนรับ, <?= htmlspecialchars($username); ?> 💖</div>
    <form action="logout.php" method="post"><button type="submit" class="logout-btn">ออกจากระบบ</button></form>
<?php else: ?>
    <a href="login.php" class="user-info">เข้าสู่ระบบ</a>
    <a href="register.php" class="user-info">สมัครสมาชิก</a>
<?php endif; ?>
<h1>Pikunee Online</h1>
<p>ยินดีต้อนรับสู่โลกแฟชั่นน่ารัก 🎀 สนุกกับการช้อปปิ้งได้เลย 💜</p>

<div class="emoji-background">
<?php
$emojis = ['🌸','✨','💖','🌷','🌟','💐','🌺','🍃','🌼','💫','🌈','💎','🌻','🌹'];
for($i=0; $i<30; $i++){
    $emoji = $emojis[array_rand($emojis)];
    $left = rand(0,100);
    $size = rand(12,25);
    $duration = rand(5,12);
    $delay = rand(0,5000)/1000;
    echo "<span style='left:{$left}%; font-size:{$size}px; animation-duration:{$duration}s; animation-delay:{$delay}s;'>{$emoji}</span>";
}
?>
</div>
</header>

<nav>
<a href="cart.php">ตะกร้าสินค้า</a>
<a href="my_orders.php">คำสั่งซื้อ</a>
<div class="dropdown" tabindex="0">
<a href="#" class="dropbtn">หมวดหมู่</a>
<div class="dropdown-content">
<a href="product_list.php">🛍️ สินค้าทั้งหมด</a>
<a href="category.php?category=shirt">👚 เสื้อเชิ้ต</a>
<a href="category.php?category=skirt">🎀 กระโปรง</a>
<a href="category.php?category=dress">👗 เดรส</a>
<a href="category.php?category=tshirt">👕 เสื้อยืด</a>
</div>
</div>
<a href="about.php">เกี่ยวกับ</a>
</nav>

<!-- สินค้าแนะนำ -->
<div class="section">
  <h2>✨ สินค้าแนะนำ</h2>
  <div class="grid">
    <?php for($i=0;$i<2 && isset($products[$i]);$i++): $row = $products[$i]; ?>
      <div class="card">
        <a href="product_detail.php?id=<?= $row['product_id'] ?>">
          <img src="images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
        </a>
        <h3><?= htmlspecialchars($row['name']) ?></h3>
        <p>ราคา: <?= number_format($row['price'],2) ?> บาท</p>
      <a class="btn" href="product_detail.php?id=<?= $row['product_id'] ?>">🛒 ซื้อเลย</a>
      </div>
    <?php endfor; ?>
  </div>
</div>

<!-- สินค้าขายดี -->
<div class="section">
  <h2>🔥 สินค้าขายดี</h2>
  <div class="grid">
    <?php for($i=2;$i<4 && isset($products[$i]);$i++): $row = $products[$i]; ?>
      <div class="card">
        <a href="product_detail.php?id=<?= $row['product_id'] ?>">
          <img src="images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
        </a>
        <h3><?= htmlspecialchars($row['name']) ?></h3>
        <p>ราคา: <?= number_format($row['price'],2) ?> บาท</p>
        <a class="btn" href="product_detail.php?id=<?= $row['product_id'] ?>">🛒 ซื้อเลย</a>
      </div>
    <?php endfor; ?>
  </div>
</div>

<footer>
    <p>© 2025 Pikunee Online | All Rights Reserved 🎀</p>
    <p>Designed with 💜 by Pikunee Team</p>
</footer>

</body>
</html>
