<?php
$conexion = new mysqli("localhost", "root", "", "gestionacademicaprimaria");

if ($conexion->connect_error) {
    die("Error DB: " . $conexion->connect_error);
}
?>
