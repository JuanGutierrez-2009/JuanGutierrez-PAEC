<?php
session_start();
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $alias = trim($_POST["alias"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conexion->prepare("SELECT id_usuario, nom_usuario, contrasena FROM usuarios WHERE nom_usuario = ?");
    $stmt->bind_param("s", $alias);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $usuarioEncontrado = null;
    while ($fila = $resultado->fetch_assoc()) {
        if (password_verify($password, $fila["contrasena"])) {
            $usuarioEncontrado = $fila;
            break;
        }
    }

    if ($usuarioEncontrado) {
        $_SESSION["id_usuario"] = $usuarioEncontrado["id_usuario"];
        $_SESSION["nom_usuario"] = $usuarioEncontrado["nom_usuario"];
        header("Location: inicio.php");
        exit;
    } else {
        echo "<script>alert('Usuario o contraseña incorrectos.'); window.location.href = 'index.html';</script>";
    }

    $stmt->close();
    $conexion->close();
} else {
    header("Location: index.html");
    exit;
}
?>