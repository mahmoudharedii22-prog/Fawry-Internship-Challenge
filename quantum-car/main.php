<?php
require 'App/Contracts/Engine.php';
require 'App/Engines/GasolineEngine.php';
require 'App/Engines/ElectronicEngine.php';
require 'App/Engines/MixedHybridEngine.php';
require 'App/Models/Car.php';
require 'App/Factories/CarFactory.php';

use App\Factories\CarFactory;


$factory = new CarFactory();


$car1 = $factory->createCar('gasoline');

$car1->start();
$car1->accelerate();
$car1->accelerate();

echo "Gas Car Speed: " . $car1->getSpeed()."\n" ;

$car1->stop();

echo "Gas Car Speed after stop: " . $car1->getSpeed()."\n" ;



$car2 = $factory->createCar('electronic');

$car2->start();
$car2->accelerate();
$car2->accelerate();
$car2->accelerate();

echo "Electric Car Speed: " . $car2->getSpeed()."\n"; ;

$car2->stop();

echo "Electric Car Speed after stop: " . $car1->getSpeed()."\n" ;



$car3 = $factory->createCar('hybrid');

$car3->start();
$car3->accelerate(); 
$car3->accelerate(); 
$car3->accelerate(); 

echo "Hybrid Car Speed: " . $car3->getSpeed() ."\n";

$car3->brake();
$car3->brake();
$car3->stop();

echo "Hybrid Car Final Speed: " . $car3->getSpeed()."\n";

$car1->accelerate();

$factory->replaceEngine($car1, 'electronic');

echo "Car1 after engine replace: " . $car1->getSpeed() ."\n"; 


$car1->accelerate();

echo "Car1 speed after engine replace: " . $car1->getSpeed() ."\n";