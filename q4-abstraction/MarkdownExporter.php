<?php
declare(strict_types=1);
// Name: Acheampong Desiree Kurang
// Student ID: 22481047
// Question: 4 - Abstraction

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return '# ' . $this->title . "\n\n"
            . $this->line($columns) . "\n"
            . $separator;
    }

    protected function formatRow(array $row): string
    {
        return $this->line($row);
    }

    protected function formatFooter(int $count): string
    {
        return "\n_" . parent::formatFooter($count) . '_';
    }

    private function line(array $values): string
    {
        $cells = array_map(
            fn ($v) => str_replace(['|', "\r", "\n"], ['\\|', ' ', ' '], (string) $v),
            $values
        );
        return '| ' . implode(' | ', $cells) . ' |';
    }
}