<?php
session_start();
include 'config.php';

$customer_id = $_SESSION['customer_id'] ?? 0;
if(!$customer_id){
    header("Location: login.php");
    exit;
}

if(isset($_GET['order_id'])){
    $order_id = intval($_GET['order_id']);
    // ลบเฉพาะ order ของลูกค้าคนนี้
    $stmt = $conn->prepare("DELETE FROM orders WHERE order_id=? AND customer_id=?");
    $stmt->bind_param("ii", $order_id, $customer_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: my_orders.php");
exit;
