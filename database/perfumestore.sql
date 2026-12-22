-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Tempo de geração: 22-Dez-2026 às 16:36
-- Versão do servidor: 8.4.7
-- versão do PHP: 8.1.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de dados: `perfumestore`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `carrinho`
--

DROP TABLE IF EXISTS `carrinho`;
CREATE TABLE IF NOT EXISTS `carrinho` (
  `id_carrinho` int NOT NULL AUTO_INCREMENT,
  `id_utilizador` int NOT NULL,
  `id_perfume` int NOT NULL,
  `quantidade` int NOT NULL DEFAULT '1',
  `data_adicao` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_carrinho`),
  UNIQUE KEY `id_utilizador` (`id_utilizador`,`id_perfume`),
  KEY `fk_carrinho_perfumes` (`id_perfume`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `categorias`
--

DROP TABLE IF EXISTS `categorias`;
CREATE TABLE IF NOT EXISTS `categorias` (
  `id_categoria` int NOT NULL AUTO_INCREMENT,
  `nome_categoria` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descricao` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nome_categoria`, `descricao`) VALUES
(1, 'Homem', 'Perfumes destinados ao público masculino'),
(2, 'Mulher', 'Perfumes destinados ao público feminino'),
(3, 'Unissexo', 'Perfumes destinados a todos os públicos');

-- --------------------------------------------------------

--
-- Estrutura da tabela `favoritos`
--

DROP TABLE IF EXISTS `favoritos`;
CREATE TABLE IF NOT EXISTS `favoritos` (
  `id_favoritos` int NOT NULL AUTO_INCREMENT,
  `id_utilizador` int NOT NULL,
  `id_perfume` int NOT NULL,
  `data_adicao` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_favoritos`),
  UNIQUE KEY `id_utilizador` (`id_utilizador`,`id_perfume`),
  KEY `fk_favoritos_perfumes` (`id_perfume`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `marcas`
--

DROP TABLE IF EXISTS `marcas`;
CREATE TABLE IF NOT EXISTS `marcas` (
  `id_marca` int NOT NULL AUTO_INCREMENT,
  `nome_marca` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descricao` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id_marca`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `marcas`
--

INSERT INTO `marcas` (`id_marca`, `nome_marca`, `descricao`) VALUES
(1, 'Dior', 'Marca francesa de perfumes e cosmética'),
(2, 'Giorgio Armani', 'Marca italiana de moda e perfumaria'),
(3, 'Chanel', 'Marca francesa de moda e perfumaria'),
(4, 'Lancôme', 'Marca francesa de cosmética e perfumaria'),
(5, 'Paco Rabanne', 'Marca de moda e perfumaria'),
(6, 'Carolina Herrera', 'Marca de moda e perfumaria'),
(7, 'Versace', 'Marca italiana de moda e perfumaria'),
(8, 'Yves Saint Laurent', 'Marca francesa de moda e perfumaria');

-- --------------------------------------------------------

--
-- Estrutura da tabela `perfumes`
--

DROP TABLE IF EXISTS `perfumes`;
CREATE TABLE IF NOT EXISTS `perfumes` (
  `id_perfume` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descricao` text COLLATE utf8mb4_unicode_ci,
  `preco` decimal(10,2) NOT NULL,
  `volume` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `imagem_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_marca` int NOT NULL,
  `id_categoria` int NOT NULL,
  PRIMARY KEY (`id_perfume`),
  KEY `fk_perfumes_marcas` (`id_marca`),
  KEY `fk_perfumes_categorias` (`id_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `perfumes`
--

INSERT INTO `perfumes` (`id_perfume`, `nome`, `descricao`, `preco`, `volume`, `imagem_url`, `id_marca`, `id_categoria`) VALUES
(1, 'Sauvage', 'Perfume masculino fresco e amadeirado da Dior.', 89.99, '100 ml', NULL, 1, 1),
(2, 'Acqua di Giò', 'Perfume masculino fresco e aquático da Giorgio Armani.', 79.99, '100 ml', NULL, 2, 1),
(3, 'Bleu de Chanel', 'Perfume masculino elegante e amadeirado da Chanel.', 99.99, '100 ml', NULL, 3, 1),
(4, 'La Vie Est Belle', 'Perfume feminino doce e floral da Lancôme.', 89.99, '75 ml', NULL, 4, 2),
(5, 'One Million', 'Perfume masculino intenso e especiado da Paco Rabanne.', 74.99, '100 ml', NULL, 5, 1),
(6, 'Good Girl', 'Perfume feminino floral e oriental da Carolina Herrera.', 94.99, '80 ml', NULL, 6, 2),
(7, 'Eros', 'Perfume masculino fresco e aromático da Versace.', 69.99, '100 ml', NULL, 7, 1),
(8, 'Black Opium', 'Perfume feminino doce e intenso da Yves Saint Laurent.', 89.99, '90 ml', NULL, 8, 2),
(9, 'Invictus', 'Perfume masculino fresco e desportivo da Paco Rabanne.', 74.99, '100 ml', NULL, 5, 1),
(10, 'Libre', 'Perfume feminino floral e aromático da Yves Saint Laurent.', 89.99, '90 ml', NULL, 8, 2);

-- --------------------------------------------------------

--
-- Estrutura da tabela `utilizadores`
--

DROP TABLE IF EXISTS `utilizadores`;
CREATE TABLE IF NOT EXISTS `utilizadores` (
  `id_utilizador` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `data_registo` datetime DEFAULT CURRENT_TIMESTAMP,
  `ativo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id_utilizador`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `carrinho`
--
ALTER TABLE `carrinho`
  ADD CONSTRAINT `fk_carrinho_perfumes` FOREIGN KEY (`id_perfume`) REFERENCES `perfumes` (`id_perfume`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_carrinho_utilizadores` FOREIGN KEY (`id_utilizador`) REFERENCES `utilizadores` (`id_utilizador`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `favoritos`
--
ALTER TABLE `favoritos`
  ADD CONSTRAINT `fk_favoritos_perfumes` FOREIGN KEY (`id_perfume`) REFERENCES `perfumes` (`id_perfume`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_favoritos_utilizadores` FOREIGN KEY (`id_utilizador`) REFERENCES `utilizadores` (`id_utilizador`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `perfumes`
--
ALTER TABLE `perfumes`
  ADD CONSTRAINT `fk_perfumes_categorias` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_perfumes_marcas` FOREIGN KEY (`id_marca`) REFERENCES `marcas` (`id_marca`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
