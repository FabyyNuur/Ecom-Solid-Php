<?php

require_once __DIR__ . '/bootstrap.php';

use SmartHome\Controllers\LightController;
use SmartHome\Controllers\SecurityController;
use SmartHome\Controllers\ThermostatController;
use SmartHome\Devices\LightDevice;
use SmartHome\Devices\SecurityAlarmDevice;
use SmartHome\Devices\ThermostatDevice;
use SmartHome\SmartHomeApp;

$lightController = new LightController();
$thermostatController = new ThermostatController();
$securityController = new SecurityController();
$devices = [
    new LightDevice(),
    new ThermostatDevice(),
    new SecurityAlarmDevice(),
];
$app = new SmartHomeApp($lightController, $thermostatController, $securityController, $devices);
$running = true;

while ($running) {
    echo "Maison intelligente — Que voulez-vous faire ?\n";
    echo "1- Allumer une lumière\n";
    echo "2- Régler le thermostat\n";
    echo "3- Verrouiller les portes\n";
    echo "4- Extinction globale\n";
    echo "5- Quitter\n";

    $choix = (int) trim(fgets(STDIN));

    if ($choix === 1) {
        echo "Entrez le nom de la pièce\n";
        $room = trim(fgets(STDIN));
        $app->turnOnLight($room);
    } elseif ($choix === 2) {
        echo "Entrez la température souhaitée\n";
        $temp = (float) trim(fgets(STDIN));
        $app->setTemperature($temp);
    } elseif ($choix === 3) {
        $app->lockDoors();
    } elseif ($choix === 4) {
        $app->turnOffAll();
    } elseif ($choix === 5) {
        $running = false;
    }
}
