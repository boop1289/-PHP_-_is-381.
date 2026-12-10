<?php
header('Content-Type: text/html; charset=UTF-8');
class BaseModel {
    protected static string $table = 'base';
    public static function getTable(): string {
        return static::$table;
    }
    public static function getTableSelf(): string {
        return self::$table;
    }
}
class User extends BaseModel {
    protected static string $table = 'users';
}
class Order extends BaseModel {
    protected static string $table = 'orders';
}
echo '<h2>Задание 4. self:: и static::</h2>';
echo '<h3>Через static::</h3>';
echo 'User: ' . User::getTable() . '<br>';
echo 'Order: ' . Order::getTable() . '<br>';
echo '<h3>Через self::</h3>';
echo 'User: ' . User::getTableSelf() . '<br>';
echo 'Order: ' . Order::getTableSelf() . '<br>';
echo '<p>Вывод: self:: обращается к классу, в котором написан метод. static:: учитывает класс, через который вызван метод.</p>';
