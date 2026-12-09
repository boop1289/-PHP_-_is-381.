<?php
declare(strict_types=1);
// Розенберг Денис, ИС-381
// Разбиваем UTF-8 строку на символы без установки mbstring.
function chars(string $text): array { return preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY); }
interface NotificationInterface {
    public const MAX_LENGTH = 250;
    public function send(string $recipient, string $message): bool;
    public function getChannelName(): string;
}
class EmailNotification implements NotificationInterface {
    public function getChannelName(): string { return 'Email'; }
    public function send(string $recipient, string $message): bool {
        return str_contains($recipient, '@') && count(chars($message)) <= self::MAX_LENGTH;
    }
}
class SmsNotification implements NotificationInterface {
    public function getChannelName(): string { return 'SMS'; }
    public function send(string $recipient, string $message): bool {
        return str_starts_with($recipient, '+') && count(chars($message)) <= 70;
    }
}
class PushNotification implements NotificationInterface {
    public function getChannelName(): string { return 'Push'; }
    public function send(string $recipient, string $message): bool {
        $message = implode('', array_slice(chars($message), 0, self::MAX_LENGTH));
        echo 'Push-сообщение: ' . $message . PHP_EOL;
        return true;
    }
}
class NotificationService {
    public function sendAll(array $channels, string $recipient, string $message): void {
        foreach ($channels as $channel) {
            $success = $channel->send($recipient, $message);
            $reason = '';
            if (!$success) {
                if ($channel instanceof EmailNotification) {
                    $reason = !str_contains($recipient, '@') ? 'нет символа @' : 'сообщение длиннее 250 символов';
                } elseif ($channel instanceof SmsNotification) {
                    $reason = !str_starts_with($recipient, '+') ? 'номер не начинается с +' : 'сообщение длиннее 70 символов';
                }
            }
            echo $channel->getChannelName() . ': ' . ($success ? 'успешно' : 'ошибка: ' . $reason) . PHP_EOL;
        }
    }
}
// Отправка моделируется, реальные сообщения не отправляются.
$channels = [new EmailNotification(), new SmsNotification(), new PushNotification()];
$service = new NotificationService();
$service->sendAll($channels, 'user@mail.com', 'Привет!');
$service->sendAll($channels, '+79001234567', 'Привет!');
$service->sendAll($channels, 'user@mail.com', str_repeat('А', 260));
$service->sendAll($channels, '+79001234567', str_repeat('А', 80));
