<?php

namespace SmartHome\Devices;

class ThermostatDevice implements IDevice
{
    public function turnOff(): void
    {
        echo "Thermostat en mode éco.\n";
    }
}
