<?php

namespace App\Factories;

use App\Contracts\Engine;
use App\Engines\GasolineEngine;
use App\Engines\ElectronicEngine;
use App\Engines\HybridEngine;
use App\Models\Car;

class CarFactory
{
    public function createCar(string $engineType): Car
    {
        return new Car(self::createEngine($engineType));
    }
    private static function createEngine(string $engineType): Engine
    {
        switch ($engineType) {
            case 'gasoline':
                return new GasolineEngine();
            case 'electronic':
                return new ElectronicEngine();
            case 'hybrid':
                return new HybridEngine();
            default:
                throw new \Exception('Invalid engine type.');
        }
    }
    public function replaceEngine(Car $car, string $engineType): void
    {
        if($car->getSpeed() > 0) {
            echo "Stopping the car before replacing the engine." ."\n";
            $car->stop();
        }
        $car->setEngine(self::createEngine($engineType));
    }
}
