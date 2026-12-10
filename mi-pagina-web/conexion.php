<?php
$host = "localhost";
$usuario = "root";
$password = ""; // Si pusiste contraseña a root en XAMPP, escríbela aquí
$bd = "if0_43418167_jl2009bullyingdatabase";

$conexion = new mysqli($host, $usuario, $password, $bd);

if ($conexion->connect_error) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
?>