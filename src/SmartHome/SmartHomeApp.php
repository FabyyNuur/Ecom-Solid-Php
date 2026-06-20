<?php

namespace SmartHome;

use SmartHome\Controllers\LightController;
use SmartHome\Controllers\SecurityController;
use SmartHome\Controllers\ThermostatController;
use SmartHome\Devices\IDevice;

class SmartHomeApp
{
    /** @param IDevice[] $devices */
    public function __construct(
        private LightController $lightController,
        private ThermostatController $thermostatController,
        private SecurityController $securityController,
        private array $devices
    ) {}

    public function turnOnLight(string $room): void
    {
        $this->lightController->turnOn($room);
    }

    public function setTemperature(float $temp): void
    {
        $this->thermostatController->setTemperature($temp);
    }

    public function lockDoors(): void
    {
        $this->securityController->lockDoors();
    }

    public function turnOffAll(): void
    {
        echo "Extinction globale...\n";
        foreach ($this->devices as $device) {
            $device->turnOff();
        }
    }
}
