<?php

// Código para obtener el desplegable de paradas de destino en base a la parada de origen seleccionada (tienen que estar en el mismo trayecto)

require_once('../conexion.php');

// comprobamos que se haya recibido el origen
if (!isset($_GET['origen']) || empty($_GET['origen'])) {
    echo "No hay paradas disponibles, seleccione un origen";
    exit;
}

$origen = $_GET['origen'];

// buscamos todos los trayectos con la parada solicitada
$trayectos = [];

$consulta = "SELECT id_trayecto, orden
              FROM parada_trayecto 
              WHERE id_parada = :origen
            ";

$stmt = $conProyecto->prepare($consulta);

try {
    $stmt->execute([':origen' => $origen]);
    $trayectos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    die("Error al recuperar los trayectos: " . $ex->getMessage());
}

// buscamos el resto de paradas en ese trayecto
$paradas_destino = [];

for ($i = 0; $i < count($trayectos); $i++) {
    $consulta2 = "SELECT
                    p.nombre, 
                    p.id_parada 
                  FROM parada AS p 
                  INNER JOIN parada_trayecto AS pt 
                  ON p.id_parada = pt.id_parada 
                  WHERE pt.id_trayecto = :trayecto
                  AND orden > :orden_origen
                 ";

    $stmt2 = $conProyecto->prepare($consulta2);

    $id_trayecto = $trayectos[$i]['id_trayecto'];
    $orden_origen = $trayectos[$i]['orden'];

    try {
        $stmt2->execute([
            ':trayecto' => $id_trayecto,
            ':orden_origen' => $orden_origen
        ]);
        $paradas_destino = array_merge(
            $paradas_destino,
            $stmt2->fetchAll(PDO::FETCH_ASSOC)
        );
    } catch (PDOException $ex) {
        die("Error al recuperar las paradas: " . $ex->getMessage());
    }
}

echo json_encode($paradas_destino, JSON_UNESCAPED_UNICODE);

