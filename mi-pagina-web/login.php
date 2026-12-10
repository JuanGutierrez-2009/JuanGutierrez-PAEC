<?php
session_start();
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$aliasRaw = filter_input(INPUT_POST, "alias", FILTER_UNSAFE_RAW);
$passwordRaw = filter_input(INPUT_POST, "password", FILTER_UNSAFE_RAW);

$alias = is_string($aliasRaw) ? trim($aliasRaw) : "";
$password = is_string($passwordRaw) ? $passwordRaw : "";

if ($alias === "" || $password === "" || !preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $alias)) {
    header("Location: index.html?error=credenciales");
    exit;
}

try {
    $stmt = $pdo->prepare(
        "SELECT id_usuario, nom_usuario, contrasena FROM usuarios WHERE nom_usuario = :alias LIMIT 1"
    );
    $stmt->execute([":alias" => $alias]);
    $usuario = $stmt->fetch();

    if (!$usuario || !password_verify($password, $usuario["contrasena"])) {
        header("Location: index.html?error=credenciales");
        exit;
    }

    session_regenerate_id(true);
    $_SESSION["id_usuario"] = (int) $usuario["id_usuario"];
    $_SESSION["nom_usuario"] = $usuario["nom_usuario"];

    header("Location: inicio.php");
    exit;
} catch (PDOException $e) {
    die("Error al iniciar sesión.");
}
