<?php
header("Content-Type: text/html; charset=UTF-8");
require_once __DIR__ . '/classes/Loggable.php';
trait JsonExporter {
    public function describe(): string {
        return json_encode(['type' => 'report'], JSON_UNESCAPED_UNICODE);
    }
}
trait XmlExporter {
    public function describe(): string { return '<report>Отчёт</report>'; }
}
class Report {
    use JsonExporter, XmlExporter {
        JsonExporter::describe insteadof XmlExporter;
        XmlExporter::describe as describeAsXml;
    }
}
trait CrudOperations {
    use Loggable;
    private array $items = [];
    public function create(int $id, string $name): void {
        $this->items[$id] = $name;
        $this->log('Создан товар №' . $id);
    }
    public function read(int $id): ?string { return $this->items[$id] ?? null; }
    public function update(int $id, string $name): void {
        if (isset($this->items[$id])) {
            $this->items[$id] = $name;
            $this->log('Обновлён товар №' . $id);
        }
    }
    public function delete(int $id): void {
        unset($this->items[$id]);
        $this->log('Удалён товар №' . $id);
    }
}
class Product { use CrudOperations; }
echo '<h2>Задание 4. Конфликт и композиция трейтов</h2>';
$report = new Report();
echo 'JSON: ' . htmlspecialchars($report->describe()) . '<br>';
echo 'XML: ' . htmlspecialchars($report->describeAsXml()) . '<br>';
echo '<h3>CRUD и логирование</h3>';
$product = new Product();
$product->create(1, 'Мышь');
echo 'Товар: ' . htmlspecialchars($product->read(1)) . '<br>';
$product->update(1, 'Беспроводная мышь');
echo 'После обновления: ' . htmlspecialchars($product->read(1)) . '<br>';
$product->delete(1);
echo 'После удаления: ' . ($product->read(1) ?? 'товар отсутствует') . '<br>';
$product->log('Проверка завершена');
$product->printLogs();
