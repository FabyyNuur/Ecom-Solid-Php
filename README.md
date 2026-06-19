# Ecom SOLID — PHP

Refactoring de l'exercice 1 (e-commerce) avec **SRP** et **OCP**.

## Lancer

```bash
php index.php
```

## Structure

```
src/Ecom/
├── Entity/Product.php
└── Services/
    ├── OrderManager.php
    ├── InventoryManager.php      (SRP)
    ├── InvoiceGenerator.php        (SRP)
    ├── NotificationService.php     (SRP)
    └── Discount/
        ├── IDiscountStrategy.php   (OCP)
        ├── VipDiscountStrategy.php
        ├── BlackFridayDiscountStrategy.php
        └── StudentDiscountStrategy.php
```
