<?php
//Importación de Modelos
require_once __DIR__ . '/../model/Vehiculo.php';
require_once __DIR__ . '/../model/Auto.php';
require_once __DIR__ . '/../model/Moto.php';

//Importación de Vista
require_once __DIR__ . '/../view/VistaVehiculo.php';

class VehiculoController {
    private $vista;
    /**
     * @param VistaVehiculo $vista
     */
    public function __construct(VistaVehiculo $vista) {
        $this->vista = $vista;
    }

    //DEMOSTRACIÓN
    public function demostrar(){
        $this->vista->mostrarTitulo("Demostración de POO - Vehiculos MVC ADSO 3314171");
        $vehiculos = array (
            new vehiculo("Genérica", "Vehiculo", "Disponible"),
            new Auto("Toyota", "Nuevesitico", 4),
            new Auto("Chevrolet", "Usadito", 2),
            new Moto("Yamaha", "Nuevesitico", 250),
            new Moto("Honda", "En reparación", 150),
        );

        $this->vista->mostrarSeparador();

        foreach ($vehiculos as $vehiculo) {
            $this->vista->mostrarVehiculo($vehiculo);
        }
            $this->vista->mostrarSeparador();
        }
    }
