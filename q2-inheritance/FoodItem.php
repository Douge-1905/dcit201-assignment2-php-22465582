<?php
// Name: Opoku Sampene Douglas | Student ID: 22465582 | Question 2: Inheritance
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    private string $expiryDate; // Y-m-d, e.g. 2027-06-30

    public function __construct(string $name, float $price, string $sku, string $expiryDate)
    {
        parent::__construct($name, $price, $sku);

        // Check the date really is in Y-m-d format (and is a real date).
        $date = DateTimeImmutable::createFromFormat('Y-m-d', $expiryDate);
        if ($date === false || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException("Expiry date must be in Y-m-d format, got '$expiryDate'");
        }
        $this->expiryDate = $expiryDate;
    }

    public function getExpiryDate(): string
    {
        return $this->expiryDate;
    }

    // Expired if today is after the expiry date.
    public function isExpired(string $today): bool
    {
        return new DateTimeImmutable($today) > new DateTimeImmutable($this->expiryDate);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Expires: ' . $this->expiryDate;
    }
}
