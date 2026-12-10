<?php
header("Content-Type: text/html; charset=UTF-8");
interface Shape {
    public function area(): float;
    public function perimeter(): float;
}
class Rectangle implements Shape {
    public function __construct(private float $a, private float $b) {}
    public function area(): float { return $this->a * $this->b; }
    public function perimeter(): float { return 2 * ($this->a + $this->b); }
}
class Circle implements Shape {
    public function __construct(private float $radius) {}
    public function area(): float { return pi() * $this->radius ** 2; }
    public function perimeter(): float { return 2 * pi() * $this->radius; }
}
$shapes = [new Rectangle(4, 5), new Circle(3), new Rectangle(2, 7), new Circle(5)];
echo '<h2>Задание 1. Геометрические фигуры</h2>';
foreach ($shapes as $shape) {
    $name = $shape instanceof Rectangle ? 'Прямоугольник' : 'Круг';
    echo $name . ': площадь = ' . round($shape->area(), 2) . ', периметр = ' . round($shape->perimeter(), 2) . '<br>';
}
