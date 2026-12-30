<?php

namespace App;

readonly class FixedDiscount implements Discount
{
    public function __construct(private float $value)
    {
    }

    public function apply(float $orderAmount): float
    {
        if ($this->value > $orderAmount) {
            throw new DomainException('Desconto não pode ser maior que o valor do pedido.');
        }
        return $orderAmount - $this->value;
    }
}
