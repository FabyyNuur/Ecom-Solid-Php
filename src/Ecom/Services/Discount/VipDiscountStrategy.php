<?php

namespace Ecom\Services\Discount;

class VipDiscountStrategy implements IDiscountStrategy
{
    public function applyDiscount(float $subtotal): float
    {
        return $subtotal * 0.80;
    }
}
