

<?php
require 'tinh.php'; // Gọi file chứa các hàm

$ketqua = "";
$tenPhepTinh = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pheptinh = $_POST['pheptinh'];
    $a = (float)$_POST['so1'];
    $b = (float)$_POST['so2'];

    switch ($pheptinh) {
        case 'cong':
            $tenPhepTinh = "Cộng";
            $ketqua = tinhTong($a, $b);
            break;
        case 'tru':
            $tenPhepTinh = "Trừ";
            $ketqua = tinhHieu($a, $b);
            break;
        case 'nhan':
            $tenPhepTinh = "Nhân";
            $ketqua = tinhTich($a, $b);
            break;
        case 'chia':
            $tenPhepTinh = "Chia";
            $ketqua = tinhThuong($a, $b);
            break;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Phép tính</title>
</head>
<body style="text-align:center; font-family:Arial;">
    <h2 style="color:blue;">PHÉP TÍNH TRÊN HAI SỐ</h2>

    <form method="post">
        <b>Chọn phép tính:</b>
        <input type="radio" name="pheptinh" value="cong" required> Cộng
        <input type="radio" name="pheptinh" value="tru"> Trừ
        <input type="radio" name="pheptinh" value="nhan"> Nhân
        <input type="radio" name="pheptinh" value="chia"> Chia
        <br><br>
        <b>Số thứ nhất:</b>
        <input type="number" name="so1" required>
        <br><br>
        <b>Số thứ hai:</b>
        <input type="number" name="so2" required>
        <br><br>
        <input type="submit" value="Tính">
    </form>

    <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <h3>Kết quả:</h3>
        <p><b>Phép tính:</b> <?= $tenPhepTinh ?></p>
        <p><b>Số 1:</b> <?= $a ?> 
        <p><b>Số 2:</b> <?= $b ?> 
        <p><b>Kết quả:</b> <?= $ketqua ?></p>
    <?php endif; ?>
</body>
</html>
