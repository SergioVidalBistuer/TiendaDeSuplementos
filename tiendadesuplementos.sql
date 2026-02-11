-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 25-01-2026 a las 23:35:16
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

create database tiendadesuplementos;
use tiendadesuplementos;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `tiendadesuplementos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(255) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`) VALUES
(1, 'Proteínas'),
(2, 'Creatina'),
(3, 'Pre-entreno'),
(4, 'Vitaminas'),
(5, 'Aminoácidos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lineas_pedidos`
--

CREATE TABLE `lineas_pedidos` (
  `id` int(255) NOT NULL,
  `pedido_id` int(255) NOT NULL,
  `variante_id` int(11) NOT NULL,
  `unidades` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `lineas_pedidos`
--

INSERT INTO `lineas_pedidos` (`id`, `pedido_id`, `variante_id`, `unidades`) VALUES
(1, 1, 2, 1),
(2, 2, 2, 1),
(5, 5, 48, 1),
(6, 5, 52, 1),
(7, 6, 52, 1),
(8, 7, 44, 1),
(9, 8, 52, 1),
(10, 9, 44, 1),
(11, 10, 44, 1),
(12, 11, 52, 1),
(13, 12, 52, 1),
(14, 13, 52, 1),
(15, 14, 44, 2),
(16, 14, 6, 1),
(17, 15, 104, 1),
(18, 15, 107, 1),
(19, 16, 92, 1),
(20, 17, 92, 1),
(21, 18, 160, 1),
(22, 19, 93, 1),
(23, 20, 93, 1),
(24, 21, 93, 1),
(25, 22, 123, 2),
(26, 23, 167, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(255) NOT NULL,
  `usuario_id` int(255) NOT NULL,
  `provincia` varchar(100) NOT NULL,
  `localidad` varchar(100) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `coste` float(200,2) NOT NULL,
  `estado` varchar(20) NOT NULL,
  `fecha` date DEFAULT NULL,
  `hora` time DEFAULT NULL,
  `metodo_pago` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `usuario_id`, `provincia`, `localidad`, `direccion`, `coste`, `estado`, `fecha`, `hora`, `metodo_pago`) VALUES
(1, 2, 'Huesca', 'Barbastro', 'Barbbastro', 19.95, 'pendiente', '2026-01-11', '13:36:17', ''),
(2, 2, 'Huesca', 'Barbastro', 'Barbbastro', 19.95, 'pendiente', '2026-01-11', '13:37:20', ''),
(3, 2, 'dsds', 'sds', 'sds', 0.00, 'pendiente', '2026-01-13', '20:47:21', ''),
(4, 2, 'Zaragoza', 'Barbastro', 'Calle Martin Frago 2 1B', 0.00, 'pendiente', '2026-01-14', '15:41:59', ''),
(5, 2, 'Zaragoza', 'Barbastro', 'Calle Martin Frago 2 1B', 114.85, 'confirmado', '2026-01-14', '16:06:40', ''),
(6, 2, 'Zaragoza', 'Barbastro', 'Calle Martin Frago 2 1B', 50.88, 'confirmado', '2026-01-14', '16:07:00', ''),
(7, 2, 'Zaragoza', 'Barbastro', 'Calle Martin Frago 2 1B', 57.28, 'confirmado', '2026-01-14', '16:16:14', ''),
(8, 2, 'Zaragoza', 'Barbastro', 'Calle Martin Frago 2 1B', 50.88, 'confirmado', '2026-01-14', '16:41:44', ''),
(9, 2, 'Zaragoza', 'Barbastro', 'Calle Martin Frago 2 1B', 57.28, 'confirmado', '2026-01-14', '16:57:16', ''),
(10, 2, 'Zaragoza', 'Barbastro', 'Calle Martin Frago 2 1B', 57.28, 'confirmado', '2026-01-14', '17:59:12', ''),
(11, 2, 'Zaragoza', 'Barbastro', 'Calle Martin Frago 2 1B', 50.88, 'confirmado', '2026-01-14', '18:02:39', ''),
(12, 2, 'Zaragoza', 'Barbastro', 'Calle Martin Frago 2 1B', 50.88, 'confirmado', '2026-01-14', '18:57:34', ''),
(13, 2, 'Zaragoza', 'Barbastro', 'Calle Martin Frago 2 1B', 50.88, 'confirmado', '2026-01-14', '20:29:19', ''),
(14, 2, 'Zaragoza', 'Barbastro', 'Calle Martin Frago 2 1B', 175.06, 'confirmado', '2026-01-15', '16:25:46', ''),
(15, 2, 'Zaragoza', 'Barbastro', 'Calle Martin Frago 2 1B', 35.40, 'confirmado', '2026-01-16', '20:05:11', ''),
(16, 2, '', '', '', 20.90, 'confirmado', '2026-01-19', '20:22:29', ''),
(17, 2, '', '', '', 20.90, 'confirmado', '2026-01-19', '20:24:18', ''),
(18, 2, '', '', '', 52.80, 'confirmado', '2026-01-20', '12:31:46', ''),
(19, 2, '', '', '', 23.50, 'confirmado', '2026-01-20', '12:33:07', ''),
(20, 2, 'Huesca', 'Barbastro', 'Barbbastro', 23.50, 'confirmado', '2026-01-20', '13:40:54', ''),
(21, 2, 'Huesca', 'Barbastro', 'Cortes 2 1b', 23.50, 'confirmado', '2026-01-20', '13:48:09', ''),
(22, 2, 'Huesca', 'Barbastro', 'Barbbastro', 75.24, 'confirmado', '2026-01-24', '13:29:43', ''),
(23, 2, 'Huesca', 'Barbastro', 'Barbbastro', 133.76, 'confirmado', '2026-01-25', '19:30:13', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(255) NOT NULL,
  `categoria_id` int(255) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` float(100,2) NOT NULL,
  `stock` int(255) NOT NULL,
  `oferta` varchar(2) DEFAULT NULL,
  `fecha` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `categoria_id`, `nombre`, `descripcion`, `precio`, `stock`, `oferta`, `fecha`) VALUES
(2, 2, 'Creatina Monohidrato Super ', 'Mejora fuerza y rendimiento', 19.95, 15, NULL, '2026-01-11'),
(4, 1, 'Proteína Isolate\r\n', 'Proteína aislada baja en grasas', 44.90, 15, NULL, '2026-01-12'),
(5, 1, 'Proteína De Cáfe\r\n', 'Proteína de liberación lenta para la noche', 29.95, 10, NULL, '2026-01-12'),
(6, 1, 'Proteína Vegana', 'Proteína vegetal para dietas veganas', 27.50, 12, NULL, '2026-01-12'),
(7, 2, 'Creatina Monohidrato ', 'Mejora fuerza y rendimiento', 19.95, 25, NULL, '2026-01-12'),
(8, 2, 'Creatina Creapure ', 'Creatina pura de alta calidad', 24.90, 18, NULL, '2026-01-12'),
(9, 2, 'Creatina en cápsulas', 'Creatina fácil de tomar en cápsulas', 21.50, 14, NULL, '2026-01-12'),
(10, 2, 'Creatina líquida', 'Creatina lista para beber', 17.90, 10, NULL, '2026-01-12'),
(11, 3, 'Pre-Entreno Extreme', 'Energía máxima antes del entrenamiento', 26.90, 16, NULL, '2026-01-12'),
(12, 3, 'Pre-Entreno Gold\r\n', 'Rendimiento sin estimulantes', 24.50, 12, NULL, '2026-01-12'),
(13, 3, 'Pre-Entreno Pump', 'Congestión muscular y bombeo', 28.00, 9, NULL, '2026-01-12'),
(14, 3, 'Pre-Entreno Starter', 'Ideal para principiantes', 19.99, 20, NULL, '2026-01-12'),
(15, 4, 'Multivitamínico Diario', 'Vitaminas y minerales esenciales', 14.95, 30, NULL, '2026-01-12'),
(16, 4, 'Vitamina C Vegana\r\n', 'Refuerza el sistema inmunológico', 9.90, 40, NULL, '2026-01-12'),
(17, 4, 'Vitamina D3', 'Salud ósea y hormonal', 11.50, 22, NULL, '2026-01-12'),
(18, 4, 'Omega 3', 'Ácidos grasos esenciales', 13.90, 25, NULL, '2026-01-12'),
(19, 5, 'BCAA 2:1:1', 'Aminoácidos ramificados para recuperación', 18.95, 20, NULL, '2026-01-12'),
(20, 5, 'EAA Complex', 'Aminoácidos esenciales completos', 22.90, 14, NULL, '2026-01-12'),
(21, 5, 'Glutamina', 'Recuperación muscular y sistema inmune', 16.50, 18, NULL, '2026-01-12'),
(22, 5, 'Mega Amino', 'Aminoácidos de rápida absorción', 15.90, 10, NULL, '2026-01-12'),
(23, 1, 'Proteína Whey Gold', 'Proteína whey de alta pureza', 39.90, 20, NULL, '2026-01-15'),
(24, 1, 'Proteína Isolate Zero', 'Aislado de proteína sin lactosa', 44.90, 15, NULL, '2026-01-15'),
(25, 1, 'Proteína Kinder Bueno\r\n', 'Proteína vegetal de guisante y arroz', 34.50, 18, NULL, '2026-01-15'),
(26, 1, 'Proteína Caramelo', 'Proteína de liberación lenta', 36.90, 12, NULL, '2026-01-15'),
(27, 1, 'Whey Chocolate Premium', 'Proteína sabor chocolate intenso', 32.90, 25, NULL, '2026-01-15'),
(28, 1, 'Whey Vainilla ', 'Proteína sabor vainilla suave', 31.90, 22, NULL, '2026-01-15'),
(29, 1, 'Whey Fresa Natural', 'Proteína sabor fresa natural', 30.90, 19, NULL, '2026-01-15'),
(30, 2, 'Creatina Monohidrato Pure', 'Creatina monohidrato micronizada', 19.90, 30, NULL, '2026-01-15'),
(31, 2, 'Creatina Creapure', 'Creatina alemana de máxima calidad', 24.90, 20, NULL, '2026-01-15'),
(32, 2, 'Creatina en Cápsulas', 'Creatina fácil de tomar', 21.50, 25, NULL, '2026-01-15'),
(33, 2, 'Creatina Líquida Pro', 'Creatina lista para beber', 17.90, 18, NULL, '2026-01-15'),
(34, 2, 'Creatina Hardcore', 'Creatina para entrenamientos intensos', 22.90, 14, NULL, '2026-01-15'),
(35, 2, 'Creatina Monohidrato Plus', 'Creatina con mejor absorción', 20.90, 16, NULL, '2026-01-15'),
(36, 2, 'Creatina Ultra Strength', 'Creatina de fuerza avanzada', 23.50, 10, NULL, '2026-01-15'),
(37, 3, 'Pre-Entreno Explosive', 'Energía máxima para entrenar', 29.90, 20, NULL, '2026-01-15'),
(38, 3, 'Pre-Entreno Sin Cafeína', 'Energía sin estimulantes', 27.90, 15, NULL, '2026-01-15'),
(39, 3, 'Pre-Entreno Hardcore', 'Fórmula extrema', 32.90, 12, NULL, '2026-01-15'),
(40, 3, 'Pre-Entreno Focus', 'Concentración y bombeo', 26.90, 18, NULL, '2026-01-15'),
(41, 3, 'Pre-Entreno Citrus', 'Sabor cítrico refrescante', 25.90, 22, NULL, '2026-01-15'),
(42, 3, 'Pre-Entreno Power Boost', 'Potencia y resistencia', 30.50, 14, NULL, '2026-01-15'),
(43, 3, 'Pre-Entreno Nitric', 'Mejora el bombeo muscular', 28.90, 16, NULL, '2026-01-15'),
(44, 5, 'BCAA 2:1:1', 'Aminoácidos esenciales', 18.90, 24, NULL, '2026-01-15'),
(45, 5, 'BCAA Sabor Limón', 'Aminoácidos refrescantes', 19.50, 20, NULL, '2026-01-15'),
(46, 5, 'EAA Complete', 'Aminoácidos completos', 21.90, 18, NULL, '2026-01-15'),
(47, 5, 'Glutamina Powder', 'Recuperación muscular', 16.90, 22, NULL, '2026-01-15'),
(48, 5, 'Aminoácidos Líquidos', 'Rápida absorción', 17.90, 16, NULL, '2026-01-15'),
(49, 5, 'BCAA Hardcore', 'Fórmula avanzada', 20.90, 14, NULL, '2026-01-15'),
(50, 5, 'Amino Recovery', 'Recuperación post-entreno', 18.50, 19, NULL, '2026-01-15'),
(51, 4, 'Multivitamínico Diario', 'Vitaminas esenciales diarias', 14.90, 40, NULL, '2026-01-15'),
(52, 4, 'Vitamina D3', 'Refuerza huesos e inmunidad', 11.90, 35, NULL, '2026-01-15'),
(53, 4, 'Vitamina C 1000mg', 'Sistema inmunitario fuerte', 9.90, 50, NULL, '2026-01-15'),
(54, 4, 'Complejo B', 'Energía y metabolismo', 12.90, 30, NULL, '2026-01-15'),
(55, 4, 'Zinc + Magnesio', 'Recuperación muscular', 13.50, 28, NULL, '2026-01-15'),
(56, 4, 'Omega 3', 'Salud cardiovascular', 15.90, 26, NULL, '2026-01-15'),
(57, 4, 'Vitamina E', 'Antioxidante natural', 10.90, 32, NULL, '2026-01-15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto_variantes`
--

CREATE TABLE `producto_variantes` (
  `id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `peso_valor` decimal(10,2) NOT NULL,
  `peso_unidad` enum('g','kg') NOT NULL DEFAULT 'kg',
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `producto_variantes`
--

INSERT INTO `producto_variantes` (`id`, `producto_id`, `peso_valor`, `peso_unidad`, `precio`, `stock`) VALUES
(1, 4, 1.00, 'kg', 44.90, 15),
(2, 5, 1.00, 'kg', 29.95, 10),
(3, 6, 1.00, 'kg', 27.50, 12),
(4, 4, 2.50, 'kg', 98.78, 15),
(5, 5, 2.50, 'kg', 65.89, 10),
(6, 6, 2.50, 'kg', 60.50, 12),
(7, 4, 5.00, 'kg', 179.60, 15),
(8, 5, 5.00, 'kg', 119.80, 10),
(9, 6, 5.00, 'kg', 110.00, 12),
(10, 2, 250.00, 'g', 19.95, 15),
(11, 7, 250.00, 'g', 19.95, 25),
(12, 8, 250.00, 'g', 24.90, 18),
(13, 9, 250.00, 'g', 21.50, 14),
(14, 10, 250.00, 'g', 17.90, 10),
(15, 11, 250.00, 'g', 26.90, 16),
(16, 12, 250.00, 'g', 24.50, 12),
(17, 13, 250.00, 'g', 28.00, 9),
(18, 14, 250.00, 'g', 19.99, 20),
(19, 19, 250.00, 'g', 18.95, 20),
(20, 20, 250.00, 'g', 22.90, 14),
(21, 21, 250.00, 'g', 16.50, 18),
(22, 22, 250.00, 'g', 15.90, 10),
(25, 2, 500.00, 'g', 35.91, 15),
(26, 7, 500.00, 'g', 35.91, 25),
(27, 8, 500.00, 'g', 44.82, 18),
(28, 9, 500.00, 'g', 38.70, 14),
(29, 10, 500.00, 'g', 32.22, 10),
(30, 11, 500.00, 'g', 48.42, 16),
(31, 12, 500.00, 'g', 44.10, 12),
(32, 13, 500.00, 'g', 50.40, 9),
(33, 14, 500.00, 'g', 35.98, 20),
(34, 19, 500.00, 'g', 34.11, 20),
(35, 20, 500.00, 'g', 41.22, 14),
(36, 21, 500.00, 'g', 29.70, 18),
(37, 22, 500.00, 'g', 28.62, 10),
(40, 2, 1.00, 'kg', 63.84, 15),
(41, 7, 1.00, 'kg', 63.84, 25),
(42, 8, 1.00, 'kg', 79.68, 18),
(43, 9, 1.00, 'kg', 68.80, 14),
(44, 10, 1.00, 'kg', 57.28, 10),
(45, 11, 1.00, 'kg', 86.08, 16),
(46, 12, 1.00, 'kg', 78.40, 12),
(47, 13, 1.00, 'kg', 89.60, 9),
(48, 14, 1.00, 'kg', 63.97, 20),
(49, 19, 1.00, 'kg', 60.64, 20),
(50, 20, 1.00, 'kg', 73.28, 14),
(51, 21, 1.00, 'kg', 52.80, 18),
(52, 22, 1.00, 'kg', 50.88, 10),
(55, 15, 100.00, 'g', 14.95, 30),
(56, 16, 100.00, 'g', 9.90, 40),
(57, 17, 100.00, 'g', 11.50, 22),
(58, 18, 100.00, 'g', 13.90, 25),
(62, 15, 250.00, 'g', 31.39, 30),
(63, 16, 250.00, 'g', 20.79, 40),
(64, 17, 250.00, 'g', 24.15, 22),
(65, 18, 250.00, 'g', 29.19, 25),
(66, 23, 1.00, 'kg', 39.90, 20),
(67, 24, 1.00, 'kg', 44.90, 20),
(68, 25, 1.00, 'kg', 34.50, 20),
(69, 26, 1.00, 'kg', 36.90, 20),
(70, 27, 1.00, 'kg', 32.90, 20),
(71, 28, 1.00, 'kg', 31.90, 20),
(72, 29, 1.00, 'kg', 30.90, 20),
(73, 23, 2.50, 'kg', 79.80, 15),
(74, 24, 2.50, 'kg', 89.80, 15),
(75, 25, 2.50, 'kg', 69.00, 15),
(76, 26, 2.50, 'kg', 73.80, 15),
(77, 27, 2.50, 'kg', 65.80, 15),
(78, 28, 2.50, 'kg', 63.80, 15),
(79, 29, 2.50, 'kg', 61.80, 15),
(80, 23, 5.00, 'kg', 159.60, 10),
(81, 24, 5.00, 'kg', 179.60, 10),
(82, 25, 5.00, 'kg', 138.00, 10),
(83, 26, 5.00, 'kg', 147.60, 10),
(84, 27, 5.00, 'kg', 131.60, 10),
(85, 28, 5.00, 'kg', 127.60, 10),
(86, 29, 5.00, 'kg', 123.60, 10),
(87, 30, 250.00, 'g', 19.90, 25),
(88, 31, 250.00, 'g', 24.90, 25),
(89, 32, 250.00, 'g', 21.50, 25),
(90, 33, 250.00, 'g', 17.90, 25),
(91, 34, 250.00, 'g', 22.90, 25),
(92, 35, 250.00, 'g', 20.90, 25),
(93, 36, 250.00, 'g', 23.50, 25),
(94, 37, 250.00, 'g', 29.90, 25),
(95, 38, 250.00, 'g', 27.90, 25),
(96, 39, 250.00, 'g', 32.90, 25),
(97, 40, 250.00, 'g', 26.90, 25),
(98, 41, 250.00, 'g', 25.90, 25),
(99, 42, 250.00, 'g', 30.50, 25),
(100, 43, 250.00, 'g', 28.90, 25),
(101, 44, 250.00, 'g', 18.90, 25),
(102, 45, 250.00, 'g', 19.50, 25),
(103, 46, 250.00, 'g', 21.90, 25),
(104, 47, 250.00, 'g', 16.90, 25),
(105, 48, 250.00, 'g', 17.90, 25),
(106, 49, 250.00, 'g', 20.90, 25),
(107, 50, 250.00, 'g', 18.50, 25),
(118, 30, 500.00, 'g', 35.82, 20),
(119, 31, 500.00, 'g', 44.82, 20),
(120, 32, 500.00, 'g', 38.70, 20),
(121, 33, 500.00, 'g', 32.22, 20),
(122, 34, 500.00, 'g', 41.22, 20),
(123, 35, 500.00, 'g', 37.62, 20),
(124, 36, 500.00, 'g', 42.30, 20),
(125, 37, 500.00, 'g', 53.82, 20),
(126, 38, 500.00, 'g', 50.22, 20),
(127, 39, 500.00, 'g', 59.22, 20),
(128, 40, 500.00, 'g', 48.42, 20),
(129, 41, 500.00, 'g', 46.62, 20),
(130, 42, 500.00, 'g', 54.90, 20),
(131, 43, 500.00, 'g', 52.02, 20),
(132, 44, 500.00, 'g', 34.02, 20),
(133, 45, 500.00, 'g', 35.10, 20),
(134, 46, 500.00, 'g', 39.42, 20),
(135, 47, 500.00, 'g', 30.42, 20),
(136, 48, 500.00, 'g', 32.22, 20),
(137, 49, 500.00, 'g', 37.62, 20),
(138, 50, 500.00, 'g', 33.30, 20),
(149, 2, 1000.00, 'g', 63.84, 12),
(150, 7, 1000.00, 'g', 63.84, 12),
(151, 8, 1000.00, 'g', 79.68, 12),
(152, 9, 1000.00, 'g', 68.80, 12),
(153, 10, 1000.00, 'g', 57.28, 12),
(154, 11, 1000.00, 'g', 86.08, 12),
(155, 12, 1000.00, 'g', 78.40, 12),
(156, 13, 1000.00, 'g', 89.60, 12),
(157, 14, 1000.00, 'g', 63.97, 12),
(158, 19, 1000.00, 'g', 60.64, 12),
(159, 20, 1000.00, 'g', 73.28, 12),
(160, 21, 1000.00, 'g', 52.80, 12),
(161, 22, 1000.00, 'g', 50.88, 12),
(162, 30, 1000.00, 'g', 63.68, 12),
(163, 31, 1000.00, 'g', 79.68, 12),
(164, 32, 1000.00, 'g', 68.80, 12),
(165, 33, 1000.00, 'g', 57.28, 12),
(166, 34, 1000.00, 'g', 73.28, 12),
(167, 35, 1000.00, 'g', 66.88, 12),
(168, 36, 1000.00, 'g', 75.20, 12),
(169, 37, 1000.00, 'g', 95.68, 12),
(170, 38, 1000.00, 'g', 89.28, 12),
(171, 39, 1000.00, 'g', 105.28, 12),
(172, 40, 1000.00, 'g', 86.08, 12),
(173, 41, 1000.00, 'g', 82.88, 12),
(174, 42, 1000.00, 'g', 97.60, 12),
(175, 43, 1000.00, 'g', 92.48, 12),
(176, 44, 1000.00, 'g', 60.48, 12),
(177, 45, 1000.00, 'g', 62.40, 12),
(178, 46, 1000.00, 'g', 70.08, 12),
(179, 47, 1000.00, 'g', 54.08, 12),
(180, 48, 1000.00, 'g', 57.28, 12),
(181, 49, 1000.00, 'g', 66.88, 12),
(182, 50, 1000.00, 'g', 59.20, 12),
(212, 51, 100.00, 'g', 14.90, 30),
(213, 52, 100.00, 'g', 11.90, 30),
(214, 53, 100.00, 'g', 9.90, 30),
(215, 54, 100.00, 'g', 12.90, 30),
(216, 55, 100.00, 'g', 13.50, 30),
(217, 56, 100.00, 'g', 15.90, 30),
(218, 57, 100.00, 'g', 10.90, 30),
(219, 51, 250.00, 'g', 29.80, 20),
(220, 52, 250.00, 'g', 23.80, 20),
(221, 53, 250.00, 'g', 19.80, 20),
(222, 54, 250.00, 'g', 25.80, 20),
(223, 55, 250.00, 'g', 27.00, 20),
(224, 56, 250.00, 'g', 31.80, 20),
(225, 57, 250.00, 'g', 21.80, 20);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(255) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellidos` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` varchar(20) DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellidos`, `email`, `password`, `rol`, `imagen`) VALUES
(1, 'Admin', 'Admin', 'admin@admin.com', 'contraseña', 'admin', NULL),
(2, 'Sergio', 'KARMA013', 'karmastudios013@gmail.com', '$2y$10$HyRs1VNCxhqhiA4VvVoS5O4titeLWgKS.w5vS6YCz.5btNn8bB4z6', 'user', NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `lineas_pedidos`
--
ALTER TABLE `lineas_pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_linea_pedido` (`pedido_id`),
  ADD KEY `fk_linea_producto` (`variante_id`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pedido_usuario` (`usuario_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_producto_categoria` (`categoria_id`);

--
-- Indices de la tabla `producto_variantes`
--
ALTER TABLE `producto_variantes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_variante_producto` (`producto_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `lineas_pedidos`
--
ALTER TABLE `lineas_pedidos`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT de la tabla `producto_variantes`
--
ALTER TABLE `producto_variantes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=226;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `lineas_pedidos`
--
ALTER TABLE `lineas_pedidos`
  ADD CONSTRAINT `fk_linea_pedido` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`),
  ADD CONSTRAINT `fk_linea_variante` FOREIGN KEY (`variante_id`) REFERENCES `producto_variantes` (`id`);

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `fk_pedido_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_producto_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`);

--
-- Filtros para la tabla `producto_variantes`
--
ALTER TABLE `producto_variantes`
  ADD CONSTRAINT `fk_variante_producto` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
