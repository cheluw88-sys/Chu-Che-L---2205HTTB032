<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh Sửa Công Việc</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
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
            background: linear-gradient(135deg, #ff66b2, #ff99cc);
            padding: 20px;
        }

        .edit-form-container {
            width: 100%;
            max-width: 500px;
            padding: 35px 40px;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            backdrop-filter: blur(15px);
            animation: fadeIn 0.5s ease;
        }

        h2 {
            text-align: center;
            font-weight: 600;
            color: #ff1a8c;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
        }

        .input-field {
            width: 100%;
            padding: 12px 15px;
            border-radius: 12px;
            border: 1.7px solid #f3b4d1;
            font-size: 15px;
            transition: 0.25s;
            background: #fff;
        }

        .input-field:focus {
            border-color: #ff66b2;
            box-shadow: 0 0 0 4px rgba(255, 102, 178, 0.25);
            outline: none;
        }

        textarea {
            resize: none;
            min-height: 90px;
        }

        .submit-btn {
            width: 100%;
            background: linear-gradient(135deg, #ff4da6, #ff1a8c);
            color: white;
            padding: 14px;
            border-radius: 12px;
            font-size: 17px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .submit-btn:hover {
            background: linear-gradient(135deg, #ff1a8c, #ff4da6);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(255, 80, 160, 0.35);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 480px) {
            .edit-form-container {
                padding: 25px;
            }
        }
    </style>
</head>
<body>

    <div class="edit-form-container">
        <h2>Chỉnh Sửa Công Việc</h2>

        <form id="editTaskForm">
            <div class="form-group">
                <label>Tiêu đề <span style="color:red">*</span></label>
                <input type="text" id="title" class="input-field" required>
            </div>

            <div class="form-group">
                <label>Mô tả</label>
                <textarea id="description" class="input-field"></textarea>
            </div>

            <div class="form-group">
                <label>Ngày hết hạn</label>
                <input type="date" id="dueDate" class="input-field">
            </div>

            <div class="form-group">
                <label>Trạng thái</label>
                <select id="status" class="input-field">
                    <option value="Chưa hoàn thành">Chưa hoàn thành</option>
                    <option value="Hoàn thành">Hoàn thành</option>
                </select>
            </div>

            <button type="submit" class="submit-btn">Lưu Thay Đổi</button>
        </form>
    </div>

    <script>
        // Ví dụ dữ liệu từ DB
        const currentTask = {
            title: "Làm báo cáo cuối tuần",
            description: "Hoàn thành báo cáo tình hình công việc tuần.",
            dueDate: "2025-11-20",
            status: "Chưa hoàn thành"
        };

        // Load vào form
        document.getElementById("title").value = currentTask.title;
        document.getElementById("description").value = currentTask.description;
        document.getElementById("dueDate").value = currentTask.dueDate;
        document.getElementById("status").value = currentTask.status;

        // Submit chỉnh sửa
        document.getElementById("editTaskForm").addEventListener("submit", (e) => {
            e.preventDefault();

            const updatedTask = {
                title: document.getElementById("title").value.trim(),
                description: document.getElementById("description").value.trim(),
                dueDate: document.getElementById("dueDate").value,
                status: document.getElementById("status").value
            };

            if (updatedTask.title === "") {
                alert("Tiêu đề không được để trống!");
                return;
            }

            console.log("Dữ liệu sau chỉnh sửa:", updatedTask);
            alert("Công việc đã được cập nhật thành công!");

            // Gửi updatedTask lên server nếu cần
        });
    </script>

</body>
</html>
