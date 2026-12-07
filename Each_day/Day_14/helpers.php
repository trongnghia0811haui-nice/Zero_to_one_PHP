<?php

function isPrime(int $number): string
{
    if ($number < 2) {
        return "$number không phải là số nguyên tố.";
    }

    for ($i = 2; $i * $i <= $number; $i++) {
        if ($number % $i === 0) {
            return "$number không phải là số nguyên tố.";
        }
    }

    return "$number là số nguyên tố.";
}

function calcAverage(array $numbers): string
{
    if ($numbers === []) {
        return 'Mảng rỗng, không thể tính trung bình cộng.';
    }

    $sum = 0;
    foreach ($numbers as $item) {
        if (!is_int($item) && !is_float($item)) {
            return 'Mảng phải chỉ chứa các giá trị số.';
        }
        $sum += $item;
    }

    $average = $sum / count($numbers);

    return "Trung bình cộng của các số đó là: $average";
}

function formatCurrency(int|float $amount): string
{
    $formatted = number_format($amount, 0, ',', '.') . " VND";

    return $formatted;
}

function findMax(array $numbers): string
{
    if ($numbers === []) {
        return 'Mảng rỗng, không có số lớn nhất.';
    }

    $firstKey = array_key_first($numbers);
    $max = $numbers[$firstKey];

    foreach ($numbers as $item) {
        if ($item > $max) {
            $max = $item;
        }
    }

    return "Số lớn nhất là: $max";
}

function filterEven(array $items): array
{
    $evenNumbers = [];

    foreach ($items as $item) {
        if (is_int($item) && $item % 2 === 0) {
            $evenNumbers[] = $item;
        }
    }

    return $evenNumbers;
}

function slugify(string $text): string
{
    $text = trim($text);
    if ($text === '') {
        return '';
    }

    $text = mb_strtolower($text, 'UTF-8');

    $vietnameseMap = [
        'à' => 'a', 'á' => 'a', 'ả' => 'a', 'ã' => 'a', 'ạ' => 'a',
        'ă' => 'a', 'ằ' => 'a', 'ắ' => 'a', 'ẳ' => 'a', 'ẵ' => 'a', 'ặ' => 'a',
        'â' => 'a', 'ầ' => 'a', 'ấ' => 'a', 'ẩ' => 'a', 'ẫ' => 'a', 'ậ' => 'a',
        'đ' => 'd',
        'è' => 'e', 'é' => 'e', 'ẻ' => 'e', 'ẽ' => 'e', 'ẹ' => 'e',
        'ê' => 'e', 'ề' => 'e', 'ế' => 'e', 'ể' => 'e', 'ễ' => 'e', 'ệ' => 'e',
        'ì' => 'i', 'í' => 'i', 'ỉ' => 'i', 'ĩ' => 'i', 'ị' => 'i',
        'ò' => 'o', 'ó' => 'o', 'ỏ' => 'o', 'õ' => 'o', 'ọ' => 'o',
        'ô' => 'o', 'ồ' => 'o', 'ố' => 'o', 'ổ' => 'o', 'ỗ' => 'o', 'ộ' => 'o',
        'ơ' => 'o', 'ờ' => 'o', 'ớ' => 'o', 'ở' => 'o', 'ỡ' => 'o', 'ợ' => 'o',
        'ù' => 'u', 'ú' => 'u', 'ủ' => 'u', 'ũ' => 'u', 'ụ' => 'u',
        'ư' => 'u', 'ừ' => 'u', 'ứ' => 'u', 'ử' => 'u', 'ữ' => 'u', 'ự' => 'u',
        'ỳ' => 'y', 'ý' => 'y', 'ỷ' => 'y', 'ỹ' => 'y', 'ỵ' => 'y',
    ];
    $text = strtr($text, $vietnameseMap);

    $slug = preg_replace('/[^a-z0-9]+/', '-', $text);

    return trim($slug ?? '', '-');
}

function maskEmail(string $email): string
{
    $email = trim($email);
    if ($email === '' || !str_contains($email, '@')) {
        return '';
    }

    [$local, $domain] = explode('@', $email, 2);
    if ($local === '' || $domain === '') {
        return '';
    }

    $length = mb_strlen($local, 'UTF-8');

    if ($length === 1) {
        return '*@' . $domain;
    }

    if ($length === 2) {
        $firstChar = mb_substr($local, 0, 1, 'UTF-8');
        return $firstChar . '*@' . $domain;
    }

    $prefix = mb_substr($local, 0, 2, 'UTF-8');
    $stars = str_repeat('*', $length - 2);

    return $prefix . $stars . '@' . $domain;
}

function countWords(string $text): int
{
    $trimmed = trim($text);
    if ($trimmed === '') {
        return 0;
    }

    $words = preg_split('/\s+/u', $trimmed, -1, PREG_SPLIT_NO_EMPTY);

    if ($words === false) {
        return 0;
    }

    return count($words);
}

function validatePhone(string $phone): bool
{
    $cleaned = trim($phone);
    $normalized = str_replace([' ', '.', '-'], '', $cleaned);
    $pattern = '/^(0|\+84)[0-9]{9}$/';
    $isMatched = preg_match($pattern, $normalized);

    return $isMatched === 1;
}

function calcAge(string $birthDate): ?int
{
    $birthDate = trim($birthDate);
    if ($birthDate === '') {
        return null;
    }

    $dob = DateTimeImmutable::createFromFormat('!Y-m-d', $birthDate);
    if ($dob === false || $dob->format('Y-m-d') !== $birthDate) {
        return null;
    }

    $today = new DateTimeImmutable('today');
    if ($dob > $today) {
        return null;
    }

    $diff = $dob->diff($today);

    return $diff->y;
}

echo isPrime(2), "\n";
echo calcAverage([1, 2, 4, 2.3, 4]), "\n";
echo formatCurrency(100000012), "\n";
echo findMax([10]), "\n";
