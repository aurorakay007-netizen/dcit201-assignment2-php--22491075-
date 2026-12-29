/*  NAME: Affram Kelvin Augustine Selorm
    STUDENT ID: 22491075
    QUESTION: 2
*/

<?php

require_once 'FoodItem.php';
require_once 'SmartPhone.php';

$today = date('Y-m-d');

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-08-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

echo PHP_EOL . "Checked on $today" . PHP_EOL;
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ': ' . ($food->isExpired($today) ? 'Expired' : 'Not expired') . PHP_EOL;
}

$phone->applyDiscount(10);
echo PHP_EOL . 'After 10% discount:' . PHP_EOL . $phone->getSummary() . PHP_EOL;

echo PHP_EOL . 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
$parent = get_parent_class($phone);
echo "Parent of SmartPhone: $parent" . PHP_EOL;
echo "Parent of $parent: " . get_parent_class($parent) . PHP_EOL;
