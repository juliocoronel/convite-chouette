/**
 * CHOUETTE - Sistema de Convite Digital
 * JavaScript Principal
 * 
 * Gerencia: Editor, Preview, API Calls, Compartilhamento, Convidados
 */

const CHOUETTE = (() => {
  'use strict';

  // =============================================================
  // CONFIG
  // =============================================================
  const API = {
    getConfig:  'api/get_config.php',
    saveConfig: 'api/save_config.php',
    resetConfig: 'api/reset_config.php',
    guests:     'api/guests.php',
  };

  const FIXED_WHATSAPP = '5517981430356';

  // =============================================================
  // STATE
  // =============================================================
  let state = {
    config: null,
    activeTab: 'event',
    viewMode: 'editor',
    viewport: 'mobile',
  };

  let els = {};

  // =============================================================
  // API HELPERS
  // =============================================================
  async function fetchAPI(url, options = {}) {
    try {
      const res = await fetch(url, {
        headers: { 'Content-Type': 'application/json' },
        ...options,
      });
      return await res.json();
    } catch (err) {
      console.error('API Error:', err);
      return { success: false, message: 'Erro de conexão com o servidor.' };
    }
  }

  async function loadConfig() {
    const res = await fetchAPI(API.getConfig);
    if (res.success && res.data) {
      res.data.whatsappConfirmationNumber = FIXED_WHATSAPP;
      state.config = res.data;
      renderPreview();
      renderForm();
    } else {
      showToast('Erro ao carregar configurações.');
    }
  }

  async function saveConfig(data) {
    const payload = { ...data };
    delete payload.whatsappConfirmationNumber;
    const res = await fetchAPI(API.saveConfig, {
      method: 'POST',
      body: JSON.stringify(payload),
    });
    if (res.success) showToast('Configurações salvas com sucesso!');
    else showToast('Erro ao salvar: ' + (res.message || 'desconhecido'));
  }

  async function resetConfig() {
    if (!confirm('Tem certeza que deseja resetar todas as configurações?')) return;
    const res = await fetchAPI(API.resetConfig, { method: 'POST' });
    if (res.success) { showToast('Configurações resetadas!'); await loadConfig(); }
    else showToast('Erro ao resetar.');
  }

  // =============================================================
  // RENDER: PREVIEW
  // =============================================================
  function renderPreview() {
    const c = state.config;
    if (!c) return;
    const card = document.getElementById('invitation-card');
    if (!card) return;

    const mapsUrl = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(`${c.address || ''}, ${c.neighborhood || ''}, ${c.city || ''}, ${c.state || ''}`)}`;

    // Parse month from date
    const dateParts = (c.eventDate || '20/8').split('/');
    const dayNumber = dateParts[0] || '20';
    const monthNum = parseInt(dateParts[1] || 8);
    const monthNames = ['', 'Janeiro', 'Fevereiro', 'Mar\u00e7o', 'Abril', 'Maio', 'Junho',
               'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
    const monthName = (monthNames[monthNum] || 'AGOSTO').toUpperCase();
    const collab = c.collaboration || '';

    function getMonthLetters(name) {
      return name.split('');
    }

    card.innerHTML = `
      <div class="card-bg">
        <div class="card-bg-image" style="background-image: url('${escapeHtml(c.backgroundImage || '')}')"></div>
      </div>
      <div class="card-content">
        <!-- TOP: Two-column editorial layout -->
        <div class="card-top">
          <div class="card-top-left">
            <div class="card-date-stacked">
              <div class="card-big-number">${escapeHtml(dayNumber)}</div>
              <div class="card-small-number">${String(monthNum).padStart(2,'0')}</div>
            </div>
            <div class="card-month-syllables">${getMonthLetters(monthName).map(s => `<span class="card-month-syllable">${escapeHtml(s)}</span>`).join('')}</div>
          </div>
          <div class="card-top-divider"></div>
          <div class="card-top-right">
            <div class="card-brand">${escapeHtml(c.brandName || 'CHOUETTE')}</div>
          </div>
          <div class="card-meta">${escapeHtml(c.eventDay || '')} &bull; ${escapeHtml(c.eventTime || '')}</div>
          <div class="card-save-date">SAVE THE DATE</div>
        </div>
        <!-- Info Section -->
        <div class="card-info">
          ${c.guestName ? `<p class="card-guest-name">&mdash; Ol\u00e1, ${escapeHtml(c.guestName)}! &mdash;</p>` : ''}
          <div class="card-event-title">${escapeHtml(c.eventTitle || '')}</div>
          <p class="card-headline">&ldquo;${escapeHtml(c.headline || '')}&rdquo;</p>
          <div class="card-location" style="margin-top:0.75rem;">
            ${escapeHtml(c.address || '')}<br/>
            ${escapeHtml(c.neighborhood || '')}, ${escapeHtml(c.city || '')}<br/>
            <span class="highlight">${escapeHtml(c.valetInfo || '')}</span>
            <span class="card-collab-info">Collab ${escapeHtml(c.collaboration || '')} e CHOUETTE</span>
          </div>
        </div>
        <!-- Action -->
        <div class="card-action">
          <button type="button" class="btn-confirm" data-rsvp-open>Confirme sua Presen\u00e7a</button>
          <a href="${escapeHtml(mapsUrl)}" target="_blank" rel="noopener noreferrer" class="card-map-link">
            <svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            Ver localiza\u00e7\u00e3o no mapa
          </a>
          <p class="card-whatsapp-note">A confirma\u00e7\u00e3o ser\u00e1 realizada pelo WhatsApp</p>
        </div>
      </div>
      <div class="card-bottom-line"></div>
      <div class="card-collab">${collab ? 'Collab ' + escapeHtml(collab) : ''}</div>
    `;
  }

  // =============================================================
  // RENDER: FORM
  // =============================================================
  function renderForm() {
    const c = state.config;
    if (!c) return;
    ['brandName','collaboration','eventTitle','headline','eventDate','eventDay','eventTime',
     'address','neighborhood','city','state','presentationText','backgroundImage',
     'guestName','valetInfo','confirmationText','whatsappMessage','invitationUrl','shareMessage']
      .forEach(id => setFieldValue(id, c[id]));
  }

  function setFieldValue(id, value) {
    const el = document.getElementById(id);
    if (el) el.value = value || '';
  }

  function collectFormData() {
    const fields = ['brandName','collaboration','eventTitle','headline','presentationText',
      'eventDate','eventDay','eventTime','address','neighborhood','city','state','valetInfo',
      'confirmationText','whatsappMessage','shareMessage','guestName','backgroundImage','logoUrl','invitationUrl'];
    const data = {};
    fields.forEach(id => { const el = document.getElementById(id); data[id] = el ? el.value : ''; });
    data.whatsappConfirmationNumber = FIXED_WHATSAPP;
    return data;
  }

  function onFieldChange() {
    state.config = collectFormData();
    renderPreview();
  }

  // =============================================================
  // TABS
  // =============================================================
  function switchEditorTab(tabId) {
    state.activeTab = tabId;
    document.querySelectorAll('.editor-tab').forEach(btn => btn.classList.toggle('active', btn.dataset.tab === tabId));
    document.querySelectorAll('.editor-section').forEach(section => section.classList.toggle('active', section.id === `section-${tabId}`));
  }

  function switchViewMode(mode) {
    state.viewMode = mode;
    document.querySelectorAll('.navbar-tab').forEach(btn => btn.classList.toggle('active', btn.dataset.mode === mode));
    const editor = document.getElementById('editor-panel');
    if (editor) editor.style.display = (mode === 'editor') ? 'flex' : 'none';
  }

  function switchViewport(size) {
    state.viewport = size;
    document.querySelectorAll('.viewport-btn').forEach(btn => btn.classList.toggle('active', btn.dataset.viewport === size));
    const wrapper = document.getElementById('preview-wrapper');
    if (wrapper) wrapper.className = 'preview-wrapper ' + size;
    const card = document.getElementById('invitation-card');
    if (card) card.classList.toggle('full-width', size === 'desktop');
  }

  // =============================================================
  // ACTIONS
  // =============================================================
  function handleShare() {
    const c = state.config;
    if (!c) return;
    const msg = (c.shareMessage || '').replace('[LINK DO CONVITE]', c.invitationUrl || window.location.href);
    const waUrl = `https://wa.me/?text=${encodeURIComponent(msg)}`;
    if (navigator.share) {
      navigator.share({ title: c.eventTitle, text: msg, url: c.invitationUrl || window.location.href })
        .catch(() => window.open(waUrl, '_blank'));
    } else window.open(waUrl, '_blank');
  }

  function copyLink() {
    const url = state.config?.invitationUrl || window.location.href;
    navigator.clipboard.writeText(url).then(showCopyFeedback).catch(() => {
      const ta = document.createElement('textarea');
      ta.value = url; document.body.appendChild(ta); ta.select();
      document.execCommand('copy'); document.body.removeChild(ta);
      showCopyFeedback();
    });
  }

  function showCopyFeedback() {
    const btn = document.getElementById('btn-copy-link');
    if (!btn) return;
    const orig = btn.innerHTML;
    btn.innerHTML = '<svg class="icon" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Copiado!';
    btn.style.color = '#059669';
    setTimeout(() => { btn.innerHTML = orig; btn.style.color = ''; }, 2000);
  }

  function exportConfig() {
    const blob = new Blob([JSON.stringify(collectFormData(), null, 2)], { type: 'application/json' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url; a.download = 'convite_chouette.json';
    document.body.appendChild(a); a.click(); document.body.removeChild(a);
    URL.revokeObjectURL(url);
  }

  function importConfig(input) {
    const file = input.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = async (e) => {
      try {
        const json = JSON.parse(e.target.result);
        json.whatsappConfirmationNumber = FIXED_WHATSAPP;
        state.config = json;
        renderForm(); renderPreview();
        await saveConfig(json);
        showToast('Configurações importadas com sucesso!');
      } catch (err) { alert('Arquivo inválido.'); }
    };
    reader.readAsText(file);
    input.value = '';
  }

  function openWhatsApp() {
    const c = state.config;
    if (!c) return;
    window.open(`https://wa.me/${FIXED_WHATSAPP}?text=${encodeURIComponent(c.whatsappMessage || '')}`, '_blank');
  }

  // =============================================================
  // GUESTS DASHBOARD
  // =============================================================
  async function loadGuests() {
    const res = await fetchAPI(API.guests);
    if (res.success && res.data) {
      renderDashboard(res.data, res.total);
    } else if (!res.success && res.message) {
      // Connection error - show it
      const container = document.getElementById('guests-container');
      if (container) {
        container.innerHTML = `<div class="guests-dashboard"><p style="color: var(--color-muted); font-size: 0.8rem;">${escapeHtml(res.message)}</p></div>`;
      }
    }
  }

  function renderDashboard(guests, total) {
    const container = document.getElementById('guests-container');
    if (!container) return;

    // Calculate stats
    const totalGuests = guests.reduce((sum, g) => sum + parseInt(g.guests_count || 1), 0);
    const today = new Date().toISOString().split('T')[0];
    const todayConfirmations = guests.filter(g => {
      const d = new Date(g.confirmed_at);
      return d.toISOString().split('T')[0] === today;
    }).length;

    if (!guests || guests.length === 0) {
      container.innerHTML = `
        <div class="guests-dashboard">
          <div class="dashboard-header">
            <h3 class="section-title">Confirmações</h3>
            <a href="api/export_guests.php" class="btn-export-csv" target="_blank">
              <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
              Exportar CSV
            </a>
          </div>
          <div class="dashboard-cards">
            <div class="dashboard-card">
              <div class="dashboard-card-value">0</div>
              <div class="dashboard-card-label">Confirmados</div>
            </div>
            <div class="dashboard-card">
              <div class="dashboard-card-value">0</div>
              <div class="dashboard-card-label">Convidados</div>
            </div>
            <div class="dashboard-card">
              <div class="dashboard-card-value">0</div>
              <div class="dashboard-card-label">Hoje</div>
            </div>
          </div>
          <p style="color: var(--color-muted); font-size: 0.8rem; text-align: center; padding: 1rem 0;">
            Nenhuma confirmação recebida ainda.
          </p>
        </div>
      `;
      return;
    }

    let html = `
      <div class="guests-dashboard">
        <div class="dashboard-header">
          <h3 class="section-title">Painel de Confirmações</h3>
          <a href="api/export_guests.php" class="btn-export-csv" target="_blank">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Exportar CSV
          </a>
        </div>
        <div class="dashboard-cards">
          <div class="dashboard-card">
            <div class="dashboard-card-value">${total}</div>
            <div class="dashboard-card-label">Confirmados</div>
          </div>
          <div class="dashboard-card">
            <div class="dashboard-card-value">${totalGuests}</div>
            <div class="dashboard-card-label">Total Pessoas</div>
          </div>
          <div class="dashboard-card">
            <div class="dashboard-card-value">${todayConfirmations}</div>
            <div class="dashboard-card-label">Hoje</div>
          </div>
        </div>
        <div class="guests-table-container">
          <table class="guests-table">
            <thead>
              <tr>
                <th>Convidado</th>
                <th>Telefone</th>
                <th>Acomp.</th>
                <th>Data</th>
              </tr>
            </thead>
            <tbody>
    `;

    guests.forEach(g => {
      const date = new Date(g.confirmed_at).toLocaleString('pt-BR', {
        day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit'
      });
      html += `
        <tr>
          <td><strong>${escapeHtml(g.name)}</strong></td>
          <td>${g.phone ? escapeHtml(g.phone) : '\u2014'}</td>
          <td>${g.guests_count}</td>
          <td>${date}</td>
        </tr>
      `;
    });

    html += '</tbody></table></div></div>';
    container.innerHTML = html;
  }

  // =============================================================
  // TOAST
  // =============================================================
  function showToast(message) {
    const existing = document.querySelector('.toast');
    if (existing) existing.remove();
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
  }

  // =============================================================
  // UTILITIES
  // =============================================================
  function escapeHtml(str) {
    if (!str) return '';
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
  }

  // =============================================================
  // AUTO-SAVE
  // =============================================================
  let saveTimer = null;
  function autoSave() {
    clearTimeout(saveTimer);
    saveTimer = setTimeout(() => saveConfig(collectFormData()), 1500);
  }

  // =============================================================
  // INIT
  // =============================================================
  async function init() {
    els = { form: document.getElementById('editor-form') };
    await loadConfig();
    setupEventListeners();
    if (document.getElementById('guests-container')) {
      loadGuests();
      // Auto-refresh guests every 30s
      setInterval(loadGuests, 30000);
    }
  }

  function setupEventListeners() {
    document.querySelectorAll('.editor-tab').forEach(btn => {
      btn.addEventListener('click', () => switchEditorTab(btn.dataset.tab));
    });
    document.querySelectorAll('.navbar-tab').forEach(btn => {
      btn.addEventListener('click', () => switchViewMode(btn.dataset.mode));
    });
    document.querySelectorAll('.viewport-btn').forEach(btn => {
      btn.addEventListener('click', () => switchViewport(btn.dataset.viewport));
    });
    document.querySelectorAll('.editor-field').forEach(field => {
      field.addEventListener('input', () => { onFieldChange(); autoSave(); });
      field.addEventListener('change', () => { onFieldChange(); autoSave(); });
    });

    const $ = id => document.getElementById(id);
    $('btn-generate')?.addEventListener('click', handleShare);
    $('btn-copy-link')?.addEventListener('click', copyLink);
    $('btn-whatsapp-share')?.addEventListener('click', handleShare);
    $('btn-export')?.addEventListener('click', exportConfig);
    $('btn-import')?.addEventListener('change', e => importConfig(e));
    $('btn-reset')?.addEventListener('click', resetConfig);
    $('btn-whatsapp-direct')?.addEventListener('click', openWhatsApp);

    // RSVP Modal for admin preview
    setupAdminRsvpModal();
  }

  function setupAdminRsvpModal() {
    // Delegate click for dynamically rendered [data-rsvp-open] buttons inside the card
    document.addEventListener('click', function(e) {
      const btn = e.target.closest('[data-rsvp-open]');
      if (btn) openAdminRsvpModal();
    });

    const overlay = document.getElementById('rsvp-overlay-admin');
    if (!overlay) return;

    const closeBtn = overlay.querySelector('[data-rsvp-close]');
    const submitBtn = document.getElementById('rsvp-submit-admin');
    const nomeInput = document.getElementById('rsvp-nome-admin');
    const acompInput = document.getElementById('rsvp-acompanhantes-admin');
    const telInput = document.getElementById('rsvp-telefone-admin');
    const errorDiv = document.getElementById('rsvp-error-admin');
    const formDiv = document.getElementById('rsvp-form-admin');
    const successDiv = document.getElementById('rsvp-success-admin');

    function openAdminRsvpModal() {
      overlay.classList.add('open');
      if (nomeInput) nomeInput.focus();
    }

    closeBtn?.addEventListener('click', () => overlay.classList.remove('open'));
    overlay.addEventListener('click', function(e) {
      if (e.target === overlay) overlay.classList.remove('open');
    });

    nomeInput?.addEventListener('keydown', function(e) {
      if (e.key === 'Enter') submitBtn?.click();
    });

    submitBtn?.addEventListener('click', function() {
      const nome = nomeInput?.value.trim();
      if (!nome) {
        if (errorDiv) {
          errorDiv.textContent = 'Por favor, digite seu nome.';
          errorDiv.style.display = 'block';
        }
        nomeInput?.focus();
        return;
      }

      if (errorDiv) errorDiv.style.display = 'none';
      submitBtn.disabled = true;
      submitBtn.textContent = 'Enviando...';

      const acompanhantes = parseInt(acompInput?.value) || 0;
      const telefone = telInput?.value.trim() || '';

      // Build personalized message
      let msg = state.config?.whatsappMessage || '';
      msg = msg.replace('[INFORME SEU NOME]', nome);
      // Add accompaniments info
      if (acompanhantes > 0) {
        msg += ' Acompanhado de ' + acompanhantes + ' pessoa(s).';
      }

      // Save to DB
      fetch(API.guests, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ name: nome, guests_count: acompanhantes + 1, phone: telefone })
      })
      .then(r => r.json())
      .then((data) => {
        if (data && data.success === false) {
          // API error - open WhatsApp anyway
          const waUrl = `https://wa.me/${FIXED_WHATSAPP}?text=${encodeURIComponent(msg)}`;
          window.open(waUrl, '_blank');
          overlay.classList.remove('open');
          submitBtn.disabled = false;
          submitBtn.textContent = 'Confirmar';
          return;
        }
        if (formDiv) formDiv.style.display = 'none';
        if (successDiv) successDiv.style.display = 'block';

        setTimeout(() => {
          const waUrl = `https://wa.me/${FIXED_WHATSAPP}?text=${encodeURIComponent(msg)}`;
          window.open(waUrl, '_blank');
          setTimeout(() => overlay.classList.remove('open'), 500);
          setTimeout(() => {
            if (formDiv) formDiv.style.display = 'block';
            if (successDiv) successDiv.style.display = 'none';
            submitBtn.disabled = false;
            submitBtn.textContent = 'Confirmar';
            if (nomeInput) nomeInput.value = '';
            if (telInput) telInput.value = '';
            if (acompInput) acompInput.value = '0';
            // Refresh guests list
            loadGuests();
          }, 2000);
        }, 1000);
      })
      .catch(() => {
        // If API fails, open WhatsApp anyway
        const waUrl = `https://wa.me/${FIXED_WHATSAPP}?text=${encodeURIComponent(msg)}`;
        window.open(waUrl, '_blank');
        overlay.classList.remove('open');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Confirmar';
      });
    });
  }

  return {
    init, loadConfig, saveConfig, resetConfig, renderPreview, renderForm,
    switchEditorTab, switchViewMode, switchViewport, handleShare, copyLink,
    exportConfig, importConfig, loadGuests, showToast,
  };

})();

document.addEventListener('DOMContentLoaded', () => CHOUETTE.init());
