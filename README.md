# Smart Home SOLID — PHP

Refactoring de l'exercice 2 (domotique) avec **SRP** et **OCP**.

## Lancer

```bash
php index.php
```

## Structure

```
src/SmartHome/
├── SmartHomeApp.php
├── Controllers/
│   ├── LightController.php       (SRP)
│   ├── ThermostatController.php  (SRP)
│   └── SecurityController.php    (SRP)
└── Devices/
    ├── IDevice.php               (OCP)
    ├── LightDevice.php
    ├── ThermostatDevice.php
    └── SecurityAlarmDevice.php
```

Les principes LSP, ISP et DIP seront abordés dans un module ultérieur.
