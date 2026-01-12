-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 24-09-2025 a las 20:33:13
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
-- Base de datos: `barber`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `barberos`
--

CREATE TABLE `barberos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `especialidad` varchar(100) DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `sueldo` decimal(10,2) DEFAULT 0.00,
  `motivo_estado` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `barberos`
--

INSERT INTO `barberos` (`id`, `nombre`, `especialidad`, `estado`, `sueldo`, `motivo_estado`) VALUES
(1, 'Luis', 'Fade y corte clásico', 1, 0.00, ''),
(2, 'Marcos', 'Diseños y barba', 1, 0.00, ''),
(3, 'Sofi', 'Corte clásico y afeitado premium', 1, 0.00, ''),
(4, 'kevin', NULL, 1, 0.00, ''),
(6, 'alejo', 'si', 1, 34234234.01, '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comentarios`
--

CREATE TABLE `comentarios` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `comentario` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `comentarios`
--

INSERT INTO `comentarios` (`id`, `usuario_id`, `comentario`) VALUES
(1, 2, 'Recomendado 10/10'),
(2, 2, 'Cortan muy bien!!!'),
(3, 2, 'Exelente'),
(4, 2, 'Increible el barbero marcos!!!!'),
(5, 2, 'Servicio perfecto'),
(6, 2, 'Hola, puedo caer asi al baile?');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_venta`
--

CREATE TABLE `detalle_venta` (
  `id` int(11) NOT NULL,
  `venta_id` int(11) DEFAULT NULL,
  `producto_id` int(11) DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `precio_unitario` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_venta`
--

INSERT INTO `detalle_venta` (`id`, `venta_id`, `producto_id`, `cantidad`, `precio_unitario`) VALUES
(1, 1, 2, 1, 2200.00),
(2, 2, 1, 1, 1500.00),
(3, 3, 2, 1, 2200.00),
(4, 4, 1, 1, 1500.00),
(5, 5, 3, 1, 1800.00),
(6, 6, 2, 1, 2200.00),
(7, 7, 2, 2, 2200.00),
(8, 8, 2, 1, 2200.00),
(9, 8, 1, 1, 1500.00),
(10, 9, 2, 1, 2200.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `metodos_pago`
--

CREATE TABLE `metodos_pago` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `metodos_pago`
--

INSERT INTO `metodos_pago` (`id`, `nombre`) VALUES
(1, 'Efectivo'),
(2, 'Mercado Pagopo'),
(3, 'Débito'),
(4, 'Crédito');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nosotros`
--

CREATE TABLE `nosotros` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `bio` text NOT NULL,
  `imagen` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `nosotros`
--

INSERT INTO `nosotros` (`id`, `nombre`, `bio`, `imagen`) VALUES
(1, 'KELSEY', 'Owner, Color and Blonding Specialist, Invisible Bead Extensions® Master Technician', 'kelsey.jpg'),
(2, 'KEVIN', 'Owner, Color & Blonding Specialist, Invisible Bead Extensions® Elite Artist, Salon Educator', 'kevin.jpg'),
(3, 'JENNA', 'Lived in Color Specialist, Newly Certified IBE Artist, Level 1 Stylist', 'jenna.jpg'),
(4, 'ALEX', 'Color & Blonding Specialist, Invisible Bead Extensions® Stylist, Newly Certified IBE Artist, Level 1 Stylist', 'alex.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `opiniones`
--

CREATE TABLE `opiniones` (
  `id` int(11) NOT NULL,
  `barbero_id` int(11) NOT NULL,
  `cliente` varchar(255) NOT NULL,
  `comentario` text DEFAULT NULL,
  `calificacion` tinyint(4) NOT NULL,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text NOT NULL,
  `detalles` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `imagen` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `detalles`, `precio`, `imagen`) VALUES
(1, 'Cera para Cabello', 'Fijación fuerte y acabado natural. Ideal para estilos modernos y clásicos. No deja residuos y se elimina fácilmente con agua.', 'Modo de uso: Aplicar una pequeña cantidad sobre el cabello seco o húmedo y peinar a gusto. Ingredientes: Cera de abejas, aceites naturales, fragancia. Recomendado para: Todo tipo de cabello.', 1500.00, 'cera.jpg\r\n'),
(2, 'Aceite para Barba', 'Hidrata y suaviza la barba, aportando brillo y un aroma fresco. Previene la irritación y la resequedad de la piel.', 'Modo de uso: Colocar unas gotas en la palma de la mano y masajear la barba y la piel. Ingredientes: Aceite de argán, jojoba, vitamina E, fragancia. Recomendado para: Barbas de cualquier largo.', 2200.00, 'aceiteBarba.png'),
(3, 'Shampoo Especial', 'Limpieza profunda para cabello y barba. Fórmula suave, sin sulfatos, ideal para uso diario y todo tipo de piel.', 'Modo de uso: Aplicar sobre el cabello o barba mojados, masajear suavemente y enjuagar. Ingredientes: Extractos naturales, sin sulfatos, sin parabenos. Recomendado para: Uso diario.', 1800.00, 'ShampooEspecial.png');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

CREATE TABLE `servicios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `servicios`
--

INSERT INTO `servicios` (`id`, `nombre`, `descripcion`, `precio`) VALUES
(1, 'Corte Clásico', 'Corte tradicional y profesional', 2500.00),
(2, 'Diseños & Fade', 'Degradados con diseño artístico', 3500.00),
(3, '.', '.\r\n', 99.00),
(4, 'Corte Premium', 'Corte personalizado con asesoría de estilo', 5000.00),
(5, 'Corte Niño', 'Corte especial para niños hasta 12 años', 2600.00),
(6, 'Corte + Lavado', 'Corte de pelo con lavado y masaje capilar', 4200.00),
(7, 'Corte + Mascarilla Capilar', 'Corte de pelo con tratamiento nutritivo', 4800.00),
(8, 'Corte + Hidratación', 'Corte con tratamiento hidratante profundo', 5200.00),
(9, 'Corte + Shock de Keratina', 'Corte y aplicación de keratina', 6000.00),
(10, 'Corte + Tratamiento Anticaída', 'Corte y tratamiento para fortalecer el cabello', 5600.00),
(11, 'Peluquería - Lavado', 'Lavado profesional con productos de calidad', 2400.00),
(12, 'Peluquería - Brushing', 'Secado con brushing para un look perfecto', 3600.00),
(13, 'Peluquería - Planchado', 'Planchado profesional con protección térmica', 4000.00),
(14, 'Peluquería - Peinado de Fiesta', 'Peinado elaborado para eventos', 7200.00),
(15, 'Peluquería - Demechado', 'Técnica de aclarado parcial del cabello', 5600.00),
(16, 'Peluquería - Mechas', 'Mechas para iluminar el cabello', 6400.00),
(17, 'Peluquería - Balayage', 'Técnica de color degradado natural', 8000.00),
(18, 'Peluquería - Reflejos', 'Reflejos sutiles para dar luz al cabello', 5600.00),
(19, 'Peluquería - Hidratación Profunda', 'Tratamiento nutritivo intensivo', 4800.00),
(20, 'Peluquería - Keratina Completa', 'Tratamiento de alisado y reparación', 10000.00),
(21, 'Combo Corte + Lavado + Brushing', 'Paquete completo de peluquería', 7200.00),
(22, 'Combo Corte + Lavado + Planchado', 'Paquete de corte y planchado', 8000.00),
(23, 'Combo Corte + Hidratación + Peinado', 'Corte con tratamiento y peinado final', 10000.00),
(24, 'Combo Corte + Mechas', 'Corte y mechas en una sola sesión', 12000.00),
(26, 'Combo Corte + Keratina', 'Corte y tratamiento completo de keratina', 16000.00),
(27, 'Combo Corte + Reflejos', 'Corte y aplicación de reflejos', 11200.00),
(28, 'Combo Corte + Demechado', 'Corte y técnica de demechado', 11200.00),
(29, 'Combo Corte + Shock de Keratina', 'Corte y shock de keratina reparador', 12000.00),
(30, 'Combo Corte + Tratamiento Anticaída', 'Corte y fortalecimiento capilar', 11200.00),
(31, 'Corte con Diseño', 'Corte con figuras o líneas artísticas', 4000.00),
(32, 'Corte Moderno', 'Corte con degradados y estilos actuales', 3600.00),
(33, 'Corte Clásico', 'Corte de pelo tradicional con tijera y máquina', 3000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios_extra`
--

CREATE TABLE `servicios_extra` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `precio` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `servicios_extra`
--

INSERT INTO `servicios_extra` (`id`, `nombre`, `precio`) VALUES
(1, 'Teñirse', 3000.00),
(2, 'Tratamiento capilar', 2500.00),
(3, 'papoa', 666.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `turnos`
--

CREATE TABLE `turnos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `servicio` int(100) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `barbero` int(100) DEFAULT NULL,
  `whatsapp` tinyint(1) DEFAULT 0,
  `estado` enum('activo','cancelado') NOT NULL DEFAULT 'activo',
  `cancelacion_motivo` text DEFAULT NULL,
  `metodo_pago` int(11) DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `senia` int(11) NOT NULL,
  `fecha_turno_2` date DEFAULT NULL,
  `hora_turno_2` time DEFAULT NULL,
  `servicio_2` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `turnos`
--

INSERT INTO `turnos` (`id`, `usuario_id`, `fecha`, `hora`, `servicio`, `descripcion`, `barbero`, `whatsapp`, `estado`, `cancelacion_motivo`, `metodo_pago`, `precio`, `senia`, `fecha_turno_2`, `hora_turno_2`, `servicio_2`) VALUES
(89, 10, '2025-07-31', '16:40:00', 1, '0', 2, 0, 'cancelado', 'papaa (cancelado por admin adsasd)', 2, 2500.00, 0, NULL, NULL, NULL),
(90, 2, '2025-08-07', '10:00:00', 1, '0', 4, 1, 'cancelado', 'kkk (cancelado por juan)', 2, 2500.00, 0, NULL, NULL, NULL),
(91, 2, '2025-08-14', '10:00:00', 2, '0', 1, 1, 'cancelado', 'ss (cancelado por juan)', 2, 3500.00, 0, NULL, NULL, NULL),
(92, 3, '2025-08-08', '10:00:00', 3, '0', 3, 1, 'cancelado', 'papa (cancelado por admin juan)', 3, 3000.00, 222, NULL, NULL, NULL),
(93, 2, '2025-08-20', '10:00:00', 1, '0', NULL, 1, 'cancelado', 'kkk (cancelado por juan)', 2, 2500.00, 777, NULL, NULL, NULL),
(94, 2, '2025-08-12', '10:00:00', 20, '0', NULL, 1, 'cancelado', 'plata (cancelado por juan)', 1, 10000.00, 0, NULL, NULL, NULL),
(95, 2, '2025-08-14', '23:33:00', 15, '0', 2, 1, 'cancelado', '454 (cancelado por juan)', 3, 5600.00, 9808, NULL, NULL, NULL),
(96, 2, '2025-08-14', '10:00:00', 1, '0', 2, 1, 'cancelado', NULL, 1, 2500.00, 0, '2025-08-14', '10:25:00', 1),
(97, 2, '0000-00-00', '00:00:00', 6, '0', 2, 0, 'cancelado', 'sss (cancelado por juan)', 1, 5600.00, 0, '2025-08-14', '17:30:00', 1),
(98, 2, '2025-08-15', '10:00:00', 3, '0', 1, 1, 'cancelado', 'kkkkkkkkk (cancelado por juan)', 2, 99.00, 777, '2025-08-15', '10:00:00', 2),
(99, 2, '2025-08-15', '10:25:00', 20, '0', 4, 0, 'cancelado', 'plta (cancelado por juan)', 1, 10000.00, 0, NULL, NULL, NULL),
(100, 2, '2025-08-16', '16:40:00', 19, '0', 3, 1, 'cancelado', 'kkkkk (cancelado por juan)', 4, 4800.00, 989, '2025-08-25', '17:30:00', 1),
(101, 2, '2025-08-15', '17:05:00', 16, '0', 2, 1, 'cancelado', 'kkk (cancelado por juan)', 2, 6400.00, 22222, '2025-08-15', '11:15:00', 1),
(102, 2, '2025-08-15', '10:00:00', 20, '0', 1, 1, 'cancelado', 'kk (cancelado por juan)', 4, 10000.00, 989, '2025-08-15', '17:55:00', 1),
(103, 2, '2025-08-21', '10:00:00', 18, 'funciona', 1, 1, 'cancelado', 'kkk (cancelado por admin juan)', 2, 5600.00, 2323, NULL, NULL, NULL),
(104, 2, '2025-09-02', '10:00:00', 16, '0', NULL, 1, 'cancelado', 'd (cancelado por juan)', 1, 6400.00, 0, NULL, '10:00:00', NULL),
(105, 2, '2025-09-26', '12:30:00', 8, '0', 1, 0, 'cancelado', 's (cancelado por juan)', 2, 5200.00, 1222, NULL, '10:00:00', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `fecha` date NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `rol` enum('cliente','admin','superadmin') NOT NULL DEFAULT 'cliente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellido`, `fecha`, `telefono`, `email`, `pass`, `creado_en`, `rol`) VALUES
(1, 'alejo', 'perez', '2025-07-06', '2343423423', 'p@gmail.com', 'acosta10', '2025-07-17 21:23:40', 'cliente'),
(2, 'juan', 'pe', '2025-07-11', '45454254', 'h@gmail.com', '$2y$10$rfDbDozSUZn2enPtbmDtWODEHvihm3YvKyQC87xWJNFBljH6K8hzC', '2025-07-17 21:35:33', 'cliente'),
(3, 'pan', 'quesp', '2009-05-05', '2321313123', 'pan@gmail.com', '$2y$10$SrU7fbS8oBjRCqap8rIHRuz9VGry8KZvXApVbSjwFS6ZOMXmY44Mu', '2025-07-19 17:16:42', 'cliente'),
(4, 'pepe', 'dd', '2025-07-01', '231232312312', 'pepe@gmail.com', '$2y$10$vlB8B6JNoJGhnMKdiyTZsuQdk8XuaVaYMkIBn7OHQlRQFDveggj6.', '2025-07-20 15:03:47', 'cliente'),
(5, 'facu', 'asc', '2025-07-02', '343242432', 'fa@gmail.com', 'acosta10', '2025-07-20 17:43:19', 'admin'),
(7, 'facu', 'asc', '2025-07-02', '343242432', 'fac@gmail.com', 'acosta10', '2025-07-20 17:43:45', 'admin'),
(8, 'adsasd', 'sds', '2025-07-10', '234314324', 'facc@gmail.com', '$2y$10$2mRpSO13ZPrJgnASZMX9meJu7SnrruHE/yfReNULpgXIKImjkdeKq', '2025-07-20 17:44:49', 'admin'),
(9, 'juan', '', '0000-00-00', '', 'w@gmail.com', '$2y$10$JgyTGhXyY9g0Ib9QG7zJPe7acPDcfsus5buk0L/7NEO45.MIMwUxW', '2025-07-20 23:09:59', 'admin'),
(10, 'queso', 'sss', '2025-07-17', '324324324', 'queso@gmail.com', '$2y$10$jjUmPLOi5nQ.9U0E10h5KO7rpDRcJu2eJgOyw0srP8mZGAtIZw9D.', '2025-07-20 23:17:17', 'cliente'),
(12, 'jor', 'pkp', '2025-08-05', '', 'wow@gmail.com', 'acosta10', '2025-09-01 02:29:02', 'cliente'),
(14, 'jor', 'pkp', '2025-08-05', '', 'superadmin@gmail.com', 'acosta10', '2025-09-01 02:30:32', 'superadmin'),
(15, 'tarea', 'eee', '2025-07-29', '1312321321', 'rere@gmail.com', '$2y$10$dIZHVo9ZOfmNeOQyfkILE.WGWtZ.vhSHIj0J8wXkNfqmIswifzR7O', '2025-09-01 02:35:46', 'superadmin'),
(16, 'tarea', 'eee', '2025-09-26', '1312321321', 'r@gmail.com', '$2y$10$q1PX0YcoEt0Y99u6F9QoEubQHsWAZZV1R1/wbzDO2rmIIaRftS5UW', '2025-09-01 14:41:30', 'superadmin'),
(17, 'Diego', 'Maradona', '2025-09-18', '114346343', 'hola@gmail.com', '$2y$10$.AjEWCQk0tGsFE.HRAVIAugBUWzT2oe/fjC.2CqYiERego/OQrUn2', '2025-09-24 14:15:36', 'cliente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `usuario_id`, `total`, `fecha`) VALUES
(1, 2, 2200.00, '2025-07-27 19:24:42'),
(2, 2, 1500.00, '2025-07-27 19:28:33'),
(3, 2, 2200.00, '2025-09-24 11:13:22'),
(4, 2, 1500.00, '2025-09-24 11:19:18'),
(5, 17, 1800.00, '2025-09-24 11:45:26'),
(6, 17, 2200.00, '2025-09-24 11:47:31'),
(7, 17, 4400.00, '2025-09-24 11:47:49'),
(8, 17, 3700.00, '2025-09-24 11:49:26'),
(9, 17, 2200.00, '2025-09-24 11:51:55');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `barberos`
--
ALTER TABLE `barberos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `metodos_pago`
--
ALTER TABLE `metodos_pago`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `nosotros`
--
ALTER TABLE `nosotros`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `opiniones`
--
ALTER TABLE `opiniones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `barbero_id` (`barbero_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `servicios_extra`
--
ALTER TABLE `servicios_extra`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `turnos`
--
ALTER TABLE `turnos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `servicio` (`servicio`,`barbero`),
  ADD KEY `barbero` (`barbero`),
  ADD KEY `metodo_pago_2` (`metodo_pago`),
  ADD KEY `metodo_pago_3` (`metodo_pago`),
  ADD KEY `fk_servicio_2` (`servicio_2`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `barberos`
--
ALTER TABLE `barberos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `metodos_pago`
--
ALTER TABLE `metodos_pago`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `nosotros`
--
ALTER TABLE `nosotros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `opiniones`
--
ALTER TABLE `opiniones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `servicios`
--
ALTER TABLE `servicios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT de la tabla `servicios_extra`
--
ALTER TABLE `servicios_extra`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `turnos`
--
ALTER TABLE `turnos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD CONSTRAINT `comentarios_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `opiniones`
--
ALTER TABLE `opiniones`
  ADD CONSTRAINT `opiniones_ibfk_1` FOREIGN KEY (`barbero_id`) REFERENCES `barberos` (`id`);

--
-- Filtros para la tabla `turnos`
--
ALTER TABLE `turnos`
  ADD CONSTRAINT `fk_servicio_2` FOREIGN KEY (`servicio_2`) REFERENCES `servicios_extra` (`id`),
  ADD CONSTRAINT `turnos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `turnos_ibfk_2` FOREIGN KEY (`barbero`) REFERENCES `barberos` (`id`),
  ADD CONSTRAINT `turnos_ibfk_3` FOREIGN KEY (`servicio`) REFERENCES `servicios` (`id`),
  ADD CONSTRAINT `turnos_ibfk_4` FOREIGN KEY (`metodo_pago`) REFERENCES `metodos_pago` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
