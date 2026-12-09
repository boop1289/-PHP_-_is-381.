<?php
declare(strict_types=1);
// Розенберг Денис, ИС-381
abstract class Figure {
    abstract public function area(): float;
    abstract public function perimeter(): float;
    public function info(): string {
        return sprintf('%s: S = %.2f, P = %.2f', static::class, $this->area(), $this->perimeter());
    }
    public static function compareByArea(Figure $a, Figure $b): int {
        return $a->area() <=> $b->area();
    }
}
class Square extends Figure {
    public function __construct(private float $side) {}
    public function area(): float { return $this->side ** 2; }
    public function perimeter(): float { return 4 * $this->side; }
}
class Triangle extends Figure {
    public function __construct(private float $a, private float $b, private float $c) {}
    public function perimeter(): float { return $this->a + $this->b + $this->c; }
    public function area(): float {
        $p = $this->perimeter() / 2;
        return sqrt($p * ($p - $this->a) * ($p - $this->b) * ($p - $this->c));
    }
}
class Circle extends Figure {
    public function __construct(private float $radius) {}
    public function area(): float { return pi() * $this->radius ** 2; }
    public function perimeter(): float { return 2 * pi() * $this->radius; }
}
// $figure = new Figure(); // Ошибка: нельзя создать объект абстрактного класса.
$figures = [new Square(4), new Triangle(3, 4, 5), new Circle(3)];
usort($figures, [Figure::class, 'compareByArea']);
foreach ($figures as $figure) echo $figure->info() . PHP_EOL;
