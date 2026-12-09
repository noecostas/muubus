<?php
session_start();
$mensaje = $_SESSION['mensaje_login'] ?? '';
unset($_SESSION['mensaje_login']);

require '../conexion_usuarios.php';

$error = '';

// recogemos los datos del formulario si se han enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    $stmt = $conProyecto->prepare("SELECT id, nombre, password 
                                   FROM usuarios 
                                   WHERE email = ?
                                 ");

    // comprobamos que el email ya exista en la base de datos
    $stmt->execute([$email]);

    $usuario = $stmt->fetch();

    // comprobamos la contraseña coincida con el asociado a ese email y que tenga un nombre de usuario
    if ($usuario && password_verify($pass, $usuario['password'])) {

        // prevenimos robo de sesión
        session_regenerate_id(true);

        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];

        // redirigimos a la sección de perfil
        header("Location: perfil.php");
        exit;

    } else {

        $error = "Correo o contraseña incorrectos.";
    }
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximumscale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="../estilos/estilos.css">
    <title>Inicio sesión</title>
</head>

<body>
    <p style="color:red;"><?= $error ?></p>

    <?php if ($mensaje): ?>
        <p><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>

    <fieldset class="fieldset_formulario">
        <h3>Iniciar sesión</h3>
        <form method="POST">
            <input type="email" name="email" placeholder="Correo" required><br>
            <input type="password" name="password" placeholder="Contraseña" required><br>
            <button class="btn-violeta" type="submit">Entrar</button>
        </form>
    </fieldset>
    <a href="index.php"><button class="btn-violeta">Volver a inicio</button></a>
    <p>¿Aún no tienes cuenta? <a href="registro_usuario.php">Regístrate</a></p>
</body>

</html>