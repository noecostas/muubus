<?php

$nombre = $_POST['nombre'];
$apellidos = $_POST['apellidos'];
$origen = $_POST['origen'];
$destino = $_POST['destino'];

require_once '../conexion.php';
$consulta_origen = "SELECT nombre FROM parada WHERE id_parada = :origen";
$stmt_origen = $conProyecto->prepare($consulta_origen);

try {
    $stmt_origen->execute([':origen'=> $origen]);
    $nombre_origen = $stmt_origen->fetchColumn();
} catch (PDOException $ex) {
    die("Error al recuperar la parada de origen: " . $ex->getMessage());
}


$consulta_destino = "SELECT nombre FROM parada WHERE id_parada = :destino";
$stmt_destino = $conProyecto->prepare($consulta_destino);

try {
    $stmt_destino->execute([':destino' => $destino]);
    $nombre_destino = $stmt_destino->fetchColumn();
} catch (PDOException $ex) {
    die("Error al recuperar la parada de destino: " . $ex->getMessage());
}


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

    <title>Ticket descuento</title>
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
        <div class="layout-main">
            <fieldset class="ticket">
                <img class="logo-ticket" src="../imagenes/muubus_logo_byn.png">
                <p>Conserve el billete hasta el final del mes</p>
                <p>-----------------------------------------------------------------------</p>

                    <p><?= $nombre ?> <?= $apellidos ?></p>

                    <p>Trayecto: <?= $origen ?> → <?= $destino ?></p>

                    <p>Expedido el día: <?php echo date('Y-n-d H:i:s') ?></p>

                    <p>Descuento del 15% en este trayecto</p>

                    <p>Válido durante un mes</p>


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