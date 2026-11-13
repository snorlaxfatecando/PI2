-- Sistema de Adega - Fase 2
-- Banco: adega_db
-- Requisitos: cadastro/listagem de produtos e movimentações de entrada/saída.

CREATE DATABASE IF NOT EXISTS adega_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE adega_db;

CREATE TABLE IF NOT EXISTS produtos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    categoria ENUM('Vinho', 'Cerveja', 'Destilado', 'Espumante', 'Outros') NOT NULL,
    safra_ano SMALLINT UNSIGNED NULL,
    preco DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    quantidade INT NOT NULL DEFAULT 0,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_produtos_preco CHECK (preco >= 0),
    CONSTRAINT chk_produtos_quantidade CHECK (quantidade >= 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS movimentacoes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    produto_id INT UNSIGNED NOT NULL,
    tipo ENUM('entrada', 'saida') NOT NULL,
    quantidade INT UNSIGNED NOT NULL,
    observacao VARCHAR(255) NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_movimentacoes_produto
      FOREIGN KEY (produto_id) REFERENCES produtos(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_movimentacoes_quantidade CHECK (quantidade > 0),
    INDEX idx_movimentacoes_produto_data (produto_id, criado_em)
) ENGINE=InnoDB;

-- Dados opcionais para testar:
INSERT INTO produtos (nome, categoria, safra_ano, preco, quantidade)
VALUES
('Vinho Tinto Reserva', 'Vinho', 2020, 89.90, 12),
('Cerveja Pilsen 600ml', 'Cerveja', NULL, 8.50, 48),
('Gin London Dry', 'Destilado', NULL, 119.90, 6);
