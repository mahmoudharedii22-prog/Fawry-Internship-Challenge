<?php
namespace App\Contracts;
interface Engine
{

    public function increase();
    public function decrease();
    public function setCarSpeed($updatedSpeed);
    public function getCarSpeed();
}