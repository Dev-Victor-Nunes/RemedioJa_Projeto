-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 11/12/2025 às 00:22
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `api_medicines`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `admins`
--

INSERT INTO `admins` (`id`, `nome`, `email`, `senha`) VALUES
(1, 'Victor Nunes', 'nunes.paixao@gmail.com', '$2y$10$KFSl7qjcFxiujIDnLr0SKuG6ZqhZSAmfRw.q3udIR5/16l/KUqP8y'),
(2, 'Victor Nunes', 'victornunes@gmail.com', '$2y$10$b6WooUOQJSMlZcPn6PheH.yPu2e4lsY4ukF1PQ2uZXyaAWJ.kafLi'),
(3, 'Giovanni Cezar', 'giovannicezar@gmail.com', '$2y$10$mYWiuGQxjFAsfFVOKJUoiOlpNiIVdQBExeMxlHcdbKPYyEhuy0YUC');

-- --------------------------------------------------------

--
-- Estrutura para tabela `centromedico`
--

CREATE TABLE `centromedico` (
  `id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `cidade_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `centromedico`
--

INSERT INTO `centromedico` (`id`, `nome`, `endereco`, `telefone`, `cidade_id`) VALUES
(1, 'Centro de Saúde Jardim Maia', 'Rua das Flores, 123', '(11) 2222-3333', 1),
(2, 'Centro de Saúde Jardim Maia', 'Rua das Flores, 123', '(11) 2222-3333', 2),
(3, 'HMU', 'Av Tiradentes', '11 95879-8360', 3),
(4, 'Centro Médico Popular', 'Av. Paulo Faccini, 123', '1122223333', 4),
(10, 'Complexo Hospitalar Padre Bento', 'Av. Emilio Ribas', '112555-7777', 10),
(13, 'Complexo Hospitalar Padre Bento', 'Av. Emilio Ribas', '11 98752-5483', 13);

-- --------------------------------------------------------

--
-- Estrutura para tabela `cidade`
--

CREATE TABLE `cidade` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `uf` char(2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `cidade`
--

INSERT INTO `cidade` (`id`, `nome`, `uf`) VALUES
(1, 'Guarulhos', 'SP'),
(2, 'Guarulhos', 'SP'),
(3, 'GUARULHOS', 'SP'),
(4, 'Guarulhos', 'SP'),
(10, 'Guarulhos', 'SP'),
(13, 'Guarulhos', 'SP');

-- --------------------------------------------------------

--
-- Estrutura para tabela `estoquemedicamento`
--

CREATE TABLE `estoquemedicamento` (
  `id` int(11) NOT NULL,
  `medicamento_id` int(11) DEFAULT NULL,
  `centro_medico_id` int(11) DEFAULT NULL,
  `quantidade` int(11) DEFAULT 0,
  `disponibilidade` enum('Disponível','Indisponível') DEFAULT 'Disponível'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `estoquemedicamento`
--

INSERT INTO `estoquemedicamento` (`id`, `medicamento_id`, `centro_medico_id`, `quantidade`, `disponibilidade`) VALUES
(1, 1, 1, 150, 'Disponível'),
(2, 2, 2, 150, 'Disponível'),
(3, 3, 3, 100, 'Disponível'),
(4, 4, 4, 50, 'Disponível'),
(10, 10, 10, 195, 'Disponível'),
(13, 13, 13, 500, 'Disponível');

-- --------------------------------------------------------

--
-- Estrutura para tabela `medicamento`
--

CREATE TABLE `medicamento` (
  `id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `tarja` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `medicamento`
--

INSERT INTO `medicamento` (`id`, `nome`, `tarja`) VALUES
(1, 'Paracetamol', 'Sem Tarja'),
(2, 'Dipirona', 'Sem Tarja'),
(3, 'Nimesulida', 'Sem Tarja'),
(4, 'Amoxilina', 'Sem Tarja'),
(10, 'Sertralina', 'Preta'),
(13, 'Rivotril', 'Preta');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Índices de tabela `centromedico`
--
ALTER TABLE `centromedico`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cidade_id` (`cidade_id`);

--
-- Índices de tabela `cidade`
--
ALTER TABLE `cidade`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `estoquemedicamento`
--
ALTER TABLE `estoquemedicamento`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medicamento_id` (`medicamento_id`),
  ADD KEY `centro_medico_id` (`centro_medico_id`);

--
-- Índices de tabela `medicamento`
--
ALTER TABLE `medicamento`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `centromedico`
--
ALTER TABLE `centromedico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `cidade`
--
ALTER TABLE `cidade`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `estoquemedicamento`
--
ALTER TABLE `estoquemedicamento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `medicamento`
--
ALTER TABLE `medicamento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `centromedico`
--
ALTER TABLE `centromedico`
  ADD CONSTRAINT `centromedico_ibfk_1` FOREIGN KEY (`cidade_id`) REFERENCES `cidade` (`id`);

--
-- Restrições para tabelas `estoquemedicamento`
--
ALTER TABLE `estoquemedicamento`
  ADD CONSTRAINT `estoquemedicamento_ibfk_1` FOREIGN KEY (`medicamento_id`) REFERENCES `medicamento` (`id`),
  ADD CONSTRAINT `estoquemedicamento_ibfk_2` FOREIGN KEY (`centro_medico_id`) REFERENCES `centromedico` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
