<?php

declare(strict_types=1);

// Name: Boansi Prince Agyei
// ID: 22444954
// Q3 - Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
