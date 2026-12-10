<?php
session_start();
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: registro.html");
    exit;
}

$aliasRaw = filter_input(INPUT_POST, "alias", FILTER_UNSAFE_RAW);
$passwordRaw = filter_input(INPUT_POST, "password", FILTER_UNSAFE_RAW);

$alias = is_string($aliasRaw) ? trim($aliasRaw) : "";
$password = is_string($passwordRaw) ? $passwordRaw : "";

if ($alias === "" || !preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $alias)) {
    header("Location: registro.html?error=alias");
    exit;
}

if (mb_strlen($password) < 8) {
    header("Location: registro.html?error=password");
    exit;
}

try {
    $stmtCheck = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE nom_usuario = :alias LIMIT 1");
    $stmtCheck->execute([":alias" => $alias]);

    if ($stmtCheck->fetch()) {
        header("Location: registro.html?error=existe");
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmtInsert = $pdo->prepare(
        "INSERT INTO usuarios (nom_usuario, contrasena) VALUES (:alias, :contrasena)"
    );
    $stmtInsert->execute([
        ":alias" => $alias,
        ":contrasena" => $hash,
    ]);

    $_SESSION["id_usuario"] = (int) $pdo->lastInsertId();
    $_SESSION["nom_usuario"] = $alias;

    header("Location: inicio.php");
    exit;
} catch (PDOException $e) {
    die("Error al registrar el usuario.");
}
