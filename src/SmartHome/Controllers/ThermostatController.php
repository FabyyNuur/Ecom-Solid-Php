<?php

namespace SmartHome\Controllers;

class ThermostatController
{
    public function setTemperature(float $temp): void
    {
        echo "Thermostat réglé sur {$temp}°C\n";
    }
}
