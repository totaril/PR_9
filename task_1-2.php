<?php
abstract class Product {
    public function __construct(protected string $title, protected float $price) {}
    abstract public function getDeliveryCost(): float;
    abstract public function getCategory(): string;

    public function getTotalPrice(): float { return $this->price + $this->getDeliveryCost(); }
    public function getTitle(): string { return $this->title; }
    public function getPrice(): float { return $this->price; }
}

class Book extends Product {
    public function getDeliveryCost(): float { return $this->price >= 1000 ? 0 : 300; }
    public function getCategory(): string { return 'Книги'; }
}

class Appliance extends Product {
    public function getDeliveryCost(): float { return max(500, $this->price * 0.05); }
    public function getCategory(): string { return 'Бытовая техника'; }
}

class DigitalProduct extends Product {
    public function getDeliveryCost(): float { return 0; }
    public function getCategory(): string { return 'Цифровой товар'; }
}

// Вывод корзины с итоговой суммой
function printCart(array $products): void {
    $total = 0;
    foreach ($products as $p) {
        $delivery = $p->getDeliveryCost();
        $sum = $p->getTotalPrice();
        $total += $sum;
        echo "{$p->getTitle()} | {$p->getCategory()} | {$p->getPrice()} | доставка: $delivery | итого: $sum \n";
    }
    echo "Общая сумма корзины: $total \n";
}

printCart([new Book('PHP 8', 800), new Appliance('Холодильник', 30000), new DigitalProduct('Лицензия', 1500)]);