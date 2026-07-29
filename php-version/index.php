<?php
/**
 * CHOUETTE - Página Pública do Convite
 * Editorial Edition
 * 
 * Suporta personalização via URL: ?name=Maria
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/auth.php';

sendCorsHeaders();

$config = getFullConfig();

// Suporte a personalização via URL: ?name=Maria
$urlName = isset($_GET['name']) ? sanitizeInput($_GET['name'], 100) : '';
if (!empty($urlName)) {
    $config['guestName'] = $urlName;
}

$fixedWhatsApp = FIXED_WHATSAPP;
$mapsUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode(
    ($config['address'] ?? '') . ', ' . ($config['neighborhood'] ?? '') . ', ' .
    ($config['city'] ?? '') . ', ' . ($config['state'] ?? '')
);

// Parse event date for countdown
$dp = explode('/', $config['eventDate'] ?? '20/8');
$evDay = (int)($dp[0] ?? 20); $evMon = (int)($dp[1] ?? 8); $evYr = 2026;
$tp = explode(':', preg_replace('/[^0-9:]/', '', $config['eventTime'] ?? '19:00'));
$evHr = (int)($tp[0] ?? 19); $evMin = (int)($tp[1] ?? 0);

// Extract day number and month name from date
$dayNumber = $dp[0] ?? '20';
$monthNames = ['', 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
               'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
$monthNum = (int)($dp[1] ?? 8);
$monthName = strtoupper($monthNames[$monthNum] ?? 'AGOSTO');
$monthZero = str_pad($monthNum, 2, '0', STR_PAD_LEFT);

// Syllable mapping for month names
$syllables = mb_str_split($monthName);

// Registrar visualização (counter)
try {
    $pdo = getConnection();
    // Criar tabela views se não existir
    $pdo->exec("CREATE TABLE IF NOT EXISTS page_views (
        id INT AUTO_INCREMENT PRIMARY KEY,
        page VARCHAR(50) NOT NULL,
        viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        ip_address VARCHAR(45) DEFAULT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    
    $stmt = $pdo->prepare('INSERT INTO page_views (page, ip_address) VALUES (:page, :ip)');
    $stmt->execute([':page' => 'invitation', ':ip' => $_SERVER['REMOTE_ADDR'] ?? null]);
} catch (Exception $e) {
    // Silencioso - não quebrar a página por causa de analytics
}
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
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>✦</text></svg>" />
  <link rel="stylesheet" href="assets/css/style.css" />
  <link rel="manifest" href="manifest.json" />
  <meta name="theme-color" content="#8C4A32" />
</head>
<body>
  <div class="public-page">
    <!-- Card -->
    <div class="public-card-wrapper">
      <div class="invitation-card">
        <!-- Background -->
        <div class="card-bg">
          <div class="card-bg-image" style="background-image: url('<?= htmlspecialchars($config['backgroundImage'] ?? '') ?>')"></div>
        </div>

        <!-- Content -->
        <div class="card-content">
          <!-- TOP: Two-column editorial layout -->
          <div class="card-top">
            <!-- Left: Stacked Date + Syllables -->
            <div class="card-top-left">
              <div class="card-date-stacked">
                <div class="card-big-number"><?= htmlspecialchars($dayNumber) ?></div>
                <div class="card-small-number"><?= htmlspecialchars($monthZero) ?></div>
              </div>
              <div class="card-month-syllables">
                <?php foreach ($syllables as $letter): ?>
                  <span class="card-month-syllable"><?= htmlspecialchars($letter) ?></span>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Vertical Divider -->
            <div class="card-top-divider"></div>

            <!-- Right: Brand + Info -->
            <div class="card-top-right">
              <div class="card-brand"><?= htmlspecialchars($config['brandName'] ?? 'CHOUETTE') ?></div>
            </div>
            <div class="card-meta"><?= htmlspecialchars($config['eventDay'] ?? '') ?> &bull; <?= htmlspecialchars($config['eventTime'] ?? '') ?></div>
            <div class="card-save-date">SAVE THE DATE</div>
          </div>

          <!-- Info Section -->
          <div class="card-info">
            <?php if (!empty($config['guestName'])): ?>
              <p class="card-guest-name">— Olá, <?= htmlspecialchars($config['guestName']) ?>! —</p>
            <?php endif; ?>
            <div class="card-event-title"><?= htmlspecialchars($config['eventTitle'] ?? '') ?></div>
            <p class="card-headline">&ldquo;<?= htmlspecialchars($config['headline'] ?? '') ?>&rdquo;</p>
            <div class="card-location" style="margin-top:0.75rem;">
              <?= htmlspecialchars($config['address'] ?? '') ?><br/>
              <?= htmlspecialchars($config['neighborhood'] ?? '') ?>, <?= htmlspecialchars($config['city'] ?? '') ?><br/>
              <span class="highlight"><?= htmlspecialchars($config['valetInfo'] ?? '') ?></span>
              <span class="card-collab-info">Collab <?= htmlspecialchars($config['collaboration'] ?? '') ?> e CHOUETTE</span>
            </div>
          </div>

          <!-- Action -->
          <div class="card-action">
            <button type="button" class="btn-confirm" id="btn-confirm-rsvp">Confirme sua Presença</button>
            <a href="<?= htmlspecialchars($mapsUrl) ?>" target="_blank" rel="noopener noreferrer" class="card-map-link">
              <svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              Ver localização no mapa
            </a>
            <p class="card-whatsapp-note">A confirmação será realizada pelo WhatsApp</p>
          </div>
        </div>

        <!-- Bottom collab -->
        <div class="card-bottom-line"></div>
        <div class="card-collab">Collab <?= htmlspecialchars($config['collaboration'] ?? '') ?></div>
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
        <div class="countdown-item">
          <div class="countdown-number" id="c-hours">--</div>
          <div class="countdown-unit">Horas</div>
        </div>
        <div class="countdown-item">
          <div class="countdown-number" id="c-minutes">--</div>
          <div class="countdown-unit">Min</div>
        </div>
        <div class="countdown-item">
          <div class="countdown-number" id="c-seconds">--</div>
          <div class="countdown-unit">Seg</div>
        </div>
      </div>
    </div>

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
        <div id="rsvp-form">
          <div class="rsvp-field">
            <label for="rsvp-nome">Seu nome</label>
            <input type="text" id="rsvp-nome" placeholder="Digite seu nome completo" autocomplete="name" required maxlength="255" />
          </div>
          <div class="rsvp-field">
            <label for="rsvp-acompanhantes">Acompanhantes</label>
            <input type="number" id="rsvp-acompanhantes" value="0" min="0" max="10" />
          </div>
          <div class="rsvp-field">
            <label for="rsvp-telefone">Seu WhatsApp <span style="font-weight:400;text-transform:none;letter-spacing:0;">(opcional)</span></label>
            <input type="tel" id="rsvp-telefone" placeholder="Ex: 17 99800-0000" autocomplete="tel" pattern="[\d\s\-+()]{10,20}" />
          </div>
          <div class="rsvp-error" id="rsvp-error"></div>
          <button type="button" class="rsvp-btn" id="rsvp-submit">Confirmar</button>
        </div>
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
    document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeModal(); });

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

      var msg = decodeURIComponent('<?= rawurlencode($config['whatsappMessage'] ?? '') ?>');
      msg = msg.replace('[INFORME SEU NOME]', nome);
      if (acompanhantes > 0) {
        msg += ' Acompanhado de ' + acompanhantes + ' pessoa(s).';
      }

      var payload = JSON.stringify({ name: nome, guests_count: acompanhantes + 1, phone: telefone });

      fetch('api/guests.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: payload
      })
      .then(function(r) { return r.json(); })
      .then(function(data) {
        if (data && data.success === false) {
          var waUrl = 'https://wa.me/<?= $fixedWhatsApp ?>?text=' + encodeURIComponent(msg);
          window.open(waUrl, '_blank');
          closeModal();
          btnSubmit.disabled = false;
          btnSubmit.textContent = 'Confirmar';
          return;
        }
        formDiv.style.display = 'none';
        successDiv.style.display = 'block';

        setTimeout(function() {
          var waUrl = 'https://wa.me/<?= $fixedWhatsApp ?>?text=' + encodeURIComponent(msg);
          window.open(waUrl, '_blank');
          setTimeout(closeModal, 500);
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
