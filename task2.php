<?php


/* Трейт форматирования с флагом верхнего регистра */
trait Formatter {
    public static $uppercase = false;

    public function format($text) {
        if (self::$uppercase) $text = mb_strtoupper($text);
        return "[" . date('Y-m-d H:i') . "] $text";
    }
}

/* Интерфейс уведомлений */
interface Notifiable {
    public function send($message);
    public function getChannel();
}

/* Базовый класс уведомления */
abstract class Notification implements Notifiable {
    use Formatter;

    public function __construct(protected $recipient) {}

    abstract public function send($message);

    public function log($message) {
        echo $this->format("[{$this->getChannel()}] ({$this->recipient}): $message") . "\n";
    }
}

/* Классы-потомки для разных каналов */
class EmailNotification extends Notification {
    public function getChannel() { return "Email"; }
    public function send($message) { echo "Письмо отправлено на {$this->recipient}\n"; }
}

class SmsNotification extends Notification {
    public function getChannel() { return "SMS"; }
    public function send($message) { echo "SMS отправлено на {$this->recipient}\n"; }
}

class PushNotification extends Notification {
    public function getChannel() { return "Push"; }
    public function send($message) { echo "Push отправлен пользователю {$this->recipient}\n"; }
}

/* Функция массовой рассылки */
function notifyAll(array $channels, $message) {
    foreach ($channels as $ch) {
        $ch->send($message);
        $ch->log($message);
    }
}

/* Демонстрация работы */
$channels = [
    new EmailNotification("student@mail.ru"),
    new SmsNotification("+79991234567"),
    new PushNotification("id_42")
];

Notification::$uppercase = true; // Включаем заглавные буквы (на отлично)
notifyAll($channels, "Завтра переносится пара по информатике");
?>

