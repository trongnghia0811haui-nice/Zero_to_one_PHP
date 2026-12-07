<?php

require_once 'helpers.php';

$passed = 0;
$failed = 0;
$testResults = [];

function runTest(string $testName, mixed $actual, mixed $expected, int &$passed, int &$failed): void
{
    global $testResults;
    $isPassed = ($actual === $expected);

    $testResults[] = [
        'name' => $testName,
        'actual' => $actual,
        'expected' => $expected,
        'status' => $isPassed ? 'PASS' : 'FAIL',
    ];

    if ($isPassed) {
        $passed++;
        echo "[PASS] $testName\n";
    } else {
        $failed++;
        echo "[FAIL] $testName\n";
        echo '       Mong đợi: ' . var_export($expected, true) . "\n";
        echo '       Thực tế : ' . var_export($actual, true) . "\n";
    }
}

echo "=== KIỂM THỬ HELPERS.PHP ===\n\n";

// 1. isPrime
runTest('isPrime - số nguyên tố (7)', isPrime(7), '7 là số nguyên tố.', $passed, $failed);
runTest('isPrime - số âm (-5)', isPrime(-5), '-5 không phải là số nguyên tố.', $passed, $failed);
runTest('isPrime - hợp số (9)', isPrime(9), '9 không phải là số nguyên tố.', $passed, $failed);

// 2. calcAverage
runTest('calcAverage - mảng số hợp lệ', calcAverage([2, 4, 6]), 'Trung bình cộng của các số đó là: 4', $passed, $failed);
runTest('calcAverage - mảng rỗng', calcAverage([]), 'Mảng rỗng, không thể tính trung bình cộng.', $passed, $failed);
runTest('calcAverage - chứa phần tử sai kiểu', calcAverage([2, 'abc']), 'Mảng phải chỉ chứa các giá trị số.', $passed, $failed);

// 3. formatCurrency
runTest('formatCurrency - số dương', formatCurrency(150000), '150.000 VND', $passed, $failed);
runTest('formatCurrency - số âm', formatCurrency(-5000), '-5.000 VND', $passed, $failed);
runTest('formatCurrency - số 0', formatCurrency(0), '0 VND', $passed, $failed);

// 4. findMax
runTest('findMax - mảng số dương', findMax([3, 10, 5]), 'Số lớn nhất là: 10', $passed, $failed);
runTest('findMax - mảng rỗng', findMax([]), 'Mảng rỗng, không có số lớn nhất.', $passed, $failed);
runTest('findMax - mảng toàn số âm', findMax([-10, -2, -30]), 'Số lớn nhất là: -2', $passed, $failed);

// 5. filterEven
runTest('filterEven - mảng số nguyên', filterEven([1, 2, 3, 4, 6]), [2, 4, 6], $passed, $failed);
runTest('filterEven - mảng rỗng', filterEven([]), [], $passed, $failed);
runTest('filterEven - lẫn chuỗi/bool/số âm', filterEven(['2', true, 3, -4]), [-4], $passed, $failed);

// 6. slugify
runTest('slugify - tiếng Việt có dấu', slugify('Học PHP Cơ Bản!'), 'hoc-php-co-ban', $passed, $failed);
runTest('slugify - chuỗi rỗng/khoảng trắng', slugify('   '), '', $passed, $failed);

// 7. maskEmail
runTest('maskEmail - email hợp lệ', maskEmail('an.nguyen@gmail.com'), 'an*******@gmail.com', $passed, $failed);
runTest('maskEmail - email sai định dạng', maskEmail('khong-phai-email'), '', $passed, $failed);
runTest('maskEmail - chuỗi rỗng', maskEmail(''), '', $passed, $failed);

// 8. countWords
runTest('countWords - nhiều khoảng trắng & xuống dòng', countWords("Học PHP   \t mỗi\nngày"), 4, $passed, $failed);
runTest('countWords - chuỗi toàn khoảng trắng', countWords('    '), 0, $passed, $failed);

// 9. validatePhone
runTest('validatePhone - SĐT hợp lệ (+84)', validatePhone('+84 912-345.678'), true, $passed, $failed);
runTest('validatePhone - chuỗi rỗng', validatePhone(''), false, $passed, $failed);
runTest('validatePhone - SĐT thiếu chữ số', validatePhone('091234'), false, $passed, $failed);

// 10. calcAge
$twentyYearsAgo = (new DateTimeImmutable('today'))->modify('-20 years')->format('Y-m-d');
$tomorrow = (new DateTimeImmutable('today'))->modify('+1 day')->format('Y-m-d');

runTest('calcAge - ngày sinh hợp lệ (20 tuổi)', calcAge($twentyYearsAgo), 20, $passed, $failed);
runTest('calcAge - ngày không tồn tại (2024-02-30)', calcAge('2024-02-30'), null, $passed, $failed);
runTest('calcAge - ngày sinh ở tương lai', calcAge($tomorrow), null, $passed, $failed);
runTest('calcAge - chuỗi rỗng', calcAge(''), null, $passed, $failed);

$total = $passed + $failed;
echo "\n=== TỔNG KẾT: $passed/$total PASS | $failed FAIL ===\n";
