<?php
abstract class Figure {
    abstract public function area(): float;
    abstract public function perimeter(): float;

    public function info(): string {
        return sprintf("[%s]: S = %.2f, P = %.2f", static::class, $this->area(), $this->perimeter());
    }

    // Сравнение фигур по площади для usort
    public static function compareByArea(Figure $a, Figure $b): int {
        return $a->area() <=> $b->area();
    }
}

class Square extends Figure {
    public function __construct(private float $side) {}
    public function area(): float { return $this->side ** 2; }
    public function perimeter(): float { return 4 * $this->side; }
}

class Triangle extends Figure {
    public function __construct(private float $a, private float $b, private float $c) {}
    public function area(): float {
        $p = ($this->a + $this->b + $this->c) / 2; // полупериметр
        return sqrt($p * ($p - $this->a) * ($p - $this->b) * ($p - $this->c)); // формула Герона
    }
    public function perimeter(): float { return $this->a + $this->b + $this->c; }
}

class Circle extends Figure {
    public function __construct(private float $radius) {}
    public function area(): float { return M_PI * $this->radius ** 2; }
    public function perimeter(): float { return 2 * M_PI * $this->radius; }
}

$figures = [new Circle(3), new Square(4), new Triangle(3, 4, 5), new Circle(1)];
// Сортировка по площади через статический метод
usort($figures, [Figure::class, 'compareByArea']);
foreach ($figures as $f) echo $f->info() . PHP_EOL;

// new Figure(); // Ошибка: нельзя создать экземпляр абстрактного класса