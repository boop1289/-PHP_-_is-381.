<?php
header("Content-Type: text/html; charset=UTF-8");
interface Loggable {
    public function log(string $message): void;
    public function getLogs(): array;
}
interface Storable {
    public function save(): bool;
    public function load(int $id): mixed;
}
class Article implements Loggable, Storable {
    private array $logs = [];
    public function __construct(private string $title, private string $text) {}
    public function log(string $message): void { $this->logs[] = $message; }
    public function getLogs(): array { return $this->logs; }
    public function save(): bool {
        $this->log('Статья сохранена');
        return true;
    }
    public function load(int $id): mixed {
        $this->log('Запрошена статья №' . $id);
        return ['id' => $id, 'title' => $this->title, 'text' => $this->text];
    }
}
function process(Storable $item): void {
    echo 'Результат сохранения: ' . ($item->save() ? 'успешно' : 'ошибка') . '<br>';
}
$article = new Article('PHP', 'Интерфейсы и трейты');
echo '<h2>Задание 2. Несколько интерфейсов</h2>';
$article->log('Статья создана');
process($article);
$data = $article->load(1);
echo 'Загрузка (имитация): ' . htmlspecialchars(implode(' | ', $data)) . '<br>';
echo '<h3>Логи</h3>';
foreach ($article->getLogs() as $log) { echo htmlspecialchars($log) . '<br>'; }
