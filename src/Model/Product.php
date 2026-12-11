<?php
declare(strict_types=1);
require_once __DIR__ . '/Category.php';
final class Product
{
    public function __construct(
        private int $id, private string $name, private float $price,
        private int $categoryId, private bool $active, private ?Category $category = null
    ) {
        if ($id < 1) throw new InvalidArgumentException('ID товара должен быть положительным.');
        if (trim($name) === '') throw new InvalidArgumentException('Название товара обязательно.');
        if (!is_finite($price) || $price < 0) throw new InvalidArgumentException('Цена должна быть неотрицательным числом.');
        if ($categoryId < 1) throw new InvalidArgumentException('ID категории должен быть положительным.');
        $this->name = trim($name);
    }
    public function id(): int { return $this->id; }
    public function name(): string { return $this->name; }
    public function price(): float { return $this->price; }
    public function categoryId(): int { return $this->categoryId; }
    public function category(): ?Category { return $this->category; }
    public function isActive(): bool { return $this->active; }
    public function belongsToCategory(int $categoryId): bool { return $this->categoryId === $categoryId; }
    public function formattedPrice(): string { return number_format($this->price, 2, ',', ' ') . ' ₽'; }
    public function priceWithDiscount(float $percent): float
    {
        if ($percent < 0 || $percent > 100) throw new InvalidArgumentException('Скидка должна быть от 0 до 100%.');
        return round($this->price * (1 - $percent / 100), 2);
    }
    public function categoryName(): string { return $this->category?->name() ?? 'Без категории'; }
}
