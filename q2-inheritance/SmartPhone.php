<?php
// Name: Opoku Sampene Douglas | Student ID: 22465582 | Question 2: Inheritance
declare(strict_types=1);

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    private int $storageGb;

    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, int $storageGb)
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
        $this->storageGb = $storageGb;
    }

    public function getStorageGb(): int
    {
        return $this->storageGb;
    }

    // Builds on ElectronicItem's summary (which builds on Product's).
    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: {$this->storageGb}GB";
    }
}
