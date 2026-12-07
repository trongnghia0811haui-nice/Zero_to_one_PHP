<?php

$global_x = 5;

function scopeGlobal(): void
{
    global $global_x;
    $global_x += 5;
    echo 'Trong scopeGlobal: ';
    var_dump($global_x);
}

function scopeLocal(): void
{
    $global_x = 99;
    echo 'Trong scopeLocal (cục bộ): ';
    var_dump($global_x);
}

scopeGlobal();
echo 'Ngoài hàm sau scopeGlobal: ';
var_dump($global_x);

scopeLocal();
echo 'Ngoài hàm sau scopeLocal: ';
var_dump($global_x);

function defVariable(int|float $z, string $currency = 'VNĐ'): void
{
    echo $z . ' ' . $currency . "\n";
}

defVariable(1000002);
defVariable(100, 'USD');

function tangThem(int &$x): void
{
    $x += 5;
}

function tangThemDefault(int $x): void
{
    $x += 5;
}

$a = 5;
tangThem($a);
echo "Sau tangThem (1): $a\n";
tangThem($a);
echo "Sau tangThem (2): $a\n";
tangThemDefault($a);
echo "Sau tangThemDefault: $a\n";