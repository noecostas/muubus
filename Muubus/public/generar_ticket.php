<?php

session_start();

$nombre = $_POST['nombre'];
$apellidos = $_POST['apellidos'];
$hora_origen = $_POST['hora_origen'];
$hora_destino = $_POST['hora_destino'];
$origen = $_POST['origen'];
$destino = $_POST['destino'];
$nombre_origen = $_POST['nombre_origen'];
$nombre_destino = $_POST['nombre_destino'];
$fecha = $_POST['fecha'];
$personas = $_POST['personas'];
$precio = 1.50 * $personas;

?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximumscale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="../estilos/estilos.css">

    <style>
        @media print {

            /* Oculta todo el contenido de la página */
            body * {
                visibility: hidden;
            }

            /* Muestra únicamente el ticket y su contenido */
            .ticket,
            .ticket * {
                visibility: visible;
            }

            /* Coloca el ticket arriba a la izquierda en el documento */
            .ticket {
                position: center;
                left: 0;
                top: 0;
                width: 100%;
            }
        }
    </style>

    <title>Ticket comprado</title>
</head>

<body>
    <div class="layout">
        <header class="layout-header">
            <a href="index.php"><img class="logo" src="../imagenes/muubus_logo.png"></a>

            <div class="botones_sesion">
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <a href="perfil.php">
                        <button class="btn-violeta" type="button">Mi perfil</button>
                    </a>
                <?php else: ?>
                    <a href="inicio_sesion.php">
                        <button class="btn-violeta" type="button">Inicio Sesión</button>
                    </a>
                    <a href="registro_usuario.php">
                        <button class="btn-violeta" type="button">Regístrate</button>
                    </a>
                <?php endif; ?>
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
        <div class="layout-main">
            <fieldset class="ticket">
                <img class="logo-ticket" src="../imagenes/muubus_logo_byn.png">
                <p>Conserve el billete hasta el final del trayecto</p>
                <p>-----------------------------------------------------------------------</p>
                <b>
                    <p>Parada origen: <?= $origen ?>, <?= $nombre_origen ?>, <?= $hora_origen ?>
                    <p>→ </p>
                    <p>Parada destino: <?= $destino ?>, <?= $nombre_destino ?>, <?= $hora_destino ?>
                </b>
                <p><?= $fecha ?></p>

                <p><?= $nombre ?> <?= $apellidos ?></p>

                <p>Total para <?= $personas ?> personas: <?= $precio ?>€</p>


            </fieldset>

            <!-- Botón que dispara la descarga/impresión -->
            <button class="btn-violeta" onclick="window.print()">Descargar Ticket (PDF)</button>

            <a href="index.php"><button class="btn-violeta">Ir a inicio</button></a>
        </div>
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