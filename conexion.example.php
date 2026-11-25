<?php
$host     = 'TU_SERVIDOR_MYSQL';
$database = 'NOMBRE_DE_TU_BASE_DATOS';
$user     = 'USUARIO_DE_LA_BASE';
$pass     = 'CONTRASEÑA_SEGURA';
$charset  = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$database;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'exito'   => false,
        'mensaje' => 'Error de conexión a la base de datos: ' . $e->getMessage()
    ]);
    exit;
}
?>