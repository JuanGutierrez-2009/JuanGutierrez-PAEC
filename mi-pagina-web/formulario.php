<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: index.html");
    exit;
}

$aliasSeguro = htmlspecialchars($_SESSION["nom_usuario"] ?? "Usuario", ENT_QUOTES, "UTF-8");
$enviado = isset($_GET["enviado"]) && $_GET["enviado"] === "1";
$errorCodigo = $_GET["error"] ?? "";

$mensajeError = "";
if ($errorCodigo === "incompleto") {
    $mensajeError = "Por favor responde todas las preguntas (1 a 26) con 'Sí' o 'No'.";
} elseif ($errorCodigo === "longitud") {
    $mensajeError = "El relato o comentario no puede superar los 1,000 caracteres.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario - Denunciando Acoso</title>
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
            <a href="formulario.php" class="activo">Formulario</a>
            <a href="contacto.php">Ayuda</a>
        </nav>

        <div class="hero-text">
            <h2>Cuentanos tu situación</h2>
            <p>Participante: <strong><?= $aliasSeguro ?></strong>. Responde este formulario con sinceridad para conocer cómo se vive la convivencia y el respeto en el plantel.</p>
        </div>
    </header>

    <main class="main-content">
        <?php if ($enviado): ?>
            <p class="mensaje-exito">Tus respuestas se guardaron correctamente.</p>
        <?php endif; ?>

        <?php if ($mensajeError !== ""): ?>
            <p class="mensaje-error"><?= htmlspecialchars($mensajeError, ENT_QUOTES, "UTF-8") ?></p>
        <?php endif; ?>

        <form id="form-acoso" action="procesar.php" method="POST">

            <p class="pregunta-texto">1. ¿Sabes lo que es el acoso (bullying)?</p>
            <div class="opciones">
                <label class="opcion" for="p1_si"><input type="radio" id="p1_si" name="pregunta_1" value="si" required>Sí</label>
                <label class="opcion" for="p1_no"><input type="radio" id="p1_no" name="pregunta_1" value="no">No</label>
            </div>

            <p class="pregunta-texto">2. ¿Alguna vez has sufrido algún tipo de acoso?</p>
            <div class="opciones">
                <label class="opcion" for="p2_si"><input type="radio" id="p2_si" name="pregunta_2" value="si" required>Sí</label>
                <label class="opcion" for="p2_no"><input type="radio" id="p2_no" name="pregunta_2" value="no">No</label>
            </div>

            <p class="pregunta-texto">3. ¿Alguna vez te has sentido violentado por algún compañero de clase?</p>
            <div class="opciones">
                <label class="opcion" for="p3_si"><input type="radio" id="p3_si" name="pregunta_3" value="si" required>Sí</label>
                <label class="opcion" for="p3_no"><input type="radio" id="p3_no" name="pregunta_3" value="no">No</label>
            </div>

            <p class="pregunta-texto">4. ¿Consideras que el bullying también incluye agresiones verbales?</p>
            <div class="opciones">
                <label class="opcion" for="p4_si"><input type="radio" id="p4_si" name="pregunta_4" value="si" required>Sí</label>
                <label class="opcion" for="p4_no"><input type="radio" id="p4_no" name="pregunta_4" value="no">No</label>
            </div>

            <p class="pregunta-texto">5. ¿Consideras que la exclusión social es una forma de acoso?</p>
            <div class="opciones">
                <label class="opcion" for="p5_si"><input type="radio" id="p5_si" name="pregunta_5" value="si" required>Sí</label>
                <label class="opcion" for="p5_no"><input type="radio" id="p5_no" name="pregunta_5" value="no">No</label>
            </div>

            <p class="pregunta-texto">6. ¿Te sientes seguro dentro del plantel?</p>
            <div class="opciones">
                <label class="opcion" for="p6_si"><input type="radio" id="p6_si" name="pregunta_6" value="si" required>Sí</label>
                <label class="opcion" for="p6_no"><input type="radio" id="p6_no" name="pregunta_6" value="no">No</label>
            </div>

            <p class="pregunta-texto">7. ¿Crees que en el plantel existe un problema grave de bullying?</p>
            <div class="opciones">
                <label class="opcion" for="p7_si"><input type="radio" id="p7_si" name="pregunta_7" value="si" required>Sí</label>
                <label class="opcion" for="p7_no"><input type="radio" id="p7_no" name="pregunta_7" value="no">No</label>
            </div>

            <p class="pregunta-texto">8. ¿Es común que escuches comentarios ofensivos o burlas dentro del plantel?</p>
            <div class="opciones">
                <label class="opcion" for="p8_si"><input type="radio" id="p8_si" name="pregunta_8" value="si" required>Sí</label>
                <label class="opcion" for="p8_no"><input type="radio" id="p8_no" name="pregunta_8" value="no">No</label>
            </div>

            <p class="pregunta-texto">9. ¿Te sientes seguro dentro del salón con tus compañeros?</p>
            <div class="opciones">
                <label class="opcion" for="p9_si"><input type="radio" id="p9_si" name="pregunta_9" value="si" required>Sí</label>
                <label class="opcion" for="p9_no"><input type="radio" id="p9_no" name="pregunta_9" value="no">No</label>
            </div>

            <p class="pregunta-texto">10. ¿Te sientes seguro en los baños del plantel?</p>
            <div class="opciones">
                <label class="opcion" for="p10_si"><input type="radio" id="p10_si" name="pregunta_10" value="si" required>Sí</label>
                <label class="opcion" for="p10_no"><input type="radio" id="p10_no" name="pregunta_10" value="no">No</label>
            </div>

            <p class="pregunta-texto">11. ¿Te sientes seguro en las canchas del plantel?</p>
            <div class="opciones">
                <label class="opcion" for="p11_si"><input type="radio" id="p11_si" name="pregunta_11" value="si" required>Sí</label>
                <label class="opcion" for="p11_no"><input type="radio" id="p11_no" name="pregunta_11" value="no">No</label>
            </div>

            <p class="pregunta-texto">12. ¿Te sientes seguro en las áreas sociales como los jardines del plantel?</p>
            <div class="opciones">
                <label class="opcion" for="p12_si"><input type="radio" id="p12_si" name="pregunta_12" value="si" required>Sí</label>
                <label class="opcion" for="p12_no"><input type="radio" id="p12_no" name="pregunta_12" value="no">No</label>
            </div>

            <p class="pregunta-texto">13. ¿Sientes que los profesores y directivos intervienen cuando ven una situación de falta de respeto?</p>
            <div class="opciones">
                <label class="opcion" for="p13_si"><input type="radio" id="p13_si" name="pregunta_13" value="si" required>Sí</label>
                <label class="opcion" for="p13_no"><input type="radio" id="p13_no" name="pregunta_13" value="no">No</label>
            </div>

            <p class="pregunta-texto">14. ¿Crees que el ambiente en tu grupo escolar es respetuoso entre compañeros?</p>
            <div class="opciones">
                <label class="opcion" for="p14_si"><input type="radio" id="p14_si" name="pregunta_14" value="si" required>Sí</label>
                <label class="opcion" for="p14_no"><input type="radio" id="p14_no" name="pregunta_14" value="no">No</label>
            </div>

            <p class="pregunta-texto">15. ¿Alguna vez te has sentido violentado o intimidado por algún docente o personal de la escuela?</p>
            <div class="opciones">
                <label class="opcion" for="p15_si"><input type="radio" id="p15_si" name="pregunta_15" value="si" required>Sí</label>
                <label class="opcion" for="p15_no"><input type="radio" id="p15_no" name="pregunta_15" value="no">No</label>
            </div>

            <p class="pregunta-texto">16. Si viviste una situación de acoso, ¿buscaste ayuda de alguien en la escuela?</p>
            <div class="opciones">
                <label class="opcion" for="p16_si"><input type="radio" id="p16_si" name="pregunta_16" value="si" required>Sí</label>
                <label class="opcion" for="p16_no"><input type="radio" id="p16_no" name="pregunta_16" value="no">No</label>
            </div>

            <p class="pregunta-texto">17. Si no pediste ayuda, ¿la razón pudo ser por temor a represalias?</p>
            <div class="opciones">
                <label class="opcion" for="p17_si"><input type="radio" id="p17_si" name="pregunta_17" value="si" required>Sí</label>
                <label class="opcion" for="p17_no"><input type="radio" id="p17_no" name="pregunta_17" value="no">No</label>
            </div>

            <p class="pregunta-texto">18. Si no pediste ayuda, ¿la razón pudo ser por sentir que no harían nada?</p>
            <div class="opciones">
                <label class="opcion" for="p18_si"><input type="radio" id="p18_si" name="pregunta_18" value="si" required>Sí</label>
                <label class="opcion" for="p18_no"><input type="radio" id="p18_no" name="pregunta_18" value="no">No</label>
            </div>

            <p class="pregunta-texto">19. Si no pediste ayuda, ¿la razón pudo ser por vergüenza?</p>
            <div class="opciones">
                <label class="opcion" for="p19_si"><input type="radio" id="p19_si" name="pregunta_19" value="si" required>Sí</label>
                <label class="opcion" for="p19_no"><input type="radio" id="p19_no" name="pregunta_19" value="no">No</label>
            </div>

            <p class="pregunta-texto">20. Si no pediste ayuda, ¿la razón pudo ser porque lo resolviste solo/a?</p>
            <div class="opciones">
                <label class="opcion" for="p20_si"><input type="radio" id="p20_si" name="pregunta_20" value="si" required>Sí</label>
                <label class="opcion" for="p20_no"><input type="radio" id="p20_no" name="pregunta_20" value="no">No</label>
            </div>

            <p class="pregunta-texto">21. ¿Has presenciado situaciones de acoso o burla hacia algún compañero/a en la escuela?</p>
            <div class="opciones">
                <label class="opcion" for="p21_si"><input type="radio" id="p21_si" name="pregunta_21" value="si" required>Sí</label>
                <label class="opcion" for="p21_no"><input type="radio" id="p21_no" name="pregunta_21" value="no">No</label>
            </div>

            <p class="pregunta-texto">22. ¿Has visto que algún compañero sea excluido sistemáticamente de trabajos en equipo o convivencias?</p>
            <div class="opciones">
                <label class="opcion" for="p22_si"><input type="radio" id="p22_si" name="pregunta_22" value="si" required>Sí</label>
                <label class="opcion" for="p22_no"><input type="radio" id="p22_no" name="pregunta_22" value="no">No</label>
            </div>

            <p class="pregunta-texto">23. ¿Consideras que los alumnos que sufren acoso suelen pedir ayuda fácilmente?</p>
            <div class="opciones">
                <label class="opcion" for="p23_si"><input type="radio" id="p23_si" name="pregunta_23" value="si" required>Sí</label>
                <label class="opcion" for="p23_no"><input type="radio" id="p23_no" name="pregunta_23" value="no">No</label>
            </div>

            <p class="pregunta-texto">24. ¿Crees que denunciar el bullying en la escuela realmente ayuda a solucionar el problema?</p>
            <div class="opciones">
                <label class="opcion" for="p24_si"><input type="radio" id="p24_si" name="pregunta_24" value="si" required>Sí</label>
                <label class="opcion" for="p24_no"><input type="radio" id="p24_no" name="pregunta_24" value="no">No</label>
            </div>

            <p class="pregunta-texto">25. ¿Has sido víctima de burlas, insultos o difusión de rumores a través de redes sociales?</p>
            <div class="opciones">
                <label class="opcion" for="p25_si"><input type="radio" id="p25_si" name="pregunta_25" value="si" required>Sí</label>
                <label class="opcion" for="p25_no"><input type="radio" id="p25_no" name="pregunta_25" value="no">No</label>
            </div>

            <p class="pregunta-texto">26. ¿Has sido víctima de difusión de rumores a través de redes sociales gracias a imágenes creadas con inteligencia artificial?</p>
            <div class="opciones">
                <label class="opcion" for="p26_si"><input type="radio" id="p26_si" name="pregunta_26" value="si" required>Sí</label>
                <label class="opcion" for="p26_no"><input type="radio" id="p26_no" name="pregunta_26" value="no">No</label>
            </div>

            <p class="pregunta-texto">27. Cuéntanos tu caso o situación (opcional)</p>
            <textarea id="relato_caso" name="relato_caso" class="textarea-caso" rows="5" maxlength="1000" placeholder="Escribe aquí tu caso (máximo 1,000 caracteres)"></textarea>
            <div class="contador-caso">
                <span id="contador-caracteres">0</span> / 1000 caracteres
            </div>

            <button type="submit" class="btn-enviar">Enviar respuestas</button>
        </form>
    </main>

    <footer>
        <p>Proyecto escolar de bullying.</p>
    </footer>

    <script>
        const textareaCaso = document.getElementById('relato_caso');
        const contadorCaso = document.getElementById('contador-caracteres');
        if (textareaCaso && contadorCaso) {
            textareaCaso.addEventListener('input', () => {
                contadorCaso.textContent = textareaCaso.value.length;
            });
        }
    </script>
    <script>
        const paramsEnvio = new URLSearchParams(window.location.search);
        if (paramsEnvio.get("enviado") === "1") {
            alert("Tus respuestas se guardaron correctamente.");
        }
    </script>

</body>
</html>
