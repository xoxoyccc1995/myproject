<?php
session_start();
require_once 'config.php';

$error = '';
$success = '';

// ถ้า login แล้วไปหน้า home
if (isset($_SESSION['customer_id'])) {
    header("Location: home.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username_email = trim($_POST['username_email']);
    $password = $_POST['password'];

    if ($username_email && $password) {
        // ตรวจสอบ username หรือ email
        $stmt = $conn->prepare("SELECT customer_id, username, email, password, birthdate FROM customers WHERE username=? OR email=?");
        $stmt->bind_param("ss", $username_email, $username_email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['customer_id'] = $user['customer_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['birthdate'] = $user['birthdate'];
                $_SESSION['login_time'] = time();

                header("Location: home.php");
                exit();
            } else {
                $error = "รหัสผ่านไม่ถูกต้อง";
            }
        } else {
            $error = "ไม่พบผู้ใช้นี้ในระบบ";
        }
        $stmt->close();
    } else {
        $error = "กรุณากรอกชื่อผู้ใช้/อีเมล และรหัสผ่าน";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>เข้าสู่ระบบ</title>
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

.login-container {
    background-color: #fff;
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

.login-container::before {
    content: "";
    position: absolute;
    top: -60px;
    left: -60px;
    width: 150px;
    height: 150px;
    background: rgba(187, 222, 251, 0.4);
    border-radius: 50%;
    z-index: 0;
}
.login-container::after {
    content: "";
    position: absolute;
    bottom: -60px;
    right: -60px;
    width: 130px;
    height: 130px;
    background: rgba(225, 190, 231, 0.4);
    border-radius: 50%;
    z-index: 0;
}
.login-container * { position: relative; z-index: 1; }

h1.login-title {
    color: #d81b60;
    text-align: center;
    margin-bottom: 30px;
}

.form-group { margin-bottom: 20px; }
.form-label { display: block; font-weight: 500; margin-bottom: 8px; color: #444; }
.form-input {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ddd;
    font-size: 15px;
    transition: border 0.3s, box-shadow 0.3s;
}
.form-input:focus {
    border-color: #f48fb1;
    box-shadow: 0 0 6px rgba(244,143,177,0.4);
    outline: none;
}

.login-button {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #f48fb1, #ce93d8, #90caf9);
    color: white;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    transition: 0.3s;
}

.login-button:hover {
    background: linear-gradient(135deg, #ec407a, #ab47bc, #42a5f5);
    transform: scale(1.03);
}

.message {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
    text-align: center;
}
.error-message {
    background-color: #fce4ec;
    color: #c2185b;
    border: 1px solid #f8bbd0;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}
</style>
</head>
<body>
<div class="login-container">
<h1 class="login-title">เข้าสู่ระบบ</h1>

<?php if (!empty($error)): ?>
    <div class="message error-message"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form method="POST">
    <div class="form-group">
        <label for="username_email" class="form-label">ชื่อผู้ใช้หรืออีเมล</label>
        <input type="text" id="username_email" name="username_email" class="form-input" placeholder="กรอกชื่อผู้ใช้หรืออีเมล" required>
    </div>

    <div class="form-group">
        <label for="password" class="form-label">รหัสผ่าน</label>
        <input type="password" id="password" name="password" class="form-input" placeholder="กรอกรหัสผ่าน" required>
    </div>

    <button type="submit" class="login-button">เข้าสู่ระบบ</button>
</form>

<p style="text-align:center; margin-top:20px;">
ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a>
</p>
</div>
</body>
</html>
