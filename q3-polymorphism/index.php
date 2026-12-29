<?php

declare(strict_types=1);

// Name: Boansi Prince Agyei
// ID: 22444954
// Q3 - Polymorphism

require_once "Network.php";
require_once "PaymentMethod.php";
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";
require_once "checkout.php";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;
$totalFees = 0;

echo "\nCheckout Payment Methods\n";

foreach ($payments as $payment) {

    echo checkout($payment, $amount) . "\n";

    $totalFees += $payment->getFee($amount);
}

echo "\nTotal Fees: GHS " .
    number_format($totalFees, 2) . "\n";

echo "\nTesting Invalid Mobile Money Number\n";

try {

    $invalidPayment = new MobileMoney(
        Network::MTN,
        "241234567"
    );
} catch (InvalidArgumentException $e) {

    echo "Error: " . $e->getMessage();
    echo "\n";
}
