<?php
interface NotificationInterface {
    public const MAX_LENGTH = 250;
    public function send(string $recipient, string $message): bool;
    public function getChannelName(): string;
}

class EmailNotification implements NotificationInterface {
    public function send(string $recipient, string $message): bool {
        return str_contains($recipient, '@') && strlen($message) <= self::MAX_LENGTH;
    }
    public function getChannelName(): string { return 'Email'; }
}

class SmsNotification implements NotificationInterface {
    public function send(string $recipient, string $message): bool {
        return str_starts_with($recipient, '+') && strlen($message) <= 70;
    }
    public function getChannelName(): string { return 'SMS'; }
}

class PushNotification implements NotificationInterface {
    public function send(string $recipient, string $message): bool {
        return true; // всегда успешно, сообщение обрежется ниже
    }
    public function getChannelName(): string { return 'Push'; }
}

class NotificationService {
    // Рассылка по всем каналам с отчётом
    public function sendAll(array $channels, string $recipient, string $message): void {
        foreach ($channels as $ch) {
            $name = $ch->getChannelName();
            // Обрезаем сообщение для Push до лимита
            $msg = ($ch instanceof PushNotification) ? substr($message, 0, NotificationInterface::MAX_LENGTH) : $message;
            $ok = $ch->send($recipient, $msg);
            echo "$name: " . ($ok ? 'успешно' : 'ошибка (не соответствует ограничениям канала)') . PHP_EOL;
        }
    }
}

$service = new NotificationService();
$channels = [new EmailNotification(), new SmsNotification(), new PushNotification()];
$short = 'Привет!';
$long = str_repeat('A', 300);
echo "--- Короткое сообщение ---" . PHP_EOL;
$service->sendAll($channels, 'user@mail.com', $short);
echo "--- Длинное сообщение ---" . PHP_EOL;
$service->sendAll($channels, 'user@mail.com', $long);