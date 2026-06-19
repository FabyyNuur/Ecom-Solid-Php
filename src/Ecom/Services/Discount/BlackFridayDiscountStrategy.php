<?php

namespace Ecom\Services\Discount;

class BlackFridayDiscountStrategy implements IDiscountStrategy
{
    public function applyDiscount(float $subtotal): float
    {
        return $subtotal * 0.50;
    }
}
