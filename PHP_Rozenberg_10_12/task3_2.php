<?php
declare(strict_types=1);
trait JsonExportTrait {
    public function export(): string { return json_encode($this, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR); }
    public function getFormat(): string { return 'JSON'; }
}
trait XmlExportTrait {
    public function export(): string {
        $name = htmlspecialchars($this->name, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        return "<product><name>$name</name><price>$this->price</price></product>";
    }
    public function getFormat(): string { return 'XML'; }
}
trait PriceTrait {
    public function getPriceWithTax(float $tax): float { return $this->price * (1 + $tax / 100); }
}
class Product {
    use JsonExportTrait, XmlExportTrait, PriceTrait {
        JsonExportTrait::export insteadof XmlExportTrait;
        XmlExportTrait::export as exportToXml;
        JsonExportTrait::getFormat insteadof XmlExportTrait;
        XmlExportTrait::getFormat as getXmlFormat;
        JsonExportTrait::getFormat as getJsonFormat;
    }
    public function __construct(public string $name, public float $price) {}
    // Метод самого класса имеет приоритет над методом трейта.
    public function getFormat(): string { return 'Product format'; }
}
$product = new Product('Клавиатура', 2000);
echo $product->export(), PHP_EOL, $product->exportToXml(), PHP_EOL;
echo $product->getJsonFormat(), PHP_EOL, $product->getXmlFormat(), PHP_EOL, $product->getFormat(), PHP_EOL;
echo 'Цена с налогом 20%: ', $product->getPriceWithTax(20), PHP_EOL;
