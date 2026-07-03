<?php
require_once("Empleados.php");

class Comercial extends Empleados
{
    public $Comision;

    /**
     * Constructor de la clase Comercial.
     *
     * @param string $Nombre El nombre del comercial.
     * @param int $Edad La edad del comercial.
     * @param float $Salario El salario base del comercial.
     * @param float $Comision La comisión del comercial.
     */
    
    public function __construct($Nombre, $Edad, $Salario, $Comision)
    {
        parent::__construct($Nombre, $Edad, $Salario);
        $this->Comision = $Comision;
    }
    public function getComision()
    {
        return $this->Comision;
    }

/**
     * Método para establecer la comisión del comercial.
     *
     * @param float $Comision La comisión a establecer.
     */


    public function setComision($Comision)
    {
        $this->Comision = $Comision;
    }

   public function PLUS()
{
    if ($this->Edad >= 30 && $this->Comision > 200) {
        return parent::PLUS();   
    }
    return 0;                    
}
    public function ObtenerSalarioFinal()
    {
        return $this->Salario + $this->PLUS();
    }
    public function __toString()
    {
        return "Nombre: " . $this->Nombre . ", Edad: " . $this->Edad . ", Salario: " . $this->Salario . ", Comision: " . $this->Comision . ", PLUS: " . $this->PLUS() . ", Salario y PLUS: " . $this->ObtenerSalarioFinal();
    }
}
