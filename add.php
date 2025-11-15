<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Công Việc Mới</title>

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <style>
        /* Reset cơ bản */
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
            color: #333;
            flex-direction: column;
        }

        .task-form-container {
            background-color: rgba(255, 255, 255, 0.7);
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px;
            backdrop-filter: blur(14px);
        }

        .task-form-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #ff66b2;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border-radius: 10px;
            border: 1px solid #f0b3d1;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #ff66b2;
            box-shadow: 0 0 5px rgba(255, 102, 178, 0.5);
            outline: none;
        }

        .form-group textarea {
            resize: none;
            min-height: 80px;
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            background-color: #ff66b2;
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 18px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .submit-btn:hover {
            background-color: #ff3385;
        }

        @media(max-width: 500px){
            .task-form-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="task-form-container">
        <h2>Thêm Công Việc Mới</h2>
        <form id="taskForm">
            <div class="form-group">
                <label for="title">Tiêu đề <span style="color:red;">*</span></label>
                <input type="text" id="title" name="title" placeholder="Nhập tiêu đề công việc" required>
            </div>
            <div class="form-group">
                <label for="description">Mô tả</label>
                <textarea id="description" name="description" placeholder="Nhập mô tả (tùy chọn)"></textarea>
            </div>
            <div class="form-group">
                <label for="dueDate">Ngày hết hạn</label>
                <input type="date" id="dueDate" name="dueDate">
            </div>
            <button type="submit" class="submit-btn">Thêm Công Việc</button>
        </form>
    </div>

    <script>
        const taskForm = document.getElementById('taskForm');

        taskForm.addEventListener('submit', function(e){
            e.preventDefault();

            const title = document.getElementById('title').value.trim();
            const description = document.getElementById('description').value.trim();
            const dueDate = document.getElementById('dueDate').value;

            if(title === '') {
                alert('Vui lòng nhập tiêu đề công việc!');
                return;
            }

            // Dữ liệu công việc mới
            const newTask = {
                title,
                description,
                dueDate
            };

            console.log('Công việc mới:', newTask);
            alert('Công việc đã được thêm thành công!');

            // Reset form
            taskForm.reset();
        });
    </script>
</body>
</html>
