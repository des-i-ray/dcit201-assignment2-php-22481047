<?php
// Name: Acheampong Desiree Kurang
// Student ID: 22481047
// Question: 2 - Inheritance

declare(strict_types=1);

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
        if ($storageGb <= 0) {
            throw new InvalidArgumentException('Storage must be more than 0 GB.');
        }
    }

    public function getShortLabel(): string
    {
        return $this->name . ' ' . $this->storageGb . 'GB';
    }

    #[\Override]
    public function getSummary(): string
    {
        return parent::getSummary() . ' - Storage: ' . $this->storageGb . 'GB';
    }
}