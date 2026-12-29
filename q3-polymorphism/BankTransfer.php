<?php
declare(strict_types=1);
// Name: Acheampong Desiree Kurang
// Student ID: 22481047
// Question: 3 - Polymorphism

class BankTransfer implements PaymentMethod
{
    private const FLAT_FEE = 3.50;

    public function __construct(private readonly string $bankName)
    {
        if (trim($bankName) === '') {
            throw new InvalidArgumentException('Bank name must not be empty.');
        }
    }

    public function getName(): string
    {
        return 'Bank Transfer (' . trim($this->bankName) . ')';
    }

    public function getFee(float $amount): float
    {
        return self::FLAT_FEE;
    }
}