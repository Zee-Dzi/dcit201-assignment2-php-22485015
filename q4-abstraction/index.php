<?php
declare(strict_types=1);

// Zelda Dzifa Sefordzi
// 22485015
// Question 4

require_once __DIR__ . '/Exporters.php';

$rows = [
    ['Student ID' => '11111111', 'Name' => 'Ama', 'Score' => 85],
    ['Student ID' => '22222222', 'Name' => 'Kofi', 'Score' => 72],
    ['Student ID' => '33333333', 'Name' => 'Esi', 'Score' => 64],
];

$exporters = [
    new CsvExporter('Lab Scores', date('Y-m-d')),
    new MarkdownExporter('Lab Scores', date('Y-m-d')),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Lab Scores', date('Y-m-d'));
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}