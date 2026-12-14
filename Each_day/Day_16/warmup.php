<?php

// 1
$raw ="   tRan   thI bInH       ";
$result= ucwords(strtolower(preg_replace("/\s+/"," ",trim($raw))));
echo "Họ tên: ".$result."\n";
$array_name=explode(" ",$result);
$firstName=strtolower(array_pop($array_name));

$initial=[];
for($i=0;$i<count($array_name);$i++){
    if($array_name!==[]){
        $initial[]=strtolower(mb_substr($array_name[$i],0,1));
    }
}
$initial=implode("",$initial);
// echo $initial."\n";

$email=$firstName.".".$initial."@company.com";
echo "Email của bạn sẽ là: ".$email."\n";
echo "---------------------------------------\n";

//2
$d = new DateTimeImmutable('2026-12-31');  
$today=new DateTimeImmutable('today');
$join_date= new DateTimeImmutable('2025-1-1');
$diff=$d->diff($today);
$diffY=$today->diff($join_date);
$today->format('d/m/Y');
echo "Thời gian đến deadline: ".$diff->days." ngày.\n";
echo "Năm thâm niên của bạn: ".$diffY->y," năm.\n";
echo "Hôm nay là ngày: ".$today->format("d/m/Y"),"\n";
echo "---------------------------------------\n";

//3
$csv = "NV01,Nguyen An,an@gmail.com,0912345678\n"
     . "NV02,Tran Binh,binh@gmail.com,0987654321\n"
     . "NV03,Le Chi,chi@gmail.com,0909123456\n"
     . "NV04,Pham Dung,dung@gmail.com,0934567890";

$nv=explode("\n",$csv);
foreach($nv as $eachNv){
    $eachMini=explode(",",$eachNv);
    $email=trim($eachMini[2]);
    $number=trim($eachMini[3]);
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        echo "Nhân viên ".$eachMini[1]." có mã nhân viên ".$eachMini[0]." sai thông tin email.\n";
    }
    if(!preg_match('/^(0|\+84)[0-9]{9}$/',$number)){
        echo "Nhân viên ".$eachMini[1]." có mã nhân viên ".$eachMini[0]." sai thông tin số điện thoại.\n";
    } else{
        echo "Thông tin của ".$eachMini[0]." đã hoàn thiện.\n";
    }

}


