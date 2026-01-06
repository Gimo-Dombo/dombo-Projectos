-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 01-Out-2024 às 19:33
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `ferragem`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `utilizador_id` int(11) NOT NULL,
  `acao` varchar(255) NOT NULL,
  `data_hora` timestamp NOT NULL DEFAULT current_timestamp(),
  `detalhes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `logs`
--

INSERT INTO `logs` (`id`, `utilizador_id`, `acao`, `data_hora`, `detalhes`) VALUES
(7, 6, 'Retirada de 3 unidades do produto 3', '2024-09-29 06:18:15', NULL),
(8, 12, 'Registo de Utilizadores', '2024-09-29 06:54:44', NULL),
(9, 6, 'Login do Utilizador', '2024-09-29 07:03:59', NULL),
(11, 6, 'Adicionou produto Fio PBT (4 x 4mm) - 100 metros', '2024-09-29 07:16:16', NULL),
(12, 6, 'Logout do Utilizador', '2024-09-29 07:21:58', NULL),
(13, 6, 'Login do Utilizador', '2024-09-29 07:22:02', NULL),
(14, 6, 'Logout do Utilizador', '2024-09-29 07:22:04', NULL),
(15, 6, 'Login do Utilizador', '2024-09-29 07:23:11', NULL),
(16, 6, 'Login do Utilizador', '2024-09-30 05:10:51', NULL),
(17, 6, 'Login do Utilizador', '2024-09-30 07:18:06', NULL),
(18, 6, 'Login do Utilizador', '2024-09-30 11:36:14', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `produtos`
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
-- Extraindo dados da tabela `produtos`
--

INSERT INTO `produtos` (`id`, `serie`, `utilizador_id`, `tipo_material`, `nome`, `preco`, `quantidade`, `data_cadastro`, `validade`, `disponivel`, `procurados`, `posicao`) VALUES
(1, '', NULL, 'construcao', 'Cimento Leao', 500.00, 0, '2024-09-21 15:46:38', '2030-02-22 00:00:00', 1, 0, ''),
(2, '', NULL, 'construcao', 'Cimento Nacional', 510.00, 338, '2024-09-21 15:46:38', '2030-08-12 00:00:00', 1, 0, ''),
(3, '', NULL, 'construcao', 'Varao 8 Nacional', 160.00, 91, '2024-09-21 15:46:38', '2030-02-25 00:00:00', 1, 0, ''),
(4, '', NULL, 'construcao', 'Varao 8 Sul Africano', 190.00, 212, '2024-09-21 15:46:38', '2030-06-26 00:00:00', 1, 0, ''),
(5, '', NULL, 'construcao', 'Fevicol', 205.00, 340, '2024-09-21 15:46:38', '2030-04-07 00:00:00', 1, 0, ''),
(6, '', NULL, 'construcao', 'Azulejos', 450.00, 69, '2024-09-21 15:46:38', '2030-06-12 00:00:00', 1, 0, ''),
(7, '', NULL, 'construcao', 'Cimento Nacional', 510.00, 340, '2024-09-21 15:46:38', '2030-08-12 00:00:00', 1, 0, ''),
(8, '66f5280db7e11', NULL, 'construcao', 'Escopro', 120.00, 190, '2024-09-26 09:23:25', '2029-05-12 00:00:00', 1, 0, ''),
(9, '66f8c1b1bfce3', NULL, 'construcao', 'Tinta Plascon', 1460.00, -3, '2024-09-29 02:55:45', '2029-02-21 00:00:00', 1, 0, ''),
(10, '66f8c1eda832f', NULL, 'canalizacao', 'Tubo Copolene', 1250.00, 87, '2024-09-29 02:56:45', '2029-02-21 00:00:00', 1, 0, ''),
(11, '66f8c26212f8e', NULL, '', 'Fio PBC (2.5 mm x 2)', 2500.00, 100, '2024-09-29 02:58:42', '2029-02-21 00:00:00', 1, 0, ''),
(12, '66f8fe947de2d', NULL, '', 'Fio PBT (4 x 4mm) - 100 metros', 9000.00, 9, '2024-09-29 07:15:32', '2029-02-22 00:00:00', 1, 0, ''),
(13, '66f8fec095b9b', NULL, '', 'Fio PBT (4 x 4mm) - 100 metros', 9000.00, 9, '2024-09-29 07:16:16', '2029-02-22 00:00:00', 1, 0, '');

-- --------------------------------------------------------

--
-- Estrutura da tabela `produtos_procurados`
--

CREATE TABLE `produtos_procurados` (
  `id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `quantidade_total` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `produtos_procurados`
--

INSERT INTO `produtos_procurados` (`id`, `produto_id`, `quantidade_total`) VALUES
(2, 2, 22),
(3, 4, 32),
(4, 6, 42),
(5, 9, 49);

-- --------------------------------------------------------

--
-- Estrutura da tabela `retirada_produtos`
--

CREATE TABLE `retirada_produtos` (
  `id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `utilizador_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `data_retirada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `utilizadores`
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
-- Extraindo dados da tabela `utilizadores`
--

INSERT INTO `utilizadores` (`id`, `nome`, `apelido`, `nome_utilizador`, `genero`, `email`, `funcao`, `categoria`, `senha`, `ativo`, `secreto`, `telefone`) VALUES
(6, 'Jimo', 'Dombo', 'JDombo', 'masculino', 'dombo1gimo@gmail.com', NULL, 'administrador', '$2y$10$mU5Eiv67xSGhCkm9WWedneKfxIcDOZK0NXdE2.w1nrTF2pDjNocu6', 1, '', '848860487'),
(7, 'Enoque', 'Dombo', 'EDombo', 'masculino', 'enoquedombo@gmail.com', NULL, 'gerente', '$2y$10$VwpF1I2bmFp2WUOOxgrqtuNNZXbTuexio1Mm81ycrIyYGHOdeCyLS', 1, '', '876538429'),
(8, 'Ana', 'Dombo', 'ADombo', '', 'ana@gmail.com', NULL, 'funcionario', '$2y$10$SiYaLYIGweJIOACjQojod.mzQUJBEWPlfU/t/PEKsrCg2eWxlEBYG', 1, '', '843321987'),
(12, 'Rosa', 'Zibane', 'Rosa', 'masculino', 'rosa@gmail.com', NULL, 'funcionario', '$2y$10$ZXK.wDa6iGw8t20XtrQkduIqYJUyjG6oCHY9dL/2XbouQBFuQ0B12', 1, '', '657888');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilizador_id` (`utilizador_id`);

--
-- Índices para tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilizador_id` (`utilizador_id`);

--
-- Índices para tabela `produtos_procurados`
--
ALTER TABLE `produtos_procurados`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produto_id` (`produto_id`);

--
-- Índices para tabela `retirada_produtos`
--
ALTER TABLE `retirada_produtos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produto_id` (`produto_id`),
  ADD KEY `utilizador_id` (`utilizador_id`);

--
-- Índices para tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome_utilizador` (`nome_utilizador`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `produtos_procurados`
--
ALTER TABLE `produtos_procurados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `retirada_produtos`
--
ALTER TABLE `retirada_produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `logs`
--
ALTER TABLE `logs`
  ADD CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`);

--
-- Limitadores para a tabela `produtos`
--
ALTER TABLE `produtos`
  ADD CONSTRAINT `produtos_ibfk_1` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`);

--
-- Limitadores para a tabela `produtos_procurados`
--
ALTER TABLE `produtos_procurados`
  ADD CONSTRAINT `produtos_procurados_ibfk_1` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`);

--
-- Limitadores para a tabela `retirada_produtos`
--
ALTER TABLE `retirada_produtos`
  ADD CONSTRAINT `retirada_produtos_ibfk_1` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`),
  ADD CONSTRAINT `retirada_produtos_ibfk_2` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
