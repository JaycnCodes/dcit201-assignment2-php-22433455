<?php
declare(strict_types=1);
// Name: Jason Awuku Afari | Student ID: 22433455 | Question 2

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths,
    ){
        parent::__construct($name, $price, $sku);
    }
    public function getSummary(): string
    {
        return parent::getSummary() . " - Warranty: {$this->warrantyMonths} months";
    }
}
