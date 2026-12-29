<?php

declare(strict_types=1);

// Name: Boansi Prince Agyei
// ID: 22444954
// Q3 - Polymorphism

require_once "PaymentMethod.php";

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    $total = $amount + $fee;

    return sprintf(
        "Payment: %s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}
