<?php
// Name: Opoku Sampene Douglas | Student ID: 22465582 | Question 3: Polymorphism
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public const FEE_RATE = 0.025; // 2.5%

    private string $cardNumber;

    public function __construct(string $cardNumber)
    {
        $digits = str_replace(' ', '', $cardNumber); // allow "4111 1111 1111 1111"
        if (!preg_match('/^\d{12,19}$/', $digits)) {
            throw new InvalidArgumentException('Card number must be 12 to 19 digits');
        }
        $this->cardNumber = $digits;
    }

    // Only the last 4 digits are ever shown.
    public function getName(): string
    {
        return 'Card ending ' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return round($amount * self::FEE_RATE, 2);
    }
}
