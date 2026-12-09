<?php
trait DiscountableTrait {
    abstract public function getBasePrice(): float; // класс обязан реализовать
    protected float $discountPercent = 0;

    public function setDiscount(float $percent): void {
        if ($percent < 0 || $percent > 90) throw new InvalidArgumentException('Скидка 0–90%');
        $this->discountPercent = $percent;
    }

    public function getFinalPrice(): float {
        return $this->getBasePrice() * (1 - $this->discountPercent / 100);
    }

    public function getDiscountInfo(): string {
        return sprintf("Скидка %.0f%%: %.2f руб. → %.2f руб.",
            $this->discountPercent, $this->getBasePrice(), $this->getFinalPrice());
    }
}

class Course {
    use DiscountableTrait;
    public function __construct(private float $price) {}
    public function getBasePrice(): float { return $this->price; }
}

class Subscription {
    use DiscountableTrait;
    public function __construct(private float $monthly, private int $months) {}
    public function getBasePrice(): float { return $this->monthly * $this->months; }
}

$course = new Course(5000);
$sub = new Subscription(500, 12);
$course->setDiscount(10);
$sub->setDiscount(20);
echo $course->getDiscountInfo() . PHP_EOL;
echo $sub->getDiscountInfo() . PHP_EOL;

// Обработка невалидной скидки
try { $course->setDiscount(95); } catch (InvalidArgumentException $e) { echo 'Ошибка: ' . $e->getMessage() . PHP_EOL; }

// Проверка подключения трейта
print_r(class_uses($course));
print_r(class_uses($sub));
