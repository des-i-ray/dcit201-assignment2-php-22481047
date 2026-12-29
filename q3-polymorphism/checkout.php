<?php
declare(strict_types=1);
// Name: Acheampong Desiree Kurang
// Student ID: 22481047
// Question: 3 - Polymorphism


function checkout(PaymentMethod $method, float $amount): string
{
    ($amount > 0 && is_finite($amount))
        || throw new InvalidArgumentException('Amount must be more than 0.');

    $fee = $method->getFee($amount);

    return sprintf(
        'Amount: GHS %.2F | Method: %s | Fee: GHS %.2F | Total: GHS %.2F',
        $amount,
        $method->getName(),
        $fee,
        $amount + $fee
    );
}