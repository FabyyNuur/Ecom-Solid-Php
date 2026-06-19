<?php

require_once __DIR__ . '/bootstrap.php';

use Ecom\Entity\Product;
use Ecom\Services\Discount\BlackFridayDiscountStrategy;
use Ecom\Services\Discount\IDiscountStrategy;
use Ecom\Services\Discount\StudentDiscountStrategy;
use Ecom\Services\Discount\VipDiscountStrategy;
use Ecom\Services\InventoryManager;
use Ecom\Services\InvoiceGenerator;
use Ecom\Services\NotificationService;
use Ecom\Services\OrderManager;

$inventoryManager = new InventoryManager();
$invoiceGenerator = new InvoiceGenerator();
$notificationService = new NotificationService();
$orderManager = new OrderManager($inventoryManager, $invoiceGenerator, $notificationService);

$product = new Product('Laptop', 999.99, 10);
$running = true;

while ($running) {
    echo "Produit : {$product->name} | Prix : {$product->price}€ | Stock : {$product->stock}\n";
    echo "Que voulez-vous faire ?\n";
    echo "1- Passer une commande\n";
    echo "2- Quitter\n";

    $choix = (int) trim(fgets(STDIN));

    if ($choix === 1) {
        try {
            echo "Entrez la quantite\n";
            $quantity = (int) trim(fgets(STDIN));
            echo "Type de reduction (VIP/BLACK_FRIDAY/STUDENT)\n";
            $discountType = trim(fgets(STDIN));
            echo "Entrez l'email du client\n";
            $userEmail = trim(fgets(STDIN));

            $strategy = match ($discountType) {
                'VIP' => new VipDiscountStrategy(),
                'BLACK_FRIDAY' => new BlackFridayDiscountStrategy(),
                'STUDENT' => new StudentDiscountStrategy(),
                default => new VipDiscountStrategy(),
            };

            $orderManager->processOrder($product, $quantity, $strategy, $userEmail);
        } catch (Exception $e) {
            echo $e->getMessage() . "\n";
        }
    } elseif ($choix === 2) {
        $running = false;
    }
}
