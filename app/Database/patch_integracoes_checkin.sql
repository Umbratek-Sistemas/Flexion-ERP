-- ================================================================
-- PATCH: Integração GymPass (Wellhub) e TotalPass — Check-in Automático
-- Rode este arquivo em cima do banco `flexion_erp` já existente.
-- ================================================================

-- ------------------------------------------------------------
-- 1. Campos de identificação do aluno em cada parceiro
-- ------------------------------------------------------------
ALTER TABLE `alunos`
  ADD COLUMN `gympass_id`      VARCHAR(60)  DEFAULT NULL AFTER `indicado_por`,
  ADD COLUMN `totalpass_token` VARCHAR(60)  DEFAULT NULL AFTER `gympass_id`,
  ADD UNIQUE KEY `uq_aluno_gympass_id` (`gympass_id`),
  ADD UNIQUE KEY `uq_aluno_totalpass_token` (`totalpass_token`);

-- ------------------------------------------------------------
-- 2. Ajusta a tabela de acessos para registrar check-ins de parceiros
-- ------------------------------------------------------------
ALTER TABLE `acessos`
  MODIFY COLUMN `canal` ENUM('recepcao','catraca','app','gympass','totalpass') NOT NULL DEFAULT 'recepcao',
  ADD COLUMN `checkin_parceiro_id` BIGINT UNSIGNED DEFAULT NULL AFTER `canal`,
  ADD COLUMN `validado_auto` TINYINT(1) NOT NULL DEFAULT 0 AFTER `checkin_parceiro_id`;

-- ------------------------------------------------------------
-- 3. Credenciais de cada parceiro (configurável pela tela)
-- ------------------------------------------------------------
CREATE TABLE `integracoes_parceiros` (
  `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `parceiro`     ENUM('gympass','totalpass') NOT NULL UNIQUE,
  `ativo`        TINYINT(1) NOT NULL DEFAULT 0,
  `api_key`      VARCHAR(255) DEFAULT NULL COMMENT 'Token/API Key de autenticação fornecido pelo parceiro',
  `webhook_secret` VARCHAR(255) DEFAULT NULL COMMENT 'Chave usada para validar a assinatura do webhook (quando houver)',
  `id_parceiro_academia` VARCHAR(100) DEFAULT NULL COMMENT 'ID da academia/unidade cadastrado na plataforma parceira',
  `config_extra` JSON DEFAULT NULL COMMENT 'Campos adicionais específicos de cada parceiro',
  `created_at`   DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `integracoes_parceiros` (`parceiro`, `ativo`) VALUES
  ('gympass', 0),
  ('totalpass', 0);

-- ------------------------------------------------------------
-- 4. Log/fila de check-ins recebidos via webhook
--    (idempotência + auditoria + vínculo manual quando necessário)
-- ------------------------------------------------------------
CREATE TABLE `checkins_parceiros` (
  `id`               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `parceiro`         ENUM('gympass','totalpass') NOT NULL,
  `external_id`      VARCHAR(120) NOT NULL COMMENT 'ID único do check-in na plataforma parceira (evita duplicidade)',
  `identificador_aluno` VARCHAR(100) DEFAULT NULL COMMENT 'gympass_id ou CPF/token enviado no payload',
  `aluno_id`         INT UNSIGNED DEFAULT NULL,
  `acesso_id`        BIGINT UNSIGNED DEFAULT NULL COMMENT 'Referência ao registro criado em `acessos`, se validado',
  `payload`          JSON DEFAULT NULL COMMENT 'Corpo bruto recebido no webhook, para auditoria/depuração',
  `status`           ENUM('validado','pendente_vinculo','erro','ignorado') NOT NULL DEFAULT 'pendente_vinculo',
  `mensagem`         VARCHAR(255) DEFAULT NULL,
  `recebido_em`      DATETIME DEFAULT CURRENT_TIMESTAMP,
  `processado_em`    DATETIME DEFAULT NULL,
  UNIQUE KEY `uq_checkin_parceiro_external` (`parceiro`, `external_id`),
  CONSTRAINT `fk_checkin_aluno` FOREIGN KEY (`aluno_id`) REFERENCES `alunos`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_checkin_acesso` FOREIGN KEY (`acesso_id`) REFERENCES `acessos`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
