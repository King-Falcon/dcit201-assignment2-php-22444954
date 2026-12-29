<?php

declare(strict_types=1);

// Name: Boansi Prince Agyei
// ID: 22444954
// Q4 - Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
