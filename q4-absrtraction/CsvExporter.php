<?php
declare(strict_types=1);

/*
 * Name: Samuel osei
 * Student ID: 22467897
 * Question 4: Abstraction (Report Exporters)
 */
require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return $this->makeLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->makeLine($row);
    }

    private function makeLine(array $values): string
    {
        $parts = [];
        foreach ($values as $value) {
            $text = (string) $value;
            if (str_contains($text, ',') || str_contains($text, '"')) {
                $text = '"' . str_replace('"', '""', $text) . '"';
            }
            $parts[] = $text;
        }
        return implode(',', $parts);
    }
}
