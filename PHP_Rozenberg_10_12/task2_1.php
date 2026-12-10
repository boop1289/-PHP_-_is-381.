<?php
declare(strict_types=1);
interface PaymentInterface {
    public function pay(float $amount): bool;
    public function refund(float $amount): bool;
    public function getMethodName(): string;
}
class CreditCard implements PaymentInterface {
    private float $paid = 0;
    public function __construct(private float $limit) {}
    public function pay(float $amount): bool {
        if ($amount <= 0 || $amount > $this->limit) return false;
        $this->limit -= $amount; $this->paid += $amount; return true;
    }
    public function refund(float $amount): bool {
        if ($amount <= 0 || $amount > $this->paid) return false;
        $this->limit += $amount; $this->paid -= $amount; return true;
    }
    public function getMethodName(): string { return 'CreditCard'; }
}
class PayPal implements PaymentInterface {
    public function __construct(private float $balance) {}
    public function pay(float $amount): bool {
        if ($amount <= 0 || $amount > $this->balance) return false;
        $this->balance -= $amount; return true;
    }
    public function refund(float $amount): bool {
        if ($amount <= 0) return false;
        $this->balance += $amount; return true;
    }
    public function getMethodName(): string { return 'PayPal'; }
}
class Cash implements PaymentInterface {
    public function pay(float $amount): bool { return true; }
    public function refund(float $amount): bool { return true; }
    public function getMethodName(): string { return 'Cash'; }
}
function checkout(PaymentInterface $method, float $amount): void {
    echo $method->getMethodName(), ": $amount руб. — ", $method->pay($amount) ? 'успешно' : 'отказ', PHP_EOL;
}
foreach ([new CreditCard(1000), new PayPal(1000), new Cash()] as $method) {
    checkout($method, 500);
    checkout($method, 2000);
    echo 'Возврат: ', $method->refund(100) ? 'успешно' : 'отказ', PHP_EOL;
}
// Cash всегда возвращает true, поэтому неуспешная оплата невозможна по условию.
