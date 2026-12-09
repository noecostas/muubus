<?php
session_start();

if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['usuario_nombre'])) {
    header("Location: inicio_sesion.php");
    exit;
}

require '../conexion_usuarios.php';


$mensaje = '';

// Dar de baja (eliminar cuenta)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['baja'])) {

    // pedimos que confirme la contraseña
    $passConfirm = $_POST['password_confirm'];

    $stmt = $conProyecto->prepare("SELECT password FROM usuarios WHERE id = ?");
    $stmt->execute([$_SESSION['usuario_id']]);
    $usuario = $stmt->fetch();

    // si la contraseña es correcta, eliminamos al usuario de la base de datos
    if ($usuario && password_verify($passConfirm, $usuario['password'])) {
        $del = $conProyecto->prepare("DELETE FROM usuarios WHERE id = ?");
        $del->execute([$_SESSION['usuario_id']]);

        session_destroy();

        // volvemos al registro
        header("Location: registro_usuario.php");
        exit;

    } else {
        $mensaje = "Contraseña incorrecta. No se ha dado de baja la cuenta.";
    }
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
    <script src="../js/obtenerDestinos.js" defer></script>
    <title>Perfil</title>
</head>

<body>
    <script src="../js/calendario.js"></script>
    <div class="layout">
        <header class="layout-header">
            <a href="index.php"><img class="logo" src="../imagenes/muubus_logo.png"></a>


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
        <main class="layout-main">
        <h2>Hola, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?></h2>
        <p><a href="cerrar_sesion.php">Cerrar sesión</a></p>
        
            <div>
            <h3>Dar de baja mi cuenta</h3>
            <!-- Imprimimos mensaje en caso de que lo haya -->
            <p style="color:red;"><?= $mensaje ?></p>

            <!-- Formulario para darse de baja con confirmación de contraseña -->
            <form method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar tu cuenta?');">
                <input type="password" name="password_confirm" placeholder="Confirma tu contraseña" required>
                <button  type="submit" class="btn-danger" name="baja">Eliminar cuenta definitivamente</button>
            </form></div>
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