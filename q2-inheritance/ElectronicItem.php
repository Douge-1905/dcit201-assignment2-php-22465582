<?php
// Name: Opoku Sampene Douglas | Student ID: 22465582 | Question 2: Inheritance
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    protected int $warrantyMonths; // protected so SmartPhone can use it

    public function __construct(string $name, float $price, string $sku, int $warrantyMonths)
    {
        parent::__construct($name, $price, $sku);
        $this->warrantyMonths = $warrantyMonths;
    }

    public function getWarrantyMonths(): int
    {
        return $this->warrantyMonths;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Warranty: {$this->warrantyMonths} months";
    }
}
