<?php
declare(strict_types=1);
// Name: Acheampong Desiree Kurang
// Student ID: 22481047
// Question: 3 - Polymorphism

class MobileMoney implements PaymentMethod
{
    private const FEE_RATE = 0.01;   // 1%

    public function __construct(
        private readonly Network $network,
        private readonly string $phone
    ) {
        if (!preg_match('/^0[0-9]{9}$/D', $phone)) {
            throw new InvalidArgumentException('Phone number must be 10 digits starting with 0.');
        }
    }

    public function getName(): string
    {
       return sprintf('Mobile Money (%s)', $this->network->value);
    }

    public function getFee(float $amount): float
    {
        return round($amount * self::FEE_RATE, 2);
    }
}