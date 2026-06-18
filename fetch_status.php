<?php
header('Content-Type: application/json; charset=utf-8');

$host = "localhost";
$user = "root";
$password = "";
$dbname = "clubhub";

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit;
}
mysqli_set_charset($conn, "utf8mb4");

// รับค่าชื่อชมรมที่ส่งมาจากหน้าเว็บนักเรียน (เช่น ชมรมคณิตศาสตร์, ชมรมการงานอาชีพ)
$club_name = isset($_GET['club_name']) ? mysqli_real_escape_string($conn, $_GET['club_name']) : '';

if (!empty($club_name)) {
    
    // 🔍 วิ่งไปเช็กในตาราง clubs ดูคอลัมน์ is_active ของชมรมนั้นตรงๆ
    $check_club = "SELECT is_active FROM clubs WHERE club_name = '$club_name'";
    $result_club = mysqli_query($conn, $check_club);

    if (mysqli_num_rows($result_club) > 0) {
        $row = mysqli_fetch_assoc($result_club);
        $club_status = $row['is_active']; // ค่าที่ได้จะเป็น 'open' หรือ 'closed'
        
        if ($club_status === 'open') {
            echo json_encode([
                "status" => "success",
                "club_status" => "open",
                "is_open" => true,
                "status_text" => "เปิดรับสมัคร",
                "message" => "ชมรมนี้เปิดรับสมัครปกติ"
            ]);
        } else {
            echo json_encode([
                "status" => "success",
                "club_status" => "closed",
                "is_open" => false,
                "status_text" => "ปิดรับสมัครชั่วคราว",
                "message" => "ขออภัยชมรมนี้ปิดรับสมัครชั่วคราว"
            ]);
        }
    } else {
        // โหมด UI: ถ้ายังไม่ได้เพิ่มข้อมูลชมรมนี้ใน phpMyAdmin ให้เปิดเป็นสีส้มไว้ก่อนเพื่อความสวยงาม
        echo json_encode([
            "status" => "success",
            "club_status" => "open",
            "is_open" => true,
            "status_text" => "เปิดรับสมัคร",
            "message" => "เปิดรับสมัครปกติ (UI Mode)"
        ]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "No club name provided"]);
}

mysqli_close($conn);
?>