<?php
session_start();

if(isset($_SESSION['user'])){
    if (!is_dir(__DIR__ . '/logs')) { 
        mkdir(__DIR__ . '/logs', 0777, true); 
    }

    file_put_contents(__DIR__.'/logs/auth.log', '[' . date('Y-m-d H:i:s') . '] Dang xuat: ' . $_SESSION['user'] . PHP_EOL, FILE_APPEND);
}

$_SESSION=[];
session_destroy();

header('Location: login.php');
exit;