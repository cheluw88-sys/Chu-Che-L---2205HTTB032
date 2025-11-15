<?php
session_start();
require 'DB.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Lấy thông tin user
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Kiểm tra mật khẩu
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: Dashboard.php");
        exit;
    } else {
        $error = "Sai tài khoản hoặc mật khẩu.";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Đăng nhập</title>

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap');

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Inter", sans-serif;
    }

    body {
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(135deg, #ff66b2, #ff99cc);
    }

    .login-card {
        width: 380px;
        background: rgba(255, 255, 255, 0.65);
        padding: 35px;
        border-radius: 22px;
        backdrop-filter: blur(14px);
        box-shadow: 0 8px 28px rgba(0, 0, 0, 0.12);
        animation: fadeIn 0.55s ease;
    }

    h3 {
        text-align: center;
        margin-bottom: 20px;
        font-weight: 600;
        color: #a01763;
    }

    .input-group {
        position: relative;
        margin-bottom: 18px;
    }

    .input-group i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #ff66b2;
        font-size: 16px;
    }

    .input-field {
        width: 100%;
        padding: 12px 14px;
        padding-left: 40px;
        border-radius: 12px;
        background: #fff;
        border: 1.6px solid #f1b1cd;
        font-size: 15px;
        transition: 0.25s;
    }

    .input-field:focus {
        border-color: #ff66b2;
        box-shadow: 0 0 0 4px rgba(255, 102, 178, 0.25);
        outline: none;
    }

    .btn-login {
        width: 100%;
        border: none;
        padding: 12px;
        background: linear-gradient(135deg, #ff4da6, #ff1a8c);
        color: white;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.25s;
        margin-top: 6px;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        background: linear-gradient(135deg, #ff1a8c, #ff4da6);
        box-shadow: 0 6px 18px rgba(255, 80, 160, 0.35);
    }

    .alert {
        background: #ffd0d9;
        color: #a32136;
        padding: 10px;
        border-radius: 10px;
        font-size: 14px;
        margin-bottom: 12px;
        border-left: 4px solid #ff577c;
    }

    .text-center {
        margin-top: 15px;
        font-size: 14px;
    }

    .text-center a {
        color: #ff1a8c;
        font-weight: 600;
        text-decoration: none;
    }

    .text-center a:hover {
        text-decoration: underline;
    }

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

<div class="login-card">
    <h3>Đăng nhập</h3>

    <?php if (!empty($error)): ?>
        <div class="alert"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" name="username" class="input-field" placeholder="Tên đăng nhập" required>
        </div>

        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" class="input-field" placeholder="Mật khẩu" required>
        </div>

        <button class="btn-login">Đăng nhập</button>
    </form>

    <p class="text-center">Chưa có tài khoản? <a href="Register.php">Đăng ký</a></p>
</div>

</body>
</html>
