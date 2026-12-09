<?php
interface ValidatorInterface {
    public function validate(mixed $value): bool;
    public function getErrorMessage(): string;
}

interface NamedInterface {
    public function getName(): string;
}

class MinLengthValidator implements ValidatorInterface, NamedInterface {
    private string $error = '';
    public function __construct(private int $min) {}
    public function validate(mixed $value): bool {
        if (!is_string($value) || strlen($value) < $this->min) {
            $this->error = "Минимальная длина {$this->min}";
            return false;
        }
        return true;
    }
    public function getErrorMessage(): string { return $this->error; }
    public function getName(): string { return 'MinLength'; }
}

class RangeValidator implements ValidatorInterface, NamedInterface {
    private string $error = '';
    public function __construct(private float $min, private float $max) {}
    public function validate(mixed $value): bool {
        if (!is_numeric($value) || $value < $this->min || $value > $this->max) {
            $this->error = "Диапазон [{$this->min}, {$this->max}]";
            return false;
        }
        return true;
    }
    public function getErrorMessage(): string { return $this->error; }
    public function getName(): string { return 'Range'; }
}

class EmailValidator implements ValidatorInterface, NamedInterface {
    private string $error = '';
    public function validate(mixed $value): bool {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->error = 'Некорректный email';
            return false;
        }
        return true;
    }
    public function getErrorMessage(): string { return $this->error; }
    public function getName(): string { return 'Email'; }
}

// Прогон значения через цепочку валидаторов
function runValidation(array $validators, mixed $value): bool {
    $ok = true;
    foreach ($validators as $v) {
        $res = $v->validate($value);
        echo $v->getName() . ': ' . ($res ? 'OK' : 'FAIL — ' . $v->getErrorMessage()) . PHP_EOL;
        if (!$res) $ok = false;
    }
    return $ok;
}

echo "--- Логин 'abc' ---" . PHP_EOL;
runValidation([new MinLengthValidator(5)], 'abc');
echo "--- Возраст 25 ---" . PHP_EOL;
runValidation([new RangeValidator(18, 99)], 25);
echo "--- Возраст 15 ---" . PHP_EOL;
runValidation([new RangeValidator(18, 99)], 15);
echo "--- Email 'bad' ---" . PHP_EOL;
runValidation([new EmailValidator()], 'bad');
echo "--- Email 'a@b.ru' ---" . PHP_EOL;
runValidation([new EmailValidator()], 'a@b.ru');