-- Estrutura do acervo. Pode ser importada no phpMyAdmin.
CREATE DATABASE IF NOT EXISTS folio_acervo
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE folio_acervo;

CREATE TABLE IF NOT EXISTS livros (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL,
    titulo VARCHAR(160) NOT NULL,
    autor VARCHAR(120) NOT NULL,
    categoria VARCHAR(40) NOT NULL,
    quantidade INT UNSIGNED NOT NULL,
    preco DECIMAL(9,2) UNSIGNED NOT NULL,
    versao INT UNSIGNED NOT NULL DEFAULT 1,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_livros_codigo (codigo),
    CONSTRAINT ck_livros_quantidade CHECK (quantidade <= 99999)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
