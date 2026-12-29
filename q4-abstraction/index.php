<?php
declare(strict_types=1);
// Name: Acheampong Desiree Kurang
// Student ID: 22481047
// Question: 4 - Abstraction

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}

$title = 'DCIT 201 Lab Scores';
$date  = '2026-12-29';

$rows = [
    ['student_id' => '10987654', 'name' => 'Ama Mensah',     'lab1' => 18.5, 'lab2' => 17.0, 'total' => 35.5],
    ['student_id' => '10987655', 'name' => 'Boateng, Kofi',  'lab1' => 15.0, 'lab2' => 19.5, 'total' => 34.5],
    ['student_id' => '10987656', 'name' => 'Efua "Fifi" Quaye', 'lab1' => 20.0, 'lab2' => 18.0, 'total' => 38.0],
];

$exporters = [
    new CsvExporter($title, $date),
    new MarkdownExporter($title, $date),
];

foreach ($exporters as $exporter) {
    echo '=== ' . get_class($exporter) . ' (.' . $exporter->getFileExtension() . ') ===' . PHP_EOL;
    echo $exporter->export($rows) . PHP_EOL;

    $path = saveReport($exporter, $rows, 'lab_scores');
    echo 'Saved: output/' . basename($path) . ' (' . filesize($path) . ' bytes)' . PHP_EOL . PHP_EOL;
}

echo '=== try/catch checks ===' . PHP_EOL;

try {
    $r = new ReportExporter($title, $date);
    echo 'Created an abstract class (this should not happen)' . PHP_EOL;
} catch (Error $e) {
    echo 'new ReportExporter failed: ' . $e->getMessage() . PHP_EOL;
}

try {
    (new CsvExporter($title, $date))->export([]);
} catch (InvalidArgumentException $e) {
    echo 'Empty export rejected: ' . $e->getMessage() . PHP_EOL;
}

try {
    saveReport($exporters[0], $rows, '../escape');
} catch (InvalidArgumentException $e) {
    echo 'Bad file name rejected: ' . $e->getMessage() . PHP_EOL;
}

echo 'export() is final: ' . ((new ReflectionMethod(ReportExporter::class, 'export'))->isFinal() ? 'yes' : 'no') . PHP_EOL;