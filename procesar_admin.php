<?php
session_start();

// Verificar que sea un administrador autenticado
if (!isset($_SESSION['correo']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: login.html");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: admin.php");
    exit;
}

require_once 'conexion.php';

$idVenta = $_POST['id_venta'] ?? '';
$accion  = $_POST['accion'] ?? '';

if (!is_numeric($idVenta) || !in_array($accion, ['aprobar', 'rechazar'])) {
    header("Location: admin.php");
    exit;
}

try {
    if ($accion === 'aprobar') {
        // 1. Obtener los datos de la solicitud en la tabla venta
        $sqlSelect = "SELECT nombre, descripcion, precio_propuesto, img FROM venta WHERE id = :id";
        $stmtSelect = $pdo->prepare($sqlSelect);
        $stmtSelect->execute([':id' => $idVenta]);
        $solicitud = $stmtSelect->fetch();

        if ($solicitud) {
            $pdo->beginTransaction();

            // 2. Insertar el producto en el catálogo oficial (tabla producto)
            $sqlInsert = "INSERT INTO producto (nombre, descripcion, precio, img) 
                          VALUES (:nombre, :descripcion, :precio, :img)";
            $stmtInsert = $pdo->prepare($sqlInsert);
            $stmtInsert->execute([
                ':nombre'      => $solicitud['nombre'],
                ':descripcion' => $solicitud['descripcion'],
                ':precio'      => $solicitud['precio_propuesto'],
                ':img'         => $solicitud['img']
            ]);

            // 3. Eliminar la solicitud ya procesada de la tabla venta
            $sqlDelete = "DELETE FROM venta WHERE id = :id";
            $stmtDelete = $pdo->prepare($sqlDelete);
            $stmtDelete->execute([':id' => $idVenta]);

            $pdo->commit();

            header("Location: admin.php?msg=aprobado");
            exit;
        }
    } elseif ($accion === 'rechazar') {
        // Eliminar directamente la solicitud de la tabla venta
        $sqlDelete = "DELETE FROM venta WHERE id = :id";
        $stmtDelete = $pdo->prepare($sqlDelete);
        $stmtDelete->execute([':id' => $idVenta]);

        header("Location: admin.php?msg=rechazado");
        exit;
    }

    header("Location: admin.php");
    exit;

} catch (\PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    header("Location: admin.php");
    exit;
}
?>