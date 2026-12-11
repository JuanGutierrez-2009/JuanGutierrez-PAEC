# 📘 Plantilla de Documentación Técnica (README.md)
> **Materia:** Implementación de Aplicaciones Web  
> **Semana 14:** Documentación Técnica, Estructura y Proceso de Despliegue  
> **Instrucciones:** Sustituye los textos entre corchetes `[COMPLETAR AQUÍ]` con la información específica de tu sitio web.

---

## 📌 1. Información General del Proyecto

* **Nombre del Proyecto:** `[Denunciando acoso]`
* **Institución:** `[Centro de Bachillerato Tecnológico Industrial y de Servicios No. 49 "José Santana"]`
* **Equipo de Desarrollo / Autores:**
  * `[Juan Luis Gutiérrez García - Rol: Desarrollo Full-Stack]`
  * `[Angel Samadhy Bautista Rangel - Rol: Desarrollo Full-Stack]`
  * `[Loghan Eduardo Estrada García - Rol: Desarrollo Full-Stack]`
* **Grupo y Turno:** `[5º Semestre - Grupo F]`
* **Profesor(a):** `[Dunia Luna Martinez]`
* **Enlace al Repositorio en GitHub:** `[https://github.com/JuanGutierrez-2009/JuanGutierrez-PAEC]`
* **Enlace al Sitio Web Publicado:** `[https://jl2009bullying.gamer.free/]`

---

## 🎯 2. Descripción General y Propósito del Sitio

### 2.1 ¿Qué es este sitio web?
`[Es una sección donde estudiantes pueden ser libres de denunciar anonimamente situaciones que esten viviendo de acoso o bullying. También es una herramienta útil para maestros y directivos del plantel ya que les ayuda a conocer la situacion de convivencia en la que se encuentra la institución y poder ayudar de alguna manera a mejorar la convivencia entre la comunidad estudiantil.]`

### 2.2 Problema que resuelve
* `[Permite que los estudiantes mediante un alias(sin exponer su identidad real) puedan sentirse libres de exponer como viven la convivencia y el respeto dentro del plantel, pudiendo denunciar situaciones de bullying.]`
* `[Reune además información sobre el conocimiento de la comunidad acerca del bullying, les da una breve orientación de acciones en casa o en la escuela para prevenir situaciones de acoso y en caso de ser victima proporciona contactos de ayuda.]`

### 2.3 Público Objetivo
1. **Jovenes estudiantes de entre 12 a 18 años:** Para informarse acerca del bullying, enviar mensajes anonimos de situaciones de acoso que esten viviendo y proporcionarles apoyo .
2. **Docentes y Orientadores:** Para conocer las situaciones que ocurren entre la comunidad estudiantil y tomar accion.

---

## 💻 3. Requisitos del Sistema y Stack Tecnológico

|   Capa / Herramienta     | Tecnología / Programa | Versión Recomendada | Función en el Proyecto |
| :--- | :--- | :--- | :--- |
| **Frontend**             | HTML 5, CSS3, JavaScript | Última versión | HTML5 para la estructura de vistas de la página en (`index.html`, `registro.html`, `inicio.php`, `formulario.php`, `contacto.php`), CSS3 para los estilos en (`estilos.css`), Javascript para el contador de caracteres del relato y avisos al usuario. |
| **Backend**              | PHP (PDO) | Última versión | Autenticación y sesiones (`login.php`, `registro.php`), validación en servidor, hash de contraseñas, consultas preparadas con PDO y procesamiento del cuestionario (`procesar.php`) |
| **Base de Datos**        | MySQL | Última versión | Almacenamiento de cuentas (`usuarios`) y respuestas del cuestionario (`formulario`). |
| **Servidor Local**       | XAMPP | Última versión | Entorno de desarrollo y pruebas antes de subir el proyecto a hosting. |
| **Hosting Remoto**       | InfinityFree | Última versión | Alojamiento web en línea para públicar el sitio y la base de datos. |
| **Gestión BD Remota**    | phpMyAdmin en InfinityFree | Última versión | Administración de la base de datos remota y consulta de registros. |
| **Transferencia FTP**    | FileZilla | Última versión | Herramienta para la subida y sincronización de archivos en el directorio `htdocs` del servidor. |
| **Control de Versiones** | Git y GitHub | Última versión | Control de cambios y resplado de versiones del proyecto en el repositorio. |
| **Editor de Código**     | Visual Studio Code | Última versión | Creación y edición del código y archivos del proyecto. |

---

## 📂 4. Estructura de Directorios del Proyecto

```text
mi-pagina-web/
├── conexion.php     # Conexión PDO a la base de datos MySQL
├── contacto.php     # Página de informacion de contactos de ayuda y orientación profesional
├── estilos.css      # Estilos visuales, alertas y diseño responsivo
├── formulario.php   # Cuestionario de 26 preguntas y un cuadro de texto opcional (hasta 1,000 caracteres)
├── index.html       # Pantalla de inicio de sesión
├── inicio.php       # Página principal informativa
├── login.php        # Validación de credenciales e inicio de sesión
├── logo.jpg         # Logotipo del proyecto que se puee observar en el encabezado
├── procesar.php     # Validación y guardado de respuestas en la tabla `formulario`
├── README.md        # Documentación técnica del proyecto
├── registro.html    # Pantalla donde el usuario se puede registrar con alias y contraseña
└── registro.php     # Validación, hash de contraseña y registro en la tabla `usuarios`
```

### Descripción de Archivos Clave:
* **`conexion.php`**: Configura la conexión a la base de datos MySQL mediante **PDO**, avisando en caso de errores, el retorno asociativo por defecto (`FETCH_ASSOC`) y desactivando la emulación de consultas preparadas para prevenir inyecciones SQL.
* **`index.html` y `login.php`**: Gestiona el acceso al sistema. `index.html` presenta el formulario de inicio de sesión y muestra alertas ante errores, mientras que `login.php` valida la credencial del alias, verifica la contraseña cifrada con `password_verify()`, regenera el ID de sesión e inicia la sesión mostrando `inicio.php`.
* **`registro.html` y `registro.php`**: Permiten crear una cuenta mediante un alias anónimo y una contraseña de al menos 8 caracteres. `registro.php` verifica que el alias no exista previamente en la base de datos en la tabla `usuarios`, encripta la contraseña con `password_hash()` y abre la sesión automáticamente.
* **`inicio.php`**: Pantalla principal protegida por sesión para obligar al usuario a iniciar sesion antes de entrar, muestra también informacion explica qué es el bullying y presenta medidas de prevención.
* **`formulario.php` y `procesar.php`**: `formulario.php` muestra el cuestionario de 26 preguntas cerradas, el campo de texto opcional y las alertas de confirmación o error; `procesar.php` valida las respuestas en el servidor y las inserta en la tabla `formulario`.
* **`contacto.php`**: Página de información protegida por el inicio de sesión que muestra lineas de información y ayuda profesional.
* **`estilos.css`**: Hoja de estilos que define el aspecto visual del sitio, las tarjetas informativas, los formularios, la adaptación responsiva a dispositivos móviles y mas cosas.
 

---

## 🛠️ 5. Guía de Instalación y Configuración Local (XAMPP)

1. **Clonar Repositorio:**
   ```bash
   cd C:/xampp/htdocs/
   git clone [URL-DE-TU-REPOSITORIO]
   ```
2. **Iniciar Servidores en XAMPP Control Panel:** Iniciar Apache y MySQL.
3. **Importar Base de Datos:**
   * Entrar a `http://localhost/phpmyadmin`.
   * Crear base de datos local e importar `schema.sql`.
4. **Verificar `db.php` Local:**
   ```php
   $host = 'localhost';
   $dbname = 'cbtis_web';
   $user = 'root';
   $password = '';
   ```
5. **Prueba en Navegador:** Abrir `http://localhost/tu_proyecto/index.php`.

---

## 🚀 6. Guía de Despliegue en Producción (InfinityFree + FileZilla)

1. **Crear Base de Datos Remota:** En InfinityFree ⟶ MySQL Databases ⟶ Abrir phpMyAdmin ⟶ Ejecutar script SQL de la tabla.
2. **Actualizar `db.php` para Producción:**
   ```php
   $host     = "sqlXXX.infinityfree.com";
   $dbname   = "epiz_XXXX_web";
   $user     = "epiz_XXXX";
   $password = "CLAVE_ASIGNADA";
   ```
3. **Subir por FTP en FileZilla:**
   * Conectar con Servidor FTP (`ftpupload.net`), Usuario (`epiz_XXXX`), Puerto 21.
   * Transferir todos los archivos locales dentro de la carpeta pública **`htdocs`**.
   * Confirmar que el archivo inicial sea `index.php`.

---

## 🛡️ 7. Arquitectura de Datos y Seguridad Web

### 7.1 Esquema de la Tabla `mensajes`
|    Campo  |       Tipo     |     Llave   |           Descripción            |
| :--- | :--- | :--- | :--- |
| `id`      | `INT`          | Primary Key | Autoincremental                  |
| `mensaje` | `VARCHAR(500)` | NOT NULL    | Texto ingresado por el usuario   |
| `fecha`   | `TIMESTAMP`    | DEFAULT     | Timestamp de registro automático |

### 7.2 Medidas de Seguridad
1. **Consultas Preparadas PDO:** Evitan la manipulación directa de sentencias SQL en PHP.
2. **Sanitización XSS:** Aplicación de `htmlspecialchars()` en salidas de texto.
3. **Validación Doble Capa:** HTML5 en cliente + PHP en servidor.

---

## 📊 8. Control de Calidad: Pruebas y Rendimiento

* **Pruebas Funcionales:** Verificación de envíos correctos y bloqueo de campos vacíos.
* **Auditoría Lighthouse:** Puntuación de rendimiento \(\ge 85\), carga \(< 3\) segundos e imágenes optimizadas en WebP.

---

## 🔄 9. Flujo de Trabajo con Git y GitHub

```bash
git status
git add .
git commit -m "Semana 14: Finaliza documentación técnica README.md"
git push origin main
```

---

## 📝 10. Conclusiones

Documentación técnica estructurada para mantener la trazabilidad, seguridad y despliegue del proyecto web.
