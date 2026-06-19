<?php

namespace Ecom\Services;

use Ecom\Entity\Product;

class OrderManager
{
    public function processOrder(Product $product, int $quantity, string $discountType, string $userEmail): void
    {
        if ($product->stock < $quantity) {
            throw new \Exception("Stock insuffisant pour {$product->name}");
        }

        $total = $product->price * $quantity;
        if ($discountType === 'VIP') {
            $total = $total * 0.80;
        } elseif ($discountType === 'BLACK_FRIDAY') {
            $total = $total * 0.50;
        }

        $product->stock -= $quantity;

        $this->generatePdfInvoice($userEmail, $total);
        $this->sendEmail($userEmail, "Votre commande de {$total}€ est confirmée.");
    }

    private function generatePdfInvoice(string $email, float $total): void
    {
        echo "Génération de la facture PDF pour {$email} d'un montant de {$total}€\n";
    }

    private function sendEmail(string $email, string $message): void
    {
        echo "Email envoyé à {$email} : {$message}\n";
    }
}
