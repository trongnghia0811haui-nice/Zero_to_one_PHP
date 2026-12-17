<?php
// TODO 1 (Bài 1.2): Khai báo biến $pageTitle = 'Trang thử nghiệm Partial';
$pageTitle='Trang thử nghiệm Partial';

require_once __DIR__.'\partials\header.php';


// TODO 2 (Bài 1.2): Dùng require_once __DIR__ . '/partials/header.php'; để nhúng phần đầu trang

?>

<h2>Xin chào Ngày 18</h2>
<p>Nếu bạn thấy thanh menu đen phía trên, khung trắng ở giữa và dòng bản quyền ở dưới là ghép Partial thành công!</p>

<?php
// TODO 3 (Bài 1.2): Dùng require_once __DIR__ . '/partials/footer.php'; để nhúng phần cuối trang
require_once __DIR__ . '\partials\footer.php';
?>
