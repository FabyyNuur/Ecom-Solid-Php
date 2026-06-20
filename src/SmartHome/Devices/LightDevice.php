<?php

namespace SmartHome\Devices;

class LightDevice implements IDevice
{
    public function turnOff(): void
    {
        echo "Lumières éteintes.\n";
    }
}
