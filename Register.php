<?php
session_start();
require 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($username==='' || $email==='' || $password==='' || $confirm_password==='') {
        $error = "Vui lòng điền đầy đủ thông tin!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email không hợp lệ!";
    } elseif ($password !== $confirm_password) {
        $error = "Mật khẩu xác nhận không khớp!";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username=? OR email=?");
        $stmt->execute([$username, $email]);
        if ($stmt->rowCount() > 0) {
            $error = "Username hoặc email đã tồn tại!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
            $stmt->execute([$username,$email,$hash]);
            $success = "Tạo tài khoản thành công!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Đăng ký tài khoản</title>

<!-- Font Awesome for Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap');

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Inter", sans-serif;
    }

    body {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(135deg, #ff66b2, #ff99cc, #ff66b2);
    }

    .card-form {
        width: 100%;
        max-width: 430px;
        background: rgba(255, 255, 255, 0.6);
        padding: 35px 35px;
        border-radius: 22px;
        backdrop-filter: blur(14px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        animation: fadeIn 0.6s ease;
    }

    h3 {
        text-align: center;
        margin-bottom: 20px;
        font-weight: 600;
        color: #9c1f5a;
    }

    .form-group {
        margin-bottom: 15px;
    }

    label {
        font-size: 14px;
        font-weight: 500;
        color: #9c1f5a;
        margin-bottom: 6px;
        display: block;
    }

    .input-group {
        position: relative;
    }

    input {
        width: 100%;
        padding: 12px 14px;
        padding-left: 35px; /* Create space for the icon */
        border-radius: 12px;
        border: 1.6px solid #f1b1cd;
        background: #f7fbff;
        font-size: 15px;
        transition: 0.25s;
    }

    input:focus {
        border-color: #ff66b2;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(255, 102, 178, 0.25);
        outline: none;
    }

    .input-group i {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #ff66b2;
    }

    .btn-submit {
        margin-top: 10px;
        width: 100%;
        padding: 13px;
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #ff66b2, #ff3385);
        color: #fff;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.25s;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        background: linear-gradient(135deg, #ff3385, #ff66b2);
        box-shadow: 0 6px 18px rgba(255, 102, 178, 0.35);
    }

    .message {
        text-align: center;
        padding: 10px;
        border-radius: 10px;
        font-weight: 500;
        margin-bottom: 10px;
        font-size: 14px;
    }

    .error {
        background: #ffdad6;
        color: #aa2c2c;
        border-left: 4px solid #ff7b73;
    }

    .success {
        background: #e1ffe8;
        color: #1c7a39;
        border-left: 4px solid #4be075;
    }

    .login-link {
        margin-top: 15px;
        text-align: center;
        font-size: 14px;
        color: #9c1f5a;
    }

    .login-link a {
        color: #ff66b2;
        text-decoration: none;
        font-weight: 500;
    }

    .login-link a:hover {
        text-decoration: underline;
    }

    /* Animation */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

</head>
<body>

<div class="card-form">

    <h3>Đăng ký tài khoản</h3>

    <?php if($error): ?>
        <div class="message error"><?= $error ?></div>
    <?php endif; ?>

    <?php if($success): ?>
        <div class="message success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Tên đăng nhập</label>
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" required>
            </div>
        </div>

        <div class="form-group">
            <label>Email</label>
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" required>
            </div>
        </div>

        <div class="form-group">
            <label>Mật khẩu</label>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" required>
            </div>
        </div>

        <div class="form-group">
            <label>Xác nhận mật khẩu</label>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="confirm_password" required>
            </div>
        </div>

        <button class="btn-submit" type="submit">Đăng ký</button>
    </form>

    <p class="login-link">Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>

</div>

</body>
</html>
