<?php
declare(strict_types=1);

// Name: Acheampong Desiree Kurang
// Student ID: 22481047
// Question: 3 - Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}