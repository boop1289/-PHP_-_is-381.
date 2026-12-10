<?php
header('Content-Type: text/html; charset=UTF-8');
class Config {
    private static array $settings = [];
    public static function set(string $key, mixed $value): void {
        self::$settings[$key] = $value;
    }
    public static function get(string $key, mixed $default = null): mixed {
        return array_key_exists($key, self::$settings) ? self::$settings[$key] : $default;
    }
    public static function all(): array {
        return self::$settings;
    }
}
Config::set('name', 'Моё приложение');
Config::set('language', 'ru');
Config::set('version', '1.0');
Config::set('debug', true);
echo '<h2>Задание 3. Хранилище настроек</h2>';
echo 'Язык: ' . Config::get('language') . '<br>';
echo 'Тема по умолчанию: ' . Config::get('theme', 'light') . '<br>';
echo '<h3>Все настройки</h3><pre>';
echo htmlspecialchars(print_r(Config::all(), true));
echo '</pre>';
