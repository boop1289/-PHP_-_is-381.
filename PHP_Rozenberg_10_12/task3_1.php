<?php
declare(strict_types=1);
trait LoggerTrait {
    private array $logs = [];
    public function log(string $message): void { $this->logs[] = '[' . date('Y-m-d H:i:s') . '] ' . $message; }
    public function getLogs(): array { return $this->logs; }
    public function clearLogs(): void { $this->logs = []; }
}
// Трейт удобнее наследования: сервисы не связаны, но используют общий код логирования.
class UserService {
    use LoggerTrait;
    public function register(string $username): void { $this->log("Зарегистрирован пользователь $username"); }
}
class OrderService {
    use LoggerTrait;
    public function createOrder(int $orderId, float $total): void { $this->log("Создан заказ №$orderId на сумму $total руб."); }
}
$users = new UserService();
$orders = new OrderService();
$users->register('Denis'); $users->register('Ivan');
$orders->createOrder(1, 1500); $orders->createOrder(2, 2000);
print_r($users->getLogs()); print_r($orders->getLogs());
$users->clearLogs();
echo "После очистки журнала пользователей:\n";
print_r($users->getLogs()); print_r($orders->getLogs());
