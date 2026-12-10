<?php
session_start();
require_once "conexion.php";

if (!isset($_SESSION["id_usuario"])) {
    echo "<script>alert('Debes iniciar sesión primero.'); window.location.href = 'index.html';</script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_usuario = (int) $_SESSION["id_usuario"];

    $respuestas = [];
    for ($i = 1; $i <= 26; $i++) {
        $campo = "pregunta_" . $i;
        $valor = $_POST[$campo] ?? "";
        if ($valor !== "si" && $valor !== "no") {
            echo "<script>alert('Falta responder la pregunta $i o el valor no es válido.'); window.history.back();</script>";
            exit;
        }
        $respuestas[] = $valor;
    }

    $p27 = trim($_POST["relato_caso"] ?? "");
    if (mb_strlen($p27) > 1000) {
        $p27 = mb_substr($p27, 0, 1000);
    }

    $sql = "INSERT INTO formulario (
        id_usuario,
        p1, p2, p3, p4, p5, p6, p7, p8, p9, p10,
        p11, p12, p13, p14, p15, p16, p17, p18, p19, p20,
        p21, p22, p23, p24, p25, p26,
        p27
    ) VALUES (
        ?,
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
        ?, ?, ?, ?, ?, ?,
        ?
    )";

    $stmt = $conexion->prepare($sql);

    $tipos = "i" . str_repeat("s", 27);
    $params = array_merge([$id_usuario], $respuestas, [$p27]);

    $stmt->bind_param($tipos, ...$params);

    if ($stmt->execute()) {
        echo "<script>alert('¡Gracias! Tus respuestas se han guardado correctamente.'); window.location.href = 'inicio.php';</script>";
    } else {
        echo "<script>alert('Ocurrió un error al guardar el formulario.'); window.history.back();</script>";
    }

    $stmt->close();
    $conexion->close();
} else {
    header("Location: formulario.php");
    exit;
}
?>