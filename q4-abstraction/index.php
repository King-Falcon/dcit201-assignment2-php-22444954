<?php

declare(strict_types=1);

// Name: Boansi Prince Agyei
// ID: 22444954
// Q4 - Abstraction

require_once "saveReport.php";
require_once "CsvExporter.php";
require_once "MarkdownExporter.php";

$rows = [
    [
        "Student ID" => "12345678",
        "Name" => "Simora Boakye",
        "DCIT 201" => 85,
        "MATH 121" => 78
    ],
    [
        "Student ID" => "23456789",
        "Name" => "Bernard Maunger",
        "DCIT 201" => 90,
        "MATH 121" => 82
    ],
    [
        "Student ID" => "34567890",
        "Name" => "Bismark Owusu",
        "DCIT 201" => 75,
        "MATH 121" => 68
    ]
];

$csv = new CsvExporter(
    "Student Lab Scores",
    date("Y-m-d")
);

$markdown = new MarkdownExporter(
    "Student Lab Scores",
    date("Y-m-d")
);

echo "\nCSV Report\n";

echo $csv->export($rows);
echo "\n";

echo "\nMarkdown Report\n";

echo $markdown->export($rows);
echo "\n";

echo "\nSaving Reports\n";


$csvPath = saveReport(
    $csv,
    $rows,
    "student_scores"
);

$markdownPath = saveReport(
    $markdown,
    $rows,
    "student_scores"
);

echo "CSV saved to: " . $csvPath . "\n";

echo "Markdown saved to: " . $markdownPath . "\n";

echo "\nTesting Abstract Class\n";

try {

    $report = new ReportExporter(
        "Test Report",
        date("Y-m-d")
    );
} catch (Error $e) {

    echo "Error: " . $e->getMessage();
    echo "\n";
}
