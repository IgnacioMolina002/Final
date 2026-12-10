-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-12-2026 a las 03:55:45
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
-- Base de datos: `tuauto.com`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE DATABASE IF NOT EXISTS `tuauto.com` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `tuauto.com`;

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre`) VALUES
(6, 'Clásico'),
(5, 'Coupé'),
(2, 'Hatchback'),
(4, 'Pick-up'),
(3, 'Sedán'),
(1, 'SUV'),
(7, 'Utilitario');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id_cita` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha_cita` date NOT NULL,
  `horario` varchar(20) NOT NULL,
  `observaciones` text DEFAULT NULL,
  `total_estimado` decimal(12,2) NOT NULL,
  `estado` enum('Pendiente','Confirmada','Realizada','Cancelada') NOT NULL DEFAULT 'Pendiente',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id_cita`, `id_usuario`, `fecha_cita`, `horario`, `observaciones`, `total_estimado`, `estado`, `fecha_creacion`) VALUES
(1, 3, '2026-12-11', '14:00', '', 87980000.00, 'Confirmada', '2026-12-10 02:45:18'),
(2, 1, '2026-12-22', '11:30', '', 28259000.00, 'Cancelada', '2026-12-10 02:46:37'),
(3, 3, '2026-12-24', '17:00', '', 28259000.00, 'Pendiente', '2026-12-10 02:47:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consultas`
--

CREATE TABLE `consultas` (
  `id_consulta` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `motivo` enum('Reactivacion de cuenta','Error en la pagina','Otro') NOT NULL,
  `mensaje` text NOT NULL,
  `fecha_envio` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `consultas`
--

INSERT INTO `consultas` (`id_consulta`, `id_usuario`, `email`, `motivo`, `mensaje`, `fecha_envio`) VALUES
(1, 2, 'federicoperez@gmail.com', 'Reactivacion de cuenta', 'No puedo ingresar, mi cuenta esta bloqueada y necesito reactivarla', '2026-12-10 02:48:40');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_cita`
--

CREATE TABLE `detalle_cita` (
  `id_detalle` int(11) NOT NULL,
  `id_cita` int(11) NOT NULL,
  `id_vehiculo` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 1,
  `precio_unitario` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_cita`
--

INSERT INTO `detalle_cita` (`id_detalle`, `id_cita`, `id_vehiculo`, `cantidad`, `precio_unitario`) VALUES
(1, 1, 2, 1, 63000000.00),
(2, 1, 4, 1, 24980000.00),
(3, 2, 5, 1, 28259000.00),
(4, 3, 5, 1, 28259000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(10) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `pass` varchar(100) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `admin` tinyint(1) NOT NULL DEFAULT 0,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `email`, `telefono`, `pass`, `fecha_registro`, `admin`, `activo`) VALUES
(1, 'Administrador', 'administrador@gmail.com', '1111111111', '$2y$10$XMkEyfWzGGzm0nt1TBLNn.nh4T32vf1MSGMok9JINRKYjGKwQllJC', '2026-12-10 02:15:10', 1, 1),
(2, 'Federico Perez', 'federicoperez@gmail.com', '1154789563', '$2y$10$edC3cEdR9s2ZRMpbcclye.6xMErntyfsK2wXlPYYF1xMlhwDnBxVi', '2026-12-10 02:15:45', 0, 0),
(3, 'Ignacio Molina', 'ignaciomolina@gmail.com', '1123578451', '$2y$10$R9HOMCSn/3C.7niKwyLvVeBJQN9z60KHFPK.WRGKdgoIBZNMaLVVa', '2026-12-10 02:08:26', 0, 1),
(4, 'Joaquin Galvan', 'joaquingalvan@gmail.com', '1146212348', '$2y$10$CrPqi.gARxBQOxJYKfMNnudxqSYX9vIUUfknIdO9ehTt5f4HrrCky', '2026-12-10 02:15:50', 1, 1),
(5, 'Gabriel Lopez', 'gabriellopez@gmail.com', '1147896745', '$2y$10$sBwujtifOkLqDnc3RGW0meysTPaKyJAc.Z.GF/05HsYXJdlTzFMSi', '2026-12-10 02:09:44', 0, 1),
(6, 'Agustina Rodriguez', 'agustinarodriguez@gmail.com', '1139816790', '$2y$10$OQH/t0mMoPf2g1BNsC9Au.QABdiej62EuK1ov5IsLJ83jgYHStkeW', '2026-12-10 02:10:32', 0, 1),
(7, 'Carla Ponce', 'carlaponce@gmail.com', '1120236189', '$2y$10$oEwRxhjci.gN5WESkZRTzuQ0XE75d45Ms520Zozs78ud5.6DO5G2y', '2026-12-10 02:11:08', 0, 1),
(8, 'Felipe Arroyo', 'felipearroyo@gmail.com', '1130605984', '$2y$10$k9agH7Jml9RhHsreufJMeenmbyQSRCSLU3ikAttdxJ.D7BVtneNqK', '2026-12-10 02:11:48', 0, 1),
(9, 'Susana Lammens', 'susanalammens@gmail.com', '1140976053', '$2y$10$TavrIvPNoXXPL.Hb.EBrHe/4OwKlWF3CRBAufn/iXYZ6yN8.lyCXm', '2026-12-10 02:12:28', 0, 1),
(10, 'Patricio Godoy', 'patriciogodoy@gmail.com', '1191863215', '$2y$10$C3FMEPoNX.GJt/cSUkg8RurBEhgt7DO2p2mCuWjGY2mFkukHRYhEO', '2026-12-10 02:14:17', 0, 1),
(11, 'Paola Vazquez', 'paolavazquez@gmail.com', '1197852631', '$2y$10$B2eWn8YukW44zbDbr1LJjeV6CUJveaOPOuu9d9yDz45Y48sW.cSmm', '2026-12-10 02:14:50', 0, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vehiculos`
--

CREATE TABLE `vehiculos` (
  `id_vehiculo` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `marca` varchar(80) NOT NULL,
  `modelo` varchar(100) NOT NULL,
  `anio` int(11) NOT NULL,
  `precio` decimal(12,2) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 1,
  `imagen` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_alta` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `vehiculos`
--

INSERT INTO `vehiculos` (`id_vehiculo`, `id_categoria`, `marca`, `modelo`, `anio`, `precio`, `descripcion`, `stock`, `imagen`, `activo`, `fecha_alta`) VALUES
(1, 4, 'Volkswagen', 'Amarok V6 Highline 4X4 At', 2024, 63520000.00, 'Con 67.000 km recorridos, esta Amarok reúne la configuración Highline, la respuesta del V6 y la versatilidad de una pick-up 4x4 para quienes valoran potencia, espacio y equipamiento en un mismo vehículo.', 1, 'Amarok.jpg', 1, '2026-12-10 02:20:35'),
(2, 3, 'Volkswagen', 'Volkswagen Vento 2.0 Gli Dsg', 2026, 63000000.00, 'El Volkswagen Vento GLI es el sedán deportivo de referencia de la marca.  Combina un desempeño de altas prestaciones con el confort de un vehículo de uso diario, destacándose por su excelente comportamiento dinámico, habitabilidad premium y un paquete tecnológico de vanguardia.', 0, 'Vento.jpg', 1, '2026-12-10 02:25:45'),
(3, 1, 'Volkswagen', 'Nivus 1.0 Tsi 170 Mt', 2023, 26500000.00, 'Moderna, confortable y con gran presencia.\r\nExcelente combinación de potencia, tecnología y confort de marcha.\r\nIdeal para uso urbano y ruta, con un diseño moderno y atractivo', 1, 'Nivus.jpg', 1, '2026-12-10 02:28:46'),
(4, 7, 'Fiat', 'Fiorino 1.3 Endurance 8V', 2026, 24980000.00, 'Fiat Fiorino 1.3 Endurance 0km 2026 CADENERA.', 0, 'Fiorino.jpg', 1, '2026-12-10 02:34:09'),
(5, 2, 'Peugeot', '208 1.6 Allure', 2024, 28259000.00, 'EQUIPAMIENTO AGREGADO\r\n\r\n* Pantalla multimedia con Apple CarPlay inalámbrico.\r\n* Cámara de marcha atrás.\r\n* Iluminación Cree LED en luces altas, bajas y auxiliares.\r\n* Pedalera de aluminio correspondiente a la versión Feline.\r\n* Volante revestido en cuero.\r\n* Llantas diamantadas.', 0, '208.jpg', 1, '2026-12-10 02:38:36'),
(6, 5, 'BMW', 'M140i', 2017, 72000000.00, 'Cuenta con los siguientes agregados:\r\n- Espejos de carbono.\r\n- Alerón de carbono.\r\n- Antena de carbono\r\n- Difusor trasero maxton Design.\r\n- Zócalos maxton Design\r\n- Levas magnéticas de carbono.\r\n- Separadores en ruedas traseras.\r\n- Escape completo + downpipe.\r\n- Reprogramación BM3.\r\n- Admisión BMS.', 1, 'BMW.jpg', 1, '2026-12-10 02:43:29');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id_cita`),
  ADD KEY `fk_citas_usuario` (`id_usuario`);

--
-- Indices de la tabla `consultas`
--
ALTER TABLE `consultas`
  ADD PRIMARY KEY (`id_consulta`),
  ADD KEY `fk_consultas_usuario` (`id_usuario`);

--
-- Indices de la tabla `detalle_cita`
--
ALTER TABLE `detalle_cita`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_detalle_cita` (`id_cita`),
  ADD KEY `fk_detalle_vehiculo` (`id_vehiculo`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  ADD PRIMARY KEY (`id_vehiculo`),
  ADD KEY `fk_vehiculos_categoria` (`id_categoria`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id_cita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `consultas`
--
ALTER TABLE `consultas`
  MODIFY `id_consulta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `detalle_cita`
--
ALTER TABLE `detalle_cita`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  MODIFY `id_vehiculo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `fk_citas_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `consultas`
--
ALTER TABLE `consultas`
  ADD CONSTRAINT `fk_consultas_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `detalle_cita`
--
ALTER TABLE `detalle_cita`
  ADD CONSTRAINT `fk_detalle_cita` FOREIGN KEY (`id_cita`) REFERENCES `citas` (`id_cita`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_detalle_vehiculo` FOREIGN KEY (`id_vehiculo`) REFERENCES `vehiculos` (`id_vehiculo`);

--
-- Filtros para la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  ADD CONSTRAINT `fk_vehiculos_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
