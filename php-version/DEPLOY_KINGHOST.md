# 🚀 GUIA DE DEPLOY — KingHost
## CHOUETTE — Sistema de Convite Digital

### 📌 Informações do Projeto
- **Domínio:** `https://lumierepropaganda.com.br/convite`
- **Servidor:** KingHost (painel próprio)
- **Tecnologia:** PHP 8+ / MySQL

---

## ✅ PASSO 1 — Criar o Banco de Dados MySQL

1. Acesse o **Painel KingHost**
2. Vá em **"Banco de Dados" → "MySQL"**
3. Clique em **"Criar Banco de Dados"**
4. Escolha um nome, por exemplo: `lumiere_convite`
5. Defina uma senha segura e **anote todos os dados**:
   - Host do MySQL (ex: `mysql.kinghost.net` ou `localhost`)
   - Nome do banco
   - Usuário
   - Senha
6. Após criar, clique em **"phpMyAdmin"** ao lado do banco
7. No phpMyAdmin, selecione o banco criado (menu lateral esquerdo)
8. Vá na aba **"SQL"**
9. **Copie e cole** o conteúdo do arquivo `sql/kinghost_install.sql`
10. Clique em **"Executar"**

✅ Banco configurado!

---

## ✅ PASSO 2 — Configurar as Credenciais no Projeto

1. Abra o arquivo **`config/database.php`**
2. Substitua os valores com os dados que você anotou:

```php
define('DB_HOST', 'mysql.kinghost.net');  // Host fornecido pelo KingHost
define('DB_NAME', 'lumiere_convite');      // Nome do banco
define('DB_USER', 'lumiere_convite');      // Usuário
define('DB_PASS', 'sua_senha_aqui');       // Senha
```

---

## ✅ PASSO 3 — Fazer Upload dos Arquivos via FTP

### 📁 Estrutura no servidor:
```
public_html/
├── (seus arquivos atuais do site)
└── convite/              ← CRIAR ESTA PASTA
    ├── index.php
    ├── admin.php
    ├── .htaccess
    ├── config/
    │   ├── database.php
    │   ├── app.php
    │   └── .htaccess      ← Protege a pasta (já incluso)
    ├── api/
    │   ├── get_config.php
    │   ├── save_config.php
    │   ├── reset_config.php
    │   └── guests.php
    ├── assets/
    │   ├── css/
    │   │   └── style.css
    │   ├── js/
    │   │   └── app.js
    │   └── images/
    │       └── chouette_bg.jpg  ← Sua imagem de fundo
    └── sql/
        └── (apenas para referência)
```

### 🔧 Como enviar via FTP:

| Campo | Valor |
|-------|-------|
| **Servidor FTP** | `ftp.lumierepropaganda.com.br` |
| **Usuário** | Seu usuário do KingHost |
| **Senha** | Sua senha do KingHost |
| **Porta** | 21 |

**Cliente FTP recomendado:** FileZilla (gratuito)

**Passos:**
1. Conecte-se ao FTP com seus dados
2. Navegue até a pasta **`public_html/`**
3. Crie uma pasta chamada **`convite`**
4. Selecione **TODOS os arquivos** da pasta `php-version/` do seu computador
5. Envie para dentro de **`public_html/convite/`**
6. Aguarde o upload completo

### 🔒 Permissões de Arquivos (importante!)

Após o upload, ajuste as permissões:

| Tipo | Permissão | Como definir no FileZilla |
|------|-----------|--------------------------|
| 📁 **Pastas** | `755` | Clique direito → "File Permissions…" → 755 |
| 📄 **Arquivos** | `644` | Clique direito → "File Permissions…" → 644 |

No **FileZilla**: selecione todos os arquivos/pastas enviados, clique com o botão direito → **"File Permissions…"** → marque as permissões corretas e clique OK.

---

## ✅ PASSO 4 — Verificar se Está Funcionando

Após o upload, acesse:

| Página | URL |
|--------|-----|
| 🏠 **Convite Público** | https://lumierepropaganda.com.br/convite/ |
| 🎨 **Admin / Editor** | https://lumierepropaganda.com.br/convite/admin.php |

### Teste rápido:
1. Acesse o **convite público** → deve mostrar o card do convite
2. Acesse o **admin** → deve carregar o editor completo
3. Altere algum campo no editor → deve salvar automaticamente
4. O preview deve atualizar em tempo real

---

## ⚠️ SOLUÇÃO DE PROBLEMAS

### ❌ Erro: "Connection refused"
**Causa:** Host do MySQL incorreto
**Solução:** No KingHost, geralmente é `mysql.kinghost.net` ou `localhost`. Tente ambos.

### ❌ Erro: "Access denied for user"
**Causa:** Usuário ou senha incorretos
**Solução:** Verifique as credenciais no painel KingHost

### ❌ Erro: "Unknown database"
**Causa:** Nome do banco incorreto
**Solução:** Verifique o nome exato no painel KingHost

### ❌ Tela em branco
**Causa:** Erro no PHP (display_errors desligado)
**Solução:** Verifique o log de erros no painel KingHost

### ❌ 403 Forbidden
**Causa:** Permissões de pasta incorretas
**Solução:** As pastas devem ter permissão 755 e arquivos 644

---

## 📝 Pré-requisitos do KingHost

O KingHost atende todos os requisitos:
- ✅ **PHP 8.0+** (ativado por padrão)
- ✅ **MySQL** (disponível no painel)
- ✅ **PDO MySQL** (habilitado por padrão)
- ✅ **mod_rewrite** (Apache)
- ✅ **FTP** para upload

---

## 🎯 Resumo do Deploy

```
┌──────────────────────────────────────────────────────────┐
│  1. Criar banco MySQL no KingHost                        │
│  2. Executar kinghost_install.sql via phpMyAdmin          │
│  3. Configurar database.php com credenciais               │
│  4. Upload via FTP para /public_html/convite/             │
│  5. Ajustar permissões: pastas=755, arquivos=644          │
│  6. Testar: lumierepropaganda.com.br/convite/             │
└──────────────────────────────────────────────────────────┘
```

**Tempo estimado:** 15-20 minutos
