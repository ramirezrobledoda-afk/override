<?php
session_start();

// Si no ha iniciado sesión, lo regresa al login
if (!isset($_SESSION['correo'])) {
    header("Location: login.html");
    exit;
}

if($_SESSION['tipo']==='admin'){
	header("Location: admin.php"); //cambiar al archivo de admins cuando exista
    exit;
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
	<title>Override: Vender mi producto</title>

	<link rel="stylesheet" href="styles.css"> <!--Link al archivo de estilos-->
</head>

<body>
	<header>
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

        <!--<nav style="background-color: var(--minion);"> MENÚ NAV VIEJO
            <ul>
                <li><a class="unselected" href="index.php">Inicio</a></li>
                <li><a class="unselected" href="comprar.php">Comprar</a></li>
                <li><a class="selected" href="vender.php">Vender</a></li>
            </ul>
        </nav>-->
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
		<div class="topfrontBox">
			<h1 class="boldBlack">¡Véndenos tu cacharro!</h1>
		</div>

		<div>
			<form id="form_vender" action="procesar.php" method="POST" enctype="multipart/form-data">
				<input type="hidden" name="accion" value="vender">

				<fieldset style="border: none;">
					<legend class="boldBlack">Datos sobre tu producto</legend>
					<label for="txtIn_prodName">Nombre del producto</label><br>
					<input type="text" id="txtIn_prodName" name="nombre_prod" placeholder="Nintendo 3Ds Usada" required><br><br>
					
					<label for="txaIn_prodDesc">Descripción de tu producto</label><br>
					<textarea id="txaIn_prodDesc" name="desc_prod" placeholder="Semi-nuevo, con todos los componentes originales..." style="resize: none; width: 70%;" required></textarea><br><br>

					<label for="numIn_prodPrice">Ponle Precio</label><br>
					<input type="number" id="numIn_prodPrice" name="precio_prod" min="1" step="0.01" placeholder="67.00" required><br><br>

					<label for="fileIn_prodImg">Imagen del Producto</label><br>
					<input type="file" id="fileIn_prodImg" name="img_prod" accept="image/*"><br><br>

					<button type="submit" id="btn_vender">Enviar Solicitud</button>
				</fieldset>
			</form>
		</div>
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

	<script> //localscript
		const btn_hamburger = document.getElementById("btn_hamMenu");
		const navlinks = document.getElementById("navlinks_Ham");

		btn_hamburger.addEventListener("click", () => {
			const isOpen = navlinks.classList.toggle("active");

			btn_hamburger.setAttribute("aria-expanded", isOpen);
			btn_hamburger.textContent = isOpen ? "X" : "☰";
		});
	</script>

	<script>
		const formVender = document.getElementById('form_vender');
		const btnVender = document.getElementById('btn_vender');

		formVender.addEventListener('submit', async (e) => {
			e.preventDefault();
			btnVender.disabled = true;
			btnVender.textContent = 'Enviando...';

			const datos = new FormData(formVender);

			try {
				const resp = await fetch('procesar.php', { method: 'POST', body: datos });
				const res = await resp.json();

				alert(res.mensaje);
				if (res.exito) {
					formVender.reset();
				}
			} catch (err) {
				alert('Error al conectar con el servidor.');
			} finally {
				btnVender.disabled = false;
				btnVender.textContent = 'Enviar Solicitud';
			}
		});
	</script>
</body>

</html>