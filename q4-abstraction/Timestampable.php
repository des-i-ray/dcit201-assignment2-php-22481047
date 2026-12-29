<?php
declare(strict_types=1);
// Name: Acheampong Desiree Kurang
// Student ID: 22481047
// Question: 4 - Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}