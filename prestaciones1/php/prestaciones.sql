-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 18-08-2025 a las 17:56:51
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `prestaciones`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `operativo`
--

CREATE TABLE `operativo` (
  `id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `barrio` varchar(50) NOT NULL,
  `localidad` varchar(50) NOT NULL,
  `glucemia` int(10) NOT NULL,
  `mamografia` int(10) NOT NULL,
  `toma_presion` int(10) NOT NULL,
  `auh` int(10) NOT NULL,
  `v_antigripal` int(10) NOT NULL,
  `v_calendario` int(10) NOT NULL,
  `v_covid` int(10) NOT NULL,
  `pos_vih` int(10) NOT NULL,
  `pos_sifilis` int(10) NOT NULL,
  `antirrabica_perros` int(10) NOT NULL,
  `antirrabica_gatos` int(10) NOT NULL,
  `castracion` int(10) NOT NULL,
  `imp_colocados` int(10) NOT NULL,
  `imp_retirados` int(10) NOT NULL,
  `autonoma_vph` int(10) NOT NULL,
  `evacopa` int(10) NOT NULL,
  `dengue_manzanas` int(10) NOT NULL,
  `dengue_casas` int(10) NOT NULL,
  `dengue_personas` int(10) NOT NULL,
  `dengue_febriles` int(10) NOT NULL,
  `dengue_criaderos` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `operativo`
--

INSERT INTO `operativo` (`id`, `fecha`, `barrio`, `localidad`, `glucemia`, `mamografia`, `toma_presion`, `auh`, `v_antigripal`, `v_calendario`, `v_covid`, `pos_vih`, `pos_sifilis`, `antirrabica_perros`, `antirrabica_gatos`, `castracion`, `imp_colocados`, `imp_retirados`, `autonoma_vph`, `evacopa`, `dengue_manzanas`, `dengue_casas`, `dengue_personas`, `dengue_febriles`, `dengue_criaderos`) VALUES
(1, '2025-01-06', 'Plaza Catan', 'Gonzalez Catan', 152, 15, 84, 54, 12, 34, 7, 2, 11, 1, 2, 1, 18, 22, 51, 17, 6, 66, 180, 27, 11),
(2, '2025-01-07', 'Plaza San Justo', 'San Justo', 132, 31, 109, 72, 22, 19, 11, 1, 6, 3, 6, 2, 28, 31, 13, 11, 9, 90, 232, 51, 17),
(5, '2025-07-14', '', '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(6, '2025-07-16', '', '', 0, 1, 0, 0, 0, 0, 0, 2, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0),
(7, '2025-08-04', '', '', 0, 0, 1, 2, 1, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(8, '2025-08-04', '', 'San Justo', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0),
(9, '2025-08-04', 'esperanza', 'Virrey del Pino', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0),
(10, '2025-08-06', 'barrio esperanza', 'Virrey del Pino', 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `promotor`
--

CREATE TABLE `promotor` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `contrasena` varchar(50) NOT NULL,
  `dni` int(8) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `promotor`
--

INSERT INTO `promotor` (`id`, `usuario`, `contrasena`, `dni`, `nombre`, `apellido`) VALUES
(1, 'juli', 'julidiaz', 35754276, 'Julieta', 'Diaz');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `dni` int(8) NOT NULL,
  `fecha_nac` date NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` int(10) NOT NULL,
  `fecha` date NOT NULL,
  `barrio` varchar(50) NOT NULL,
  `localidad` varchar(50) NOT NULL,
  `operativo` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id`, `nombre`, `apellido`, `dni`, `fecha_nac`, `email`, `telefono`, `fecha`, `barrio`, `localidad`, `operativo`) VALUES
(20, 'luz', 'Acosta', 3967675, '2004-09-08', 'luzacosta@gmail.com', 1144545457, '0000-00-00', 'esperanza', '', 'imp_colocados'),
(21, 'Nicolas', 'Andrada', 27853935, '1972-11-16', 'nicolasandrada@gmail.com', 1162256374, '0000-00-00', 'Club 25 de mayo', '', 'castracion'),
(22, 'Lucas', 'Colque', 53252354, '2013-06-13', 'colquelucas@gmail.com', 1152584048, '2025-08-04', 'Plaza Catan', '', 'auh'),
(23, 'Victor', 'Acosta', 25533953, '2025-08-22', 'victoracosta@gmail.com', 1163531243, '2025-08-04', 'Plaza Catan', 'Virrey del Pino', 'v_antigripal'),
(24, 'Carlos ', 'Cuello', 25535125, '1974-03-23', 'carloscuello@gmail.com', 1163262563, '2025-08-04', 'Los ceibos', 'Gonzalez Catan', 'auh'),
(25, 'Francisco', 'Avalos', 47834234, '1987-10-15', 'franciscoavalos@gmail.com', 1152374532, '2025-08-04', 'Plaza Catan', 'Gonzalez Catan', 'toma_presion'),
(26, 'Federico', 'Acosta', 44745745, '2007-02-20', 'panchofederick@gmail.com', 1153232233, '2025-08-04', 'Plaza San Justo', 'San Justo', 'dengue_casas'),
(27, 'Viviana ', 'Brachna', 27353234, '1973-11-01', 'vivianabrachna@gmail.com', 1192429535, '2025-08-04', 'esperanza', 'Virrey del Pino', 'imp_retirados'),
(28, 'Ezequiel', 'Angulo', 47847356, '2007-04-23', 'zezequielangulo@gmail.com', 1135788753, '2025-08-06', 'Plaza Catan', 'Gonzalez Catan', ''),
(29, 'luz', 'acosta', 480009, '2025-09-08', 'AcostaLuzGamer@gmail.com', 1145876734, '2025-08-06', 'barrio esperanza', 'Virrey del Pino', 'mamografia');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vacunas`
--

CREATE TABLE `vacunas` (
  `id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `barrio` varchar(50) NOT NULL,
  `localidad` varchar(50) NOT NULL,
  `v_antigripal` int(1) NOT NULL,
  `v_calendario` int(1) NOT NULL,
  `v_covid` int(1) NOT NULL,
  `pv_adultos` int(1) NOT NULL,
  `f_amarilla` int(1) NOT NULL,
  `d_viral` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `vacunas`
--

INSERT INTO `vacunas` (`id`, `fecha`, `barrio`, `localidad`, `v_antigripal`, `v_calendario`, `v_covid`, `pv_adultos`, `f_amarilla`, `d_viral`) VALUES
(1, '2025-07-14', 'Plaza Catan', 'Gonzalez Catan', 53, 72, 14, 41, 51, 12);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `operativo`
--
ALTER TABLE `operativo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`),
  ADD KEY `fecha` (`fecha`,`barrio`,`localidad`),
  ADD KEY `fecha_2` (`fecha`,`barrio`,`localidad`),
  ADD KEY `fecha_3` (`fecha`,`barrio`,`localidad`);

--
-- Indices de la tabla `promotor`
--
ALTER TABLE `promotor`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `vacunas`
--
ALTER TABLE `vacunas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `operativo`
--
ALTER TABLE `operativo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `promotor`
--
ALTER TABLE `promotor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de la tabla `vacunas`
--
ALTER TABLE `vacunas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
