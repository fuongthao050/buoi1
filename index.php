<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Học phần Lập trình Web</title>
   <link href="https://fonts.googleapis.com/css2?family=DejaVuSerif:wght@400;600&display=swap" rel="stylesheet">

  <style>
  body {
    font-family: 'DejaVu Serif', serif;
    background: linear-gradient(135deg, #ffe6f0, #fff5fa, #fff0f5);
    background-size: 300% 300%;
    animation: bgMove 8s infinite alternate;
    margin: 0;
    padding: 0;
    text-align: center;
}



    @keyframes bgMove {
        0% { background-position: 0% 50%; }
        100% { background-position: 100% 50%; }
    }

    h1 {
        font-size: 48px;
        margin-top: 40px;
        color: #ff66a3;
        text-shadow: 2px 2px 5px rgba(255, 182, 193, 0.8);
    }

    p {
        font-size: 30px;
        color: #cc5c8a;
        margin-bottom: 40px;
    }

    .weeks {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
        z-index: 1;
        position: relative;
    }

    .week-box {
        background: rgba(255, 255, 255, 0.85);
        width: 150px;
        height: 150px;
        border-radius: 20px;
        border: 3px solid transparent;
        background-clip: padding-box;
        box-shadow: 0 4px 20px rgba(255, 182, 193, 0.5);
        padding: 10px;
        transition: all 0.4s ease;
        cursor: pointer;
        position: relative;
    }

    .week-box::before {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 20px;
        padding: 3px;
        background: linear-gradient(45deg, #ffcce6, #fff0f5, #ffe6cc);
        -webkit-mask: 
            linear-gradient(#fff 0 0) content-box, 
            linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        pointer-events: none;
    }

    .week-box h3 {
        margin: 0;
        font-size: 22px;
        color: #ff4d94;
    }

    .week-box p {
        font-size: 20px;
        color: #b34766;
    }

    .week-box:hover {
        transform: scale(1.08);
        box-shadow: 0 6px 25px rgba(255, 105, 180, 0.7);
    }

    .week-box.active {
        background: linear-gradient(135deg, #ffb6c1, #ff99cc);
        color: white;
        border-color: #ff80b3;
        box-shadow: 0 0 20px #ff99cc;
    }

    .week-box.active h3,
    .week-box.active p {
        color: white;
    }

    .button {
        display: inline-block;
        margin-top: 40px;
        background-color: #ffccdd;
        padding: 10px 25px;
        border-radius: 25px;
        text-decoration: none;
        color: #fff;
        font-weight: bold;
        box-shadow: 0 4px 10px rgba(255, 105, 180, 0.5);
        transition: background 0.3s, transform 0.2s;
    }

    .button:hover {
        background-color: #ff99bb;
        transform: scale(1.05);
    }

    /* Kim tuyến nhẹ */
    .sparkle {
        position: absolute;
        width: 4px;
        height: 4px;
        background: radial-gradient(circle, #fffacd 0%, transparent 70%);
        border-radius: 50%;
        opacity: 0.8;
        animation: sparkleAnim 6s linear infinite;
    }

    @keyframes sparkleAnim {
        0% { transform: translateY(0) scale(1); opacity: 0.8; }
        100% { transform: translateY(100vh) scale(0.5); opacity: 0; }
    }
</style>
 
</head>
<body>

    <h1>HỌC PHẦN<br>LẬP TRÌNH WEB</h1>
    <p>Học kì 1 - Năm học 2025 - Phạm Phương Thảo</p>

    <div class="weeks">
        <div class="week-box" onclick="toggleActive(this)">
            <h3>Tuần 1</h3>
            <p><a href="btap.php">Bài tập PHP căn bản</a></p>
        </div>
        <div class="week-box" onclick="toggleActive(this)">
            <h3>Tuần 2</h3>
            <p></p>
        </div>
        <div class="week-box" onclick="toggleActive(this)">
            <h3>Tuần 3</h3>
            <p></p>
        </div>
        <div class="week-box" onclick="toggleActive(this)">
            <h3>Tuần 4</h3>
            <p></p>
        </div>
    </div>

    <a href="#" class="button">Trang bài tập mỗi tuần</a>

    <script>
        function toggleActive(element) {
            element.classList.toggle("active");
        }

        // Tạo chấm sáng kim tuyến
        for (let i = 0; i < 40; i++) {
            let sparkle = document.createElement('div');
            sparkle.classList.add('sparkle');
            sparkle.style.left = Math.random() * 100 + 'vw';
            sparkle.style.top = Math.random() * -100 + 'vh';
            sparkle.style.animationDuration = (3 + Math.random() * 5) + 's';
            sparkle.style.opacity = Math.random();
            document.body.appendChild(sparkle);
        }
    </script>

</body>
</html>
