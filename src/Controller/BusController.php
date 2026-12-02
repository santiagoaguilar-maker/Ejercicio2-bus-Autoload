<?php

namespace Controller;

use Model\Bus;
use View\VistaBus;

class BusController
{
    private VistaBus $vista;

    public function __construct(VistaBus $vista)
    {
        $this->vista = $vista;
    }

    public function mostrarTitulo(string $titulo): void
    {
        $this->vista->mostrarTitulo($titulo);
    }

    public function mostrarBus(): void
    {
        $bus = new Bus("ABC-123", 40, 2800.0);

        // Probar getters iniciales
        $this->vista->mostrarMensaje("Placa: " . $bus->getPlaca());
        $this->vista->mostrarMensaje("Capacidad: " . $bus->getCapacidad());
        $this->vista->mostrarMensaje("Precio pasaje: " . $bus->getPrecioPasaje());
        $this->vista->mostrarMensaje("Pasajeros actuales: " . $bus->getPasajerosActuales());
        $this->vista->mostrarMensaje("Pasajeros totales: " . $bus->getPasajerosTotales());
        $this->vista->mostrarMensaje("Dinero acumulado: " . $bus->getDineroAcumulado());
        $this->vista->mostrarSeparador();

        // Probar subirPasajeros (válido y superando la capacidad)
        $this->subirPasajeros($bus, 25);
        $this->subirPasajeros($bus, 10);
        $this->subirPasajeros($bus, 10);
        $this->vista->mostrarSeparador();

        // Probar bajarPasajeros (válido y superando los pasajeros actuales)
        $this->bajarPasajeros($bus, 15);
        $this->bajarPasajeros($bus, 30);
        $this->vista->mostrarSeparador();

        // Resumen final
        $this->vista->mostrarBus($bus);
        $this->vista->mostrarSeparador();
    }

    public function subirPasajeros(Bus $bus, int $cantidad): void
    {
        $antes = $bus->getPasajerosActuales();
        $bus->subirPasajeros($cantidad);

        if ($bus->getPasajerosActuales() === $antes) {
            $this->vista->mostrarMensaje("No se pudieron subir {$cantidad} pasajeros (supera la capacidad de {$bus->getCapacidad()} o cantidad inválida).");
        } else {
            $this->vista->mostrarMensaje("Subieron {$cantidad} pasajeros. Actuales: {$bus->getPasajerosActuales()}.");
        }
    }

    public function bajarPasajeros(Bus $bus, int $cantidad): void
    {
        $antes = $bus->getPasajerosActuales();
        $bus->bajarPasajeros($cantidad);

        if ($bus->getPasajerosActuales() === $antes) {
            $this->vista->mostrarMensaje("No se pudieron bajar {$cantidad} pasajeros (solo hay {$bus->getPasajerosActuales()} en el bus o cantidad inválida).");
        } else {
            $this->vista->mostrarMensaje("Bajaron {$cantidad} pasajeros. Actuales: {$bus->getPasajerosActuales()}.");
        }
    }
}