<?php

namespace View;

use Model\Bus;

class VistaBus
{
    public function mostrarTitulo(string $titulo): void
    {
        echo "<h2>=== {$titulo} ===</h2>";
    }

    public function mostrarMensaje(string $mensaje): void
    {
        echo "{$mensaje}<br>";
    }

    public function mostrarBus(Bus $bus): void
    {
        echo "Placa del bus: {$bus->getPlaca()}<br>";
        echo "Capacidad máxima: {$bus->getCapacidad()}<br>";
        echo "Precio del pasaje: {$bus->getPrecioPasaje()}<br>";
        echo "Pasajeros actuales: {$bus->getPasajerosActuales()}<br>";
        echo "Pasajeros totales subidos: {$bus->getPasajerosTotales()}<br>";
        echo "Dinero acumulado: {$bus->getDineroAcumulado()}<br>";
    }

    public function mostrarSeparador(): void
    {
        echo str_repeat('-', 60) . "<br>";
    }
}