-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 26-10-2025 a las 19:14:03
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
-- Base de datos: `bdalertaya`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alrt_admin`
--

CREATE TABLE `alrt_admin` (
  `admin_id` char(10) NOT NULL,
  `admin_nomb` varchar(100) NOT NULL,
  `admin_correo` varchar(100) NOT NULL,
  `admin_contrasenia` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Disparadores `alrt_admin`
--
DELIMITER $$
CREATE TRIGGER `trg_alrt_admin_before_insert` BEFORE INSERT ON `alrt_admin` FOR EACH ROW BEGIN
  DECLARE next_num INT;
  SELECT IFNULL(MAX(CAST(SUBSTRING(admin_id, 5) AS UNSIGNED)), 0) + 1
  INTO next_num
  FROM alrt_admin;
  SET NEW.admin_id = CONCAT('ADM-', LPAD(next_num, 3, '0'));
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alrt_detrep`
--

CREATE TABLE `alrt_detrep` (
  `detrep_id` char(10) NOT NULL,
  `rep_id` char(12) NOT NULL,
  `admin_id` char(10) DEFAULT NULL,
  `detrep_obs` varchar(1000) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Disparadores `alrt_detrep`
--
DELIMITER $$
CREATE TRIGGER `trg_alrt_detrep_before_insert` BEFORE INSERT ON `alrt_detrep` FOR EACH ROW BEGIN
  DECLARE next_num INT;
  SELECT IFNULL(MAX(CAST(SUBSTRING(detrep_id, 3) AS UNSIGNED)), 0) + 1
  INTO next_num
  FROM alrt_detrep;
  SET NEW.detrep_id = CONCAT('D-', LPAD(next_num, 7, '0'));
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alrt_rep`
--

CREATE TABLE `alrt_rep` (
  `rep_id` char(12) NOT NULL,
  `usu_id` char(12) NOT NULL,
  `ubi_id` char(10) NOT NULL,
  `rep_tip` varchar(50) NOT NULL,
  `rep_desc` varchar(1000) NOT NULL,
  `rep_img` varchar(255) DEFAULT NULL,
  `rep_fecing` datetime DEFAULT current_timestamp(),
  `rep_estado` char(1) DEFAULT 'P',
  `rep_prior` char(1) DEFAULT NULL,
  `rep_fecfin` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Disparadores `alrt_rep`
--
DELIMITER $$
CREATE TRIGGER `trg_alrt_rep_before_insert` BEFORE INSERT ON `alrt_rep` FOR EACH ROW BEGIN
  DECLARE next_num INT;
  SELECT IFNULL(MAX(CAST(SUBSTRING(rep_id, 3) AS UNSIGNED)), 0) + 1
  INTO next_num
  FROM alrt_rep;
  SET NEW.rep_id = CONCAT('R-', LPAD(next_num, 7, '0'));
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alrt_ubi`
--

CREATE TABLE `alrt_ubi` (
  `ubi_id` char(10) NOT NULL,
  `ubi_lat` decimal(10,7) NOT NULL,
  `ubi_lon` decimal(10,7) NOT NULL,
  `ubi_direc` varchar(255) NOT NULL,
  `ubi_distrito` varchar(100) NOT NULL,
  `ubi_ref` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Disparadores `alrt_ubi`
--
DELIMITER $$
CREATE TRIGGER `trg_alrt_ubi_before_insert` BEFORE INSERT ON `alrt_ubi` FOR EACH ROW BEGIN
  DECLARE next_num INT;
  SELECT IFNULL(MAX(CAST(SUBSTRING(ubi_id, 3) AS UNSIGNED)), 0) + 1
  INTO next_num
  FROM alrt_ubi;
  SET NEW.ubi_id = CONCAT('U-', LPAD(next_num, 7, '0'));
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alrt_usu`
--

CREATE TABLE `alrt_usu` (
  `usu_id` char(12) NOT NULL,
  `usu_dni` char(8) NOT NULL,
  `usu_nomb` varchar(100) NOT NULL,
  `usu_ape` varchar(100) NOT NULL,
  `usu_correo` varchar(100) NOT NULL,
  `usu_celu` varchar(15) DEFAULT NULL,
  `usu_contrasenia` varchar(255) NOT NULL,
  `usu_fecreg` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Disparadores `alrt_usu`
--
DELIMITER $$
CREATE TRIGGER `trg_alrt_usu_before_insert` BEFORE INSERT ON `alrt_usu` FOR EACH ROW BEGIN
  SET NEW.usu_id = CONCAT('CIU-', NEW.usu_dni);
END
$$
DELIMITER ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alrt_admin`
--
ALTER TABLE `alrt_admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `admin_correo` (`admin_correo`);

--
-- Indices de la tabla `alrt_detrep`
--
ALTER TABLE `alrt_detrep`
  ADD PRIMARY KEY (`detrep_id`),
  ADD KEY `rep_id` (`rep_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indices de la tabla `alrt_rep`
--
ALTER TABLE `alrt_rep`
  ADD PRIMARY KEY (`rep_id`),
  ADD KEY `usu_id` (`usu_id`),
  ADD KEY `ubi_id` (`ubi_id`);

--
-- Indices de la tabla `alrt_ubi`
--
ALTER TABLE `alrt_ubi`
  ADD PRIMARY KEY (`ubi_id`);

--
-- Indices de la tabla `alrt_usu`
--
ALTER TABLE `alrt_usu`
  ADD PRIMARY KEY (`usu_id`),
  ADD UNIQUE KEY `usu_dni` (`usu_dni`),
  ADD UNIQUE KEY `usu_correo` (`usu_correo`);

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `alrt_detrep`
--
ALTER TABLE `alrt_detrep`
  ADD CONSTRAINT `alrt_detrep_ibfk_1` FOREIGN KEY (`rep_id`) REFERENCES `alrt_rep` (`rep_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `alrt_detrep_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `alrt_admin` (`admin_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `alrt_rep`
--
ALTER TABLE `alrt_rep`
  ADD CONSTRAINT `alrt_rep_ibfk_1` FOREIGN KEY (`usu_id`) REFERENCES `alrt_usu` (`usu_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `alrt_rep_ibfk_2` FOREIGN KEY (`ubi_id`) REFERENCES `alrt_ubi` (`ubi_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
