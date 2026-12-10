<?php
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $alias = trim($_POST["alias"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($alias === "" || strlen($password) < 8) {
        echo "<script>alert('Ingresa un alias válido y una contraseña de al menos 8 caracteres.'); window.history.back();</script>";
        exit;
    }

    // Revisa si ya existe una cuenta con el mismo alias y contraseña
    $stmt = $conexion->prepare("SELECT id_usuario, contrasena FROM usuarios WHERE nom_usuario = ?");
    $stmt->bind_param("s", $alias);
    $stmt->execute();
    $resultado = $stmt->get_result();

    while ($fila = $resultado->fetch_assoc()) {
        if (password_verify($password, $fila["contrasena"])) {
            echo "<script>alert('Ya existe una cuenta con ese mismo alias y contraseña. Prueba con otra combinación.'); window.history.back();</script>";
            exit;
        }
    }
    $stmt->close();

    // Encripta la contraseña y guarda el usuario
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $insert = $conexion->prepare("INSERT INTO usuarios (nom_usuario, contrasena) VALUES (?, ?)");
    $insert->bind_param("ss", $alias, $hash);

    if ($insert->execute()) {
        echo "<script>alert('Cuenta creada con éxito. Ahora inicia sesión.'); window.location.href = 'index.html';</script>";
    } else {
        echo "<script>alert('Error al registrar el usuario.'); window.history.back();</script>";
    }

    $insert->close();
    $conexion->close();
} else {
    header("Location: registro.html");
    exit;
}
?>