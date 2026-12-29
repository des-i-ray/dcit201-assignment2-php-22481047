<?php
// Name: Acheampong Desiree Kurang
// Student ID: 22481047
// Question: 2 - Inheritance

declare(strict_types=1);

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
        if ($warrantyMonths < 0) {
            throw new InvalidArgumentException('Warranty must not be negative.');
        }
    }

    #[\Override]
    public function getSummary(): string
    {
        return parent::getSummary() . ' - Warranty: ' . $this->warrantyMonths . ' months';
    }
}