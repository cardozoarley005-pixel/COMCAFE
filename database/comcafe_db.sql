-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 02-12-2026 a las 21:10:26
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `comcafe_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `caficultores`
--

CREATE TABLE `caficultores` (
  `id` int(11) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) DEFAULT '',
  `telefono` varchar(20) DEFAULT '',
  `finca` varchar(120) DEFAULT '',
  `vereda` varchar(120) DEFAULT '',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `caficultores`
--

INSERT INTO `caficultores` (`id`, `cedula`, `nombre`, `apellido`, `telefono`, `finca`, `vereda`, `fecha_registro`) VALUES
(1, '1079606126', 'Arley cardozo', '', '', 'Finca La Esperanza - Vereda El Agrado', '', '2026-11-26 20:13:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id` int(11) NOT NULL,
  `cedula_caficultor` varchar(20) NOT NULL,
  `nombre_caficultor` varchar(100) NOT NULL,
  `finca` varchar(100) DEFAULT NULL,
  `tipo_cafe` varchar(50) DEFAULT 'pergamino',
  `sacos` int(11) DEFAULT 0,
  `peso_bruto` decimal(10,2) DEFAULT 0.00,
  `tara` decimal(10,2) DEFAULT 0.00,
  `peso_neto` decimal(10,2) DEFAULT 0.00,
  `humedad` decimal(5,2) DEFAULT 0.00,
  `broca` decimal(5,2) DEFAULT 0.00,
  `defectos` int(11) DEFAULT 0,
  `factor` int(11) DEFAULT 94,
  `ajuste_factor` decimal(10,2) DEFAULT 0.00,
  `descuento_humedad` decimal(10,2) DEFAULT 0.00,
  `precio_final_kg` decimal(10,2) DEFAULT 0.00,
  `total_neto` decimal(12,2) DEFAULT 0.00,
  `fecha_compra` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `compras`
--

INSERT INTO `compras` (`id`, `cedula_caficultor`, `nombre_caficultor`, `finca`, `tipo_cafe`, `sacos`, `peso_bruto`, `tara`, `peso_neto`, `humedad`, `broca`, `defectos`, `factor`, `ajuste_factor`, `descuento_humedad`, `precio_final_kg`, `total_neto`, `fecha_compra`) VALUES
(1, '1079606126', '', '', 'Café Pergamino Seco', 8, 496.00, 8.00, 488.00, 12.00, 1.70, 1, 96, -200.00, 0.00, 15800.00, 7710400.00, '2026-11-26 20:02:53'),
(2, '1079606126', 'Arley cardozo', 'Finca La Esperanza - Vereda El Agrado', 'Café Pergamino Seco', 10, 630.00, 10.00, 620.00, 11.50, 0.10, 7, 86, 800.00, 0.00, 16800.00, 10416000.00, '2026-11-26 20:13:48'),
(3, '1079606126', 'Arley cardozo', 'Finca La Esperanza - Vereda El Agrado', 'Café Pergamino Seco', 8, 500.00, 8.00, 492.00, 11.50, 0.00, 0, 94, 0.00, 0.00, 16000.00, 7872000.00, '2026-11-26 22:57:19');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `parametros_liquidacion`
--

CREATE TABLE `parametros_liquidacion` (
  `id` int(11) NOT NULL,
  `precio_carga` decimal(12,2) NOT NULL,
  `factor_base` int(11) NOT NULL DEFAULT 94,
  `humedad_maxima` decimal(4,2) NOT NULL DEFAULT 12.00,
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `parametros_liquidacion`
--

INSERT INTO `parametros_liquidacion` (`id`, `precio_carga`, `factor_base`, `humedad_maxima`, `fecha_actualizacion`) VALUES
(1, 2000000.00, 94, 12.00, '2026-11-26 16:55:03');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` varchar(50) DEFAULT 'operador',
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `correo`, `password`, `rol`, `creado_en`) VALUES
(1, 'Arley Cardozo', 'cardozoarley005@gmail.com', '123456', 'administrador', '2026-11-10 20:28:18'),
(2, 'juan perez', 'juan.perez@gmail.com', '123456', 'administrador', '2026-11-26 17:17:35'),
(3, 'Andres Cardona Osorio', 'keyuca13@gmail.com', '$2y$10$xCT5dMLbRGz.NkPg1Nh5Ee6CZCzjJDu.16tUOi6qAAbc82pXUE6h.', 'administrador', '2026-11-26 19:47:00');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `caficultores`
--
ALTER TABLE `caficultores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cedula` (`cedula`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `parametros_liquidacion`
--
ALTER TABLE `parametros_liquidacion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `caficultores`
--
ALTER TABLE `caficultores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `parametros_liquidacion`
--
ALTER TABLE `parametros_liquidacion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
