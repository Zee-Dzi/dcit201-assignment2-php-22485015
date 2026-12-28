<?php
declare(strict_types=1);

// Zelda Dzifa Sefordzi
// 22485015
// Question 3

require_once __DIR__ . '/PaymentMethods.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, 200) . "\n";
    $totalFees += $method->getFee(200);
}

printf("Total fees: GHS %.2f\n", $totalFees);

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}