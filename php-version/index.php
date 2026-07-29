<?php
/**
 * CHOUETTE - Página Pública do Convite
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/app.php';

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
        'shareMessage' => '', 'guestName' => '', 'backgroundImage' => 'assets/images/chouette_bg.jpg',
        'invitationUrl' => '', 'whatsappConfirmationNumber' => '5517981430356',
    ];
}

$fixedWhatsApp = '5517981430356';
$mapsUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode(
    ($config['address'] ?? '') . ', ' . ($config['neighborhood'] ?? '') . ', ' .
    ($config['city'] ?? '') . ', ' . ($config['state'] ?? '')
);

// Parse event date for countdown
$dp = explode('/', $config['eventDate'] ?? '20/8');
$evDay = (int)($dp[0] ?? 20); $evMon = (int)($dp[1] ?? 8); $evYr = 2026;
$tp = explode(':', preg_replace('/[^0-9:]/', '', $config['eventTime'] ?? '19:00'));
$evHr = (int)($tp[0] ?? 19); $evMin = (int)($tp[1] ?? 0);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <title><?= htmlspecialchars($config['eventTitle'] ?? 'Convite Chouette') ?></title>
  <meta name="description" content="<?= htmlspecialchars($config['headline'] ?? '') ?>" />
  <meta property="og:title" content="<?= htmlspecialchars($config['eventTitle'] ?? '') ?>" />
  <meta property="og:description" content="<?= htmlspecialchars($config['headline'] ?? '') ?>" />
  <meta property="og:type" content="website" />
  <?php if (!empty($config['backgroundImage'])): ?>
  <meta property="og:image" content="<?= htmlspecialchars($config['backgroundImage']) ?>" />
  <?php endif; ?>
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎉</text></svg>" />
  <link rel="stylesheet" href="assets/css/style.css" />
  <style>
    .public-page { min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; background: #EBE9E2; padding: 1.5rem; }
    .public-card-wrapper { margin-bottom: 1rem; animation: fadeIn 600ms ease; }
    .public-footer { margin-top: 2rem; font-size: 9px; color: var(--color-muted); text-align: center; letter-spacing: 0.1em; }
    .public-map-link { display: inline-block; font-size: 10px; color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.12em; font-weight: 700; text-decoration: none; transition: color 250ms ease; animation: fadeIn 800ms ease; margin-top: 0.75rem; }
    .public-map-link:hover { color: var(--color-accent); }

    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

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
      padding: 1.5rem; text-align: center;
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
      transition: border-color var(--transition-fast);
      background: var(--color-bg);
    }
    .rsvp-field input:focus { border-color: var(--color-secondary); }

    .rsvp-btn {
      width: 100%; padding: 0.8rem;
      background: var(--color-secondary); color: #fff;
      font-size: 11px; font-weight: 700;
      text-transform: uppercase; letter-spacing: 0.12em;
      border: none; border-radius: var(--radius-sm);
      cursor: pointer; transition: background var(--transition-fast);
    }
    .rsvp-btn:hover { background: #3d4d40; }
    .rsvp-btn:disabled { opacity: 0.5; cursor: not-allowed; }

    .rsvp-close {
      position: absolute; top: 0.75rem; right: 0.75rem;
      background: none; border: none; color: rgba(255,255,255,0.7);
      cursor: pointer; font-size: 1.25rem; line-height: 1;
      transition: color var(--transition-fast);
    }
    .rsvp-close:hover { color: #fff; }

    .rsvp-success {
      display: none; text-align: center; padding: 1rem 0;
    }
    .rsvp-success-icon {
      width: 48px; height: 48px; margin: 0 auto 0.75rem;
      background: var(--color-success); border-radius: 50%;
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
  <div class="public-page">
    <!-- Card -->
    <div class="public-card-wrapper">
      <div class="invitation-card">
        <div class="card-bg">
          <div class="card-bg-image" style="background-image: url('<?= htmlspecialchars($config['backgroundImage'] ?? '') ?>')"></div>
          <div class="card-bg-overlay"></div>
        </div>
        <div class="card-content">
          <div class="card-header">
            <div class="card-brand"><?= htmlspecialchars($config['brandName'] ?? 'CHOUETTE') ?></div>
            <div class="card-collab"><?= htmlspecialchars($config['collaboration'] ?? '') ?></div>
          </div>
          <div class="card-body">
            <?php if (!empty($config['guestName'])): ?>
              <p class="card-guest-name">Olá, <?= htmlspecialchars($config['guestName']) ?>!</p>
            <?php endif; ?>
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
            <button type="button" class="btn-confirm" id="btn-confirm-rsvp">Confirmar Presença</button>
            <a href="<?= htmlspecialchars($mapsUrl) ?>" target="_blank" rel="noopener noreferrer" class="card-map-link">Ver localização no mapa</a>
            <p class="card-whatsapp-note">A confirmação será realizada pelo WhatsApp</p>
          </div>
        </div>
        <div class="card-bottom-bar"></div>
      </div>
    </div>

    <!-- Countdown Timer -->
    <div class="countdown-section" id="countdown-section">
      <div class="countdown-label" id="countdown-label">Faltam</div>
      <div class="countdown-grid" id="countdown">
        <div class="countdown-item">
          <div class="countdown-number" id="c-days">--</div>
          <div class="countdown-unit">Dias</div>
        </div>
        <span class="countdown-colon">:</span>
        <div class="countdown-item">
          <div class="countdown-number" id="c-hours">--</div>
          <div class="countdown-unit">Horas</div>
        </div>
        <span class="countdown-colon">:</span>
        <div class="countdown-item">
          <div class="countdown-number" id="c-minutes">--</div>
          <div class="countdown-unit">Min</div>
        </div>
        <span class="countdown-colon">:</span>
        <div class="countdown-item">
          <div class="countdown-number" id="c-seconds">--</div>
          <div class="countdown-unit">Seg</div>
        </div>
      </div>
    </div>

    <!-- Map Link -->
    <a href="<?= htmlspecialchars($mapsUrl) ?>" target="_blank" rel="noopener noreferrer" class="public-map-link">Ver localização no mapa</a>

    <div class="public-footer">CHOUETTE &mdash; Event Invitation Studio</div>
  </div>

  <!-- ── RSVP Modal ── -->
  <div class="rsvp-overlay" id="rsvp-overlay">
    <div class="rsvp-modal">
      <div class="rsvp-modal-header" style="position:relative;">
        <button type="button" class="rsvp-close" id="rsvp-close" aria-label="Fechar">&times;</button>
        <h3>Confirmar Presença</h3>
        <p>Coquetel de Lançamento</p>
      </div>
      <div class="rsvp-modal-body">
        <!-- Form -->
        <div id="rsvp-form">
          <div class="rsvp-field">
            <label for="rsvp-nome">Seu nome</label>
            <input type="text" id="rsvp-nome" placeholder="Digite seu nome completo" autocomplete="name" />
          </div>
          <div class="rsvp-field">
            <label for="rsvp-acompanhantes">Acompanhantes</label>
            <input type="number" id="rsvp-acompanhantes" value="0" min="0" max="10" />
          </div>
          <div class="rsvp-field">
            <label for="rsvp-telefone">Seu WhatsApp <span style="font-weight:400;text-transform:none;letter-spacing:0;">(opcional)</span></label>
            <input type="tel" id="rsvp-telefone" placeholder="Ex: 17 99800-0000" autocomplete="tel" />
          </div>
          <div class="rsvp-error" id="rsvp-error"></div>
          <button type="button" class="rsvp-btn" id="rsvp-submit">Confirmar</button>
        </div>
        <!-- Success -->
        <div class="rsvp-success" id="rsvp-success">
          <div class="rsvp-success-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
          </div>
          <h4>Confirmação enviada!</h4>
          <p>Você será redirecionado para o WhatsApp...</p>
        </div>
      </div>
    </div>
  </div>

  <script>
  (function() {
    // ── Countdown ──
    var target = new Date(<?= $evYr ?>, <?= $evMon - 1 ?>, <?= $evDay ?>, <?= $evHr ?>, <?= $evMin ?>, 0);
    var label = document.getElementById('countdown-label');

    function tick() {
      var diff = target - new Date();
      if (diff <= 0) {
        document.getElementById('c-days').textContent = '00';
        document.getElementById('c-hours').textContent = '00';
        document.getElementById('c-minutes').textContent = '00';
        document.getElementById('c-seconds').textContent = '00';
        if (label) label.textContent = 'Evento já realizado!';
        return;
      }
      var d = Math.floor(diff / 86400000);
      var h = Math.floor((diff % 86400000) / 3600000);
      var m = Math.floor((diff % 3600000) / 60000);
      var s = Math.floor((diff % 60000) / 1000);
      document.getElementById('c-days').textContent = String(d).padStart(2,'0');
      document.getElementById('c-hours').textContent = String(h).padStart(2,'0');
      document.getElementById('c-minutes').textContent = String(m).padStart(2,'0');
      document.getElementById('c-seconds').textContent = String(s).padStart(2,'0');
    }
    tick();
    setInterval(tick, 1000);

    // ── RSVP Modal ──
    var overlay = document.getElementById('rsvp-overlay');
    var btnOpen = document.getElementById('btn-confirm-rsvp');
    var btnClose = document.getElementById('rsvp-close');
    var btnSubmit = document.getElementById('rsvp-submit');
    var formDiv = document.getElementById('rsvp-form');
    var successDiv = document.getElementById('rsvp-success');
    var errorDiv = document.getElementById('rsvp-error');
    var inputNome = document.getElementById('rsvp-nome');
    var inputAcomp = document.getElementById('rsvp-acompanhantes');
    var inputTel = document.getElementById('rsvp-telefone');

    function openModal() { overlay.classList.add('open'); inputNome.focus(); }
    function closeModal() { overlay.classList.remove('open'); }

    btnOpen.addEventListener('click', openModal);
    btnClose.addEventListener('click', closeModal);
    overlay.addEventListener('click', function(e) { if (e.target === overlay) closeModal(); });

    // Enter no campo nome dispara submit
    inputNome.addEventListener('keydown', function(e) { if (e.key === 'Enter') btnSubmit.click(); });

    btnSubmit.addEventListener('click', function() {
      var nome = inputNome.value.trim();
      if (!nome) {
        errorDiv.textContent = 'Por favor, digite seu nome.';
        errorDiv.style.display = 'block';
        inputNome.focus();
        return;
      }

      errorDiv.style.display = 'none';
      btnSubmit.disabled = true;
      btnSubmit.textContent = 'Enviando...';

      var acompanhantes = parseInt(inputAcomp.value) || 0;
      var telefone = inputTel.value.trim();

      // Monta mensagem personalizada do WhatsApp
      var msg = decodeURIComponent('<?= rawurlencode($config['whatsappMessage'] ?? '') ?>');
      msg = msg.replace('[INFORME SEU NOME]', nome);
      // Adiciona acompanhantes
      if (acompanhantes > 0) {
        msg += ' Acompanhado de ' + acompanhantes + ' pessoa(s).';
      }

      // Salva no banco via API
      var payload = JSON.stringify({ name: nome, guests_count: acompanhantes + 1, phone: telefone });

      fetch('api/guests.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: payload
      })
      .then(function(r) { return r.json(); })
      .then(function(data) {
        if (data && data.success === false) {
          // API returned error - open WhatsApp directly
          var waUrl = 'https://wa.me/<?= $fixedWhatsApp ?>?text=' + encodeURIComponent(msg);
          window.open(waUrl, '_blank');
          closeModal();
          btnSubmit.disabled = false;
          btnSubmit.textContent = 'Confirmar';
          return;
        }
        // Mostra sucesso
        formDiv.style.display = 'none';
        successDiv.style.display = 'block';

        // Abre WhatsApp após 1s
        setTimeout(function() {
          var waUrl = 'https://wa.me/<?= $fixedWhatsApp ?>?text=' + encodeURIComponent(msg);
          window.open(waUrl, '_blank');
          // Fecha modal após abrir WhatsApp
          setTimeout(closeModal, 500);
          // Reset após fechar
          setTimeout(function() {
            formDiv.style.display = 'block';
            successDiv.style.display = 'none';
            btnSubmit.disabled = false;
            btnSubmit.textContent = 'Confirmar';
            inputNome.value = '';
            inputTel.value = '';
            inputAcomp.value = '0';
          }, 2000);
        }, 1000);
      })
      .catch(function() {
        // Se a API falhar, abre WhatsApp mesmo assim
        var waUrl = 'https://wa.me/<?= $fixedWhatsApp ?>?text=' + encodeURIComponent(msg);
        window.open(waUrl, '_blank');
        closeModal();
        btnSubmit.disabled = false;
        btnSubmit.textContent = 'Confirmar';
      });
    });
  })();
  </script>
</body>
</html>
