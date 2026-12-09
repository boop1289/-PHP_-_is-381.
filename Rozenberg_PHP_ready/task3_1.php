<?php
declare(strict_types=1);
// Розенберг Денис, ИС-381
trait DiscountableTrait {
    abstract public function getBasePrice(): float;
    private float $discountPercent = 0;
    public function setDiscount(float $percent): void {
        if (!is_finite($percent) || $percent < 0 || $percent > 90) {
            throw new InvalidArgumentException('Скидка должна быть от 0 до 90%');
        }
        $this->discountPercent = $percent;
    }
    public function getFinalPrice(): float {
        return $this->getBasePrice() * (1 - $this->discountPercent / 100);
    }
    public function getDiscountInfo(): string {
        return sprintf('Скидка %g%%: %.2f руб. → %.2f руб.', $this->discountPercent, $this->getBasePrice(), $this->getFinalPrice());
    }
}
class Course {
    use DiscountableTrait;
    public function __construct(private float $price) {}
    public function getBasePrice(): float { return $this->price; }
}
class Subscription {
    use DiscountableTrait;
    public function __construct(private float $monthlyPrice, private int $months) {}
    public function getBasePrice(): float { return $this->monthlyPrice * $this->months; }
}
$course = new Course(1000);
$subscription = new Subscription(500, 6);
$course->setDiscount(15);
$subscription->setDiscount(20);
echo $course->getDiscountInfo() . PHP_EOL;
echo $subscription->getDiscountInfo() . PHP_EOL;
try { $course->setDiscount(95); }
catch (InvalidArgumentException $e) { echo $e->getMessage() . PHP_EOL; }
print_r(class_uses($course));
print_r(class_uses($subscription));
