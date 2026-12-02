<?php
class Product {
    public $name;
    public $price;
    public function __construct($name, $price) {
        $this->name = $name;
        $this->price = $price;
    }
}

class Cart {
    private $items = []; //корзина
    public static $totalCarts = 0;
    public function __construct() {
        self::$totalCarts++;
    }

    public function addProduct(Product $p) { //добавление товара только через product
        $this->items[] = $p;
    }

    public function getTotal() {
        $sum = 0;
        foreach ($this->items as $item) { //проходим по всем товарам
            $sum += $item->price;
        }
        return $sum;
    }

    public function getCount() {
        return count($this->items);
    }

    public function printReceipt() {
        echo "ЧЕК \n";
        foreach ($this->items as $item) { //из корзины в переменную
            echo $item->name . " — " . $item->price . " руб.\n";
        }
        
        $total = $this->getTotal();
        echo "Количество товаров: " . $this->getCount() . "\n";
        echo "Сумма: " . $total . " руб.\n";

        if ($total > 10000) {
            $discount = $total * 0.05;
            $finalTotal = $total - $discount;
            echo "Скидка 5%: -" . $discount . " руб.\n";
            echo "Итого со скидкой: " . $finalTotal . " руб.\n";
        }
    }
}

$p1 = new Product("Ноутбук", 45000);
$p2 = new Product("Мышь", 1500);
$p3 = new Product("Клавиатура", 3500);

$cart = new Cart();
$cart->addProduct($p1);
$cart->addProduct($p2);
$cart->addProduct($p3);

echo "Всего создано корзин: " . Cart::$totalCarts;

?>
