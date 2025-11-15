<?php
session_start();

// Nếu nhấn nút logout thì xóa session
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();

    // Xóa cookie session nếu có
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }

    header("Location: Login.php");
    exit;
}

// Kiểm tra xem người dùng đã đăng nhập chưa
$username = $_SESSION['username'] ?? 'Khách';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng xuất</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #ff66b2, #ff99cc);
        }

        .logout-card {
            background: rgba(255, 255, 255, 0.8);
            padding: 35px 40px;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
            backdrop-filter: blur(15px);
            max-width: 350px;
            width: 100%;
            animation: fadeIn 0.5s ease;
        }

        h3 {
            color: #ff1a8c;
            margin-bottom: 15px;
        }

        p {
            margin-bottom: 25px;
            color: #333;
        }

        .btn {
            padding: 12px 0;
            width: 100%;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: 0.3s;
        }

        .btn-logout {
            background: linear-gradient(135deg, #ff4da6, #ff1a8c);
            color: #fff;
            margin-bottom: 15px;
        }

        .btn-logout:hover {
            background: linear-gradient(135deg, #ff1a8c, #ff4da6);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(255, 80, 160, 0.35);
        }

        .btn-back {
            background: #f3b4d1;
            color: #fff;
        }

        .btn-back:hover {
            background: #ff66b2;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px);}
            to { opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>
    <div class="logout-card">
        <h3><i class="fas fa-user-circle"></i> Xin chào, <?= htmlspecialchars($username) ?>!</h3>
        <p>Bạn có chắc chắn muốn đăng xuất khỏi hệ thống không?</p>

        <form method="POST">
            <button type="submit" name="logout" class="btn btn-logout"><i class="fas fa-sign-out-alt"></i> Đăng xuất</button>
        </form>

        <a href="Dashboard.php" class="btn btn-back"><i class="fas fa-arrow-left"></i> Quay lại Dashboard</a>
    </div>
</body>
</html>
