-- =============================================================
-- CHOUETTE - Migration: Adicionar coluna status na tabela guests
-- Execute este script uma única vez no banco de dados
-- =============================================================

ALTER TABLE guests
ADD COLUMN status VARCHAR(20) DEFAULT 'confirmed' AFTER notes;

-- Atualizar registros existentes para 'confirmed'
UPDATE guests SET status = 'confirmed' WHERE status IS NULL;
