<?php
session_start();


if (!isset($_SESSION['cus_id'])) {
    echo "<div style='font-family:Prompt, sans-serif; text-align:center; margin-top:100px; background:#F5E6D3; padding:50px; border-radius:15px; width:400px; margin:auto;'>
            <h2 style='color:#8B7355;'>กรุณาล็อกอินก่อนครับ</h2>
            <a href='login.php' style='text-decoration:none; color:#A0826D; font-weight:bold;'>ไปหน้าล็อกอิน</a>
          </div>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>หน้าโปรไฟล์ | ระบบสมาชิก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #C9A86A 0%, #B8956A 25%, #A0826D 50%, #8B7355 75%, #6B5344 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: "Prompt", sans-serif;
        }
        .profile-container {
            background: #F5E6D3;
            border-radius: 20px;
            padding: 40px 50px;
            width: 420px;
            box-shadow: 0px 5px 25px rgba(0, 0, 0, 0.25);
            text-align: center;
            animation: fadeIn 0.7s ease-in-out;
        }
        h1 {
            color: #6B5344;
            font-weight: 600;
        }
        p {
            color: #5A4635;
            margin-bottom: 30px;
        }
        a.logout-btn {
            display: inline-block;
            background: linear-gradient(135deg, #A0826D, #6B5344);
            color: white;
            padding: 12px 35px;
            border-radius: 30px;
            text-decoration: none;
            transition: 0.3s;
            font-weight: 500;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        }
        a.logout-btn:hover {
            background: linear-gradient(135deg, #6B5344, #A0826D);
            transform: scale(1.05);
        }
        hr {
            border: none;
            height: 1px;
            background-color: #C4A484;
            margin: 20px 0;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="profile-container">
        <h1>สวัสดีคุณ, <?php echo htmlspecialchars($_SESSION['fullname']); ?></h1>
        <p>ชื่อผู้ใช้ของคุณ: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
        <hr>
        <a href="logout.php" class="logout-btn">ออกจากระบบ</a>
    </div>

</body>
</html>
