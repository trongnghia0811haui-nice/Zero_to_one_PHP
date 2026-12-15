<?php
$students = [
    ['id' => 'SV01', 'name' => 'Nguyen Van An',    'class' => 'PHP01', 'email' => 'an.nv@gmail.com'],
    ['id' => 'SV02', 'name' => 'Tran Thi Binh',    'class' => 'PHP01', 'email' => 'binh.tt@gmail.com'],
    ['id' => 'SV03', 'name' => 'Le Hoang Cuong',   'class' => 'PHP02', 'email' => 'cuong.lh@gmail.com'],
    ['id' => 'SV04', 'name' => 'Pham Minh Duc',    'class' => 'PHP02', 'email' => 'duc.pm@gmail.com'],
    ['id' => 'SV05', 'name' => 'Hoang Anh Thu',    'class' => 'PHP01', 'email' => 'thu.ha@gmail.com'],
    ['id' => 'SV06', 'name' => 'Vo Thanh Dat',     'class' => 'PHP03', 'email' => 'dat.vt@gmail.com'],
    ['id' => 'SV07', 'name' => 'Dang Ngoc Han',    'class' => 'PHP03', 'email' => 'han.dn@gmail.com'],
    ['id' => 'SV08', 'name' => 'Bui Xuan An',      'class' => 'PHP02', 'email' => 'an.bx@gmail.com'],
];

function e(string $str){
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$keyword=trim($_GET['keyword']??'');
$selectedClass=trim($_GET['class']??'');

$results=[];
foreach ($students as $student){
    if($keyword!==''){
        $khopTen=stripos($student['name'],$keyword)!==false;
        $khopEmail=stripos($student['email'],$keyword)!==false;

        if (!$khopTen&&!$khopEmail){
            continue;
        }
    }
    if($selectedClass!==''&&$student['class']!==$selectedClass){
        continue;
    }
    $results[]=$student;
}


?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm kiếm sinh viên - Ngày 17</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #1e293b;
            max-width: 780px;
            margin: 32px auto;
            padding: 0 16px;
            line-height: 1.5;
        }
        .card {
            background: #ffffff;
            border: 1px solid #dce4ef;
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        }
        h2 { margin-top: 0; color: #0f172a; }
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 18px;
        }
        input[type="text"], select {
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }
        input[type="text"] { flex: 1; min-width: 200px; }
        button {
            padding: 9px 18px;
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover { background: #1d4ed8; }
        .btn-reset {
            display: inline-block;
            padding: 9px 14px;
            background: #e2e8f0;
            color: #334155;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 14px; }
        th, td { border: 1px solid #dce4ef; padding: 10px 12px; text-align: left; }
        th { background: #f1f5f9; }
        .empty {
            padding: 16px;
            background: #fffbeb;
            border: 1px solid #f59e0b;
            border-radius: 6px;
            color: #92400e;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Tìm kiếm sinh viên</h2>

        <form method="get" class="filter-bar">
            <input type="text" name="keyword" placeholder="Nhập tên hoặc email..." value="<?=e($keyword)?>">

            <select name="class">
                <option value="">-- Tất cả lớp --</option>
                <option value="PHP01" <?=$selectedClass==='PHP01'?'selected':''?>>PHP01</option>
                <option value="PHP02" <?=$selectedClass==='PHP02'?'selected':''?>>PHP02</option>
                <option value="PHP03" <?=$selectedClass==='PHP03'?'selected':''?>>PHP03</option>
            </select>

            <button type="submit">Tìm</button>
            <a href="search.php" class="btn-reset">Xóa lọc</a>
        </form>

         <?php if(empty($results)):?>
            <p>Không có sinh viên nào thoả mãn.</p>
        <?php else:?>
            <p>Tìm thấy <?=count($results)?> sinh viên.</p>
            <table>
                <thead>
                    <tr><th>Mã SV</th><th>Họ tên</th><th>Lớp</th><th>Email</th></tr>
                </thead>
                <tbody>
                    <?php foreach($results as $sv):?>
                        <tr><td><?=e($sv['id'])?></td><td><?=e($sv['name'])?></td><td><?=e($sv['class'])?></td><td><?=e($sv['email'])?></td></tr>
                    <?php endforeach;?>
                </tbody>
            </table>
        <?php endif;?>
    </div>
</body>
</html>
