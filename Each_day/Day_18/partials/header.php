<?php
function e(string $str){
    return htmlspecialchars($str,ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=e($pageTitle??'Hệ thống Sinh viên ')?></title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #1e293b;
            max-width: 780px;
            margin: 24px auto;
            padding: 0 16px;
            line-height: 1.5;
        }
        .navbar {
            background: #1e293b;
            color: #ffffff;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a { color: #93c5fd; text-decoration: none; margin-left: 12px; font-size: 14px; }
        .navbar a:hover { text-decoration: underline; }
        .card {
            background: #ffffff;
            border: 1px solid #dce4ef;
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        }
        label { display: block; margin-top: 12px; font-weight: bold; font-size: 14px; }
        input[type="text"], input[type="password"], input[type="email"] {
            width: 100%; padding: 9px 12px; margin-top: 5px;
            border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px;
        }
        button {
            margin-top: 16px; padding: 10px 18px;
            background: #2563eb; color: #ffffff; border: none;
            border-radius: 6px; font-size: 14px; font-weight: bold; cursor: pointer;
        }
        button:hover { background: #1d4ed8; }
        .loi { color: #dc2626; font-size: 13px; margin-top: 4px; }
        .ok { background: #ecfdf5; border: 1px solid #10b981; padding: 12px; border-radius: 6px; color: #065f46; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; font-size: 14px; }
        th, td { border: 1px solid #dce4ef; padding: 9px 12px; text-align: left; }
        th { background: #f1f5f9; }
        footer {
            margin-top: 28px; padding-top: 12px;
            border-top: 1px solid #cbd5e1; color: #64748b; font-size: 13px; text-align: center;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <strong>Quản lý Sinh viên</strong>
        <?php if(isset($_SESSION['user'])):?>

        <p>Xin chào<?=e($_SESSION['user'])?></p>
        <br>
        <a href="logout.php">Đăng xuất</a>
        <?php else:?>
            <A href='login.php'>Đăng nhập</a>
        <?php endif;?>
        <div>Ngày 18</div>
    </nav>
    <main class="card">
