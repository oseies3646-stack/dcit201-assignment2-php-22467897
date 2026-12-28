<?php
declare(strict_types=1);

/*
 * Name: Samuel osei
 * Student ID: 22467897
 * Question 4: Abstraction (Report Exporters)
 */
require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date,
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return $count . ' records. ' . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if (count($rows) === 0) {
            throw new InvalidArgumentException('There are no rows to export.');
        }
        $rows = array_values($rows);

        $lines = [$this->formatHeader(array_keys($rows[0]))];
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}
