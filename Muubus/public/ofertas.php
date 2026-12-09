<?php
session_start();
require '../conexion_usuarios.php';

// Si no ha iniciado sesión, redirigir al login
if (!isset($_SESSION['usuario_id'])) {
    $_SESSION['mensaje_login'] = "Para beneficiarte de las ofertas de Muubus, es necesario que inicies sesión en tu cuenta.";
    header("Location: inicio_sesion.php");
    exit;
}

$mensaje = '';

// añadimos una fecha límite para el día de nacimiento del comprador
$fecha_limite = date('Y-m-d', strtotime('-14 years'));

?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximumscale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="../estilos/estilos.css">
    <script src="../js/obtenerDestinos.js" defer></script>
    <title>Ofertas</title>
</head>

<body>
    <div class="layout">
        <header class="layout-header">
            <a href="index.php"><img class="logo" src="../imagenes/muubus_logo.png"></a>

            <div class="botones_sesion">
                <a href="perfil.php">
                    <button class="btn-violeta" type="button">Mi perfil</button>
                </a>
            </div>


        </header>
        <nav class="barra_nav">
            <ul class="links_nav">
                <li><a href="horarios.php">Todos los horarios</a></li>
                <li><a href="ofertas.php">Ofertas y descuentos</a></li>
                <li class="li_submenu"><a>Sobre Muubus</a>
                    <ul class="submenu">
                        <a href="historia.php">
                            <li class="item_submenu">Nuestra historia</li>
                        </a>
                        <a href="compromiso.php">
                            <li class="item_submenu">Compromiso con el medio ambiente</li>
                        </a>
                    </ul>
                </li>
            </ul>
        </nav>

        <main>

            <button id="btn-arriba" type="button" aria-label="Volver arriba">↑</button>


            <script>
                const btnArriba = document.getElementById("btn-arriba");

                window.addEventListener("scroll", () => {
                    btnArriba.style.display = window.scrollY > 150 ? "block" : "none";
                });

                btnArriba.addEventListener("click", () => {
                    window.scrollTo({ top: 0, behavior: "smooth" });
                });
            </script>

            <h2>Tajeta de transporte metropolitano</h2>
            <h4>¡Muubus es compatible con la tarjeta de transporte público gallego!</h4>
            <img src="../imagenes/tarjeta.jpg" class="tarjeta">
            <p>¿Aún no la tienes? Solicítala desde el siguiente formulario: </p>
            <fieldset class="fieldset_formulario">
                <form method="POST" action="tarjeta_solicitada.php">
                    <label for="nombre" id="nombre">Nombre:</label>
                    <input type="text" id="nombre" name="nombre_tarjeta" pattern="[a-zA-ZÁÉÍÓÚáéíóúÑñÜü\s]+" required>

                    <label for="apellidos" id="apellidos">Apellidos:</label>
                    <input type="text" id="apellidos" name="apellidos_tarjeta" pattern="[a-zA-ZÁÉÍÓÚáéíóúÑñÜü\s]+"
                        required>

                    <label for="direccion" id="direccion">Dirección:</label>
                    <input type="text" id="direccion" name="direccion_tarjeta" required>

                    <label for="fecha_nac" id="fecha_nac">Introduce tu fecha de nacimiento:</label>
                    <input type="date" id="fecha_nac" name="fecha_nac_tarjeta" max="<?= $fecha_limite ?>" required>

                    <label for="dni" id="dni">Documento de Identificación:</label>
                    <input type="text" id="dni" name="dni_tarjeta" minlength="9" maxlength="9" pattern="[0-9]{8}[A-Z]"
                        required>

                    <label for="correo" id="correo">Correo electrónico:</label>
                    <input type="email" id="correo" name="correo">

                    <button class="btn-violeta" type="reset">Borrar</button>
                    <button class="btn-violeta" type="submit">Solicitar</button>
                </form>
            </fieldset>

            <img src="../imagenes/separador.png" class="separador">

            <h2>¿Viajas a diario con nosotros?</h2>
            <h4>Ahora con Muubus, obtén vale de descuento si usas nuestros servicios al menos la mitad del mes.</h4>
            <p>Obtén un descuento del 15% si usas Muubus para ir y volver durante 15 días o más.</p>
            <fieldset class="fieldset_formulario">
                <form action="generar_ticket_descuento.php" method="POST">
                    <label for="nombre" id="nombre">Nombre:</label>
                    <input type="text" id="nombre" name="nombre" pattern="[a-zA-ZÁÉÍÓÚáéíóúÑñÜü\s]+" required>

                    <label for="apellidos" id="apellidos">Apellidos:</label>
                    <input type="text" id="apellidos" name="apellidos" pattern="[a-zA-ZÁÉÍÓÚáéíóúÑñÜü\s]+" required>

                    <label for="direccion" id="direccion">Dirección:</label>
                    <input type="text" id="direccion" name="direccion" required>

                    <label for="dni" id="dni">Documento de Identificación:</label>
                    <input type="text" id="dni" name="dni" minlength="9" maxlength="9" pattern="[0-9]{8}[A-Z]" required>

                    <label for="fecha_nac" id="fecha_nac">Introduce tu fecha de nacimiento:</label>
                    <input type="date" id="fecha_nac" name="fecha_nac" max="<?= $fecha_limite ?>" required>

                    <select id="origen" name="origen" required>
                        <option value="">Selecciona tu parada de origen habitual:</option>
                        <?php
                        require_once '../conexion.php';
                        $consulta = "SELECT * FROM parada";
                        $stmt = $conProyecto->prepare($consulta);

                        try {
                            $stmt->execute();
                            while ($filas = $stmt->fetch(PDO::FETCH_OBJ)) {
                                echo "<option value='{$filas->id_parada}'>{$filas->nombre}</option>";
                            }
                        } catch (PDOException $ex) {
                            die("Error al recuperar las paradas: " . $ex->getMessage());
                        }

                        ?>
                    </select>

                    <!-- Desplegable con las posibles paradas de destino (varían según el origen elegido) -->
                    <label for="destino">Selecciona tu parada de destino habitual:</label>
                    <select id="destino" name="destino" required disabled>
                        <option value="">Primero selecciona un origen</option>
                    </select>

                    <button class="btn-violeta" type="reset">Borrar</button>
                    <button class="btn-violeta" type="submit">Solicitar</button>
                </form>
            </fieldset>
        </main>

        <footer class="layout-footer">

            <!-- Datos de contacto -->
            <p>¿Tienes una consulta que hacer a Muubus? ¡Contáctanos!:</p>
            <p>Número de teléfono: +34 986 55 44 66</p>
            <p>Correo electrónico: <a href="mailto:muubus_autobuses@gmail.com"
                    target="_blank">muubus_autobuses@gmail.com</a></p>

            <!-- Formulario de consulta rápida -->
            <form name="enviarConsulta" method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                <label for="correoUsuario">Introduzca su correo electrónico:</label>
                <input type="email" name="correoUsuario"><br>
                <label for="cajaTexto">Introduzca el motivo del contacto:</label>
                <textarea name="cajaTexto"></textarea><br>
                <button class="btn-violeta" type="reset">Borrar</button>
                <button class="btn-violeta" type="submit">Enviar</button>
            </form>

            <!-- Redes sociales -->
            <p>Nuestras redes:</p>
            <a href="https://www.instagram.com/" target="_blank"><img class="img-redes" id="ig"
                    src="../imagenes/instagram-logo.png"></a>
            <a href="https://x.com/?lang=es" target="_blank"><img class="img-redes" id="tw"
                    src="../imagenes/twitter.png"></a>
        </footer>
    </div>
</body>

</html>