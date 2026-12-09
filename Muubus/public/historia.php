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
    <script src="../js/obtenerDestinos.js" defer></script>
    <title>Historia</title>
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

            <h4>Pequeña historia de nuestra pequeña empresa. Nuestro objetivo: cubrir las necesidades y los deseos de
                las personas y conectar a los pueblos pequeños.
            </h4>


            <h2>2010 – 14</h2>

            <h3>NACE MUUBUS AUTOBUSES</h3>

            <p>En el año 2010, la moañesa Marisa Martínez decidió que el Morrazo merecía una alternativa de transporte
                económico y eficiente, así que emprendió creando la empresa Muubus Autobuses.
            </p>
            <p>Los recorridos eran simples en los primeros años, transportando solo una par de veces al día a horas
                donde otros transportes tenían carencias. El transporte era poco más que local, llegando hasta Vigo tan
                solo un par de veces a la semana, ya que, en sus orígenes, la mayoría de gente adoptaba este transporte
                para moverse entre Domaio, Moaña y Cangas.</p>

            <img src="../imagenes/autobus.jpg" class="autobus">

            <img src="../imagenes/separador.png" class="separador">

            <h2>2015 – 20</h2>

            <h3>EXPANSIÓN PROVINCIAL</h3>

            <p>En el 2009, Muubus realiza su inversión más importante con la compra de 2 nuevos autobuses para
                complementar al primero.
                De esta forma, amplió las rutas a fuera del Morrazo, llegando hasta Vigo y Pontevedra. Los horarios no
                eran cuantiosos, pues todavía no tenía el éxito de otras empresas del sector.
            </p>
            <p>A medida que pasaba el tiempo, más gente recurría a Muubus y la perspectiva a futuro de la empresa
                emprezaba a ser más esperanzadora.
            </p>

            <img src="../imagenes/separador.png" class="separador">

            <h2>2021 – 26</h2>

            <h3>AMPLIACIÓN DE HORARIOS</h3>

            <p>Gracias a la nueva popularidad, Muubus comienza a ampliar sus horarios. A estas alturas, todavía se
                presenta como un complementario al resto de empresas del sector, pero poco a poco va ganando más
                notoriedad gracias a su compromiso con el cliente y su ética de negocio.
            </p>
            <p>La ampliación de rutas y horarios en los años anteriores permite que la empresa se pueda permitir hacer
                algún viaje entre comiinudades autónomas una vez al año, pero la iniciativa no acaba de despegar después
                del primer intento frustrado. Esta clase de viajes son arriesgados, y no están dando sus frutos para
                Muubus por el momento, pero los trabajadores saben que la ampliación de sus responsabilidades aún está
                por venir.
            </p>
            <p>A estas alturas, los viajes que la empresa efectúa ya tienen suficiente éxito para ser indispensables
                para el público. Las rutas ahora son las siguientes:</p>
            <p>Cangas a Vigo y vuelta, con gran importancia en Moaña.</p>
            <p>Vigo a Pontevedra y vuelta, un viaje un poco menos solicitado, pero aún lo bastante para no tener que
                reducir los horarios ni añadir paradas a la ruta.</p>
            <p>Cangas a Pontevedra, una ruta sorprendentemente solicitada debido a la cantidad de gente de Cangas y
                Moaña que trabaja o estudia en Pontevedra y a que comunica también con otros sitios del Morrazo, como
                Bueu y Marín.</p>

            <img src="../imagenes/autobus2.jpg" class="autobus">

            <img src="../imagenes/separador.png" class="separador">

            <h2>2027</h2>

            <h3>NUEVOS PROYECTOS</h3>

            <p>Este no es un año de cambios de por sí, pero sí de muchos planes: Muubus pretende ampliar rutas una vez
                más y salirse de su pequeña provincia para alcanzar toda Galicia, además de enfrentarse a la barrera
                internacional y adoptar rutas al aeropuerto de O Porto debido a su alta demanda.</p>
            <p>Además de eso, la empresa pretende implementar horarios nocturnos, ya que es el nicho que falta por
                explotar: cada vez más personas usan taxis para volver desde Vigo después de una noche de ocio, debido a
                la escasez de transporte público en fin de semana.</p>
            <p>La expectativa es que el público de O Morrazo aprecie estas nuevas opciones, puesto que hay cierto
                descontento con las conexiones y mucha dependencia del transporte privado por parte de los vecinos.
                Esperamos que nuestros nuevos planes sean bien recibidos, pero siempre estaremos dispuestos a adaptarnos
                a las necesidades de la gente.</p>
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