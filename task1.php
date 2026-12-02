
<?php

class Book {
    public $title;
    public $author;
    private $year;
    private $pages;
//шаблон для создания книг
    public function __construct($title, $author, $year, $pages) {
        $this->title = $title;
        $this->author = $author;
        $this->pages = $pages;
        $this->setYear($year); // для проверки года, перенаправляет в др функцию
    }

    public function getYear() {
        return $this->year;
    }

    public function setYear($y) {
        if ($y < 1450 || $y > date("Y")) {
            $this->year = 0;
        } else {
            $this->year = $y; //сохраняем проверенное число
        }
    }

    public function getInfo() {
        return '"' . $this->title . '", ' . $this->author . ', ' . $this->year . ' г., ' . $this->pages . ' стр.';
    }

    public function isThick() {
        if ($this->pages > 500) {
            return true;
        } else {
            return false;
        }
    }
}

$book1 = new Book("Война и мир", "Л. Н. Толстой", 1869, 1225);
$book2 = new Book("Унесенные ветром", "Маргарет Митчел", 1000, 160);
echo $book1->getInfo();
if ($book1->isThick()) {
    echo " — объёмное издание";
}
echo "\n";
echo $book2->getInfo();
if ($book2->isThick()) {
    echo " — объёмное издание";
}
?>
