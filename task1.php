<?php

class Fraction {
    private $numerator;
    private $denominator;
//создание дроби, защита от деления на 0
    const DEFAULT_DENOMINATOR = 1;

    public function __construct($numerator, $denominator) {
        $this->numerator = $numerator;

        if ($denominator == 0) {
            echo "Предупреждение: знаменатель не может быть равен 0. Установлено значение по умолчанию.\n";
            $this->denominator = self::DEFAULT_DENOMINATOR;
        } else {
            $this->denominator = $denominator;
        }
    }
//дробь а текст
    public function __toString() {
        return $this->numerator . "/" . $this->denominator;
    }

    public function toDecimal() {
        return round($this->numerator / $this->denominator, 2);
    }
//ерехватывает попытки прочитать закрытые (private) или несуществующие свойства
    public function __get($name) {
        switch ($name) {
            case "decimal":
                return $this->toDecimal();
            case "numerator":
                return $this->numerator;
            case "denominator":
                return $this->denominator;
            default:
                return "нет такого свойства";
        }
    }
}

$f1 = new Fraction(3, 4);
$f2 = new Fraction(10, 0);

echo $f1 . " = " . $f1->decimal . "\n";
echo $f2 . " = " . $f2->decimal . "\n";

?>
