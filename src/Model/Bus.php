<?php

namespace Model;

class Bus
{
    private string $placa;
    private int $capacidadPasajeros;
    private float $precioPasaje;
    private int $pasajerosActuales = 0;
    private int $totalPasajeros = 0;

    public function __construct(string $placa, int $capacidad, float $pasaje)
    {
        $this->placa = $placa;
        $this->capacidadPasajeros = $capacidad;
        $this->precioPasaje = $pasaje;
    }

    public function getPlaca(): string
    {
        return $this->placa;
    }

    public function getCapacidad(): int
    {
        return $this->capacidadPasajeros;
    }

    public function getPrecioPasaje(): float
    {
        return $this->precioPasaje;
    }

    public function getPasajerosActuales(): int
    {
        return $this->pasajerosActuales;
    }

    public function getPasajerosTotales(): int
    {
        return $this->totalPasajeros;
    }

    public function subirPasajeros(int $pasajeros): void
    {
        if ($pasajeros > 0 && ($this->pasajerosActuales + $pasajeros) <= $this->capacidadPasajeros) {
            $this->pasajerosActuales += $pasajeros;
            $this->totalPasajeros += $pasajeros;
        }
    }

    public function bajarPasajeros(int $pasajeros): void
    {
        if ($pasajeros > 0 && $pasajeros <= $this->pasajerosActuales) {
            $this->pasajerosActuales -= $pasajeros;
        }
    }

    public function getDineroAcumulado(): float
    {
        return $this->totalPasajeros * $this->precioPasaje;
    }
}