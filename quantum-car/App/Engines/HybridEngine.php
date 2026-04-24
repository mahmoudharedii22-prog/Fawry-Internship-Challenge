<?php

namespace App\Engines;
use App\Contracts\Engine;
use App\Engines\GasolineEngine;
use App\Engines\ElectronicEngine;

class HybridEngine implements Engine
{
    private $engineSpeed =0 ;
    private $carSpeed =0 ;
    private Engine $gasEngine;
    private Engine $electricEngine;
    private Engine $activeEngine;

    public function __construct() {
        $this->gasEngine = new GasolineEngine();
        $this->electricEngine = new ElectronicEngine();
        $this->activeEngine = $this->electricEngine;
    }

    public function increase() {
        $this->engineSpeed++;
    }
    public function decrease() {
        $this->engineSpeed--;
    }
    public function setCarSpeed($updatedCarSpeed) {
        if ($updatedCarSpeed > 50) {
            $this->activeEngine= $this->electricEngine;
        }
        else {
            $this->activeEngine= $this->gasEngine;
        }
    }
    public function getCarSpeed() {
        return $this->carSpeed  ;
    }
    }