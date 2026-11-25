<?php
session_start();
header('Content-Type: application/json');
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['exito' => false, 'mensaje' => 'Método no permitido.']);
    exit;
}

$accion = $_POST['accion'] ?? '';

// Login
if ($accion === 'login') {
    $correo = filter_var(trim($_POST['correo'] ?? ''), FILTER_SANITIZE_EMAIL);
    $pass   = trim($_POST['password'] ?? '');

    if (empty($correo) || empty($pass)) {
        echo json_encode(['exito' => false, 'mensaje' => 'Campos vacíos']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT id, nombre, contrasena, tipo FROM usuario WHERE id = :correo LIMIT 1");
        $stmt->execute([':correo' => $correo]);
        $usuario = $stmt->fetch();

        if ($usuario && $pass === $usuario['contrasena']) {
            session_regenerate_id(true);
            $_SESSION['correo'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['tipo']   = $usuario['tipo'];

            echo json_encode([
                'exito'   => true,
                'mensaje' => 'Bienvenido, ' . $usuario['nombre'],
                'tipo'    => $usuario['tipo']
            ]);
        } else {
            echo json_encode(['exito' => false, 'mensaje' => 'Correo o contraseña incorrectos.']);
        }
    } catch (\PDOException $e) {
        echo json_encode(['exito' => false, 'mensaje' => 'Error en la base de datos.']);
    }
    exit;
}

// Logup

if ($accion === 'registro') {
    $nombre = htmlspecialchars(trim($_POST['nombre_logup'] ?? ''), ENT_QUOTES, 'UTF-8');
    $correo = filter_var(trim($_POST['correo_logup'] ?? ''), FILTER_SANITIZE_EMAIL);
    $pass   = trim($_POST['pass_logup'] ?? '');

    if (empty($nombre) || empty($correo) || empty($pass)) {
        echo json_encode(['exito' => false, 'mensaje' => 'Todos los campos son obligatorios.']);
        exit;
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['exito' => false, 'mensaje' => 'El formato del correo no es válido.']);
        exit;
    }

    try {
        // Checkear si el correo ya esta registrado
        $checkStmt = $pdo->prepare("SELECT id FROM usuario WHERE id = :correo LIMIT 1");
        $checkStmt->execute([':correo' => $correo]);

        if ($checkStmt->fetch()) {
            echo json_encode(['exito' => false, 'mensaje' => 'Este correo ya tiene una cuenta registrada.']);
            exit;
        }

        // Añadimos el usuario a la base de datos (tipo de usuario por defecto: usuario)
        // Para añadir mas admins se hara manualmente
        $sqlInsert = "INSERT INTO usuario (id, nombre, contrasena, tipo) VALUES (:correo, :nombre, :pass, 'usuario')";
        $insertStmt = $pdo->prepare($sqlInsert);
        $insertStmt->execute([
            ':correo' => $correo,
            ':nombre' => $nombre,
            ':pass'   => $pass
        ]);

        // Iniciar sesion directamente al crear la cuenta
        session_regenerate_id(true);
        $_SESSION['correo'] = $correo;
        $_SESSION['nombre'] = $nombre;
        $_SESSION['tipo']   = 'usuario';

        echo json_encode([
            'exito'   => true,
            'mensaje' => '¡Cuenta creada con éxito! Bienvenido, ' . $nombre
        ]);

    } catch (\PDOException $e) {
        echo json_encode(['exito' => false, 'mensaje' => 'Error al registrar el usuario.']);
    }
    exit;
}

// Si no llegó ninguna acción válida
echo json_encode(['exito' => false, 'mensaje' => 'Acción no reconocida.']);
?>