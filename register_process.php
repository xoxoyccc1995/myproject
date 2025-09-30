<?php
session_start();
require_once 'config.php';

$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับข้อมูลจากฟอร์ม
    $username   = trim($_POST['username']);
    $birthdate  = trim($_POST['birthdate']);
    $email      = trim($_POST['email']);
    $password   = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // ตรวจสอบข้อมูลว่าง
    if (empty($username)) $errors[] = "กรุณาใส่ชื่อผู้ใช้";
    if (empty($birthdate)) $errors[] = "กรุณาใส่วันเกิด";
    if (empty($email)) $errors[] = "กรุณาใส่อีเมล";
    if (empty($password)) $errors[] = "กรุณาใส่รหัสผ่าน";

    // ตรวจสอบรูปแบบอีเมล
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "รูปแบบอีเมลไม่ถูกต้อง";
    }

    // ตรวจสอบรหัสผ่าน
    if (strlen($password) < 6) $errors[] = "รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร";
    if ($password !== $confirm_password) $errors[] = "รหัสผ่านไม่ตรงกัน";

    // ตรวจสอบชื่อผู้ใช้และอีเมลซ้ำ
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM customer WHERE username=? OR email=?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) $errors[] = "ชื่อผู้ใช้หรืออีเมลนี้ถูกใช้แล้ว";
        $stmt->close();
    }

    // บันทึกข้อมูลหากไม่มีข้อผิดพลาด
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO customer (username, birthdate, email, password ) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $birthdate, $email, $hashed_password);
        if ($stmt->execute()) {
            $success = true;

            // ตั้ง session ให้ล็อกอินอัตโนมัติ
            $_SESSION['customer_id']   = $conn->insert_id; // <-- แก้จาก $stmt->insert_id
            $_SESSION['username']  = $username;
            $_SESSION['email']     = $email;
            $_SESSION['birthdate'] = $birthdate;

            // redirect ไปหน้า home.php หลัง 2 วินาที
            header("refresh:2;url=home.php");
        } else {
            $errors[] = "เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . $stmt->error;
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ผลการสมัครสมาชิก</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Prompt', sans-serif;
    background: linear-gradient(135deg, #f8bbd0, #e1bee7, #bbdefb);
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}
.result-container {
    background-color: #fff;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.12);
    max-width: 600px;
    width: 100%;
    text-align: center;
    animation: fadeIn 0.8s ease;
    border: 2px solid #f3e5f5;
}
h2 { margin-bottom: 15px; }
p { font-size: 16px; color: #333; margin: 10px 0; }
ul { text-align: left; margin: 0 auto 20px; padding-left: 20px; max-width: 500px; color: #d32f2f; }
li { margin-bottom: 8px; }
.btn {
    display: inline-block;
    padding: 12px 20px;
    background: linear-gradient(135deg, #f48fb1, #ce93d8, #90caf9);
    color: #fff;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}
.btn:hover { background: linear-gradient(135deg, #ec407a, #ab47bc, #42a5f5); transform: scale(1.05); }
.success h2 { color: #388e3c; }
.error h2 { color: #d32f2f; }
@keyframes fadeIn { from {opacity:0; transform: translateY(20px);} to {opacity:1; transform: translateY(0);} }
</style>
</head>
<body>
<div class="result-container">
<?php if ($success): ?>
    <div class="success">
        <h2>✅ สมัครสมาชิกสำเร็จ!</h2>
        <p>ยินดีต้อนรับ <?php echo htmlspecialchars($username); ?> 🎉</p>
        <p>กำลังพาไปหน้าเมนูหลัก...</p>
    </div>
<?php else: ?>
    <div class="error">
        <h2>❌ เกิดข้อผิดพลาด</h2>
        <ul>
            <?php foreach ($errors as $error): ?>
            <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <a href="register.html" class="btn">กลับไปแก้ไข</a>
<?php endif; ?>
</div>
</body>
</html>