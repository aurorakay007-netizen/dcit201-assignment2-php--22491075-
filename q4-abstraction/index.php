/*  NAME: Affram Kelvin Augustine Selorm
STUDENT ID: 22491075
QUESTION: 4
*/

<?php

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

$rows = [
    ['Student ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['Student ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['Student ID' => '10000003', 'Name' => 'Efua Owusu', 'Score' => 64],
];

$date = date('Y-m-d');
$exporters = [
    new CsvExporter('Lab Scores', $date),
    new MarkdownExporter('Lab Scores', $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved: ' . saveReport($exporter, $rows, 'lab_scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Lab Scores', $date);
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
