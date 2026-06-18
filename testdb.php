<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "clubhub";

// เชื่อมต่อฐานข้อมูลโดยตรงในไฟล์นี้เลย ไม่ต้องพึ่งพา config.php
$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    echo "แถบแจ้งเตือน: ไม่สามารถเชื่อมต่อ Database ได้จริง ๆ (ผิดพลาด: " . mysqli_connect_error() . ")";
} else {
    echo "<h1>🎉 เชื่อมต่อฐานข้อมูลสำเร็จแล้วครับ! </h1>";
    echo "<p>ตอนนี้ phpMyAdmin กับโค้ดของคุณจับมือกันเรียบร้อยแล้ว!</p>";
}
?>