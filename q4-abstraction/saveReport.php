<?php

declare(strict_types=1);

// Name: Boansi Prince Agyei
// ID: 22444954
// Q4 - Abstraction

require_once "Exportable.php";

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    $folder = "output";

    if (!is_dir($folder)) {
        mkdir($folder);
    }

    $filename = $basename . "." .
        $e->getFileExtension();

    $filepath = $folder . "/" . $filename;

    file_put_contents(
        $filepath,
        $e->export($rows)
    );

    return $filepath;
}
