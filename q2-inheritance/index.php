// Jethro Adjei-Anim
// 22484154
// q2 - Inheritance

<?php

declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';


$today = date('Y-m-d');

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-01-15');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000, 'SP-001', 24, 128);

echo "Summaries" . PHP_EOL;
foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

echo PHP_EOL . "Expiry check on {$today}" . PHP_EOL;
foreach (['Rice' => $rice, 'Milk' => $milk] as $label => $food) {
    echo "{$label}: " . ($food->isExpired($today) ? 'expired' : 'not expired') . PHP_EOL;
}

echo PHP_EOL . "Phone after a 10% discount" . PHP_EOL;
$phone->applyDiscount(10);
echo $phone->getSummary() . PHP_EOL;

echo PHP_EOL . "Is a SmartPhone a Product?" . PHP_EOL;
echo 'instanceof Product: ' . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . PHP_EOL;

