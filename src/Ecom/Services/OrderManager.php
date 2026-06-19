<?php

namespace Ecom\Services;

use Ecom\Entity\Product;
use Ecom\Services\Discount\IDiscountStrategy;

class OrderManager
{
    public function __construct(
        private InventoryManager $inventoryManager,
        private InvoiceGenerator $invoiceGenerator,
        private NotificationService $notificationService
    ) {}

    public function processOrder(
        Product $product,
        int $quantity,
        IDiscountStrategy $discountStrategy,
        string $userEmail
    ): void {
        $this->inventoryManager->checkStock($product, $quantity);

        $subtotal = $product->price * $quantity;
        $total = $discountStrategy->applyDiscount($subtotal);

        $this->inventoryManager->deductStock($product, $quantity);
        $this->invoiceGenerator->generatePdfInvoice($userEmail, $total);
        $this->notificationService->sendEmail(
            $userEmail,
            "Votre commande de {$total}€ est confirmée."
        );
    }
}
