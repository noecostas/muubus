<?php
require '../conexion_usuarios.php';

// inicializamos el mensaje
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // recogemos los datos del formulario de registro o nada si están vacíos
    $nombre = trim($_POST['nombre'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $pass = $_POST['password'] ?? '';

    if (!$nombre || !$email || strlen($pass) < 6) {
        $mensaje = "Completa todos los campos (contraseña mínimo 6 caracteres).";
    } else {

        // ciframos la contraseña
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        try {

            $consulta = "INSERT INTO usuarios (nombre, email, password)
                         VALUES (:nombre, :email, :hash)";

            $stmt = $conProyecto->prepare($consulta);

            $stmt->execute([
                ':nombre' => $nombre,
                ':email' => $email,
                ':hash' => $hash
            ]);

            $mensaje = "Usuario registrado. Inicia sesión <a href='inicio_sesion.php'>aquí</a>";

        } catch (PDOException $ex) {
            $mensaje = "Error al registrar: " . $ex->getMessage();
        }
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
    <title>Registro</title>
</head>

<body>
    <fieldset class="fieldset_formulario">
        <h2>Registro</h2>
        <p><?= $mensaje ?></p>
        <form method="POST" >
            <input type="text" name="nombre" placeholder="Nombre" required><br>
            <input type="email" name="email" placeholder="Correo" required><br>
            <input type="password" name="password" placeholder="Contraseña (mín. 6)" required><br>
            <button class="btn-violeta" type="submit">Registrarse</button>
        </form>
    </fieldset>
    <a href="index.php"><button class="btn-violeta" id="volver">Volver a inicio</button></a>
</body>

</html>