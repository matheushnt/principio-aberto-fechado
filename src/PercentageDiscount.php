<?php

namespace App;

readonly class PercentageDiscount implements Discount
{
    public function __construct(private float $percentage)
    {
        if ($this->percentage <= 0 || $this->percentage > 100) {
            throw new DomainException('Insira um percentual entre 1% e 100%.');
        }
    }

    public function apply(float $orderAmount): float
    {
        $discountAmount = $orderAmount * ($this->percentage / 100);
        return $orderAmount - $discountAmount;
    }
}
