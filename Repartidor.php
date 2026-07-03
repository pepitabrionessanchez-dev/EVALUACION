<?php
require_once("Empleados.php");

class Repartidor extends Empleados
{

    public $Zona;

    /**
     * Constructor de la clase Repartidor.
     *
     * @param string $Nombre El nombre del repartidor.
     * @param int $Edad La edad del repartidor.
     * @param float $Salario El salario base del repartidor.
     * @param string $Zona La zona de reparto asignada al repartidor.
     */
    
    public function __construct($Nombre, $Edad, $Salario, $Zona)
    {
        parent::__construct($Nombre, $Edad, $Salario);
        $this->Zona = $Zona;
    }

    public function getZona()
    {
        return $this->Zona;
    }

    public function setZona($Zona)
    {
        $this->Zona = $Zona;
    }

   public function PLUS()
{
    if ($this->Edad <= 25 && $this->Zona === "Zona 3") {
        return parent::PLUS();   
    }
    return 0;                    
}

/**
     * Método para obtener el salario final del repartidor, sumando el salario base y el PLUS si corresponde.
     *
     * @return float El salario final del repartidor.
     */

    public function ObtenerSalarioFinal()
    {
        return $this->Salario + $this->PLUS();
    }

    public function __toString()
    {
        return "Nombre: " . $this->Nombre . ", Edad: " . $this->Edad . ", Salario: " . $this->Salario . ", Zona: " . $this->Zona . ", PLUS: " . $this->PLUS() . ", Salario y PLUS: " . $this->ObtenerSalarioFinal();
    }
}
