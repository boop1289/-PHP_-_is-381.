<?php
declare(strict_types=1);
interface ReportFormatterInterface { public function format(array $data): string; }
interface ReportHeaderInterface {
    public const SEPARATOR = '--------------------';
    public function getHeader(): string;
}
class HtmlFormatter implements ReportFormatterInterface {
    public function format(array $data): string {
        $html = '<ul>';
        foreach ($data as $item) $html .= '<li>' . htmlspecialchars((string)$item, ENT_QUOTES, 'UTF-8') . '</li>';
        return $html . '</ul>';
    }
}
class CsvFormatter implements ReportFormatterInterface {
    public function format(array $data): string { return implode(';', $data); }
}
class SalesReport implements ReportFormatterInterface, ReportHeaderInterface {
    public function __construct(private array $sales) {}
    public function getHeader(): string { return 'Отчёт о продажах за текущий период'; }
    public function format(array $data): string {
        $lines = [];
        foreach ($data ?: $this->sales as $product => $sum) $lines[] = "Продукт: $product — сумма: $sum руб.";
        return implode(PHP_EOL, $lines);
    }
}
function renderReport(ReportFormatterInterface $report): void { echo $report->format($report instanceof SalesReport ? [] : ['Книга', 'Ручка']), PHP_EOL; }
function printHeader(ReportHeaderInterface $report): void { echo $report->getHeader(), PHP_EOL, ReportHeaderInterface::SEPARATOR, PHP_EOL; }
renderReport(new HtmlFormatter());
renderReport(new CsvFormatter());
$sales = new SalesReport(['Книга' => 1500, 'Ручка' => 300]);
printHeader($sales);
renderReport($sales);
