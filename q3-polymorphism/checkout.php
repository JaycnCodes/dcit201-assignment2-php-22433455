<?php
declare(strict_types=1);
// Name: Jason Awuku Afari | Student ID: 22433455 | Question 3

require_once __DIR__ . '/PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    return sprintf(
        "Amount: GHS %s | Method: %s | Fee: GHS %s |  Total: GHS %s",
        number_format($amount,2),
        $method->getName(),
        number_format($fee,2),
        number_format($amount+$fee,2),
    );
}
