<?php

namespace SmartHome\Devices;

class SecurityAlarmDevice implements IDevice
{
    public function turnOff(): void
    {
        echo "Alarme DÉSACTIVÉE (Faille de sécurité !).\n";
    }
}
