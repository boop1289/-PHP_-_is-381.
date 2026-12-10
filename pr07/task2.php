<?php
header('Content-Type: text/html; charset=UTF-8');
class MathHelper {
    public static float $pi = 3.14159;
    public static function add(float $a, float $b): float {
        return $a + $b;
    }
    public static function subtract(float $a, float $b): float {
        return $a - $b;
    }
    public static function multiply(float $a, float $b): float {
        return $a * $b;
    }
    public static function divide(float $a, float $b): float {
        if ($b == 0) {
            throw new DivisionByZeroError('Деление на ноль невозможно');
        }
        return $a / $b;
    }
    public static function circleArea(float $r): float {
        return self::$pi * $r ** 2;
    }
}
echo '<h2>Задание 2. Математический калькулятор</h2>';
echo 'Сложение: ' . MathHelper::add(10, 5) . '<br>';
echo 'Вычитание: ' . MathHelper::subtract(10, 5) . '<br>';
echo 'Умножение: ' . MathHelper::multiply(10, 5) . '<br>';
echo 'Деление: ' . MathHelper::divide(10, 5) . '<br>';
echo 'Площадь круга: ' . MathHelper::circleArea(2) . '<br>';
try {
    MathHelper::divide(10, 0);
} catch (DivisionByZeroError $e) {
    echo $e->getMessage();
}
