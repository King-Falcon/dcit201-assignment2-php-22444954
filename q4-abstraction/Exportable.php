<?php

declare(strict_types=1);

// Name: Boansi Prince Agyei
// ID: 22444954
// Q4 - Abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
