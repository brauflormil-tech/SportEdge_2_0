-- phpMyAdmin SQL Dump
-- version 4.8.0.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 16-07-2026 a las 21:56:27
-- Versión del servidor: 10.1.32-MariaDB
-- Versión de PHP: 7.2.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `sportedge`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `categoria` varchar(100) NOT NULL,
  `etiqueta` varchar(50) DEFAULT NULL,
  `stock` int(11) NOT NULL,
  `descripcion` text NOT NULL,
  `imagen` varchar(255) NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `colores` varchar(255) DEFAULT 'Negro,Blanco',
  `tallas` varchar(255) DEFAULT 'CH,M,G'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `precio`, `categoria`, `etiqueta`, `stock`, `descripcion`, `imagen`, `fecha_creacion`, `colores`, `tallas`) VALUES
(1, 'jersey de México', '1500.00', 'Jerseys', 'Nuevo', 60, 'Jersey Adidas de la seleccion de México', 'assets/img/uploads/producto_1783537631.jpg', '2026-07-08 19:07:11', 'Verde', 'CH,M,G'),
(2, 'Gorra Under Armound', '800.00', 'Gorras', 'Nuevo', 20, 'Gorra negra original de la marca Under Armound', 'assets/img/uploads/producto_1783539879.jpg', '2026-07-08 19:44:39', 'Negro', 'CH,M,G'),
(3, 'Shorts BlackSport', '380.00', 'Shorts', 'Nuevo', 60, 'Shorts deportivo para cualquier actividad de alto rendimiento, con una durabilidad y comodidad inigualable', 'assets/img/uploads/producto_1783619558.jpg', '2026-07-09 17:52:38', 'verde aqua', 'CH,M,G'),
(4, 'Playera Under Armound', '600.00', 'Playeras', 'Nuevo', 30, 'Playera Unter Armound ultra comoda y acta para cualquier deportista', 'assets/img/uploads/producto_1783619638.jpg', '2026-07-09 17:53:58', 'Blanco', 'CH,M,G'),
(6, 'Leggins', '360.00', 'Leggins', 'Oferta', 20, 'Leggins deportivo femenino', 'assets/img/uploads/producto_1783623439.jpg', '2026-07-09 18:57:19', 'Negro,Blanco, Gris', 'CH,M,G'),
(7, 'Sudadera Black Nike', '1200.00', 'Sudaderas', 'Nuevo', 15, 'Sudadera Nike ', 'assets/img/uploads/producto_1783626710.jpg', '2026-07-09 19:51:50', 'Negro', 'CH,M,G'),
(8, 'Tennis Nike', '1800.00', 'Tennis', 'Nuevo', 15, 'Tenis Nike para mayor comodidad al salir a trotar , apto para todas las personas', 'assets/img/uploads/producto_1783626790.jpg', '2026-07-09 19:53:10', 'Negro', 'CH,M,G'),
(9, 'Jersey de Portugal', '1550.00', 'Jerseys', 'Nuevo', 20, 'Jersey del equipo de Portugal marca Nike', 'assets/img/uploads/producto_1783627247.jpg', '2026-07-09 20:00:47', 'Roja', 'CH,M,G'),
(11, 'Jersey de Alemania', '1680.00', 'Jerseys', 'Nuevo', 12, 'Jersey de Alemania marca Adidas', 'assets/img/uploads/producto_1783627453.jpg', '2026-07-09 20:04:13', 'Blanca', 'CH,M,G'),
(12, 'Jersey de Francia', '2850.00', 'Jerseys', 'Oferta', 60, 'Jersey del equipo de Francia marca Nike poderoso', 'assets/img/uploads/producto_1783627536.jpg', '2026-07-09 20:05:36', 'Azul', 'CH,M,G'),
(13, 'Jersey de Barcelona', '1320.00', 'Jerseys', '', 16, 'Jersey de Barcelona marca Nike', 'assets/img/uploads/producto_1783628275.jpg', '2026-07-09 20:17:55', 'Roja', 'CH,M,G');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('cliente','admin') DEFAULT 'cliente',
  `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id`, `nombre`, `email`, `password`, `rol`, `fecha_registro`) VALUES
(1, 'Administrador', 'admin@sportedge.com', '12345', 'admin', '2026-07-08 20:37:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarioo`
--

CREATE TABLE `usuarioo` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('cliente','admin') DEFAULT 'cliente',
  `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `usuarioo`
--

INSERT INTO `usuarioo` (`id`, `nombre`, `email`, `password`, `rol`, `fecha_registro`) VALUES
(1, 'Administrador', 'admin@sportedge.com', '12345', 'admin', '2026-07-08 20:38:50');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('cliente','admin') DEFAULT 'cliente',
  `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `rol`, `fecha_registro`) VALUES
(1, 'Administrador', 'admin@sportedge.com', '12345', 'admin', '2026-07-08 20:33:36'),
(2, 'braulio', 'bra@gmail.com', '123456', 'cliente', '2026-07-08 21:04:41'),
(3, 'oswaldo', 'osw@gmail.com', '123', 'cliente', '2026-07-09 17:33:28'),
(4, 'Manchitas Chavez', 'manchego@gmail.com', '1234', 'cliente', '2026-07-09 20:30:18');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `usuarioo`
--
ALTER TABLE `usuarioo`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `usuarioo`
--
ALTER TABLE `usuarioo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
