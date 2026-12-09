<?php
trait HtmlRenderTrait {
    public function render(array $data): string {
        return implode('', array_map(fn($el) => "<p>$el</p>", $data));
    }
    public function getFormat(): string { return 'HTML'; }
}

trait PlainRenderTrait {
    public function render(array $data): string { return implode("\n", $data); }
    public function getFormat(): string { return 'Plain text'; }
}

trait IdentifiableTrait {
    abstract public function getId(): int; // класс обязан реализовать
    public function getLabel(): string { return "Объект #{$this->getId()}"; }
}

class Document {
    use HtmlRenderTrait, PlainRenderTrait, IdentifiableTrait {
        // Разрешение конфликтов: HTML — основной, Plain — под псевдонимом
        HtmlRenderTrait::render insteadof PlainRenderTrait;
        PlainRenderTrait::render as renderPlain;

        HtmlRenderTrait::getFormat insteadof PlainRenderTrait;
        PlainRenderTrait::getFormat as getPlainFormat;

        // Изменение видимости метода трейта
        IdentifiableTrait::getLabel as private;
    }

    public function __construct(private int $id) {}
    public function getId(): int { return $this->id; }

    // Публичный обёрточный метод
    public function printLabel(): string { return $this->getLabel(); }
}

$doc = new Document(42);
echo $doc->render(['a', 'b']) . PHP_EOL;      // HTML-версия
echo $doc->renderPlain(['a', 'b']) . PHP_EOL; // текстовая версия
echo $doc->getFormat() . PHP_EOL;             // HTML
echo $doc->getPlainFormat() . PHP_EOL;        // Plain text
echo $doc->printLabel() . PHP_EOL;

/*
Почему без insteadof код не скомпилируется?:
При подключении двух трейтов с одинаковыми именами методов PHP не знает, какой из них использовать - возникает конфликт. 
insteadof явно указывает, какой трейт имеет приоритет.

Почему трейт может объявлять абстрактный метод?:
Трейт - это не самостоятельный тип, а "встраиваемый" фрагмент кода.
Абстрактный метод в трейте - это контракт для класса, который его использует:
класс обязан предоставить реализацию, иначе будет ошибка компиляции.
*/