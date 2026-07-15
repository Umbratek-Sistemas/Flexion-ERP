-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 15/07/2026 às 12:49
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
-- Banco de dados: `flexion_erp`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `acessos`
--

CREATE TABLE `acessos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `aluno_id` int(10) UNSIGNED NOT NULL,
  `entrada` datetime NOT NULL DEFAULT current_timestamp(),
  `saida` datetime DEFAULT NULL,
  `canal` enum('recepcao','catraca','app') NOT NULL DEFAULT 'recepcao'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `acessos`
--

INSERT INTO `acessos` (`id`, `aluno_id`, `entrada`, `saida`, `canal`) VALUES
(1, 1, '2026-07-12 12:31:42', '2026-07-12 13:31:42', 'recepcao'),
(2, 2, '2026-07-12 12:31:42', '2026-07-12 13:31:42', 'recepcao'),
(3, 3, '2026-07-12 12:31:42', '2026-07-12 14:31:42', 'recepcao'),
(4, 5, '2026-07-12 12:31:42', '2026-07-12 13:31:42', 'recepcao'),
(5, 7, '2026-07-12 12:31:42', '2026-07-12 14:31:42', 'recepcao'),
(6, 1, '2026-07-11 12:31:42', '2026-07-11 13:31:42', 'recepcao'),
(7, 4, '2026-07-11 12:31:42', '2026-07-11 13:31:42', 'recepcao'),
(8, 6, '2026-07-11 12:31:42', '2026-07-11 14:31:42', 'recepcao'),
(9, 9, '2026-07-11 12:31:42', '2026-07-11 13:31:42', 'recepcao'),
(10, 11, '2026-07-10 12:31:42', '2026-07-10 13:31:42', 'recepcao'),
(11, 1, '2026-07-10 12:31:42', '2026-07-10 13:31:42', 'recepcao'),
(12, 2, '2026-07-10 12:31:42', '2026-07-10 14:31:42', 'recepcao'),
(13, 5, '2026-07-09 12:31:42', '2026-07-09 13:31:42', 'recepcao'),
(14, 7, '2026-07-09 12:31:42', '2026-07-09 13:31:42', 'recepcao'),
(15, 12, '2026-07-09 12:31:42', '2026-07-09 14:31:42', 'recepcao'),
(16, 3, '2026-07-08 12:31:42', '2026-07-08 13:31:42', 'recepcao'),
(17, 8, '2026-07-08 12:31:42', '2026-07-08 14:31:42', 'recepcao'),
(18, 10, '2026-07-08 12:31:42', '2026-07-08 13:31:42', 'recepcao'),
(19, 15, '2026-07-07 12:31:42', '2026-07-07 13:31:42', 'recepcao'),
(20, 17, '2026-07-07 12:31:42', '2026-07-07 14:31:42', 'recepcao'),
(21, 19, '2026-07-06 12:31:42', '2026-07-06 13:31:42', 'recepcao'),
(22, 20, '2026-07-06 12:31:42', '2026-07-06 13:31:42', 'recepcao'),
(23, 1, '2026-07-05 12:31:42', '2026-07-05 13:31:42', 'recepcao'),
(24, 2, '2026-07-05 12:31:42', '2026-07-05 13:31:42', 'recepcao'),
(25, 4, '2026-07-04 12:31:42', '2026-07-04 13:31:42', 'recepcao'),
(26, 6, '2026-07-04 12:31:42', '2026-07-04 13:31:42', 'recepcao'),
(27, 9, '2026-07-03 12:31:42', '2026-07-03 13:31:42', 'recepcao'),
(28, 11, '2026-07-03 12:31:42', '2026-07-03 13:31:42', 'recepcao'),
(29, 1, '2026-07-13 11:01:42', NULL, 'recepcao'),
(30, 5, '2026-07-13 11:31:42', NULL, 'recepcao'),
(31, 9, '2026-07-13 11:46:42', NULL, 'recepcao');

-- --------------------------------------------------------

--
-- Estrutura para tabela `alunos`
--

CREATE TABLE `alunos` (
  `id` int(10) UNSIGNED NOT NULL,
  `codigo` varchar(20) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `cpf` varchar(14) DEFAULT NULL,
  `rg` varchar(20) DEFAULT NULL,
  `data_nascimento` date DEFAULT NULL,
  `sexo` enum('M','F','Outro') DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `estado` char(2) DEFAULT NULL,
  `cep` varchar(9) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `objetivo` text DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `status` enum('ativo','inativo','suspenso','cancelado') NOT NULL DEFAULT 'ativo',
  `data_matricula` date DEFAULT NULL,
  `indicado_por` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `alunos`
--

INSERT INTO `alunos` (`id`, `codigo`, `nome`, `cpf`, `rg`, `data_nascimento`, `sexo`, `telefone`, `email`, `endereco`, `cidade`, `estado`, `cep`, `foto`, `objetivo`, `observacoes`, `status`, `data_matricula`, `indicado_por`, `created_at`, `updated_at`) VALUES
(1, 'ALU00001', 'Lucas Mendes', '111.222.333-44', NULL, '1995-03-12', 'M', '(11) 91234-5678', 'lucas@email.com', NULL, 'São Paulo', 'SP', NULL, NULL, 'Hipertrofia', NULL, 'ativo', '2025-01-05', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(2, 'ALU00002', 'Mariana Souza', '222.333.444-55', NULL, '1998-07-24', 'F', '(11) 92345-6789', 'mariana@email.com', NULL, 'São Paulo', 'SP', NULL, NULL, 'Emagrecimento', NULL, 'ativo', '2025-01-10', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(3, 'ALU00003', 'Pedro Alves', '333.444.555-66', NULL, '1990-11-03', 'M', '(11) 93456-7890', 'pedro@email.com', NULL, 'Guarulhos', 'SP', NULL, NULL, 'Resistência', NULL, 'ativo', '2025-01-15', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(4, 'ALU00004', 'Juliana Castro', '444.555.666-77', NULL, '2000-05-18', 'F', '(11) 94567-8901', 'juliana@email.com', NULL, 'Osasco', 'SP', NULL, NULL, 'Hipertrofia', NULL, 'ativo', '2025-01-20', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(5, 'ALU00005', 'Rafael Lima', '555.666.777-88', NULL, '1993-09-30', 'M', '(11) 95678-9012', 'rafael@email.com', NULL, 'São Paulo', 'SP', NULL, NULL, 'Definição', NULL, 'ativo', '2025-02-01', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(6, 'ALU00006', 'Camila Ferreira', '666.777.888-99', NULL, '1997-12-07', 'F', '(11) 96789-0123', 'camila@email.com', NULL, 'Santo André', 'SP', NULL, NULL, 'Emagrecimento', NULL, 'ativo', '2025-02-05', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(7, 'ALU00007', 'Bruno Santos', '777.888.999-00', NULL, '1988-04-22', 'M', '(11) 97890-1234', 'bruno@email.com', NULL, 'São Paulo', 'SP', NULL, NULL, 'Hipertrofia', NULL, 'ativo', '2025-02-10', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(8, 'ALU00008', 'Fernanda Rocha', '888.999.000-11', NULL, '2002-08-14', 'F', '(11) 98901-2345', 'fernanda@email.com', NULL, 'São Bernardo', 'SP', NULL, NULL, 'Saúde geral', NULL, 'ativo', '2025-02-15', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(9, 'ALU00009', 'Diego Martins', '999.000.111-22', NULL, '1991-01-28', 'M', '(11) 99012-3456', 'diego@email.com', NULL, 'Mauá', 'SP', NULL, NULL, 'Força', NULL, 'ativo', '2025-03-01', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(10, 'ALU00010', 'Thais Oliveira', '000.111.222-33', NULL, '1999-06-09', 'F', '(11) 90123-4567', 'thais@email.com', NULL, 'São Paulo', 'SP', NULL, NULL, 'Pilates e Yoga', NULL, 'ativo', '2025-03-05', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(11, 'ALU00011', 'Rodrigo Pereira', '111.333.555-77', NULL, '1985-02-14', 'M', '(11) 91111-1111', 'rodrigo@email.com', NULL, 'São Paulo', 'SP', NULL, NULL, 'Reabilitação', NULL, 'ativo', '2025-03-10', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(12, 'ALU00012', 'Isabela Nunes', '222.444.666-88', NULL, '2001-10-31', 'F', '(11) 92222-2222', 'isabela@email.com', NULL, 'Guarulhos', 'SP', NULL, NULL, 'Hipertrofia', NULL, 'ativo', '2025-03-15', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(13, 'ALU00013', 'Gustavo Carvalho', '333.555.777-99', NULL, '1994-07-19', 'M', '(11) 93333-3333', 'gustavo@email.com', NULL, 'São Paulo', 'SP', NULL, NULL, 'Emagrecimento', NULL, 'inativo', '2025-01-08', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(14, 'ALU00014', 'Patricia Gomes', '444.666.888-00', NULL, '1987-03-25', 'F', '(11) 94444-4444', 'patricia@email.com', NULL, 'Osasco', 'SP', NULL, NULL, 'Saúde e bem-estar', NULL, 'ativo', '2025-04-01', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(15, 'ALU00015', 'André Barbosa', '555.777.999-11', NULL, '1996-12-11', 'M', '(11) 95555-5555', 'andre@email.com', NULL, 'São Paulo', 'SP', NULL, NULL, 'Definição muscular', NULL, 'ativo', '2025-04-05', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(16, 'ALU00016', 'Vanessa Teixeira', '666.888.000-22', NULL, '2003-04-17', 'F', '(11) 96666-6666', 'vanessa@email.com', NULL, 'São Paulo', 'SP', NULL, NULL, 'CrossFit', NULL, 'ativo', '2025-04-10', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(17, 'ALU00017', 'Felipe Nascimento', '777.999.111-33', NULL, '1992-09-02', 'M', '(11) 97777-7777', 'felipe@email.com', NULL, 'Santo André', 'SP', NULL, NULL, 'Força e potência', NULL, 'ativo', '2025-04-15', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(18, 'ALU00018', 'Leticia Moreira', '888.000.222-44', NULL, '2000-01-20', 'F', '(11) 98888-8888', 'leticia@email.com', NULL, 'São Paulo', 'SP', NULL, NULL, 'Emagrecimento', NULL, 'suspenso', '2025-02-20', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(19, 'ALU00019', 'Henrique Dias', '999.111.333-55', NULL, '1989-06-05', 'M', '(11) 99999-9999', 'henrique@email.com', NULL, 'São Paulo', 'SP', NULL, NULL, 'Hipertrofia', NULL, 'ativo', '2025-05-01', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(20, 'ALU00020', 'Amanda Ribeiro', '000.222.444-66', NULL, '1997-11-28', 'F', '(11) 90000-0000', 'amanda@email.com', NULL, 'São Paulo', 'SP', NULL, NULL, 'Yoga e flexibilidade', NULL, 'ativo', '2025-05-05', NULL, '2026-07-13 12:31:40', '2026-07-13 12:31:40');

-- --------------------------------------------------------

--
-- Estrutura para tabela `avaliacoes`
--

CREATE TABLE `avaliacoes` (
  `id` int(10) UNSIGNED NOT NULL,
  `aluno_id` int(10) UNSIGNED NOT NULL,
  `professor_id` int(10) UNSIGNED DEFAULT NULL,
  `data_avaliacao` date NOT NULL,
  `peso` decimal(5,2) DEFAULT NULL,
  `altura` decimal(4,2) DEFAULT NULL,
  `imc` decimal(5,2) DEFAULT NULL,
  `gordura_corporal` decimal(5,2) DEFAULT NULL,
  `massa_muscular` decimal(5,2) DEFAULT NULL,
  `circ_pescoco` decimal(5,2) DEFAULT NULL,
  `circ_torax` decimal(5,2) DEFAULT NULL,
  `circ_cintura` decimal(5,2) DEFAULT NULL,
  `circ_quadril` decimal(5,2) DEFAULT NULL,
  `circ_braco_d` decimal(5,2) DEFAULT NULL,
  `circ_braco_e` decimal(5,2) DEFAULT NULL,
  `circ_coxa_d` decimal(5,2) DEFAULT NULL,
  `circ_coxa_e` decimal(5,2) DEFAULT NULL,
  `circ_panturrilha` decimal(5,2) DEFAULT NULL,
  `dc_tricipital` decimal(5,2) DEFAULT NULL,
  `dc_subescapular` decimal(5,2) DEFAULT NULL,
  `dc_abdominal` decimal(5,2) DEFAULT NULL,
  `dc_suprailiaca` decimal(5,2) DEFAULT NULL,
  `dc_coxa` decimal(5,2) DEFAULT NULL,
  `pa_sistolica` smallint(6) DEFAULT NULL,
  `pa_diastolica` smallint(6) DEFAULT NULL,
  `fc_repouso` tinyint(4) DEFAULT NULL,
  `flexibilidade` decimal(5,2) DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `avaliacoes`
--

INSERT INTO `avaliacoes` (`id`, `aluno_id`, `professor_id`, `data_avaliacao`, `peso`, `altura`, `imc`, `gordura_corporal`, `massa_muscular`, `circ_pescoco`, `circ_torax`, `circ_cintura`, `circ_quadril`, `circ_braco_d`, `circ_braco_e`, `circ_coxa_d`, `circ_coxa_e`, `circ_panturrilha`, `dc_tricipital`, `dc_subescapular`, `dc_abdominal`, `dc_suprailiaca`, `dc_coxa`, `pa_sistolica`, `pa_diastolica`, `fc_repouso`, `flexibilidade`, `observacoes`, `created_at`) VALUES
(1, 1, 2, '2025-01-10', 78.50, 1.78, 24.78, 16.20, 62.10, NULL, 100.00, 80.00, 95.00, 36.00, NULL, 58.00, NULL, 37.00, 12.00, NULL, 18.00, NULL, NULL, 120, 80, 65, NULL, 'Aluno em boa forma, foco em hipertrofia', '2026-07-13 12:31:42'),
(2, 1, 2, '2025-04-10', 80.20, 1.78, 25.32, 15.10, 65.30, NULL, 102.00, 79.00, 96.00, 37.50, NULL, 59.00, NULL, 37.50, 10.50, NULL, 15.50, NULL, NULL, 118, 78, 62, NULL, 'Evolução positiva em massa muscular', '2026-07-13 12:31:42'),
(3, 2, 2, '2025-01-15', 65.00, 1.65, 23.88, 28.50, 42.80, NULL, 90.00, 72.00, 98.00, 29.00, NULL, 56.00, NULL, 35.00, 22.00, NULL, 28.00, NULL, NULL, 115, 75, 70, NULL, 'Objetivo emagrecimento, iniciar aeróbico', '2026-07-13 12:31:42'),
(4, 2, 2, '2025-04-15', 62.50, 1.65, 22.96, 26.10, 43.20, NULL, 89.00, 70.00, 96.00, 29.50, NULL, 55.00, NULL, 35.00, 19.50, NULL, 24.00, NULL, NULL, 112, 74, 68, NULL, 'Boa evolução no emagrecimento', '2026-07-13 12:31:42'),
(5, 5, 2, '2025-02-01', 82.00, 1.80, 25.31, 14.50, 68.00, NULL, 104.00, 82.00, 97.00, 38.00, NULL, 60.00, NULL, 38.00, 10.00, NULL, 14.00, NULL, NULL, 125, 82, 60, NULL, 'Atleta experiente, manutenção', '2026-07-13 12:31:42'),
(6, 7, 2, '2025-02-10', 90.00, 1.75, 29.39, 22.00, 65.00, NULL, 108.00, 90.00, 105.00, 40.00, NULL, 64.00, NULL, 40.00, 18.00, NULL, 24.00, NULL, NULL, 130, 85, 68, NULL, 'Sobrepeso, foco em redução de gordura', '2026-07-13 12:31:42');

-- --------------------------------------------------------

--
-- Estrutura para tabela `categorias_financeiro`
--

CREATE TABLE `categorias_financeiro` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(80) NOT NULL,
  `tipo` enum('receita','despesa') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `categorias_financeiro`
--

INSERT INTO `categorias_financeiro` (`id`, `nome`, `tipo`) VALUES
(1, 'Mensalidade', 'receita'),
(2, 'Matrícula', 'receita'),
(3, 'Venda Produto', 'receita'),
(4, 'Personal', 'receita'),
(5, 'Outros', 'receita'),
(6, 'Aluguel', 'despesa'),
(7, 'Energia', 'despesa'),
(8, 'Água', 'despesa'),
(9, 'Salários', 'despesa'),
(10, 'Manutenção', 'despesa'),
(11, 'Marketing', 'despesa'),
(12, 'Equipamentos', 'despesa'),
(13, 'Limpeza', 'despesa'),
(14, 'Internet', 'despesa'),
(15, 'Outros', 'despesa');

-- --------------------------------------------------------

--
-- Estrutura para tabela `categorias_produto`
--

CREATE TABLE `categorias_produto` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `categorias_produto`
--

INSERT INTO `categorias_produto` (`id`, `nome`) VALUES
(1, 'Suplementos'),
(2, 'Acessórios'),
(3, 'Roupas'),
(4, 'Equipamentos'),
(5, 'Alimentação'),
(6, 'Higiene');

-- --------------------------------------------------------

--
-- Estrutura para tabela `exercicios`
--

CREATE TABLE `exercicios` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(120) NOT NULL,
  `grupo_muscular` varchar(80) DEFAULT NULL,
  `equipamento` varchar(80) DEFAULT NULL,
  `descricao` text DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `exercicios`
--

INSERT INTO `exercicios` (`id`, `nome`, `grupo_muscular`, `equipamento`, `descricao`, `video_url`) VALUES
(1, 'Supino Reto com Barra', 'Peito', 'Barra + Banco', NULL, NULL),
(2, 'Supino Inclinado com Halteres', 'Peito', 'Halteres + Banco', NULL, NULL),
(3, 'Crucifixo', 'Peito', 'Halteres + Banco', NULL, NULL),
(4, 'Crossover', 'Peito', 'Cabo', NULL, NULL),
(5, 'Flexão de Braço', 'Peito', 'Peso Corporal', NULL, NULL),
(6, 'Pullover', 'Peito', 'Halter + Banco', NULL, NULL),
(7, 'Puxada Frente', 'Costas', 'Polia Alta', NULL, NULL),
(8, 'Remada Curvada', 'Costas', 'Barra', NULL, NULL),
(9, 'Remada Unilateral', 'Costas', 'Halter + Banco', NULL, NULL),
(10, 'Levantamento Terra', 'Costas', 'Barra', NULL, NULL),
(11, 'Barra Fixa', 'Costas', 'Barra Fixa', NULL, NULL),
(12, 'Remada Cavalinho', 'Costas', 'Cabo', NULL, NULL),
(13, 'Desenvolvimento com Barra', 'Ombros', 'Barra', NULL, NULL),
(14, 'Elevação Lateral', 'Ombros', 'Halteres', NULL, NULL),
(15, 'Elevação Frontal', 'Ombros', 'Halter', NULL, NULL),
(16, 'Encolhimento de Ombros', 'Ombros', 'Barra/Halteres', NULL, NULL),
(17, 'Arnold Press', 'Ombros', 'Halteres', NULL, NULL),
(18, 'Rosca Direta', 'Bíceps', 'Barra', NULL, NULL),
(19, 'Rosca Alternada', 'Bíceps', 'Halteres', NULL, NULL),
(20, 'Rosca Concentrada', 'Bíceps', 'Halter', NULL, NULL),
(21, 'Rosca Scott', 'Bíceps', 'Barra/Halteres', NULL, NULL),
(22, 'Rosca Martelo', 'Bíceps', 'Halteres', NULL, NULL),
(23, 'Tríceps Testa', 'Tríceps', 'Barra/Halteres', NULL, NULL),
(24, 'Tríceps Pulley', 'Tríceps', 'Cabo', NULL, NULL),
(25, 'Tríceps Coice', 'Tríceps', 'Halter', NULL, NULL),
(26, 'Mergulho (Dip)', 'Tríceps', 'Paralelas', NULL, NULL),
(27, 'Tríceps Francês', 'Tríceps', 'Halteres', NULL, NULL),
(28, 'Agachamento Livre', 'Quadríceps', 'Barra', NULL, NULL),
(29, 'Leg Press 45°', 'Quadríceps', 'Máquina', NULL, NULL),
(30, 'Extensão de Pernas', 'Quadríceps', 'Máquina', NULL, NULL),
(31, 'Avanço (Lunge)', 'Quadríceps', 'Halteres', NULL, NULL),
(32, 'Hack Squat', 'Quadríceps', 'Máquina', NULL, NULL),
(33, 'Flexão de Joelhos', 'Posterior', 'Máquina', NULL, NULL),
(34, 'Mesa Flexora', 'Posterior', 'Máquina', NULL, NULL),
(35, 'Stiff', 'Posterior', 'Barra/Halteres', NULL, NULL),
(36, 'Cadeira Abdutora', 'Glúteos', 'Máquina', NULL, NULL),
(37, 'Hip Thrust', 'Glúteos', 'Barra + Banco', NULL, NULL),
(38, 'Glúteo no Cabo', 'Glúteos', 'Cabo', NULL, NULL),
(39, 'Panturrilha em Pé', 'Panturrilha', 'Máquina/Livre', NULL, NULL),
(40, 'Panturrilha Sentado', 'Panturrilha', 'Máquina', NULL, NULL),
(41, 'Abdominal Infra', 'Abdômen', 'Peso Corporal', NULL, NULL),
(42, 'Crunch', 'Abdômen', 'Peso Corporal', NULL, NULL),
(43, 'Prancha', 'Abdômen', 'Peso Corporal', NULL, NULL),
(44, 'Abdominal Oblíquo', 'Abdômen', 'Peso Corporal', NULL, NULL),
(45, 'Elevação de Pernas', 'Abdômen', 'Barra Fixa', NULL, NULL),
(46, 'Esteira', 'Cardio', 'Esteira', NULL, NULL),
(47, 'Bicicleta Ergométrica', 'Cardio', 'Bicicleta', NULL, NULL),
(48, 'Elíptico', 'Cardio', 'Elíptico', NULL, NULL),
(49, 'Burpee', 'Funcional', 'Peso Corporal', NULL, NULL),
(50, 'Polichinelo', 'Funcional', 'Peso Corporal', NULL, NULL),
(51, 'Mountain Climber', 'Funcional', 'Peso Corporal', NULL, NULL),
(52, 'Kettlebell Swing', 'Funcional', 'Kettlebell', NULL, NULL),
(53, 'Corda Naval', 'Funcional', 'Corda', NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `fichas_treino`
--

CREATE TABLE `fichas_treino` (
  `id` int(10) UNSIGNED NOT NULL,
  `aluno_id` int(10) UNSIGNED NOT NULL,
  `professor_id` int(10) UNSIGNED DEFAULT NULL,
  `nome` varchar(100) NOT NULL,
  `objetivo` varchar(100) DEFAULT NULL,
  `validade` date DEFAULT NULL,
  `ativa` tinyint(1) NOT NULL DEFAULT 1,
  `observacoes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `fichas_treino`
--

INSERT INTO `fichas_treino` (`id`, `aluno_id`, `professor_id`, `nome`, `objetivo`, `validade`, `ativa`, `observacoes`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'Ficha A – Peito e Tríceps', 'Hipertrofia', '2025-09-01', 1, 'Descanso de 60-90s entre séries', '2026-07-13 12:31:42', '2026-07-13 12:31:42'),
(2, 1, 2, 'Ficha B – Costas e Bíceps', 'Hipertrofia', '2025-09-01', 1, 'Foco em contração muscular', '2026-07-13 12:31:42', '2026-07-13 12:31:42'),
(3, 2, 2, 'Ficha Full Body', 'Emagrecimento', '2025-08-01', 1, 'Circuito com 30s de descanso', '2026-07-13 12:31:42', '2026-07-13 12:31:42'),
(4, 5, 2, 'Ficha Upper Body', 'Definição', '2025-10-01', 1, 'Alta repetição, carga moderada', '2026-07-13 12:31:42', '2026-07-13 12:31:42'),
(5, 7, 2, 'Ficha Lower Body', 'Hipertrofia', '2025-09-15', 1, 'Treino de pernas completo', '2026-07-13 12:31:42', '2026-07-13 12:31:42');

-- --------------------------------------------------------

--
-- Estrutura para tabela `ficha_exercicios`
--

CREATE TABLE `ficha_exercicios` (
  `id` int(10) UNSIGNED NOT NULL,
  `ficha_id` int(10) UNSIGNED NOT NULL,
  `exercicio_id` int(10) UNSIGNED NOT NULL,
  `serie` varchar(20) DEFAULT NULL,
  `repeticoes` varchar(20) DEFAULT NULL,
  `carga` varchar(20) DEFAULT NULL,
  `descanso` varchar(20) DEFAULT NULL,
  `tecnica` varchar(80) DEFAULT NULL,
  `ordem` tinyint(3) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `ficha_exercicios`
--

INSERT INTO `ficha_exercicios` (`id`, `ficha_id`, `exercicio_id`, `serie`, `repeticoes`, `carga`, `descanso`, `tecnica`, `ordem`) VALUES
(1, 1, 1, '4', '8-10', '60kg', '90s', NULL, 1),
(2, 1, 2, '3', '10-12', '30kg', '60s', NULL, 2),
(3, 1, 3, '3', '12', '22kg', '60s', NULL, 3),
(4, 1, 4, '3', '15', '25kg', '45s', NULL, 4),
(5, 1, 24, '4', '12', '35kg', '60s', NULL, 5),
(6, 1, 25, '3', '15', '25kg', '45s', NULL, 6),
(7, 1, 26, '3', 'falha', '–', '60s', NULL, 7),
(8, 2, 7, '4', '10', '55kg', '90s', NULL, 1),
(9, 2, 8, '4', '8-10', '50kg', '90s', NULL, 2),
(10, 2, 9, '3', '12', '26kg', '60s', NULL, 3),
(11, 2, 11, '3', 'falha', '–', '60s', NULL, 4),
(12, 2, 18, '4', '12', '20kg', '60s', NULL, 5),
(13, 2, 19, '3', '15', '14kg', '45s', NULL, 6),
(14, 3, 28, '3', '15', '80kg', '45s', NULL, 1),
(15, 3, 1, '3', '15', '40kg', '45s', NULL, 2),
(16, 3, 7, '3', '15', '40kg', '45s', NULL, 3),
(17, 3, 14, '3', '15', '10kg', '45s', NULL, 4),
(18, 3, 41, '3', '20', '–', '30s', NULL, 5),
(19, 3, 43, '3', '30s', '–', '30s', NULL, 6);

-- --------------------------------------------------------

--
-- Estrutura para tabela `interacoes`
--

CREATE TABLE `interacoes` (
  `id` int(10) UNSIGNED NOT NULL,
  `aluno_id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `tipo` enum('ligacao','whatsapp','email','presencial','nota','aniversario','renovacao') NOT NULL,
  `descricao` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `interacoes`
--

INSERT INTO `interacoes` (`id`, `aluno_id`, `usuario_id`, `tipo`, `descricao`, `created_at`) VALUES
(1, 2, 3, 'whatsapp', 'Lembrete de vencimento de matrícula enviado. Aluna confirmou renovação.', '2026-07-08 12:31:42'),
(2, 13, 3, 'ligacao', 'Aluno não renovou plano em fevereiro. Tentativa de contato por telefone – não atendeu.', '2026-06-28 12:31:42'),
(3, 13, 1, 'whatsapp', 'Mensagem enviada com oferta especial de retorno: 20% de desconto no plano trimestral.', '2026-07-03 12:31:42'),
(4, 18, 3, 'ligacao', 'Contato para verificar situação da suspensão. Aluna solicitou reativação para agosto.', '2026-07-10 12:31:42'),
(5, 5, 3, 'presencial', 'Aluno interessado em contratar personal training 2x por semana.', '2026-07-11 12:31:42'),
(6, 7, 1, 'nota', 'Aluno relatou dor no ombro direito. Orientado a consultar ortopedista antes de retornar.', '2026-07-12 12:31:42'),
(7, 1, 3, 'whatsapp', 'Parabéns pelo aniversário enviado.', '2026-06-13 12:31:42'),
(8, 4, 3, 'email', 'Email com dicas de nutrição enviado conforme solicitação da aluna.', '2026-07-06 12:31:42');

-- --------------------------------------------------------

--
-- Estrutura para tabela `lancamentos`
--

CREATE TABLE `lancamentos` (
  `id` int(10) UNSIGNED NOT NULL,
  `tipo` enum('receita','despesa') NOT NULL,
  `categoria_id` int(10) UNSIGNED NOT NULL,
  `descricao` varchar(255) NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `data_venc` date NOT NULL,
  `data_pag` date DEFAULT NULL,
  `status` enum('pendente','pago','cancelado','vencido') NOT NULL DEFAULT 'pendente',
  `forma_pag` enum('dinheiro','cartao_credito','cartao_debito','pix','boleto','transferencia') DEFAULT NULL,
  `aluno_id` int(10) UNSIGNED DEFAULT NULL,
  `matricula_id` int(10) UNSIGNED DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `lancamentos`
--

INSERT INTO `lancamentos` (`id`, `tipo`, `categoria_id`, `descricao`, `valor`, `data_venc`, `data_pag`, `status`, `forma_pag`, `aluno_id`, `matricula_id`, `observacoes`, `created_at`, `updated_at`) VALUES
(1, 'receita', 1, 'Mensalidade – Lucas Mendes', 119.90, '2025-05-01', '2025-05-02', 'pago', 'pix', 1, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(2, 'receita', 1, 'Mensalidade – Mariana Souza', 119.90, '2025-05-01', '2025-05-01', 'pago', 'dinheiro', 2, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(3, 'receita', 1, 'Mensalidade – Pedro Alves', 119.90, '2025-05-01', '2025-05-03', 'pago', 'cartao_debito', 3, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(4, 'receita', 1, 'Mensalidade – Juliana Castro', 119.90, '2025-05-05', '2025-05-05', 'pago', 'pix', 4, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(5, 'receita', 1, 'Mensalidade – Rafael Lima', 899.90, '2025-05-01', '2025-05-01', 'pago', 'transferencia', 5, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(6, 'receita', 1, 'Mensalidade – Camila Ferreira', 119.90, '2025-05-05', '2025-05-06', 'pago', 'dinheiro', 6, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(7, 'receita', 1, 'Mensalidade – Bruno Santos', 299.90, '2025-05-01', '2025-05-02', 'pago', 'pix', 7, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(8, 'receita', 1, 'Mensalidade – Fernanda Rocha', 119.90, '2025-05-15', '2025-05-15', 'pago', 'cartao_credito', 8, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(9, 'receita', 1, 'Mensalidade – Diego Martins', 539.90, '2025-05-01', '2025-05-01', 'pago', 'transferencia', 9, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(10, 'receita', 1, 'Mensalidade – Thais Oliveira', 119.90, '2025-05-01', '2025-05-04', 'pago', 'pix', 10, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(11, 'despesa', 6, 'Aluguel maio', 2500.00, '2025-05-05', '2025-05-05', 'pago', 'transferencia', NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(12, 'despesa', 7, 'Energia elétrica maio', 480.00, '2025-05-10', '2025-05-10', 'pago', 'boleto', NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(13, 'despesa', 8, 'Água maio', 95.00, '2025-05-12', '2025-05-12', 'pago', 'boleto', NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(14, 'despesa', 9, 'Salário recepcionista', 1800.00, '2025-05-30', '2025-05-30', 'pago', 'transferencia', NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(15, 'despesa', 9, 'Salário professor', 2200.00, '2025-05-30', '2025-05-30', 'pago', 'transferencia', NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(16, 'despesa', 13, 'Material de limpeza', 180.00, '2025-05-15', '2025-05-16', 'pago', 'dinheiro', NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(17, 'despesa', 14, 'Internet fibra', 150.00, '2025-05-08', '2025-05-08', 'pago', '', NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(18, 'receita', 1, 'Mensalidade – Lucas Mendes', 119.90, '2025-06-01', '2025-06-02', 'pago', 'pix', 1, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(19, 'receita', 1, 'Mensalidade – Mariana Souza', 119.90, '2025-06-01', '2025-06-01', 'pago', 'dinheiro', 2, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(20, 'receita', 1, 'Mensalidade – Pedro Alves', 119.90, '2025-06-01', '2025-06-01', 'pago', 'pix', 3, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(21, 'receita', 1, 'Mensalidade – Juliana Castro', 119.90, '2025-06-05', '2025-06-05', 'pago', 'cartao_debito', 4, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(22, 'receita', 1, 'Mensalidade – Camila Ferreira', 119.90, '2025-06-05', '2025-06-06', 'pago', 'dinheiro', 6, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(23, 'receita', 1, 'Mensalidade – Bruno Santos', 299.90, '2025-06-01', '2025-06-03', 'pago', 'pix', 7, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(24, 'receita', 1, 'Mensalidade – Fernanda Rocha', 119.90, '2025-06-15', '2025-06-15', 'pago', 'pix', 8, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(25, 'receita', 1, 'Mensalidade – Thais Oliveira', 119.90, '2025-06-01', '2025-06-02', 'pago', 'pix', 10, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(26, 'receita', 1, 'Mensalidade – Rodrigo Pereira', 299.90, '2025-06-10', '2025-06-10', 'pago', 'transferencia', 11, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(27, 'receita', 1, 'Mensalidade – Isabela Nunes', 119.90, '2025-06-15', '2025-06-15', 'pago', 'dinheiro', 12, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(28, 'receita', 3, 'Venda whey protein – Loja', 89.90, '2025-06-10', '2025-06-10', 'pago', 'dinheiro', NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(29, 'receita', 3, 'Venda coqueteleira – Loja', 35.00, '2025-06-12', '2025-06-12', 'pago', 'pix', NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(30, 'receita', 4, 'Personal – Rafael Lima', 250.00, '2025-06-15', '2025-06-15', 'pago', 'pix', 5, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(31, 'despesa', 6, 'Aluguel junho', 2500.00, '2025-06-05', '2025-06-05', 'pago', 'transferencia', NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(32, 'despesa', 7, 'Energia elétrica junho', 510.00, '2025-06-10', '2025-06-10', 'pago', 'boleto', NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(33, 'despesa', 8, 'Água junho', 98.00, '2025-06-12', '2025-06-12', 'pago', 'boleto', NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(34, 'despesa', 9, 'Salário recepcionista', 1800.00, '2025-06-30', '2025-06-30', 'pago', 'transferencia', NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(35, 'despesa', 9, 'Salário professor', 2200.00, '2025-06-30', '2025-06-30', 'pago', 'transferencia', NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(36, 'despesa', 11, 'Marketing – Instagram Ads', 300.00, '2025-06-20', '2025-06-20', 'pago', 'cartao_credito', NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(37, 'receita', 1, 'Mensalidade – Lucas Mendes', 119.90, '2025-07-01', NULL, 'pendente', NULL, 1, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(38, 'receita', 1, 'Mensalidade – Mariana Souza', 119.90, '2025-07-01', NULL, 'pendente', NULL, 2, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(39, 'receita', 1, 'Mensalidade – Juliana Castro', 119.90, '2025-07-05', NULL, 'pendente', NULL, 4, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(40, 'receita', 1, 'Mensalidade – Camila Ferreira', 119.90, '2025-07-05', NULL, 'pendente', NULL, 6, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(41, 'receita', 1, 'Mensalidade – Fernanda Rocha', 119.90, '2025-07-15', NULL, 'pendente', NULL, 8, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(42, 'receita', 1, 'Mensalidade – Thais Oliveira', 119.90, '2025-07-01', '2025-07-02', 'pago', 'pix', 10, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(43, 'receita', 1, 'Mensalidade – Isabela Nunes', 119.90, '2025-07-15', NULL, 'pendente', NULL, 12, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(44, 'receita', 1, 'Mensalidade – André Barbosa', 119.90, '2025-07-05', '2025-07-05', 'pago', 'dinheiro', 15, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(45, 'receita', 1, 'Mensalidade – Felipe Nascimento', 539.90, '2025-07-01', '2025-07-01', 'pago', 'pix', 17, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(46, 'receita', 1, 'Mensalidade – Henrique Dias', 119.90, '2025-07-01', NULL, 'pendente', NULL, 19, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(47, 'despesa', 6, 'Aluguel julho', 2500.00, '2025-07-05', NULL, 'pendente', NULL, NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(48, 'despesa', 7, 'Energia elétrica julho', 520.00, '2025-07-10', NULL, 'pendente', NULL, NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(49, 'despesa', 8, 'Água julho', 100.00, '2025-07-12', NULL, 'pendente', NULL, NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(50, 'despesa', 9, 'Salário recepcionista', 1800.00, '2025-07-31', NULL, 'pendente', NULL, NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(51, 'despesa', 9, 'Salário professor', 2200.00, '2025-07-31', NULL, 'pendente', NULL, NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(52, 'despesa', 10, 'Manutenção esteiras', 350.00, '2025-07-08', '2025-07-08', 'pago', 'dinheiro', NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(53, 'despesa', 12, 'Compra de anilhas', 890.00, '2025-07-15', NULL, 'pendente', NULL, NULL, NULL, NULL, '2026-07-13 12:31:41', '2026-07-13 12:31:41'),
(54, 'despesa', 6, 'aluguel', 1000.00, '2026-07-14', '2026-07-14', 'pago', '', NULL, NULL, '', '2026-07-14 20:24:10', '2026-07-14 20:24:35');

-- --------------------------------------------------------

--
-- Estrutura para tabela `matriculas`
--

CREATE TABLE `matriculas` (
  `id` int(10) UNSIGNED NOT NULL,
  `aluno_id` int(10) UNSIGNED NOT NULL,
  `plano_id` int(10) UNSIGNED NOT NULL,
  `data_inicio` date NOT NULL,
  `data_fim` date NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `desconto` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('ativa','vencida','cancelada','suspensa') NOT NULL DEFAULT 'ativa',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `matriculas`
--

INSERT INTO `matriculas` (`id`, `aluno_id`, `plano_id`, `data_inicio`, `data_fim`, `valor`, `desconto`, `status`, `created_at`) VALUES
(1, 1, 1, '2025-06-01', '2025-07-01', 119.90, 0.00, 'ativa', '2026-07-13 12:31:41'),
(2, 2, 2, '2025-04-01', '2025-07-01', 299.90, 0.00, 'ativa', '2026-07-13 12:31:41'),
(3, 3, 3, '2025-01-15', '2025-07-15', 539.90, 0.00, 'ativa', '2026-07-13 12:31:41'),
(4, 4, 1, '2025-06-20', '2025-07-20', 119.90, 0.00, 'ativa', '2026-07-13 12:31:41'),
(5, 5, 4, '2025-01-01', '2026-01-01', 899.90, 0.00, 'ativa', '2026-07-13 12:31:41'),
(6, 6, 1, '2025-06-05', '2025-07-05', 119.90, 0.00, 'ativa', '2026-07-13 12:31:41'),
(7, 7, 2, '2025-05-01', '2025-08-01', 299.90, 0.00, 'ativa', '2026-07-13 12:31:41'),
(8, 8, 1, '2025-06-15', '2025-07-15', 119.90, 0.00, 'ativa', '2026-07-13 12:31:41'),
(9, 9, 3, '2025-02-01', '2025-08-01', 539.90, 0.00, 'ativa', '2026-07-13 12:31:41'),
(10, 10, 1, '2025-06-01', '2025-07-01', 119.90, 0.00, 'ativa', '2026-07-13 12:31:41'),
(11, 11, 2, '2025-05-10', '2025-08-10', 299.90, 0.00, 'ativa', '2026-07-13 12:31:41'),
(12, 12, 1, '2025-06-15', '2025-07-15', 119.90, 0.00, 'ativa', '2026-07-13 12:31:41'),
(13, 13, 1, '2025-01-08', '2025-02-08', 119.90, 0.00, 'vencida', '2026-07-13 12:31:41'),
(14, 14, 4, '2025-04-01', '2026-04-01', 899.90, 0.00, 'ativa', '2026-07-13 12:31:41'),
(15, 15, 1, '2025-06-05', '2025-07-05', 119.90, 0.00, 'ativa', '2026-07-13 12:31:41'),
(16, 16, 2, '2025-04-10', '2025-07-10', 299.90, 0.00, 'ativa', '2026-07-13 12:31:41'),
(17, 17, 3, '2025-03-01', '2025-09-01', 539.90, 0.00, 'ativa', '2026-07-13 12:31:41'),
(18, 18, 1, '2025-02-20', '2025-03-20', 119.90, 0.00, 'suspensa', '2026-07-13 12:31:41'),
(19, 19, 1, '2025-06-01', '2025-07-01', 119.90, 0.00, 'ativa', '2026-07-13 12:31:41'),
(20, 20, 2, '2025-05-05', '2025-08-05', 299.90, 0.00, 'ativa', '2026-07-13 12:31:41');

-- --------------------------------------------------------

--
-- Estrutura para tabela `modalidades`
--

CREATE TABLE `modalidades` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(80) NOT NULL,
  `cor` varchar(7) NOT NULL DEFAULT '#6C63FF'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `modalidades`
--

INSERT INTO `modalidades` (`id`, `nome`, `cor`) VALUES
(1, 'Musculação', '#6366f1'),
(2, 'CrossFit', '#f97316'),
(3, 'Yoga', '#10b981'),
(4, 'Spinning', '#3b82f6'),
(5, 'Pilates', '#ec4899'),
(6, 'Funcional', '#f59e0b');

-- --------------------------------------------------------

--
-- Estrutura para tabela `notificacoes`
--

CREATE TABLE `notificacoes` (
  `id` int(10) UNSIGNED NOT NULL,
  `aluno_id` int(10) UNSIGNED NOT NULL,
  `tipo` enum('vencimento','aniversario','inatividade','avaliacao','custom') NOT NULL,
  `mensagem` text NOT NULL,
  `enviada` tinyint(1) NOT NULL DEFAULT 0,
  `data_envio` datetime DEFAULT NULL,
  `canal` enum('whatsapp','email','sms') NOT NULL DEFAULT 'whatsapp',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `planos`
--

CREATE TABLE `planos` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `valor` decimal(10,2) NOT NULL,
  `duracao_dias` smallint(5) UNSIGNED NOT NULL DEFAULT 30,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `planos`
--

INSERT INTO `planos` (`id`, `nome`, `descricao`, `valor`, `duracao_dias`, `ativo`, `created_at`) VALUES
(1, 'Mensal', 'Acesso ilimitado por 30 dias', 119.90, 30, 1, '2026-07-13 12:31:40'),
(2, 'Trimestral', 'Acesso ilimitado por 90 dias', 299.90, 90, 1, '2026-07-13 12:31:40'),
(3, 'Semestral', 'Acesso ilimitado por 180 dias', 539.90, 180, 1, '2026-07-13 12:31:40'),
(4, 'Anual', 'Acesso ilimitado por 365 dias – melhor custo', 899.90, 365, 1, '2026-07-13 12:31:40'),
(5, 'Diária', 'Acesso avulso por 1 dia', 25.00, 1, 1, '2026-07-13 12:31:40');

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos`
--

CREATE TABLE `produtos` (
  `id` int(10) UNSIGNED NOT NULL,
  `categoria_id` int(10) UNSIGNED NOT NULL,
  `codigo` varchar(30) DEFAULT NULL,
  `nome` varchar(120) NOT NULL,
  `descricao` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `preco_custo` decimal(10,2) NOT NULL DEFAULT 0.00,
  `preco_venda` decimal(10,2) NOT NULL,
  `estoque` int(11) NOT NULL DEFAULT 0,
  `estoque_min` int(11) NOT NULL DEFAULT 5,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `produtos`
--

INSERT INTO `produtos` (`id`, `categoria_id`, `codigo`, `nome`, `descricao`, `foto`, `preco_custo`, `preco_venda`, `estoque`, `estoque_min`, `ativo`, `created_at`, `updated_at`) VALUES
(1, 1, 'SUP001', 'Whey Protein 900g – Chocolate', 'Proteína do soro do leite, 30g de proteína por dose', NULL, 65.00, 129.90, 25, 5, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(2, 1, 'SUP002', 'Whey Protein 900g – Baunilha', 'Proteína do soro do leite, 30g de proteína por dose', NULL, 65.00, 129.90, 18, 5, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(3, 1, 'SUP003', 'Creatina 300g', 'Creatina monohidratada pura, melhora força e potência', NULL, 35.00, 69.90, 30, 5, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(4, 1, 'SUP004', 'BCAA 240 cápsulas', 'Aminoácidos essenciais para recuperação muscular', NULL, 28.00, 59.90, 22, 5, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(5, 1, 'SUP005', 'Pré-Treino 300g', 'Energia e foco para o treino', NULL, 42.00, 89.90, 12, 5, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(6, 1, 'SUP006', 'Glutamina 300g', 'Recuperação muscular e imunidade', NULL, 30.00, 64.90, 15, 5, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(7, 1, 'SUP007', 'Hipercalórico 3kg', 'Ganho de massa muscular e calórico', NULL, 55.00, 99.90, 8, 3, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(8, 1, 'SUP008', 'Colágeno Hidrolisado 300g', 'Articulações e pele saudável', NULL, 22.00, 49.90, 20, 5, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(9, 2, 'ACE001', 'Coqueteleira 700ml', 'Coqueteleira com mola e tela interna', NULL, 8.00, 29.90, 40, 10, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(10, 2, 'ACE002', 'Luva de Musculação', 'Luva com suporte de pulso para treino pesado', NULL, 15.00, 45.90, 25, 5, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(11, 2, 'ACE003', 'Cinto Musculação', 'Cinto de couro para levantamentos pesados', NULL, 35.00, 89.90, 10, 3, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(12, 2, 'ACE004', 'Elástico Resistência (kit 5)', 'Kit com 5 elásticos de resistências variadas', NULL, 18.00, 59.90, 20, 5, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(13, 2, 'ACE005', 'Toalha Microfibra', 'Toalha esportiva de secagem rápida 50x100cm', NULL, 12.00, 34.90, 35, 10, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(14, 2, 'ACE006', 'Garrafa Squeeze 600ml', 'Garrafa esportiva com bico dosador', NULL, 6.00, 19.90, 50, 10, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(15, 3, 'ROU001', 'Camiseta Dry-Fit P', 'Camiseta esportiva com tecnologia de secagem rápida', NULL, 18.00, 49.90, 15, 5, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(16, 3, 'ROU002', 'Camiseta Dry-Fit M', 'Camiseta esportiva com tecnologia de secagem rápida', NULL, 18.00, 49.90, 20, 5, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(17, 3, 'ROU003', 'Camiseta Dry-Fit G', 'Camiseta esportiva com tecnologia de secagem rápida', NULL, 18.00, 49.90, 12, 5, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(18, 3, 'ROU004', 'Shorts Treino M', 'Short esportivo com bolso lateral', NULL, 22.00, 69.90, 18, 5, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(19, 3, 'ROU005', 'Legging Feminina P', 'Legging compressão alta com cintura franzida', NULL, 28.00, 89.90, 10, 3, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(20, 3, 'ROU006', 'Legging Feminina M', 'Legging compressão alta com cintura franzida', NULL, 28.00, 89.90, 14, 3, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(21, 5, 'ALI001', 'Barra de Proteína', 'Barra com 20g de proteína e baixo açúcar', NULL, 4.50, 12.90, 60, 15, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(22, 5, 'ALI002', 'Isotônico 500ml', 'Bebida isotônica para reposição de eletrólitos', NULL, 3.00, 8.90, 48, 12, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(23, 5, 'ALI003', 'Água de Coco 330ml', 'Água de coco natural gelada', NULL, 2.50, 6.90, 36, 10, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(24, 6, 'HIG001', 'Desodorante Esportivo', 'Desodorante roll-on antitranspirante 50ml', NULL, 5.00, 15.90, 20, 5, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43'),
(25, 6, 'HIG002', 'Creme Muscular – Bio', 'Creme para alívio de dores musculares pós-treino', NULL, 12.00, 34.90, 12, 3, 1, '2026-07-13 12:31:43', '2026-07-13 12:31:43');

-- --------------------------------------------------------

--
-- Estrutura para tabela `turmas`
--

CREATE TABLE `turmas` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `modalidade_id` int(10) UNSIGNED NOT NULL,
  `professor_id` int(10) UNSIGNED DEFAULT NULL,
  `vagas` tinyint(3) UNSIGNED NOT NULL DEFAULT 20,
  `dias_semana` varchar(20) NOT NULL COMMENT '1=Seg,2=Ter,3=Qua,4=Qui,5=Sex,6=Sáb,7=Dom',
  `horario_ini` time NOT NULL,
  `horario_fim` time NOT NULL,
  `sala` varchar(50) DEFAULT NULL,
  `ativa` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `turmas`
--

INSERT INTO `turmas` (`id`, `nome`, `modalidade_id`, `professor_id`, `vagas`, `dias_semana`, `horario_ini`, `horario_fim`, `sala`, `ativa`, `created_at`) VALUES
(1, 'Musculação Manhã A', 1, 2, 30, '1,2,3,4,5', '06:00:00', '07:00:00', 'Sala Principal', 1, '2026-07-13 12:31:41'),
(2, 'Musculação Tarde', 1, 2, 30, '1,2,3,4,5', '16:00:00', '17:00:00', 'Sala Principal', 1, '2026-07-13 12:31:41'),
(3, 'CrossFit Turma 1', 2, 2, 15, '1,3,5', '07:00:00', '08:00:00', 'Sala CrossFit', 1, '2026-07-13 12:31:41'),
(4, 'CrossFit Turma 2', 2, 2, 15, '2,4,6', '08:00:00', '09:00:00', 'Sala CrossFit', 1, '2026-07-13 12:31:41'),
(5, 'Yoga Manhã', 3, NULL, 20, '1,3,5', '09:00:00', '10:00:00', 'Sala Yoga', 1, '2026-07-13 12:31:41'),
(6, 'Yoga Noturno', 3, NULL, 20, '2,4', '19:00:00', '20:00:00', 'Sala Yoga', 1, '2026-07-13 12:31:41'),
(7, 'Spinning Intenso', 4, 2, 20, '1,3,5', '06:30:00', '07:30:00', 'Sala Spinning', 1, '2026-07-13 12:31:41'),
(8, 'Pilates Iniciante', 5, NULL, 12, '2,4,6', '10:00:00', '11:00:00', 'Sala Pilates', 1, '2026-07-13 12:31:41'),
(9, 'Funcional Turma A', 6, 2, 18, '1,3,5', '18:00:00', '19:00:00', 'Área Externa', 1, '2026-07-13 12:31:41'),
(10, 'Funcional Turma B', 6, 2, 18, '2,4,6', '18:00:00', '19:00:00', 'Área Externa', 1, '2026-07-13 12:31:41');

-- --------------------------------------------------------

--
-- Estrutura para tabela `turma_alunos`
--

CREATE TABLE `turma_alunos` (
  `turma_id` int(10) UNSIGNED NOT NULL,
  `aluno_id` int(10) UNSIGNED NOT NULL,
  `data_inscricao` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `turma_alunos`
--

INSERT INTO `turma_alunos` (`turma_id`, `aluno_id`, `data_inscricao`) VALUES
(1, 1, '2025-01-05'),
(1, 3, '2025-01-15'),
(1, 5, '2025-02-01'),
(1, 7, '2025-02-10'),
(1, 9, '2025-03-01'),
(1, 11, '2025-03-10'),
(1, 15, '2025-04-05'),
(1, 17, '2025-04-15'),
(1, 19, '2025-05-01'),
(2, 2, '2025-01-10'),
(2, 4, '2025-01-20'),
(2, 6, '2025-02-05'),
(2, 8, '2025-02-15'),
(2, 12, '2025-03-15'),
(3, 1, '2025-02-01'),
(3, 5, '2025-02-01'),
(3, 16, '2025-04-10'),
(3, 17, '2025-04-15'),
(5, 2, '2025-01-10'),
(5, 10, '2025-03-05'),
(5, 14, '2025-04-01'),
(5, 20, '2025-05-05'),
(6, 8, '2025-02-15'),
(6, 18, '2025-02-20'),
(7, 3, '2025-01-15'),
(7, 9, '2025-03-01'),
(7, 11, '2025-03-10'),
(9, 4, '2025-01-20'),
(9, 6, '2025-02-05'),
(9, 7, '2025-02-10'),
(9, 15, '2025-04-05'),
(10, 12, '2025-03-15'),
(10, 14, '2025-04-01'),
(10, 19, '2025-05-01'),
(10, 20, '2025-05-05');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `perfil` enum('admin','recepcionista','professor','financeiro') NOT NULL DEFAULT 'recepcionista',
  `avatar` varchar(255) DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `perfil`, `avatar`, `ativo`, `created_at`, `updated_at`) VALUES
(1, 'Administrador', 'admin@gymerp.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, 1, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(2, 'Carlos Oliveira', 'carlos@gymerp.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'professor', NULL, 1, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(3, 'Ana Beatriz', 'ana@gymerp.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'recepcionista', NULL, 1, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(4, 'Fernanda Costa', 'fernanda@gymerp.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'financeiro', NULL, 1, '2026-07-13 12:31:40', '2026-07-13 12:31:40'),
(5, 'teste', 'm@gymerp.com', '$2y$10$t0AVS32.CQHiemVfEszJLuW1DAM8yr79OA1jUWSNWV27PnvINOEFG', 'recepcionista', NULL, 1, '2026-07-13 16:19:30', '2026-07-13 16:19:30');

-- --------------------------------------------------------

--
-- Estrutura para tabela `vendas`
--

CREATE TABLE `vendas` (
  `id` int(10) UNSIGNED NOT NULL,
  `aluno_id` int(10) UNSIGNED DEFAULT NULL,
  `usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `desconto` decimal(10,2) NOT NULL DEFAULT 0.00,
  `forma_pag` enum('dinheiro','cartao_credito','cartao_debito','pix','boleto') NOT NULL DEFAULT 'dinheiro',
  `status` enum('finalizada','cancelada','pendente') NOT NULL DEFAULT 'finalizada',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `vendas`
--

INSERT INTO `vendas` (`id`, `aluno_id`, `usuario_id`, `total`, `desconto`, `forma_pag`, `status`, `created_at`) VALUES
(1, 1, 3, 159.80, 0.00, 'pix', 'finalizada', '2026-07-08 12:31:43'),
(2, 5, 3, 89.90, 0.00, 'dinheiro', 'finalizada', '2026-07-09 12:31:43'),
(3, 7, 3, 199.80, 10.00, 'cartao_credito', 'finalizada', '2026-07-10 12:31:43'),
(4, NULL, 3, 21.80, 0.00, 'dinheiro', 'finalizada', '2026-07-11 12:31:43'),
(5, 2, 3, 49.90, 0.00, 'pix', 'finalizada', '2026-07-12 12:31:43');

-- --------------------------------------------------------

--
-- Estrutura para tabela `venda_itens`
--

CREATE TABLE `venda_itens` (
  `id` int(10) UNSIGNED NOT NULL,
  `venda_id` int(10) UNSIGNED NOT NULL,
  `produto_id` int(10) UNSIGNED NOT NULL,
  `quantidade` smallint(6) NOT NULL DEFAULT 1,
  `preco_unit` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `venda_itens`
--

INSERT INTO `venda_itens` (`id`, `venda_id`, `produto_id`, `quantidade`, `preco_unit`, `subtotal`) VALUES
(1, 1, 1, 1, 129.90, 129.90),
(2, 1, 9, 1, 29.90, 29.90),
(3, 2, 1, 1, 89.90, 89.90),
(4, 3, 2, 1, 129.90, 129.90),
(5, 3, 3, 1, 69.90, 69.90),
(6, 4, 21, 1, 12.90, 12.90),
(7, 4, 22, 1, 8.90, 8.90),
(8, 5, 17, 1, 49.90, 49.90);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `acessos`
--
ALTER TABLE `acessos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_acesso_aluno` (`aluno_id`);

--
-- Índices de tabela `alunos`
--
ALTER TABLE `alunos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD KEY `fk_aluno_indicacao` (`indicado_por`);

--
-- Índices de tabela `avaliacoes`
--
ALTER TABLE `avaliacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_aval_aluno` (`aluno_id`),
  ADD KEY `fk_aval_prof` (`professor_id`);

--
-- Índices de tabela `categorias_financeiro`
--
ALTER TABLE `categorias_financeiro`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `categorias_produto`
--
ALTER TABLE `categorias_produto`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `exercicios`
--
ALTER TABLE `exercicios`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `fichas_treino`
--
ALTER TABLE `fichas_treino`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ficha_aluno` (`aluno_id`),
  ADD KEY `fk_ficha_prof` (`professor_id`);

--
-- Índices de tabela `ficha_exercicios`
--
ALTER TABLE `ficha_exercicios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_fe_ficha` (`ficha_id`),
  ADD KEY `fk_fe_exer` (`exercicio_id`);

--
-- Índices de tabela `interacoes`
--
ALTER TABLE `interacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_int_aluno` (`aluno_id`),
  ADD KEY `fk_int_usuario` (`usuario_id`);

--
-- Índices de tabela `lancamentos`
--
ALTER TABLE `lancamentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_lanc_cat` (`categoria_id`),
  ADD KEY `fk_lanc_aluno` (`aluno_id`),
  ADD KEY `fk_lanc_mat` (`matricula_id`);

--
-- Índices de tabela `matriculas`
--
ALTER TABLE `matriculas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_mat_aluno` (`aluno_id`),
  ADD KEY `fk_mat_plano` (`plano_id`);

--
-- Índices de tabela `modalidades`
--
ALTER TABLE `modalidades`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `notificacoes`
--
ALTER TABLE `notificacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notif_aluno` (`aluno_id`);

--
-- Índices de tabela `planos`
--
ALTER TABLE `planos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD KEY `fk_prod_cat` (`categoria_id`);

--
-- Índices de tabela `turmas`
--
ALTER TABLE `turmas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_turma_mod` (`modalidade_id`),
  ADD KEY `fk_turma_prof` (`professor_id`);

--
-- Índices de tabela `turma_alunos`
--
ALTER TABLE `turma_alunos`
  ADD PRIMARY KEY (`turma_id`,`aluno_id`),
  ADD KEY `fk_ta_aluno` (`aluno_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Índices de tabela `vendas`
--
ALTER TABLE `vendas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_venda_aluno` (`aluno_id`),
  ADD KEY `fk_venda_user` (`usuario_id`);

--
-- Índices de tabela `venda_itens`
--
ALTER TABLE `venda_itens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_vi_venda` (`venda_id`),
  ADD KEY `fk_vi_prod` (`produto_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `acessos`
--
ALTER TABLE `acessos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de tabela `alunos`
--
ALTER TABLE `alunos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de tabela `avaliacoes`
--
ALTER TABLE `avaliacoes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `categorias_financeiro`
--
ALTER TABLE `categorias_financeiro`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `categorias_produto`
--
ALTER TABLE `categorias_produto`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `exercicios`
--
ALTER TABLE `exercicios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT de tabela `fichas_treino`
--
ALTER TABLE `fichas_treino`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `ficha_exercicios`
--
ALTER TABLE `ficha_exercicios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de tabela `interacoes`
--
ALTER TABLE `interacoes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `lancamentos`
--
ALTER TABLE `lancamentos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT de tabela `matriculas`
--
ALTER TABLE `matriculas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de tabela `modalidades`
--
ALTER TABLE `modalidades`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `notificacoes`
--
ALTER TABLE `notificacoes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `planos`
--
ALTER TABLE `planos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de tabela `turmas`
--
ALTER TABLE `turmas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `vendas`
--
ALTER TABLE `vendas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `venda_itens`
--
ALTER TABLE `venda_itens`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `acessos`
--
ALTER TABLE `acessos`
  ADD CONSTRAINT `fk_acesso_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `alunos` (`id`);

--
-- Restrições para tabelas `alunos`
--
ALTER TABLE `alunos`
  ADD CONSTRAINT `fk_aluno_indicacao` FOREIGN KEY (`indicado_por`) REFERENCES `alunos` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `avaliacoes`
--
ALTER TABLE `avaliacoes`
  ADD CONSTRAINT `fk_aval_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `alunos` (`id`),
  ADD CONSTRAINT `fk_aval_prof` FOREIGN KEY (`professor_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `fichas_treino`
--
ALTER TABLE `fichas_treino`
  ADD CONSTRAINT `fk_ficha_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `alunos` (`id`),
  ADD CONSTRAINT `fk_ficha_prof` FOREIGN KEY (`professor_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `ficha_exercicios`
--
ALTER TABLE `ficha_exercicios`
  ADD CONSTRAINT `fk_fe_exer` FOREIGN KEY (`exercicio_id`) REFERENCES `exercicios` (`id`),
  ADD CONSTRAINT `fk_fe_ficha` FOREIGN KEY (`ficha_id`) REFERENCES `fichas_treino` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `interacoes`
--
ALTER TABLE `interacoes`
  ADD CONSTRAINT `fk_int_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `alunos` (`id`),
  ADD CONSTRAINT `fk_int_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `lancamentos`
--
ALTER TABLE `lancamentos`
  ADD CONSTRAINT `fk_lanc_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `alunos` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_lanc_cat` FOREIGN KEY (`categoria_id`) REFERENCES `categorias_financeiro` (`id`),
  ADD CONSTRAINT `fk_lanc_mat` FOREIGN KEY (`matricula_id`) REFERENCES `matriculas` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `matriculas`
--
ALTER TABLE `matriculas`
  ADD CONSTRAINT `fk_mat_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `alunos` (`id`),
  ADD CONSTRAINT `fk_mat_plano` FOREIGN KEY (`plano_id`) REFERENCES `planos` (`id`);

--
-- Restrições para tabelas `notificacoes`
--
ALTER TABLE `notificacoes`
  ADD CONSTRAINT `fk_notif_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `alunos` (`id`);

--
-- Restrições para tabelas `produtos`
--
ALTER TABLE `produtos`
  ADD CONSTRAINT `fk_prod_cat` FOREIGN KEY (`categoria_id`) REFERENCES `categorias_produto` (`id`);

--
-- Restrições para tabelas `turmas`
--
ALTER TABLE `turmas`
  ADD CONSTRAINT `fk_turma_mod` FOREIGN KEY (`modalidade_id`) REFERENCES `modalidades` (`id`),
  ADD CONSTRAINT `fk_turma_prof` FOREIGN KEY (`professor_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `turma_alunos`
--
ALTER TABLE `turma_alunos`
  ADD CONSTRAINT `fk_ta_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `alunos` (`id`),
  ADD CONSTRAINT `fk_ta_turma` FOREIGN KEY (`turma_id`) REFERENCES `turmas` (`id`);

--
-- Restrições para tabelas `vendas`
--
ALTER TABLE `vendas`
  ADD CONSTRAINT `fk_venda_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `alunos` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_venda_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `venda_itens`
--
ALTER TABLE `venda_itens`
  ADD CONSTRAINT `fk_vi_prod` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`),
  ADD CONSTRAINT `fk_vi_venda` FOREIGN KEY (`venda_id`) REFERENCES `vendas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
