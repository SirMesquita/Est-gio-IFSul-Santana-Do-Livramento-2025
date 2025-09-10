-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 10/09/2025 às 15:23
-- Versão do servidor: 10.4.28-MariaDB
-- Versão do PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `estagio`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `aluno`
--

CREATE TABLE `aluno` (
  `idAluno` int(12) NOT NULL,
  `nomeAluno` varchar(129) NOT NULL,
  `matricula` varchar(23) NOT NULL,
  `dataNasc` date NOT NULL,
  `genero` varchar(12) NOT NULL,
  `numeroDoc` varchar(129) NOT NULL,
  `identidadefrente` varchar(255) NOT NULL,
  `identidadeVerso` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `aluno`
--

INSERT INTO `aluno` (`idAluno`, `nomeAluno`, `matricula`, `dataNasc`, `genero`, `numeroDoc`, `identidadefrente`, `identidadeVerso`) VALUES
(9, 'Gabriel Santos Mesquita', '20181sl.tii_i0060', '2002-03-15', '1', '2147483647', 'identidadeFrente.jpeg', 'identidadeVerso.jpeg'),
(10, 'Fulano', '20199.lalala.lalala', '1917-12-17', '1', '63373383333', 'identidadeFrente.jpeg', 'identidadeVerso.jpeg'),
(14, 'Ciclano', '20177.lalalo.lalala', '2006-06-06', '2', '11233455678', 'identidadefrente.jpeg', 'identidadeVerso.jpeg'),
(16, 'Daniel', '20201kakakakikiki', '1975-08-11', 'Masculino', '11122233345', 'identidadefrente.jpeg', 'identidadeVerso.jpeg');

-- --------------------------------------------------------

--
-- Estrutura para tabela `alunoesporte`
--

CREATE TABLE `alunoesporte` (
  `idAlunoEsporte` int(11) NOT NULL,
  `idEsporte` int(11) NOT NULL,
  `idAluno` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `alunoesporte`
--

INSERT INTO `alunoesporte` (`idAlunoEsporte`, `idEsporte`, `idAluno`) VALUES
(14, 8, 9),
(18, 6, 10),
(19, 10, 9),
(20, 9, 9),
(27, 6, 14),
(28, 6, 16),
(30, 14, 16),
(33, 11, 9);

-- --------------------------------------------------------

--
-- Estrutura para tabela `esporte`
--

CREATE TABLE `esporte` (
  `idEsporte` int(11) NOT NULL,
  `nomeEsporte` varchar(129) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `esporte`
--

INSERT INTO `esporte` (`idEsporte`, `nomeEsporte`) VALUES
(5, 'Futebol'),
(6, 'Basquete'),
(7, 'Handball'),
(8, 'Volei'),
(9, 'Cricket'),
(10, 'Ping-Pong'),
(11, 'Xadrez'),
(12, 'Rugby'),
(13, 'Box'),
(14, 'Futsal');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `aluno`
--
ALTER TABLE `aluno`
  ADD PRIMARY KEY (`idAluno`);

--
-- Índices de tabela `alunoesporte`
--
ALTER TABLE `alunoesporte`
  ADD PRIMARY KEY (`idAlunoEsporte`),
  ADD KEY `alunoesporte_ibfk_1` (`idAluno`),
  ADD KEY `alunoesporte_ibfk_2` (`idEsporte`);

--
-- Índices de tabela `esporte`
--
ALTER TABLE `esporte`
  ADD PRIMARY KEY (`idEsporte`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `aluno`
--
ALTER TABLE `aluno`
  MODIFY `idAluno` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de tabela `alunoesporte`
--
ALTER TABLE `alunoesporte`
  MODIFY `idAlunoEsporte` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT de tabela `esporte`
--
ALTER TABLE `esporte`
  MODIFY `idEsporte` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `alunoesporte`
--
ALTER TABLE `alunoesporte`
  ADD CONSTRAINT `alunoesporte_ibfk_1` FOREIGN KEY (`idAluno`) REFERENCES `aluno` (`idAluno`) ON DELETE CASCADE,
  ADD CONSTRAINT `alunoesporte_ibfk_2` FOREIGN KEY (`idEsporte`) REFERENCES `esporte` (`idEsporte`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
