-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-11-2026 a las 20:47:47
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `override`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto`
--

CREATE TABLE `producto` (
  `id` int(11) NOT NULL,
  `nombre` varchar(250) NOT NULL,
  `descripcion` varchar(800) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `img` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `producto`
--

INSERT INTO `producto` (`id`, `nombre`, `descripcion`, `precio`, `img`) VALUES
(1, 'Control Dualsense PS5', 'Control seminuevo blanco para PS5, con gatillos adaptativos y retroalimentación háptica. Sin caja.', 1600.00, ''),
(2, 'Consola retro ATARI 2600', 'Consola original en estado reacondicionado, incluye controlador de madera rústica y caja original.', 4000.00, ''),
(3, 'Consola Gameboy Advance Color', 'Consola retro original color púrpura, en estado completamente nuevo, con la capacidad de reproducir videojuegos a color. Incluye caja original.', 5500.00, ''),
(4, 'Play Station 5', 'Consola de videojuegos moderna, con poco uso. Carcasa blanca y todos los cables. Solo incluye un control original.', 11000.00, '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `nombre` varchar(250) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `id` varchar(250) NOT NULL,
  `tipo` set('admin','usuario') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`nombre`, `contrasena`, `id`, `tipo`) VALUES
('Dante Piña', '12345', 'pinahernandezdy@ag.cbtis225.edu.mx', 'admin'),
('Dieguito Madafaka', '54321', 'ramirezrobledoda@ag.cbtis225.edu.mx', 'admin'),
('Usuario Prueba', 'contraseña123', 'usuarioprueba@outlook.com', 'usuario');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `venta`
--

CREATE TABLE `venta` (
  `id` int(11) NOT NULL,
  `correo` varchar(250) NOT NULL,
  `descripcion` varchar(800) NOT NULL,
  `precio_propuesto` decimal(10,2) NOT NULL,
  `img` varchar(300) NOT NULL,
  `nombre` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `venta`
--

INSERT INTO `venta` (`id`, `correo`, `descripcion`, `precio_propuesto`, `img`, `nombre`) VALUES
(1, 'usuarioprueba@outlook.com', 'Mi papá me dejó una Wii U. La rompí jajaja. Sobrevivió el control. Cómprenmelo, está bien chulo, nomás tantito sucio ajaja', 10000.00, '', 'Control Wii Remote');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `venta`
--
ALTER TABLE `venta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `producto`
--
ALTER TABLE `producto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `venta`
--
ALTER TABLE `venta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `venta`
--
ALTER TABLE `venta`
  ADD CONSTRAINT `fk_correo` FOREIGN KEY (`correo`) REFERENCES `usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
