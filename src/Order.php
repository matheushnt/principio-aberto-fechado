<?php

namespace App;

class Order
{
    public function __construct(
        private float $amount,
        private ?Discount $discount = null
    )
    {
    }

    public function setDiscount(Discount $discount): void
    {
        $this->discount = $discount;
    }

    public function getAmount(): float
    {
        if ($this->discount !== null) {
            $this->amount = $this->discount->apply($this->amount);
        }
        return $this->amount;
    }
}
