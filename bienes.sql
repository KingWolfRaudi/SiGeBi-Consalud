-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 30-03-2026 a las 23:33:04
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
-- Base de datos: `bienes`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignacion`
--

CREATE TABLE `asignacion` (
  `asignacion_id` int(11) NOT NULL,
  `bien_id` int(5) DEFAULT NULL,
  `ubicacion_id` int(2) DEFAULT NULL,
  `usuario_ci` int(9) DEFAULT NULL,
  `asignacion_fecha` datetime DEFAULT NULL,
  `asignacion_acta` varchar(255) NOT NULL,
  `oculto_id` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Disparadores `asignacion`
--
DELIMITER $$
CREATE TRIGGER `trg_asignar_bien` AFTER INSERT ON `asignacion` FOR EACH ROW UPDATE bien
     SET estado_id = 2
   WHERE bien_id = NEW.bien_id
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bien`
--

CREATE TABLE `bien` (
  `bien_id` int(9) NOT NULL,
  `bien_serial` varchar(50) NOT NULL,
  `bien_nombre` varchar(100) NOT NULL,
  `bien_serie` varchar(100) NOT NULL,
  `bien_descripcion` varchar(100) DEFAULT NULL,
  `usuario_ci` int(5) NOT NULL,
  `ubicacion_id` int(2) NOT NULL,
  `categoria_id` int(2) NOT NULL,
  `tipo_id` int(2) NOT NULL,
  `fecha_add` datetime NOT NULL,
  `marca_id` int(6) NOT NULL,
  `modelo_id` int(6) NOT NULL,
  `estado_id` int(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria`
--

CREATE TABLE `categoria` (
  `categoria_id` int(2) NOT NULL,
  `categoria_nombre` varchar(100) NOT NULL,
  `categoria_descripcion` varchar(100) DEFAULT NULL,
  `oculto_id` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `categoria`
--

INSERT INTO `categoria` (`categoria_id`, `categoria_nombre`, `categoria_descripcion`, `oculto_id`) VALUES
(1, 'Ninguno', 'Indefinido', 1),
(2, 'Tecnologico', 'Solo pueden ser verificado y administrados por la Dirección de Informatica', 1),
(3, 'Mobiliario', 'Solo pude ser trasladado por la Direccion de Servicios Generales', 1),
(4, 'Electrónico', 'Solo pude ser verificado y administrado por la direccion de servicios generales', 1),
(5, 'Utileria', 'Material de oficina', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `desincorporaciones`
--

CREATE TABLE `desincorporaciones` (
  `desincorporacion_id` int(11) UNSIGNED NOT NULL,
  `bien_id` int(5) DEFAULT NULL,
  `admin_ci` int(9) NOT NULL,
  `tecnico_ci` int(9) NOT NULL,
  `desincorporacion_fecha` datetime DEFAULT NULL,
  `desincorporacion_acta` varchar(50) DEFAULT NULL,
  `motivo` text DEFAULT NULL,
  `oculto_id` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Disparadores `desincorporaciones`
--
DELIMITER $$
CREATE TRIGGER `trg_desincorporar_bien` AFTER INSERT ON `desincorporaciones` FOR EACH ROW BEGIN UPDATE bien SET estado_id = 4 WHERE bien_id = NEW.bien_id; END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado`
--

CREATE TABLE `estado` (
  `estado_id` int(1) NOT NULL,
  `estado_nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `estado`
--

INSERT INTO `estado` (`estado_id`, `estado_nombre`) VALUES
(1, 'Disponible'),
(2, 'Asignado'),
(3, 'Mantenimiento'),
(4, 'Desincorporado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mantenimiento`
--

CREATE TABLE `mantenimiento` (
  `mantenimiento_id` int(5) NOT NULL,
  `bien_id` int(5) NOT NULL,
  `tecnico_ci` int(9) NOT NULL,
  `fecha_incio` timestamp NULL DEFAULT current_timestamp(),
  `fecha_fin` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Disparadores `mantenimiento`
--
DELIMITER $$
CREATE TRIGGER `trg_ingresar_mantenimiento` AFTER INSERT ON `mantenimiento` FOR EACH ROW BEGIN
  UPDATE bien
    SET estado_id = 3
  WHERE bien_id = NEW.bien_id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marca`
--

CREATE TABLE `marca` (
  `marca_id` int(6) NOT NULL,
  `marca_nombre` varchar(100) NOT NULL,
  `oculto_id` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `marca`
--

INSERT INTO `marca` (`marca_id`, `marca_nombre`, `oculto_id`) VALUES
(0, 'NO POSEE', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modelo`
--

CREATE TABLE `modelo` (
  `modelo_id` int(6) NOT NULL,
  `modelo_nombre` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `marca_id` int(6) DEFAULT NULL,
  `tipo_id` int(2) NOT NULL,
  `oculto_id` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `modelo`
--

INSERT INTO `modelo` (`modelo_id`, `modelo_nombre`, `marca_id`, `tipo_id`, `oculto_id`) VALUES
(0, 'NO POSEE', 0, 0, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimiento`
--

CREATE TABLE `movimiento` (
  `movimiento_id` int(11) NOT NULL,
  `supervisor_ci` int(9) NOT NULL,
  `bien_id` int(5) NOT NULL,
  `encargado_ci` int(9) NOT NULL,
  `usuario_ci` int(9) DEFAULT NULL,
  `ubicacion_id` int(2) NOT NULL DEFAULT 0,
  `movimiento_fecha` timestamp NULL DEFAULT NULL,
  `movimiento_acta` varchar(255) NOT NULL,
  `movimiento_descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Disparadores `movimiento`
--
DELIMITER $$
CREATE TRIGGER `trg_actualizar_ubicacion_movimiento` AFTER UPDATE ON `movimiento` FOR EACH ROW UPDATE bien SET ubicacion_id = NEW.ubicacion_id WHERE bien_id = NEW.bien_id
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `oculto`
--

CREATE TABLE `oculto` (
  `oculto_id` int(1) NOT NULL,
  `oculto_nombre` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `oculto`
--

INSERT INTO `oculto` (`oculto_id`, `oculto_nombre`) VALUES
(1, 'visible'),
(2, 'oculto');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `rol_id` int(1) NOT NULL,
  `rol_nombre` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`rol_id`, `rol_nombre`) VALUES
(0, '-'),
(1, 'Administrador'),
(2, 'Técnico Informático'),
(3, 'Técnico Serv. General'),
(4, 'Personal Bienes Nacionales'),
(5, 'Funcionario Comun');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `status`
--

CREATE TABLE `status` (
  `status_id` int(1) NOT NULL,
  `status_nombre` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status_descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `status`
--

INSERT INTO `status` (`status_id`, `status_nombre`, `status_descripcion`) VALUES
(1, 'Activo', 'El Funcionario se encuentra laborando actualmente'),
(2, 'Vacaciones', 'El Funcionario se encuentra de vacaciones actualmente'),
(3, 'Inactivo', 'El Funcionario dejó de prestar servicios a la institución');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo`
--

CREATE TABLE `tipo` (
  `tipo_id` int(2) NOT NULL,
  `tipo_nombre` text NOT NULL,
  `categoria_id` int(2) NOT NULL DEFAULT 1,
  `tipo_descripcion` varchar(255) NOT NULL,
  `oculto_id` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tipo`
--

INSERT INTO `tipo` (`tipo_id`, `tipo_nombre`, `categoria_id`, `tipo_descripcion`, `oculto_id`) VALUES
(0, 'N/P', 1, 'No posee un tipo asignado', 1),
(1, 'Teclado', 2, 'Teclado para computadora', 1),
(2, 'Monitor', 2, 'Monitor para computadora', 1),
(3, 'Mouse', 2, 'Mouse para computadora', 1),
(4, 'Microcomputador', 2, 'Computador de escritorio', 1),
(5, 'Switch', 2, 'Conmutador de redes', 1),
(6, 'Escritorio Modular', 3, 'Escritorio modular', 1),
(7, 'Sacapuntas', 5, 'Sacapuntas', 1),
(8, 'Cornetas', 2, 'Dispositivo reproductor de sonido', 1),
(9, 'Silla', 3, 'Silla', 1),
(10, 'Archivador de tres gavetas', 3, 'Almacenamiento', 1),
(11, 'Biblioteca', 3, 'Separador de espacio', 1),
(12, 'Telefono Fijo', 2, 'Telefono', 1),
(13, 'Reloj de Pared', 4, 'Reloj', 1),
(14, 'Cuadro', 3, 'Cuadro', 1),
(15, 'Perforadora', 5, 'Perforadora de papel', 1),
(16, 'Regulador de voltaje', 2, 'Regulador de corriente', 1),
(17, 'Engrapadora', 5, 'Engrapadora', 1),
(18, 'Porta Lapices', 5, 'Porta Lapices', 1),
(19, 'Encuadernadora', 5, 'Encuadernadora', 1),
(20, 'Destructora de papel', 5, 'Destructora de papel electrica', 1),
(21, 'Guillotina', 5, 'Guillotina', 1),
(22, 'Impresora', 2, 'Impresora', 1),
(23, 'Sofa', 3, 'Mueble', 1),
(24, 'Microondas', 4, 'Microondas', 1),
(25, 'Flipper', 3, 'Flipper', 1),
(26, 'Cartelera Acrilica', 5, 'Cartelera', 1),
(27, 'FotoCopiadora', 2, 'Fotocopiadora Laser', 1),
(28, 'Extintor de incendios', 5, 'Extintor', 1),
(29, 'SACAPUNTA', 1, '', 1),
(30, 'ARCHIVADOR', 1, '', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ubicacion`
--

CREATE TABLE `ubicacion` (
  `ubicacion_id` int(2) NOT NULL,
  `ubicacion_nombre` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `ubicacion_piso` int(2) NOT NULL,
  `ubicacion_descripcion` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `encargado_dependencia_ci` int(9) NOT NULL DEFAULT 0,
  `encargado_dependencia_cargo` text NOT NULL,
  `oculto_id` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `ubicacion`
--

INSERT INTO `ubicacion` (`ubicacion_id`, `ubicacion_nombre`, `ubicacion_piso`, `ubicacion_descripcion`, `encargado_dependencia_ci`, `encargado_dependencia_cargo`, `oculto_id`) VALUES
(0, 'Almacen', 5, 'Almacen de Bienes Nacionales de la JDJ', 0, '', 1),
(1, 'Informatica', 4, 'Departamento de Informatica de la JDJ', 0, '', 1),
(2, 'Servicios Generales', 5, 'Departamento de Servicios Generales de la JDJ', 0, '', 1),
(3, 'Presidencia CDJ', 10, 'Presidencia de la CDJ', 0, '', 1),
(6, 'Recursos Humanos', 9, 'Recursos Humanos de la JDJ', 0, '', 1),
(7, 'Planificacion y Presupuesto', 4, 'Unidad de Planificacion y Presupuesto', 0, '', 1),
(9, 'Administracion', 7, 'Administración de la JDJ', 0, 'Director (E) de Administracion', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `usuario_id` int(9) NOT NULL,
  `usuario_ci_nac` text NOT NULL DEFAULT 'V',
  `usuario_ci` int(9) NOT NULL,
  `usuario_user` text NOT NULL,
  `usuario_nombre` mediumtext NOT NULL,
  `usuario_apellido` mediumtext NOT NULL,
  `usuario_cargo` text NOT NULL,
  `usuario_clave` varchar(16) NOT NULL,
  `rol_id` int(1) NOT NULL,
  `departamento_id` int(2) NOT NULL,
  `status_id` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`usuario_id`, `usuario_ci_nac`, `usuario_ci`, `usuario_user`, `usuario_nombre`, `usuario_apellido`, `usuario_cargo`, `usuario_clave`, `rol_id`, `departamento_id`, `status_id`) VALUES
(0, 'V', 0, '-', '-', '-', 'Ninguno', '-', 0, 0, 3),
(1, 'V', 00, 'ADMIN', 'ADMIN', '-', 'ADMINISTRADOR SISTEMA', '4dm1n*.*515t3m4$', 1, 1, 1),
(2, 'V', 26374511, 'oorta', 'Oscar', 'Orta', 'Registro de Prueba', '123asd9*', 1, 1, 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asignacion`
--
ALTER TABLE `asignacion`
  ADD PRIMARY KEY (`asignacion_id`),
  ADD KEY `fk_bien_id` (`bien_id`) USING BTREE,
  ADD KEY `fk_ubicacion_id` (`ubicacion_id`) USING BTREE,
  ADD KEY `fk_usuario_asignado` (`usuario_ci`) USING BTREE,
  ADD KEY `asign_oculta` (`oculto_id`);

--
-- Indices de la tabla `bien`
--
ALTER TABLE `bien`
  ADD PRIMARY KEY (`bien_id`),
  ADD KEY `fk_estado_id` (`estado_id`) USING BTREE,
  ADD KEY `fk_categoria_id` (`categoria_id`) USING BTREE,
  ADD KEY `fk_marca_id` (`marca_id`) USING BTREE,
  ADD KEY `fk_modelo_id` (`modelo_id`) USING BTREE,
  ADD KEY `fk_ubicacion_id` (`ubicacion_id`) USING BTREE,
  ADD KEY `fk_usuario_id` (`usuario_ci`) USING BTREE,
  ADD KEY `fk_tipo_bien_id` (`tipo_id`);

--
-- Indices de la tabla `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`categoria_id`),
  ADD KEY `fk_ocultar_categoria` (`oculto_id`);

--
-- Indices de la tabla `desincorporaciones`
--
ALTER TABLE `desincorporaciones`
  ADD PRIMARY KEY (`desincorporacion_id`),
  ADD KEY `idx_bien_id` (`bien_id`) USING BTREE,
  ADD KEY `fk_tecnico_desincorporacion` (`tecnico_ci`) USING BTREE,
  ADD KEY `fk_encargado_desiscorporacion` (`admin_ci`) USING BTREE,
  ADD KEY `desicn_oculta` (`oculto_id`) USING BTREE;

--
-- Indices de la tabla `estado`
--
ALTER TABLE `estado`
  ADD PRIMARY KEY (`estado_id`);

--
-- Indices de la tabla `mantenimiento`
--
ALTER TABLE `mantenimiento`
  ADD PRIMARY KEY (`mantenimiento_id`),
  ADD KEY `bien_id` (`bien_id`),
  ADD KEY `tecnico_ci` (`tecnico_ci`) USING BTREE;

--
-- Indices de la tabla `marca`
--
ALTER TABLE `marca`
  ADD PRIMARY KEY (`marca_id`);

--
-- Indices de la tabla `modelo`
--
ALTER TABLE `modelo`
  ADD PRIMARY KEY (`modelo_id`),
  ADD KEY `idx_marca_id` (`marca_id`) USING BTREE,
  ADD KEY `fk_modelo_tipo` (`tipo_id`),
  ADD KEY `fk_modelo_oculto` (`oculto_id`);

--
-- Indices de la tabla `movimiento`
--
ALTER TABLE `movimiento`
  ADD PRIMARY KEY (`movimiento_id`),
  ADD KEY `fk_supervisor_id` (`supervisor_ci`),
  ADD KEY `fk_bien_id` (`bien_id`) USING BTREE,
  ADD KEY `fk_encargado_id` (`encargado_ci`) USING BTREE,
  ADD KEY `idx_usuario_id` (`usuario_ci`) USING BTREE,
  ADD KEY `fk_ubicacion_movimiento` (`ubicacion_id`);

--
-- Indices de la tabla `oculto`
--
ALTER TABLE `oculto`
  ADD PRIMARY KEY (`oculto_id`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`rol_id`);

--
-- Indices de la tabla `status`
--
ALTER TABLE `status`
  ADD PRIMARY KEY (`status_id`);

--
-- Indices de la tabla `tipo`
--
ALTER TABLE `tipo`
  ADD PRIMARY KEY (`tipo_id`),
  ADD UNIQUE KEY `nombre_unico` (`tipo_nombre`) USING HASH,
  ADD KEY `fk_categoria_tipo` (`categoria_id`) USING BTREE,
  ADD KEY `fk_ocultar_tipo` (`oculto_id`);

--
-- Indices de la tabla `ubicacion`
--
ALTER TABLE `ubicacion`
  ADD PRIMARY KEY (`ubicacion_id`),
  ADD KEY `fk_encargado_dependencia_ci` (`encargado_dependencia_ci`) USING BTREE;

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`usuario_id`),
  ADD UNIQUE KEY `cedula` (`usuario_ci`) USING BTREE,
  ADD KEY `idx_rol_id` (`rol_id`),
  ADD KEY `fk_status_id` (`status_id`) USING BTREE,
  ADD KEY `departamento_id` (`departamento_id`) USING BTREE,
  ADD KEY `nombre_usurario` (`usuario_user`(1024)) USING HASH;

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asignacion`
--
ALTER TABLE `asignacion`
  MODIFY `asignacion_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=223;

--
-- AUTO_INCREMENT de la tabla `bien`
--
ALTER TABLE `bien`
  MODIFY `bien_id` int(9) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT de la tabla `categoria`
--
ALTER TABLE `categoria`
  MODIFY `categoria_id` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `desincorporaciones`
--
ALTER TABLE `desincorporaciones`
  MODIFY `desincorporacion_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `estado`
--
ALTER TABLE `estado`
  MODIFY `estado_id` int(1) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `mantenimiento`
--
ALTER TABLE `mantenimiento`
  MODIFY `mantenimiento_id` int(5) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `marca`
--
ALTER TABLE `marca`
  MODIFY `marca_id` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `modelo`
--
ALTER TABLE `modelo`
  MODIFY `modelo_id` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de la tabla `movimiento`
--
ALTER TABLE `movimiento`
  MODIFY `movimiento_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `oculto`
--
ALTER TABLE `oculto`
  MODIFY `oculto_id` int(1) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `rol_id` int(1) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `status`
--
ALTER TABLE `status`
  MODIFY `status_id` int(1) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tipo`
--
ALTER TABLE `tipo`
  MODIFY `tipo_id` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT de la tabla `ubicacion`
--
ALTER TABLE `ubicacion`
  MODIFY `ubicacion_id` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `usuario_id` int(9) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `asignacion`
--
ALTER TABLE `asignacion`
  ADD CONSTRAINT `asignacion_ibfk_1` FOREIGN KEY (`oculto_id`) REFERENCES `oculto` (`oculto_id`),
  ADD CONSTRAINT `fk_asignacion_bien` FOREIGN KEY (`bien_id`) REFERENCES `bien` (`bien_id`),
  ADD CONSTRAINT `fk_asignacion_ubicacion` FOREIGN KEY (`ubicacion_id`) REFERENCES `ubicacion` (`ubicacion_id`),
  ADD CONSTRAINT `fk_usuario_id` FOREIGN KEY (`usuario_ci`) REFERENCES `usuario` (`usuario_ci`);

--
-- Filtros para la tabla `bien`
--
ALTER TABLE `bien`
  ADD CONSTRAINT `fk_categoria_bien` FOREIGN KEY (`categoria_id`) REFERENCES `categoria` (`categoria_id`),
  ADD CONSTRAINT `fk_estado_bien` FOREIGN KEY (`estado_id`) REFERENCES `estado` (`estado_id`),
  ADD CONSTRAINT `fk_marca_bien` FOREIGN KEY (`marca_id`) REFERENCES `marca` (`marca_id`),
  ADD CONSTRAINT `fk_modelo_bien` FOREIGN KEY (`modelo_id`) REFERENCES `modelo` (`modelo_id`),
  ADD CONSTRAINT `fk_tipo_bien_id` FOREIGN KEY (`tipo_id`) REFERENCES `tipo` (`tipo_id`),
  ADD CONSTRAINT `fk_ubicacion_id` FOREIGN KEY (`ubicacion_id`) REFERENCES `ubicacion` (`ubicacion_id`),
  ADD CONSTRAINT `fk_usuario_asignado` FOREIGN KEY (`usuario_ci`) REFERENCES `usuario` (`usuario_ci`);

--
-- Filtros para la tabla `categoria`
--
ALTER TABLE `categoria`
  ADD CONSTRAINT `fk_ocultar_categoria` FOREIGN KEY (`oculto_id`) REFERENCES `oculto` (`oculto_id`);

--
-- Filtros para la tabla `desincorporaciones`
--
ALTER TABLE `desincorporaciones`
  ADD CONSTRAINT `fk_bien_id` FOREIGN KEY (`bien_id`) REFERENCES `bien` (`bien_id`),
  ADD CONSTRAINT `fk_desinc_oculta` FOREIGN KEY (`oculto_id`) REFERENCES `oculto` (`oculto_id`),
  ADD CONSTRAINT `fk_encargado_desiscorporacion` FOREIGN KEY (`admin_ci`) REFERENCES `usuario` (`usuario_ci`),
  ADD CONSTRAINT `fk_tecnico_desincorporacion` FOREIGN KEY (`tecnico_ci`) REFERENCES `usuario` (`usuario_ci`);

--
-- Filtros para la tabla `mantenimiento`
--
ALTER TABLE `mantenimiento`
  ADD CONSTRAINT `mantenimiento_ibfk_1` FOREIGN KEY (`bien_id`) REFERENCES `bien` (`bien_id`),
  ADD CONSTRAINT `mantenimiento_ibfk_2` FOREIGN KEY (`tecnico_ci`) REFERENCES `usuario` (`usuario_ci`);

--
-- Filtros para la tabla `modelo`
--
ALTER TABLE `modelo`
  ADD CONSTRAINT `fk_modelo_eliminado` FOREIGN KEY (`oculto_id`) REFERENCES `oculto` (`oculto_id`),
  ADD CONSTRAINT `fk_modelo_tipo` FOREIGN KEY (`tipo_id`) REFERENCES `tipo` (`tipo_id`),
  ADD CONSTRAINT `lf_marca_bien` FOREIGN KEY (`marca_id`) REFERENCES `marca` (`marca_id`);

--
-- Filtros para la tabla `movimiento`
--
ALTER TABLE `movimiento`
  ADD CONSTRAINT `fk_bien_traladado` FOREIGN KEY (`bien_id`) REFERENCES `bien` (`bien_id`),
  ADD CONSTRAINT `fk_encargado_movimiento` FOREIGN KEY (`encargado_ci`) REFERENCES `usuario` (`usuario_ci`),
  ADD CONSTRAINT `fk_supervisor_movimiento` FOREIGN KEY (`supervisor_ci`) REFERENCES `usuario` (`usuario_ci`),
  ADD CONSTRAINT `fk_ubicacion_movimiento` FOREIGN KEY (`ubicacion_id`) REFERENCES `ubicacion` (`ubicacion_id`),
  ADD CONSTRAINT `fk_usuario_movimiento` FOREIGN KEY (`usuario_ci`) REFERENCES `usuario` (`usuario_ci`);

--
-- Filtros para la tabla `tipo`
--
ALTER TABLE `tipo`
  ADD CONSTRAINT `fk_categoria_tipo` FOREIGN KEY (`categoria_id`) REFERENCES `categoria` (`categoria_id`),
  ADD CONSTRAINT `fk_ocultar_tipo` FOREIGN KEY (`oculto_id`) REFERENCES `oculto` (`oculto_id`);

--
-- Filtros para la tabla `ubicacion`
--
ALTER TABLE `ubicacion`
  ADD CONSTRAINT `encargado_dependencia_ci` FOREIGN KEY (`encargado_dependencia_ci`) REFERENCES `usuario` (`usuario_ci`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
