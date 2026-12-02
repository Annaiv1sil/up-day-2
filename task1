<?php

/* Интерфейс для домашних питомцев */
interface Pet {
    public function play();
}

/* Базовый абстрактный класс для всех животных */
abstract class Animal {
    public function __construct(protected string $name) {}

    abstract public function makeSound();

    public function introduce() {
        echo "Меня зовут {$this->name}, и я говорю: {$this->makeSound()}\n";
    }
}

/* Классы конкретных животных */
class Dog extends Animal implements Pet {
    public function makeSound() { return "Гав!"; }
    public function play() { echo "{$this->name} приносит мяч\n"; }
}

class Cat extends Animal implements Pet {
    public function makeSound() { return "Мяу!"; }
    public function play() { echo "{$this->name} играет с фантиком\n"; }
}

class Cow extends Animal {
    public function makeSound() { return "Му-у!"; }
}

/* Создаём зоопарк */
$animals = [new Dog("Собака"), new Cat("Кот"), new Cow("Корова")];

/* Знакомимся со всеми */
foreach ($animals as $a) $a->introduce();

/* Играем только с теми, кто реализует интерфейс Pet */
foreach ($animals as $a) {
    if ($a instanceof Pet) $a->play();
}
