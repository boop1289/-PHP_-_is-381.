<?php
declare(strict_types=1);
// Розенберг Денис, ИС-381
trait HtmlRenderTrait {
    public function render(array $data): string {
        $result = '';
        foreach ($data as $item) $result .= '<p>' . htmlspecialchars((string)$item, ENT_QUOTES, 'UTF-8') . '</p>' . PHP_EOL;
        return $result;
    }
    public function getFormat(): string { return 'HTML'; }
}
trait PlainRenderTrait {
    public function render(array $data): string { return implode(PHP_EOL, $data); }
    public function getFormat(): string { return 'Plain text'; }
}
trait IdentifiableTrait {
    abstract public function getId(): int;
    public function getLabel(): string { return 'Объект #' . $this->getId(); }
}
class Document {
    use HtmlRenderTrait, PlainRenderTrait, IdentifiableTrait {
        HtmlRenderTrait::render insteadof PlainRenderTrait;
        PlainRenderTrait::render as renderPlain;
        HtmlRenderTrait::getFormat insteadof PlainRenderTrait;
        PlainRenderTrait::getFormat as getPlainFormat;
        IdentifiableTrait::getLabel as private;
    }
    // Без insteadof PHP не знает, какой из одноимённых методов использовать.
    // Абстрактный метод трейта требует реализацию в подключающем его классе.
    public function __construct(private int $id) {}
    public function getId(): int { return $this->id; }
    public function printLabel(): void { echo $this->getLabel() . PHP_EOL; }
}
$doc = new Document(1);
$data = ['Первый абзац', 'Второй абзац'];
echo $doc->getFormat() . PHP_EOL . $doc->render($data);
echo $doc->getPlainFormat() . PHP_EOL . $doc->renderPlain($data) . PHP_EOL;
echo 'ID: ' . $doc->getId() . PHP_EOL;
$doc->printLabel();
