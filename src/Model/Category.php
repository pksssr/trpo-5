<?php
declare(strict_types=1);
final class Category
{
    public function __construct(private int $id, private string $name)
    {
        if ($id < 1) throw new InvalidArgumentException('ID категории должен быть положительным.');
        if (trim($name) === '') throw new InvalidArgumentException('Название категории не может быть пустым.');
        $this->name = trim($name);
    }
    public function id(): int { return $this->id; }
    public function name(): string { return $this->name; }
    public function label(): string { return $this->name . ' (#' . $this->id . ')'; }
}
