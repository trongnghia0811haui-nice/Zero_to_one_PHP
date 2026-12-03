<?php
$luongCb = is_string($_POST['luongCb'] ?? null) ? trim($_POST['luongCb']) : '';
$ngayLam = is_string($_POST['ngayLam'] ?? null) ? trim($_POST['ngayLam']) : '';
$phuCap  = is_string($_POST['phuCap'] ?? null)  ? trim($_POST['phuCap'])  : '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (is_numeric($luongCb) && is_numeric($ngayLam) && is_numeric($phuCap)) {
        $LUONG = (((float)$luongCb / 26) * (float)$ngayLam + (float)$phuCap) * (1 - 0.105);
        echo 'Thực lĩnh: ' . number_format($LUONG, 0, ',', '.') . ' VNĐ';
    } else {
        echo 'Vui lòng nhập đầy đủ số hợp lệ cho cả 3 ô.';
    }
}
$x=9;
$y=8;
$z=8.5;
$diemTb=($x*2+$y*2+$z)/5;
echo '<br>';
var_dump($diemTb);
?>