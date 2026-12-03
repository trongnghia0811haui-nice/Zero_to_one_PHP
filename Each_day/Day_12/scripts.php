<?php
//1
$luongCb=3000000;
$ngayLam=30;
$phuCap=100000;

$netSalary=(($luongCb/26)*$ngayLam+$phuCap)*(1-0.105);
echo "Với lương cơ bản: $luongCb"."VNĐ và $ngayLam"." ngày làm việc, phụ cấp: $phuCap"."VNĐ.\n";
echo "Số tiền lương được nhận thực tế: ".number_format($netSalary,"0",",",".")."VNĐ\n";

//2
$x=10;
$y=9;
$z=5.5;

$TB=($x*2+$y*2+$z)/5;
var_dump($TB);

//3
 echo (is_int($luongCb??null))? "Nhập đúng":"Nhập lại" ; 
 /*Hàm is_int kiểm tra kết quả 
 của biểu thức "$luongCb??null": biểu thức này chỉ lấy null 
 khi $luongCb không tồn tại hoặc $luongCb=null;
 => trả is_int(1000000)=>true=>Nhập đúng
 */
