<?php
declare(strict_types=1);
// Name: Acheampong Desiree Kurang
// Student ID: 22481047
// Question: 3 - Polymorphism

class CardPayment implements PaymentMethod
{
    private const FEE_RATE = 0.025;  // 2.5%

    private readonly string $cardNumber;

    public function __construct(string $cardNumber)
    {
        $digits = str_replace([' ', '-'], '', $cardNumber);
        if (!preg_match('/^[0-9]{13,19}$/D', $digits)) {
            throw new InvalidArgumentException('Card number must have 13 to 19 digits.');
        }
        $this->cardNumber = $digits;
    }

    /** Only the last 4 digits are ever shown. */
    public function getName(): string
    {
        return 'Card (**** ' . substr($this->cardNumber, -4) . ')';
    }

    public function getFee(float $amount): float
    {
        return round($amount * self::FEE_RATE, 2);
    }
}