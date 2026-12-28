<?php
declare(strict_types=1);

/*
 * Name: Samuel osei
 * Student ID: 22467897
 * Question 4: Abstraction (Report Exporters) - test program
 */
require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['student_id' => '22457035', 'name' => 'Sampana Ebenezer Kwabena', 'lab1' => 18, 'lab2' => 17.5, 'lab3' => 20],
    ['student_id' => '22457036', 'name' => 'Kojo Danquah', 'lab1' => 15, 'lab2' => 12, 'lab3' => 16],
    ['student_id' => '22457037', 'name' => 'Owusu, Adjoa', 'lab1' => 19, 'lab2' => 18, 'lab3' => 17.5],
    ['student_id' => '22457038', 'name' => 'Kwesi "YJ" Osei', 'lab1' => 11, 'lab2' => 14, 'lab3' => 13],
];

$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-23');
$markdown = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-23');

echo '--- CSV ---' . PHP_EOL;
echo $csv->export($rows);

echo PHP_EOL . '--- Markdown ---' . PHP_EOL;
echo $markdown->export($rows);

echo PHP_EOL . '--- Saving the files ---' . PHP_EOL;
echo 'Saved: ' . saveReport($csv, $rows, 'lab-scores') . PHP_EOL;
echo 'Saved: ' . saveReport($markdown, $rows, 'lab-scores') . PHP_EOL;

echo PHP_EOL . '--- Things that must fail ---' . PHP_EOL;

try {
    $report = new ReportExporter('Test', '2026-12-23');
    echo 'Created a ReportExporter - unexpected!' . PHP_EOL;
} catch (Error $e) {
    echo 'new ReportExporter(): ' . $e->getMessage() . PHP_EOL;
}

try {
    $csv->export([]);
    echo 'Exported no rows - unexpected!' . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo 'Export with no rows: ' . $e->getMessage() . PHP_EOL;
}
