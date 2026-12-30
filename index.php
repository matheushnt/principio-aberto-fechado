<?php

require __DIR__ . '/vendor/autoload.php';

use App\Order;

$order1 = new Order(200.0);
$order1->applyFixedDiscount(50.0);
echo $order1->getAmount() . PHP_EOL;

$order2 = new Order(200.0);
$order2->applyPercentageDiscount(10.0);
echo $order2->getAmount() . PHP_EOL;
