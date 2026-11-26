<?php
session_start();

if (!isset($_SESSION['correo'])) {
    header("Location: login.html");
    exit;
}

if($_SESSION['tipo']==='admin'){
	header("Location: admin.php"); // Cambiar al archivo de admins cuando exista
    exit;
}
?>

<?php
require_once 'conexion.php';

try {
    $sql = "SELECT id, nombre, descripcion, precio, img FROM producto";
    $stmt = $pdo->query($sql);
    $productos = $stmt->fetchAll();
} catch (\PDOException $e) {
    $productos = [];
    $errorBD = "Error al cargar el catálogo de productos.";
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
	<title>Override: Productos de la Tienda</title>

	<link rel="stylesheet" href="styles.css"> <!--Link al archivo de estilos-->
</head>

<body>
	<header>
		<br>
		<div class="topfrontBox">
			<figure>
				<img src="https://cdn2.unrealengine.com/cdn-uploader-FNBR_42-00_C7S4_GlitchCartridge_ASpot_Foreground_-1096x384-e684a0d1.png" alt="img_OverrideLogo" style="width:100%">
			</figure>
			<h1 class="boldBlack">Tu mejor tienda de videojuegos</h1>
		</div>

		<hr style="visibility: hidden;">
		<div class="topfrontBox" style="text-align: center; width: fit-content;">
			<p>🕹 <?php echo htmlspecialchars($_SESSION['nombre']); ?></p>
			<button type="button" onclick="window.location.href='logout.php'">Cerrar Sesión</button>
    	</div>

        <nav class="navHam">
			<button type="button" class="hamburger" id="btn_hamMenu" aria-label="Abrir menú" aria-expanded="false">☰</button>
			<ul class="navlinks_Ham" id="navlinks_Ham">
				<li><a class="unselected" href="index.php">Inicio</a></li>
				<li><a class="unselected" href="comprar.php">Comprar</a></li>
				<li><a class="selected" href="vender.php">Vender</a></li>
			</ul>
		</nav>
	</header>

	<main>
		<div class="simon" style="text-align: center">
			<h1 class="boldBlack">Productos Disponibles</h1>
		</div>

		<?php if (isset($errorBD)): ?>
			<p style="color: red;"><?php echo $errorBD; ?></p>
		<?php endif; ?>

		<div class="honeypanel">
			<?php if (!empty($productos)): ?>
				<?php foreach ($productos as $prod): ?>
					<div class="product_card">
						<div class='cardiv'>
							<?php 
								$rutaImagen = !empty($prod['img']) ? $prod['img'] : 'https://via.placeholder.com/300x200?text=Sin+Imagen'; //si !'img', muestra img genérica
							?>
							<img src="<?php echo htmlspecialchars($rutaImagen); ?>" alt="<?php echo htmlspecialchars($prod['nombre']); ?>">

							<h3 class="boldBlack"><?php echo htmlspecialchars($prod['nombre']); ?></h3>
							<p class="codetype"><?php echo htmlspecialchars($prod['descripcion']); ?></p>
						</div>

						<div class='cardiv'>
							<p class="watertype">$<?php echo number_format($prod['precio'], 2); ?> MXN</p>
						</div>

						<button type="button" onclick="alert('Agregaste: <?php echo htmlspecialchars($prod['nombre'], ENT_QUOTES); ?>')">
							Comprar
						</button>
					</div>
				<?php endforeach; ?>

			<?php else: ?>
				<p>¡Nos hemos quedado sin stock! Considera regresar más tarde o <a href='vender.php'>convertirte en proveedor<a></p>
			<?php endif; ?>
		</div>

		<div class="simon" style="width: 80%;">
			<h2 class="boldBlack">Completa el pago de tus artículos</h2>
		</div>

		<form method="POST" action="procesar.php">
			<div class="bigColumnContainer" style="width: fit-content;">
				<div class="rowContainer">
					<section id="billing-adresss">
						<h4 class="boldBlack">Ingrese los datos de su dirección de facturación</h4>
						<div class="columnContainer">
							<label for="num_cardNum">Número de la tarjeta</label><br>
							<input type="number" id="num_cardNum" name="num_cardNum" placeholder="XXXX-XXXX-XXXX" minlength="6" maxlength="12" required style="width: 80%;">
							<br><br>

							<label for="num_PIN">PIN</label><br>
							<input type="password" id="txt_email" name="txt_usermail" required placeholder="XXXX" style="width: 80%;">
							<br><br>

							<label for="date">Fecha de envío</label><br>
							<input type="date" id="txt_date" name="txt_date" required style="cursor: pointer;"><br>
						</div>
					</section>

					<section id="Msg">
						<div class="boldBlack">
							<label for="text">Mensaje</label><br>
							<textarea name="txt_message" required placeholder="Por favor tenga cuidado con mi pedido porque..." style="width: 80%; height: 300px; resize: none;"></textarea>
							<br><br>
						</div>
					</section>
				</div>

				<button id="btn_sent" type="submit" aria-label="" style="width: 100px; background-color: #bb6cd3;" class="btn"><span class="watertype">Enviar</span><span class="spinner" aria-hidden="true"></span></button>
			</div>
		</form>

		<script src="app.js"></script>
	</main>

	<footer style="background-color: #e9d14c; padding: 1.5%; display: flex; flex-direction: row; justify-content: space-between; align-items: center;">
		<img src="mercaditodevs.png" alt="img_mercaditodevs" style="width:7.5%">
		<address class="codetype" style="text-align: right;">
			Creado por <a class="watertype">Mercadito Devs</a>.<br>
			Tu mejor tienda de videojuegos <br>
			<a class="watertype" href="index.php">Volver al inicio</a><br>
			Mercadito Devs™
		</address>
	</footer>
	
	<script>
		const btn_hamburger = document.getElementById("btn_hamMenu");
		const navlinks = document.getElementById("navlinks_Ham");

		btn_hamburger.addEventListener("click", () => {
			const isOpen = navlinks.classList.toggle("active");

			btn_hamburger.setAttribute("aria-expanded", isOpen);
			btn_hamburger.textContent = isOpen ? "X" : "☰";
		});
	</script>
	
</body>
</html>