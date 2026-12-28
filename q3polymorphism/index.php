<?php
declare(strict_types=1);

/*
 * Name: Samuel osei
 * Student ID: 22467897
 * Question 3: Polymorphism (Checkout Payment Methods) - test program
 */
require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

echo '--- Checkout for GHS 200 ---' . PHP_EOL;
$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200.00) . PHP_EOL;
    $totalFees += $method->getFee(200.00);
}
echo PHP_EOL . 'Total of all fees: GHS ' . number_format($totalFees, 2, '.', '') . PHP_EOL;

echo PHP_EOL . '--- Mobile money on every network (GHS 100) ---' . PHP_EOL;
foreach (Network::cases() as $network) {
    echo checkout(new MobileMoney($network, '0501234567'), 100.00) . PHP_EOL;
}

echo PHP_EOL . '--- Invalid mobile money numbers ---' . PHP_EOL;
foreach (['12345', '1234567890', '02412345ab', '024123456789'] as $phone) {
    try {
        new MobileMoney(Network::MTN, $phone);
        echo 'Phone ' . $phone . ' was accepted - unexpected!' . PHP_EOL;
    } catch (InvalidArgumentException $e) {
        echo 'Phone ' . $phone . ': ' . $e->getMessage() . PHP_EOL;
    }
}

echo PHP_EOL . '--- Invalid card number ---' . PHP_EOL;
try {
    new CardPayment('1234');
    echo 'Card 1234 was accepted - unexpected!' . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo 'Card 1234: ' . $e->getMessage() . PHP_EOL;
}
