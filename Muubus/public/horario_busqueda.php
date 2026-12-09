<?php

session_start();

$parada_origen = $_POST['origen'];
$parada_destino = $_POST['destino'];
$n_personas = $_POST['n_personas'];
$fecha = $_POST['fecha'];

if (empty($parada_origen) || empty($parada_destino) || empty($fecha)) {
    die("Datos no válidos");
}

// convertimos la fecha en un objeto DateTime y determinamos el día de la semana ('N' devuelve el día de la semana por medio de un número)
$fecha_objeto = new DateTime($fecha);
$dia_semana = (int) $fecha_objeto->format('N');

// determinamos qué tipo de día es según el día de la semana de la fecha seleccionada
if ($dia_semana == 7) {
    $tipo_dia = 3;
} elseif ($dia_semana == 6) {
    $tipo_dia = 2;
} else {
    $tipo_dia = 1;
}

require_once '../conexion.php';

// hacemos la consulta, teniendo en cuenta que en cada tabla tendremos que consultar tanto el id_parada del origen como del destino, 
// además de la primera y la última parada del trayecto
$consulta = "SELECT
                h.id_horario,
                t.nombre AS nombre_trayecto,
                p_origen.nombre AS nombre_origen,
                p_destino.nombre AS nombre_destino,
                p_inicio.nombre AS salida_trayecto,
                p_fin.nombre AS destino_trayecto,
                h.hora_partida,
                ADDTIME(
                    h.hora_partida,
                    SEC_TO_TIME(pt_origen.minutos_llegada * 60)
                ) AS hora_origen,
                ADDTIME(
                    h.hora_partida,
                    SEC_TO_TIME(pt_destino.minutos_llegada * 60)
                ) AS hora_destino,
                pt_inicio.id_parada AS id_inicio,
                pt_fin.id_parada AS id_fin

            FROM horario AS h

            INNER JOIN trayecto AS t
                ON h.id_trayecto = t.id_trayecto

            INNER JOIN parada_trayecto AS pt_origen
                ON t.id_trayecto = pt_origen.id_trayecto

            INNER JOIN parada_trayecto AS pt_destino
                ON t.id_trayecto = pt_destino.id_trayecto

            INNER JOIN parada AS p_origen
                ON pt_origen.id_parada = p_origen.id_parada

            INNER JOIN parada AS p_destino
                ON pt_destino.id_parada = p_destino.id_parada

            INNER JOIN parada_trayecto AS pt_inicio
                ON t.id_trayecto = pt_inicio.id_trayecto
                AND pt_inicio.orden = 1

            INNER JOIN parada_trayecto AS pt_fin
                ON t.id_trayecto = pt_fin.id_trayecto
                AND pt_fin.orden = (
                    SELECT MAX(pt.orden)
                    FROM parada_trayecto AS pt
                    WHERE pt.id_trayecto = t.id_trayecto
                )
            INNER JOIN parada AS p_inicio
                ON pt_inicio.id_parada = p_inicio.id_parada

            INNER JOIN parada AS p_fin
                ON pt_fin.id_parada = p_fin.id_parada

            WHERE h.id_tipo_dia = :tipo_dia
            AND pt_origen.id_parada = :origen
            AND pt_destino.id_parada = :destino
            AND pt_origen.orden < pt_destino.orden

            ORDER BY hora_origen ASC";

$stmt = $conProyecto->prepare($consulta);

$stmt->execute([
    ':tipo_dia' => $tipo_dia,
    ':origen' => $parada_origen,
    ':destino' => $parada_destino
]);

$trayectos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximumscale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="../estilos/estilos.css">
    <title>Horario buscado</title>
</head>

<body>
    <script src="../js/calendario.js"></script>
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

            <h2>Trayectos disponibles para el día <?= $fecha ?> y <?= $n_personas ?> pasajero/s:</h2>

            <?php if (count($trayectos) == 0): ?>
                <p>No hay trayectos disponibles.</p>

            <?php else: ?>

                <?php foreach ($trayectos as $trayecto): ?>

                    <?php
                    $precio = 1.50;
                    $precio_total = $precio * $n_personas;
                    ?>

                    <fieldset class="fieldset_trayecto">

                        <legend><?= $trayecto['nombre_trayecto'] ?></legend>

                        <div class="paradas_seleccionadas">
                            <strong><?= $trayecto['nombre_origen'] ?></strong> →
                            <strong><?= $trayecto['nombre_destino'] ?></strong>
                            <?= $trayecto['hora_origen'] ?>
                        </div>
                        <p>Salida de <?= $trayecto['salida_trayecto'] ?></p>
                        <p>Destino final <?= $trayecto['destino_trayecto'] ?></p>
                        <p><?= number_format($precio_total, 2) ?> €</p>
                        <a href="compra.php?hora_origen=<?= urlencode($trayecto['hora_origen']) ?>&hora_destino=<?= urlencode($trayecto['hora_destino']) ?>&origen=<?= urlencode($parada_origen) ?>&nombre_origen=<?= urlencode($trayecto['nombre_origen']) ?>&destino=<?= urlencode($parada_destino) ?>&nombre_destino=<?= urlencode($trayecto['nombre_destino']) ?>&personas=<?= urlencode((string) $n_personas) ?>&fecha=<?= urlencode($fecha)?>">
                            Comprar
                        </a>
                    </fieldset><br><br>
                <?php endforeach; ?>
            <?php endif; ?>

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