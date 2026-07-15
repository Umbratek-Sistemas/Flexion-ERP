-- ============================================================
-- GymERP – Schema + Seed completo
-- Versão: 1.0 | Encoding: utf8mb4
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

CREATE DATABASE IF NOT EXISTS `gym_erp`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `gym_erp`;

-- ============================================================
-- TABELAS
-- ============================================================

DROP TABLE IF EXISTS `venda_itens`;
DROP TABLE IF EXISTS `vendas`;
DROP TABLE IF EXISTS `produtos`;
DROP TABLE IF EXISTS `categorias_produto`;
DROP TABLE IF EXISTS `notificacoes`;
DROP TABLE IF EXISTS `interacoes`;
DROP TABLE IF EXISTS `avaliacoes`;
DROP TABLE IF EXISTS `ficha_exercicios`;
DROP TABLE IF EXISTS `exercicios`;
DROP TABLE IF EXISTS `fichas_treino`;
DROP TABLE IF EXISTS `turma_alunos`;
DROP TABLE IF EXISTS `turmas`;
DROP TABLE IF EXISTS `modalidades`;
DROP TABLE IF EXISTS `acessos`;
DROP TABLE IF EXISTS `lancamentos`;
DROP TABLE IF EXISTS `categorias_financeiro`;
DROP TABLE IF EXISTS `matriculas`;
DROP TABLE IF EXISTS `planos`;
DROP TABLE IF EXISTS `alunos`;
DROP TABLE IF EXISTS `usuarios`;

-- ------------------------------------------------------------
-- usuarios
-- ------------------------------------------------------------
CREATE TABLE `usuarios` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nome`       VARCHAR(120) NOT NULL,
  `email`      VARCHAR(150) NOT NULL UNIQUE,
  `senha`      VARCHAR(255) NOT NULL,
  `perfil`     ENUM('admin','recepcionista','professor','financeiro') NOT NULL DEFAULT 'recepcionista',
  `avatar`     VARCHAR(255) DEFAULT NULL,
  `ativo`      TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- planos
-- ------------------------------------------------------------
CREATE TABLE `planos` (
  `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nome`         VARCHAR(100) NOT NULL,
  `descricao`    TEXT DEFAULT NULL,
  `valor`        DECIMAL(10,2) NOT NULL,
  `duracao_dias` SMALLINT UNSIGNED NOT NULL DEFAULT 30,
  `ativo`        TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`   DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- alunos
-- ------------------------------------------------------------
CREATE TABLE `alunos` (
  `id`               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `codigo`           VARCHAR(20) NOT NULL UNIQUE,
  `nome`             VARCHAR(150) NOT NULL,
  `cpf`              VARCHAR(14) DEFAULT NULL,
  `rg`               VARCHAR(20)  DEFAULT NULL,
  `data_nascimento`  DATE         DEFAULT NULL,
  `sexo`             ENUM('M','F','Outro') DEFAULT NULL,
  `telefone`         VARCHAR(20)  DEFAULT NULL,
  `email`            VARCHAR(150) DEFAULT NULL,
  `endereco`         VARCHAR(255) DEFAULT NULL,
  `cidade`           VARCHAR(100) DEFAULT NULL,
  `estado`           CHAR(2)      DEFAULT NULL,
  `cep`              VARCHAR(9)   DEFAULT NULL,
  `foto`             VARCHAR(255) DEFAULT NULL,
  `objetivo`         TEXT         DEFAULT NULL,
  `observacoes`      TEXT         DEFAULT NULL,
  `status`           ENUM('ativo','inativo','suspenso','cancelado') NOT NULL DEFAULT 'ativo',
  `data_matricula`   DATE         DEFAULT NULL,
  `indicado_por`     INT UNSIGNED DEFAULT NULL,
  `created_at`       DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at`       DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_aluno_indicacao` FOREIGN KEY (`indicado_por`) REFERENCES `alunos`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- matriculas
-- ------------------------------------------------------------
CREATE TABLE `matriculas` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `aluno_id`    INT UNSIGNED NOT NULL,
  `plano_id`    INT UNSIGNED NOT NULL,
  `data_inicio` DATE NOT NULL,
  `data_fim`    DATE NOT NULL,
  `valor`       DECIMAL(10,2) NOT NULL,
  `desconto`    DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `status`      ENUM('ativa','vencida','cancelada','suspensa') NOT NULL DEFAULT 'ativa',
  `created_at`  DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_mat_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `alunos`(`id`),
  CONSTRAINT `fk_mat_plano` FOREIGN KEY (`plano_id`) REFERENCES `planos`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- categorias_financeiro
-- ------------------------------------------------------------
CREATE TABLE `categorias_financeiro` (
  `id`   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nome` VARCHAR(80) NOT NULL,
  `tipo` ENUM('receita','despesa') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- lancamentos
-- ------------------------------------------------------------
CREATE TABLE `lancamentos` (
  `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `tipo`         ENUM('receita','despesa') NOT NULL,
  `categoria_id` INT UNSIGNED NOT NULL,
  `descricao`    VARCHAR(255) NOT NULL,
  `valor`        DECIMAL(10,2) NOT NULL,
  `data_venc`    DATE NOT NULL,
  `data_pag`     DATE DEFAULT NULL,
  `status`       ENUM('pendente','pago','cancelado','vencido') NOT NULL DEFAULT 'pendente',
  `forma_pag`    ENUM('dinheiro','cartao_credito','cartao_debito','pix','boleto','transferencia') DEFAULT NULL,
  `aluno_id`     INT UNSIGNED DEFAULT NULL,
  `matricula_id` INT UNSIGNED DEFAULT NULL,
  `observacoes`  TEXT DEFAULT NULL,
  `created_at`   DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_lanc_cat`   FOREIGN KEY (`categoria_id`) REFERENCES `categorias_financeiro`(`id`),
  CONSTRAINT `fk_lanc_aluno` FOREIGN KEY (`aluno_id`)     REFERENCES `alunos`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_lanc_mat`   FOREIGN KEY (`matricula_id`) REFERENCES `matriculas`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- acessos
-- ------------------------------------------------------------
CREATE TABLE `acessos` (
  `id`       BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `aluno_id` INT UNSIGNED NOT NULL,
  `entrada`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `saida`    DATETIME DEFAULT NULL,
  `canal`    ENUM('recepcao','catraca','app') NOT NULL DEFAULT 'recepcao',
  CONSTRAINT `fk_acesso_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `alunos`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- modalidades
-- ------------------------------------------------------------
CREATE TABLE `modalidades` (
  `id`   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nome` VARCHAR(80) NOT NULL,
  `cor`  VARCHAR(7)  NOT NULL DEFAULT '#6C63FF'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- turmas
-- ------------------------------------------------------------
CREATE TABLE `turmas` (
  `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nome`          VARCHAR(100) NOT NULL,
  `modalidade_id` INT UNSIGNED NOT NULL,
  `professor_id`  INT UNSIGNED DEFAULT NULL,
  `vagas`         TINYINT UNSIGNED NOT NULL DEFAULT 20,
  `dias_semana`   VARCHAR(20)  NOT NULL COMMENT '1=Seg,2=Ter,3=Qua,4=Qui,5=Sex,6=Sáb,7=Dom',
  `horario_ini`   TIME NOT NULL,
  `horario_fim`   TIME NOT NULL,
  `sala`          VARCHAR(50)  DEFAULT NULL,
  `ativa`         TINYINT(1)   NOT NULL DEFAULT 1,
  `created_at`    DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_turma_mod`  FOREIGN KEY (`modalidade_id`) REFERENCES `modalidades`(`id`),
  CONSTRAINT `fk_turma_prof` FOREIGN KEY (`professor_id`)  REFERENCES `usuarios`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- turma_alunos
-- ------------------------------------------------------------
CREATE TABLE `turma_alunos` (
  `turma_id`       INT UNSIGNED NOT NULL,
  `aluno_id`       INT UNSIGNED NOT NULL,
  `data_inscricao` DATE NOT NULL,
  PRIMARY KEY (`turma_id`,`aluno_id`),
  CONSTRAINT `fk_ta_turma` FOREIGN KEY (`turma_id`) REFERENCES `turmas`(`id`),
  CONSTRAINT `fk_ta_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `alunos`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- fichas_treino
-- ------------------------------------------------------------
CREATE TABLE `fichas_treino` (
  `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `aluno_id`     INT UNSIGNED NOT NULL,
  `professor_id` INT UNSIGNED DEFAULT NULL,
  `nome`         VARCHAR(100) NOT NULL,
  `objetivo`     VARCHAR(100) DEFAULT NULL,
  `validade`     DATE         DEFAULT NULL,
  `ativa`        TINYINT(1)   NOT NULL DEFAULT 1,
  `observacoes`  TEXT         DEFAULT NULL,
  `created_at`   DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_ficha_aluno` FOREIGN KEY (`aluno_id`)     REFERENCES `alunos`(`id`),
  CONSTRAINT `fk_ficha_prof`  FOREIGN KEY (`professor_id`) REFERENCES `usuarios`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- exercicios
-- ------------------------------------------------------------
CREATE TABLE `exercicios` (
  `id`             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nome`           VARCHAR(120) NOT NULL,
  `grupo_muscular` VARCHAR(80)  DEFAULT NULL,
  `equipamento`    VARCHAR(80)  DEFAULT NULL,
  `descricao`      TEXT         DEFAULT NULL,
  `video_url`      VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- ficha_exercicios
-- ------------------------------------------------------------
CREATE TABLE `ficha_exercicios` (
  `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `ficha_id`     INT UNSIGNED NOT NULL,
  `exercicio_id` INT UNSIGNED NOT NULL,
  `serie`        VARCHAR(20)  DEFAULT NULL,
  `repeticoes`   VARCHAR(20)  DEFAULT NULL,
  `carga`        VARCHAR(20)  DEFAULT NULL,
  `descanso`     VARCHAR(20)  DEFAULT NULL,
  `tecnica`      VARCHAR(80)  DEFAULT NULL,
  `ordem`        TINYINT UNSIGNED NOT NULL DEFAULT 1,
  CONSTRAINT `fk_fe_ficha` FOREIGN KEY (`ficha_id`)     REFERENCES `fichas_treino`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_fe_exer`  FOREIGN KEY (`exercicio_id`) REFERENCES `exercicios`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- avaliacoes
-- ------------------------------------------------------------
CREATE TABLE `avaliacoes` (
  `id`               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `aluno_id`         INT UNSIGNED NOT NULL,
  `professor_id`     INT UNSIGNED DEFAULT NULL,
  `data_avaliacao`   DATE NOT NULL,
  `peso`             DECIMAL(5,2) DEFAULT NULL,
  `altura`           DECIMAL(4,2) DEFAULT NULL,
  `imc`              DECIMAL(5,2) DEFAULT NULL,
  `gordura_corporal` DECIMAL(5,2) DEFAULT NULL,
  `massa_muscular`   DECIMAL(5,2) DEFAULT NULL,
  `circ_pescoco`     DECIMAL(5,2) DEFAULT NULL,
  `circ_torax`       DECIMAL(5,2) DEFAULT NULL,
  `circ_cintura`     DECIMAL(5,2) DEFAULT NULL,
  `circ_quadril`     DECIMAL(5,2) DEFAULT NULL,
  `circ_braco_d`     DECIMAL(5,2) DEFAULT NULL,
  `circ_braco_e`     DECIMAL(5,2) DEFAULT NULL,
  `circ_coxa_d`      DECIMAL(5,2) DEFAULT NULL,
  `circ_coxa_e`      DECIMAL(5,2) DEFAULT NULL,
  `circ_panturrilha` DECIMAL(5,2) DEFAULT NULL,
  `dc_tricipital`    DECIMAL(5,2) DEFAULT NULL,
  `dc_subescapular`  DECIMAL(5,2) DEFAULT NULL,
  `dc_abdominal`     DECIMAL(5,2) DEFAULT NULL,
  `dc_suprailiaca`   DECIMAL(5,2) DEFAULT NULL,
  `dc_coxa`          DECIMAL(5,2) DEFAULT NULL,
  `pa_sistolica`     SMALLINT DEFAULT NULL,
  `pa_diastolica`    SMALLINT DEFAULT NULL,
  `fc_repouso`       TINYINT  DEFAULT NULL,
  `flexibilidade`    DECIMAL(5,2) DEFAULT NULL,
  `observacoes`      TEXT DEFAULT NULL,
  `created_at`       DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_aval_aluno` FOREIGN KEY (`aluno_id`)     REFERENCES `alunos`(`id`),
  CONSTRAINT `fk_aval_prof`  FOREIGN KEY (`professor_id`) REFERENCES `usuarios`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- interacoes
-- ------------------------------------------------------------
CREATE TABLE `interacoes` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `aluno_id`    INT UNSIGNED NOT NULL,
  `usuario_id`  INT UNSIGNED DEFAULT NULL,
  `tipo`        ENUM('ligacao','whatsapp','email','presencial','nota','aniversario','renovacao') NOT NULL,
  `descricao`   TEXT NOT NULL,
  `created_at`  DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_int_aluno`   FOREIGN KEY (`aluno_id`)   REFERENCES `alunos`(`id`),
  CONSTRAINT `fk_int_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- notificacoes
-- ------------------------------------------------------------
CREATE TABLE `notificacoes` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `aluno_id`   INT UNSIGNED NOT NULL,
  `tipo`       ENUM('vencimento','aniversario','inatividade','avaliacao','custom') NOT NULL,
  `mensagem`   TEXT NOT NULL,
  `enviada`    TINYINT(1) NOT NULL DEFAULT 0,
  `data_envio` DATETIME DEFAULT NULL,
  `canal`      ENUM('whatsapp','email','sms') NOT NULL DEFAULT 'whatsapp',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_notif_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `alunos`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- categorias_produto
-- ------------------------------------------------------------
CREATE TABLE `categorias_produto` (
  `id`   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nome` VARCHAR(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- produtos
-- ------------------------------------------------------------
CREATE TABLE `produtos` (
  `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `categoria_id` INT UNSIGNED NOT NULL,
  `codigo`       VARCHAR(30)   DEFAULT NULL UNIQUE,
  `nome`         VARCHAR(120) NOT NULL,
  `descricao`    TEXT          DEFAULT NULL,
  `foto`         VARCHAR(255)  DEFAULT NULL,
  `preco_custo`  DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `preco_venda`  DECIMAL(10,2) NOT NULL,
  `estoque`      INT NOT NULL DEFAULT 0,
  `estoque_min`  INT NOT NULL DEFAULT 5,
  `ativo`        TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`   DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_prod_cat` FOREIGN KEY (`categoria_id`) REFERENCES `categorias_produto`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- vendas
-- ------------------------------------------------------------
CREATE TABLE `vendas` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `aluno_id`   INT UNSIGNED DEFAULT NULL,
  `usuario_id` INT UNSIGNED DEFAULT NULL,
  `total`      DECIMAL(10,2) NOT NULL,
  `desconto`   DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `forma_pag`  ENUM('dinheiro','cartao_credito','cartao_debito','pix','boleto') NOT NULL DEFAULT 'dinheiro',
  `status`     ENUM('finalizada','cancelada','pendente') NOT NULL DEFAULT 'finalizada',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_venda_aluno` FOREIGN KEY (`aluno_id`)   REFERENCES `alunos`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_venda_user`  FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- venda_itens
-- ------------------------------------------------------------
CREATE TABLE `venda_itens` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `venda_id`    INT UNSIGNED NOT NULL,
  `produto_id`  INT UNSIGNED NOT NULL,
  `quantidade`  SMALLINT NOT NULL DEFAULT 1,
  `preco_unit`  DECIMAL(10,2) NOT NULL,
  `subtotal`    DECIMAL(10,2) NOT NULL,
  CONSTRAINT `fk_vi_venda` FOREIGN KEY (`venda_id`)   REFERENCES `vendas`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_vi_prod`  FOREIGN KEY (`produto_id`) REFERENCES `produtos`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET foreign_key_checks = 1;

-- ============================================================
-- SEED – DADOS DE EXEMPLO
-- ============================================================

-- ------------------------------------------------------------
-- Usuários  (senha de todos: password)
-- Hash bcrypt de 'password'
-- ------------------------------------------------------------
INSERT INTO `usuarios` (`nome`,`email`,`senha`,`perfil`) VALUES
('Administrador',   'admin@gymerp.com',        '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Carlos Oliveira', 'carlos@gymerp.com',        '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'professor'),
('Ana Beatriz',     'ana@gymerp.com',           '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'recepcionista'),
('Fernanda Costa',  'fernanda@gymerp.com',      '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'financeiro');

-- ------------------------------------------------------------
-- Planos
-- ------------------------------------------------------------
INSERT INTO `planos` (`nome`,`descricao`,`valor`,`duracao_dias`) VALUES
('Mensal',     'Acesso ilimitado por 30 dias',           119.90,  30),
('Trimestral', 'Acesso ilimitado por 90 dias',           299.90,  90),
('Semestral',  'Acesso ilimitado por 180 dias',          539.90, 180),
('Anual',      'Acesso ilimitado por 365 dias – melhor custo', 899.90, 365),
('Diária',     'Acesso avulso por 1 dia',                 25.00,   1);

-- ------------------------------------------------------------
-- Alunos (20 cadastros de exemplo)
-- ------------------------------------------------------------
INSERT INTO `alunos`
  (`codigo`,`nome`,`cpf`,`data_nascimento`,`sexo`,`telefone`,`email`,`cidade`,`estado`,`status`,`data_matricula`,`objetivo`)
VALUES
('ALU00001','Lucas Mendes',       '111.222.333-44','1995-03-12','M','(11) 91234-5678','lucas@email.com',      'São Paulo',    'SP','ativo',   '2025-01-05','Hipertrofia'),
('ALU00002','Mariana Souza',      '222.333.444-55','1998-07-24','F','(11) 92345-6789','mariana@email.com',    'São Paulo',    'SP','ativo',   '2025-01-10','Emagrecimento'),
('ALU00003','Pedro Alves',        '333.444.555-66','1990-11-03','M','(11) 93456-7890','pedro@email.com',      'Guarulhos',    'SP','ativo',   '2025-01-15','Resistência'),
('ALU00004','Juliana Castro',     '444.555.666-77','2000-05-18','F','(11) 94567-8901','juliana@email.com',    'Osasco',       'SP','ativo',   '2025-01-20','Hipertrofia'),
('ALU00005','Rafael Lima',        '555.666.777-88','1993-09-30','M','(11) 95678-9012','rafael@email.com',     'São Paulo',    'SP','ativo',   '2025-02-01','Definição'),
('ALU00006','Camila Ferreira',    '666.777.888-99','1997-12-07','F','(11) 96789-0123','camila@email.com',     'Santo André',  'SP','ativo',   '2025-02-05','Emagrecimento'),
('ALU00007','Bruno Santos',       '777.888.999-00','1988-04-22','M','(11) 97890-1234','bruno@email.com',      'São Paulo',    'SP','ativo',   '2025-02-10','Hipertrofia'),
('ALU00008','Fernanda Rocha',     '888.999.000-11','2002-08-14','F','(11) 98901-2345','fernanda@email.com',   'São Bernardo', 'SP','ativo',   '2025-02-15','Saúde geral'),
('ALU00009','Diego Martins',      '999.000.111-22','1991-01-28','M','(11) 99012-3456','diego@email.com',      'Mauá',         'SP','ativo',   '2025-03-01','Força'),
('ALU00010','Thais Oliveira',     '000.111.222-33','1999-06-09','F','(11) 90123-4567','thais@email.com',      'São Paulo',    'SP','ativo',   '2025-03-05','Pilates e Yoga'),
('ALU00011','Rodrigo Pereira',    '111.333.555-77','1985-02-14','M','(11) 91111-1111','rodrigo@email.com',    'São Paulo',    'SP','ativo',   '2025-03-10','Reabilitação'),
('ALU00012','Isabela Nunes',      '222.444.666-88','2001-10-31','F','(11) 92222-2222','isabela@email.com',    'Guarulhos',    'SP','ativo',   '2025-03-15','Hipertrofia'),
('ALU00013','Gustavo Carvalho',   '333.555.777-99','1994-07-19','M','(11) 93333-3333','gustavo@email.com',    'São Paulo',    'SP','inativo', '2025-01-08','Emagrecimento'),
('ALU00014','Patricia Gomes',     '444.666.888-00','1987-03-25','F','(11) 94444-4444','patricia@email.com',   'Osasco',       'SP','ativo',   '2025-04-01','Saúde e bem-estar'),
('ALU00015','André Barbosa',      '555.777.999-11','1996-12-11','M','(11) 95555-5555','andre@email.com',      'São Paulo',    'SP','ativo',   '2025-04-05','Definição muscular'),
('ALU00016','Vanessa Teixeira',   '666.888.000-22','2003-04-17','F','(11) 96666-6666','vanessa@email.com',    'São Paulo',    'SP','ativo',   '2025-04-10','CrossFit'),
('ALU00017','Felipe Nascimento',  '777.999.111-33','1992-09-02','M','(11) 97777-7777','felipe@email.com',     'Santo André',  'SP','ativo',   '2025-04-15','Força e potência'),
('ALU00018','Leticia Moreira',    '888.000.222-44','2000-01-20','F','(11) 98888-8888','leticia@email.com',    'São Paulo',    'SP','suspenso','2025-02-20','Emagrecimento'),
('ALU00019','Henrique Dias',      '999.111.333-55','1989-06-05','M','(11) 99999-9999','henrique@email.com',   'São Paulo',    'SP','ativo',   '2025-05-01','Hipertrofia'),
('ALU00020','Amanda Ribeiro',     '000.222.444-66','1997-11-28','F','(11) 90000-0000','amanda@email.com',     'São Paulo',    'SP','ativo',   '2025-05-05','Yoga e flexibilidade');

-- ------------------------------------------------------------
-- Matrículas
-- ------------------------------------------------------------
INSERT INTO `matriculas` (`aluno_id`,`plano_id`,`data_inicio`,`data_fim`,`valor`,`status`) VALUES
(1,  1, '2025-06-01','2025-07-01',  119.90,'ativa'),
(2,  2, '2025-04-01','2025-07-01',  299.90,'ativa'),
(3,  3, '2025-01-15','2025-07-15',  539.90,'ativa'),
(4,  1, '2025-06-20','2025-07-20',  119.90,'ativa'),
(5,  4, '2025-01-01','2026-01-01',  899.90,'ativa'),
(6,  1, '2025-06-05','2025-07-05',  119.90,'ativa'),
(7,  2, '2025-05-01','2025-08-01',  299.90,'ativa'),
(8,  1, '2025-06-15','2025-07-15',  119.90,'ativa'),
(9,  3, '2025-02-01','2025-08-01',  539.90,'ativa'),
(10, 1, '2025-06-01','2025-07-01',  119.90,'ativa'),
(11, 2, '2025-05-10','2025-08-10',  299.90,'ativa'),
(12, 1, '2025-06-15','2025-07-15',  119.90,'ativa'),
(13, 1, '2025-01-08','2025-02-08',  119.90,'vencida'),
(14, 4, '2025-04-01','2026-04-01',  899.90,'ativa'),
(15, 1, '2025-06-05','2025-07-05',  119.90,'ativa'),
(16, 2, '2025-04-10','2025-07-10',  299.90,'ativa'),
(17, 3, '2025-03-01','2025-09-01',  539.90,'ativa'),
(18, 1, '2025-02-20','2025-03-20',  119.90,'suspensa'),
(19, 1, '2025-06-01','2025-07-01',  119.90,'ativa'),
(20, 2, '2025-05-05','2025-08-05',  299.90,'ativa');

-- ------------------------------------------------------------
-- Categorias Financeiro
-- ------------------------------------------------------------
INSERT INTO `categorias_financeiro` (`nome`,`tipo`) VALUES
('Mensalidade',    'receita'),
('Matrícula',      'receita'),
('Venda Produto',  'receita'),
('Personal',       'receita'),
('Outros',         'receita'),
('Aluguel',        'despesa'),
('Energia',        'despesa'),
('Água',           'despesa'),
('Salários',       'despesa'),
('Manutenção',     'despesa'),
('Marketing',      'despesa'),
('Equipamentos',   'despesa'),
('Limpeza',        'despesa'),
('Internet',       'despesa'),
('Outros',         'despesa');

-- ------------------------------------------------------------
-- Lançamentos financeiros (últimos 3 meses)
-- ------------------------------------------------------------
INSERT INTO `lancamentos` (`tipo`,`categoria_id`,`descricao`,`valor`,`data_venc`,`data_pag`,`status`,`forma_pag`,`aluno_id`) VALUES
-- Receitas pagas
('receita',1,'Mensalidade – Lucas Mendes',       119.90,'2025-05-01','2025-05-02','pago','pix',       1),
('receita',1,'Mensalidade – Mariana Souza',      119.90,'2025-05-01','2025-05-01','pago','dinheiro',  2),
('receita',1,'Mensalidade – Pedro Alves',        119.90,'2025-05-01','2025-05-03','pago','cartao_debito',3),
('receita',1,'Mensalidade – Juliana Castro',     119.90,'2025-05-05','2025-05-05','pago','pix',       4),
('receita',1,'Mensalidade – Rafael Lima',        899.90,'2025-05-01','2025-05-01','pago','transferencia',5),
('receita',1,'Mensalidade – Camila Ferreira',    119.90,'2025-05-05','2025-05-06','pago','dinheiro',  6),
('receita',1,'Mensalidade – Bruno Santos',       299.90,'2025-05-01','2025-05-02','pago','pix',       7),
('receita',1,'Mensalidade – Fernanda Rocha',     119.90,'2025-05-15','2025-05-15','pago','cartao_credito',8),
('receita',1,'Mensalidade – Diego Martins',      539.90,'2025-05-01','2025-05-01','pago','transferencia',9),
('receita',1,'Mensalidade – Thais Oliveira',     119.90,'2025-05-01','2025-05-04','pago','pix',       10),
-- Despesas pagas
('despesa',6,'Aluguel maio',                    2500.00,'2025-05-05','2025-05-05','pago','transferencia',NULL),
('despesa',7,'Energia elétrica maio',            480.00,'2025-05-10','2025-05-10','pago','boleto',     NULL),
('despesa',8,'Água maio',                         95.00,'2025-05-12','2025-05-12','pago','boleto',     NULL),
('despesa',9,'Salário recepcionista',           1800.00,'2025-05-30','2025-05-30','pago','transferencia',NULL),
('despesa',9,'Salário professor',               2200.00,'2025-05-30','2025-05-30','pago','transferencia',NULL),
('despesa',13,'Material de limpeza',              180.00,'2025-05-15','2025-05-16','pago','dinheiro',   NULL),
('despesa',14,'Internet fibra',                   150.00,'2025-05-08','2025-05-08','pago','debito_auto',NULL),
-- Junho – receitas
('receita',1,'Mensalidade – Lucas Mendes',       119.90,'2025-06-01','2025-06-02','pago','pix',       1),
('receita',1,'Mensalidade – Mariana Souza',      119.90,'2025-06-01','2025-06-01','pago','dinheiro',  2),
('receita',1,'Mensalidade – Pedro Alves',        119.90,'2025-06-01','2025-06-01','pago','pix',       3),
('receita',1,'Mensalidade – Juliana Castro',     119.90,'2025-06-05','2025-06-05','pago','cartao_debito',4),
('receita',1,'Mensalidade – Camila Ferreira',    119.90,'2025-06-05','2025-06-06','pago','dinheiro',  6),
('receita',1,'Mensalidade – Bruno Santos',       299.90,'2025-06-01','2025-06-03','pago','pix',       7),
('receita',1,'Mensalidade – Fernanda Rocha',     119.90,'2025-06-15','2025-06-15','pago','pix',       8),
('receita',1,'Mensalidade – Thais Oliveira',     119.90,'2025-06-01','2025-06-02','pago','pix',       10),
('receita',1,'Mensalidade – Rodrigo Pereira',    299.90,'2025-06-10','2025-06-10','pago','transferencia',11),
('receita',1,'Mensalidade – Isabela Nunes',      119.90,'2025-06-15','2025-06-15','pago','dinheiro',  12),
('receita',3,'Venda whey protein – Loja',         89.90,'2025-06-10','2025-06-10','pago','dinheiro',  NULL),
('receita',3,'Venda coqueteleira – Loja',         35.00,'2025-06-12','2025-06-12','pago','pix',       NULL),
('receita',4,'Personal – Rafael Lima',           250.00,'2025-06-15','2025-06-15','pago','pix',       5),
-- Junho – despesas
('despesa',6,'Aluguel junho',                   2500.00,'2025-06-05','2025-06-05','pago','transferencia',NULL),
('despesa',7,'Energia elétrica junho',           510.00,'2025-06-10','2025-06-10','pago','boleto',     NULL),
('despesa',8,'Água junho',                        98.00,'2025-06-12','2025-06-12','pago','boleto',     NULL),
('despesa',9,'Salário recepcionista',           1800.00,'2025-06-30','2025-06-30','pago','transferencia',NULL),
('despesa',9,'Salário professor',               2200.00,'2025-06-30','2025-06-30','pago','transferencia',NULL),
('despesa',11,'Marketing – Instagram Ads',        300.00,'2025-06-20','2025-06-20','pago','cartao_credito',NULL),
-- Julho – receitas (algumas pendentes)
('receita',1,'Mensalidade – Lucas Mendes',       119.90,'2025-07-01',NULL,'pendente',NULL,1),
('receita',1,'Mensalidade – Mariana Souza',      119.90,'2025-07-01',NULL,'pendente',NULL,2),
('receita',1,'Mensalidade – Juliana Castro',     119.90,'2025-07-05',NULL,'pendente',NULL,4),
('receita',1,'Mensalidade – Camila Ferreira',    119.90,'2025-07-05',NULL,'pendente',NULL,6),
('receita',1,'Mensalidade – Fernanda Rocha',     119.90,'2025-07-15',NULL,'pendente',NULL,8),
('receita',1,'Mensalidade – Thais Oliveira',     119.90,'2025-07-01','2025-07-02','pago','pix',10),
('receita',1,'Mensalidade – Isabela Nunes',      119.90,'2025-07-15',NULL,'pendente',NULL,12),
('receita',1,'Mensalidade – André Barbosa',      119.90,'2025-07-05','2025-07-05','pago','dinheiro',15),
('receita',1,'Mensalidade – Felipe Nascimento',  539.90,'2025-07-01','2025-07-01','pago','pix',17),
('receita',1,'Mensalidade – Henrique Dias',      119.90,'2025-07-01',NULL,'pendente',NULL,19),
-- Julho – despesas (algumas pendentes)
('despesa',6,'Aluguel julho',                   2500.00,'2025-07-05',NULL,'pendente',NULL,NULL),
('despesa',7,'Energia elétrica julho',           520.00,'2025-07-10',NULL,'pendente',NULL,NULL),
('despesa',8,'Água julho',                       100.00,'2025-07-12',NULL,'pendente',NULL,NULL),
('despesa',9,'Salário recepcionista',           1800.00,'2025-07-31',NULL,'pendente',NULL,NULL),
('despesa',9,'Salário professor',               2200.00,'2025-07-31',NULL,'pendente',NULL,NULL),
('despesa',10,'Manutenção esteiras',             350.00,'2025-07-08','2025-07-08','pago','dinheiro',NULL),
('despesa',12,'Compra de anilhas',               890.00,'2025-07-15',NULL,'pendente',NULL,NULL);

-- ------------------------------------------------------------
-- Modalidades
-- ------------------------------------------------------------
INSERT INTO `modalidades` (`nome`,`cor`) VALUES
('Musculação', '#6366f1'),
('CrossFit',   '#f97316'),
('Yoga',       '#10b981'),
('Spinning',   '#3b82f6'),
('Pilates',    '#ec4899'),
('Funcional',  '#f59e0b');

-- ------------------------------------------------------------
-- Turmas
-- ------------------------------------------------------------
INSERT INTO `turmas` (`nome`,`modalidade_id`,`professor_id`,`vagas`,`dias_semana`,`horario_ini`,`horario_fim`,`sala`) VALUES
('Musculação Manhã A',  1, 2, 30, '1,2,3,4,5', '06:00','07:00','Sala Principal'),
('Musculação Tarde',    1, 2, 30, '1,2,3,4,5', '16:00','17:00','Sala Principal'),
('CrossFit Turma 1',    2, 2, 15, '1,3,5',     '07:00','08:00','Sala CrossFit'),
('CrossFit Turma 2',    2, 2, 15, '2,4,6',     '08:00','09:00','Sala CrossFit'),
('Yoga Manhã',          3, NULL,20,'1,3,5',     '09:00','10:00','Sala Yoga'),
('Yoga Noturno',        3, NULL,20,'2,4',       '19:00','20:00','Sala Yoga'),
('Spinning Intenso',    4, 2, 20, '1,3,5',     '06:30','07:30','Sala Spinning'),
('Pilates Iniciante',   5, NULL,12,'2,4,6',     '10:00','11:00','Sala Pilates'),
('Funcional Turma A',   6, 2, 18, '1,3,5',     '18:00','19:00','Área Externa'),
('Funcional Turma B',   6, 2, 18, '2,4,6',     '18:00','19:00','Área Externa');

-- ------------------------------------------------------------
-- Inscrições nas turmas
-- ------------------------------------------------------------
INSERT INTO `turma_alunos` (`turma_id`,`aluno_id`,`data_inscricao`) VALUES
(1,1,'2025-01-05'),(1,3,'2025-01-15'),(1,5,'2025-02-01'),(1,7,'2025-02-10'),(1,9,'2025-03-01'),
(1,11,'2025-03-10'),(1,15,'2025-04-05'),(1,17,'2025-04-15'),(1,19,'2025-05-01'),
(2,2,'2025-01-10'),(2,4,'2025-01-20'),(2,6,'2025-02-05'),(2,8,'2025-02-15'),(2,12,'2025-03-15'),
(3,1,'2025-02-01'),(3,5,'2025-02-01'),(3,16,'2025-04-10'),(3,17,'2025-04-15'),
(5,2,'2025-01-10'),(5,10,'2025-03-05'),(5,14,'2025-04-01'),(5,20,'2025-05-05'),
(6,8,'2025-02-15'),(6,18,'2025-02-20'),
(7,3,'2025-01-15'),(7,9,'2025-03-01'),(7,11,'2025-03-10'),
(9,4,'2025-01-20'),(9,6,'2025-02-05'),(9,7,'2025-02-10'),(9,15,'2025-04-05'),
(10,12,'2025-03-15'),(10,14,'2025-04-01'),(10,19,'2025-05-01'),(10,20,'2025-05-05');

-- ------------------------------------------------------------
-- Exercícios (banco completo)
-- ------------------------------------------------------------
INSERT INTO `exercicios` (`nome`,`grupo_muscular`,`equipamento`) VALUES
-- Peito
('Supino Reto com Barra',      'Peito','Barra + Banco'),
('Supino Inclinado com Halteres','Peito','Halteres + Banco'),
('Crucifixo',                  'Peito','Halteres + Banco'),
('Crossover',                  'Peito','Cabo'),
('Flexão de Braço',            'Peito','Peso Corporal'),
('Pullover',                   'Peito','Halter + Banco'),
-- Costas
('Puxada Frente',              'Costas','Polia Alta'),
('Remada Curvada',             'Costas','Barra'),
('Remada Unilateral',          'Costas','Halter + Banco'),
('Levantamento Terra',         'Costas','Barra'),
('Barra Fixa',                 'Costas','Barra Fixa'),
('Remada Cavalinho',           'Costas','Cabo'),
-- Ombros
('Desenvolvimento com Barra',  'Ombros','Barra'),
('Elevação Lateral',           'Ombros','Halteres'),
('Elevação Frontal',           'Ombros','Halter'),
('Encolhimento de Ombros',     'Ombros','Barra/Halteres'),
('Arnold Press',               'Ombros','Halteres'),
-- Bíceps
('Rosca Direta',               'Bíceps','Barra'),
('Rosca Alternada',            'Bíceps','Halteres'),
('Rosca Concentrada',          'Bíceps','Halter'),
('Rosca Scott',                'Bíceps','Barra/Halteres'),
('Rosca Martelo',              'Bíceps','Halteres'),
-- Tríceps
('Tríceps Testa',              'Tríceps','Barra/Halteres'),
('Tríceps Pulley',             'Tríceps','Cabo'),
('Tríceps Coice',              'Tríceps','Halter'),
('Mergulho (Dip)',             'Tríceps','Paralelas'),
('Tríceps Francês',            'Tríceps','Halteres'),
-- Quadríceps
('Agachamento Livre',          'Quadríceps','Barra'),
('Leg Press 45°',              'Quadríceps','Máquina'),
('Extensão de Pernas',         'Quadríceps','Máquina'),
('Avanço (Lunge)',             'Quadríceps','Halteres'),
('Hack Squat',                 'Quadríceps','Máquina'),
-- Posterior / Glúteos
('Flexão de Joelhos',          'Posterior','Máquina'),
('Mesa Flexora',               'Posterior','Máquina'),
('Stiff',                      'Posterior','Barra/Halteres'),
('Cadeira Abdutora',           'Glúteos','Máquina'),
('Hip Thrust',                 'Glúteos','Barra + Banco'),
('Glúteo no Cabo',             'Glúteos','Cabo'),
-- Panturrilha
('Panturrilha em Pé',          'Panturrilha','Máquina/Livre'),
('Panturrilha Sentado',        'Panturrilha','Máquina'),
-- Abdômen
('Abdominal Infra',            'Abdômen','Peso Corporal'),
('Crunch',                     'Abdômen','Peso Corporal'),
('Prancha',                    'Abdômen','Peso Corporal'),
('Abdominal Oblíquo',          'Abdômen','Peso Corporal'),
('Elevação de Pernas',         'Abdômen','Barra Fixa'),
-- Cardio / Funcional
('Esteira',                    'Cardio','Esteira'),
('Bicicleta Ergométrica',      'Cardio','Bicicleta'),
('Elíptico',                   'Cardio','Elíptico'),
('Burpee',                     'Funcional','Peso Corporal'),
('Polichinelo',                'Funcional','Peso Corporal'),
('Mountain Climber',           'Funcional','Peso Corporal'),
('Kettlebell Swing',           'Funcional','Kettlebell'),
('Corda Naval',                'Funcional','Corda');

-- ------------------------------------------------------------
-- Fichas de Treino
-- ------------------------------------------------------------
INSERT INTO `fichas_treino` (`aluno_id`,`professor_id`,`nome`,`objetivo`,`validade`,`observacoes`) VALUES
(1, 2,'Ficha A – Peito e Tríceps','Hipertrofia','2025-09-01','Descanso de 60-90s entre séries'),
(1, 2,'Ficha B – Costas e Bíceps','Hipertrofia','2025-09-01','Foco em contração muscular'),
(2, 2,'Ficha Full Body','Emagrecimento','2025-08-01','Circuito com 30s de descanso'),
(5, 2,'Ficha Upper Body','Definição','2025-10-01','Alta repetição, carga moderada'),
(7, 2,'Ficha Lower Body','Hipertrofia','2025-09-15','Treino de pernas completo');

INSERT INTO `ficha_exercicios` (`ficha_id`,`exercicio_id`,`serie`,`repeticoes`,`carga`,`descanso`,`ordem`) VALUES
-- Ficha 1 – Peito/Tri
(1,1, '4','8-10', '60kg','90s',1),
(1,2, '3','10-12','30kg','60s',2),
(1,3, '3','12',   '22kg','60s',3),
(1,4, '3','15',   '25kg','45s',4),
(1,24,'4','12',   '35kg','60s',5),
(1,25,'3','15',   '25kg','45s',6),
(1,26,'3','falha','–',   '60s',7),
-- Ficha 2 – Costas/Bi
(2,7, '4','10',   '55kg','90s',1),
(2,8, '4','8-10', '50kg','90s',2),
(2,9, '3','12',   '26kg','60s',3),
(2,11,'3','falha','–',   '60s',4),
(2,18,'4','12',   '20kg','60s',5),
(2,19,'3','15',   '14kg','45s',6),
-- Ficha 3 – Full Body
(3,28,'3','15',   '80kg','45s',1),
(3,1, '3','15',   '40kg','45s',2),
(3,7, '3','15',   '40kg','45s',3),
(3,14,'3','15',   '10kg','45s',4),
(3,41,'3','20',   '–',   '30s',5),
(3,43,'3','30s',  '–',   '30s',6);

-- ------------------------------------------------------------
-- Avaliações Físicas
-- ------------------------------------------------------------
INSERT INTO `avaliacoes`
  (`aluno_id`,`professor_id`,`data_avaliacao`,`peso`,`altura`,`imc`,`gordura_corporal`,`massa_muscular`,
   `circ_torax`,`circ_cintura`,`circ_quadril`,`circ_braco_d`,`circ_coxa_d`,`circ_panturrilha`,
   `dc_tricipital`,`dc_abdominal`,`pa_sistolica`,`pa_diastolica`,`fc_repouso`,`observacoes`)
VALUES
(1,2,'2025-01-10',78.5,1.78,24.78,16.2,62.1,100.0,80.0,95.0,36.0,58.0,37.0,12.0,18.0,120,80,65,'Aluno em boa forma, foco em hipertrofia'),
(1,2,'2025-04-10',80.2,1.78,25.32,15.1,65.3,102.0,79.0,96.0,37.5,59.0,37.5,10.5,15.5,118,78,62,'Evolução positiva em massa muscular'),
(2,2,'2025-01-15',65.0,1.65,23.88,28.5,42.8, 90.0,72.0,98.0,29.0,56.0,35.0,22.0,28.0,115,75,70,'Objetivo emagrecimento, iniciar aeróbico'),
(2,2,'2025-04-15',62.5,1.65,22.96,26.1,43.2, 89.0,70.0,96.0,29.5,55.0,35.0,19.5,24.0,112,74,68,'Boa evolução no emagrecimento'),
(5,2,'2025-02-01',82.0,1.80,25.31,14.5,68.0,104.0,82.0,97.0,38.0,60.0,38.0,10.0,14.0,125,82,60,'Atleta experiente, manutenção'),
(7,2,'2025-02-10',90.0,1.75,29.39,22.0,65.0,108.0,90.0,105.0,40.0,64.0,40.0,18.0,24.0,130,85,68,'Sobrepeso, foco em redução de gordura');

-- ------------------------------------------------------------
-- Acessos (últimos 30 dias)
-- ------------------------------------------------------------
INSERT INTO `acessos` (`aluno_id`,`entrada`,`saida`,`canal`) VALUES
(1, DATE_SUB(NOW(), INTERVAL 1  DAY), DATE_SUB(NOW(), INTERVAL 23 HOUR),'recepcao'),
(2, DATE_SUB(NOW(), INTERVAL 1  DAY), DATE_SUB(NOW(), INTERVAL 23 HOUR),'recepcao'),
(3, DATE_SUB(NOW(), INTERVAL 1  DAY), DATE_SUB(NOW(), INTERVAL 22 HOUR),'recepcao'),
(5, DATE_SUB(NOW(), INTERVAL 1  DAY), DATE_SUB(NOW(), INTERVAL 23 HOUR),'recepcao'),
(7, DATE_SUB(NOW(), INTERVAL 1  DAY), DATE_SUB(NOW(), INTERVAL 22 HOUR),'recepcao'),
(1, DATE_SUB(NOW(), INTERVAL 2  DAY), DATE_SUB(NOW(), INTERVAL 47 HOUR),'recepcao'),
(4, DATE_SUB(NOW(), INTERVAL 2  DAY), DATE_SUB(NOW(), INTERVAL 47 HOUR),'recepcao'),
(6, DATE_SUB(NOW(), INTERVAL 2  DAY), DATE_SUB(NOW(), INTERVAL 46 HOUR),'recepcao'),
(9, DATE_SUB(NOW(), INTERVAL 2  DAY), DATE_SUB(NOW(), INTERVAL 47 HOUR),'recepcao'),
(11,DATE_SUB(NOW(), INTERVAL 3  DAY), DATE_SUB(NOW(), INTERVAL 71 HOUR),'recepcao'),
(1, DATE_SUB(NOW(), INTERVAL 3  DAY), DATE_SUB(NOW(), INTERVAL 71 HOUR),'recepcao'),
(2, DATE_SUB(NOW(), INTERVAL 3  DAY), DATE_SUB(NOW(), INTERVAL 70 HOUR),'recepcao'),
(5, DATE_SUB(NOW(), INTERVAL 4  DAY), DATE_SUB(NOW(), INTERVAL 95 HOUR),'recepcao'),
(7, DATE_SUB(NOW(), INTERVAL 4  DAY), DATE_SUB(NOW(), INTERVAL 95 HOUR),'recepcao'),
(12,DATE_SUB(NOW(), INTERVAL 4  DAY), DATE_SUB(NOW(), INTERVAL 94 HOUR),'recepcao'),
(3, DATE_SUB(NOW(), INTERVAL 5  DAY), DATE_SUB(NOW(), INTERVAL 119 HOUR),'recepcao'),
(8, DATE_SUB(NOW(), INTERVAL 5  DAY), DATE_SUB(NOW(), INTERVAL 118 HOUR),'recepcao'),
(10,DATE_SUB(NOW(), INTERVAL 5  DAY), DATE_SUB(NOW(), INTERVAL 119 HOUR),'recepcao'),
(15,DATE_SUB(NOW(), INTERVAL 6  DAY), DATE_SUB(NOW(), INTERVAL 143 HOUR),'recepcao'),
(17,DATE_SUB(NOW(), INTERVAL 6  DAY), DATE_SUB(NOW(), INTERVAL 142 HOUR),'recepcao'),
(19,DATE_SUB(NOW(), INTERVAL 7  DAY), DATE_SUB(NOW(), INTERVAL 167 HOUR),'recepcao'),
(20,DATE_SUB(NOW(), INTERVAL 7  DAY), DATE_SUB(NOW(), INTERVAL 167 HOUR),'recepcao'),
(1, DATE_SUB(NOW(), INTERVAL 8  DAY), DATE_SUB(NOW(), INTERVAL 191 HOUR),'recepcao'),
(2, DATE_SUB(NOW(), INTERVAL 8  DAY), DATE_SUB(NOW(), INTERVAL 191 HOUR),'recepcao'),
(4, DATE_SUB(NOW(), INTERVAL 9  DAY), DATE_SUB(NOW(), INTERVAL 215 HOUR),'recepcao'),
(6, DATE_SUB(NOW(), INTERVAL 9  DAY), DATE_SUB(NOW(), INTERVAL 215 HOUR),'recepcao'),
(9, DATE_SUB(NOW(), INTERVAL 10 DAY), DATE_SUB(NOW(), INTERVAL 239 HOUR),'recepcao'),
(11,DATE_SUB(NOW(), INTERVAL 10 DAY), DATE_SUB(NOW(), INTERVAL 239 HOUR),'recepcao'),
-- Acesso de hoje (sem saída – aluno ainda dentro)
(1, NOW() - INTERVAL 90 MINUTE, NULL,'recepcao'),
(5, NOW() - INTERVAL 60 MINUTE, NULL,'recepcao'),
(9, NOW() - INTERVAL 45 MINUTE, NULL,'recepcao');

-- ------------------------------------------------------------
-- CRM – Interações
-- ------------------------------------------------------------
INSERT INTO `interacoes` (`aluno_id`,`usuario_id`,`tipo`,`descricao`,`created_at`) VALUES
(2, 3,'whatsapp', 'Lembrete de vencimento de matrícula enviado. Aluna confirmou renovação.', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(13,3,'ligacao',  'Aluno não renovou plano em fevereiro. Tentativa de contato por telefone – não atendeu.', DATE_SUB(NOW(), INTERVAL 15 DAY)),
(13,1,'whatsapp', 'Mensagem enviada com oferta especial de retorno: 20% de desconto no plano trimestral.', DATE_SUB(NOW(), INTERVAL 10 DAY)),
(18,3,'ligacao',  'Contato para verificar situação da suspensão. Aluna solicitou reativação para agosto.', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(5, 3,'presencial','Aluno interessado em contratar personal training 2x por semana.', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(7, 1,'nota',     'Aluno relatou dor no ombro direito. Orientado a consultar ortopedista antes de retornar.', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(1, 3,'whatsapp', 'Parabéns pelo aniversário enviado.', DATE_SUB(NOW(), INTERVAL 30 DAY)),
(4, 3,'email',    'Email com dicas de nutrição enviado conforme solicitação da aluna.', DATE_SUB(NOW(), INTERVAL 7 DAY));

-- ------------------------------------------------------------
-- Categorias de Produtos
-- ------------------------------------------------------------
INSERT INTO `categorias_produto` (`nome`) VALUES
('Suplementos'),
('Acessórios'),
('Roupas'),
('Equipamentos'),
('Alimentação'),
('Higiene');

-- ------------------------------------------------------------
-- Produtos
-- ------------------------------------------------------------
INSERT INTO `produtos` (`categoria_id`,`codigo`,`nome`,`descricao`,`preco_custo`,`preco_venda`,`estoque`,`estoque_min`) VALUES
(1,'SUP001','Whey Protein 900g – Chocolate',  'Proteína do soro do leite, 30g de proteína por dose', 65.00, 129.90, 25, 5),
(1,'SUP002','Whey Protein 900g – Baunilha',   'Proteína do soro do leite, 30g de proteína por dose', 65.00, 129.90, 18, 5),
(1,'SUP003','Creatina 300g',                  'Creatina monohidratada pura, melhora força e potência', 35.00,  69.90, 30, 5),
(1,'SUP004','BCAA 240 cápsulas',              'Aminoácidos essenciais para recuperação muscular',      28.00,  59.90, 22, 5),
(1,'SUP005','Pré-Treino 300g',                'Energia e foco para o treino',                          42.00,  89.90, 12, 5),
(1,'SUP006','Glutamina 300g',                 'Recuperação muscular e imunidade',                      30.00,  64.90, 15, 5),
(1,'SUP007','Hipercalórico 3kg',              'Ganho de massa muscular e calórico',                    55.00,  99.90,  8, 3),
(1,'SUP008','Colágeno Hidrolisado 300g',      'Articulações e pele saudável',                          22.00,  49.90, 20, 5),
(2,'ACE001','Coqueteleira 700ml',             'Coqueteleira com mola e tela interna',                   8.00,  29.90, 40,10),
(2,'ACE002','Luva de Musculação',             'Luva com suporte de pulso para treino pesado',          15.00,  45.90, 25, 5),
(2,'ACE003','Cinto Musculação',               'Cinto de couro para levantamentos pesados',             35.00,  89.90, 10, 3),
(2,'ACE004','Elástico Resistência (kit 5)',   'Kit com 5 elásticos de resistências variadas',          18.00,  59.90, 20, 5),
(2,'ACE005','Toalha Microfibra',              'Toalha esportiva de secagem rápida 50x100cm',           12.00,  34.90, 35,10),
(2,'ACE006','Garrafa Squeeze 600ml',          'Garrafa esportiva com bico dosador',                     6.00,  19.90, 50,10),
(3,'ROU001','Camiseta Dry-Fit P',             'Camiseta esportiva com tecnologia de secagem rápida',   18.00,  49.90, 15, 5),
(3,'ROU002','Camiseta Dry-Fit M',             'Camiseta esportiva com tecnologia de secagem rápida',   18.00,  49.90, 20, 5),
(3,'ROU003','Camiseta Dry-Fit G',             'Camiseta esportiva com tecnologia de secagem rápida',   18.00,  49.90, 12, 5),
(3,'ROU004','Shorts Treino M',                'Short esportivo com bolso lateral',                     22.00,  69.90, 18, 5),
(3,'ROU005','Legging Feminina P',             'Legging compressão alta com cintura franzida',           28.00,  89.90, 10, 3),
(3,'ROU006','Legging Feminina M',             'Legging compressão alta com cintura franzida',           28.00,  89.90, 14, 3),
(5,'ALI001','Barra de Proteína',              'Barra com 20g de proteína e baixo açúcar',               4.50,  12.90, 60,15),
(5,'ALI002','Isotônico 500ml',                'Bebida isotônica para reposição de eletrólitos',          3.00,   8.90, 48,12),
(5,'ALI003','Água de Coco 330ml',             'Água de coco natural gelada',                             2.50,   6.90, 36,10),
(6,'HIG001','Desodorante Esportivo',          'Desodorante roll-on antitranspirante 50ml',               5.00,  15.90, 20, 5),
(6,'HIG002','Creme Muscular – Bio',           'Creme para alívio de dores musculares pós-treino',       12.00,  34.90, 12, 3);

-- ------------------------------------------------------------
-- Vendas de exemplo
-- ------------------------------------------------------------
INSERT INTO `vendas` (`aluno_id`,`usuario_id`,`total`,`desconto`,`forma_pag`,`status`,`created_at`) VALUES
(1, 3, 159.80, 0.00,'pix',       'finalizada', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(5, 3,  89.90, 0.00,'dinheiro',  'finalizada', DATE_SUB(NOW(), INTERVAL 4 DAY)),
(7, 3, 199.80,10.00,'cartao_credito','finalizada', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(NULL,3, 21.80, 0.00,'dinheiro',  'finalizada', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2, 3,  49.90, 0.00,'pix',       'finalizada', DATE_SUB(NOW(), INTERVAL 1 DAY));

INSERT INTO `venda_itens` (`venda_id`,`produto_id`,`quantidade`,`preco_unit`,`subtotal`) VALUES
(1,1, 1,129.90,129.90),(1,9, 1, 29.90, 29.90),
(2,1, 1, 89.90, 89.90),
(3,2, 1,129.90,129.90),(3,3, 1, 69.90, 69.90),
(4,21,1, 12.90, 12.90),(4,22,1,  8.90,  8.90),
(5,17,1, 49.90, 49.90);
