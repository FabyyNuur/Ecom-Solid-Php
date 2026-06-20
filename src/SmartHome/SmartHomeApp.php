<?php

namespace SmartHome;

class SmartHomeApp
{
    public function turnOnLight(string $room): void
    {
        echo "Lumière allumée dans : {$room}\n";
    }

    public function setTemperature(float $temp): void
    {
        echo "Thermostat réglé sur {$temp}°C\n";
    }

    public function lockDoors(): void
    {
        echo "Portes verrouillées.\n";
    }

    public function turnOffAll(): void
    {
        echo "Extinction globale...\n";
        echo "Lumières éteintes.\n";
        echo "Thermostat en mode éco.\n";
        echo "Alarme DÉSACTIVÉE (Faille de sécurité !).\n";
    }
}
