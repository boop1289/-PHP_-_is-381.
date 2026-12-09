<?php
declare(strict_types=1);
// Розенберг Денис, ИС-381
abstract class Product {
    public function __construct(protected string $title, protected float $price) {}
    abstract public function getDeliveryCost(): float;
    abstract public function getCategory(): string;
    public function getTitle(): string { return $this->title; }
    public function getPrice(): float { return $this->price; }
    public function getTotalPrice(): float { return $this->price + $this->getDeliveryCost(); }
}
class Book extends Product {
    public function getCategory(): string { return 'Книги'; }
    public function getDeliveryCost(): float { return $this->price >= 1000 ? 0 : 300; }
}
class Appliance extends Product {
    public function getCategory(): string { return 'Бытовая техника'; }
    public function getDeliveryCost(): float { return max(500, $this->price * 0.05); }
}
class DigitalProduct extends Product {
    public function getCategory(): string { return 'Цифровой товар'; }
    public function getDeliveryCost(): float { return 0; }
}
function printCart(array $products): void {
    $total = 0;
    foreach ($products as $product) {
        printf("%s | %s | Цена: %.2f | Доставка: %.2f | Итого: %.2f руб.\n", $product->getTitle(), $product->getCategory(), $product->getPrice(), $product->getDeliveryCost(), $product->getTotalPrice());
        $total += $product->getTotalPrice();
    }
    printf("Общая сумма: %.2f руб.\n", $total);
}
printCart([new Book('Учебник PHP', 800), new Appliance('Чайник', 3000), new DigitalProduct('Электронный курс', 1500)]);
