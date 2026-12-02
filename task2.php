<?php

class GameCharacter {
    const MAX_HP = 100;
    const MIN_DAMAGE = 5;
    const MAX_DAMAGE = 25;

    private $name;
    private $hp;
    private $level;
    private $log = [];

    public function __construct($name) {
        $this->name = $name;
        $this->hp = self::MAX_HP;
        $this->level = 1;
        $this->log[] = "Создан персонаж {$this->name}";
    }
//метод получения урона
    public function takeDamage($dmg) {
        $this->hp -= $dmg;
        if ($this->hp < 0) {
            $this->hp = 0;
        }
        $this->log[] = "Получен урон: $dmg. Текущее HP: {$this->hp}";
    }
//метод лечения
    public function heal($amount) {
        $this->hp += $amount;
        if ($this->hp > self::MAX_HP) {
            $this->hp = self::MAX_HP;
        }
        $this->log[] = "Лечение на $amount. Текущее HP: {$this->hp}";
    }
//метод повышения уровня персонажа
    public function levelUp() {
        $this->level++;
        $this->log[] = "Уровень повышен до {$this->level}";
    }
//вывод объекта
    public function __toString() {
        return "Герой {$this->name}: HP {$this->hp}/" . self::MAX_HP . ", уровень {$this->level}";
    }
//перехватывает вывод несуществующих методов
    public function __call($name, $args) {
        if (str_starts_with($name, "attackWith")) {
            $weapon = substr($name, 10);
            $damage = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);
            $enemy = $args[0] ?? "противника";
            $this->log[] = "Атака оружием $weapon ($enemy): урон $damage";
        } else {
            echo "Такой способности нет
\n";
        }
    }
//ввод всех записей журнала в ввиде нумеованного штмл списка
    public function printLog() {
        echo "<ol>\n";
        foreach ($this->log as $entry) {
            echo "<li>$entry</li>\n";
        }
        echo "</ol>\n";
    }
}

$hero = new GameCharacter("Артур");

$hero->attackWithSword("Гоблин");
$hero->attackWithBow("Орк");
$hero->attackWithMagic("Дракон");

$hero->takeDamage(40);
$hero->heal(20);
$hero->levelUp();

echo $hero . "
\n";
$hero->printLog();

?>
