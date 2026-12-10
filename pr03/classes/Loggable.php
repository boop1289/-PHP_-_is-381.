<?php
trait Loggable {
    private array $logs = [];
    public function log(string $message): void {
        $this->logs[] = date('d.m.Y H:i:s') . ' — ' . $message;
    }
    public function printLogs(): void {
        foreach ($this->logs as $log) { echo htmlspecialchars($log) . '<br>'; }
    }
}
