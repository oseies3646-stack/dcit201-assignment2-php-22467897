<?php
declare(strict_types=1);

/*
 * Name: Samuel osei
 * Student ID: 22467897
 * Question 2: Inheritance (Campus Shop Products) - test program
 */
require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

function yn(bool $value): string
{
    return $value ? 'yes' : 'no';
}

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 18.50, 'FD-002', '2026-12-01');
$headphones = new ElectronicItem('Wireless Headphones', 350.00, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2400.00, 'SP-001', 24, 128);

echo '--- Summaries ---' . PHP_EOL;
echo $rice->getSummary() . PHP_EOL;
echo $milk->getSummary() . PHP_EOL;
echo $headphones->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

$today = '2026-12-23';
echo PHP_EOL . '--- Expiry check (today is ' . $today . ') ---' . PHP_EOL;
echo 'Jasmine Rice expired? ' . yn($rice->isExpired($today)) . PHP_EOL;
echo 'Fresh Milk expired? ' . yn($milk->isExpired($today)) . PHP_EOL;
echo 'Rice on its last day (2027-06-30) expired? ' . yn($rice->isExpired('2027-06-30')) . PHP_EOL;

echo PHP_EOL . '--- Discount on the phone ---' . PHP_EOL;
echo 'Before: ' . $phone->getSummary() . PHP_EOL;
$phone->applyDiscount(15);
echo 'After 15% off: ' . $phone->getSummary() . PHP_EOL;
echo 'Short name: ' . $phone->getShortName() . PHP_EOL;

echo PHP_EOL . '--- Is a SmartPhone a Product? ---' . PHP_EOL;
echo '$phone instanceof SmartPhone: ' . yn($phone instanceof SmartPhone) . PHP_EOL;
echo '$phone instanceof ElectronicItem: ' . yn($phone instanceof ElectronicItem) . PHP_EOL;
echo '$phone instanceof Product: ' . yn($phone instanceof Product) . PHP_EOL;
echo '$phone instanceof FoodItem: ' . yn($phone instanceof FoodItem) . PHP_EOL;
echo 'get_parent_class($phone): ' . get_parent_class($phone) . PHP_EOL;
echo 'get_parent_class(ElectronicItem): ' . get_parent_class('ElectronicItem') . PHP_EOL;

echo PHP_EOL . '--- Things that must fail ---' . PHP_EOL;

try {
    $phone->applyDiscount(150);
    echo 'Discount of 150% was accepted - unexpected!' . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo 'Discount of 150%: ' . $e->getMessage() . PHP_EOL;
}

try {
    new FoodItem('Bread', 5.00, 'FD-003', '31/12/2026');
    echo 'Bad date was accepted - unexpected!' . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo 'Expiry 31/12/2026: ' . $e->getMessage() . PHP_EOL;
}

try {
    echo $phone->name;
    echo 'Read name from outside - unexpected!' . PHP_EOL;
} catch (Error $e) {
    echo 'Read $phone->name from outside: ' . $e->getMessage() . PHP_EOL;
}
