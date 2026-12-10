<?php
session_start();
require_once "conexion.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: index.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formulario.php");
    exit;
}

$respuestas = [];
$opcionesValidas = ["si", "no"];

for ($i = 1; $i <= 26; $i++) {
    $campoPost = "pregunta_" . $i;
    $columnaDb = "p" . $i;
    $valor = filter_input(INPUT_POST, $campoPost, FILTER_UNSAFE_RAW);
    $valorLimpio = is_string($valor) ? strtolower(trim($valor)) : "";

    if (!in_array($valorLimpio, $opcionesValidas, true)) {
        header("Location: formulario.php?error=incompleto");
        exit;
    }

    $respuestas[$columnaDb] = $valorLimpio;
}

$p27Raw = filter_input(INPUT_POST, "relato_caso", FILTER_UNSAFE_RAW);
$p27 = is_string($p27Raw) ? trim($p27Raw) : "";

if (mb_strlen($p27) > 1000) {
    header("Location: formulario.php?error=longitud");
    exit;
}

try {
    $columnas = ["id_usuario"];
    $placeholders = [":id_usuario"];
    $params = [":id_usuario" => (int) $_SESSION["id_usuario"]];

    for ($i = 1; $i <= 26; $i++) {
        $col = "p" . $i;
        $columnas[] = $col;
        $placeholders[] = ":" . $col;
        $params[":" . $col] = $respuestas[$col];
    }

    $columnas[] = "p27";
    $placeholders[] = ":p27";
    $params[":p27"] = $p27 === "" ? null : $p27;

    $sql = "INSERT INTO formulario (" . implode(", ", $columnas) . ") VALUES (" . implode(", ", $placeholders) . ")";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    header("Location: formulario.php?enviado=1");
    exit;
} catch (PDOException $e) {
    die("Error al guardar el formulario.");
}
