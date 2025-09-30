<?php
include 'config.php'; 
$message = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username   = mysqli_real_escape_string($conn, $_POST['username']);
    $birthdate  = mysqli_real_escape_string($conn, $_POST['birthdate']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $password   = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($username) || empty($birthdate) || empty($email) || empty($password)) {
        $error = "กรุณากรอกข้อมูลให้ครบทุกช่อง";
    } elseif ($password !== $confirm_password) {
        $error = "รหัสผ่านไม่ตรงกัน";
    } elseif (strlen($password) < 6) {
        $error = "รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร";
    } else {
        // ตรวจสอบ username หรือ email ซ้ำ
        $check_sql = "SELECT customer_id FROM customers WHERE username = ? OR email = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("ss", $username, $email);
        $check_stmt->execute();
        $result = $check_stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "ชื่อผู้ใช้หรืออีเมลนี้มีอยู่แล้ว";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

           $sql = "INSERT INTO customers (username, birthdate, email, password) VALUES (?, ?, ?, ?)";
           $stmt = $conn->prepare($sql);
           $stmt->bind_param("ssss", $username, $birthdate, $email, $hashed_password);


            if ($stmt->execute()) {
                $message = "✅ สมัครสมาชิกสำเร็จ! คุณสามารถเข้าสู่ระบบได้ทันที";
                $_POST = [];
            } else {
                $error = "เกิดข้อผิดพลาด: " . $stmt->error;
            }

            $stmt->close();
        }
        $check_stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>สมัครสมาชิก</title>
<style>
body {
    font-family: "Prompt", sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(135deg, #f8bbd0, #e1bee7, #bbdefb);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}
.container {
    background: #ffffff;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.12);
    width: 100%;
    max-width: 400px;
    animation: fadeIn 0.8s ease;
    border: 2px solid #f3e5f5;
    position: relative;
    overflow: hidden;
}
.container::before {
    content: "";
    position: absolute;
    top: -60px;
    left: -60px;
    width: 180px;
    height: 180px;
    background: rgba(187, 222, 251, 0.4);
    border-radius: 50%;
    z-index: 0;
}
.container::after {
    content: "";
    position: absolute;
    bottom: -60px;
    right: -60px;
    width: 160px;
    height: 160px;
    background: rgba(225, 190, 231, 0.4);
    border-radius: 50%;
    z-index: 0;
}
.container * { position: relative; z-index: 1; }
h2 { text-align: center; color: #d81b60; margin-bottom: 25px; }
.form-group { margin-bottom: 15px; }
label { display: block; margin-bottom: 6px; font-weight: 500; color: #444; }
input { width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 15px; transition: border 0.3s, box-shadow 0.3s; }
input:focus { border-color: #f48fb1; box-shadow: 0 0 6px rgba(244,143,177,0.4); outline: none; }
input[type="submit"] {
    background: linear-gradient(135deg, #f48fb1, #ce93d8);
    color: white;
    padding: 12px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    width: 100%;
    font-size: 16px;
    font-weight: 500;
    transition: all 0.3s ease;
}
input[type="submit"]:hover {
    background: linear-gradient(135deg, #ec407a, #ab47bc);
    box-shadow: 0 4px 12px rgba(171, 71, 188, 0.3);
    transform: translateY(-2px);
}
.message { padding: 12px; margin-bottom: 20px; border-radius: 8px; font-size: 14px; }
.success { background-color: #e1f5fe; color: #0277bd; border: 1px solid #81d4fa; }
.error { background-color: #fce4ec; color: #c2185b; border: 1px solid #f8bbd0; }
.required { color: red; font-weight: bold; }
p { text-align: center; margin-top: 20px; font-size: 14px; color: #444; }
p a { color: #8e24aa; text-decoration: none; font-weight: 500; }
p a:hover { text-decoration: underline; }
@keyframes fadeIn { from {opacity: 0; transform: translateY(20px);} to {opacity: 1; transform: translateY(0);} }
</style>
</head>
<body>
<div class="container">
<h2>📝 สมัครสมาชิก</h2>
<?php if ($message): ?>
    <div class="message success"><?php echo $message; ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="message error"><?php echo $error; ?></div>
<?php endif; ?>
<form method="POST">
    <div class="form-group">
        <label for="username">ชื่อผู้ใช้ <span class="required">*</span></label>
        <input type="text" id="username" name="username" value="<?php echo $_POST['username'] ?? ''; ?>" required>
    </div>
    <div class="form-group">
        <label for="birthdate">วันเกิด <span class="required">*</span></label>
        <input type="date" id="birthdate" name="birthdate" value="<?php echo $_POST['birthdate'] ?? ''; ?>" required>
    </div>
    <div class="form-group">
        <label for="email">อีเมล <span class="required">*</span></label>
        <input type="email" id="email" name="email" value="<?php echo $_POST['email'] ?? ''; ?>" required>
    </div>
    <div class="form-group">
        <label for="password">รหัสผ่าน <span class="required">*</span></label>
        <input type="password" id="password" name="password" required>
        <small>รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร</small>
    </div>
    <div class="form-group">
        <label for="confirm_password">ยืนยันรหัสผ่าน <span class="required">*</span></label>
        <input type="password" id="confirm_password" name="confirm_password" required>
    </div>
    <input type="submit" value="สมัครสมาชิก">
</form>
<p>มีบัญชีแล้ว? <a href="login.php">เข้าสู่ระบบ</a></p>
</div>
</body>
</html>