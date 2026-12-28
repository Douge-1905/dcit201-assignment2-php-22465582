<?php
// Name: Opoku Sampene Douglas | Student ID: 22465582 | Question 4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student ID' => '10234567', 'Name' => 'Ama Mensah', 'Lab 1' => 18, 'Lab 2' => 17, 'Total' => 35],
    ['Student ID' => '10234568', 'Name' => 'Kofi Boateng', 'Lab 1' => 15, 'Lab 2' => 19, 'Total' => 34],
    ['Student ID' => '10234569', 'Name' => 'Efua Owusu', 'Lab 1' => 20, 'Lab 2' => 16, 'Total' => 36],
    ['Student ID' => '10234570', 'Name' => 'Yaw Darko', 'Lab 1' => 12, 'Lab 2' => 14, 'Total' => 26],
];

$title = 'DCIT 201 Lab Scores';
$date = '2026-12-28';

// Both are used through the same Exportable type.
$exporters = [
    new CsvExporter($title, $date),
    new MarkdownExporter($title, $date),
];

foreach ($exporters as $exporter) {
    echo '--- ' . get_class($exporter) . ' (.' . $exporter->getFileExtension() . ') ---' . PHP_EOL;
    echo $exporter->export($rows);
    echo 'Saved to: ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

echo '--- Trying to instantiate the abstract class ---' . PHP_EOL;
try {
    $report = new ReportExporter($title, $date);
    echo '[FAIL] ReportExporter was instantiated' . PHP_EOL;
} catch (Error $e) {
    echo '[PASS] ' . $e->getMessage() . PHP_EOL;
}
