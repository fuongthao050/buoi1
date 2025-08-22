<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nộp Bài Tập - Môn Lập Trình Web</title>
    <style>
        body {
            font-family: "DejaVu Serif", serif;
            background-color: #ffe6f0;
            text-align: center;
            margin: 0;
            padding: 0;
        }

        h1 {
            color: #ff4da6;
            font-size: 40px;
            text-shadow: 2px 2px 5px #ff99cc;
            margin-top: 30px;
        }

        .table-container {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        table {
            background-color: #fff0f5;
            border: 2px solid #ff99cc;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(255, 105, 180, 0.3);
            min-width: 220px;
            cursor: pointer;
            transition: transform 0.2s;
        }

        table:hover {
            transform: scale(1.05);
        }

        th {
            padding: 20px;
            font-size: 22px;
            color: #ff4da6;
        }

        /* Hiệu ứng nhấp nháy hồng đậm */
        @keyframes flash {
            0%, 100% { background-color: #fff0f5; }
            50% { background-color: #ff4da6; color: white; }
        }

        .flash-effect {
            animation: flash 0.3s ease-in-out 2;
        }

        /* Nút quay lại */
        .back-btn {
            display: inline-block;
            margin-top: 50px;
            padding: 12px 20px;
            background-color: #ff4da6;
            color: white;
            border-radius: 25px;
            text-decoration: none;
            font-size: 18px;
            box-shadow: 0 0 8px #ff99cc, 0 0 15px #ff4da6;
            cursor: pointer;
            transition: transform 0.2s;
            animation: sparkle 1.5s infinite alternate;
        }

        .back-btn:hover {
            transform: scale(1.08);
        }

        /* Lấp lánh liên tục */
        @keyframes sparkle {
            0% { box-shadow: 0 0 5px #ff99cc, 0 0 10px #ff4da6; }
            50% { box-shadow: 0 0 15px #ff4da6, 0 0 30px #ff99cc; }
            100% { box-shadow: 0 0 5px #ff99cc, 0 0 10px #ff4da6; }
        }
    </style>
</head>
<body>
    <h1>Nộp Bài Tập - PHP NÂNG CAO</h1>

    <div class="table-container">
        <table onclick="flashAndOpen(this, 'get_post.php')">
            <tr><th>Bài tập trên lớp</th></tr>
        </table>

        <table onclick="flashAndOpen(this, 'bai1buoi2.php')">
            <tr><th>Bài 1</th></tr>
        </table>

        <table onclick="flashAndOpen(this, 'bai2buoi2.php')">
            <tr><th>Bài 2</th></tr>
        </table>
    </div>

    <!-- Nút quay lại -->
    <a href="index.php" class="back-btn">⬅ Quay lại trang chủ</a>

    <script>
    function flashAndOpen(element, url) {
        element.classList.add("flash-effect");
        setTimeout(() => {
            element.classList.remove("flash-effect");
            window.location.href = url;
        }, 650);
    }
    </script>
</body>
</html>
