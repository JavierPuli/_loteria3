-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 11-01-2026 a las 02:57:38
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
-- Base de datos: `venta_loteria`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `abonados`
--

CREATE TABLE `abonados` (
  `id` int(11) NOT NULL,
  `numero` varchar(10) NOT NULL,
  `cantidad_total` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `numeros`
--

CREATE TABLE `numeros` (
  `id` int(11) NOT NULL,
  `id_sorteo` int(11) NOT NULL,
  `numero` varchar(10) NOT NULL,
  `cantidad_total` int(11) NOT NULL DEFAULT 1 COMMENT 'Cantidad total de décimos para este número',
  `cantidad_reservada` int(11) NOT NULL DEFAULT 0 COMMENT 'Este campo se debe calcular dinámicamente',
  `cantidad_vendida` int(11) NOT NULL DEFAULT 0 COMMENT 'Este campo se debe calcular dinámicamente',
  `cantidad_disponible` int(11) GENERATED ALWAYS AS (`cantidad_total` - `cantidad_reservada` - `cantidad_vendida`) VIRTUAL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `numeros`
--

INSERT INTO `numeros` (`id`, `id_sorteo`, `numero`, `cantidad_total`, `cantidad_reservada`, `cantidad_vendida`) VALUES
(1, 1, '00001', 1, 0, 1),
(2, 1, '00002', 2, 0, 2),
(3, 1, '00003', 11, 0, 5),
(4, 1, '00004', 2, 0, 0),
(5, 1, '00005', 3, 1, 1),
(6, 1, '00006', 11, 0, 0),
(7, 1, '00007', 120, 0, 0),
(8, 1, '00008', 20, 0, 0),
(9, 1, '00009', 20, 0, 0),
(10, 1, '00010', 20, 0, 0),
(11, 1, '23222', 20, 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `numeros_reservados`
--

CREATE TABLE `numeros_reservados` (
  `id` int(11) NOT NULL,
  `id_numero` int(11) NOT NULL,
  `nombre_cliente` varchar(255) NOT NULL,
  `cantidad_reservada` int(11) NOT NULL,
  `cantidad_retirada` int(11) DEFAULT 0,
  `fecha_reserva` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `numeros_reservados`
--

INSERT INTO `numeros_reservados` (`id`, `id_numero`, `nombre_cliente`, `cantidad_reservada`, `cantidad_retirada`, `fecha_reserva`) VALUES
(1, 5, 'Julian', 2, 1, '2025-12-16 09:38:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sorteos`
--

CREATE TABLE `sorteos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_sorteo` date NOT NULL,
  `precio` decimal(10,2) DEFAULT 20.00,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `sorteos`
--

INSERT INTO `sorteos` (`id`, `nombre`, `descripcion`, `fecha_sorteo`, `precio`, `creado_en`) VALUES
(1, 'Sorteo de Navidad', 'Sorteo especial de fin de año', '2025-12-22', 20.00, '2025-11-04 18:46:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `dni` varchar(20) DEFAULT NULL,
  `nombre_completo` varchar(255) DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `contrasena` varchar(255) NOT NULL,
  `rol` enum('usuario','admin') DEFAULT 'usuario',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `correo`, `dni`, `nombre_completo`, `direccion`, `telefono`, `contrasena`, `rol`, `fecha_registro`) VALUES
(1, 'Javier', 'javierpulidoalcon@gmail.com', NULL, NULL, NULL, NULL, '$2y$10$t2X.ZkqODQ9tdhVxNgmsvuYLd3WEZn2.cUR8rzFu9v8UPVcJ3Xava', 'admin', '2025-11-24 18:28:22'),
(5, 'Javier', 'JP@GMAIL.COM', '45136774X', 'Javier Pulido Alcón', 'Djdkdkdk\r\nEjiwiwkwk', '865232323', '$2y$10$cW0JGUf8QPYmBXVpWlx3BuFn8XwKbWRsF8s4rpjXMUvyeq8H9j3gm', 'usuario', '2025-11-26 17:21:55');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `nombre_cliente` varchar(255) NOT NULL,
  `correo_cliente` varchar(255) NOT NULL,
  `detalles_compra` text NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `direccion_envio` text NOT NULL,
  `paypal_order_id` varchar(255) DEFAULT NULL,
  `fecha_compra` timestamp NOT NULL DEFAULT current_timestamp(),
  `enviado` enum('si','no') NOT NULL DEFAULT 'no'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id_venta`, `id_usuario`, `nombre_cliente`, `correo_cliente`, `detalles_compra`, `total`, `direccion_envio`, `paypal_order_id`, `fecha_compra`, `enviado`) VALUES
(1, 1, 'Javier', 'Javierpulidoalcon@gmail.com', '{\"1\":{\"cantidad\":1,\"precio\":\"20.00\",\"numero\":\"00001\",\"nombre_sorteo\":\"Sorteo de Navidad\"}}', 20.00, 'Djdkdkdk, Sbksksks, Zaragoza, 50001', '6R6052327C122720B', '2025-12-16 09:51:31', 'si'),
(2, 1, 'Javier', 'Javierpulidoalcon@gmail.com', '{\"2\":{\"cantidad\":1,\"precio\":\"20.00\",\"numero\":\"00002\",\"nombre_sorteo\":\"Sorteo de Navidad\"}}', 20.00, 'Djdkdkdk, Sbksksks, Zaragoza, 50001', '50B02560K8120115B', '2025-12-16 09:53:09', 'si'),
(3, 1, 'Javier', 'Javierpulidoalcon@gmail.com', '{\"3\":{\"cantidad\":3,\"precio\":\"20.00\",\"numero\":\"00003\",\"nombre_sorteo\":\"Sorteo de Navidad\"}}', 60.00, 'Djdkdkdk, Sbksksks, Zaragoza, 50001', '09Y05482VB3215746', '2025-12-16 11:38:44', 'si'),
(4, 1, 'Javier', 'Javierpulidoalcon@gmail.com', '{\"2\":{\"cantidad\":1,\"precio\":\"20.00\",\"numero\":\"00002\",\"nombre_sorteo\":\"Sorteo de Navidad\"}}', 20.00, 'Djdkdkdk, Sbksksks, Zaragoza, 50001', '5EU93317GJ337700V', '2025-12-19 23:53:49', 'si'),
(5, 1, 'Javier', 'Javierpulidoalcon@gmail.com', '{\"3\":{\"cantidad\":1,\"precio\":\"20.00\",\"numero\":\"00003\",\"nombre_sorteo\":\"Sorteo de Navidad\"}}', 20.00, 'Djdkdkdk, Sbksksks, Zaragoza, 50001', '1K610427XP203015C', '2025-12-20 00:00:01', 'si'),
(6, 1, 'Javier', 'Javierpulidoalcon@gmail.com', '{\"3\":{\"cantidad\":1,\"precio\":\"20.00\",\"numero\":\"00003\",\"nombre_sorteo\":\"Sorteo de Navidad\"}}', 20.00, 'Djdkdkdk, Sbksksks, Zaragoza, 50001', '1MP85699K5135433P', '2025-12-20 01:16:00', 'no');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `abonados`
--
ALTER TABLE `abonados`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `numeros`
--
ALTER TABLE `numeros`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_sorteo` (`id_sorteo`);

--
-- Indices de la tabla `numeros_reservados`
--
ALTER TABLE `numeros_reservados`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_numero` (`id_numero`);

--
-- Indices de la tabla `sorteos`
--
ALTER TABLE `sorteos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD UNIQUE KEY `dni` (`dni`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `abonados`
--
ALTER TABLE `abonados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `numeros`
--
ALTER TABLE `numeros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `numeros_reservados`
--
ALTER TABLE `numeros_reservados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `sorteos`
--
ALTER TABLE `sorteos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `numeros`
--
ALTER TABLE `numeros`
  ADD CONSTRAINT `numeros_ibfk_1` FOREIGN KEY (`id_sorteo`) REFERENCES `sorteos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `numeros_reservados`
--
ALTER TABLE `numeros_reservados`
  ADD CONSTRAINT `numeros_reservados_ibfk_1` FOREIGN KEY (`id_numero`) REFERENCES `numeros` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
