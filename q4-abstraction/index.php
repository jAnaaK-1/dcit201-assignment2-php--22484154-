// Jethro Adjei-Anim
// 22484154
// q4 - Abstraction

<?php

declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student ID' => '10912345', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['Student ID' => '10923456', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['Student ID' => '10934567', 'Name' => 'Esi Owusu', 'Score' => 64],
];

$date = date('Y-m-d');

$exporters = [
    new CsvExporter('Lab Scores', $date),
    new MarkdownExporter('Lab Scores', $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab_scores') . PHP_EOL . PHP_EOL;
}

try {
    /** @disregard */
    new ReportExporter('Lab Scores', $date);
} catch (Error $e) {
    echo "Error: {$e->getMessage()}" . PHP_EOL;
}