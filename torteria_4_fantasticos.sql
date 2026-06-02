-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-06-2026 a las 23:56:26
-- Versión del servidor: 10.1.38-MariaDB
-- Versión de PHP: 5.6.40

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `torteria_4_fantasticos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_pedidos`
--

CREATE TABLE `detalle_pedidos` (
  `id_detalle` int(11) NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `nota_especial` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `detalle_pedidos`
--

INSERT INTO `detalle_pedidos` (`id_detalle`, `id_pedido`, `id_producto`, `cantidad`, `nota_especial`) VALUES
(1, 1, 1, 1, ''),
(2, 2, 2, 1, '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gastos`
--

CREATE TABLE `gastos` (
  `id_gasto` int(11) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `fecha_hora` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `gastos`
--

INSERT INTO `gastos` (`id_gasto`, `descripcion`, `monto`, `fecha_hora`) VALUES
(1, 'Coco-cola', '300.00', '2026-06-01 04:23:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `insumos`
--

CREATE TABLE `insumos` (
  `id_insumo` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `categoria` varchar(50) NOT NULL,
  `stock_actual` float NOT NULL,
  `stock_minimo` float NOT NULL,
  `unidad` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `insumos`
--

INSERT INTO `insumos` (`id_insumo`, `nombre`, `categoria`, `stock_actual`, `stock_minimo`, `unidad`) VALUES
(1, 'Milanesa de res', 'Carnes', 12, 5, 'kg'),
(2, 'Pierna de cerdo', 'Carnes', 8, 4, 'kg'),
(3, 'Teleras', 'Panes', 3, 20, 'pz'),
(4, 'Bolillos', 'Panes', 45, 20, 'pz'),
(5, 'Aguacate', 'Verduras', 2, 8, 'pz'),
(6, 'Jitomate', 'Verduras', 10, 5, 'kg'),
(7, 'Salsa verde', 'Salsas', 4, 3, 'lt'),
(8, 'Mayonesa', 'Salsas', 2, 3, 'lt'),
(9, 'Refresco', 'Bebidas', 24, 12, 'pz'),
(10, 'Agua Jamaica', 'Bebidas', 8, 6, 'lt');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id_pedido` int(11) NOT NULL,
  `cliente` varchar(100) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `metodo_pago` varchar(50) NOT NULL,
  `direccion` text,
  `notas_generales` text,
  `estado` varchar(50) DEFAULT 'recibido',
  `total` decimal(10,2) NOT NULL,
  `fecha_hora` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id_pedido`, `cliente`, `tipo`, `metodo_pago`, `direccion`, `notas_generales`, `estado`, `total`, `fecha_hora`) VALUES
(1, 'Sin nombre', 'local', 'Efectivo', '', '', 'entregado', '90.00', '2026-06-01 21:28:34'),
(2, 'Carlos Moieses ', 'domicilio', 'Efectivo', 'calle 38 x59 y 61 col santa cruz  (Tel: 9861068539). Ref: Casa de dos pisos ', '', 'entregado', '75.00', '2026-06-01 21:30:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text,
  `precio` decimal(10,2) NOT NULL,
  `imagen_url` varchar(255) DEFAULT NULL,
  `categoria` varchar(50) DEFAULT 'Tortas',
  `estado` varchar(20) DEFAULT 'Disponible',
  `icono` varchar(10) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `nombre`, `descripcion`, `precio`, `imagen_url`, `categoria`, `estado`, `icono`) VALUES
(1, 'Torta Cubana', 'La especialidad de la casa con todo', '90.00', NULL, 'Tortas', 'Disponible', '?'),
(2, 'Torta Milanesa', 'Milanesa de res crujiente', '75.00', NULL, 'Tortas', 'Disponible', '?'),
(3, 'Torta de Pierna', 'Pierna de cerdo horneada', '70.00', NULL, 'Tortas', 'Disponible', '?'),
(4, 'Torta de Jamón', 'Clásica con queso y aguacate', '60.00', NULL, 'Tortas', 'Disponible', '?'),
(5, 'Torta de Pollo', 'Pechuga a la plancha', '72.00', NULL, 'Tortas', 'Disponible', '?'),
(6, 'Torta Hawaiana', 'Jamón, queso derretido y piña', '78.00', NULL, 'Tortas', 'Disponible', '?'),
(7, 'Agua Jamaica', 'Agua fresca natural 500ml', '25.00', NULL, 'Bebidas', 'Disponible', '?'),
(8, 'Refresco', 'Refresco de cola o sabores', '20.00', NULL, 'Bebidas', 'Disponible', '?'),
(9, 'Café', 'Café americano caliente', '18.00', NULL, 'Bebidas', 'Disponible', '?'),
(10, 'Papas Fritas', 'Orden de papas a la francesa', '30.00', NULL, 'Extras', 'Disponible', '?'),
(11, 'Flan', 'Rebanada de flan napolitano', '25.00', NULL, 'Postres', 'Disponible', '?'),
(12, 'Torta Cubana', 'La especialidad de la casa con todo', '90.00', NULL, 'Tortas', 'Disponible', ''),
(13, 'Torta Milanesa', 'Milanesa de res crujiente', '75.00', NULL, 'Tortas', 'Disponible', ''),
(14, 'Torta de Pierna', 'Pierna de cerdo horneada', '70.00', NULL, 'Tortas', 'Disponible', ''),
(15, 'Torta de Jamón', 'Clásica con queso y aguacate', '60.00', NULL, 'Tortas', 'Disponible', ''),
(16, 'Torta de Pollo', 'Pechuga a la plancha', '72.00', NULL, 'Tortas', 'Disponible', ''),
(17, 'Torta Hawaiana', 'Jamón, queso derretido y piña', '78.00', NULL, 'Tortas', 'Disponible', ''),
(18, 'Agua Jamaica', 'Agua fresca natural 500ml', '25.00', NULL, 'Bebidas', 'Disponible', ''),
(19, 'Refresco', 'Refresco de cola o sabores', '20.00', NULL, 'Bebidas', 'Disponible', ''),
(20, 'Café', 'Café americano caliente', '18.00', NULL, 'Bebidas', 'Disponible', ''),
(21, 'Papas Fritas', 'Orden de papas a la francesa', '30.00', NULL, 'Extras', 'Disponible', ''),
(22, 'Flan', 'Rebanada de flan napolitano', '25.00', NULL, 'Postres', 'Disponible', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('Admin','Mesero','Cocina','Repartidor') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `correo`, `password`, `rol`) VALUES
(1, 'Rubi', 'admin@torteria.com', 'admin123', 'Admin'),
(2, 'Juan', 'mesero@torteria.com', '1234', 'Mesero'),
(3, 'Chef', 'cocina@torteria.com', '1234', 'Cocina'),
(4, 'Pedro', 'repartidor@torteria.com', '1234', 'Repartidor');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int(11) NOT NULL,
  `folio` varchar(50) DEFAULT NULL,
  `items` text,
  `metodo` varchar(50) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `hora` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id_venta`, `folio`, `items`, `metodo`, `total`, `hora`) VALUES
(1, 'V-1', 'Torta Cubana x1', 'Efectivo', '90.00', '2026-06-01 15:28:34'),
(2, 'V-2', 'Torta Milanesa x1', 'Efectivo', '75.00', '2026-06-01 15:30:38');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_pedido` (`id_pedido`);

--
-- Indices de la tabla `gastos`
--
ALTER TABLE `gastos`
  ADD PRIMARY KEY (`id_gasto`);

--
-- Indices de la tabla `insumos`
--
ALTER TABLE `insumos`
  ADD PRIMARY KEY (`id_insumo`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id_pedido`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `gastos`
--
ALTER TABLE `gastos`
  MODIFY `id_gasto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `insumos`
--
ALTER TABLE `insumos`
  MODIFY `id_insumo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id_pedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  ADD CONSTRAINT `detalle_pedidos_ibfk_1` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
