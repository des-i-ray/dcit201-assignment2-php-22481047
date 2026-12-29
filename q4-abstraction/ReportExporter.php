<?php
declare(strict_types=1);
// Name: Acheampong Desiree Kurang
// Student ID: 22481047
// Question: 4 - Abstraction

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected readonly string $title,
        protected readonly string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return 'Records: ' . $count . ' | ' . $this->stamp($this->date);
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     */
    final public function export(array $rows): string
    {
        if ($rows === []) {
            throw new InvalidArgumentException('There are no rows to export.');
        }

        $columns = array_keys(reset($rows));
        $lines = [$this->formatHeader($columns)];
        foreach ($rows as $row) {
            $ordered = [];
            foreach ($columns as $column) {
                $ordered[$column] = $row[$column] ?? '';
            }
            $lines[] = $this->formatRow($ordered);
        }
        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}