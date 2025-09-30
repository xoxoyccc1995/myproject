<?php
session_start();
include 'config.php';

$id = intval($_GET['id']);
$product = $conn->query("SELECT * FROM products WHERE product_id=$id")->fetch_assoc();
if(!$product) die("ไม่พบสินค้า");

if(isset($_POST['product_id'])){
    $item = [
        'product_id'=>intval($_POST['product_id']),
        'name'=>$_POST['name'],
        'price'=>floatval($_POST['price']),
        'image'=>$_POST['image'] ?? '',
        'size'=>$_POST['size'] ?? '',
        'color'=>$_POST['color'] ?? '',
        'quantity'=>intval($_POST['quantity'])
    ];

}

?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($product['name']) ?> - Pikunee Online</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&family=Pacifico&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Prompt', sans-serif;
    background: linear-gradient(135deg,#fde2ec,#f3e5f5);
    margin:0; padding:20px;
}

/* Container */
.container {
    max-width: 400px;
    margin: 60px auto 40px auto;
    padding: 25px;
    background:#fff;
    border-radius:25px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    text-align:center;
}

/* Back Button (fixed top-left) */
.back-btn {
    position: fixed;
    top: 15px;
    left: 15px;
    z-index: 100;
    padding:8px 18px;
    border:none;
    border-radius:20px;
    font-weight:600;
    cursor:pointer;
    font-size:15px;
    background: linear-gradient(135deg,#ffe0b2,#ffcc80);
    color:#ff8800;
    text-decoration:none;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
    transition:0.3s;
}
.back-btn:hover {
    background: linear-gradient(135deg,#fb8c00,#ffb74d);
    color:#fff;
    transform: scale(1.05);
}

/* Product Image */
.product-img {
    width:100%;
    max-height:280px;
    object-fit:cover;
    border-radius:20px;
    transition: transform 0.3s, box-shadow 0.3s;
}
.product-img:hover {
    transform: scale(1.05);
    box-shadow: 0 12px 25px rgba(0,0,0,0.2);
}

/* Product Name & Price */
h2 {
    color:#8e24aa;
    font-family:'Pacifico', cursive;
    margin:15px 0 10px;
    font-size:28px;
}
.price {
    color:#d81b60;
    font-weight:700;
    font-size:20px;
    margin-bottom:15px;
}

/* Description */
.description {
    color:#555;
    font-size:15px;
    line-height:1.5;
    margin-bottom:20px;
}

/* Select Style */
.select-style {
    width:100%;
    padding:8px 10px;
    border-radius:15px;
    border:1px solid #ddd;
    font-size:14px;
    margin-bottom:10px;
    transition:0.3s;
}
.select-style:hover {
    border-color:#f48fb1;
    box-shadow:0 4px 10px rgba(244,143,177,0.2);
}

/* Quantity Buttons */
.quantity-container {
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
    margin-bottom:15px;
}
.qty-btn {
    background: linear-gradient(135deg,#b3e5fc,#81d4fa);
    border:none;
    color:#004d80;
    font-size:18px;
    padding:6px 12px;
    border-radius:12px;
    cursor:pointer;
    transition:0.3s;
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
    -moz-appearance: textfield;
    -webkit-appearance: none;
}
.qty-input::-webkit-outer-spin-button,
.qty-input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin:0;
}

/* Buttons */
.btn {
    padding:10px 22px;
    border:none;
    border-radius:20px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
    font-size:16px;
}
.btn-blue { background: linear-gradient(135deg,#4db6ac,#26a69a); color:#fff; }
.btn-blue:hover { background: linear-gradient(135deg,#26a69a,#00897b); transform: scale(1.05);}
.btn-pink { background: linear-gradient(135deg,#f48fb1,#d81b60); color:#fff; }
.btn-pink:hover { background: linear-gradient(135deg,#ec407a,#ab47bc); transform: scale(1.05);}

/* Button Frame */
.button-frame {
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#fff0f5;
    padding:15px;
    border-radius:15px;
    margin-top:20px;
    gap:10px;
}

/* Emoji Background */
.emoji-background {
    position: fixed; top:0; left:0; width:100%; height:100%; z-index:-1; pointer-events:none;
}
.emoji-background span {
    position:absolute; opacity:0.2; font-size:20px; animation: floatDown linear infinite;
}
@keyframes floatDown {
    0% { transform:translateY(0) rotate(0deg); opacity:0; }
    50% { opacity:0.8; }
    100% { transform:translateY(110vh) rotate(360deg); opacity:0; }
}
</style>
</head>
<body>

<!-- ปุ่มกลับไปเมนูหลัก -->
<a href="product_list.php" class="back-btn">🔙 ย้อนกลับ</a>

<div class="emoji-background">
<?php
$emojis = ['🌸','✨','💖','🌷','🌟','💐','🌺','🍃','🌼','💫','🌈','💎','🌻','🌹'];
for($i=0;$i<20;$i++){
    $emoji = $emojis[array_rand($emojis)];
    $left = rand(0,100);
    $size = rand(20,35);
    $duration = rand(5,12);
    $delay = rand(0,5000)/1000;
    echo "<span style='left:{$left}%; font-size:{$size}px; animation-duration:{$duration}s; animation-delay:{$delay}s;'>{$emoji}</span>";
}
?>
</div>

<div class="container">
    <img src="images/<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-img">
    <h2><?= htmlspecialchars($product['name']) ?></h2>
    <p class="description"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
    <div class="price">ราคา <?= number_format($product['price'],2) ?> บาท</div>

    <!-- เลือกไซส์ สี จำนวน -->
    <select name="size" class="select-style">
        <option value="S">S</option>
        <option value="M">M</option>
        <option value="L">L</option>
        <option value="XL">XL</option>
    </select>

    <select name="color" class="select-style">
        <?php
        if(!empty($product['color'])){
            $colors = explode(',', $product['color']);
            foreach($colors as $c){
                echo "<option value='".htmlspecialchars(trim($c))."'>".htmlspecialchars(trim($c))."</option>";
            }
        } else {
            echo "<option value=''>-</option>";
        }
        ?>
    </select>

    <div class="quantity-container">
        <button type="button" class="qty-btn" onclick="changeQty(this,'-')">➖</button>
        <input type="number" name="quantity" value="1" min="1" class="qty-input" id="qtyInput">
        <button type="button" class="qty-btn" onclick="changeQty(this,'+')">➕</button>
    </div>

    <!-- ปุ่มทั้งหมดในกรอบเดียว -->
<div class="button-frame">
    <!-- เพิ่มลงตะกร้า -->
    <form method="post" action="add_to_cart.php" style="flex:1; margin:0;">
        <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
        <input type="hidden" name="name" value="<?= htmlspecialchars($product['name']) ?>">
        <input type="hidden" name="price" value="<?= $product['price'] ?>">
        <input type="hidden" name="image" value="<?= htmlspecialchars($product['image']) ?>">
        <input type="hidden" name="size" id="cartSize" value="">
        <input type="hidden" name="color" id="cartColor" value="">
        <input type="hidden" name="quantity" id="cartQty" value="1">
        <button type="submit" class="btn btn-blue full-width">เพิ่มลงตะกร้า</button>
    </form>
</div>

<script>
const sizeSelect  = document.querySelector('select[name="size"]');
const colorSelect = document.querySelector('select[name="color"]');
const qtyInput    = document.getElementById('qtyInput');

// อัปเดต hidden inputs ทุกครั้งที่เปลี่ยน
sizeSelect.addEventListener('change', () => {
    document.getElementById('cartSize').value = sizeSelect.value;
});

colorSelect.addEventListener('change', () => {
    document.getElementById('cartColor').value = colorSelect.value;
});

function changeQty(btn, op){
    let val = parseInt(qtyInput.value);
    if(op === '+') val++;
    else if(op === '-' && val > 1) val--;
    qtyInput.value = val;
    document.getElementById('cartQty').value = val;
}

// โหลดค่าเริ่มต้น
window.addEventListener('DOMContentLoaded', () => {
    document.getElementById('cartSize').value  = sizeSelect.value;
    document.getElementById('cartColor').value = colorSelect.value;
    document.getElementById('cartQty').value   = qtyInput.value;
});
</script>



    </div>
</div>

<script>

<!-- ปุ่มเมนูหลัก ด้านล่างสุด -->
<div style="text-align:center; margin:30px 0;">
    <a href="home.php"
       style="
            padding:12px 25px;
            font-size:16px;
            border-radius:25px;
            text-decoration:none;
            display:inline-block;
            background-color:#ffe0b2;  /* สีส้มอ่อน */
            color:#ff8800;              /* ตัวหนังสือสีเข้ม */
            border:2px solid #ff6f00;  /* กรอบเข้ม */
            font-weight:600;
            transition:0.3s;
       "
       onmouseover="this.style.backgroundColor='#ffd699'; this.style.color='#ffffff'; this.style.borderColor='#ff6f00';"
       onmouseout="this.style.backgroundColor='#ffe0b2'; this.style.color='#ff8800'; this.style.borderColor='#ff6f00';"
    >
        🏠 หน้าแรก
    </a>
</div>


</body>
</html>
