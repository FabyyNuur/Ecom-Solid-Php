<?php

namespace Ecom\Services;

use Ecom\Entity\Product;

class InventoryManager
{
    public function checkStock(Product $product, int $quantity): void
    {
        if ($product->stock < $quantity) {
            throw new \Exception("Stock insuffisant pour {$product->name}");
        }
    }

    public function deductStock(Product $product, int $quantity): void
    {
        $product->stock -= $quantity;
    }
}
