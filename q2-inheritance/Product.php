<?php
// Name: Acheampong Desiree Kurang
// Student ID: 22481047
// Question: 2 - Inheritance

declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
        if ($price < 0) {
            throw new InvalidArgumentException('Price must not be negative.');
        }
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function applyDiscount(float $percent): void
    {
        if (is_nan($percent) || $percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100 percent.');
        }
        $this->price = round($this->price * (1 - $percent / 100), 2);
    }

    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2F', $this->name, $this->sku, $this->price);
    }
}