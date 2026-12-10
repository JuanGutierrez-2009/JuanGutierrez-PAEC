<?php
$host = "localhost"; // En InfinityFree: sql308.infinityfree.com
$dbname = "jl2009bullying"; // En InfinityFree: if0_43418167_jl2009bullyingdatabase
$usuario = "root"; // En InfinityFree: if0_43418167
$password = ""; // En InfinityFree: tu contraseña de MySQL; en GitHub déjalo vacío o como marcador

$dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";

$opciones = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $usuario, $password, $opciones);
} catch (PDOException $e) {
    die("Error de conexión a la base de datos.");
}
