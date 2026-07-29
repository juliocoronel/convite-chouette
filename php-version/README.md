<?php
/**
 * CHOUETTE - README
 * 
 * Sistema de Convite Digital Premium
 * Convertido de Next.js para PHP + MySQL
 */

header('Content-Type: text/plain; charset=utf-8');
?>
CHOUETTE - Sistema de Convite Digital
======================================

Este é um sistema completo de convite digital premium, convertido de Next.js 
para PHP + MySQL + HTML + CSS + JavaScript vanilla.

ESTRUTURA DE ARQUIVOS
---------------------
php-version/
├── index.php           # Página pública do convite
├── admin.php           # Painel administrativo (editor)
├── config/
│   ├── database.php    # Conexão com MySQL (PDO)
│   └── app.php         # Funções de CRUD das configurações
├── api/
│   ├── get_config.php  # GET - Obter configurações
│   ├── save_config.php # POST - Salvar configurações
│   ├── reset_config.php# POST - Resetar para padrão
│   └── guests.php      # GET/POST/DELETE - Gerenciar convidados
├── assets/
│   ├── css/
│   │   └── style.css   # Estilos completos
│   ├── js/
│   │   └── app.js      # JavaScript principal
│   └── images/         # Coloque suas imagens aqui
├── sql/
│   └── schema.sql      # Schema do banco MySQL
└── README.md


INSTALAÇÃO
----------

1. REQUISITOS:
   - PHP 8.0 ou superior
   - MySQL 5.7 ou superior
   - Servidor web (Apache, Nginx, ou PHP built-in)

2. BANCO DE DADOS:
   - Execute o arquivo sql/schema.sql no MySQL:
     mysql -u root -p < sql/schema.sql
   - Isso criará o banco 'chouette_db' e as tabelas necessárias

3. CONFIGURAÇÃO:
   - Edite config/database.php com suas credenciais MySQL
   - Ou defina variáveis de ambiente:
     DB_HOST, DB_NAME, DB_USER, DB_PASS

4. EXECUTAR (servidor embutido PHP):
   php -S localhost:8000 -t php-version

5. ACESSAR:
   - Convite público:  http://localhost:8000/
   - Admin/Editor:     http://localhost:8000/admin.php


FUNCIONALIDADES
---------------
✅ Editor visual em tempo real (abas: Evento, Design, WhatsApp, Compartilhar)
✅ Preview do convite com toggle mobile/desktop
✅ Botão "Confirmar Presença" integrado ao WhatsApp
✅ Link para Google Maps com o endereço do evento
✅ Exportar/Importar configurações em JSON
✅ Auto-save das alterações
✅ Número de WhatsApp protegido (não editável)
✅ Design responsivo
✅ Animações e micro-interações
✅ Gerenciamento de convidados


ORIGINAL
--------
Projeto original: Next.js + TypeScript + Tailwind
Convertido para:  PHP 8 + MySQL + HTML5 + CSS3 + JavaScript ES6


CONTATO
-------
Número oficial: +55 17 98143-0356
