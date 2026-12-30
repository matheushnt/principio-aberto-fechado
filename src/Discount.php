<?php

namespace App;

interface Discount
{
    public function apply(float $orderAmount): float;
}
