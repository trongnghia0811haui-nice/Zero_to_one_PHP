<?php

$students = [
    ['id' => 'SV01', 'name' => 'An',   'class' => 'PHP01', 'scores' => ['math' => 8.5, 'lit' => 7.5, 'eng' => 9.0]],
    ['id' => 'SV02', 'name' => 'Bình', 'class' => 'PHP01', 'scores' => ['math' => 6.0, 'lit' => 7.0, 'eng' => 6.5]],
    ['id' => 'SV03', 'name' => 'Chi',  'class' => 'PHP02', 'scores' => ['math' => 9.0, 'lit' => 8.5, 'eng' => 9.5]],
    ['id' => 'SV04', 'name' => 'Dũng', 'class' => 'PHP02', 'scores' => ['math' => 4.5, 'lit' => 5.0, 'eng' => 4.0]],
    ['id' => 'SV05', 'name' => 'Hà',   'class' => 'PHP01', 'scores' => ['math' => 7.5, 'lit' => 8.0, 'eng' => 7.0]],
    ['id' => 'SV06', 'name' => 'Khải', 'class' => 'PHP02', 'scores' => ['math' => 5.5, 'lit' => 6.0, 'eng' => 8.0]],
];

function themSinhVienPost(array $students): array
{
    if (isset($_POST['id']) && trim($_POST['id']) !== '') {
        $students[] = [
            'id' => trim($_POST['id']),
            'name' => trim($_POST['name']),
            'class' => trim($_POST['class']),
            'scores' => [
                'math' => (float) $_POST['math'],
                'lit' => (float) $_POST['lit'],
                'eng' => (float) $_POST['eng'],
            ],
        ];
    }
    return $students;
}

function locSinhVienGet(array $students): array
{
    $class = '';
    if (isset($_GET['class'])) {
        $class = trim($_GET['class']);
    }
    $onlyHb = isset($_GET['only_hb']);

    return array_filter($students, function (array $sv) use ($class, $onlyHb): bool {
        if ($class !== '' && $sv['class'] !== $class) {
            return false;
        }
        if ($onlyHb && $sv['avg'] < 8.0) {
            return false;
        }
        return true;
    });
}

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $students = themSinhVienPost($students);
}

$newStudents = array_map(function (array $sv): array {
    $scores = $sv['scores'];
    if (count($scores) === 0) {
        $sv['avg'] = 0.0;
    } else {
        $sv['avg'] = round(array_sum($scores) / count($scores), 2);
    }
    return $sv;
}, $students);

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $newStudents = locSinhVienGet($newStudents);
}

usort($newStudents, function (array $a, array $b): int {
    return $b['avg'] <=> $a['avg'];
});

$hb = array_filter($newStudents, function (array $sv): bool {
    return $sv['avg'] >= 8.0;
});

$totalStudents = count($newStudents);
$totalHb = count($hb);
$topName = 'Không có';
if ($totalStudents > 0) {
    $topName = $newStudents[0]['name'] . ' (' . number_format($newStudents[0]['avg'], 2) . ')';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng điểm sinh viên</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Bảng điểm sinh viên</h2>
    <a href="index.html">Quay lại</a>

    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>Mã SV</th>
                <th>Họ tên</th>
                <th>Lớp</th>
                <th>Toán</th>
                <th>Văn</th>
                <th>Anh</th>
                <th>ĐTB</th>
                <th>Học bổng</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($newStudents as $i => $sv):

                $rowClass = '';
                $hbText = 'Không';
                if ($sv['avg'] >= 8.0) {
                    $rowClass = 'hb';
                    $hbText = 'Đạt';
                }
            ?>
                <tr class="<?php echo $rowClass; ?>">
                    <td><?php echo $i + 1; ?></td>
                    <td><?php echo htmlspecialchars($sv['id']); ?></td>
                    <td><?php echo htmlspecialchars($sv['name']); ?></td>
                    <td><?php echo htmlspecialchars($sv['class']); ?></td>
                    <td><?php echo $sv['scores']['math']; ?></td>
                    <td><?php echo $sv['scores']['lit']; ?></td>
                    <td><?php echo $sv['scores']['eng']; ?></td>
                    <td><?php echo number_format($sv['avg'], 2); ?></td>
                    <td><?php echo $hbText; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="9">
                    Tổng số SV: <?php echo $totalStudents; ?> |
                    Số SV đạt học bổng: <?php echo $totalHb; ?> |
                    Tên SV điểm cao nhất: <?php echo htmlspecialchars($topName); ?>
                </td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
