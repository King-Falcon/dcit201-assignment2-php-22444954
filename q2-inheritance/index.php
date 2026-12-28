<?php

declare(strict_types=1);

// Name: Boansi Prince Agyei
// ID: 22444954
// Q2 - Inheritance

require_once "Product.php";
require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

echo "\nCampus Shop Products\n";

$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2026-01-10"
);

$food2 = new FoodItem(
    "Milo 500g",
    45.00,
    "FD-002",
    "2027-12-31"
);

$electronic = new ElectronicItem(
    "HP Wireless Mouse",
    150.00,
    "EL-001",
    12
);

$phone = new SmartPhone(
    "Samsung Galaxy A55",
    3500.00,
    "SP-001",
    24,
    256
);

echo "\nProduct Summaries\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "\nFood Expiry Checks\n";

$today = date("Y-m-d");

echo "Jasmine Rice expired: ";
var_dump($food1->isExpired($today));

echo "\nMilo expired: ";
var_dump($food2->isExpired($today));

echo "\nApplying Phone Discount\n";

$phone->applyDiscount(10);

echo "After 10% discount:\n";
echo $phone->getSummary() . "\n";

echo "\nInheritance Checks\n";

echo "Is SmartPhone an ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo "\nIs SmartPhone a Product? ";
var_dump($phone instanceof Product);

echo "\nImmediate parent class of SmartPhone: ";
echo get_parent_class($phone);

echo "\nImmediate parent class of ElectronicItem: ";
echo get_parent_class($electronic);
echo "\n";
