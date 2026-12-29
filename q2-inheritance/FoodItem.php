<?php
// Name: Acheampong Desiree Kurang
// Student ID: 22481047
// Question: 2 - Inheritance

declare(strict_types=1);

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate          // Y-m-d
    ) {
        parent::__construct($name, $price, $sku);
        self::parseDate($expiryDate);       // throws if the format is wrong
    }

    /** An item is expired when its expiry date is before $today (both Y-m-d). */
    public function isExpired(string $today): bool
    {
        return self::parseDate($this->expiryDate) < self::parseDate($today);
    }

    #[\Override]
    public function getSummary(): string
    {
        return parent::getSummary() . ' - Expires: ' . $this->expiryDate;
    }

    private static function parseDate(string $date): DateTimeImmutable
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $errors = DateTimeImmutable::getLastErrors();
        if ($parsed === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
            throw new InvalidArgumentException("Date must be a real date in Y-m-d format: \"$date\"");
        }
        return $parsed;
    }
}