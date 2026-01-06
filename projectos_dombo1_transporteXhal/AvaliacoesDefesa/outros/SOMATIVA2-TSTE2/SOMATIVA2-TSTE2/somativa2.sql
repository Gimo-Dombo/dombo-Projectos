-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 15, 2024 at 04:37 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `somativa2`
--

-- --------------------------------------------------------

--
-- Table structure for table `lista_tarefa`
--

CREATE TABLE `lista_tarefa` (
  `id` int(11) NOT NULL,
  `utilizador_id` int(11) DEFAULT NULL,
  `titulo` varchar(150) NOT NULL,
  `descricao` text DEFAULT NULL,
  `completado` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lista_tarefa`
--

INSERT INTO `lista_tarefa` (`id`, `utilizador_id`, `titulo`, `descricao`, `completado`) VALUES
(2, 1, 'Estudar', ' ddd', 0),
(4, 2, 'Outros Assuntos', ' A estudar', 0),
(8, 1, 'Nao e facil', ' e so estudar ', 0),
(9, 2, 'Primeiro', ' Vamos Trabalhar', 0),
(12, 1, 'a tentar', ' ver se consigo', 0),
(13, 2, 'vamos ver ', ' se vai dar certo', 0);

-- --------------------------------------------------------

--
-- Table structure for table `utilizadores`
--

CREATE TABLE `utilizadores` (
  `id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `apelido` varchar(150) NOT NULL,
  `genero` enum('masculino','femenino') NOT NULL DEFAULT 'masculino',
  `nome_utilizador` varchar(150) NOT NULL,
  `funcao` varchar(150) NOT NULL,
  `categoria` enum('administrador','funcionario') NOT NULL DEFAULT 'funcionario',
  `senha` varchar(289) NOT NULL,
  `email` varchar(180) NOT NULL,
  `telefone` varchar(180) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `utilizadores`
--

INSERT INTO `utilizadores` (`id`, `nome`, `apelido`, `genero`, `nome_utilizador`, `funcao`, `categoria`, `senha`, `email`, `telefone`) VALUES
(1, 'Jimo', 'Dombo', 'masculino', 'JDombo', '', 'administrador', '$2y$10$c.ZBly.utYc/8mHvXZxjWeZuzQLG1M8n1GxbSbZo/59d91kVURDl6', 'dombo1gimo@gmail.com', '848860487'),
(2, 'Ana', 'Dombo', 'femenino', 'ACDombo', '', 'funcionario', '$2y$10$5DFg8pRZ1d4fHUjOoZ8c.OAPx85nUDK69HgKWkWgAj86hzmu/K8dK', 'anaCrestina_dombo@gmail.com', '876538429');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `lista_tarefa`
--
ALTER TABLE `lista_tarefa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilizador_id` (`utilizador_id`);

--
-- Indexes for table `utilizadores`
--
ALTER TABLE `utilizadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome_utilizador` (`nome_utilizador`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `lista_tarefa`
--
ALTER TABLE `lista_tarefa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `utilizadores`
--
ALTER TABLE `utilizadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `lista_tarefa`
--
ALTER TABLE `lista_tarefa`
  ADD CONSTRAINT `lista_tarefa_ibfk_1` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
