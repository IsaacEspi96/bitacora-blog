-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 07, 2026 at 10:09 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bitacora`
--

-- --------------------------------------------------------

--
-- Table structure for table `archivos`
--

CREATE TABLE `archivos` (
  `idArchivo` int NOT NULL,
  `idUsuario` int DEFAULT NULL,
  `nombreOriginal` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `extensionOriginal` varchar(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `directorio` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `nombreCifrado` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `extensionCifrada` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `fechaSubida` date DEFAULT NULL,
  `compartido` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categorias`
--

CREATE TABLE `categorias` (
  `idCategoria` int NOT NULL,
  `nombreCategoria` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `categorias`
--

INSERT INTO `categorias` (`idCategoria`, `nombreCategoria`) VALUES
(1, 'Deportes'),
(2, 'Música'),
(3, 'Literatura');

-- --------------------------------------------------------

--
-- Table structure for table `codigosrecuperacion`
--

CREATE TABLE `codigosrecuperacion` (
  `idCodigo` int NOT NULL,
  `codigo` varchar(100) COLLATE utf8mb4_spanish_ci NOT NULL,
  `caducidad` datetime NOT NULL,
  `idUsuario` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `idPost` int NOT NULL,
  `idCategoria` int DEFAULT NULL,
  `idUsuario` int DEFAULT NULL,
  `titulo` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `subtitulo` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `texto` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci,
  `imagenFondo` varchar(5000) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `fechaCreacion` date DEFAULT NULL,
  `publicado` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`idPost`, `idCategoria`, `idUsuario`, `titulo`, `subtitulo`, `texto`, `imagenFondo`, `fechaCreacion`, `publicado`) VALUES
(1, 1, 1, 'La bala que dobló la esquina.', 'La increíble física detrás de lo que está delante.', 'qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes <br> qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes <br> qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes ', NULL, '2026-07-24', 1),
(2, 2, 1, 'El día que nací yo.', 'El peor día de España.', 'qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes <br> qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes <br> qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes qué de cosas interesantes ', NULL, '2026-06-13', 1);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `idRol` int NOT NULL,
  `nombreRol` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`idRol`, `nombreRol`) VALUES
(1, 'administradores'),
(2, 'editores'),
(3, 'lectores');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `idUsuario` int NOT NULL,
  `username` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `contraseña` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `nombreUsuario` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `apellido1` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `apellido2` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `avatar` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `fechaRegistro` date DEFAULT NULL,
  `ultimoAcceso` date DEFAULT NULL,
  `idRol` int DEFAULT NULL,
  `cookie` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`idUsuario`, `username`, `contraseña`, `nombreUsuario`, `apellido1`, `apellido2`, `email`, `avatar`, `fechaRegistro`, `ultimoAcceso`, `idRol`, `cookie`) VALUES
(1, 'isaac', '$2y$10$SCc81j8ZzeK9H7YdUnuFeefV3rDkpQDZZpCb5x0Kc./29V2TkN/Ze', 'Isaac', 'Espinosa', 'Acevedo', 'isaac.espi@hotmail.es', 'avatar', '2026-07-16', '2026-12-07', 1, NULL),
(2, 'lector', '$2y$10$M8/8Pevr/SMINflG71GuTeHl.jZfkLGYNqVbL53S0eHbQZUzWeOdu', 'Victor', 'Rodriguez', 'Camacho', 'lector@hotmail.com', 'avatar', '2026-07-20', '2026-12-07', 3, 'a900a97f470603fe622d00b964dd5f6e48a43e1e586482fa7ffa8ace079ea236'),
(3, 'editor', '$2y$10$M8/8Pevr/SMINflG71GuTeHl.jZfkLGYNqVbL53S0eHbQZUzWeOdu', 'Editor', 'Rodriguez', 'Camacho', 'editor@hotmail.com', 'avatar', '2026-07-20', '2026-12-07', 2, '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `archivos`
--
ALTER TABLE `archivos`
  ADD PRIMARY KEY (`idArchivo`),
  ADD KEY `idUsuario` (`idUsuario`);

--
-- Indexes for table `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`idCategoria`);

--
-- Indexes for table `codigosrecuperacion`
--
ALTER TABLE `codigosrecuperacion`
  ADD PRIMARY KEY (`idCodigo`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD KEY `idUsuario` (`idUsuario`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`idPost`),
  ADD KEY `idCategoria` (`idCategoria`),
  ADD KEY `idUsuario` (`idUsuario`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`idRol`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`idUsuario`),
  ADD KEY `idRol` (`idRol`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `archivos`
--
ALTER TABLE `archivos`
  MODIFY `idArchivo` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `categorias`
--
ALTER TABLE `categorias`
  MODIFY `idCategoria` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `codigosrecuperacion`
--
ALTER TABLE `codigosrecuperacion`
  MODIFY `idCodigo` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `idPost` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `idRol` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `idUsuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `archivos`
--
ALTER TABLE `archivos`
  ADD CONSTRAINT `archivos_ibfk_1` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`);

--
-- Constraints for table `codigosrecuperacion`
--
ALTER TABLE `codigosrecuperacion`
  ADD CONSTRAINT `codigosrecuperacion_ibfk_1` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`idCategoria`) REFERENCES `categorias` (`idCategoria`),
  ADD CONSTRAINT `posts_ibfk_2` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`);

--
-- Constraints for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`idRol`) REFERENCES `roles` (`idRol`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
