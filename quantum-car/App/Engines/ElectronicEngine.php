<?php

namespace App\Engines;
use App\Contracts\Engine;

class ElectronicEngine implements Engine
{
    private $engineSpeed =0 ;
    private $carSpeed =0 ;
    
    public function increase() {
        $this->engineSpeed++;
    }
    public function decrease() {
        $this->engineSpeed--;
    }
    public function setCarSpeed($updatedCarSpeed) {
        return $this->carSpeed = $updatedCarSpeed ;
    }
    public function getCarSpeed() {
        return $this->carSpeed  ;
    }
    }