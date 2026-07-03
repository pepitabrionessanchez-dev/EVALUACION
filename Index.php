<?php
require_once("Comercial.php");
require_once("Repartidor.php");

$empleado1 = new Comercial("Pepe", 35, 200, 200);
$empleado2 = new Repartidor("Antonio", 20, 150, "Zona 2");
$empleado3 = new Comercial("María", 40, 250, 250);
$empleado4 = new Repartidor("Ana", 25, 180, "Zona 3");

echo "<h1>Empleado1</h1>";
echo $empleado1 . "<br>";

echo "<h1>Empleado2</h1>";
echo $empleado2 . "<br>";


echo "<h1>Empleado3</h1>";
echo $empleado3 . "<br>";


echo "<h1>Empleado4</h1>";
echo $empleado4 . "<br>";
 
?>