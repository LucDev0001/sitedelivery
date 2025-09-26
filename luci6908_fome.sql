-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Tempo de geração: 26/09/2025 às 05:45
-- Versão do servidor: 5.7.23-23
-- Versão do PHP: 8.1.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `luci6908_fome`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `anuncios`
--

CREATE TABLE `anuncios` (
  `id` int(11) NOT NULL,
  `titulo` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `mensagem` text COLLATE utf8_unicode_ci,
  `imagem` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `ativo` tinyint(4) DEFAULT '1',
  `criado_em` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `produto_id` int(11) DEFAULT NULL,
  `impressoes` int(11) DEFAULT '0',
  `cliques` int(11) DEFAULT '0',
  `vendas` int(11) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Despejando dados para a tabela `anuncios`
--

INSERT INTO `anuncios` (`id`, `titulo`, `mensagem`, `imagem`, `ativo`, `criado_em`, `produto_id`, `impressoes`, `cliques`, `vendas`) VALUES
(8, 'Anuncie aqui', 'Anuncie aqui ', 'anuncios/68cd76ce45c0d-anuncie-aqui-banner-GIF.gif', 1, '2025-09-19 15:29:18', 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Estrutura para tabela `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nome` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `categorias`
--

INSERT INTO `categorias` (`id`, `nome`) VALUES
(1, 'Sanduíches'),
(2, 'Trios'),
(3, 'Complementos'),
(4, 'Bebidas'),
(5, 'Adicionais'),
(13, 'Promoçoes');

-- --------------------------------------------------------

--
-- Estrutura para tabela `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `endereco` text,
  `bairro` varchar(100) DEFAULT NULL,
  `referencia` text,
  `email` varchar(100) DEFAULT NULL,
  `senha` varchar(255) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `clientes`
--

INSERT INTO `clientes` (`id`, `nome`, `telefone`, `endereco`, `bairro`, `referencia`, `email`, `senha`, `criado_em`) VALUES
(2, 'John Costa ', '21994232574', 'Rua esmeralda 368', 'Tijuca', '', 'johncosta9632@gmail.com', '$2y$10$SB2q3ghWeLYcPL8V66hhl.jes/KZ7JKAPMajcinujX4q.WWtV/bHy', '2025-04-30 22:28:30'),
(3, 'Angelo Miguel Dantas Sousa', '21970706814', 'Tijuca', 'Tijuca', 'Sexo', 'hype.eventos2023@gmail.com', '$2y$10$tY1a6qfXtWY4keJ.8Crpx.6lXfDI6zmhm9MtGIIRKPGhsphmrRJK2', '2025-05-02 23:16:41'),
(4, 'Eduardo Zucoloto', '21974751170', 'Rua do Bispo 117 ', 'Tijuca', 'Alameda principal ', 'eduardozucoloto73@gmail.com', '$2y$10$F53biRH2C3XWHqjLsc/8nOGQX3Mu8zN8cpee9G6Zw3wBcgdhvBWZ6', '2025-05-02 23:42:30'),
(5, 'Brener ', '21997026697', 'Rua São Miguel ', 'Tijuca', 'Jutf', 'flamengo556762@icloud.com', '$2y$10$xsouasA1dGkmtJBLur0nr.0RxQlVn2VAeOwusQL9jl.oSkufWrf96', '2025-05-14 02:37:38'),
(7, 'Luciano Severino dos Santos', '21983856779', 'Rua Dois de Maio 413Bloco 8AApartamento 502', 'Tijuca', 'Casa', 'lucianosantosseverino@gmail.com', '$2y$10$cSA3nOuMgPMctDFJKFNcdeGbf37If6tFE3IO/n5foMZuddvTi1aE2', '2025-05-15 20:23:21'),
(8, 'FRANCISCO EDSON FERREIRA COSTA FILHO', '21969615619', 'Rua Moisés Borges\r\nSuite', 'Tijuca', '', 'edsonfilhorc1709@gmail.com', '$2y$10$fMMQCsQQ627Wwb1ffLDkzuKs4sgvvvnCM617XT8Gtm9.EU1PxorqW', '2025-05-18 20:59:58'),
(9, 'Ana Lucia ', '21989896266', 'Rua esmeralda 368', 'Tijuca', 'Bar do bodo ', 'rodriguescostaaylla@gmail.com', '$2y$10$ccnX2kdQ2OsgUHqev9k7b.ZiLFgctgdDiY.xTpXH/orQbq2MY/nYa', '2025-06-12 00:14:03'),
(10, 'Italana balbino Costa ', '21994146694', 'Rua esmeralda 368', 'Tijuca', 'Bar do mirante ', 'italanacostaa24@gmail.com', '$2y$10$t0fxYQKRwk4NBkMYg1qY9Oi2OPjkCe166IupltM23EF191Vd7M9CW', '2025-06-19 22:21:35'),
(11, 'francisco', '21969615619', 'rua esmeralda 368', 'Tijuca', 'bar do bodo', 'jcful44@gmail.com', '$2y$10$J9DK8p2t3ZBFUZC2v6td5uGoKY8i7Co29uFGSRbxioL1eNz17VMW.', '2025-06-25 23:20:43');

-- --------------------------------------------------------

--
-- Estrutura para tabela `complementos_produto`
--

CREATE TABLE `complementos_produto` (
  `id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `grupo_id` int(11) NOT NULL,
  `complemento_id` int(11) NOT NULL,
  `preco_adicional` decimal(10,2) DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `complementos_produto`
--

INSERT INTO `complementos_produto` (`id`, `produto_id`, `grupo_id`, `complemento_id`, `preco_adicional`) VALUES
(16, 36, 20, 9, 1.50),
(17, 36, 20, 14, 0.00),
(18, 36, 21, 15, 0.00),
(19, 36, 21, 6, 0.00),
(20, 36, 21, 46, 0.00),
(21, 36, 21, 47, 0.00),
(22, 36, 21, 45, 0.00),
(30, 38, 24, 9, 1.50),
(31, 38, 24, 14, 0.00),
(32, 38, 25, 15, 0.00),
(33, 38, 25, 6, 0.00),
(34, 38, 25, 46, 0.00),
(35, 38, 25, 47, 0.00),
(36, 38, 25, 45, 0.00),
(37, 39, 26, 9, 1.50),
(38, 39, 26, 14, 0.00),
(39, 39, 27, 15, 0.00),
(40, 39, 27, 6, 0.00),
(41, 39, 27, 46, 0.00),
(42, 39, 27, 47, 0.00),
(43, 39, 27, 45, 0.00),
(44, 40, 28, 9, 1.50),
(45, 40, 28, 14, 0.00),
(46, 40, 29, 15, 0.00),
(47, 40, 29, 6, 0.00),
(48, 40, 29, 46, 0.00),
(49, 40, 29, 47, 0.00),
(50, 40, 29, 45, 0.00),
(51, 41, 30, 9, 1.50),
(52, 41, 30, 14, 0.00),
(53, 41, 31, 15, 0.00),
(54, 41, 31, 6, 0.00),
(55, 41, 31, 46, 0.00),
(56, 41, 31, 47, 0.00),
(57, 41, 31, 45, 0.00),
(58, 7, 32, 9, 1.50),
(59, 7, 32, 14, 0.00),
(60, 7, 33, 15, 0.00),
(61, 7, 33, 6, 0.00),
(62, 7, 33, 46, 0.00),
(63, 7, 33, 47, 0.00),
(64, 7, 33, 45, 0.00),
(65, 43, 34, 9, 1.50),
(66, 43, 34, 14, 0.00),
(67, 43, 35, 15, 0.00),
(68, 43, 35, 6, 0.00),
(69, 43, 35, 46, 0.00),
(70, 43, 35, 47, 0.00),
(71, 43, 35, 45, 0.00),
(81, 72, 38, 29, 0.00),
(82, 72, 38, 5, 0.00),
(83, 72, 38, 4, 0.00),
(84, 72, 38, 28, 0.00),
(85, 72, 39, 9, 1.50),
(86, 72, 39, 14, 0.00),
(87, 72, 40, 15, 0.00),
(88, 72, 40, 6, 0.00),
(89, 72, 40, 46, 0.00),
(90, 72, 40, 47, 0.00),
(91, 72, 40, 45, 0.00),
(92, 73, 41, 29, 0.00),
(93, 73, 41, 5, 0.00),
(94, 73, 41, 4, 0.00),
(95, 73, 41, 28, 0.00),
(99, 35, 45, 15, 0.00),
(100, 35, 45, 6, 0.00),
(101, 35, 45, 46, 0.00),
(102, 35, 45, 47, 0.00),
(103, 35, 45, 45, 0.00),
(104, 35, 46, 9, 1.00),
(105, 35, 46, 14, 0.00);

-- --------------------------------------------------------

--
-- Estrutura para tabela `configuracoes`
--

CREATE TABLE `configuracoes` (
  `chave` varchar(50) NOT NULL,
  `valor` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `configuracoes`
--

INSERT INTO `configuracoes` (`chave`, `valor`) VALUES
('loja_aberta', '0');

-- --------------------------------------------------------

--
-- Estrutura para tabela `grupos_complementos`
--

CREATE TABLE `grupos_complementos` (
  `id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `nome_grupo` varchar(100) NOT NULL,
  `obrigatorio` tinyint(1) DEFAULT '0',
  `minimo` int(11) DEFAULT '0',
  `maximo` int(11) DEFAULT '1',
  `categoria_itens` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `grupos_complementos`
--

INSERT INTO `grupos_complementos` (`id`, `produto_id`, `nome_grupo`, `obrigatorio`, `minimo`, `maximo`, `categoria_itens`) VALUES
(20, 36, 'Escolha seu Complemento ! ', 1, 1, 1, NULL),
(21, 36, 'Escolha sua bebidas !', 1, 1, 1, NULL),
(24, 38, 'Escolha seu Complemento ! ', 1, 1, 1, NULL),
(25, 38, 'Escolha sua bebidas !', 1, 1, 1, NULL),
(26, 39, 'Escolha seu Complemento ! ', 1, 1, 1, NULL),
(27, 39, 'Escolha sua bebidas', 1, 1, 1, NULL),
(28, 40, 'Escolha seu Complemento ! ', 1, 1, 1, NULL),
(29, 40, 'Escolha sua bebida ! ', 1, 1, 1, NULL),
(30, 41, 'Escolha seu Complemento ! ', 1, 1, 1, NULL),
(31, 41, 'Escolha sua bebidas !', 1, 1, 1, NULL),
(32, 7, 'Escolha seu Complemento ! ', 1, 1, 1, NULL),
(33, 7, 'Escolha sua bebida!', 1, 1, 1, NULL),
(34, 43, 'Escolha seu Complemento ! ', 1, 1, 1, NULL),
(35, 43, 'Escolha sua bebida !', 1, 1, 1, NULL),
(38, 72, 'Escolha seu Sanduíche! ', 1, 1, 1, NULL),
(39, 72, 'Escolha Sua Batata Frita !', 1, 1, 1, NULL),
(40, 72, 'Escolha Sua bebida!', 1, 1, 1, NULL),
(41, 73, 'Escolha Seu Sanduiche ! ', 1, 2, 2, NULL),
(44, 74, 'Deseja adicionar molho ! ', 0, 0, 10, NULL),
(45, 35, 'Escolha sua bebida ! ', 1, 1, 1, NULL),
(46, 35, 'Escolha seu Complemento ! ', 1, 1, 1, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `ingredientes`
--

CREATE TABLE `ingredientes` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura para tabela `itens_grupo_complemento`
--

CREATE TABLE `itens_grupo_complemento` (
  `id` int(11) NOT NULL,
  `grupo_id` int(11) NOT NULL,
  `complemento_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura para tabela `itens_pedido`
--

CREATE TABLE `itens_pedido` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) DEFAULT NULL,
  `produto_id` int(11) DEFAULT NULL,
  `quantidade` int(11) DEFAULT NULL,
  `preco_unitario` decimal(10,2) DEFAULT NULL,
  `sabor_escolhido` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `nome_cliente` varchar(100) DEFAULT NULL,
  `endereco` text,
  `bairro` varchar(100) DEFAULT NULL,
  `pagamento` varchar(30) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `data_pedido` datetime DEFAULT CURRENT_TIMESTAMP,
  `produtos` text,
  `status` varchar(20) DEFAULT 'pendente',
  `localizador` varchar(10) DEFAULT NULL,
  `confirmacao_entrega` varchar(6) DEFAULT NULL,
  `cliente_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `pedidos`
--

INSERT INTO `pedidos` (`id`, `nome_cliente`, `endereco`, `bairro`, `pagamento`, `total`, `data_pedido`, `produtos`, `status`, `localizador`, `confirmacao_entrega`, `cliente_id`) VALUES
(2, 'Luciano Severino dos Santos', 'Rua Dois de Maio 413\r\nBloco 8A\r\nApartamento 502', NULL, 'Cartão de Débito', 24.00, '2025-05-03 11:15:56', '- Trio Fominha por R$22,50\n- Escolha seu Sanduíche! : FB Frango Crocante P x1\n- Escolha Sua Batata Frita !: Batata Grande x1\n- Escolha Sua bebida!: Coca Cola  x1 x1 = R$ 24.00', 'cancelado', NULL, NULL, 1),
(3, 'Luciano Severino dos Santos', 'Rua Dois de Maio 413\r\nBloco 8A\r\nApartamento 502', NULL, 'Pix', 19.00, '2025-05-14 16:12:33', '- Fome Bacon x1 = R$ 19.00', 'despachado', NULL, NULL, 6),
(4, 'Luciano Severino dos Santos', 'Rua Dois de Maio 413\r\nBloco 8A\r\nApartamento 502', NULL, 'Cartão de Crédito', 27.50, '2025-05-15 17:23:40', '- Big Fome x1 = R$ 26.00\n- Bacon x1 = R$ 1.50', 'entregue', NULL, NULL, 7),
(5, 'Luciano Severino dos Santos', 'Rua Dois de Maio 413\r\nBloco 8A\r\nApartamento 502', NULL, 'Pix', 36.00, '2025-05-16 16:13:52', '- Fome Bacon x1 = R$ 19.00\n- Fome Cheddar P x1 = R$ 17.00', 'entregue', NULL, NULL, 7),
(6, 'FRANCISCO EDSON FERREIRA COSTA FILHO', 'Rua Moisés Borges\r\nSuite', NULL, 'Dinheiro', 32.50, '2025-05-18 18:11:26', '- Trio Fominha por R$22,50\n- Escolha seu Sanduíche! : Fome Cheesburguer x1\n- Escolha Sua Batata Frita !: Batata M x1\n- Escolha Sua bebida!: Coca Cola  x1 x1 = R$ 22.50', 'entregue', NULL, NULL, 8),
(7, 'FRANCISCO EDSON FERREIRA COSTA FILHO', 'Rua Moisés Borges\r\nSuite', NULL, 'Dinheiro', 55.00, '2025-05-18 18:12:10', '- Trio Fominha por R$22,50\n- Escolha seu Sanduíche! : Fome Cheesburguer x1\n- Escolha Sua Batata Frita !: Batata M x1\n- Escolha Sua bebida!: Coca Cola  x1 x1 = R$ 22.50\n- Trio Fominha por R$22,50\n- Escolha seu Sanduíche! : Fome Cheesburguer x1\n- Escolha Sua Batata Frita !: Batata M x1\n- Escolha Sua bebida!: Coca Cola  x1 x1 = R$ 22.50', 'entregue', NULL, NULL, 8),
(8, 'Luciano Severino dos Santos', 'Rua Dois de Maio 413\r\nBloco 8A\r\nApartamento 502', NULL, 'Cartão de Débito', 25.00, '2025-05-19 15:38:33', '- 2 por R$25,00\n- Escolha Seu Sanduiche ! : FB Frango Crocante P x1, Fome Burguer x1 x1 = R$ 25.00', 'entregue', NULL, NULL, 7),
(9, 'Luciano Severino dos Santos', 'Rua Dois de Maio 413\r\nBloco 8A\r\nApartamento 502', NULL, 'Cartão de Crédito', 69.00, '2025-05-19 15:42:42', '- Trio Fominha por R$22,50\n- Escolha seu Sanduíche! : FB Frango Crocante P x1\n- Escolha Sua Batata Frita !: Batata Grande x1\n- Escolha Sua bebida!: Coca Cola  x1 x1 = R$ 24.00\n- Trio Duplo Fominha\n- Escolha seu Complemento ! : Batata M x1\n- Escolha sua bebidas !: Sprite x1 x1 = R$ 45.00', 'cancelado', NULL, NULL, 7),
(10, 'John Costa ', 'Rua esmeralda 368', NULL, 'Cartão de Débito', 62.00, '2025-06-11 19:21:50', '- Big Fome x2 = R$ 26.00', 'cancelado', NULL, NULL, 2),
(11, 'FRANCISCO EDSON FERREIRA COSTA FILHO', 'Rua Moisés Borges\r\nSuite', NULL, 'Cartão de Débito', 31.00, '2025-06-11 21:31:27', '- Big Fome x1 = R$ 26.00', 'entregue', NULL, NULL, 8),
(12, 'John Costa ', 'Rua esmeralda 368', NULL, 'Cartão de Débito', 34.00, '2025-06-17 18:12:21', '- Fome Bacon x1 = R$ 19.00\n- Batata Grande x1 = R$ 10.00', 'despachado', NULL, NULL, 2),
(13, 'FRANCISCO EDSON FERREIRA COSTA FILHO', 'Rua Moisés Borges\r\nSuite', NULL, 'Cartão de Débito', 49.50, '2025-06-17 22:33:58', '- Trio Fominha por R$22,50\n- Escolha seu Sanduíche! : Fome Burguer x1\n- Escolha Sua Batata Frita !: Batata M x1\n- Escolha Sua bebida!: Coca Cola  x1 x1 = R$ 22.50\n- Fome de Picanha x1 = R$ 22.00', 'despachado', NULL, NULL, 8),
(14, 'Italana balbino Costa ', 'Rua esmeralda 368', NULL, 'Dinheiro', 32.00, '2025-06-19 19:26:52', '- Fome Cheddar P x1 = R$ 17.00\n- Batata Grande x1 = R$ 10.00', 'despachado', NULL, NULL, 10),
(15, 'Luciano Severino dos Santos', 'Rua Dois de Maio 413Bloco 8AApartamento 502', NULL, 'Dinheiro', 13.50, '2025-06-23 17:25:56', '- Guaraná Antartica x1 = R$ 8.50', 'entregue', NULL, NULL, 7),
(16, 'Luciano Severino dos Santos', 'Rua Dois de Maio 413Bloco 8AApartamento 502', NULL, 'Dinheiro', 13.50, '2025-06-23 17:28:22', '- Guaraná Antartica x1 = R$ 8.50', 'entregue', NULL, NULL, 7),
(17, 'Luciano Severino dos Santos', 'Rua Dois de Maio 413Bloco 8AApartamento 502', NULL, 'Dinheiro', 13.50, '2025-06-23 17:35:42', '- Coca Cola  x1 = R$ 8.50', 'entregue', NULL, NULL, 7),
(18, 'Luciano Severino dos Santos', 'Rua Dois de Maio 413Bloco 8AApartamento 502', NULL, 'Dinheiro', 13.50, '2025-06-23 17:43:45', '- Coca Cola  x1 = R$ 8.50', 'entregue', NULL, NULL, 7),
(19, 'Luciano Severino dos Santos', 'Rua Dois de Maio 413Bloco 8AApartamento 502', NULL, 'Dinheiro', 13.50, '2025-06-23 18:00:26', '- Coca Cola  x1 = R$ 8.50', 'cancelado', NULL, NULL, 7),
(20, 'Luciano Severino dos Santos', 'Rua Dois de Maio 413Bloco 8AApartamento 502', NULL, 'Dinheiro', 13.50, '2025-06-23 18:01:06', '- Coca Cola  x1 = R$ 8.50', 'cancelado', NULL, NULL, 7),
(21, 'Luciano Severino dos Santos', 'Rua Dois de Maio 413Bloco 8AApartamento 502', NULL, 'Cartão de Crédito', 13.50, '2025-06-23 18:04:18', '- Guaraná Antartica x1 = R$ 8.50', 'cancelado', NULL, NULL, 7),
(22, 'Luciano Severino dos Santos', 'Rua Dois de Maio 413Bloco 8AApartamento 502', NULL, 'Cartão de Crédito', 13.50, '2025-06-23 18:07:32', '- Coca Cola  x1 = R$ 8.50', 'cancelado', NULL, NULL, 7),
(23, 'francisco', 'rua esmeralda 368', NULL, 'Cartão de Crédito', 39.50, '2025-06-25 20:21:15', '- Fome Bacon x1 = R$ 17.50\n- Fome Burguer x1 = R$ 17.00', 'cancelado', NULL, NULL, 11);

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos`
--

CREATE TABLE `produtos` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text,
  `preco` decimal(10,2) NOT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `categoria_id` int(11) DEFAULT NULL,
  `sabores` text,
  `visivel` tinyint(1) DEFAULT '1',
  `estoque` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `produtos`
--

INSERT INTO `produtos` (`id`, `nome`, `descricao`, `preco`, `imagem`, `categoria_id`, `sabores`, `visivel`, `estoque`) VALUES
(1, 'Big Fome', ' O gigante da casa! Pão brioche com dois hambúrgueres 100g, molho Big Fome exclusivo, alface americana, cebola branca e queijo derretido. Um verdadeiro monstrão!', 26.00, 'img_68112d5c1fa0f.jpg', 1, '', 1, 1),
(3, 'Fome Bacon', 'Clássico e irresistível! Pão tradicional recheado com hambúrguer 100g, bacon crocante, fatia de queijo prato, cebola branca picada e ketchup na medida certa.', 17.50, 'img_680fb4c086415.jpg', 1, '', 1, 1),
(4, 'Fome Cheddar P', 'Sabor intenso com um toque cremoso. Combina hambúrguer 100g com molho cheddar cremoso e cebola caramelizada no pão clássico.', 17.00, 'img_680fb48b14b2c.png', 1, '', 1, 1),
(5, 'Fome Burguer', 'O tradicional que todo mundo ama! Pão Brioche com hambúrguer 100g, molho big fome, alface americana crocante e duas fatias suculentas de tomate.', 17.00, 'img_680fb42f09836.png', 1, '', 1, 1),
(6, 'Coca-Cola Sem Açúcar', '350ml', 6.00, 'img_682a47b6a6253.jpeg', 4, '', 1, 1),
(7, 'Trio Fome Cheddar P ', 'Fome Cheddar + Batata + Refri', 34.00, 'img_680fb5a91fcaa.png', 2, 'Coca-Cola,Guaraná,Fanta,Sprite', 1, 1),
(9, 'Batata Grande', 'Batata Frita Grande 150g In natura', 8.50, 'img_68112cecea8f9.jpg', 3, '', 1, 0),
(13, 'FB Frango Crocante Bacon', 'Para quem curte frango com bacon! Pão brioche recheado com dois filés empanados de frango crocante, fatia de queijo, bacon crocante, alface americana e maionese cremosa.', 21.50, 'img_68112d934901e.png', 1, '', 1, 1),
(14, 'Batata M', 'Batata Frita M 100g  In natura', 7.50, 'img_68112cff24f8c.png', 3, '', 1, 1),
(15, 'Coca Cola ', 'Refrigerante Lata 350ml', 6.00, 'img_68112cd29af7c.jpeg', 4, '', 1, 1),
(24, 'Duplo Fominha', 'Satisfação em dobro! Dois hambúrgueres 100g intercalados com duas fatias de queijo derretido no pão clássico. Uma explosão de sabor a cada mordida.', 25.00, 'img_680fb447cd719.jpg', 1, '', 1, 1),
(26, 'Fome Smash', 'Textura e sabor únicos! Smash burger 100g no pão brioche, cebola roxa, bacon crocante, maionese temperada e uma tira de queijo derretido.', 18.00, 'img_68112dc213d76.jpg', 1, '0', 0, 1),
(27, 'Fome Cheddar Duplo ', 'Para quem ama cheddar em dobro! Duplo hambúrguer 100g no pão clássico com bastante molho cheddar e cebola caramelizada.', 25.00, 'img_680fb473b9fdf.png', 1, '0', 1, 1),
(28, 'Fome Cheesburguer', 'Simples, direto e delicioso! Pão clássico, hambúrguer 100g e uma fatia generosa de queijo prato derretido.', 15.00, 'img_680fb4a60dc9a.png', 1, '0', 1, 1),
(29, 'FB Frango Crocante P', 'Versão clássica com muito sabor! Pão tradicional, empanado de frango crocante, maionese suave e alface americana fresquinha.', 13.50, 'img_680fb45cb59cc.png', 1, '0', 1, 1),
(32, 'Bacon', 'Fatia de Bacon Crocante', 1.50, 'img_680fb39f4871a.jpeg', 5, NULL, 1, 1),
(33, 'Ovo', 'Ovo  Na chapa', 1.50, 'img_680fb3c99be40.jpeg', 5, NULL, 0, 1),
(34, 'Hambúrguer Artesanal', '100g Inatura', 8.50, 'img_680fb3ad69ae2.jpeg', 5, NULL, 1, 1),
(35, 'Trio Big Fome ', 'Sanduiche ,batata e Sanduiche.', 45.00, 'img_685a07754c401.png', 2, NULL, 1, 1),
(36, 'Trio Duplo Fominha', 'Sanduiche ,batata e Sanduiche.', 45.00, 'img_680fb50109564.png', 2, NULL, 1, 1),
(38, 'Trio FB Frango Crocante bacon', 'Sanduiche ,batata e Sanduiche.', 42.00, 'img_680fb5385de26.png', 2, NULL, 0, 1),
(39, 'Trio Fome Bacon', 'Sanduiche ,batata e Sanduiche.', 34.00, 'img_680fb556a4732.png', 2, NULL, 1, 1),
(40, 'Trio Fome Burguer', 'Sanduiche ,batata e Sanduiche.', 35.00, 'img_680fb56f73ad8.png', 2, NULL, 0, 1),
(41, 'Trio Fome Cheddar Duplo', 'Sanduiche ,batata e Sanduiche.', 46.00, 'img_680fb58ee5053.png', 2, NULL, 1, 1),
(43, 'Trio Frango Crocante P ', 'Sanduiche ,batata e Sanduiche.', 32.00, 'img_680fb7e431bb3.png', 2, NULL, 0, 1),
(44, 'Trio Fome Smash', 'Sanduiche ,batata e Sanduiche.', 39.00, 'img_680fb7be609bd.png', 2, NULL, 0, 1),
(45, 'Sprite', 'Refrigerante Lata 350ml', 6.00, 'img_680fb40061e81.jpeg', 4, NULL, 0, 1),
(46, 'Guaraná Antartica', 'Refrigerante Lata 350ml', 6.00, 'img_680fb3dd9ea9b.jpg', 4, NULL, 1, 1),
(47, 'Guaraná Zero', 'Refrigerante Lata 350ml', 6.00, 'img_680fb3ed98665.jpeg', 4, NULL, 1, 1),
(72, 'Trio Fominha por R$22,50', 'Escolha 2 dos nossos sanduiches sendo eles: Fome burguer, fome cheddar p , frango crocante e fome chessbrguer , leve o refrigerante e batata frita M .', 22.50, 'img_6813f3e7aa1d6.png', 13, NULL, 1, 1),
(73, '2 por R$25,00', 'Escolha 2 dos nossos sanduiches  fome cheddar p, frango crocante, fom cheesburguer e fome burguer.', 25.00, 'img_681550f52297d.png', 13, NULL, 1, 1),
(74, ' COMBO PERFEITO POR APENAS R$ 49,90!', 'Dá uma olhada nessa delícia :  2 Cheeseburgers suculentos  2 porções de batata crocante  Ideal pra dividir ou devorar sozinho!  Corre que é por tempo limitado!', 49.90, 'img_6828f78542f63.png', 13, NULL, 1, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `senha` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `anuncios`
--
ALTER TABLE `anuncios`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Índices de tabela `complementos_produto`
--
ALTER TABLE `complementos_produto`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produto_id` (`produto_id`),
  ADD KEY `complemento_id` (`complemento_id`);

--
-- Índices de tabela `configuracoes`
--
ALTER TABLE `configuracoes`
  ADD PRIMARY KEY (`chave`);

--
-- Índices de tabela `grupos_complementos`
--
ALTER TABLE `grupos_complementos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produto_id` (`produto_id`);

--
-- Índices de tabela `ingredientes`
--
ALTER TABLE `ingredientes`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `itens_grupo_complemento`
--
ALTER TABLE `itens_grupo_complemento`
  ADD PRIMARY KEY (`id`),
  ADD KEY `grupo_id` (`grupo_id`),
  ADD KEY `complemento_id` (`complemento_id`);

--
-- Índices de tabela `itens_pedido`
--
ALTER TABLE `itens_pedido`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pedido_id` (`pedido_id`),
  ADD KEY `produto_id` (`produto_id`);

--
-- Índices de tabela `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoria_id` (`categoria_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `anuncios`
--
ALTER TABLE `anuncios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de tabela `complementos_produto`
--
ALTER TABLE `complementos_produto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT de tabela `grupos_complementos`
--
ALTER TABLE `grupos_complementos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT de tabela `ingredientes`
--
ALTER TABLE `ingredientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `itens_grupo_complemento`
--
ALTER TABLE `itens_grupo_complemento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `itens_pedido`
--
ALTER TABLE `itens_pedido`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `complementos_produto`
--
ALTER TABLE `complementos_produto`
  ADD CONSTRAINT `complementos_produto_ibfk_1` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `complementos_produto_ibfk_2` FOREIGN KEY (`complemento_id`) REFERENCES `produtos` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `grupos_complementos`
--
ALTER TABLE `grupos_complementos`
  ADD CONSTRAINT `grupos_complementos_ibfk_1` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `itens_grupo_complemento`
--
ALTER TABLE `itens_grupo_complemento`
  ADD CONSTRAINT `itens_grupo_complemento_ibfk_1` FOREIGN KEY (`grupo_id`) REFERENCES `grupos_complementos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `itens_grupo_complemento_ibfk_2` FOREIGN KEY (`complemento_id`) REFERENCES `produtos` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `itens_pedido`
--
ALTER TABLE `itens_pedido`
  ADD CONSTRAINT `itens_pedido_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `itens_pedido_ibfk_2` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`);

--
-- Restrições para tabelas `produtos`
--
ALTER TABLE `produtos`
  ADD CONSTRAINT `produtos_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
