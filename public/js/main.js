/**
 * main.js — Scripts globaux de la plateforme GestMémoires
 */

/* ═══════════════════════════════════════════
   1. ALERTES — Auto-fermeture après 5s
═══════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.alert-dismissible').forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity .4s ease';
      alert.style.opacity    = '0';
      setTimeout(() => alert.remove(), 420);
    }, 5000);
  });
});

/* ═══════════════════════════════════════════
   2. LIKE AJAX — toggle like sans rechargement
═══════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.btn-like[data-ajax="1"]').forEach(btn => {
    btn.addEventListener('click', async (e) => {
      e.preventDefault();

      const idMemoire   = btn.dataset.memoire;
      const countEl     = document.getElementById('like-count-' + idMemoire);
      const isLiked     = btn.classList.contains('liked');

      // Optimistic UI
      btn.classList.toggle('liked');
      if (countEl) {
        const current = parseInt(countEl.textContent) || 0;
        countEl.textContent = isLiked ? current - 1 : current + 1;
      }
      btn.disabled = true;

      try {
        const res = await fetch('/memoires/like', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: 'id_memoire=' + encodeURIComponent(idMemoire)
        });

        if (!res.ok) throw new Error('Erreur réseau');

        const data = await res.json();
        if (data.success && countEl) {
          countEl.textContent = data.count;
        }
      } catch (err) {
        // Rollback UI en cas d'erreur
        btn.classList.toggle('liked');
        if (countEl) {
          const current = parseInt(countEl.textContent) || 0;
          countEl.textContent = isLiked ? current + 1 : current - 1;
        }
        console.error('Erreur like:', err);
      } finally {
        btn.disabled = false;
      }
    });
  });
});

/* ═══════════════════════════════════════════
   3. FORMULAIRE COMMENTAIRE — Submit AJAX
═══════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
  const formComment = document.getElementById('form-commentaire');
  if (!formComment) return;

  formComment.addEventListener('submit', async (e) => {
    e.preventDefault();

    const textarea  = formComment.querySelector('textarea[name="contenu"]');
    const idMemoire = formComment.querySelector('input[name="id_memoire"]').value;
    const contenu   = textarea.value.trim();
    const submitBtn = formComment.querySelector('button[type="submit"]');

    if (!contenu) {
      textarea.focus();
      return;
    }

    submitBtn.disabled     = true;
    submitBtn.textContent  = 'Envoi…';

    try {
      const res = await fetch('/memoires/commenter', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id_memoire=' + encodeURIComponent(idMemoire) + '&contenu=' + encodeURIComponent(contenu)
      });

      if (!res.ok) throw new Error('Erreur réseau');

      const data = await res.json();
      if (data.success) {
        // Injecter le nouveau commentaire dans la liste
        const list = document.getElementById('commentaires-list');
        if (list) {
          const el = document.createElement('div');
          el.className = 'comment-item';
          el.innerHTML = `
            <div class="comment-meta">
              <span class="comment-author">${escapeHtml(data.auteur)}</span>
              <span class="comment-date">${data.date}</span>
            </div>
            <div class="comment-body">${escapeHtml(data.contenu)}</div>
          `;
          list.appendChild(el);
          el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        // Mettre à jour le compteur
        const countEl = document.getElementById('comment-count');
        if (countEl) countEl.textContent = parseInt(countEl.textContent) + 1;

        textarea.value = '';
      }
    } catch (err) {
      console.error('Erreur commentaire:', err);
      alert('Une erreur est survenue. Veuillez réessayer.');
    } finally {
      submitBtn.disabled    = false;
      submitBtn.textContent = 'Envoyer';
    }
  });
});

/* ═══════════════════════════════════════════
   4. RECHERCHE — Délai de frappe (debounce)
═══════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
  const searchInput = document.getElementById('search-input');
  if (!searchInput) return;

  let timer;
  searchInput.addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(() => {
      searchInput.closest('form')?.submit();
    }, 500);
  });
});

/* ═══════════════════════════════════════════
   5. MODÉRATION — Confirmation avant action
═══════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', (e) => {
      const msg = el.dataset.confirm || 'Confirmer cette action ?';
      if (!confirm(msg)) e.preventDefault();
    });
  });
});

/* ═══════════════════════════════════════════
   6. MENU MOBILE — Toggle sidebar
═══════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
  const toggleBtn = document.getElementById('menu-toggle');
  const sidebar   = document.getElementById('sidebar');
  if (!toggleBtn || !sidebar) return;

  toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('open');
    document.body.classList.toggle('sidebar-open');
  });

  // Fermer en cliquant hors de la sidebar
  document.addEventListener('click', (e) => {
    if (sidebar.classList.contains('open') &&
        !sidebar.contains(e.target) &&
        e.target !== toggleBtn) {
      sidebar.classList.remove('open');
      document.body.classList.remove('sidebar-open');
    }
  });
});

/* ═══════════════════════════════════════════
   7. TABLEAU — Sélection de lignes
═══════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
  const checkAll = document.getElementById('check-all');
  if (!checkAll) return;

  checkAll.addEventListener('change', () => {
    document.querySelectorAll('.row-check').forEach(cb => {
      cb.checked = checkAll.checked;
    });
  });
});

/* ═══════════════════════════════════════════
   8. TOOLTIPS — Simples au survol
═══════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-tooltip]').forEach(el => {
    let tip;

    el.addEventListener('mouseenter', () => {
      tip = document.createElement('div');
      tip.className   = 'tooltip-bubble';
      tip.textContent = el.dataset.tooltip;
      document.body.appendChild(tip);

      const rect   = el.getBoundingClientRect();
      tip.style.top  = (rect.top  + window.scrollY - tip.offsetHeight - 8) + 'px';
      tip.style.left = (rect.left + rect.width / 2 - tip.offsetWidth  / 2) + 'px';
    });

    el.addEventListener('mouseleave', () => tip?.remove());
  });
});

/* ═══════════════════════════════════════════
   UTILITAIRES
═══════════════════════════════════════════ */
function escapeHtml(str) {
  const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
  return String(str).replace(/[&<>"']/g, m => map[m]);
}

function formatDate(dateStr) {
  const d = new Date(dateStr);
  return d.toLocaleDateString('fr-FR', { day:'2-digit', month:'2-digit', year:'numeric' })
       + ' à '
       + d.toLocaleTimeString('fr-FR', { hour:'2-digit', minute:'2-digit' });
}

/* Tooltip CSS injecté une seule fois */
const tooltipStyle = document.createElement('style');
tooltipStyle.textContent = `
  .tooltip-bubble {
    position: absolute; z-index: 9999;
    background: #1e2333; color: #e2e8f0;
    border: 1px solid #2a3045; border-radius: 6px;
    padding: 5px 10px; font-size: 12px;
    pointer-events: none; white-space: nowrap;
    box-shadow: 0 4px 12px rgba(0,0,0,.4);
  }
`;
document.head.appendChild(tooltipStyle);
