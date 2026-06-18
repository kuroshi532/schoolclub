<?php

document.getElementById('signupForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const pass = document.getElementById('regPass').value;
    const confirm = document.getElementById('confirmPass').value;

    if (pass !== confirm) {
        alert('❌ รหัสผ่านทั้งสองช่องไม่ตรงกัน กรุณาตรวจสอบอีกครั้ง');
        return;
    }

    if (pass.length < 6) {
        alert('⚠️ รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร');
        return;
    }

    // บันทึกข้อมูล
    localStorage.setItem('userAccount', document.getElementById('regUser').value);
    localStorage.setItem('userPass', pass);
    
    alert('🎉 สร้างบัญชีสำเร็จ! ยินดีต้อนรับเข้าสู่ระบบ');
    window.location.href = 'ใบสมัครนักเรียน.html';
});

session_start();
include "connect.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM members WHERE username='$username'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if ($row && password_verify($password, $row['password'])) {
    $_SESSION['fullname'] = $row['fullname'];
    $_SESSION['level'] = $row['level'];
    header("Location: home.php");
} else {
    echo "Username หรือ Password ไม่ถูกต้อง";
}
?>