<?php
session_start();

// Si no ha iniciado sesión, lo regresa al login
if (!isset($_SESSION['correo'])) {
    header("Location: login.html");
    exit;
}

if($_SESSION['tipo']==='admin'){
	header("Location: admin.php"); // Cambiar al archivo de admins cuando exista
    exit;
}
?>

?>

<!DOCTYPE html>
<html lang="es">

<head>
		<!-- 5°A Programación | 27/10/26 
	 	Dante Yael Piña Hernández
		Diego Antonio Ramírez Robledo-->
	
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Override: Tienda Digital</title>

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
    	</div><br>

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
		<div class="simon">
			<h1 class="boldBlack">¿Qué es Override?</h1>
		</div>
		<div>
			<p class="paragraph">Somos una tienda online de Videojuegos y productos relacionados a los mismos, nos dedicamos a vender de nuestros
				provedores tanto internacionales como del mercado local 100% verificados.
			</p>
		</div>

		<div class="simon">
			<h1 class="boldBlack">Objetivo</h1>
		</div>
		<div>
			<p class="paragraph">
				Nuestro objetivo es brindarle al usuario una manera segura y confiable
				no solo de comprar articulos de videojuegos, si no tambien venderlos y 
				que se le pague lo justo por sus articulos; Nosotros nos encargamos de
				<mark>protegerte</mark> de las estafas y tu recibes lo justo por tus reliquias.
			</p>
		</div>

		<div class="simon">
			<h1 class="boldBlack">¿Por qué usar Override?</h1>
		</div>
		<div>
			<p class="paragraph">
				Nuestro modelo de negocios y ventas garantiza una ganancia
				para todas las partes involucradas, aparte de apoyar el mercado
				local de videojuegos como ninguna otra tienda, sin dejar de ofrecerte
				tus productos favoritos de marcas internacionales.
			</p>
		</div>

		<div class="simon">
			<h1 class="boldBlack">Nuestros servicios</h1>
		</div>
		<div>
			<p class="paragraph">
				Para el público ofrecemos la compra de los productos disponibles en nuestro
				catálogo, y para aquellos con mentalidad de tiburón, ofrecemos la opción 
				de vender artículos dentro de nuestra plataforma.
			</p>
		</div>

		<div class="simon">
			<h1 class="boldBlack">Información para Socios</h1>
		</div>
		<div>
			<p class="paragraph">
				Para toda persona interesada en vender sus artículos debe considerar que:
			</p>

			<ol>
				<li>• Cada producto debera revisarse <mark>físicamente</mark> en una de nuestras tiendas</li><br>
				<li>• Tú pones el precio y nosotros lo evaluamos</li><br>
				<li>• Se evaluará el desgaste y las condiciones del producto</li>
			</ol>

			<p class="paragraph">
				Considera que debes de ser mayor de edad para poder convertirte en proveedor de Override y poder vender tu producto.<br>En otro caso, deberás estar acompañado por un adulto.
			</p>
		</div>
	</main>

	<footer style="background-color: #e9d14c; padding: 1.5%; display: flex; flex-direction: row; justify-content: space-between; align-items: center;">
		<img src="mercaditodevs.png" alt="img_mercaditodevs" style="width:7.5%">
		<address class="codetype" style="text-align: right;">
			Creado por <a class="watertype">Mercadito Devs</a>.<br>
			Tu mejor tienda de videojuegos <br>
			<a class="watertype" href="about_us.html">Nuestro contacto</a><br>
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