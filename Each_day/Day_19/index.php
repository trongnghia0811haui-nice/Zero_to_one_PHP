<?php
require_once __DIR__ . '/Employee.php';
require_once __DIR__ . '/Student.php';

function e(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$employees = [
    new Employee('EMP001', 'Nguyen Van An', 25, 15000000.0),
    new Employee('EMP002', 'Tran Thi Binh', 28, 18500000.0),
    new Employee('EMP003', 'Le Hoang Cuong', 32, 24000000.0),
    new Employee('EMP004', 'Pham Minh Dung', 23, 12500000.0),
    new Employee('EMP005', 'Hoang Thu Ha', 30, 21000000.0),
];

$students = [
    new Student('SV001', 'Nguyen Van An', [8.5, 9.0, 8.0]),     // TB: 8.5 - Giỏi
    new Student('SV002', 'Tran Thi Binh', [7.0, 7.5, 6.5]),     // TB: 7.0 - Khá
    new Student('SV003', 'Le Hoang Cuong', [5.5, 6.0, 5.0]),    // TB: 5.5 - Trung bình
    new Student('SV004', 'Pham Minh Dung', [4.0, 4.5, 3.5]),    // TB: 4.0 - Yếu
    new Student('SV005', 'Hoang Thu Ha', [9.0, 8.5, 9.5]),      // TB: 9.0 - Giỏi
];

$testExceptionMsg = '';
try{
    $failEmployee = new Employee('EMP006',"Nghĩa",24,-1999999);
} catch(InvalidArgumentException $ex){
    $testExceptionMsg=$ex ->getMessage();
}

//$employees[0]->baseSalary=-500000;


?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Ngày 19: OOP cơ bản</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 820px; margin: 24px auto; padding: 0 16px; line-height: 1.5; background: #f4f7fb; color: #1e293b; }
        .card { background: #fff; border: 1px solid #dce4ef; border-radius: 10px; padding: 20px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        th, td { border: 1px solid #dce4ef; padding: 9px 12px; text-align: left; }
        th { background: #f1f5f9; }
        .alert { padding: 10px 14px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; border-radius: 6px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Kiểm thử Exception (Tuổi &lt; 18 hoặc Lương &lt;= 0)</h2>
         <?php if($testExceptionMsg!==''):?>
            <div class='alert'><?=e($testExceptionMsg)?></div>
            <?php endif;?>
    </div>

    <div class="card">
        <h2>Danh sách Nhân viên (5)</h2>
        <table>
            <thead>
                <tr><th>Mã NV</th><th>Họ tên</th><th>Tuổi</th><th>Lương cơ bản</th></tr>
            </thead>
            <tbody>
                <?php foreach ($employees as $emp): ?>
                    <tr>
                        <td><?= e($emp->getId()) ?></td>
                        <td><?= e($emp->getName()) ?></td>
                        <td><?= $emp->getAge() ?></td>
                        <td><?= number_format($emp->getBaseSalary(), 0, ',', '.') ?> VNĐ</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>Danh sách Sinh viên (5)</h2>
        <table>
            <thead>
                <tr><th>Mã SV</th><th>Họ tên</th><th>Điểm TB</th><th>Xếp loại</th></tr>
            </thead>
            <tbody>
                <?php foreach ($students as $sv): ?>
                    <tr>
                        <td><?= e($sv->getId()) ?></td>
                        <td><?= e($sv->getName()) ?></td>
                        <td><?= $sv->getAverageScore() ?></td>
                        <td><?= e($sv->getRank()) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
