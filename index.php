<?php

require __DIR__ . '/vendor/autoload.php';

use App\FixedDiscount;
use App\Order;
use App\PercentageDiscount;

$order1 = new Order(200.0);
$order1->setDiscount(new FixedDiscount(50.0));
echo $order1->getAmount() . PHP_EOL;

$order2 = new Order(200.0);
$order2->setDiscount(new PercentageDiscount(10.0));
echo $order2->getAmount() . PHP_EOL;
