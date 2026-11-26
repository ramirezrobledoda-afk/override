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

// Vender (Nueva solicitud de venta)
if ($accion === 'vender') {
    if (!isset($_SESSION['correo'])) {
        echo json_encode(['exito' => false, 'mensaje' => 'Debes iniciar sesión para vender.']);
        exit;
    }

    $correo      = $_SESSION['correo'];
    $nombre      = htmlspecialchars(trim($_POST['nombre_prod'] ?? ''), ENT_QUOTES, 'UTF-8');
    $descripcion = htmlspecialchars(trim($_POST['desc_prod'] ?? ''), ENT_QUOTES, 'UTF-8');
    $precio      = trim($_POST['precio_prod'] ?? '');
    $rutaImagen  = '';

    if (empty($nombre) || empty($descripcion) || !is_numeric($precio) || $precio <= 0) {
        echo json_encode(['exito' => false, 'mensaje' => 'Por favor llena todos los campos con un precio válido.']);
        exit;
    }

    // Procesar imagen subida si existe
    if (isset($_FILES['img_prod']) && $_FILES['img_prod']['error'] === UPLOAD_ERR_OK) {
        $carpetaDestino = 'uploads/';
        if (!is_dir($carpetaDestino)) {
            mkdir($carpetaDestino, 0755, true);
        }

        $ext = strtolower(pathinfo($_FILES['img_prod']['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (!in_array($ext, $permitidas)) {
            echo json_encode(['exito' => false, 'mensaje' => 'Formato de imagen no válido (usa JPG, PNG o WEBP).']);
            exit;
        }

        $nombreArchivo = uniqid('prod_') . '.' . $ext;
        $rutaCompleta  = $carpetaDestino . $nombreArchivo;

        if (move_uploaded_file($_FILES['img_prod']['tmp_name'], $rutaCompleta)) {
            $rutaImagen = $rutaCompleta;
        }
    }

    try {
        $sql = "INSERT INTO venta (correo, descripcion, precio_propuesto, img, nombre) 
                VALUES (:correo, :descripcion, :precio, :img, :nombre)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':correo'      => $correo,
            ':descripcion' => $descripcion,
            ':precio'      => $precio,
            ':img'         => $rutaImagen,
            ':nombre'      => $nombre
        ]);

        // Obtener el ID recién generado de la tabla venta
        $idVenta = $pdo->lastInsertId();

        echo json_encode([
            'exito'   => true,
            'mensaje' => "¡Solicitud enviada con éxito! Tu ID de venta es: #" . $idVenta . ". Dirigete a una sucursal y revisaremos tu producto."
        ]);
    } catch (\PDOException $e) {
        echo json_encode(['exito' => false, 'mensaje' => 'Error al guardar la solicitud en la base de datos.']);
    }
}

// Si no llegó ninguna acción válida
echo json_encode(['exito' => false, 'mensaje' => 'Acción no reconocida.']);
?>