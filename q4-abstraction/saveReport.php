<?php
declare(strict_types=1);
// Name: Acheampong Desiree Kurang
// Student ID: 22481047
// Question: 4 - Abstraction

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!preg_match('/^[A-Za-z0-9_-]+$/D', $basename)) {
        throw new InvalidArgumentException('Base name may only contain letters, digits, _ and -.');
    }

    $dir = __DIR__ . '/output';
    if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
        throw new RuntimeException("Could not create the folder: $dir");
    }

    $path = $dir . '/' . $basename . '.' . $e->getFileExtension();
    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException("Could not write the file: $path");
    }
    return $path;
}