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
    isSaving: false,
    lastSaveFailed: false,
  };

  let els = {};
  let csrfToken = '';

  // =============================================================
  // API HELPERS
  // =============================================================
  async function fetchAPI(url, options = {}, retries = 2) {
    const defaultHeaders = { 'Content-Type': 'application/json' };
    if (csrfToken) {
      defaultHeaders['X-CSRF-Token'] = csrfToken;
    }

    for (let attempt = 0; attempt <= retries; attempt++) {
      try {
        const res = await fetch(url, {
          headers: defaultHeaders,
          credentials: 'same-origin',
          ...options,
        });
        const data = await res.json();
        
        // Handle 401 - redirect to login
        if (res.status === 401) {
          window.location.href = 'admin.php';
          return { success: false, message: 'Sessão expirada.' };
        }
        
        return data;
      } catch (err) {
        console.error('API Error (attempt ' + (attempt + 1) + '):', err);
        if (attempt < retries) {
          await new Promise(r => setTimeout(r, 1000 * (attempt + 1)));
          continue;
        }
        return { success: false, message: 'Erro de conexão com o servidor.' };
      }
    }
  }

  function getCsrfToken() {
    const el = document.getElementById('csrf-token');
    if (el) csrfToken = el.value;
  }

  async function loadConfig() {
    showLoading(true);
    const res = await fetchAPI(API.getConfig);
    showLoading(false);
    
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
    if (state.isSaving) return;
    state.isSaving = true;
    showSaveIndicator('saving');
    
    const payload = { ...data };
    delete payload.whatsappConfirmationNumber;
    
    const res = await fetchAPI(API.saveConfig, {
      method: 'POST',
      body: JSON.stringify(payload),
    });
    
    state.isSaving = false;
    
    if (res.success) {
      showSaveIndicator('saved');
      state.lastSaveFailed = false;
    } else {
      showSaveIndicator('error');
      state.lastSaveFailed = true;
      showToast('Erro ao salvar: ' + (res.message || 'desconhecido'));
    }
  }

  async function resetConfig() {
    if (!confirm('Tem certeza que deseja resetar todas as configurações?')) return;
    const res = await fetchAPI(API.resetConfig, { method: 'POST' });
    if (res.success) { 
      showToast('Configurações resetadas!'); 
      await loadConfig(); 
    } else {
      showToast('Erro ao resetar.');
    }
  }

  // =============================================================
  // UI INDICATORS
  // =============================================================
  function showLoading(show) {
    const indicator = document.getElementById('loading-indicator');
    if (indicator) indicator.style.display = show ? 'flex' : 'none';
  }

  function showSaveIndicator(status) {
    const indicator = document.getElementById('save-indicator');
    if (!indicator) return;
    
    indicator.style.display = 'flex';
    indicator.className = 'save-indicator save-' + status;
    
    if (status === 'saved') {
      setTimeout(() => { indicator.style.display = 'none'; }, 2000);
    } else if (status === 'error') {
      indicator.innerHTML = '<span>Erro ao salvar</span>';
    }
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

    const dateParts = (c.eventDate || '20/8').split('/');
    const dayNumber = dateParts[0] || '20';
    const monthNum = parseInt(dateParts[1] || 8);
    const monthNames = ['', 'Janeiro', 'Fevereiro', 'Mar\u00e7o', 'Abril', 'Maio', 'Junho',
               'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
    const monthName = (monthNames[monthNum] || 'AGOSTO').toUpperCase();
    const collab = c.collaboration || '';

    card.innerHTML = `
      <div class="card-bg">
        <div class="card-bg-image" style="background-image: url('${escapeAttr(c.backgroundImage || '')}')"></div>
      </div>
      <div class="card-content">
        <div class="card-top">
          <div class="card-top-left">
            <div class="card-date-stacked">
              <div class="card-big-number">${escapeHtml(dayNumber)}</div>
              <div class="card-small-number">${String(monthNum).padStart(2,'0')}</div>
            </div>
            <div class="card-month-syllables">${monthName.split('').map(s => `<span class="card-month-syllable">${escapeHtml(s)}</span>`).join('')}</div>
          </div>
          <div class="card-top-divider"></div>
          <div class="card-top-right">
            <div class="card-brand">${escapeHtml(c.brandName || 'CHOUETTE')}</div>
          </div>
          <div class="card-meta">${escapeHtml(c.eventDay || '')} &bull; ${escapeHtml(c.eventTime || '')}</div>
          <div class="card-save-date">SAVE THE DATE</div>
        </div>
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
        <div class="card-action">
          <button type="button" class="btn-confirm" data-rsvp-open>Confirme sua Presen\u00e7a</button>
          <a href="${escapeAttr(mapsUrl)}" target="_blank" rel="noopener noreferrer" class="card-map-link">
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
  // GUESTS DASHBOARD - CRUD
  // =============================================================
  let guestsData = [];
  let guestSearchTimer = null;

  async function loadGuests() {
    const searchEl = document.getElementById('guest-search');
    const statusEl = document.getElementById('guest-status-filter');
    const search = searchEl ? searchEl.value : '';
    const status = statusEl ? statusEl.value : '';
    
    const params = new URLSearchParams();
    if (search) params.set('search', search);
    if (status) params.set('status', status);
    
    const url = API.guests + (params.toString() ? '?' + params.toString() : '');
    const res = await fetchAPI(url);
    
    if (res.success && res.data) {
      guestsData = res.data;
      renderDashboard(res.data, res.total, res.page, res.pages);
    } else if (!res.success && res.message) {
      const container = document.getElementById('guests-container');
      if (container) {
        container.innerHTML = `<div class="guests-dashboard"><p style="color: var(--color-muted); font-size: 0.8rem;">${escapeHtml(res.message)}</p></div>`;
      }
    }
  }

  function renderDashboard(guests, total, page, pages) {
    const container = document.getElementById('guests-container');
    if (!container) return;

    const totalGuests = guests.reduce((sum, g) => sum + parseInt(g.guests_count || 1), 0);
    const today = new Date().toISOString().split('T')[0];
    const todayConfirmations = guests.filter(g => {
      const d = new Date(g.confirmed_at);
      return d.toISOString().split('T')[0] === today;
    }).length;
    const confirmedCount = guests.filter(g => g.status !== 'cancelled').length;
    const cancelledCount = guests.filter(g => g.status === 'cancelled').length;

    let html = `
      <div class="guests-dashboard">
        <div class="dashboard-header">
          <h3 class="section-title">Painel de Confirmações</h3>
          <div class="dashboard-actions">
            <button class="btn-add-guest" id="btn-add-guest">
              <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
              Adicionar
            </button>
            <a href="api/export_guests.php" class="btn-export-csv" target="_blank">
              <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
              CSV
            </a>
          </div>
        </div>
        
        <div class="guests-filters">
          <input type="text" id="guest-search" class="guest-search-input" placeholder="Buscar por nome ou telefone..." />
          <select id="guest-status-filter" class="guest-status-select">
            <option value="">Todos</option>
            <option value="confirmed">Confirmados</option>
            <option value="cancelled">Cancelados</option>
          </select>
        </div>
        
        <div class="dashboard-cards">
          <div class="dashboard-card">
            <div class="dashboard-card-value">${confirmedCount}</div>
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
          ${cancelledCount > 0 ? `
          <div class="dashboard-card dashboard-card-cancelled">
            <div class="dashboard-card-value">${cancelledCount}</div>
            <div class="dashboard-card-label">Cancelados</div>
          </div>
          ` : ''}
        </div>
    `;

    if (guests.length === 0) {
      html += `
        <p style="color: var(--color-muted); font-size: 0.8rem; text-align: center; padding: 1rem 0;">
          Nenhuma confirmação recebida ainda.
        </p>
      `;
    } else {
      html += `
        <div class="guests-table-container">
          <table class="guests-table">
            <thead>
              <tr>
                <th>Convidado</th>
                <th>Telefone</th>
                <th>Total</th>
                <th>Observações</th>
                <th>Status</th>
                <th>Data</th>
                <th>Ações</th>
              </tr>
            </thead>
            <tbody>
      `;

      guests.forEach(g => {
        const isCancelled = g.status === 'cancelled';
        const date = new Date(g.confirmed_at).toLocaleString('pt-BR', {
          day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit'
        });
        html += `
          <tr data-id="${g.id}" class="${isCancelled ? 'row-cancelled' : ''}">
            <td><strong>${escapeHtml(g.name)}</strong></td>
            <td>${g.phone ? escapeHtml(g.phone) : '\u2014'}</td>
            <td>${g.guests_count}</td>
            <td>${g.notes ? escapeHtml(g.notes) : '\u2014'}</td>
            <td><span class="status-badge status-${isCancelled ? 'cancelled' : 'confirmed'}">${isCancelled ? 'Cancelado' : 'Confirmado'}</span></td>
            <td>${date}</td>
            <td class="actions-cell">
              <button class="btn-action btn-toggle-status ${isCancelled ? 'btn-restore' : 'btn-cancel'}" data-toggle-id="${g.id}" data-status="${isCancelled ? 'confirmed' : 'cancelled'}" title="${isCancelled ? 'Reativar' : 'Cancelar convite'}">
                ${isCancelled
                  ? '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>'
                  : '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>'
                }
              </button>
              <button class="btn-action btn-edit" data-edit-id="${g.id}" title="Editar">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
              </button>
              <button class="btn-action btn-delete" data-delete-id="${g.id}" title="Excluir">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
              </button>
            </td>
          </tr>
        `;
      });

      html += '</tbody></table></div>';
      
      // Pagination
      if (pages > 1) {
        html += `<div class="pagination">`;
        for (let i = 1; i <= pages; i++) {
          html += `<button class="pagination-btn ${i === page ? 'active' : ''}" data-page="${i}">${i}</button>`;
        }
        html += `</div>`;
      }
    }

    html += '</div>';
    container.innerHTML = html;

    bindCrudEvents();
    bindFilterEvents();
  }

  function bindCrudEvents() {
    document.getElementById('btn-add-guest')?.addEventListener('click', () => openGuestModal());

    document.querySelectorAll('[data-edit-id]').forEach(btn => {
      btn.addEventListener('click', () => {
        const id = parseInt(btn.dataset.editId);
        const guest = guestsData.find(g => parseInt(g.id) === id);
        if (guest) openGuestModal(guest);
      });
    });

    document.querySelectorAll('[data-delete-id]').forEach(btn => {
      btn.addEventListener('click', () => {
        const id = parseInt(btn.dataset.deleteId);
        const guest = guestsData.find(g => parseInt(g.id) === id);
        if (guest && confirm(`Excluir confirmação de "${guest.name}"?`)) {
          deleteGuest(id);
        }
      });
    });

    document.querySelectorAll('[data-toggle-id]').forEach(btn => {
      btn.addEventListener('click', () => {
        const id = parseInt(btn.dataset.toggleId);
        const status = btn.dataset.status;
        const action = status === 'cancelled' ? 'cancelar' : 'reativar';
        const guest = guestsData.find(g => parseInt(g.id) === id);
        if (guest && confirm(`${action.charAt(0).toUpperCase() + action.slice(1)} convite de "${guest.name}"?`)) {
          toggleGuestStatus(id, status);
        }
      });
    });

    document.querySelectorAll('[data-page]').forEach(btn => {
      btn.addEventListener('click', () => {
        // TODO: implement pagination
        showToast('Paginação em desenvolvimento');
      });
    });
  }

  function bindFilterEvents() {
    const searchEl = document.getElementById('guest-search');
    const statusEl = document.getElementById('guest-status-filter');
    
    searchEl?.addEventListener('input', () => {
      clearTimeout(guestSearchTimer);
      guestSearchTimer = setTimeout(loadGuests, 300);
    });
    
    statusEl?.addEventListener('change', loadGuests);
  }

  function openGuestModal(guest = null) {
    const isEdit = guest !== null;
    const title = isEdit ? 'Editar Convidado' : 'Adicionar Convidado';

    let modal = document.getElementById('guest-modal');
    if (!modal) {
      modal = document.createElement('div');
      modal.id = 'guest-modal';
      modal.className = 'guest-modal-overlay';
      document.body.appendChild(modal);
    }

    modal.innerHTML = `
      <div class="guest-modal">
        <div class="guest-modal-header">
          <h3>${title}</h3>
          <button class="guest-modal-close" id="guest-modal-close">&times;</button>
        </div>
        <div class="guest-modal-body">
          <input type="hidden" id="guest-modal-id" value="${isEdit ? guest.id : ''}" />
          <div class="guest-form-group">
            <label for="guest-modal-name">Nome *</label>
            <input type="text" id="guest-modal-name" value="${isEdit ? escapeAttr(guest.name) : ''}" placeholder="Nome completo" maxlength="255" required />
          </div>
          <div class="guest-form-row">
            <div class="guest-form-group">
              <label for="guest-modal-phone">Telefone</label>
              <input type="tel" id="guest-modal-phone" value="${isEdit && guest.phone ? escapeAttr(guest.phone) : ''}" placeholder="Ex: 17 99800-0000" maxlength="50" />
            </div>
            <div class="guest-form-group">
              <label for="guest-modal-count">Acompanhantes</label>
              <input type="number" id="guest-modal-count" value="${isEdit ? (guest.guests_count || 1) - 1 : 0}" min="0" max="20" />
            </div>
          </div>
          <div class="guest-form-group">
            <label for="guest-modal-notes">Observações</label>
            <textarea id="guest-modal-notes" rows="2" placeholder="Notas internas..." maxlength="1000">${isEdit && guest.notes ? escapeHtml(guest.notes) : ''}</textarea>
          </div>
          <div class="guest-modal-error" id="guest-modal-error"></div>
        </div>
        <div class="guest-modal-footer">
          <button class="btn-modal-cancel" id="guest-modal-cancel">Cancelar</button>
          <button class="btn-modal-save" id="guest-modal-save">${isEdit ? 'Salvar' : 'Adicionar'}</button>
        </div>
      </div>
    `;

    modal.classList.add('open');
    document.getElementById('guest-modal-name')?.focus();

    document.getElementById('guest-modal-close')?.addEventListener('click', () => modal.classList.remove('open'));
    document.getElementById('guest-modal-cancel')?.addEventListener('click', () => modal.classList.remove('open'));
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.classList.remove('open'); });

    document.getElementById('guest-modal-save')?.addEventListener('click', () => {
      const name = document.getElementById('guest-modal-name')?.value.trim();
      if (!name) {
        document.getElementById('guest-modal-error').textContent = 'Nome é obrigatório.';
        return;
      }
      const data = {
        id: document.getElementById('guest-modal-id')?.value || null,
        name: name,
        phone: document.getElementById('guest-modal-phone')?.value.trim() || '',
        guests_count: (parseInt(document.getElementById('guest-modal-count')?.value) || 0) + 1,
        notes: document.getElementById('guest-modal-notes')?.value.trim() || '',
      };
      if (data.id) updateGuest(data);
      else createGuest(data);
    });

    document.getElementById('guest-modal-name')?.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') document.getElementById('guest-modal-save')?.click();
    });
  }

  async function createGuest(data) {
    const res = await fetchAPI(API.guests, {
      method: 'POST',
      body: JSON.stringify(data),
    });
    if (res.success) {
      showToast('Convidado adicionado!');
      document.getElementById('guest-modal')?.classList.remove('open');
      loadGuests();
    } else {
      document.getElementById('guest-modal-error').textContent = res.message || 'Erro ao adicionar.';
    }
  }

  async function updateGuest(data) {
    const res = await fetchAPI(API.guests, {
      method: 'PUT',
      body: JSON.stringify(data),
    });
    if (res.success) {
      showToast('Convidado atualizado!');
      document.getElementById('guest-modal')?.classList.remove('open');
      loadGuests();
    } else {
      document.getElementById('guest-modal-error').textContent = res.message || 'Erro ao atualizar.';
    }
  }

  async function deleteGuest(id) {
    const res = await fetchAPI(API.guests, {
      method: 'DELETE',
      body: JSON.stringify({ id }),
    });
    if (res.success) {
      showToast('Convidado removido!');
      loadGuests();
    } else {
      showToast('Erro ao excluir: ' + (res.message || 'desconhecido'));
    }
  }

  async function toggleGuestStatus(id, status) {
    const res = await fetchAPI(API.guests, {
      method: 'PATCH',
      body: JSON.stringify({ id, status }),
    });
    if (res.success) {
      showToast(res.message);
      loadGuests();
    } else {
      showToast('Erro: ' + (res.message || 'desconhecido'));
    }
  }

  // =============================================================
  // TOAST
  // =============================================================
  function showToast(message, duration = 3000) {
    const existing = document.querySelector('.toast');
    if (existing) existing.remove();
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), duration);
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

  function escapeAttr(str) {
    if (!str) return '';
    return str.replace(/&/g, '&amp;').replace(/'/g, '&#39;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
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
  // KEYBOARD SHORTCUTS
  // =============================================================
  function setupKeyboardShortcuts() {
    document.addEventListener('keydown', (e) => {
      // Ctrl+S / Cmd+S - Force save
      if ((e.ctrlKey || e.metaKey) && e.key === 's') {
        e.preventDefault();
        saveConfig(collectFormData());
      }
      
      // Escape - Close modals
      if (e.key === 'Escape') {
        document.querySelectorAll('.guest-modal-overlay.open, .rsvp-overlay.open').forEach(m => {
          m.classList.remove('open');
        });
      }
      
      // Only process shortcuts when not in input/textarea
      if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
      
      // 1-4 - Switch editor tabs
      if (e.key >= '1' && e.key <= '4') {
        const tabs = ['event', 'design', 'whatsapp', 'share'];
        const tabIndex = parseInt(e.key) - 1;
        if (tabs[tabIndex]) switchEditorTab(tabs[tabIndex]);
      }
      
      // P - Toggle preview
      if (e.key === 'p' || e.key === 'P') {
        switchViewMode(state.viewMode === 'editor' ? 'preview' : 'editor');
      }
    });
  }

  // =============================================================
  // PAGE VISIBILITY (pause refresh when hidden)
  // =============================================================
  let refreshInterval = null;
  
  function setupVisibilityApi() {
    document.addEventListener('visibilitychange', () => {
      if (document.hidden) {
        if (refreshInterval) clearInterval(refreshInterval);
      } else {
        startGuestRefresh();
      }
    });
  }
  
  function startGuestRefresh() {
    if (refreshInterval) clearInterval(refreshInterval);
    refreshInterval = setInterval(loadGuests, 60000); // 60 seconds
  }

  // =============================================================
  // INIT
  // =============================================================
  async function init() {
    els = { form: document.getElementById('editor-form') };
    getCsrfToken();
    await loadConfig();
    setupEventListeners();
    setupKeyboardShortcuts();
    
    if (document.getElementById('guests-container')) {
      loadGuests();
      startGuestRefresh();
      setupVisibilityApi();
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

    setupAdminRsvpModal();
  }

  function setupAdminRsvpModal() {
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

      let msg = state.config?.whatsappMessage || '';
      msg = msg.replace('[INFORME SEU NOME]', nome);
      if (acompanhantes > 0) {
        msg += ' Acompanhado de ' + acompanhantes + ' pessoa(s).';
      }

      fetch(API.guests, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ name: nome, guests_count: acompanhantes + 1, phone: telefone })
      })
      .then(r => r.json())
      .then((data) => {
        if (data && data.success === false) {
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
            loadGuests();
          }, 2000);
        }, 1000);
      })
      .catch(() => {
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
