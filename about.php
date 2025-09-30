<?php
session_start();
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>เกี่ยวกับเรา - Pikunee</title>
<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Prompt:wght@400;500;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Prompt', sans-serif;
    background-color: #fce4ec; 
    margin: 0;
    padding: 0;
}

/* กล่องเนื้อหา */
.about-container {
    background-color: #fff;
    border-radius: 20px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    max-width: 1000px;
    margin: 40px auto;
    padding: 40px 30px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

/* ไอคอนพื้นหลังโปร่ง */
.about-container::before {
    content: "👗";
    position: absolute;
    font-size: 120px;
    color: #f8bbd0;
    top: 10px;
    right: 20px;
    opacity: 0.1;
    pointer-events: none;
    animation: float 6s infinite ease-in-out;
}

@keyframes float {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-15px); }
}

.about-container h2 {
    font-family: 'Pacifico', cursive;
    font-size: 36px;
    color: #8e24aa;
    margin-bottom: 20px;
}

.about-container p {
    font-size: 16px;
    color: #555;
    line-height: 1.6;
    margin-bottom: 40px;
}

/* การ์ดผู้ก่อตั้ง */
.founders {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
}

.founder {
    background-color: #fff;
    border-radius: 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    width: 220px;
    text-align: center;
    padding: 25px 15px;
    position: relative;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.founder::before {
    content: "👚";
    position: absolute;
    font-size: 50px;
    top: 10px;
    left: 10px;
    opacity: 0.08;
    pointer-events: none;
}

.founder:hover {
    transform: translateY(-8px) rotate(-1deg);
    box-shadow: 0 12px 28px rgba(0,0,0,0.15);
}

.founder img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 12px;
    transition: transform 0.3s ease;
}

.founder img:hover {
    transform: scale(1.05);
}

.founder h3 {
    margin: 8px 0 4px;
    color: #8e24aa;
    font-size: 16px;
}

.founder p {
    margin: 0 0 8px;
    font-size: 14px;
    color: #555;
}

.founder .social-links {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-bottom: 8px;
}

.founder .social-links a {
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #8e24aa;
    transition: color 0.3s, transform 0.3s;
}

.founder .social-links a:hover {
    color: #42a5f5;
    transform: scale(1.2);
}

.founder a.email {
    display: block;
    font-size: 13px;
    color: #555;
    text-decoration: none;
    margin-bottom: 6px;
}

.founder a.email:hover {
    text-decoration: underline;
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



/* Emoji Background */
.emoji-background {
    position: fixed;
    top:0; left:0;
    width:100%; height:100%;
    z-index:-1;
    pointer-events:none;
}
.emoji-background span {
    position:absolute;
    top:-50px;
    opacity:0.2;
    animation-name: floatDown;
    animation-timing-function: linear;
    animation-iteration-count: infinite;
}
@keyframes floatDown {
    0% { transform: translateY(0) rotate(0deg); opacity:0; }
    50% { opacity:0.8; }
    100% { transform: translateY(110vh) rotate(360deg); opacity:0; }
}

</style>
</head>
<body>

<!-- ปุ่มย้อนกลับ -->
<a href="home.php" class="back-btn">🔙 ย้อนกลับ</a>


<!-- Emoji ลอยเบาๆ -->
<div class="emoji-background">
    <?php
    $emojis = ['🌸','✨','💖','🌷','🌟','💐','🌺','🍃','🌼','💫','🌈','💎','🌻','🌹'];
    for($i=0;$i<30;$i++){
        $emoji = $emojis[array_rand($emojis)];
        $left = rand(0,100);
        $size = rand(12,28);
        $duration = rand(6,12);
        $delay = rand(0,5000)/1000;
        echo "<span style='left:{$left}%; font-size:{$size}px; animation-duration:{$duration}s; animation-delay:{$delay}s;'>{$emoji}</span>";
    }
    ?>
</div>

<div class="about-container">
    <h2>เกี่ยวกับ Pikunee 🛍️</h2>
    <p>
        Pikunee เป็นร้านค้าออนไลน์สำหรับผู้หญิงที่หลงใหลในแฟชั่น<br>
        เราคัดสรรเสื้อผ้าคุณภาพดี ราคาสบายกระเป๋า เพื่อให้คุณมั่นใจได้ในทุกวัน💖<br>
        เป้าหมายของเราคือการทำให้ทุกการแต่งตัวเป็นเรื่องสนุก✨
    </p>

    <div class="founders">
        <!-- Founder 1 -->
        <div class="founder">
            <img src="images/chayanisa.jpg" alt="Chayanisa Ritsing">
            <h3>Chayanisa Ritsing (Cussy)</h3>
            <p>ผู้ก่อตั้งแบรนด์ Pikunee</p>
            <a href="mailto:cussy@pikunee.com" class="email">✉️ cussy@pikunee.com</a>
            <div class="social-links">
                <a href="https://www.facebook.com/cchayanisaa" target="_blank" aria-label="Facebook">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M22.675 0h-21.35C.597 0 0 .597 0 1.325v21.351C0 23.403.597 24 1.325 24h11.494v-9.294H9.691v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.466.099 2.797.143v3.24l-1.918.001c-1.504 0-1.796.715-1.796 1.763v2.31h3.59l-.467 3.622h-3.123V24h6.116C23.403 24 24 23.403 24 22.676V1.325C24 .597 23.403 0 22.675 0z"/></svg>
                </a>
                <a href="https://www.instagram.com/cxsnyz" target="_blank" aria-label="Instagram">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M7.75 2h8.5C19.769 2 22 4.231 22 7.75v8.5C22 19.769 19.769 22 16.25 22h-8.5C4.231 22 2 19.769 2 16.25v-8.5C2 4.231 4.231 2 7.75 2zm8.5 1.5h-8.5C5.507 3.5 4 5.007 4 7.75v8.5c0 2.743 1.507 4.25 4.75 4.25h8.5c2.743 0 4.25-1.507 4.25-4.75v-8.5c0-2.743-1.507-4.25-4.75-4.25zm-4.25 3a5 5 0 110 10 5 5 0 010-10zm0 1.5a3.5 3.5 0 100 7 3.5 3.5 0 000-7zm4.75-.75a1.125 1.125 0 110 2.25 1.125 1.125 0 010-2.25z"/></svg>
                </a>
            </div>
        </div>

        <!-- Founder 2 -->
        <div class="founder">
            <img src="images/supatcharin.jpg" alt="Supatcharin Pasee">
            <h3>Supatcharin Pasee (ChayChay)</h3>
            <p>ผู้ก่อตั้งแบรนด์ Pikunee</p>
            <a href="mailto:chaychay@pikunee.com" class="email">✉️ chaychay@pikunee.com</a>
            <div class="social-links">
                <a href="https://www.facebook.com/rinchx.yu" target="_blank" aria-label="Facebook">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M22.675 0h-21.35C.597 0 0 .597 0 1.325v21.351C0 23.403.597 24 1.325 24h11.494v-9.294H9.691v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.466.099 2.797.143v3.24l-1.918.001c-1.504 0-1.796.715-1.796 1.763v2.31h3.59l-.467 3.622h-3.123V24h6.116C23.403 24 24 23.403 24 22.676V1.325C24 .597 23.403 0 22.675 0z"/></svg>
                </a>
                <a href="https://www.instagram.com/chxzumx" target="_blank" aria-label="Instagram">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M7.75 2h8.5C19.769 2 22 4.231 22 7.75v8.5C22 19.769 19.769 22 16.25 22h-8.5C4.231 22 2 19.769 2 16.25v-8.5C2 4.231 4.231 2 7.75 2zm8.5 1.5h-8.5C5.507 3.5 4 5.007 4 7.75v8.5c0 2.743 1.507 4.25 4.75 4.25h8.5c2.743 0 4.25-1.507 4.25-4.75v-8.5c0-2.743-1.507-4.25-4.75-4.25zm-4.25 3a5 5 0 110 10 5 5 0 010-10zm0 1.5a3.5 3.5 0 100 7 3.5 3.5 0 000-7zm4.75-.75a1.125 1.125 0 110 2.25 1.125 1.125 0 010-2.25z"/></svg>
                </a>
            </div>
        </div>
    </div>


</div>

</body>
</html>