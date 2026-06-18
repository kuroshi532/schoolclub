<?php
header('Content-Type: application/json; charset=utf-8');

$host = "localhost";
$user = "root";
$password = "";
$dbname = "clubhub";

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    echo json_encode(["success" => false, "message" => "Database connection failed"]);
    exit;
}
mysqli_set_charset($conn, "utf8mb4");

// 📥 1. อ่านค่าที่หน้าเว็บคุณครูส่งมา (ลองดักรับทั้งแบบ JSON และ Form ทั่วไป)
$contentType = isset($_SERVER["CONTENT_TYPE"]) ? trim($_SERVER["CONTENT_TYPE"]) : '';
$status_received = '';
$club_name = '';

if (strpos($contentType, 'application/json') !== false) {
    $content = trim(file_get_contents("php://input"));
    $decoded = json_decode($content, true);
    $status_received = isset($decoded['status']) ? $decoded['status'] : '';
    $club_name = isset($decoded['club_name']) ? $decoded['club_name'] : '';
} else {
    $status_received = isset($_POST['status']) ? $_POST['status'] : (isset($_GET['status']) ? $_GET['status'] : '');
    $club_name = isset($_POST['club_name']) ? $_POST['club_name'] : (isset($_GET['club_name']) ? $_GET['club_name'] : '');
}

// 🕵️‍♂️ 2. ถ้าระบบหน้าบ้านของคุณครูไม่ได้ส่งชื่อชมรมมาตรงๆ (แต่ใช้ระบบ Session ล็อกอิน)
// เราสามารถแอบดักจาก "ชื่อครู" หรือ "ชื่อวิชา" ที่โผล่บนหน้าแดชบอร์ดได้ แต่ถ้าโค้ดเดิมมีกลไกส่งชื่อชมรมมาอยู่แล้วจะดีมากครับ
// เพื่อความชัวร์ เราจะดักคำว่า เปิด หรือ ปิด ก่อน
$final_status = 'closed';
if (
    $status_received === 'open' || 
    $status_received === 'เปิดระบบ' || 
    $status_received === 'เปิดระบบรับสมัคร' ||
    strpos($status_received, 'เปิด') !== false
) {
    $final_status = 'open';
}

// 🎯 3. ทำการอัปเดตสถานะแยกตามชมรม
if (!empty($club_name)) {
    // กรณีหน้าบ้านส่งชื่อชมรมมาด้วย
    $club_name = mysqli_real_escape_string($conn, $club_name);
    $sql = "UPDATE clubs SET is_active = '$final_status' WHERE club_name = '$club_name'";
    mysqli_query($conn, $sql);
} else {
    // ⚠️ กรณีระบบเก่าของคุณครูส่งมาแค่สถานะ แต่ไม่มีชื่อชมรมพ่วงมาด้วย
    // บังคับอัปเดตทุกชมรมไปก่อนเพื่อไม่ให้ระบบพัง หรือใช้ชื่อชมรมที่คุณกำลังทดสอบล็อกเป้าไปเลย
    // ตัวอย่าง: ถ้าตอนนี้ทดสอบหน้าครูสมชายอยู่ สามารถเปิดคอมเมนต์บรรทัดล่างนี้เพื่อล็อกเป้าได้ครับ
    // $sql = "UPDATE clubs SET is_active = '$final_status' WHERE club_name = 'ชมรมการงานอาชีพ'";
    
    $sql = "UPDATE clubs SET is_active = '$final_status'"; 
    mysqli_query($conn, $sql);
}

echo json_encode([
    "success" => true,
    "status" => "success",
    "message" => "อัปเดตสถานะการรับสมัครสำเร็จ"
]);

mysqli_close($conn);
?>