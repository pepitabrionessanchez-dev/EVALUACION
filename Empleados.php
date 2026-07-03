<?php
abstract class Empleados
{
    public $Nombre;
    public $Edad;
    public $Salario;
    const PLUS = 300;

/**
     * 
     * @param $Nombre
     * @param $Edad
     * @param $Salario
     */

    public function __construct($Nombre, $Edad, $Salario)
    {
        $this->Nombre = $Nombre;
        $this->Edad = $Edad;
        $this->Salario = $Salario;
    }

    public function getNombre()
    {
        return $this->Nombre;
    }

    public function getEdad()
    {
        return $this->Edad;
    }

    public function getSalario()
    {
        return $this->Salario;
    }
    public function setSalario($Salario)
    {
        $this->Salario = $Salario;
    }
    public function PLUS()
    {
        return self::PLUS;
    }

    public function __toString()
    {
        return "Nombre: " . $this->Nombre . ", Edad: " . $this->Edad . ", Salario: " . $this->Salario . ", PLUS: " . $this->PLUS();
    }
}
?>