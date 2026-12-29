<?php

declare(strict_types=1);

// Name: Boansi Prince Agyei
// ID: 22444954
// Q4 - Abstraction

require_once "ReportExporter.php";

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", $row);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
