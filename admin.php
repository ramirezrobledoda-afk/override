<?php
session_start();

if (!isset($_SESSION['correo']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: login.html");
    exit;
}

require_once 'conexion.php';

$buscarId = trim($_GET['buscar_id'] ?? '');
$solicitudes = [];

try {
    if ($buscarId !== '' && is_numeric($buscarId)) {
        $sql = "SELECT v.id, v.correo, v.nombre, v.descripcion, v.precio_propuesto, v.img, u.nombre AS nombre_vendedor 
                FROM venta v 
                LEFT JOIN usuario u ON v.correo = u.id 
                WHERE v.id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $buscarId]);
    } else {
        $sql = "SELECT v.id, v.correo, v.nombre, v.descripcion, v.precio_propuesto, v.img, u.nombre AS nombre_vendedor 
                FROM venta v 
                LEFT JOIN usuario u ON v.correo = u.id 
                ORDER BY v.id DESC";
        $stmt = $pdo->query($sql);
    }
    $solicitudes = $stmt->fetchAll();
} catch (\PDOException $e) {
    $errorBD = "Error al cargar las solicitudes de venta.";
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
	<!-- 5°A Programación | 27/10/26 
 	Dante Yael Piña Hernández
	Diego Antonio Ramírez Robledo-->

	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Override: Panel de Administración</title>

	<link rel="stylesheet" href="styles.css">
</head>

<body>
	<header>
		<br>
		<div class="topfrontBox">
			<figure>
				<img src="https://cdn2.unrealengine.com/cdn-uploader-FNBR_42-00_C7S4_GlitchCartridge_ASpot_Foreground_-1096x384-e684a0d1.png" alt="img_OverrideLogo" style="width:100%">
			</figure>
			<h1 class="boldBlack">Panel de Administración</h1>
		</div>

		<hr style="visibility: hidden;">
		<div class="topfrontBox" style="text-align: center; width: fit-content;">
			<p class="codetype">🛡️ Admin: <?php echo htmlspecialchars($_SESSION['nombre']); ?></p>
			<button type="button" onclick="window.location.href='logout.php'">Cerrar Sesión</button>
    	</div>
	</header>

	<main>
		<div class="simon" style="text-align: center;">
			<h1 class="boldBlack">Solicitudes de Venta Pendientes</h1>
		</div>

		<!-- Buscador opcional por ID usando tus contenedores existentes -->
		<div class="simon" style="width: fit-content; text-align: center;">
			<form method="GET" action="admin.php" style="display: flex; gap: 10px; align-items: center; margin: 0;">
				<input type="number" name="buscar_id" placeholder="Buscar por ID..." value="<?php echo htmlspecialchars($buscarId); ?>" style="width: 200px;">
				<button type="submit" style="margin-bottom: 0;">Buscar</button>
				<?php if ($buscarId !== ''): ?>
					<a class="ultraViolet" href="admin.php">Ver todas</a>
				<?php endif; ?>
			</form>
		</div>

		<?php if (isset($_GET['msg'])): ?>
			<div class="simon" style="text-align: center; width: fit-content;">
				<p class="boldBlack">
					<?php 
						if ($_GET['msg'] === 'aprobado') echo "✅ Solicitud aprobada y agregada al catálogo.";
						if ($_GET['msg'] === 'rechazado') echo "🗑️ Solicitud rechazada y eliminada.";
					?>
				</p>
			</div>
		<?php endif; ?>

		<?php if (isset($errorBD)): ?>
			<div class="simon" style="text-align: center;">
				<p class="mensaje invalido"><?php echo $errorBD; ?></p>
			</div>
		<?php endif; ?>

		<!-- Cuadrícula honeypanel idéntica a compra.php -->
		<div class="honeypanel">
			<?php if (!empty($solicitudes)): ?>
				<?php foreach ($solicitudes as $sol): ?>
					<div class="product_card">
						<div class="cardiv">
							<?php 
								$rutaImagen = !empty($sol['img']) ? $sol['img'] : 'https://via.placeholder.com/300x200?text=Sin+Imagen';
							?>
							<img src="<?php echo htmlspecialchars($rutaImagen); ?>" alt="<?php echo htmlspecialchars($sol['nombre']); ?>">

							<h3 class="boldBlack">#<?php echo $sol['id']; ?> - <?php echo htmlspecialchars($sol['nombre']); ?></h3>
							<p class="codetype"><?php echo htmlspecialchars($sol['descripcion']); ?></p>
							<p class="codetype"><mark>Vendedor:</mark> <?php echo htmlspecialchars($sol['nombre_vendedor'] ?? 'Usuario'); ?> (<?php echo htmlspecialchars($sol['correo']); ?>)</p>
						</div>

						<div class="cardiv">
							<p class="watertype">$<?php echo number_format($sol['precio_propuesto'], 2); ?> MXN</p>
						</div>

						<!-- Botones de acción con la clase button global de tu CSS -->
						<form action="procesar_admin.php" method="POST" style="width: 100%; padding: 0; margin: 0;">
							<input type="hidden" name="id_venta" value="<?php echo $sol['id']; ?>">
							<input type="hidden" name="accion" value="aprobar">
							<button type="submit" onclick="return confirm('¿Aprobar y publicar este producto en la tienda?');">
								Aprobar
							</button>
						</form>

						<form action="procesar_admin.php" method="POST" style="width: 100%; padding: 0; margin: 0;">
							<input type="hidden" name="id_venta" value="<?php echo $sol['id']; ?>">
							<input type="hidden" name="accion" value="rechazar">
							<button type="submit" style="background-color: #bb6cd3;" onclick="return confirm('¿Seguro que deseas rechazar y eliminar esta solicitud?');">
								Rechazar
							</button>
						</form>
					</div>
				<?php endforeach; ?>

			<?php else: ?>
				<div class="simon" style="text-align: center; width: 100%;">
					<p class="boldBlack">No hay solicitudes de venta pendientes<?php echo $buscarId !== '' ? " con el ID #$buscarId" : ""; ?>.</p>
				</div>
			<?php endif; ?>
		</div>
	</main>

	<footer style="background-color: #e9d14c; padding: 1.5%; display: flex; flex-direction: row; justify-content: space-between; align-items: center;">
		<img src="mercaditodevs.png" alt="img_mercaditodevs" style="width:7.5%">
		<address class="codetype" style="text-align: right;">
			Creado por <a class="watertype">Mercadito Devs</a>.<br>
			Tu mejor tienda de videojuegos <br>
			Mercadito Devs™
		</address>
	</footer>

</body>
</html>