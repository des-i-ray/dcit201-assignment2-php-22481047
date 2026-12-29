<?php
declare(strict_types=1);
// Name: Acheampong Desiree Kurang
// Student ID: 22481047
// Question: 4 - Abstraction

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return $this->line($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->line($row);
    }

    private function line(array $values): string
    {
        return implode(',', array_map(fn ($v) => $this->field((string) $v), $values));
    }

    private function field(string $value): string
    {
        if (preg_match('/[",\r\n]/', $value)) {
            return '"' . str_replace('"', '""', $value) . '"';
        }
        return $value;
    }
}