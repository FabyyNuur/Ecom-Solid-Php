<?php

require_once __DIR__ . '/bootstrap.php';

use Ecom\Entity\Product;
use Ecom\Services\OrderManager;

$orderManager = new OrderManager();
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
            echo "Type de reduction (VIP/BLACK_FRIDAY)\n";
            $discountType = trim(fgets(STDIN));
            echo "Entrez l'email du client\n";
            $userEmail = trim(fgets(STDIN));

            $orderManager->processOrder($product, $quantity, $discountType, $userEmail);
        } catch (Exception $e) {
            echo $e->getMessage() . "\n";
        }
    } elseif ($choix === 2) {
        $running = false;
    }
}
