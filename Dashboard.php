<?php
session_start();
require 'DB.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: Login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Lấy danh sách công việc
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Bảng công việc</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Xin chào, <?= htmlspecialchars($_SESSION['username']) ?></h2>
    <a href="Logout.php" class="btn btn-danger">Đăng xuất</a>
  </div>

  <div class="card shadow">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h4 class="mb-0">Danh sách công việc</h4>
      <a href="AddTask.php" class="btn btn-primary btn-sm">+ Thêm công việc</a>
    </div>

    <div class="card-body">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Tiêu đề</th>
            <th>Ngày hết hạn</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
          </tr>
        </thead>

        <tbody>
        <?php foreach ($tasks as $t): ?>
          <tr>
            <td><?= htmlspecialchars($t['title']) ?></td>
            <td><?= $t['due_date'] ?: '-' ?></td>

            <td>
              <span class="badge bg-
                <?= $t['status'] == 'completed' ? 'success' : 
                  ($t['status'] == 'in_progress' ? 'warning text-dark' : 'secondary') ?>">
                <?= $t['status'] ?>
              </span>
            </td>

            <td>
              <a href="EditTask.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-info">Sửa</a>
              <a onclick="return confirm('Xóa công việc này?')"
                 href="DeleteTask.php?id=<?= $t['id'] ?>"
                 class="btn btn-sm btn-outline-danger">
                 Xóa
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>

      </table>
    </div>
  </div>
</div>

</body>
</html>
