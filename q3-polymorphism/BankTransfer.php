<?php
// Name: Opoku Sampene Douglas | Student ID: 22465582 | Question 3: Polymorphism
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public const FLAT_FEE = 3.50;

    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }

    public function getFee(float $amount): float
    {
        return self::FLAT_FEE; // same fee whatever the amount
    }
}
