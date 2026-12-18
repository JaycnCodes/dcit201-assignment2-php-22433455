<?php
declare(strict_types=1);
// Name: Jason Awuku Afari | Student ID: 22433455 | Question 3

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}