<?php
declare(strict_types=1);

/*
 * Name: Samuel osei
 * Student ID: 22467897
 * Question 4: Abstraction (Report Exporters)
 */
require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        return '# ' . $this->title . "\n\n"
            . $this->makeRow($columns) . "\n"
            . $this->makeRow(array_fill(0, count($columns), '---'));
    }

    protected function formatRow(array $row): string
    {
        return $this->makeRow($row);
    }

    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    private function makeRow(array $values): string
    {
        $cells = [];
        foreach ($values as $value) {
            $cells[] = str_replace('|', '\\|', (string) $value);
        }
        return '| ' . implode(' | ', $cells) . ' |';
    }
}
