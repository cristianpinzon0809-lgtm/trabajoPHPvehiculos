<?php

class VistaVehiculo {

/**
 * @param Vehiculo $vehiculo
 */
public function mostrarVehiculo(Vehiculo $vehiculo){
        echo $vehiculo ->mostrarInformacion() . PHP_EOL;
    }

    public function mostrarSeparador() {
    echo str_repeat("-", 60) . PHP_EOL;
    }

    /**
     * @param string $titulo
     */
    public function mostrarTitulo($titulo) {
        echo PHP_EOL . "==={$titulo}===" . PHP_EOL;
    }

}
