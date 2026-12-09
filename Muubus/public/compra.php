<?php

session_start();

$hora_origen = $_GET['hora_origen'];
$hora_destino = $_GET['hora_destino'];
$origen = $_GET['origen'];
$nombre_origen = $_GET['nombre_origen'];
$destino = $_GET['destino'];
$nombre_destino = $_GET['nombre_destino'];
$personas = $_GET['personas'];
$fecha = $_GET['fecha'];
$precio = $personas * 1.50;
// añadimos una fecha límite para el día de nacimiento del comprador
$fecha_limite = date('Y-m-d', strtotime('-14 years'));
// añadimos una fecha límite para la caducidad de la tarjeta, que es hoy
$fecha_limite_caducidad = date('Y-m-d');


?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximumscale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="../estilos/estilos.css">
    <title>Compra</title>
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
        <main class="layout-main-trayectos">
            <h3>
                <p>Compra de ticket <?= $origen ?>, <?= $nombre_origen ?>, <?= $hora_origen ?></p>
                <p> → <?= $destino ?>, <?= $nombre_destino ?>, <?= $hora_destino ?></p>
                <p>para <?= $personas ?> persona/s: 1.50 €</p>
            </h3>
            <fieldset class="fieldset_formulario">
                <form id="compra_ticket" action="generar_ticket.php" method="POST">

                    <h3>Introduzca los siguientes datos para poder efectuar la compra:</h3>

                    <label for="nombre">Nombre:</label>
                    <input type="text" id="nombre" name="nombre" pattern="[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+" required>

                    <label for="apellidos">Apellidos:</label>
                    <input type="text" id="apellidos" name="apellidos" pattern="[a-zA-ZÁÉÍÓÚÑáéíóúñ\s]+" required>

                    <label for="fecha_nac">Fecha de nacimiento (debes tener mínimo 14 años):</label>
                    <input type="date" id="fecha_nac" name="fecha_nac" max="<?=$fecha_limite?>" required>

                    <label for="n_tarjeta">Número de tarjeta:</label>
                    <input type="text" id="n_tarjeta" name="n_tarjeta" minlength="20" maxlength="20" pattern="\d{20}" required>

                    <label for="fecha_caduc">Fecha de caducidad de la tarjeta:</label>
                    <input type="date" id="fecha_caduc" name="fecha_caduc" min="<?=$fecha_limite_caducidad?>" required>

                    <label for="cvc">CVC:</label>
                    <input type="text" id="cvc" name="cvc" min="3" max="3" pattern="\d{3}" required>

                    <button class="btn-violeta" type="reset">Limpiar</button>
                    <button class="btn-violeta" type="submit">Pagar</button>

                    <!-- Añadimos datos hidden para enviarlos también a la siguiente página -->
                    <input type="hidden" name="hora_origen" value="<?= htmlspecialchars($hora_origen) ?>">
                    <input type="hidden" name="hora_destino" value="<?= htmlspecialchars($hora_destino) ?>">
                    <input type="hidden" name="origen" value="<?= htmlspecialchars($origen) ?>">
                    <input type="hidden" name="destino" value="<?= htmlspecialchars($destino) ?>">
                    <input type="hidden" name="nombre_origen" value="<?= htmlspecialchars($nombre_origen) ?>">
                    <input type="hidden" name="nombre_destino" value="<?= htmlspecialchars($nombre_destino) ?>">
                    <input type="hidden" name="personas" value="<?= htmlspecialchars($personas) ?>">
                    <input type="hidden" name="fecha" value="<?= htmlspecialchars($fecha) ?>">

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