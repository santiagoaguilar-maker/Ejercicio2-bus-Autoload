<?php

use Controller\BusController;
use View\VistaBus;

spl_autoload_register(function (string $class) {
    $path = __DIR__ . "/src/" . str_replace("\\", "/", $class) . ".php";
    if (!file_exists($path)) {
        die("No se encontró el archivo en la ruta: " . $path);
    }
    require_once $path;
});

$vista = new VistaBus();
$controller = new BusController($vista);
$controller->mostrarTitulo("Gestión de Bus");
$controller->mostrarBus();