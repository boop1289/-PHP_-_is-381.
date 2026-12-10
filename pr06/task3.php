<?php
header("Content-Type: text/html; charset=UTF-8");
require_once __DIR__ . '/classes/Loggable.php';
trait Timestampable {
    private string $createdAt;
    public function setCreatedAt(): void { $this->createdAt = date('d.m.Y H:i:s'); }
    public function getCreatedAt(): string { return $this->createdAt; }
}
class Order {
    use Loggable, Timestampable;
    public function __construct(private string $item) {
        $this->setCreatedAt();
        $this->log("Создан заказ: {$item}");
    }
}
class User {
    use Loggable;
    public function __construct(private string $name) {
        $this->log("Создан пользователь: {$name}");
    }
}
echo '<h2>Задание 3. Трейты</h2>';
$order = new Order('Клавиатура');
echo 'Время создания заказа: ' . $order->getCreatedAt() . '<br>';
$order->log('Заказ принят');
$order->printLogs();
echo '<h3>Пользователь</h3>';
$user = new User('Денис');
$user->log('Вход в систему');
$user->printLogs();
