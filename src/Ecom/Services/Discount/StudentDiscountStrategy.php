<?php

namespace Ecom\Services\Discount;

class StudentDiscountStrategy implements IDiscountStrategy
{
    public function applyDiscount(float $subtotal): float
    {
        return $subtotal * 0.90;
    }
}
