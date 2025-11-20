<?php
session_start();


include 'connect.php';


$username = trim($_POST['username'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$full_name = trim($_POST['full-name'] ?? '');
$password = trim($_POST['password'] ?? '');
$confirm_password = trim($_POST['confirm_password'] ?? '');


if (empty($username) || empty($phone) || empty($full_name) || empty($password) || empty($confirm_password)) {
    echo "กรุณากรอกข้อมูลให้ครบทุกช่อง";
    exit();
}


if ($password !== $confirm_password) {
    echo "รหัสผ่านไม่ตรงกัน กรุณากรอกใหม่อีกครั้ง";
    exit();
}


if (!preg_match("/^[0-9]{10}$/", $phone)) {
    echo "เบอร์โทรศัพท์ไม่ถูกต้อง ต้องมี 10 หลักเท่านั้น";
    exit();
}


$check_sql = "SELECT * FROM users WHERE username = ? OR phone = ?";
$check_stmt = mysqli_prepare($conn, $check_sql);
mysqli_stmt_bind_param($check_stmt, "ss", $username, $phone);
mysqli_stmt_execute($check_stmt);
$check_result = mysqli_stmt_get_result($check_stmt);

if (mysqli_num_rows($check_result) > 0) {
    echo "ชื่อผู้ใช้หรือเบอร์โทรศัพท์นี้มีอยู่ในระบบแล้ว";
    exit();
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, phone, full_name, password, created_at) VALUES (?, ?, ?, ?, NOW())";
$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {

    mysqli_stmt_bind_param($stmt, "ssss", $username, $phone, $full_name, $hashed_password);


    if (mysqli_stmt_execute($stmt)) {
        echo "✅ สมัครสมาชิกสำเร็จ!<br>";
        echo "ชื่อผู้ใช้: " . htmlspecialchars($username) . "<br>";
        echo "เบอร์โทรศัพท์: " . htmlspecialchars($phone) . "<br>";
        echo "ชื่อ-นามสกุล: " . htmlspecialchars($full_name) . "<br>";
        echo "รหัสผ่าน (ถูกเข้ารหัสแล้ว): " . htmlspecialchars($hashed_password) . "<br>";
    } else {
        echo "เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . mysqli_error($conn);
    }


    mysqli_stmt_close($stmt);
} else {
    echo "เกิดข้อผิดพลาดในการเตรียมคำสั่ง SQL: " . mysqli_error($conn);
}


mysqli_close($conn);
?>
