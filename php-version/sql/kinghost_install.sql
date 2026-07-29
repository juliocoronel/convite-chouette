-- =============================================================
-- CHOUETTE - Instalação para KingHost
-- =============================================================
-- 
-- INSTRUÇÕES:
-- 1. Acesse o painel KingHost → "Banco de Dados" → "MySQL"
-- 2. Crie um novo banco (ex: lumiere_convite)
-- 3. Anote o host, usuário e senha gerados
-- 4. Acesse o phpMyAdmin do KingHost
-- 5. Selecione o banco criado
-- 6. Clique em "SQL" e cole TODO este script
-- 7. Clique em "Executar"
-- =============================================================

-- Não precisa criar o banco (já foi criado no painel)
-- Apenas seleciona ele:
-- USE `lumiere_convite`;

-- ---------------------------------------------------------
-- Tabela: invitation_configs
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS invitation_configs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  config_key VARCHAR(50) NOT NULL UNIQUE,
  config_value TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Tabela: guests
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS guests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  phone VARCHAR(50) DEFAULT NULL,
  confirmed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  guests_count INT DEFAULT 1,
  notes TEXT DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Configurações padrão
-- ---------------------------------------------------------
INSERT INTO invitation_configs (config_key, config_value) VALUES
('brandName', 'CHOUETTE'),
('collaboration', 'Óticas Rio Preto'),
('eventTitle', 'Coquetel de lançamento Primavera-Verão Chouette'),
('headline', 'Uma nova estação está prestes a florescer.'),
('presentationText', 'Venha celebrar conosco as tendências que irão marcar a nova temporada.'),
('eventDate', '20/8'),
('eventDay', 'Quinta-feira'),
('eventTime', '19:00 horas'),
('address', 'Rua XV de Novembro, 4125'),
('neighborhood', 'Redentora'),
('city', 'São José do Rio Preto'),
('state', 'SP'),
('valetInfo', 'Valet no local.'),
('confirmationText', 'Por gentileza, confirme sua presença com a nossa equipe.'),
('whatsappMessage', 'Meu nome é [INFORME SEU NOME] Gostaria de confirmar minha presença no Coquetel de lançamento Primavera-Verão Chouette, collab Óticas Rio Preto, no dia 20/8, às 19:00 horas.'),
('shareMessage', 'Olá! Tenho o prazer de convidar você para o Coquetel de lançamento Primavera-Verão Chouette, collab Óticas Rio Preto.\n\nUma nova estação está prestes a florescer.\n\nConfira todos os detalhes do evento e confirme sua presença:\n\n[LINK DO CONVITE]'),
('guestName', ''),
('backgroundImage', 'assets/images/chouette_bg.jpg'),
('logoUrl', ''),
('invitationUrl', 'https://lumierepropaganda.com.br/convite/'),
('whatsappConfirmationNumber', '5517981430356'),('adminPassword', 'chouette2026'),
('primaryColor', '#fdfcf9'),
('secondaryColor', '#4A5D4E'),
('accentColor', '#C5B358')
ON DUPLICATE KEY UPDATE config_value = VALUES(config_value);
