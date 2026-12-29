<?php
declare(strict_types=1);
// Name: Acheampong Desiree Kurang
// Student ID: 22481047
// Question: 4 - Abstraction

interface Exportable
{
    /** @param array<int, array<string, mixed>> $rows */
    public function export(array $rows): string;

    public function getFileExtension(): string;
}