<?php
function e(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$errors = [];
$old = ['ho_ten' => '', 'email' => '', 'tuoi' => ''];
$thanhCong = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hoTen = trim($_POST['ho_ten'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $tuoi = trim($_POST['tuoi'] ?? '');
    $matKhau = trim($_POST['mat_khau'] ?? '');
    $nhapLai = trim($_POST['nhap_lai'] ?? '');

    $old['ho_ten'] = $hoTen;
    $old['email'] = $email;
    $old['tuoi'] = $tuoi;

    if ($hoTen === '') {
        $errors['ho_ten'] = 'Họ tên không được để trống.';
    }

    if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Email không hợp lệ.';
    }

    $tuoiInt = filter_var($tuoi, FILTER_VALIDATE_INT);
    if ($tuoiInt === false || $tuoiInt < 18 || $tuoiInt > 60) {
        $errors['tuoi'] = 'Tuổi phải là số nguyên từ 18 đến 60.';
    }

    if (strlen($matKhau) < 6) {
        $errors['mat_khau'] = 'Mật khẩu phải có ít nhất 6 ký tự.';
    }

    if ($nhapLai === '' || $nhapLai !== $matKhau) {
        $errors['nhap_lai'] = 'Mật khẩu nhập lại không khớp.';
    }

    if (empty($errors)) {
        $thanhCong = true;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký tài khoản - Ngày 17</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #1e293b;
            max-width: 520px;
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
        label { display: block; margin-top: 14px; font-weight: bold; font-size: 14px; }
        input {
            width: 100%;
            padding: 9px 12px;
            margin-top: 5px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }
        input:focus { outline: none; border-color: #2563eb; }
        .loi { color: #dc2626; font-size: 13px; margin-top: 4px; }
        button {
            margin-top: 20px;
            width: 100%;
            padding: 10px 16px;
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover { background: #1d4ed8; }
        .summary-card {
            margin-top: 20px;
            padding: 16px;
            background: #ecfdf5;
            border: 1px solid #10b981;
            border-radius: 8px;
            color: #065f46;
        }
        .summary-card h3 { margin-top: 0; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Đăng ký tài khoản</h2>

        <form method="post" novalidate>
            <label for="ho_ten">Họ tên:</label>
            <input type="text" id="ho_ten" name="ho_ten" value="<?php echo e($old['ho_ten']); ?>">
            <?php if (isset($errors['ho_ten'])): ?>
                <div class="loi"><?php echo e($errors['ho_ten']); ?></div>
            <?php endif; ?>

            <label for="email">Email:</label>
            <input type="text" id="email" name="email" value="<?php echo e($old['email']); ?>">
            <?php if (isset($errors['email'])): ?>
                <div class="loi"><?php echo e($errors['email']); ?></div>
            <?php endif; ?>

            <label for="tuoi">Tuổi (18–60):</label>
            <input type="text" id="tuoi" name="tuoi" value="<?php echo e($old['tuoi']); ?>">
            <?php if (isset($errors['tuoi'])): ?>
                <div class="loi"><?php echo e($errors['tuoi']); ?></div>
            <?php endif; ?>

            <label for="mat_khau">Mật khẩu (tối thiểu 6 ký tự):</label>
            <input type="password" id="mat_khau" name="mat_khau">
            <?php if (isset($errors['mat_khau'])): ?>
                <div class="loi"><?php echo e($errors['mat_khau']); ?></div>
            <?php endif; ?>

            <label for="nhap_lai">Nhập lại mật khẩu:</label>
            <input type="password" id="nhap_lai" name="nhap_lai">
            <?php if (isset($errors['nhap_lai'])): ?>
                <div class="loi"><?php echo e($errors['nhap_lai']); ?></div>
            <?php endif; ?>

            <button type="submit">Đăng ký</button>
        </form>

        <?php if ($thanhCong === true): ?>
            <div class="summary-card">
                <h3>Đăng ký thành công</h3>
                <p><strong>Họ tên:</strong> <?php echo e($old['ho_ten']); ?></p>
                <p><strong>Email:</strong> <?php echo e($old['email']); ?></p>
                <p><strong>Tuổi:</strong> <?php echo e($old['tuoi']); ?></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
