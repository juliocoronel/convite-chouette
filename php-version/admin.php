<?php
/**
 * CHOUETTE - Painel Administrativo
 * 
 * Interface completa para editar o convite digital em tempo real.
 * Protegido por senha de acesso.
 */

// Configurações de sessão ANTES de iniciar a sessão
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Lax');

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/app.php';

// ───────────────────────────────────────────────────────────────
// AUTH - Login/Logout
// ───────────────────────────────────────────────────────────────
$adminPassword = getConfig('adminPassword') ?: 'chouette2026';
$error = '';

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    if ($_POST['password'] === $adminPassword) {
        $_SESSION['chouette_admin'] = true;
    } else {
        $error = 'Senha incorreta.';
    }
}

// Verificar autenticação
$authenticated = isset($_SESSION['chouette_admin']);

// ───────────────────────────────────────────────────────────────
// DADOS (só carrega se autenticado)
// ───────────────────────────────────────────────────────────────
$config = [];
$fixedWhatsApp = '5517981430356';

if ($authenticated) {
    $config = getAllConfig();
    if (empty($config)) {
        $config = [
            'brandName' => 'CHOUETTE', 'collaboration' => 'Óticas Rio Preto',
            'eventTitle' => 'Coquetel de lançamento Primavera-Verão Chouette',
            'headline' => 'Uma nova estação está prestes a florescer.',
            'presentationText' => 'Venha celebrar conosco as tendências que irão marcar a nova temporada.',
            'eventDate' => '20/8', 'eventDay' => 'Quinta-feira', 'eventTime' => '19:00 horas',
            'address' => 'Rua XV de Novembro, 4125', 'neighborhood' => 'Redentora',
            'city' => 'São José do Rio Preto', 'state' => 'SP',
            'valetInfo' => 'Valet no local.',
            'confirmationText' => 'Por gentileza, confirme sua presença com a nossa equipe.',
            'whatsappMessage' => 'Meu nome é [INFORME SEU NOME] Gostaria de confirmar minha presença no Coquetel de lançamento Primavera-Verão Chouette, collab Óticas Rio Preto, no dia 20/8, às 19:00 horas.',
            'shareMessage' => 'Olá! Tenho o prazer de convidar você para o Coquetel de lançamento Primavera-Verão Chouette, collab Óticas Rio Preto.\n\nUma nova estação está prestes a florescer.\n\nConfira todos os detalhes do evento e confirme sua presença:\n\n[LINK DO CONVITE]',
            'guestName' => '', 'backgroundImage' => 'assets/images/chouette_bg.jpg',
            'logoUrl' => '', 'invitationUrl' => '',
            'whatsappConfirmationNumber' => '5517981430356',
            'primaryColor' => '#fdfcf9', 'secondaryColor' => '#4A5D4E', 'accentColor' => '#C5B358',
        ];
    }
}

// Se não autenticado, exibe tela de login
if (!$authenticated):
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CHOUETTE — Login</title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <style>
    .login-page {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      background: #EBE9E2;
      padding: 2rem;
    }
    .login-box {
      background: white;
      padding: 2.5rem;
      border: 1px solid var(--color-border);
      box-shadow: 0 20px 60px rgba(0,0,0,0.1);
      max-width: 360px;
      width: 100%;
      text-align: center;
    }
    .login-logo {
      width: 48px;
      height: 48px;
      background: var(--color-secondary);
      border-radius: var(--radius-sm);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-family: var(--font-serif);
      font-size: 1.75rem;
      margin: 0 auto 1rem;
    }
    .login-title {
      font-family: var(--font-serif);
      font-size: 1.25rem;
      color: var(--color-secondary);
      letter-spacing: 0.08em;
      margin-bottom: 0.25rem;
    }
    .login-sub {
      font-size: 10px;
      color: var(--color-muted);
      text-transform: uppercase;
      letter-spacing: 0.15em;
      margin-bottom: 1.5rem;
    }
    .login-input {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid var(--color-border);
      font-size: 0.9rem;
      text-align: center;
      outline: none;
      transition: border-color var(--transition-fast);
      background: var(--color-bg);
    }
    .login-input:focus {
      border-color: var(--color-secondary);
    }
    .login-btn {
      width: 100%;
      padding: 0.75rem;
      background: var(--color-secondary);
      color: white;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.15em;
      border: none;
      cursor: pointer;
      margin-top: 0.75rem;
      transition: background var(--transition-fast);
    }
    .login-btn:hover { background: #3d4d40; }
    .login-error {
      color: #e11d48;
      font-size: 0.8rem;
      margin-top: 0.75rem;
    }
  </style>
</head>
<body>
  <div class="login-page">
    <div class="login-box">
      <div class="login-logo">C</div>
      <div class="login-title">CHOUETTE</div>
      <div class="login-sub">Event Invitation Studio</div>
      <form method="post">
        <input type="password" name="password" class="login-input" placeholder="Digite a senha" autofocus />
        <button type="submit" class="login-btn">Entrar</button>
      </form>
      <?php if ($error): ?>
        <div class="login-error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <div style="margin-top: 1.5rem; font-size: 8px; color: var(--color-muted); letter-spacing: 0.1em;">
        <a href="index.php" style="color: var(--color-secondary);">← Voltar ao convite</a>
      </div>
    </div>
  </div>
</body>
</html>
<?php
    exit;
endif; // fim login
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CHOUETTE — Event Invitation Studio</title>
  <meta name="description" content="Convite Digital Premium Chouette" />
  <link rel="stylesheet" href="assets/css/style.css" />
  <style>
    .file-input-hidden { display: none; }

    /* ── RSVP Modal ── */
    .rsvp-overlay {
      position: fixed; inset: 0; z-index: 9999;
      background: rgba(0,0,0,0.5);
      display: flex; align-items: center; justify-content: center;
      opacity: 0; visibility: hidden;
      transition: opacity 300ms ease, visibility 300ms ease;
      padding: 1.5rem;
    }
    .rsvp-overlay.open { opacity: 1; visibility: visible; }

    .rsvp-modal {
      background: #fff; max-width: 380px; width: 100%;
      box-shadow: 0 30px 80px rgba(0,0,0,0.3);
      transform: translateY(20px) scale(0.97);
      transition: transform 300ms ease;
    }
    .rsvp-overlay.open .rsvp-modal { transform: translateY(0) scale(1); }

    .rsvp-modal-header {
      background: var(--color-secondary); color: #fff;
      padding: 1.5rem; text-align: center; position: relative;
    }
    .rsvp-modal-header h3 {
      font-family: var(--font-serif); font-size: 1.1rem;
      letter-spacing: 0.06em; margin-bottom: 0.25rem;
    }
    .rsvp-modal-header p {
      font-size: 10px; letter-spacing: 0.1em;
      text-transform: uppercase; opacity: 0.8;
    }

    .rsvp-modal-body { padding: 1.5rem; }

    .rsvp-field { margin-bottom: 1rem; }
    .rsvp-field label {
      display: block; font-size: 9px; font-weight: 700;
      text-transform: uppercase; letter-spacing: 0.1em;
      color: var(--color-muted); margin-bottom: 0.35rem;
    }
    .rsvp-field input {
      width: 100%; padding: 0.7rem 0.75rem;
      font-size: 0.9rem; border: 1px solid var(--color-border);
      border-radius: var(--radius-sm); outline: none;
      transition: border-color 0.15s ease;
      background: var(--color-bg);
    }
    .rsvp-field input:focus { border-color: var(--color-secondary); }

    .rsvp-btn {
      width: 100%; padding: 0.8rem;
      background: var(--color-secondary); color: #fff;
      font-size: 11px; font-weight: 700;
      text-transform: uppercase; letter-spacing: 0.12em;
      border: none; border-radius: var(--radius-sm);
      cursor: pointer; transition: background 0.15s ease;
    }
    .rsvp-btn:hover { background: #3d4d40; }
    .rsvp-btn:disabled { opacity: 0.5; cursor: not-allowed; }

    .rsvp-close {
      position: absolute; top: 0.75rem; right: 0.75rem;
      background: none; border: none; color: rgba(255,255,255,0.7);
      cursor: pointer; font-size: 1.25rem; line-height: 1;
    }
    .rsvp-close:hover { color: #fff; }

    .rsvp-success {
      display: none; text-align: center; padding: 1rem 0;
    }
    .rsvp-success-icon {
      width: 48px; height: 48px; margin: 0 auto 0.75rem;
      background: #059669; border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
    }
    .rsvp-success-icon svg { width: 24px; height: 24px; stroke: #fff; }
    .rsvp-success h4 {
      font-family: var(--font-serif); color: var(--color-secondary);
      font-size: 1rem; margin-bottom: 0.25rem;
    }
    .rsvp-success p { font-size: 0.8rem; color: var(--color-muted); }

    .rsvp-error {
      display: none; font-size: 0.78rem; color: var(--color-error);
      text-align: center; margin-bottom: 0.75rem;
    }
  </style>
</head>
<body>
  <div class="app-container">
    <!-- NAVBAR -->
    <nav class="navbar">
      <div class="navbar-brand">
        <div class="navbar-logo">C</div>
        <h1 class="navbar-title">CHOUETTE <span>Event Invitation Studio</span></h1>
      </div>
      <div class="navbar-tabs">
        <button class="navbar-tab active" data-mode="editor" id="nav-editor">
          <svg class="icon" viewBox="0 0 24 24" width="14" height="14"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
          Editor
        </button>
        <button class="navbar-tab" data-mode="preview" id="nav-preview">
          <svg class="icon" viewBox="0 0 24 24" width="14" height="14"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          Visualizar
        </button>
      </div>
      <div class="navbar-actions">
        <button class="btn-link-visible" id="btn-copy-link">
          <svg class="icon" viewBox="0 0 24 24" width="14" height="14"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
          Link
        </button>
        <button class="btn-whatsapp-share" id="btn-whatsapp-share">
          <svg class="icon" viewBox="0 0 24 24" width="14" height="14"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
          <span>WhatsApp</span>
        </button>
        <a href="?logout=1" class="btn-link-visible" style="text-decoration:none;color:var(--color-muted);" title="Sair">
          <svg class="icon" viewBox="0 0 24 24" width="14" height="14"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        </a>
      </div>
    </nav>

    <!-- MAIN -->
    <div class="main-content">
      <!-- EDITOR PANEL -->
      <div class="editor-panel" id="editor-panel">
        <div class="editor-tabs">
          <button class="editor-tab active" data-tab="event">Evento</button>
          <button class="editor-tab" data-tab="design">Design</button>
          <button class="editor-tab" data-tab="whatsapp">WhatsApp</button>
          <button class="editor-tab" data-tab="share">Compartilhar</button>
        </div>
        <div class="editor-content" id="editor-form">
          <div class="editor-section active" id="section-event">
            <h3 class="section-title">Identidade do Evento</h3>
            <div class="form-grid form-grid-2">
              <?= inputGroup('brandName', 'Marca Principal', $config['brandName'], 'Ex: CHOUETTE') ?>
              <?= inputGroup('collaboration', 'Parceria / Collab', $config['collaboration'], 'Ex: Óticas Rio Preto') ?>
            </div>
            <?= inputGroup('eventTitle', 'Título do Evento', $config['eventTitle']) ?>
            <?= inputGroup('headline', 'Headline', $config['headline']) ?>
            <h3 class="section-title">Data e Local</h3>
            <div class="form-grid form-grid-3">
              <?= inputGroup('eventDate', 'Data', $config['eventDate'], 'Ex: 20/8') ?>
              <?= inputGroup('eventDay', 'Dia da Semana', $config['eventDay'], 'Ex: Quinta-feira') ?>
              <?= inputGroup('eventTime', 'Horário', $config['eventTime'], 'Ex: 19:00') ?>
            </div>
            <?= inputGroup('address', 'Endereço', $config['address']) ?>
            <div class="form-grid form-grid-3">
              <?= inputGroup('neighborhood', 'Bairro', $config['neighborhood']) ?>
              <?= inputGroup('city', 'Cidade', $config['city']) ?>
              <?= inputGroup('state', 'Estado', $config['state']) ?>
            </div>
          </div>
          <div class="editor-section" id="section-design">
            <h3 class="section-title">Estilo Visual</h3>
            <?= textareaGroup('presentationText', 'Texto de Apresentação', $config['presentationText']) ?>
            <?= inputGroup('backgroundImage', 'URL da Imagem de Fundo', $config['backgroundImage'], 'https://...') ?>
            <?= inputGroup('guestName', 'Nome do Convidado (Preview)', $config['guestName'], 'Ex: Maria') ?>
            <?= inputGroup('valetInfo', 'Informação de Valet/Serviço', $config['valetInfo']) ?>
          </div>
          <div class="editor-section" id="section-whatsapp">
            <h3 class="section-title">RSVP WhatsApp</h3>
            <div class="whatsapp-fixed">
              <div class="whatsapp-fixed-header"><span>WhatsApp Oficial</span><span class="whatsapp-badge">PROTEGIDO</span></div>
              <p class="whatsapp-fixed-number">+55 17 98143-0356</p>
              <p class="whatsapp-fixed-note">Este número é fixo para o sistema e não pode ser alterado.</p>
            </div>
            <?= inputGroup('confirmationText', 'Chamada Confirmação', $config['confirmationText']) ?>
            <?= textareaGroup('whatsappMessage', 'Mensagem Pré-preenchida', $config['whatsappMessage']) ?>
          </div>
          <div class="editor-section" id="section-share">
            <h3 class="section-title">Compartilhamento</h3>
            <?= inputGroup('invitationUrl', 'URL do Convite', $config['invitationUrl'], 'https://...') ?>
            <?= textareaGroup('shareMessage', 'Mensagem de Envio', $config['shareMessage']) ?>
          </div>
        </div>
        <div class="editor-footer">
          <button class="btn-generate" id="btn-generate">
            <svg class="icon" viewBox="0 0 24 24" width="14" height="14" style="margin-right:0.5rem;"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
            Gerar Convite
          </button>
          <div class="editor-actions-grid">
            <button class="btn-outline" id="btn-export">Exportar</button>
            <label class="btn-outline" style="cursor:pointer;display:flex;align-items:center;justify-content:center;">
              Importar
              <input type="file" id="btn-import" class="file-input-hidden" accept=".json" />
            </label>
          </div>
          <button class="btn-reset" id="btn-reset">Resetar Configurações</button>
        </div>
      </div>

      <!-- PREVIEW AREA -->
      <div class="preview-area" id="preview-area">
        <div class="preview-label">Live Invitation Preview</div>
        <div class="viewport-toggles">
          <button class="viewport-btn active" data-viewport="mobile" id="vp-mobile">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
          </button>
          <button class="viewport-btn" data-viewport="desktop" id="vp-desktop">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="2" y1="21" x2="22" y2="21"/></svg>
          </button>
        </div>
        <div class="preview-wrapper mobile" id="preview-wrapper">
          <div class="invitation-card" id="invitation-card">
            <div class="card-bg">
              <div class="card-bg-image" style="background-image:url('<?= htmlspecialchars($config['backgroundImage'] ?? '') ?>')"></div>
              <div class="card-bg-overlay"></div>
            </div>
            <div class="card-content">
              <div class="card-header">
                <div class="card-brand"><?= htmlspecialchars($config['brandName'] ?? 'CHOUETTE') ?></div>
                <div class="card-collab"><?= htmlspecialchars($config['collaboration'] ?? '') ?></div>
              </div>
              <div class="card-body">
                <?php if (!empty($config['guestName'])): ?><p class="card-guest-name">Olá, <?= htmlspecialchars($config['guestName']) ?>!</p><?php endif; ?>
                <p class="card-headline">&ldquo;<?= htmlspecialchars($config['headline'] ?? '') ?>&rdquo;</p>
                <div class="card-event-title"><?= htmlspecialchars($config['eventTitle'] ?? '') ?></div>
                <div class="card-divider"></div>
                <div class="card-date"><?= htmlspecialchars($config['eventDate'] ?? '') ?></div>
                <div class="card-meta"><?= htmlspecialchars($config['eventDay'] ?? '') ?> &bull; <?= htmlspecialchars($config['eventTime'] ?? '') ?></div>
                <div class="card-location">
                  <?= htmlspecialchars($config['address'] ?? '') ?><br/>
                  <?= htmlspecialchars($config['neighborhood'] ?? '') ?>, <?= htmlspecialchars($config['city'] ?? '') ?><br/>
                  <span class="highlight"><?= htmlspecialchars($config['valetInfo'] ?? '') ?></span>
                </div>
              </div>
              <div class="card-action">
                <a href="https://wa.me/<?= $fixedWhatsApp ?>?text=<?= urlencode($config['whatsappMessage'] ?? '') ?>" target="_blank" rel="noopener noreferrer" class="btn-confirm">Confirmar Presença</a>
                <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode(($config['address'] ?? '').', '.($config['neighborhood'] ?? '').', '.($config['city'] ?? '').', '.($config['state'] ?? '')) ?>" target="_blank" rel="noopener noreferrer" class="card-map-link">Ver localização no mapa</a>
                <p class="card-whatsapp-note">A confirmação será realizada pelo WhatsApp</p>
              </div>
            </div>
            <div class="card-bottom-bar"></div>
          </div>
        </div>
        <!-- Guests Section -->
        <div id="guests-container"></div>
      </div>
    </div>
  </div>

  <!-- RSVP Modal -->
  <div class="rsvp-overlay" id="rsvp-overlay-admin">
    <div class="rsvp-modal">
      <div class="rsvp-modal-header" style="position:relative;">
        <button type="button" class="rsvp-close" data-rsvp-close aria-label="Fechar">&times;</button>
        <h3>Confirmar Presença</h3>
        <p>Teste de confirmação</p>
      </div>
      <div class="rsvp-modal-body">
        <div id="rsvp-form-admin">
          <div class="rsvp-field">
            <label for="rsvp-nome-admin">Seu nome</label>
            <input type="text" id="rsvp-nome-admin" placeholder="Digite seu nome completo" />
          </div>
          <div class="rsvp-field">
            <label for="rsvp-acompanhantes-admin">Acompanhantes</label>
            <input type="number" id="rsvp-acompanhantes-admin" value="0" min="0" max="10" />
          </div>
          <div class="rsvp-field">
            <label for="rsvp-telefone-admin">WhatsApp <span style="font-weight:400;text-transform:none;letter-spacing:0;">(opcional)</span></label>
            <input type="tel" id="rsvp-telefone-admin" placeholder="Ex: 17 99800-0000" />
          </div>
          <div class="rsvp-error" id="rsvp-error-admin"></div>
          <button type="button" class="rsvp-btn" id="rsvp-submit-admin">Confirmar</button>
        </div>
        <div class="rsvp-success" id="rsvp-success-admin">
          <div class="rsvp-success-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
          </div>
          <h4>Confirmação enviada!</h4>
          <p>Redirecionando para o WhatsApp...</p>
        </div>
      </div>
    </div>
  </div>

  <script src="assets/js/app.js"></script>
</body>
</html>
<?php

// =============================================================
// HELPERS
// =============================================================
function inputGroup(string $id, string $label, string $value = '', string $placeholder = ''): string {
    $v = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    $p = htmlspecialchars($placeholder, ENT_QUOTES, 'UTF-8');
    return <<<HTML
<div class="input-group"><label for="{$id}">{$label}</label><input type="text" id="{$id}" class="editor-field" value="{$v}" placeholder="{$p}" /></div>
HTML;
}

function textareaGroup(string $id, string $label, string $value = '', string $placeholder = ''): string {
    $v = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    $p = htmlspecialchars($placeholder, ENT_QUOTES, 'UTF-8');
    return <<<HTML
<div class="input-group"><label for="{$id}">{$label}</label><textarea id="{$id}" class="editor-field" rows="3" placeholder="{$p}">{$v}</textarea></div>
HTML;
}
