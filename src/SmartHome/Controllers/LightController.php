<?php

namespace SmartHome\Controllers;

class LightController
{
    public function turnOn(string $room): void
    {
        echo "Lumière allumée dans : {$room}\n";
    }
}
