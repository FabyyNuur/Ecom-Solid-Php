<?php

namespace Ecom\Services\Discount;

interface IDiscountStrategy
{
    public function applyDiscount(float $subtotal): float;
}
