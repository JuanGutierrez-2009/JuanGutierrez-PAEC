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
    <title>Denunciando Acoso</title>
    <link rel="stylesheet" href="estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="logo-centro">
            <img src="logo.jpg" alt="Logotipo" class="logo-perron"/>
        </div>

        <nav class="menu">
            <a href="inicio.php" class="activo">Inicio</a>
            <a href="formulario.php">Formulario</a>
            <a href="contacto.php">Ayuda</a>
        </nav>

        <div class="hero-text">
            <h2>Dile no al acoso</h2>
            <p>Hola, <strong><?= $aliasSeguro ?></strong>. Una comunidad segura comienza con el respeto.</p>
        </div>
    </header>

    <main class="main-content">
        <section class="carta-de-infomracion">
            <div class="icono">🧠</div>
            <div class="card-body">
                <h2>¿Qué es el bullying?</h2>
                <p>El bullying, también llamado intimidación o acoso, es una conducta escolar repetitiva que afecta el normal comportamiento de la víctima y/o de la clase, tanto fuera como dentro de un centro educativo. Las conductas que causan sufrimiento a las personas son variadas e incluyen: insultos, apodos, emboscadas, ignorar, excluir, dañar las pertenencias, amenazar, empujar, pegar, entre otras. Ademas de conductas de maltrato verbal, físico y/o psicológico.</p>
            </div>
        </section>

        <section class="carta-de-infomracion">
            <div class="icono">🏠</div>
            <div class="card-body">
                <h2>¿Qué podemos hacer desde casa?</h2>
                <p>Algunas acciones que podemos tomar para prevenir el bullying o apoyar a los afectados son:</p>

                <ul class="lista-prevencion">
                    <li><strong>Comunicación abierta:</strong> Escucha a tus hijos a diario y sin juzgar para que sientan la confianza de contarte cualquier problema.</li>
                    <li><strong>Educa en empatía:</strong> Enséñales a respetar las diferencias de los demás y a resolver conflictos mediante el diálogo, nunca con violencia.</li>
                    <li><strong>Establece límites en redes:</strong> Supervisa el uso de la tecnología para evitar y detectar a tiempo casos de ciberbullying.</li>
                    <li><strong>Romper el silencio:</strong> Reportar cualquier agresión (física, verbal o digital) de inmediato.</li>
                </ul>
            </div>
        </section>

        <section class="carta-de-infomracion">
            <div class="icono">🏫</div>
            <div class="card-body">
                <h2>¿Qué podemos hacer en el ambiente escolar?</h2>
                <p>Algunas acciones que podemos tomar para prevenir el bullying o apoyar a los afectados en el ambiente escolar son:</p>

                <ul class="lista-prevencion">
                    <li><strong>Cero tolerancia:</strong> Implementar protocolos claros de actuación e intervención inmediata ante cualquier reporte de agresión.</li>
                    <li><strong>Zonas seguras:</strong> Mantener supervisión activa en áreas comunes como pasillos, patios, comedores y baños.</li>
                    <li><strong>Fomentar la inclusión:</strong> Crear actividades que unan al grupo.</li>
                    <li><strong>No ser cómplices:</strong> No participar en burlas, rumores ni compartir contenido ofensivo en redes sociales.</li>
                    <li><strong>Apoyar al afectado:</strong> Integrar a los compañeros que se queden solos y demostrarles empatía.</li>
                </ul>
            </div>
        </section>

        <section class="carta-de-infomracion">
            <div class="icono">📌</div>
            <div class="card-body">
                <h2>¿Vives o conoces a alguien que vive un caso de bullying?</h2>
                <p>No estás solo. Llena el formulario para reportar la situación de forma confidencial y recibir orientación.</p>
                <a href="formulario.php" class="btn-denunciar">Denúncialo</a>
            </div>
        </section>
    </main>

    <footer>
        <p>Proyecto escolar de bullying.</p>
    </footer>
</body>
</html>
