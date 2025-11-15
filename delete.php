<?php
session_start();
require 'db.php'; // file db.php chuẩn PDO

// Kiểm tra user đã đăng nhập
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// Lấy ID công việc từ URL
$task_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($task_id <= 0){
    die("ID công việc không hợp lệ.");
}

// Lấy thông tin công việc để hiển thị
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id=? AND user_id=?");
$stmt->execute([$task_id, $_SESSION['user_id']]);
$task = $stmt->fetch();

if(!$task){
    die("Không tìm thấy công việc.");
}

// Xử lý xóa khi submit
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id=? AND user_id=?");
    $stmt->execute([$task_id, $_SESSION['user_id']]);
    echo "<script>alert('Công việc đã được xóa thành công!'); window.location.href='list_tasks.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Xóa Công Việc</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background: linear-gradient(135deg, #ff416c, #ff4b2b);
    margin: 0;
}
.container {
    background: #fff;
    padding: 30px 40px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    width: 100%;
    max-width: 450px;
    text-align: center;
}
h2 { color: #ff4b2b; margin-bottom: 20px; }
p { margin-bottom: 25px; }
.delete-btn, .cancel-btn {
    padding: 12px 20px;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    cursor: pointer;
    margin: 5px;
}
.delete-btn {
    background-color: #ff4b2b;
    color: #fff;
    font-weight: bold;
}
.delete-btn:hover {
    background-color: #ff416c;
}
.cancel-btn {
    background-color: #ccc;
    text-decoration: none;
    display: inline-block;
    line-height: normal;
}
.cancel-btn:hover { background-color: #999; }
</style>
</head>
<body>
<div class="container">
<h2>Xóa Công Việc</h2>
<p>Bạn có chắc chắn muốn xóa công việc này?</p>
<p><strong><?= htmlspecialchars($task['title']) ?></strong></p>
<form method="POST">
    <button type="submit" class="delete-btn">Xóa</button>
    <a href="list_tasks.php" class="cancel-btn">Hủy</a>
</form>
</div>
</body>
</html>
