<?php
session_start();

if(!isset($_SESSION['user'])){
    header('Location: login.php');
    exit;
}

$jsonFile = __DIR__ . '/students.json';

$students=[];
if (file_exists($jsonFile)){
    $contentJson=file_get_contents($jsonFile);
    $students=json_decode($contentJson,true)??[];
}

$error='';
$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=trim($_POST['name']??'');
    $class=trim($_POST['class']??'');
    $email=trim($_POST['email']??'');

    if($name!==''&&$class!==''&&$email!==''){
        $students[]=['name'=>$name, 'class'=>$class, 'email'=>$email];
        file_put_contents($jsonFile,json_encode($students,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
        $success='Da them sinh vien va luu vao studens.json!';
    }else{
        $error='Vui long nhap lai day du ho ten, lop va email.';
    }
}

$pageTitle = 'Bảng điều khiển - Ngày 18';
require_once __DIR__ . '/partials/header.php';
?>

<h2>Quản lý Sinh viên (Dashboard)</h2>

<?php if($error!==''):?>
    <div class='loi'><?=e($error)?></div>
<?php elseif($success!==''):?>
    <div class='ok'><?=e($success)?></div>
<?php endif;?>

<form method="post" style="margin-bottom: 24px;">
    <label for="name">Họ tên sinh viên:</label>
    <input type="text" id="name" name="name" placeholder="Ví dụ: Nguyen Van An">

    <label for="class">Lớp:</label>
    <input type="text" id="class" name="class" placeholder="Ví dụ: PHP01">

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" placeholder="Ví dụ: an@gmail.com">

    <button type="submit">Thêm sinh viên</button>
</form>

<h3>Danh sách sinh viên (<?=count($students)?>)</h3>

<?php if(empty($students)):?>
    <p>Chua co sinh vien</p>
<?php else:?>
    <table>
        <tr><th>Ho ten</th><th>Lop</th><th>Email</th></tr>
        <?php foreach($students as $sv):?>
            <tr><td><?=e($sv['name'])?></td><td><?=e($sv['class'])?></td><td><?=e($sv['email'])?></td></tr>
        <?php endforeach;?>
    </table>
<?php endif;?>

<?php
require_once __DIR__ . '/partials/footer.php';
?>
