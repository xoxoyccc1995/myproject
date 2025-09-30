<?php
session_start();
include 'config.php';

// ตรวจสอบ key ของสินค้าในตะกร้า
$key = $_GET['key'] ?? '';
if ($key === '' || !isset($_SESSION['cart'][$key])) {
    die("ไม่พบสินค้าในตะกร้า");
}

$item = $_SESSION['cart'][$key];
$product_id = $item['product_id'];

// ดึงข้อมูลสินค้าจากฐานข้อมูล
$stmt = $conn->prepare("SELECT * FROM products WHERE product_id=?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
if (!$product) die("ไม่พบข้อมูลสินค้า");

// อัปเดตสินค้า
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $size     = $_POST['size'];
    $color    = $_POST['color'];
    $quantity = max(1,intval($_POST['quantity']));

    $_SESSION['cart'][$key]['size'] = $size;
    $_SESSION['cart'][$key]['color'] = $color;
    $_SESSION['cart'][$key]['quantity'] = $quantity;

    $_SESSION['success'] = "🎉 อัปเดตสินค้าเรียบร้อยแล้ว";
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แก้ไขสินค้าในตะกร้า</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    font-family:'Prompt',sans-serif;
    background: linear-gradient(135deg,#fde2ec,#fce4ec);
    margin:0; padding:30px;
}

/* Container */
.container {
    max-width: 400px; /* ลดจาก 500px */
    margin:auto;
    background:#fff;
    padding:20px;      /* ปรับ padding ให้กระชับ */
    border-radius:25px;
    box-shadow:0 12px 25px rgba(0,0,0,0.1);
}

/* Header */
h2 {
    text-align:center;
    margin-bottom:20px;
    color:#d81b60;
    font-weight:700;
}
h2::before { content:"🛍️ "; }
h2::after { content:" ✨"; }

/* Back link */
.back-link {
    display:inline-block;
    margin-bottom:15px;
    text-decoration:none;
    color:#d81b60;
    font-weight:600;
}
.back-link:hover { text-decoration:underline; }

/* Inputs */
label { display:block; margin-top:15px; font-weight:600; }
select, input[type=number] {
    width:100%;
    padding:12px;
    margin-top:5px;
    border-radius:12px;
    border:1px solid #f3c1d5;
    outline:none;
    transition:0.3s;
}
select:focus, input:focus {
    border-color:#d81b60;
    box-shadow:0 0 8px rgba(216,27,96,0.2);
}

/* Quantity box */
.qty-box {
    display:flex;
    align-items:center;
    gap:10px;
    margin-top:5px;
}
.qty-box button {
    padding:8px 14px;
    border:none;
    border-radius:12px;
    font-size:18px;
    cursor:pointer;
    background: linear-gradient(135deg,#ffccf9,#ff80ab);
    transition:0.3s;
}
.qty-box button:hover {
    background: linear-gradient(135deg,#d81b60,#ad1457);
    color:white;
    transform: scale(1.1);
}

.qty-container {
    display: flex;
    justify-content: center;  /* จัดแนวนอนตรงกลาง */
    margin-top: 15px;
}

#qtyInput {
    width: 50px;             /* ความกว้างสั้น */
    text-align: center;      /* ตัวเลขตรงกลาง */
    border-radius: 10px;
    border: 1px solid #f3c1d5;
    font-size: 16px;
    -moz-appearance: textfield;   /* ซ่อน spinner Firefox */
}

#qtyInput::-webkit-outer-spin-button,
#qtyInput::-webkit-inner-spin-button {
    -webkit-appearance: none;     /* ซ่อน spinner Chrome/Safari/Edge */
    margin: 0;
}


/* Submit button */
button.submit-btn {
    margin-top:25px;
    width:100%;
    padding:14px;
    border:none;
    border-radius:25px;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    background: linear-gradient(135deg,#ff80ab,#ce93d8);
    color:white;
    transition:0.3s;
    box-shadow:0 6px 12px rgba(0,0,0,0.15);
}
button.submit-btn:hover {
    transform: scale(1.05) rotate(-1deg);
    background: linear-gradient(135deg,#d81b60,#ab47bc);
    box-shadow:0 8px 16px rgba(0,0,0,0.2);
}

/* ปุ่มกลับตะกร้าแบบกรอบและลูกเล่น */
.btn-back {
    position: fixed;      /* ติดหน้าจอ ไม่เลื่อนกับ container */
    top: 20px;            /* ระยะห่างจากขอบบน */
    left: 20px;           /* ระยะห่างจากขอบซ้าย */
    padding: 10px 18px;
    border: 2px solid #d81b60;
    border-radius: 25px;
    background: linear-gradient(135deg,#fff0f5,#fde2ec);
    color: #d81b60;
    font-weight: 600;
    text-decoration: none;
    box-shadow: 0 4px 8px rgba(216,27,96,0.2);
    transition: all 0.3s ease;
    z-index: 999;         /* อยู่บน container */
}
.btn-back:hover {
    background: linear-gradient(135deg,#d81b60,#ab47bc);
    color: #fff;
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 6px 16px rgba(216,27,96,0.4);
}



/* Image */
img {
    max-width:100%;
    border-radius:15px;
    margin:15px 0;
    transition:0.3s;
}
img:hover { transform: scale(1.03); }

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

<a href="cart.php" class="btn-back">← กลับไปที่ตะกร้า</a>

<div class="container">
    <h2><?= htmlspecialchars($item['name']) ?></h2>
    <img src="images/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">

    

    <form method="post">
        <label>ขนาด:</label>
        <select name="size">
            <?php
            $sizes = explode(",", $product['size']);
            foreach ($sizes as $s) {
                $s = trim($s);
                $selected = ($s == $item['size']) ? "selected" : "";
                echo "<option value='".htmlspecialchars($s)."' $selected>".htmlspecialchars($s)."</option>";
            }
            ?>
        </select>

        <label>สี:</label>
        <select name="color">
            <?php
            $colors = explode(",", $product['color']);
            foreach ($colors as $c) {
                $c = trim($c);
                $selected = ($c == $item['color']) ? "selected" : "";
                echo "<option value='".htmlspecialchars($c)."' $selected>".htmlspecialchars($c)."</option>";
            }
            ?>
        </select>

        <label>จำนวน:</label>
 <div class="qty-box" style="
    display: flex;
    justify-content: center;  /* จัดตรงกลางแนวนอน */
    align-items: center;      /* จัดตรงกลางแนวตั้ง */
    gap: 10px;                /* ช่องว่างระหว่างปุ่มกับ input */
    margin-top: 10px;
">
    <button type="button" onclick="changeQty(-1)">➖</button>
    <input type="number" name="quantity" id="qtyInput" 
           value="<?= intval($item['quantity']) ?>" min="1"
           style="
              width:50px;
              text-align:center;
              border-radius:10px;
              border:1px solid #f3c1d5;
              font-size:14px;
              -moz-appearance: textfield;
           ">
    <button type="button" onclick="changeQty(1)">➕</button>
</div>


        <button type="submit" class="submit-btn">💾 อัปเดตตะกร้า</button>
    </form>
</div>

<script>
function changeQty(num){
    let input = document.getElementById("qtyInput");
    let val = parseInt(input.value) || 1;
    val += num;
    if(val < 1) val = 1;
    input.value = val;
}
</script>

</body>
</html>
