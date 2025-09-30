<?php
$servername = "localhost";
$username = "root";  // เปลี่ยนตามของคุณ
$password = "";      // เปลี่ยนตามของคุณ
$dbname = "clothing_system";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ตั้งค่าให้รองรับ UTF-8
$conn->set_charset("utf8");
?>
