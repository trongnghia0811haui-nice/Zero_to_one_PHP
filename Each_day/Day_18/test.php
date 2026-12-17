<?php

abstract class NhanVien{
    public function diLam(){
        echo 'Đã đi làm.';
    }

    abstract function viecLam();
}

class kySu extends NhanVien{
    public function viecLam(){
        echo 'IT';
    }
}


// $kysu=new kySu();
// $kysu->viecLam();
// $kysu->diLam();

//interface

interface ThanhToan{
    public function chuyenTien($sotien);
    public function nguoiChuyen($ten);
}

class BIDV implements ThanhToan{
    public function chuyenTien($sotien){
        echo "Đã chuyển thành công ". $sotien . " vào BIDV. \n";
    }
    public function nguoiChuyen($ten){
        echo $ten . " đã chuyển tiền. \n";
    }
}

class MBBANK implements ThanhToan{
    public function chuyenTien($sotien){
        echo "Đã chuyển thành công ". $sotien . " vào MBBANK. \n";
    }
    public function nguoiChuyen($ten){
        echo $ten . " đã chuyển tiền. \n";
    }
}

$people1=new BIDV();
$people1->chuyenTien('1000000');
$people1->nguoiChuyen('Nghĩa');

$people1=new MBBANK();
$people1->chuyenTien('1000');
$people1->nguoiChuyen('Nghĩa');