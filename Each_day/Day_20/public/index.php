<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');

function e(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// TODO 1: Nhúng duy nhất file autoload của Composer (KHÔNG require thủ công các file trong src/):
//   require_once __DIR__ . '/../vendor/autoload.php';
//   use App\Models\FullTimeEmployee;
//   use App\Models\PartTimeEmployee;
//   use InvalidArgumentException;
require_once __DIR__ . '/../vendor/autoload.php';
use App\Models\FullTimeEmployee;
use App\Models\PartTimeEmployee;
use InvalidArgumentException;

$jsonFile = __DIR__ . '/../employees.json';
$employees = [];
$error = '';
$success = '';

// TODO 2: Đọc dữ liệu từ $jsonFile (nếu file tồn tại -> json_decode(..., true) ?? []):
//   Duyệt từng $item, dựa vào $item['type'] === 'fulltime' hay 'parttime' để khởi tạo:
//     new FullTimeEmployee(...) hoặc new PartTimeEmployee(...) và đẩy vào $employees[]
if(file_exists($jsonFile)){
    $raw_list=json_decode(file_get_contents($jsonFile),true) ?? [];
    
    foreach($raw_list as $item){
        if($item['type']==='fulltime'){
        $employees[] = new FullTimeEmployee($item['id'], $item['name'],
                (float)$item['baseSalary'], (float)$item['bonus'],
                $item['createdAt'] ?? null);
    } else if($item['type']==='parttime'){
        $employees[] = new PartTimeEmployee($item['id'], $item['name'],
                (float)$item['baseSalary'], (float)$item['bonus'],
                $item['createdAt'] ?? null );
    }}
}
// TODO 3: Xử lý $_SERVER['REQUEST_METHOD'] === 'POST':
//   Đọc $action = $_POST['action'] ?? 'save';
//   a) Nếu $action === 'delete': xóa nhân viên có id khớp $_POST['id'], lưu lại $jsonFile.
//   b) Nếu $action === 'save':
//      - Đọc $editId (nếu rỗng là Thêm mới, nếu có là Sửa), $id, $name, $type ('fulltime' hoặc 'parttime').
//      - Tạo $emp = new FullTimeEmployee(...) hoặc new PartTimeEmployee(...) (bọc trong try/catch InvalidArgumentException).
//      - Nếu thêm mới: kiểm tra không trùng $id rồi thêm vào $employees[]; nếu sửa: thay đúng vị trí có id === $editId.
//      - Chuyển toàn bộ $employees thành mảng bằng $emp->toArray() và lưu vào $jsonFile (json_encode với JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE).
if($_SERVER['REQUEST_METHOD']==='POST'){
    $action = $_POST['action']??'save';
    if($action==='delete'){
        foreach($employees as $index => $employee){
            if($employee->getId()===$_POST['id']){
                unset($employees[$index]);
                break;
            }
        }
    }
    else{
        if(isset($editId)){

        }
    }
}
// TODO 4: Xử lý GET:
//   - $editItem = null; Nếu có $_GET['edit'], tìm nhân viên trong $employees có getId() === $_GET['edit'] để đổ sẵn lên form.
//   - $keyword = trim($_GET['keyword'] ?? '');
//   - Lọc $filtered từ $employees theo tên (stripos($emp->getName(), $keyword) !== false).
$editItem=null;
if(isset($_GET['edit'])){
    foreach($employees as $employee){
        if($employee.getId()===$_GET['edit']){
            $keyword=trim($_GET['keyword']??'');
        }
    }
}
$filtered = $employees;
$keyword = trim($_GET['keyword'] ?? '');
$editItem = null;

// TODO 5: Tính tổng quỹ lương bằng tính đa hình:
//   $totalPayroll = 0.0;
//   foreach ($filtered as $emp) { $totalPayroll += $emp->calculateSalary(); }
$totalPayroll = 0.0;
foreach ($filtered as $emp){
    $totalPayroll+=$emp->calculateSalary();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Nhân viên OOP - Ngày 20</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: "Segoe UI", Arial, sans-serif; background: #f1f5f9; color: #0f172a; max-width: 960px; margin: 24px auto; padding: 0 16px; line-height: 1.5; }
        .kpi { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 18px; }
        .kpi-card, .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 18px 22px; margin-bottom: 18px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04); }
        .kpi-label { font-size: 12.5px; color: #64748b; text-transform: uppercase; font-weight: 600; }
        .kpi-val { font-size: 22px; font-weight: 700; color: #1d4ed8; margin-top: 4px; }
        h2 { margin-top: 0; font-size: 18px; }
        label { display: block; margin-top: 10px; font-size: 13.5px; font-weight: 600; color: #334155; }
        input, select { width: 100%; padding: 8px 10px; margin-top: 4px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; }
        .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; }
        button { margin-top: 14px; padding: 9px 16px; background: #2563eb; color: #fff; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; }
        button:hover { background: #1d4ed8; }
        .btn-danger { background: #dc2626; margin-top: 0; padding: 5px 10px; font-size: 13px; }
        .btn-edit { display: inline-block; padding: 5px 10px; background: #e2e8f0; color: #0f172a; border-radius: 6px; text-decoration: none; font-size: 13px; margin-right: 4px; }
        .alert-loi { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 10px 14px; border-radius: 6px; margin-bottom: 12px; }
        .ok { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 10px 14px; border-radius: 6px; margin-bottom: 12px; }
        .filter-bar { display: flex; gap: 10px; margin-bottom: 12px; }
        .filter-bar input { margin-top: 0; flex: 1; }
        .filter-bar button { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 9px 10px; text-align: left; }
        th { background: #f8fafc; }
    </style>
</head>
<body>
    <h1>Quản lý Nhân viên OOP (Ngày 20)</h1>

    <div class="kpi">
        <div class="kpi-card">
            <div class="kpi-label">Số nhân viên hiển thị</div>
            <div class="kpi-val"><?= count($filtered) ?></div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Tổng quỹ lương (Đa hình)</div>
            <div class="kpi-val"><?= number_format($totalPayroll, 0, ',', '.') ?> VNĐ</div>
        </div>
    </div>

    <div class="card">
        <h2><?= $editItem ? 'Cập nhật nhân viên' : 'Thêm nhân viên mới' ?></h2>

        <?php if ($error !== ''): ?>
            <div class="alert-loi"><?= e($error) ?></div>
        <?php elseif ($success !== ''): ?>
            <div class="ok"><?= e($success) ?></div>
        <?php endif; ?>

        <form method="post" action="index.php">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="edit_id" value="<?= $editItem ? e($editItem->getId()) : '' ?>">

            <div class="row-3">
                <div>
                    <label for="id">Mã NV:</label>
                    <input type="text" id="id" name="id" placeholder="VD: NV01" value="<?= $editItem ? e($editItem->getId()) : '' ?>" <?= $editItem ? 'readonly' : '' ?>>
                </div>
                <div>
                    <label for="name">Họ tên:</label>
                    <input type="text" id="name" name="name" placeholder="VD: Nguyen Van An" value="<?= $editItem ? e($editItem->getName()) : '' ?>">
                </div>
                <div>
                    <label for="type">Loại nhân viên:</label>
                    <select id="type" name="type">
                        <option value="fulltime" <?= ($editItem && $editItem->getType() === 'fulltime') ? 'selected' : '' ?>>Full-time (Lương + Thưởng)</option>
                        <option value="parttime" <?= ($editItem && $editItem->getType() === 'parttime') ? 'selected' : '' ?>>Part-time (Giờ × Đơn giá)</option>
                    </select>
                </div>
            </div>

            <div class="row-2">
                <div>
                    <label for="baseSalary">Lương cơ bản (nếu Full-time):</label>
                    <input type="number" step="any" id="baseSalary" name="baseSalary" placeholder="VD: 15000000" value="">
                </div>
                <div>
                    <label for="bonus">Thưởng (nếu Full-time):</label>
                    <input type="number" step="any" id="bonus" name="bonus" placeholder="VD: 2000000" value="0">
                </div>
            </div>

            <div class="row-2">
                <div>
                    <label for="hours">Số giờ làm (nếu Part-time):</label>
                    <input type="number" step="any" id="hours" name="hours" placeholder="VD: 80" value="">
                </div>
                <div>
                    <label for="hourlyRate">Đơn giá/giờ (nếu Part-time):</label>
                    <input type="number" step="any" id="hourlyRate" name="hourlyRate" placeholder="VD: 100000" value="">
                </div>
            </div>

            <button type="submit"><?= $editItem ? 'Lưu cập nhật' : 'Thêm nhân viên' ?></button>
            <?php if ($editItem): ?>
                <a href="index.php" class="btn-edit" style="margin-left: 8px;">Hủy sửa</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h2>Danh sách Nhân viên</h2>

        <form method="get" action="index.php" class="filter-bar">
            <input type="text" name="keyword" placeholder="Tìm theo tên nhân viên..." value="<?= e($keyword) ?>">
            <button type="submit">Tìm</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Mã NV</th>
                    <th>Họ tên</th>
                    <th>Loại</th>
                    <th>Thực lĩnh</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <!-- TODO 6: Dùng foreach ($filtered as $emp) in 6 cột:
                     getId(), getName(), getType(), number_format($emp->calculateSalary(), 0, ',', '.'), getCreatedAt(),
                     và nút Sửa (<a href="?edit=...">) + form POST Xóa (action=delete, id=...) -->
                <?php foreach($filtered as $emp):?>
                    <tr><td><?$emp->getId()?><td><?$emp->getName()?></td><td><?$emp->getType()?></td>
                    <td><?number_format($emp->calculateSalary(),0,',','.')?></td>
                    <td><?$emp->getCretedAt()?></td>
                    <td><a href="?edit"><form action=delete, id='xoa'>Xoa</form></td>
                </tr>
                <?php endforeach;?>
            </tbody>
        </table>
    </div>
</body>
</html>
