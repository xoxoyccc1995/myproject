<?php
include 'config.php';

$category = $_GET['category'] ?? '';
$result = $conn->query("SELECT * FROM products WHERE category='". $conn->real_escape_string($category) ."'");
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>หมวดหมู่ <?= htmlspecialchars($category) ?> - Pikunee Online</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&family=Pacifico&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Prompt', sans-serif;
    background: linear-gradient(135deg, #ffe0e5, #fff0f0);
    margin: 0;
    padding: 0;
    overflow-x: hidden;
}

/* Header Section */
h2 {
    font-family: 'Pacifico', cursive;
    font-size: 32px;
    color: #8e24aa;
    text-align: center;
    margin: 30px 0 20px;
    text-shadow: 1px 1px 4px rgba(0,0,0,0.1);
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

/* Grid & Card */
.container {
    max-width: 1000px;
    margin: 40px auto;
    padding: 20px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}
.card {
    background-color: #fff0f5;
    border-radius: 20px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.12);
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s;
    overflow: hidden;
    cursor: pointer;
}
.card:hover {
    transform: scale(1.05);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}
.card img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: transform 0.3s, box-shadow 0.3s;
}
.card img:hover {
    transform: scale(1.1);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
.card h3 {
    color: #8e24aa;
    margin: 8px 0;
    font-size: 20px;
}
.card p {
    color: #555;
    margin-bottom: 12px;
}

/* Button Container */
.button-container {
    text-align: center;
    margin: 30px 0;
}
.button-container a {
    display: inline-block;
    padding: 12px 28px;
    border-radius: 20px;
    background: linear-gradient(135deg,#ffe0b2,#ffd180);
    color: #ff8800;
    font-weight: 600;
    text-decoration: none;
    font-size: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: all 0.3s ease, background 0.5s ease;
}
.button-container a:hover {
    background: linear-gradient(135deg,#ffb74d,#fb8c00);
    color: #fff;
    transform: scale(1.05);
}

/* Responsive */
@media(max-width:600px){
    .container{ grid-template-columns: repeat(auto-fit,minmax(160px,1fr)); }
}

.back-btn {
    position: fixed;    /* ลอยเหนือเนื้อหา */
    top: 20px;          /* ระยะจากบน */
    left: 20px;         /* ระยะจากซ้าย */
    z-index: 1000;      /* ให้อยู่เหนือทุกอย่าง */
    padding: 12px 20px;
    background: linear-gradient(135deg,#ffe0b2,#ffd180);
    color: #ff8800;
    font-weight: 600;
    border-radius: 25px;
    text-decoration: none;
    font-size: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}
.back-btn:hover {
    background: linear-gradient(135deg,#ffb74d,#fb8c00);
    color: #fff;
    transform: scale(1.05);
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

<!-- ปุ่มย้อนกลับ -->
<a href="home.php" class="back-btn">🔙 ย้อนกลับ</a>


<h2>หมวดหมู่: <?= htmlspecialchars($category) ?></h2>

<div class="container">
<?php while($row = $result->fetch_assoc()): ?>
    <div class="card" onclick="location.href='product_detail.php?id=<?= $row['product_id'] ?>'">
        <img src="images/<?= $row['image'] ?>" alt="<?= htmlspecialchars($row['name']) ?>">
        <h3><?= htmlspecialchars($row['name']) ?></h3>
        <p>ราคา <?= number_format($row['price'],2) ?> บาท</p>
    </div>
<?php endwhile; ?>
</div>

</body>
</html>
