-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 26, 2024 at 05:50 PM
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
-- Database: `ferragem_xhal`
--

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `utilizador_id` int(11) NOT NULL,
  `acao` varchar(255) NOT NULL,
  `data_hora` timestamp NOT NULL DEFAULT current_timestamp(),
  `detalhes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `produtos`
--

CREATE TABLE `produtos` (
  `id` int(11) NOT NULL,
  `serie` varchar(290) NOT NULL,
  `utilizador_id` int(11) DEFAULT NULL,
  `tipo_material` set('electrico','canalizacao','construcao','diversos') NOT NULL DEFAULT 'construcao',
  `nome` varchar(150) NOT NULL,
  `preco` decimal(10,2) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
  `validade` datetime DEFAULT NULL,
  `disponivel` tinyint(1) DEFAULT 1,
  `procurados` int(11) NOT NULL,
  `posicao` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produtos`
--

INSERT INTO `produtos` (`id`, `serie`, `utilizador_id`, `tipo_material`, `nome`, `preco`, `quantidade`, `data_cadastro`, `validade`, `disponivel`, `procurados`, `posicao`) VALUES
(1, '', NULL, 'construcao', 'Cimento Leao', 500.00, 4, '2024-09-21 15:46:38', '2030-02-22 00:00:00', 1, 0, ''),
(2, '', NULL, 'construcao', 'Cimento Nacional', 510.00, 338, '2024-09-21 15:46:38', '2030-08-12 00:00:00', 1, 0, ''),
(3, '', NULL, 'construcao', 'Varao 8 Nacional', 160.00, 100, '2024-09-21 15:46:38', '2030-02-25 00:00:00', 1, 0, ''),
(4, '', NULL, 'construcao', 'Varao 8 Sul Africano', 190.00, 214, '2024-09-21 15:46:38', '2030-06-26 00:00:00', 1, 0, ''),
(5, '', NULL, 'construcao', 'Fevicol', 205.00, 340, '2024-09-21 15:46:38', '2030-04-07 00:00:00', 1, 0, ''),
(6, '', NULL, 'construcao', 'Azulejos', 450.00, 69, '2024-09-21 15:46:38', '2030-06-12 00:00:00', 1, 0, ''),
(7, '', NULL, 'construcao', 'Cimento Nacional', 510.00, 340, '2024-09-21 15:46:38', '2030-08-12 00:00:00', 1, 0, ''),
(8, '66f5280db7e11', NULL, 'construcao', 'Escopro', 120.00, 190, '2024-09-26 09:23:25', '2029-05-12 00:00:00', 1, 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `retirada_produtos`
--

CREATE TABLE `retirada_produtos` (
  `id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `utilizador_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `data_retirada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `utilizadores`
--

CREATE TABLE `utilizadores` (
  `id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `apelido` varchar(150) NOT NULL,
  `nome_utilizador` varchar(150) NOT NULL,
  `genero` enum('femenenino','masculino') NOT NULL DEFAULT 'masculino',
  `email` varchar(160) NOT NULL,
  `funcao` varchar(150) DEFAULT NULL,
  `categoria` enum('funcionario','gerente','administrador') NOT NULL DEFAULT 'funcionario',
  `senha` varchar(190) NOT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `secreto` varchar(255) NOT NULL,
  `telefone` varchar(147) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `utilizadores`
--

INSERT INTO `utilizadores` (`id`, `nome`, `apelido`, `nome_utilizador`, `genero`, `email`, `funcao`, `categoria`, `senha`, `ativo`, `secreto`, `telefone`) VALUES
(1, 'Jimo', 'Dombo', 'JDombo', 'masculino', 'dombo1gimo@gmail.com', 'TI', 'administrador', '123456', 1, '', '848860487'),
(3, 'Ana', 'Dombo', 'ADombo', 'masculino', 'enoquedombo@gmail.com', NULL, 'funcionario', '$2y$10$U5PNnCqOyMgAfeTL5adYjeMiKtbX1KE7yJu82nHLt1EJ2v6mOifPu', 1, '', '876538429'),
(4, 'Enoque', 'Dombo', 'EDombo', 'masculino', 'dombo1gimo@hotmail.com', NULL, 'administrador', '$2y$10$2YNdYUOHbW3Mk780pTi0surDcbMSYcs/dmQmGvA.KBQQm2AE20YpO', 1, '', '842249531');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilizador_id` (`utilizador_id`);

--
-- Indexes for table `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilizador_id` (`utilizador_id`);

--
-- Indexes for table `retirada_produtos`
--
ALTER TABLE `retirada_produtos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produto_id` (`produto_id`),
  ADD KEY `utilizador_id` (`utilizador_id`);

--
-- Indexes for table `utilizadores`
--
ALTER TABLE `utilizadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome_utilizador` (`nome_utilizador`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `retirada_produtos`
--
ALTER TABLE `retirada_produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `utilizadores`
--
ALTER TABLE `utilizadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `logs`
--
ALTER TABLE `logs`
  ADD CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`);

--
-- Constraints for table `produtos`
--
ALTER TABLE `produtos`
  ADD CONSTRAINT `produtos_ibfk_1` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`);

--
-- Constraints for table `retirada_produtos`
--
ALTER TABLE `retirada_produtos`
  ADD CONSTRAINT `retirada_produtos_ibfk_1` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`),
  ADD CONSTRAINT `retirada_produtos_ibfk_2` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
