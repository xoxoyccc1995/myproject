<?php
session_start();
// ทําลาย session ทั้งหมด
session_unset();
session_destroy();
// ลบ session cookie
if (isset($_COOKIE[session_name()])) {
setcookie(session_name(), '', time() - 42000, '/');
}
// redirect กลับไปหน้า login
header("Location: login.php");
exit();