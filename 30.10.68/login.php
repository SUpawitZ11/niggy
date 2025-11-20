<?php
session_start();


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']) ? true : false;
    
  
    if ($email && $password) {

        if ($email == 'admin@example.com' && $password == '12345678') {
            $_SESSION['user_email'] = $email;
            $_SESSION['logged_in'] = true;
            
    
            if ($remember) {
                setcookie('user_email', $email, time() + (86400 * 30), "/"); // 30 วัน
            }
            
 
            header('Location: dashboard.php');
            exit();
        } else {
            $error_message = "อีเมลหรือรหัสผ่านไม่ถูกต้อง";
        }
    }
}


$saved_email = $_COOKIE['user_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #C9A86A 0%, #B8956A 25%, #A0826D 50%, #8B7355 75%, #6B5344 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Prompt', sans-serif;
            position: relative;
            overflow: hidden;
        }


        body::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: moveBackground 20s linear infinite;
        }

        @keyframes moveBackground {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .login-container {
            background: rgba(245, 230, 211, 0.98);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.3),
                0 10px 25px rgba(0, 0, 0, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.5);
            overflow: hidden;
            max-width: 480px;
            width: 90%;
            margin: 20px;
            position: relative;
            z-index: 1;
            border: 2px solid rgba(160, 130, 109, 0.3);
        }

        .login-header {
            background: linear-gradient(135deg, #A0826D 0%, #8B6F47 50%, #6B5344 100%);
            padding: 50px 30px 40px;
            text-align: center;
            color: #FFF8E7;
            position: relative;
            overflow: hidden;
        }

        .login-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: ripple 15s infinite;
        }

        @keyframes ripple {
            0%, 100% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.1) rotate(180deg); }
        }

        .login-header i {
            font-size: 70px;
            margin-bottom: 20px;
            color: #F5E6D3;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
            animation: iconFloat 3s ease-in-out infinite;
        }

        @keyframes iconFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .login-header h2 {
            margin: 0;
            font-weight: 600;
            font-size: 32px;
            position: relative;
            z-index: 1;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            letter-spacing: 1px;
        }

        .login-body {
            padding: 45px 40px;
            background: linear-gradient(180deg, #F5E6D3 0%, #EDD9C0 100%);
        }

        .form-label {
            color: #6B5344;
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 15px;
            letter-spacing: 0.5px;
        }

        .form-control {
            border: 2px solid #D4A574;
            border-radius: 12px;
            padding: 14px 18px;
            background: #FFFBF5;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 15px;
            color: #6B5344;
        }

        .form-control:focus {
            border-color: #A0826D;
            box-shadow: 
                0 0 0 4px rgba(160, 130, 109, 0.15),
                0 4px 12px rgba(160, 130, 109, 0.2);
            background: #FFFFFF;
            transform: translateY(-2px);
        }

        .form-control::placeholder {
            color: #B8A08D;
        }

        .input-group {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .input-group:hover {
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
        }

        .input-group-text {
            background: linear-gradient(135deg, #D4A574 0%, #C9A06A 100%);
            border: 2px solid #D4A574;
            color: #FFF8E7;
            border-radius: 12px 0 0 12px;
            padding: 14px 18px;
            border-right: none;
        }

        .input-group .form-control {
            border-left: none;
            border-radius: 0 12px 12px 0;
            box-shadow: none;
        }

        .input-group .form-control:focus {
            box-shadow: none;
        }

        .btn-login {
            background: linear-gradient(135deg, #A0826D 0%, #8B6F47 50%, #6B5344 100%);
            border: none;
            color: #FFF8E7;
            padding: 15px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 17px;
            width: 100%;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            margin-top: 15px;
            box-shadow: 0 6px 20px rgba(139, 111, 71, 0.3);
            position: relative;
            overflow: hidden;
            letter-spacing: 0.5px;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-login:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(139, 111, 71, 0.5);
        }

        .btn-login:active {
            transform: translateY(-1px);
        }

        .btn-login i {
            position: relative;
            z-index: 1;
        }

        .btn-login span {
            position: relative;
            z-index: 1;
        }

        .form-check-input {
            width: 20px;
            height: 20px;
            cursor: pointer;
            border: 2px solid #D4A574;
        }

        .form-check-input:checked {
            background-color: #A0826D;
            border-color: #A0826D;
        }

        .form-check-input:focus {
            box-shadow: 0 0 0 0.2rem rgba(160, 130, 109, 0.25);
        }

        .form-check-label {
            color: #6B5344;
            cursor: pointer;
            font-weight: 500;
            margin-left: 5px;
        }

        .links {
            text-align: center;
            margin-top: 25px;
        }

        .links a {
            color: #8B6F47;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .links a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #6B5344;
            transition: width 0.3s ease;
        }

        .links a:hover::after {
            width: 100%;
        }

        .links a:hover {
            color: #6B5344;
        }

        .alert {
            border-radius: 12px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 25px;
            animation: slideDown 0.4s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            border-left: 4px solid #c82333;
        }

        .demo-info {
            background: linear-gradient(135deg, #FFF8E7 0%, #FFF4DC 100%);
            padding: 18px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            border-left: 4px solid #A0826D;
            font-size: 14px;
            color: #6B5344;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            line-height: 1.6;
        }

        .demo-info strong {
            color: #8B6F47;
            display: block;
            margin-bottom: 8px;
            font-size: 15px;
        }

        .demo-info i {
            color: #A0826D;
            margin-right: 8px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .login-container {
            animation: fadeIn 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .mb-3 {
            margin-bottom: 22px !important;
        }

        .forgot-password {
            font-size: 14px;
        }

        .register-link {
            font-size: 15px;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .login-container {
                width: 95%;
                margin: 10px;
            }

            .login-body {
                padding: 35px 25px;
            }

            .login-header h2 {
                font-size: 28px;
            }

            .login-header i {
                font-size: 60px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <i class="fas fa-user-circle"></i>
            <h2>เข้าสู่ระบบ</h2>
        </div>
        <div class="login-body">

            <div class="demo-info">
                <strong><i class="fas fa-info-circle"></i>ข้อมูลสำหรับทดสอบ</strong>
                <div><i class="fas fa-envelope"></i>อีเมล: admin@example.com</div>
                <div><i class="fas fa-key"></i>รหัสผ่าน: 12345678</div>
            </div>

            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-circle me-2">กรุณาตรวจสอบข้อมูลให้ถูกต้องก่อนลงชื่อเข้าใช้งานทุกครั้ง</i><?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <form action="check_login.php" method="POST">
                <div class="mb-3">
                    <label for="text" class="form-label">
                        <i class="fas fa-envelope me-1"></i>อีเมล
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-at"></i>
                        </span>
                        <input type="text" class="form-control" id="text" name="username" 
                               placeholder="example@email.com" 
                               required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-1"></i>รหัสผ่าน
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-key"></i>
                        </span>
                        <input type="password" class="form-control" id="password" name="password" 
                               placeholder="••••••••" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                        <label class="form-check-label" for="remember">
                            จดจำฉัน
                        </label>
                    </div>
                    <a href="forgot-password.php" class="links forgot-password">ลืมรหัสผ่าน?</a>
                </div>

                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i><span>เข้าสู่ระบบ</span>
                </button>

                <div class="links">
                    <span class="register-link">ยังไม่มีบัญชี? <a href="register_form.php">สมัครสมาชิก</a></span>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>

        document.querySelectorAll('.input-group').forEach(group => {
            const input = group.querySelector('.form-control');
            
            input.addEventListener('focus', function() {
                group.style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', function() {
                group.style.transform = 'scale(1)';
            });
        });


        document.querySelector('.btn-login').addEventListener('click', function(e) {
            let ripple = document.createElement('span');
            let rect = this.getBoundingClientRect();
            let size = Math.max(rect.width, rect.height);
            let x = e.clientX - rect.left - size / 2;
            let y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple');
            
            this.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);
        });
    </script>
</body>
</html>