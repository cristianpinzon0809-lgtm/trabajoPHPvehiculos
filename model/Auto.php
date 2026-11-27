<?php
require_once __DIR__ . '/Vehiculo.php';

class Auto extends Vehiculo {
    private $numPuertas;

    public function __construct($marca, $estado, $numPuertas) {
        parent::__construct($marca, "Auto", $estado);
        $this->numPuertas = $numPuertas;
    }

    public function getNumPuertas() {
        return $this->numPuertas;
    }

    public function setNumPuertas($numPuertas) {
        $this->numPuertas = $numPuertas;
    }

    public function mostrarInformacion(){
        return parent::mostrarInformacion() . " | Puertas: {$this->numPuertas}";
    }
}