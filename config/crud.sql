-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 01/05/2026 às 02:12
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
-- Banco de dados: `crud`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `notas_alunos`
--

CREATE TABLE `notas_alunos` (
  `id` int(11) NOT NULL,
  `aluno_id` int(11) NOT NULL,
  `bimestre` varchar(20) DEFAULT NULL,
  `nota1` decimal(5,2) DEFAULT NULL,
  `nota2` decimal(5,2) DEFAULT NULL,
  `nota3` decimal(5,2) DEFAULT NULL,
  `peso` decimal(4,2) DEFAULT 1.00,
  `faltas` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `notas_alunos`
--

INSERT INTO `notas_alunos` (`id`, `aluno_id`, `bimestre`, `nota1`, `nota2`, `nota3`, `peso`, `faltas`, `created_at`) VALUES
(1, 1, '1', 7.50, 8.00, 9.00, 1.00, 2, '2026-04-25 09:15:22'),
(2, 1, '2', 6.00, 7.50, 8.00, 1.00, 3, '2026-04-25 14:32:10'),
(3, 2, '1', 9.00, 9.50, 10.00, 1.00, 1, '2026-04-25 18:05:44'),
(4, 2, '2', 8.50, 9.00, 9.50, 1.00, 0, '2026-04-25 10:48:03'),
(5, 3, '1', 6.50, 7.00, 7.50, 1.00, 4, '2026-04-26 15:20:11'),
(6, 3, '2', 7.00, 7.50, 8.00, 1.00, 2, '2026-04-26 18:40:55'),
(7, 4, '1', 8.00, 7.50, 9.00, 1.00, 5, '2026-05-26 08:55:30'),
(8, 5, '1', 5.50, 6.00, 5.00, 1.00, 3, '2026-05-26 13:27:18'),
(9, 6, '1', 3.00, 4.00, 2.00, 1.00, 2, '2026-05-26 18:12:09'),
(10, 7, '1', 8.00, 8.50, 9.00, 1.00, 15, '2026-05-30 09:05:41'),
(11, 4, '2', 7.00, 7.00, 7.00, 1.00, 10, '2026-05-30 14:50:22'),
(12, 5, '2', 6.50, 6.00, 6.50, 1.00, 1, '2026-05-30 18:25:37'),
(13, 6, '2', 2.00, 3.00, 1.50, 1.00, 12, '2026-05-30 11:33:59');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `idade` int(11) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `curso` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `idade`, `telefone`, `cidade`, `curso`) VALUES
(1, 'teste v1', 'testev1@email.com', 20, '11999990001', 'São Paulo', 'ADS'),
(2, 'Nivea', 'nivea@email.com', 22, '11999990002', 'Rio de Janeiro', 'Engenharia'),
(3, 'Emilly', 'emilly@email.com', 19, '11999990003', 'Belo Horizonte', 'Design'),
(4, 'Carlos Silva', 'carlos@email.com', 21, '11988880001', 'São Paulo', 'ADS'),
(5, 'Ana Souza', 'ana@email.com', 23, '11988880002', 'Curitiba', 'Direito'),
(6, 'Bruno Lima', 'bruno@email.com', 20, '11988880003', 'Salvador', 'Engenharia'),
(7, 'Juliana Rocha', 'juliana@email.com', 22, '11988880004', 'Fortaleza', 'Medicina');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `notas_alunos`
--
ALTER TABLE `notas_alunos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_aluno` (`aluno_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `notas_alunos`
--
ALTER TABLE `notas_alunos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `notas_alunos`
--
ALTER TABLE `notas_alunos`
  ADD CONSTRAINT `fk_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
