<?php
session_start();

function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

// Giá trị mặc định để giữ lại dữ liệu sau submit
$first_name = $_POST["first_name"] ?? '';
$last_name  = $_POST["last_name"]  ?? '';
$email      = $_POST["email"]      ?? '';
$invoice_id = $_POST["invoice_id"] ?? '';
$info       = $_POST["info"]       ?? '';
$pay_for    = $_POST["pay_for"]    ?? [];

$errors = [];
$uploaded_path = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Validate cơ bản
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email không hợp lệ!";
    if ($invoice_id === '') $errors[] = "Vui lòng nhập Invoice ID!";

    // Validate + upload file
    if (isset($_FILES["receipt"]) && $_FILES["receipt"]["error"] === 0) {
        $allowed_exts  = ["jpg","jpeg","png","gif"];
        $allowed_mimes = ["image/jpeg","image/png","image/gif"];
        $ext = strtolower(pathinfo($_FILES["receipt"]["name"], PATHINFO_EXTENSION));
        $mime= $_FILES["receipt"]["type"];
        $size= $_FILES["receipt"]["size"];

        if (!in_array($ext, $allowed_exts) || !in_array($mime, $allowed_mimes)) {
            $errors[] = "Chỉ cho phép file JPG, JPEG, PNG, GIF.";
        }
        if ($size > 1024*1024) {
            $errors[] = "File phải nhỏ hơn hoặc bằng 1MB.";
        }

        if (!$errors) {
            $dir = __DIR__ . "/uploads";
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $uploaded_path = "uploads/".uniqid("receipt_", true).".".$ext;
            move_uploaded_file($_FILES["receipt"]["tmp_name"], __DIR__."/".$uploaded_path);
        }
    } else {
        $errors[] = "Vui lòng upload ảnh biên lai!";
    }

    // Lưu session + cookie và reset form nếu OK
    if (!$errors) {
        $_SESSION["form_data"] = [
            "first_name"=>$first_name,
            "last_name" =>$last_name,
            "email"     =>$email,
            "invoice_id"=>$invoice_id,
            "pay_for"   =>$pay_for,
            "info"      =>$info,
            "receipt"   =>$uploaded_path
        ];
        setcookie("user_email", $email, time()+86400*30, "/");

        // Tránh resubmit form khi refresh
        header("Location: ".$_SERVER["PHP_SELF"]);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Payment Receipt Upload Form</title>
<style>
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background: #f3f5f7;
        margin: 0;
        padding: 30px;
    }
    .form-container {
        max-width: 700px;
        margin: auto;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        margin-bottom: 25px;
        font-size: 22px;
        color: #333;
    }
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    .form-group { display: flex; flex-direction: column; }
    label { font-size: 14px; font-weight: 600; margin-bottom: 6px; color: #333; }
    input[type="text"], input[type="email"], input[type="file"], textarea {
        padding: 10px; font-size: 14px; border: 1px solid #ccc; border-radius: 6px; outline: none; transition: border .2s;
    }
    input:focus, textarea:focus { border-color: #007bff; }
    .checkbox-group {
        display: grid; grid-template-columns: 1fr 1fr; gap: 8px 20px; margin-bottom: 20px;
    }
    .checkbox-group label { display: flex; align-items: center; font-weight: normal; font-size: 14px; color: #444; }
    .checkbox-group input { margin-right: 8px; }
    textarea { resize: vertical; min-height: 80px; }
    button {
        display: block; width: 100%; padding: 12px; background: #000; color: #fff; border: none; border-radius: 6px;
        font-size: 15px; cursor: pointer; font-weight: 600; margin-bottom: 10px;
    }
    button:hover { background: #333; }
    .back-wrap { text-align:center; margin-top: 15px; }
    .back-wrap a {
        display:inline-block; padding:6px 12px; background-color:#f0f0f0; color:black; text-decoration:none;
        border:1px solid #ccc; border-radius:6px; font-size:13px;
    }
    .back-wrap a:hover { background:#e4e4e4; }
    .errors { margin-bottom:15px; padding:12px; border:1px solid #f5c2c7; background:#f8d7da; color:#842029; border-radius:8px; }
    .result {
        margin-top: 25px; padding: 20px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 8px;
    }
    .thumb { max-width: 260px; border-radius: 8px; display:block; margin-top:8px; }
</style>
</head>
<body>

<div class="form-container">
    <h2>Payment Receipt Upload Form</h2>

    <?php if ($errors): ?>
        <div class="errors">
            <?php foreach ($errors as $e): ?>
                <div>• <?=h($e)?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" value="<?=h($first_name)?>" required>
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" value="<?=h($last_name)?>" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?=h($email)?>" placeholder="example@example.com" required>
            </div>
            <div class="form-group">
                <label>Invoice ID</label>
                <input type="text" name="invoice_id" value="<?=h($invoice_id)?>" required>
            </div>
        </div>

        <label>Pay For</label>
        <div class="checkbox-group">
            <?php
            $opts = ["15K Category","35K Category","55K Category","75K Category","116K Category",
                     "Shuttle One Way","Shuttle Two Ways","Training Cap Merchandise",
                     "Compressport T-Shirt Merchandise","Buf Merchandise","Other"];
            foreach ($opts as $opt):
                $checked = in_array($opt, $pay_for) ? 'checked' : '';
            ?>
                <label><input type="checkbox" name="pay_for[]" value="<?=$opt?>" <?=$checked?>> <?=$opt?></label>
            <?php endforeach; ?>
        </div>

        <div class="form-group">
            <label>Please upload your payment receipt.</label>
            <input type="file" name="receipt" accept="image/*" required>
        </div>

        <div class="form-group">
            <label>Additional Information</label>
            <textarea name="info" placeholder="Type here..."><?=h($info)?></textarea>
        </div>

        <button type="submit">Submit</button>

        <div class="back-wrap">
            <a href="tuan2.php">⬅ Quay lại trang</a>
        </div>
    </form>

    <?php if (!empty($_SESSION["form_data"])): 
        $d = $_SESSION["form_data"]; ?>
        <div class="result">
            <h3>Thông tin bạn đã nhập</h3>
            <p><b>Họ tên:</b> <?=h($d["first_name"].' '.$d["last_name"])?></p>
            <p><b>Email:</b> <?=h($d["email"])?> (Cookie: <?=h($_COOKIE["user_email"] ?? "Chưa có")?>)</p>
            <p><b>Invoice ID:</b> <?=h($d["invoice_id"])?></p>
            <p><b>Pay For:</b> <?=implode(", ", array_map('h', $d["pay_for"]))?></p>
            <p><b>Thông tin thêm:</b> <?=nl2br(h($d["info"]))?></p>
            <?php if (!empty($d["receipt"])): ?>
                <p><b>Ảnh biên lai:</b><br>
                   <img src="<?=h($d["receipt"])?>" alt="Receipt" class="thumb">
                </p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
