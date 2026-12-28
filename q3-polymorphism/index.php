<?php
// Name: Opoku Sampene Douglas | Student ID: 22465582 | Question 3: Polymorphism
declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200.00;

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111 1111 1111 4242'),
    new CashPayment(),
    new BankTransfer('Campus Bank'),
];

echo "--- Checkout of GHS $amount with each method ---" . PHP_EOL;
$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}
echo PHP_EOL;
printf('Total of all fees: GHS %.2f%s', $totalFees, PHP_EOL);
echo PHP_EOL;

echo '--- Other networks ---' . PHP_EOL;
echo checkout(new MobileMoney(Network::Telecel, '0201112222'), 50) . PHP_EOL;
echo checkout(new MobileMoney(Network::AirtelTigo, '0273334444'), 50) . PHP_EOL;
echo PHP_EOL;

echo '--- Invalid mobile money numbers ---' . PHP_EOL;
foreach (['02412345', '2412345678', '02412345ab'] as $badPhone) {
    try {
        new MobileMoney(Network::MTN, $badPhone);
        echo "[FAIL] $badPhone was accepted" . PHP_EOL;
    } catch (InvalidArgumentException $e) {
        echo '[PASS] Rejected: ' . $e->getMessage() . PHP_EOL;
    }
}
