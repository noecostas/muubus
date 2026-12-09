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
    <title>Compromiso</title>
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

            <h4>Muubus Autobuses se responsabiliza con el medio ambiente.</h4>

            <h2>La vaca, nuestra insignia</h2>

            <p>El motivo por el que la vaca es el símbolo de la empresa no es solo porque a la creadora le gustase este
                tierno animal de granja, sino también porque Muubus Autobuses siempre ha tenido un segundo objetivo:
                ayudar al medio ambiente y colaborar con el producto local para la manutención de las granjas y los
                comercios de los pequeños pueblos.</p>

            <img src="../imagenes/vacas_granja.png" class="vaca">

            <p>Por cada euro ganado por la empresa de Muubus Autobuses, 10 céntimos se destinan a la promoción de las
                granjas locales de Moaña y Cangas. Esta es una forma de ayudar al pueblo que tanto ayudó a la empresa,
                además de promover un negocio sostenible y amable con el medio ambiente.</p>

            <p>Además de esto, la creadora ha hecho donaciones a organizaciones sin ánimo de lucro que actúan en contra
                del calentamiento global, siendo la más notoria Greenpeace.</p>

            <p>Aunque esta iniciativa está presente en los valores de la empresa desde sus inicios, durante unos años no
                fue posible cumplir con nuestra promesa, pues se ha visto en situaciones de precariedad en las que he
                tenido que priorizar a sus empleados, pero a día de hoy ha podido recuperar su iniciativa y continuar
                con sus valores iniciales.</p>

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