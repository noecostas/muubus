<?php
session_start();

$fecha_hoy = date('Y-m-d');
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
    <title>Inicio</title>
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
            <fieldset class="fieldset_formulario">
                <!-- Formulario de consulta de horarios -->
                <form name="consultaHorarios" method="POST" action="horario_busqueda.php">
                    <h3>¿Adónde quieres ir?</h3>
                    <!-- Desplegable con las posibles paradas de origen -->
                    <label for="origen">Origen:</label>

                    <select id="origen" name="origen" required>
                        <option value="">Selecciona una parada</option>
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
                    <label for="destino">Destino:</label>
                    <select id="destino" name="destino" required disabled>
                        <option value="">Primero selecciona un origen</option>
                    </select>

                    <!-- Desplegable para seleccionar número de personas -->
                    <p><label for="n_personas">Selecciona el número de pasajeros</label>
                        <select id="n_personas" name="n_personas">
                            <option id="1">1</option>
                            <option id="2">2</option>
                            <option id="3">3</option>
                            <option id="4">4</option>
                            <option id="5">5</option>
                            <option id="6">6</option>
                            <option id="7">7</option>
                            <option id="8">8</option>
                            <option id="9">9</option>
                            <option id="10">10</option>
                        </select>
                    </p>


                    <!-- Calendario para elegir fecha -->
                    <input type="date" id="fecha" name="fecha" min="<?=$fecha_hoy?>" required>

                    <!-- Botones -->
                    <p><button class="btn-violeta" type="reset">Borrar</button>
                        <button class="btn-violeta" type="submit">Buscar</button>
                    </p>

                </form>
            </fieldset>

            <img src="../imagenes/separador.png">

            <h2>Incidencias</h2>

            <fieldset class="incidencia">

                    <img src="../imagenes/incidencia.png" class="incidencia">
                    <p>Ligero retraso en el trayecto T0002: Vigo (EI) - Cangas (EA) de las 14:30h</p>
                    <p>Accidente en la AP-9</p>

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