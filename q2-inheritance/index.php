<?php
declare(strict_types=1);
// Name: Jason Awuku Afari | Student Id: 22433455 | Question 2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem("Cindy Rice 5kg",120.00,"FD-001","2027-05-01");
$water = new FoodItem("Voltic Minereal Water 1L",18.50,"FD-002","2026-10-01");
$keyboard = new ElectronicItem("Tactile LED Keyboard",150.00,"EL-001",12);
$phone = new SmartPhone("Samsung A15",1200.00,"EL-100",24,128);

$today = "2026-12-16";

echo $rice->getSummary() . "\n";
echo $water->getSummary() . "\n";
echo $keyboard->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "Rice expired? "; var_dump($rice->isExpired($today));
echo "Water expired? "; var_dump($water->isExpired($today));

echo "\nApplying 10% discount to the phone:\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n\n";

echo "Phone instanceof SmartPhone: ";  var_dump($phone instanceof SmartPhone);
echo "Phone instanceof ElectronicItem: ";  var_dump($phone instanceof ElectronicItem);
echo "Phone instanceof Product: ";  var_dump($phone instanceof Product);
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class('ElectronicItem') . "\n";