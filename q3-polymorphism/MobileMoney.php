<?php
// Name: Opoku Sampene Douglas | Student ID: 22465582 | Question 3: Polymorphism
declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    public const FEE_RATE = 0.01; // 1%

    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException("Phone number must be 10 digits starting with 0, got '$phone'");
        }
    }

    public function getName(): string
    {
        // Show the network and a masked phone number, e.g. 024****567
        $masked = substr($this->phone, 0, 3) . '****' . substr($this->phone, -3);
        return "Mobile Money ({$this->network->value}, $masked)";
    }

    public function getFee(float $amount): float
    {
        return round($amount * self::FEE_RATE, 2);
    }
}
