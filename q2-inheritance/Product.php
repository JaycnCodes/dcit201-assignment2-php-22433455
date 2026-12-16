<?php
declare(strict_types=1);
// Name: Jason Awuku Afari | Student Id: 22433455 |Question 2

class Product{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku,
    ){}
    final public function getSku(): string
    {
        return $this->sku;
    }
    final public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf("%s (%s) - GHS %s", $this->name,$this->sku, number_format($this->price, 2));
    }
    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Discount must be between 0 and 100");
        }
        $this->price = round ($this->price * (1-$percent/100), 2);

    }
}
