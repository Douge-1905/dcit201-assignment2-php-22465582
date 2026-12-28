<?php
// Name: Opoku Sampene Douglas | Student ID: 22465582 | Question 2: Inheritance
declare(strict_types=1);

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-28';

$rice    = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk    = new FoodItem('Fresh Milk 1L', 18.50, 'FD-002', '2026-12-20');
$speaker = new ElectronicItem('Bluetooth Speaker', 350.00, 'EL-001', 6);
$phone   = new SmartPhone('Campus Phone X1', 2500.00, 'EL-002', 12, 128);

echo '--- Summaries ---' . PHP_EOL;
foreach ([$rice, $milk, $speaker, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}
echo PHP_EOL;

echo "--- Expiry check (today is $today) ---" . PHP_EOL;
echo $rice->getName() . ' expired? ' . ($rice->isExpired($today) ? 'yes' : 'no') . PHP_EOL;
echo $milk->getName() . ' expired? ' . ($milk->isExpired($today) ? 'yes' : 'no') . PHP_EOL;
echo PHP_EOL;

echo '--- 10% discount on the phone (inherited applyDiscount) ---' . PHP_EOL;
echo 'Before: ' . $phone->getSummary() . PHP_EOL;
$phone->applyDiscount(10);
echo 'After:  ' . $phone->getSummary() . PHP_EOL;
echo PHP_EOL;

echo '--- Is a SmartPhone a Product? ---' . PHP_EOL;
echo '$phone instanceof SmartPhone: ' . var_export($phone instanceof SmartPhone, true) . PHP_EOL;
echo '$phone instanceof ElectronicItem: ' . var_export($phone instanceof ElectronicItem, true) . PHP_EOL;
echo '$phone instanceof Product: ' . var_export($phone instanceof Product, true) . PHP_EOL;
echo 'get_parent_class($phone): ' . get_parent_class($phone) . PHP_EOL;
echo "get_parent_class('ElectronicItem'): " . get_parent_class('ElectronicItem') . PHP_EOL;
echo '$rice instanceof ElectronicItem: ' . var_export($rice instanceof ElectronicItem, true) . PHP_EOL;
