<?php 
session_start();
?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximumscale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="../estilos/estilos.css">
    <title>Horarios</title>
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
        <?php
        require_once('../conexion.php');
        $consulta = "SELECT
                            t.id_trayecto,
                            t.nombre AS nombre_trayecto,
                            p.id_parada,
                            p.nombre AS nombre_parada,
                            pt.orden,
                            h.hora_partida,
                            td.tipo AS tipo_dia,
                            ADDTIME(
                                h.hora_partida,
                                SEC_TO_TIME(pt.minutos_llegada * 60)
                            ) AS hora_parada
                        FROM trayecto t
                        INNER JOIN parada_trayecto pt
                            ON t.id_trayecto = pt.id_trayecto
                        INNER JOIN parada p
                            ON p.id_parada = pt.id_parada
                        INNER JOIN horario h
                            ON t.id_trayecto = h.id_trayecto
                        INNER JOIN tipo_dia td
                            ON h.id_tipo_dia = td.id_tipo_dia
                        ORDER BY
                            t.id_trayecto,
                            td.id_tipo_dia,
                            pt.orden,
                            h.hora_partida;
                        ";

        $stmt = $conProyecto->prepare($consulta);
        try {
            $stmt->execute();
            $trayectos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            die("Error al recuperar las paradas: " . $ex->getMessage());
        }

        $tablas = [];

        foreach ($trayectos as $trayecto) {

            $id = $trayecto['id_trayecto'];
            $tipo = $trayecto['tipo_dia'];
            $parada = $trayecto['id_parada'];
            $salida = $trayecto['hora_partida'];

            // Datos generales de la tabla
            $tablas[$id][$tipo]['nombre'] =
                $trayecto['nombre_trayecto'];

            // Horarios de salida
            $tablas[$id][$tipo]['horarios'][$salida] = $salida;

            // Paradas y horas de paso
            $tablas[$id][$tipo]['paradas'][$parada]['nombre'] =
                $trayecto['nombre_parada'];

            $tablas[$id][$tipo]['paradas'][$parada]['horas'][$salida] =
                $trayecto['hora_parada'];
        }


        ?>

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


            <h2 class="horarios">Todos los horarios</h2>

            <?php foreach ($tablas as $id => $tipos): ?>

                <?php foreach ($tipos as $tipo => $datos): ?>

                    <table class="tabla_horarios">

                        <thead>
                            <tr>
                                <th colspan="<?= count($datos['horarios']) + 1 ?>">
                                    <?= htmlspecialchars($datos['nombre']) ?>
                                    <br>
                                    <span class="tipo_dia">
                                        <?= htmlspecialchars($tipo) ?>
                                    </span>
                                </th>
                            </tr>

                            <tr>
                                <th>Parada</th>
                                <th>Hora</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($datos['paradas'] as $parada): ?>

                                <tr>

                                    <td>
                                        <?= htmlspecialchars($parada['nombre']) ?>
                                    </td>

                                    <?php foreach ($datos['horarios'] as $hora): ?>

                                        <td>
                                            <?= htmlspecialchars(
                                                substr(
                                                    $parada['horas'][$hora] ?? '--:--',
                                                    0,
                                                    5
                                                )
                                            ) ?>
                                        </td>

                                    <?php endforeach; ?>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table><br><br><br>

                <?php endforeach; ?>

            <?php endforeach; ?>

        </main>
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