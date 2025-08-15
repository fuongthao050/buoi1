<?php
// Tính tổng
function tinhTong($a, $b) {
    return $a + $b;
}

// Tính hiệu
function tinhHieu($a, $b) {
    return $a - $b;
}

// Tính tích
function tinhTich($a, $b) {
    return $a * $b;
}

// Tính thương
function tinhThuong($a, $b) {
    if ($b == 0) return "Không thể chia cho 0!";
    return $a / $b;
}
