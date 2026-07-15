/* ============================================================
   GymERP – app.js
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

  // ── Sidebar toggle (mobile) ──────────────────────────────
  const toggleBtn = document.getElementById('sidebarToggle');
  const sidebar   = document.getElementById('sidebar');
  if (toggleBtn && sidebar) {
    toggleBtn.addEventListener('click', () => sidebar.classList.toggle('open'));
    document.addEventListener('click', e => {
      if (sidebar.classList.contains('open') && !sidebar.contains(e.target) && e.target !== toggleBtn) {
        sidebar.classList.remove('open');
      }
    });
  }

  // ── Máscaras ─────────────────────────────────────────────
  document.querySelectorAll('.mask-cpf').forEach(el => {
    el.addEventListener('input', function () {
      let v = this.value.replace(/\D/g, '').slice(0, 11);
      v = v.replace(/(\d{3})(\d)/, '$1.$2')
           .replace(/(\d{3})(\d)/, '$1.$2')
           .replace(/(\d{3})(\d{1,2})$/, '$1-$2');
      this.value = v;
    });
  });

  document.querySelectorAll('.mask-tel').forEach(el => {
    el.addEventListener('input', function () {
      let v = this.value.replace(/\D/g, '').slice(0, 11);
      if (v.length <= 10) {
        v = v.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
      } else {
        v = v.replace(/(\d{2})(\d{5})(\d{0,4})/, '($1) $2-$3');
      }
      this.value = v;
    });
  });

  document.querySelectorAll('.mask-cep').forEach(el => {
    el.addEventListener('input', function () {
      let v = this.value.replace(/\D/g, '').slice(0, 8);
      v = v.replace(/(\d{5})(\d)/, '$1-$2');
      this.value = v;
    });
    el.addEventListener('blur', function () {
      const cep = this.value.replace(/\D/g, '');
      if (cep.length === 8) buscarCep(cep);
    });
  });

  // ── CEP lookup ───────────────────────────────────────────
  async function buscarCep(cep) {
    try {
      const r = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
      const d = await r.json();
      if (!d.erro) {
        const set = (name, val) => {
          const el = document.querySelector(`[name="${name}"]`);
          if (el && !el.value) el.value = val;
        };
        set('endereco', d.logradouro);
        set('cidade',   d.localidade);
        set('estado',   d.uf);
      }
    } catch (e) { /* silencia */ }
  }

  // ── Alerts auto-dismiss ──────────────────────────────────
  document.querySelectorAll('.alert-dismissible').forEach(el => {
    setTimeout(() => {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(el);
      if (bsAlert) bsAlert.close();
    }, 5000);
  });

  // ── Confirm on delete forms ──────────────────────────────
  document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', function (e) {
      if (!confirm(this.dataset.confirm || 'Confirmar ação?')) e.preventDefault();
    });
  });

  // ── Tooltips Bootstrap ───────────────────────────────────
  document.querySelectorAll('[title]').forEach(el => {
    new bootstrap.Tooltip(el, { trigger: 'hover', placement: 'top' });
  });

  // ── Active nav highlight (fallback) ─────────────────────
  const currentPath = window.location.pathname;
  document.querySelectorAll('.sidebar-nav a').forEach(a => {
    if (a.getAttribute('href') && currentPath.startsWith(a.getAttribute('href').replace(window.location.origin, ''))) {
      a.classList.add('active');
    }
  });

  // ── Tabela ordenável (thead clicável) ────────────────────
  document.querySelectorAll('table.sortable thead th').forEach((th, idx) => {
    th.style.cursor = 'pointer';
    th.addEventListener('click', function () {
      const table = this.closest('table');
      const tbody = table.querySelector('tbody');
      const rows  = Array.from(tbody.querySelectorAll('tr'));
      const asc   = this.dataset.sort !== 'asc';
      rows.sort((a, b) => {
        const va = a.cells[idx]?.textContent.trim() ?? '';
        const vb = b.cells[idx]?.textContent.trim() ?? '';
        return asc ? va.localeCompare(vb, 'pt-BR') : vb.localeCompare(va, 'pt-BR');
      });
      rows.forEach(r => tbody.appendChild(r));
      table.querySelectorAll('thead th').forEach(t => delete t.dataset.sort);
      this.dataset.sort = asc ? 'asc' : 'desc';
    });
  });

  // ── Number format helper ─────────────────────────────────
  window.formatBRL = v => 'R$ ' + parseFloat(v).toLocaleString('pt-BR', { minimumFractionDigits: 2 });

  // ── CSRF helper para fetch ────────────────────────────────
  window.getCsrf = () => ({
    name:  document.querySelector('meta[name="csrf-name"]')?.content  ?? '',
    token: document.querySelector('meta[name="csrf-token"]')?.content ?? '',
  });

  // ── Global AJAX search (typeahead) ───────────────────────
  const globalSearch = document.getElementById('globalSearch');
  const globalResults = document.getElementById('globalResults');
  if (globalSearch && globalResults) {
    let timer;
    globalSearch.addEventListener('input', function () {
      clearTimeout(timer);
      const q = this.value.trim();
      if (q.length < 2) { globalResults.classList.add('d-none'); return; }
      timer = setTimeout(async () => {
        const r = await fetch(`/alunos/buscar?q=${encodeURIComponent(q)}`);
        const alunos = await r.json();
        if (!alunos.length) { globalResults.classList.add('d-none'); return; }
        globalResults.innerHTML = alunos.map(a =>
          `<a href="/alunos/ver/${a.id}" class="dropdown-item small">
            <span class="fw-semibold">${a.nome}</span>
            <span class="text-muted ms-2">${a.codigo}</span>
          </a>`
        ).join('');
        globalResults.classList.remove('d-none');
      }, 300);
    });
    document.addEventListener('click', e => {
      if (!globalSearch.contains(e.target)) globalResults.classList.add('d-none');
    });
  }

  // ── Gráfico sparkline genérico ────────────────────────────
  window.renderSparkline = (canvasId, labels, data, color = '#6366f1') => {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;
    new Chart(ctx, {
      type: 'line',
      data: {
        labels,
        datasets: [{
          data,
          borderColor: color,
          backgroundColor: color + '22',
          borderWidth: 2,
          pointRadius: 0,
          fill: true,
          tension: 0.4,
        }],
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false }, tooltip: { mode: 'index', intersect: false } },
        scales: { x: { display: false }, y: { display: false, beginAtZero: true } },
      },
    });
  };

});
