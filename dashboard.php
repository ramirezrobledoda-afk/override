<?php

require_once 'conexion.php';

try {
    $sql = "SELECT id, nombre, correo, mensaje, fecha_envio FROM mensajes ORDER BY fecha_envio DESC";
    $stmt = $pdo->query($sql);
    $mensajes = $stmt->fetchAll();
} catch (\PDOException $e) {
    die("Error al consultar los registros: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url('https://i.redd.it/8aiv8quu0p661.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            margin: 0;
            padding: 20px;
        }

        h1{
            color: whitesmoke;
            text-align: center;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .card {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            margin-bottom: 12px;
        }

        .card-title {
            font-size: 1.15rem;
            font-weight: bold;
            color: black;
            margin: 0 0 4px 0;
        }

        .card-date {
            font-size: 0.85rem;
            color: #777;
        }

        .card-body {
            flex-grow: 1;
        }

        .card-email {
            font-size: 0.9rem;
            color: blue;
            margin-bottom: 12px;
            word-break: break-all;
        }

        .card-message {
            font-size: 0.95rem;
            line-height: 1.5;
            color: grey;
            background-color: bisque;
            padding: 10px;
            border-radius: 4px;
            white-space: pre-wrap;
        }

        .card-footer {
            margin-top: 15px;
            font-size: 0.75rem;
            color: beige;
            text-align: right;
        }

        .no-records {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 8px;
            color: gray;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        
        <header>
            <h1>Panel de administración</h1><hr>
            <p style="font-family: 'Courier New', Courier, monospace; color: ghostwhite;">Total de registros: <strong><?php echo count($mensajes); ?></strong></p>
        </header>

        <div class="cards-grid">
            <?php if (empty($mensajes)): ?>
                
                <div class="no-records">
                    <p>No hay mensajes registrados en la base de datos.</p>
                </div>

            <?php else: ?>

                <?php 
                foreach ($mensajes as $msg): 
                ?>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <?php echo htmlspecialchars($msg['nombre'], ENT_QUOTES, 'UTF-8'); ?>
                            </h3>
                            <span class="card-date">
                                <?php echo htmlspecialchars($msg['fecha_envio'], ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </div>

                        <div class="card-body">
                            <div class="card-email">
                                <?php echo htmlspecialchars($msg['correo'], ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                            
                            <p class="card-message">
                                <?php echo htmlspecialchars($msg['mensaje'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>
                        </div>

                        <div class="card-footer">
                            ID Registro: #<?php echo (int)$msg['id']; ?>
                        </div>

                    </div>

                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>

</body>
</html>