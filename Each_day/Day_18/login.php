<?php
session_start();

if(isset($_SESSION['user'])){
    header('Location: dashboard.php');
    exit;
}

$error='';
$savedUser=$_COOKIE['remember_user']??'';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $username=trim($_POST['username']??'');
    $password=trim($_POST['password']??'');

    $remember=isset($_POST['remember']);

    if($username==='admin'&&$password==='123456'){
        $_SESSION['user']=$username;

        if($remember===true){
            setcookie('remember_user',$username, time()+7*24*60*60,'/');
        } else{
            setcookie('remember_user','',time()-3600,'/');
        }

        if (!is_dir(__DIR__ . '/logs')) {
            mkdir(__DIR__ . '/logs', 0777, true);
        }

        $logs=__DIR__ . '/logs/auth.log';
        file_put_contents($logs, '[' . date('Y-m-d H:i:s') . '] Dang nhap: ' . $username . PHP_EOL, FILE_APPEND);

        header('Location: dashboard.php');
        exit;
    } else {
        $error='Sai nhap lai mat khau.';    
    }
}

$pageTitle = 'Đăng nhập - Ngày 18';
require_once __DIR__ . '/partials/header.php';
?>

<h2>Đăng nhập hệ thống</h2>
<p>Tài khoản mẫu: <code>admin</code> / <code>123456</code></p>

 <?php if ($error!==''):?>
    <div class='loi'>Xuat hien loi: <?=e($error)?></div>
<?php endif;?>
<form method="post">
    <label for="username">Tên đăng nhập:</label>
    <input type="text" id="username" name="username" value="<?=e($savedUser)?>" required>

    <label for="password">Mật khẩu:</label>
    <input type="password" id="password" name="password" required>

    <label style="font-weight: normal; margin-top: 12px;">
        <input type="checkbox" name="remember" <?=$savedUser!==''?'checked':''?>> Ghi nhớ tài khoản (7 ngày)
    </label>

    <button type="submit">Đăng nhập</button>
</form>

<?php
require_once __DIR__ . '/partials/footer.php';
?>
