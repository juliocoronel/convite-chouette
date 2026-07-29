# 🚀 CONFIGURAÇÃO DE DEPLOY — CHOUETTE

## 📡 FTP

```
HOST: ftp.lumierepropaganda.com.br
USER: lumierepropaganda
PASS: j18v30g26
ROOT: /www/convite
```

## 🌐 URLs

| Página | URL |
|--------|-----|
| Convite Público | https://lumierepropaganda.com.br/convite/ |
| Admin / Editor | https://lumierepropaganda.com.br/convite/admin.php |

## 📦 Como fazer deploy

### Opção 1 — Script automático (recomendado)

```bash
# No terminal, dentro da pasta php-version/
./deploy.sh
```

### Opção 2 — Manual via FileZilla

1. Conecte no FTP com os dados acima
2. Navegue até `/www/convite/`
3. Envie todos os arquivos da pasta `php-version/`
4. Ajuste permissões: pastas = 755, arquivos = 644

### Opção 3 — curl (linha de comando)

```bash
curl -k --user "lumierepropaganda:j18v30g26" --ftp-create-dirs \
  -T "index.php" "ftp://ftp.lumierepropaganda.com.br/www/convite/index.php"
```

## 📁 Estrutura de arquivos enviados

```
/www/convite/
├── index.php
├── admin.php
├── .htaccess
├── config/
│   ├── database.php
│   ├── app.php
│   └── .htaccess
├── api/
│   ├── get_config.php
│   ├── save_config.php
│   ├── reset_config.php
│   └── guests.php
└── assets/
    ├── css/
    │   └── style.css
    └── js/
        └── app.js
```

## 🗄️ Banco de Dados (MySQL)

As configurações atuais do `config/database.php` usam placeholders. 
Antes de funcionar completamente, crie o banco no **Painel KingHost** 
e atualize as credenciais no arquivo.
