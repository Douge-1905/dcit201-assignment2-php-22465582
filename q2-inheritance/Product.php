<?php
// Name: Opoku Sampene Douglas | Student ID: 22465582 | Question 2: Inheritance
declare(strict_types=1);

class Product
{
    // protected: subclasses can use $name and $price.
    // private: only Product itself can touch $sku (subclasses use getSku()).
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    // final: no subclass may override how the SKU is returned.
    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->getSku(), $this->price);
    }

    // Written once here and inherited by every subclass.
    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100 percent');
        }
        $this->price = round($this->price * (1 - $percent / 100), 2);
    }
}
