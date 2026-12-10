<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: index.html");
    exit;
}

$aliasSeguro = htmlspecialchars($_SESSION["nom_usuario"] ?? "Usuario", ENT_QUOTES, "UTF-8");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ayuda Profesional - Denunciando Acoso</title>
    <link rel="stylesheet" href="estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="logo-centro">
            <img src="logo.jpg" alt="Logotipo" class="logo-perron"/>
        </div>

        <nav class="menu">
            <a href="inicio.php">Inicio</a>
            <a href="formulario.php">Formulario</a>
            <a href="contacto.php" class="activo">Ayuda</a>
        </nav>

        <div class="hero-text">
            <h2>¿Necesitas ayuda profesional?</h2>
            <p><?= $aliasSeguro ?>, en caso de necesitar ayuda más profesional, aquí tienes contactos de apoyo y orientación.</p>
        </div>
    </header>

    <main class="main-content">
        <section class="carta-de-infomracion">
            <div class="icono">💜</div>
            <div class="card-body">
                <h2>Chatbot Violeta (Gobierno de Jalisco)</h2>
                <p><strong>Teléfono / WhatsApp:</strong> 33 1415 1002</p>
                <p>Envía mensaje para recibir orientación en casos de violencia o acoso contra la mujer.</p>
            </div>
        </section>

        <section class="carta-de-infomracion">
            <div class="icono">📞</div>
            <div class="card-body">
                <h2>Línea de la Vida</h2>
                <p><strong>Teléfono:</strong> 800 911 2000</p>
                <p>Apoyo en salud mental y contención emocional.</p>
            </div>
        </section>

        <section class="carta-de-infomracion">
            <div class="icono">🛡️</div>
            <div class="card-body">
                <h2>DIF Jalisco</h2>
                <p><strong>Teléfono:</strong> 33 3030 3800</p>
                <p>Para reportes de maltrato infantil o violencia familiar.</p>
            </div>
        </section>
    </main>

    <footer>
        <p>Proyecto escolar de bullying.</p>
    </footer>
</body>
</html>
