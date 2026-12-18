<?php
declare(strict_types=1);
// Name: Jason Awuku Afari | Student ID: 22433455 | Question 3

require_once __DIR__ . '/PaymentMethod.php';
class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber){}
    public function getName(): string{
    return "Card ending " . substr($this->cardNumber, -4);}

    public function getFee(float $amount): float{
        return round($amount*0.025, 2);
    }
}
