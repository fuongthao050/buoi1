<?php
// Tạo mảng dữ liệu 100 sách
$books = [];
for ($i = 1; $i <= 100; $i++) {
    $books[] = [
        'ten' => "Tensach$i",
        'noidung' => "Noidung$i"
    ];
}

// Số dòng mỗi trang
$rowsPerPage = 10;

// Xác định trang hiện tại (mặc định là 1)
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// Tính vị trí bắt đầu lấy dữ liệu
$start = ($page - 1) * $rowsPerPage;

// Cắt mảng dữ liệu theo trang
$currentBooks = array_slice($books, $start, $rowsPerPage);

// Tính tổng số trang
$totalPages = ceil(count($books) / $rowsPerPage);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Danh sách sách</title>
    <style>
        table {
            border-collapse: collapse;
            width: 60%;
            margin: auto;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        .pagination {
            text-align: center;
            margin-top: 20px;
        }
        .pagination a {
            padding: 5px 10px;
            border: 1px solid #333;
            text-decoration: none;
            margin: 0 2px;
        }
        .pagination a.active {
            background-color: #333;
            color: white;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">Danh sách sách</h2>
<table>
    <tr>
        <th>STT</th>
        <th>Tên sách</th>
        <th>Nội dung sách</th>
    </tr>
    <?php
    foreach ($currentBooks as $index => $book) {
        echo "<tr>";
        echo "<td>" . ($start + $index + 1) . "</td>";
        echo "<td>{$book['ten']}</td>";
        echo "<td>{$book['noidung']}</td>";
        echo "</tr>";
    }
    ?>
</table>

<div class="pagination">
    <?php
    for ($i = 1; $i <= $totalPages; $i++) {
        if ($i == $page) {
            echo "<a class='active' href='?page=$i'>$i</a>";
        } else {
            echo "<a href='?page=$i'>$i</a>";
        }
    }
    ?>
</div>

</body>
</html>
