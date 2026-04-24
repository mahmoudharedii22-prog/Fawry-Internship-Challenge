<?php

namespace App\Models;

use App\Contracts\Engine;

class Car
{
    private Engine $engine;
    private int $speed = 0;
    private int $maxSpeed = 200;
    private bool $isStarted = false;

    public function __construct(Engine $engine)
    {
        $this->engine = $engine;
    }

    public function setEngine(Engine $engine): void
    {
        $this->engine = $engine;
    }

    public function start(): void
    {
        if ($this->isStarted) {
            echo "The car is already started." ."\n";
        }
        else {
            $this->isStarted = true;
            $this->engine->setCarSpeed($this->speed);
        }

    }

    public function stop(): void
    {
        if (!$this->isStarted) {
            echo "The car is already stopped." ."\n";
        }
        else {
            $this->isStarted = false;
            $this->speed = 0;
            $this->engine->setCarSpeed($this->speed);
        }
    }

    public function accelerate(): void
    {
        if (!$this->isStarted) {
            echo "The car is not started." ."\n";
            return;
        }

        if ($this->speed < $this->maxSpeed) {
            $this->speed += 20;
            $this->engine->setCarSpeed($this->speed);
        }
        else {
            echo "Maximum speed reached." ."\n";
        }
    }

    public function brake(): void
    {
        if(!$this->isStarted){
            echo "The car is not started." ."\n";
            return;
        }
        
        if ($this->speed > 0) {
            $this->speed -= 20;
            $this->engine->setCarSpeed($this->speed);
        }
        else {
            echo "The car speed is already zero." ."\n";
        }
    }

    public function getSpeed(): int
    {
        return $this->speed;
    }

    public function getEngine(): Engine
    {
        return $this->engine;
    }


}