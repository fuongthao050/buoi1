<?php
function h($s) {
    return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];
    $first_name = trim($_POST["first_name"] ?? '');
    $last_name  = trim($_POST["last_name"] ?? '');
    $email      = trim($_POST["email"] ?? '');
    $invoice_id = trim($_POST["invoice_id"] ?? '');
    $pay_for    = $_POST["pay_for"] ?? [];
    $info       = trim($_POST["info"] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ!";
    }
    if (empty($invoice_id)) {
        $errors[] = "Vui lòng nhập Invoice ID!";
    }

    if (isset($_FILES["receipt"]) && $_FILES["receipt"]["error"] == 0) {
        $allowed = ["jpg" => "image/jpeg", "jpeg" => "image/jpeg", "png" => "image/png", "gif" => "image/gif"];
        $filename = $_FILES["receipt"]["name"];
        $filesize = $_FILES["receipt"]["size"];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!array_key_exists($ext, $allowed)) {
            $errors[] = "Chỉ cho phép upload file JPG, JPEG, PNG, GIF.";
        }
        if ($filesize > 1 * 1024 * 1024) {
            $errors[] = "File phải nhỏ hơn 1MB.";
        }

        if (empty($errors)) {
            if (!is_dir("uploads")) mkdir("uploads");
            $newname = "uploads/" . uniqid() . "." . $ext;
            move_uploaded_file($_FILES["receipt"]["tmp_name"], $newname);
        }
    } else {
        $errors[] = "Vui lòng upload ảnh biên lai!";
    }

    if (empty($errors)) {
        echo "<h2 style='font-family:Arial'>Thông tin bạn đã nhập:</h2>";
        echo "Họ tên: " . h($first_name) . " " . h($last_name) . "<br>";
        echo "Email: " . h($email) . "<br>";
        echo "Invoice ID: " . h($invoice_id) . "<br>";
        echo "Pay For: " . implode(", ", array_map("h", $pay_for)) . "<br>";
        echo "Thông tin thêm: " . nl2br(h($info)) . "<br>";
        echo "Ảnh biên lai:<br><img src='" . h($newname) . "' width='250'>";
        echo "<br><br><a href='form.php' style='display:inline-block;padding:6px 12px;background:#0d6efd;color:white;border-radius:5px;font-size:13px;text-decoration:none;'>⬅ Quay lại form</a>";
        exit;
    } else {
        foreach ($errors as $e) {
            echo "<p style='color:red'>" . h($e) . "</p>";
        }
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
    .form-group {
        display: flex;
        flex-direction: column;
    }
    label {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 6px;
        color: #333;
    }
    input[type="text"],
    input[type="email"],
    input[type="file"],
    textarea {
        padding: 10px;
        font-size: 14px;
        border: 1px solid #ccc;
        border-radius: 6px;
        outline: none;
        transition: border 0.2s;
    }
    input:focus, textarea:focus {
        border-color: #007bff;
    }
    .checkbox-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px 20px;
        margin-bottom: 20px;
    }
    .checkbox-group label {
        display: flex;
        align-items: center;
        font-weight: normal;
        font-size: 14px;
        color: #444;
    }
    .checkbox-group input {
        margin-right: 8px;
    }
    textarea {
        resize: vertical;
        min-height: 80px;
    }
    button {
        display: block;
        width: 100%;
        padding: 12px;
        background: #000;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 15px;
        cursor: pointer;
        font-weight: 600;
        margin-bottom: 10px;
    }
    button:hover {
        background: #333;
    }
    .back-btn {
        display: inline-block;
        font-size: 13px;
        color: white;
        background: #0d6efd;
        padding: 6px 12px;
        border-radius: 5px;
        text-decoration: none;
        text-align: center;
    }
    .back-btn:hover {
        background: #0b5ed7;
    }
</style>
</head>
<body>

<div class="form-container">
    <h2>Payment Receipt Upload Form</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" required>
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="example@example.com" required>
            </div>
            <div class="form-group">
                <label>Invoice ID</label>
                <input type="text" name="invoice_id" required>
            </div>
        </div>

        <label>Pay For</label>
        <div class="checkbox-group">
            <label><input type="checkbox" name="pay_for[]" value="15K Category"> 15K Category</label>
            <label><input type="checkbox" name="pay_for[]" value="35K Category"> 35K Category</label>
            <label><input type="checkbox" name="pay_for[]" value="55K Category"> 55K Category</label>
            <label><input type="checkbox" name="pay_for[]" value="75K Category"> 75K Category</label>
            <label><input type="checkbox" name="pay_for[]" value="116K Category"> 116K Category</label>
            <label><input type="checkbox" name="pay_for[]" value="Shuttle One Way"> Shuttle One Way</label>
            <label><input type="checkbox" name="pay_for[]" value="Shuttle Two Ways"> Shuttle Two Ways</label>
            <label><input type="checkbox" name="pay_for[]" value="Training Cap Merchandise"> Training Cap Merchandise</label>
            <label><input type="checkbox" name="pay_for[]" value="Compressport T-Shirt Merchandise"> Compressport T-Shirt Merchandise</label>
            <label><input type="checkbox" name="pay_for[]" value="Buf Merchandise"> Buf Merchandise</label>
            <label><input type="checkbox" name="pay_for[]" value="Other"> Other</label>
        </div>

        <div class="form-group">
            <label>Please upload your payment receipt.</label>
            <input type="file" name="receipt" accept="image/*" required>
        </div>

        <div class="form-group">
            <label>Additional Information</label>
            <textarea name="info" placeholder="Type here..."></textarea>
        </div>

        <button type="submit">Submit</button>
        <div style="text-align: center; margin-top: 15px;">
    <a href="tuan2.php" 
       style="display: inline-block; 
              padding: 6px 12px; 
              background-color: #f0f0f0; 
              color: black; 
              font-family: 'Arial', serif;
              text-decoration: none; 
              border: 1px solid #ccc; 
              border-radius: 6px;">
        ⬅ Quay lại trang
    </a>
</div>


</body>
</html>
