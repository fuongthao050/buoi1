<?php
function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

// Lấy dữ liệu GET
$get_data = [
    'ten_sach' => $_GET['ten_sach'] ?? '',
    'tac_gia'  => $_GET['tac_gia'] ?? '',
    'nxb'      => $_GET['nxb'] ?? '',
    'nam_xb'   => $_GET['nam_xb'] ?? ''
];

// Lấy dữ liệu POST
$post_data = [
    'ten_sach' => $_POST['ten_sach'] ?? '',
    'tac_gia'  => $_POST['tac_gia'] ?? '',
    'nxb'      => $_POST['nxb'] ?? '',
    'nam_xb'   => $_POST['nam_xb'] ?? ''
];

// Kiểm tra có nhập dữ liệu chưa
$submitted_get  = array_filter($get_data);
$submitted_post = array_filter($post_data);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Form GET & POST - Thông tin sách</title>
  <style>
    body{font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto; line-height:1.6}
    h2{color: darkgreen;}
    form{margin-bottom:20px; border:1px solid #ddd; padding:20px; border-radius:10px;}
    label{display:block; margin:8px 0 4px}
    input[type=text], input[type=number]{width:100%; padding:8px; box-sizing:border-box}
    button{padding:10px 16px; border:none; border-radius:8px; margin-top:12px; cursor:pointer; background:#4CAF50; color:white}
    .result{margin-top:20px; background:#f7fff7; border:1px solid #cfe9cf; padding:16px; border-radius:8px}
  </style>
</head>
<div style="margin-top: 15px; text-align: center;">
  <a href="index.php" 
     style="display:inline-block; padding:8px 14px; background:#4CAF50; color:white; 
            text-decoration:none; border-radius:8px; font-size:14px;">
    ⬅ Quay lại trang chủ
  </a>
</div>

<body>
  <h2>Form GET và POST - Thông tin sách</h2>

  <!-- Form GET -->
  <form method="get" action="">
    <h3>Nhập bằng GET</h3>
    <label for="ten_sach_get">Tên sách</label>
    <input id="ten_sach_get" type="text" name="ten_sach" value="<?=h($get_data['ten_sach'])?>">

    <label for="tac_gia_get">Tác giả</label>
    <input id="tac_gia_get" type="text" name="tac_gia" value="<?=h($get_data['tac_gia'])?>">

    <label for="nxb_get">Nhà xuất bản</label>
    <input id="nxb_get" type="text" name="nxb" value="<?=h($get_data['nxb'])?>">

    <label for="nam_xb_get">Năm xuất bản</label>
    <input id="nam_xb_get" type="number" name="nam_xb" value="<?=h($get_data['nam_xb'])?>">

    <button type="submit">Gửi bằng GET</button>
  </form>

  <!-- Form POST -->
  <form method="post" action="">
    <h3>Nhập bằng POST</h3>
    <label for="ten_sach_post">Tên sách</label>
    <input id="ten_sach_post" type="text" name="ten_sach">

    <label for="tac_gia_post">Tác giả</label>
    <input id="tac_gia_post" type="text" name="tac_gia">

    <label for="nxb_post">Nhà xuất bản</label>
    <input id="nxb_post" type="text" name="nxb">

    <label for="nam_xb_post">Năm xuất bản</label>
    <input id="nam_xb_post" type="number" name="nam_xb">

    <button type="submit">Gửi bằng POST</button>
  </form>

  <?php if ($submitted_get || $submitted_post): ?>
    <div class="result">
      <h3>Kết quả dữ liệu nhận được</h3>

      <?php if ($submitted_get): ?>
        <h4>Dữ liệu từ GET</h4>
        <p><b>Tên sách:</b> <?=h($get_data['ten_sach'])?></p>
        <p><b>Tác giả:</b> <?=h($get_data['tac_gia'])?></p>
        <p><b>Nhà xuất bản:</b> <?=h($get_data['nxb'])?></p>
        <p><b>Năm xuất bản:</b> <?=h($get_data['nam_xb'])?></p>
      <?php endif; ?>

      <?php if ($submitted_post): ?>
        <h4>Dữ liệu từ POST</h4>
        <p><b>Tên sách:</b> <?=h($post_data['ten_sach'])?></p>
        <p><b>Tác giả:</b> <?=h($post_data['tac_gia'])?></p>
        <p><b>Nhà xuất bản:</b> <?=h($post_data['nxb'])?></p>
        <p><b>Năm xuất bản:</b> <?=h($post_data['nam_xb'])?></p>
      <?php endif; ?>
    </div>
  <?php endif; ?>


</body>
</html>
