<?php
declare(strict_types=1);
// Name: Jason Awuku Afari | Student ID: 22433455 | Question 3

require __DIR__ . '/MobileMoney.php';
require __DIR__ . '/CardPayment.php';
require __DIR__ . '/CashPayment.php';
require __DIR__ . '/BankTransfer.php';
require __DIR__ . '/checkout.php';

$methods=[
    new MobileMoney(Network::MTN, "0245567219"),
    new CardPayment("2130457120931732"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),

];

$amount = 200.0;
$totalFees=0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo "\nTotal Fees:GHS ". number_format($totalFees, 2) . "\n\n";

try{
    new MobileMoney(Network::Telecel, "56724");
}
catch(InvalidArgumentException $e){
    echo"Invalid number rejected: {$e->getMessage()}\n";
}
