<?php

namespace Ecom\Entity;

class Product
{
    public function __construct(
        public string $name,
        public float $price,
        public int $stock
    ) {}
}
