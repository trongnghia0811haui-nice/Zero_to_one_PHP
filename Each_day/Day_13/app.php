<?php
// 1
function yearCheck(mixed $x) :string{ 
    if (!is_int($x)||$x<=0) {
        return "Nhập lại số năm.";
    }
    return (($x%100!==0&&$x%4===0)||$x%400===0)?"Năm $x là năm nhuận.":"Năm $x không phải năm nhuận";
}

function tienBthang(int $x):int|string{
    $Bac1=2800;
    $Bac2=3500;
    $Bac3=4200;

    if($x<0){
        return "Số điện không hợp lệ";
    }
    switch (true){
        case $x<=50:
            $tien= $x*$Bac1;
            break;
        case $x<=100:
            $tien= 50*$Bac1 + ($x-50)*$Bac2;
            break;
        default:
            $tien= 50*($Bac1 + $Bac2)+($x-100)*$Bac3;
            break;
    }
    return "Tiền điện là: $tien VNĐ";
}

echo tienBthang(100), "\n";
echo yearCheck("a\n");

// 2

function fibonacci(int $n):string{
    if ($n<=0) return [];

    $results=[];
    $a=0;
    $b=1;
    for($i=0;$i<=$n;$i++){
        $results[]=$a;
        $next=$a+$b;
        $a=$b;
        $b=$next;

    }
    return "\n$n số Fibonacci đầu tiên: ".implode(", ", $results)."\n";
}


function soNgto(){
    $x=1;
    $results=[];
     while ($x <= 100) {
        if ($x < 2) {
            $x++;
            continue;
        }

        $isPrime = true;
        for ($i = 2; $i * $i <= $x; $i++) {
            if ($x % $i === 0) {
                $isPrime = false;
                break;
            }
        }

        if ($isPrime) {
            $results[] = $x;
        }

        $x++;
    }
    echo implode(", ",$results).PHP_EOL;
}


print_r(fibonacci(10));
soNgto();

// 3

function foreach_do(array $soNg){
    $max=$soNg[0];
    $min=$soNg[0];
    $tong=0;
    $countChan=0;
    $countLe=0;

    foreach($soNg as $so){
        $tong+=$so;
        if($so%2===0){
                $countChan++;
            } else{
                $countLe++;
        }
        if($so>$max){
            $max=$so;
        } else if($so<$min){
            $min=$so;
        }
    }
    echo "\nSố lớn nhất của chuỗi là: $max \n","Số nhỏ nhất của chuỗi là: $min \n"."Tổng các số trong chuỗi là: $tong \n"
    ."Có $countChan số chẵn trong chuỗi.\n"."Có $countLe số lẻ trong chuỗi.";
}

foreach_do([1,2,3,4,5,43,3,22,1,0]);