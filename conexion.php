<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$basededatos = "tecpch_db";

$conexion = new mysqli($servidor, $usuario, $password, $basededatos);

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}
?>