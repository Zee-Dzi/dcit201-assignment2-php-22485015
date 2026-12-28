<?php
declare(strict_types=1);

// Zelda Dzifa Sefordzi
// 22485015
// Question 2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$milo = new FoodItem('Milo Tin', 120, 'FD-001', '2027-06-30');
$nido = new FoodItem('Nido Tin', 25, 'FD-002', '2026-12-01');
$hotplate = new ElectronicItem('Hot Plate', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A04', 2000, 'SP-001', 24, 128);

foreach ([$milo, $nido, $hotplate, $phone] as $item) {
    echo $item->getSummary() . "\n";
}

$today = date('Y-m-d');
foreach ([$milo, $nido] as $food) {
    $status = $food->isExpired($today) ? 'expired' : 'not expired';
    echo "{$food->getSku()}: $status\n";
}

$phone->applyDiscount(10);
echo "After 10% discount: {$phone->getSummary()}\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

var_dump($phone instanceof Product);
echo get_parent_class($phone) . "\n";
echo get_parent_class(get_parent_class($phone)) . "\n";