<?php

namespace App;

use DomainException;

class Order
{
    public function __construct(private float $amount)
    {
    }

    public function applyFixedDiscount(float $discount): void
    {
        if ($discount > $this->amount) {
            throw new DomainException('Desconto não pode ser maior que o valor do pedido.');
        }
        $this->amount -= $discount;
    }

    public function applyPercentageDiscount(float $percentage): void
    {
        if ($percentage <= 0 || $percentage > 100) {
            throw new DomainException('Insira um percentual entre 1% e 100%.');
        }
        $discountAmount = $this->amount * ($percentage / 100);
        $this->amount = $this->amount - $discountAmount;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }
}
