<?php
session_start();

if (!isset($_SESSION['correo'])) {
    header("Location: login.html");
    exit;
}

if ($_SESSION['tipo'] === 'admin') {
    header("Location: admin.php");
    exit;
}

require_once 'conexion.php';

// Procesar compra: eliminar productos marcados de la BD
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion_comprar'])) {
    $idsSeleccionados = $_POST['productos_seleccionados'] ?? [];

    // Sanitizar IDs como enteros positivos
    $idsLimpios = array_values(array_filter(array_map('intval', (array)$idsSeleccionados), function ($id) {
        return $id > 0;
    }));

    if (empty($idsLimpios)) {
        header("Location: comprar.php?error=sin_seleccion");
        exit;
    }

    try {
        $pdo->beginTransaction();

        $placeholders = implode(',', array_fill(0, count($idsLimpios), '?'));

        // Obtener rutas de imágenes antes de borrar para limpiar archivos locales en uploads/
        $stmtImg = $pdo->prepare("SELECT img FROM producto WHERE id IN ($placeholders)");
        $stmtImg->execute($idsLimpios);
        $imagenes = $stmtImg->fetchAll(PDO::FETCH_COLUMN);

        // Eliminar los productos comprados de la tabla producto
        $stmtDel = $pdo->prepare("DELETE FROM producto WHERE id IN ($placeholders)");
        $stmtDel->execute($idsLimpios);

        $pdo->commit();

        // Borrar archivos físicos solo si están dentro de uploads/
        foreach ($imagenes as $ruta) {
            if (!empty($ruta) && strpos($ruta, 'uploads/') === 0 && file_exists($ruta)) {
                @unlink($ruta);
            }
        }

        header("Location: comprar.php?compra=exitosa&cantidad=" . count($idsLimpios));
        exit;
    } catch (\PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        header("Location: comprar.php?error=bd");
        exit;
    }
}

// Consultar catálogo actual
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

	<link rel="stylesheet" href="styles.css">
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
				<li><a class="selected" href="comprar.php">Comprar</a></li>
				<li><a class="unselected" href="vender.php">Vender</a></li>
			</ul>
		</nav>
	</header>

	<main>
		<div class="simon" style="text-align: center">
			<h1 class="boldBlack">Productos Disponibles</h1>
		</div>

		<?php if (isset($_GET['compra']) && $_GET['compra'] === 'exitosa'): ?>
			<div class="simon" style="width: 80%; background-color: #d4edda; border: 2px solid #28a745; text-align: center; margin: 15px auto; padding: 12px;">
				<p class="boldBlack" style="color: #155724; margin: 0;">
					¡Compra realizada con éxito! Se procesaron <?php echo (int)($_GET['cantidad'] ?? 1); ?> artículo(s) y se actualizaron las existencias.
				</p>
			</div>
		<?php endif; ?>

		<?php if (isset($_GET['error'])): ?>
			<div class="simon" style="width: 80%; background-color: #f8d7da; border: 2px solid #dc3545; text-align: center; margin: 15px auto; padding: 12px;">
				<p class="boldBlack" style="color: #721c24; margin: 0;">
					<?php
						echo $_GET['error'] === 'sin_seleccion'
							? 'Debes seleccionar al menos un producto antes de completar el pago.'
							: 'Ocurrió un error al procesar tu compra en la base de datos.';
					?>
				</p>
			</div>
		<?php endif; ?>

		<?php if (isset($errorBD)): ?>
			<p style="color: red;"><?php echo $errorBD; ?></p>
		<?php endif; ?>

		<form id="form_compra" method="POST" action="comprar.php">
			<input type="hidden" name="accion_comprar" value="1">

			<?php if (!empty($productos)): ?>
				<div class="barra-ir-pago">
					<button 
						type="button" 
						id="btn_ir_pago"
						onclick="document.getElementById('seccion-pago').scrollIntoView({ behavior: 'smooth' });"
						style="padding: 12px 24px; background-color: #bb6cd3; border: 2px solid #000; border-radius: 8px; cursor: pointer;"
					>
						<span class="watertype" id="texto_btn_bajar">Ir a completar el pago (0 seleccionados)</span>
					</button>
				</div>
			<?php endif; ?>

			<div class="honeypanel">
				<?php if (!empty($productos)): ?>
					<?php foreach ($productos as $prod): ?>
						<div class="product_card" id="card_<?php echo (int)$prod['id']; ?>">
							<div class='cardiv'>
								<?php 
									$rutaImagen = !empty($prod['img']) ? $prod['img'] : 'https://via.placeholder.com/300x200?text=Sin+Imagen';
								?>
								<img src="<?php echo htmlspecialchars($rutaImagen); ?>" alt="<?php echo htmlspecialchars($prod['nombre']); ?>">

								<h3 class="boldBlack"><?php echo htmlspecialchars($prod['nombre']); ?></h3>
								<p class="codetype"><?php echo htmlspecialchars($prod['descripcion']); ?></p>
							</div>

							<div class='cardiv'>
								<p class="watertype">$<?php echo number_format($prod['precio'], 2); ?> MXN</p>

								<label for="chk_prod_<?php echo (int)$prod['id']; ?>" class="boldBlack chk-label-card">
									<input 
										type="checkbox" 
										id="chk_prod_<?php echo (int)$prod['id']; ?>" 
										name="productos_seleccionados[]" 
										value="<?php echo (int)$prod['id']; ?>"
										data-precio="<?php echo (float)$prod['precio']; ?>"
										class="chk-producto"
										style="width: 18px; height: 18px; cursor: pointer; flex-shrink: 0;"
									>
									<span>Seleccionar artículo</span>
								</label>
							</div>
						</div>
					<?php endforeach; ?>

				<?php else: ?>
					<p>¡Nos hemos quedado sin stock! Considera regresar más tarde o <a href='vender.php'>convertirte en proveedor</a></p>
				<?php endif; ?>
			</div>

			<div id="seccion-pago" class="simon" style="width: 80%;">
				<h2 class="boldBlack">Completa el pago de tus artículos</h2>
				<p class="watertype" id="resumen_total" style="margin-top: 6px;">Artículos seleccionados: 0 | Total estimado: $0.00 MXN</p>
			</div>

			<div class="bigColumnContainer" style="width: fit-content;">
				<div class="rowContainer">
					<section id="billing-adresss">
						<h4 class="boldBlack">Ingrese los datos de su dirección de facturación</h4>
						<div class="columnContainer">
							<label for="num_cardNum">Número de la tarjeta</label><br>
							<input type="number" id="num_cardNum" name="num_cardNum" placeholder="XXXX-XXXX-XXXX" min="100000" required style="width: 80%;">
							<br><br>

							<label for="num_PIN">PIN</label><br>
							<input type="password" id="num_PIN" name="num_PIN" required placeholder="XXXX" maxlength="6" style="width: 80%;">
							<br><br>

							<label for="txt_date">Fecha de envío</label><br>
							<input type="date" id="txt_date" name="txt_date" required style="cursor: pointer;"><br>
						</div>
					</section>

					<section id="Msg">
						<div class="boldBlack">
							<label for="txt_message">Mensaje</label><br>
							<textarea id="txt_message" name="txt_message" required placeholder="Por favor tenga cuidado con mi pedido porque..." style="width: 80%; height: 300px; resize: none;"></textarea>
							<br><br>
						</div>
					</section>
				</div>

				<button id="btn_sent" type="submit" style="width: 120px; background-color: #bb6cd3;" class="btn">
					<span class="watertype">Enviar</span>
					<span class="spinner" aria-hidden="true"></span>
				</button>
			</div>
		</form>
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
		// Menú hamburguesa
		const btn_hamburger = document.getElementById("btn_hamMenu");
		const navlinks = document.getElementById("navlinks_Ham");

		btn_hamburger.addEventListener("click", () => {
			const isOpen = navlinks.classList.toggle("active");
			btn_hamburger.setAttribute("aria-expanded", isOpen);
			btn_hamburger.textContent = isOpen ? "X" : "☰";
		});

		// Contador de artículos seleccionados, resaltado visual y cálculo de total
		const checkboxes = document.querySelectorAll(".chk-producto");
		const textoBtnBajar = document.getElementById("texto_btn_bajar");
		const resumenTotal = document.getElementById("resumen_total");
		const formCompra = document.getElementById("form_compra");

		function actualizarResumenCompra() {
			let seleccionados = 0;
			let total = 0;

			checkboxes.forEach((chk) => {
				const card = chk.closest(".product_card");
				if (chk.checked) {
					seleccionados++;
					total += parseFloat(chk.dataset.precio || 0);
					if (card) card.style.outline = "3px solid #bb6cd3";
				} else {
					if (card) card.style.outline = "none";
				}
			});

			if (textoBtnBajar) {
				textoBtnBajar.textContent = `Ir a completar el pago (${seleccionados} seleccionado${seleccionados === 1 ? "" : "s"})`;
			}
			if (resumenTotal) {
				resumenTotal.textContent = `Artículos seleccionados: ${seleccionados} | Total estimado: $${total.toLocaleString("es-MX", { minimumFractionDigits: 2, maximumFractionDigits: 2 })} MXN`;
			}
		}

		checkboxes.forEach((chk) => {
			chk.addEventListener("change", actualizarResumenCompra);
		});

		// Validar antes de enviar que haya al menos 1 producto marcado
		formCompra.addEventListener("submit", (e) => {
			const algunoMarcado = Array.from(checkboxes).some((chk) => chk.checked);
			if (!algunoMarcado) {
				e.preventDefault();
				alert("Por favor selecciona al menos un producto de la tienda antes de completar el pago.");
				document.querySelector(".honeypanel")?.scrollIntoView({ behavior: "smooth" });
			}
		});
	</script>
	
</body>
</html>