<?php
session_start();

$product_id = $_POST['product_id'];
$name = $_POST['name'];
$price = $_POST['price'];
$image = $_POST['image'];
$size = $_POST['size'] ?? '';
$color = $_POST['color'] ?? '';
$quantity = intval($_POST['quantity'] ?? 1);

// สร้าง key เฉพาะไซส์/สี
$key = $product_id . '-' . $size . '-' . $color;

if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if(isset($_SESSION['cart'][$key])){
    $_SESSION['cart'][$key]['quantity'] += $quantity;
} else {
    $_SESSION['cart'][$key] = [
        'product_id' => $product_id,
        'name' => $name,
        'price' => $price,
        'image' => $image,
        'quantity' => $quantity,
        'size' => $size,
        'color' => $color
    ];
}

header("Location: cart.php");
exit;
