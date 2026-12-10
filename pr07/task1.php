<?php
header('Content-Type: text/html; charset=UTF-8');
class Product {
    private static int $total = 0;
    public function __construct() {
        self::$total++;
    }
    public static function getTotal(): int {
        return self::$total;
    }
}
$p1 = new Product();
$p2 = new Product();
$p3 = new Product();
$p4 = new Product();
$p5 = new Product();
echo '<h2>Задание 1. Счётчик объектов</h2>';
echo 'До unset(): ' . Product::getTotal() . '<br>';
unset($p1);
echo 'После unset(): ' . Product::getTotal() . '<br>';
echo 'Счётчик не изменился, потому что он хранит количество созданных товаров, а удаление переменной не уменьшает статическое свойство.';
