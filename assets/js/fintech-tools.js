(function () {
  'use strict';

  const howModal = document.getElementById('ftsHowModal');
  const lightbox = document.getElementById('ftsLightbox');
  let lastFocused = null;

  function openModal(modal) {
    if (!modal) return;
    lastFocused = document.activeElement;
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    const closeBtn = modal.querySelector('.fts-modal-close');
    if (closeBtn) closeBtn.focus();
  }

  function closeModal(modal) {
    if (!modal) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    if (lastFocused && typeof lastFocused.focus === 'function') lastFocused.focus();
  }

  function escapeHtml(value) {
    return String(value || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  document.querySelectorAll('[data-fts-how]').forEach(function (button) {
    button.addEventListener('click', function () {
      if (!howModal) return;
      const card = button.closest('.fts-card');
      if (!card) return;
      const title = (card.querySelector('h3') ? card.querySelector('h3').textContent : '') || '';
      const value = (card.querySelector('.fts-value') ? card.querySelector('.fts-value').textContent : '') || '';
      const audience = (card.querySelector('.fts-audience') ? card.querySelector('.fts-audience').textContent : '') || '';
      const steps = (button.getAttribute('data-fts-steps') || '').split('|').map(function (s) { return s.trim(); }).filter(Boolean);
      const productUrl = button.getAttribute('data-fts-product') || '';
      const demoUrl = (card.querySelector('.fts-card-actions a') ? card.querySelector('.fts-card-actions a').getAttribute('href') : '') || '';

      const titleEl = howModal.querySelector('#ftsHowTitle');
      const introEl = howModal.querySelector('#ftsHowIntro');
      const audienceEl = howModal.querySelector('#ftsHowAudience');
      const stepsEl = howModal.querySelector('#ftsHowSteps');
      const actionsEl = howModal.querySelector('#ftsHowActions');

      if (titleEl) titleEl.textContent = 'How ' + title + ' works';
      if (introEl) introEl.textContent = value;
      if (audienceEl) audienceEl.textContent = audience;
      if (stepsEl) {
        stepsEl.innerHTML = steps.map(function (step, index) {
          return '<li><strong>' + (index + 1) + '.</strong><span>' + escapeHtml(step) + '</span></li>';
        }).join('');
      }
      if (actionsEl) {
        actionsEl.innerHTML =
          '<a class="btn btn-primary" href="' + escapeHtml(demoUrl) + '" target="_blank" rel="noopener noreferrer">Request Trial / Demo</a>' +
          (productUrl ? '<a class="btn btn-outline" href="' + escapeHtml(productUrl) + '" target="_blank" rel="noopener noreferrer">Visit Product Page</a>' : '');
      }
      openModal(howModal);
    });
  });

  document.querySelectorAll('.fts-preview').forEach(function (preview) {
    preview.addEventListener('click', function () {
      if (!lightbox) return;
      const card = preview.closest('.fts-card');
      const title = (card && card.querySelector('h3') ? card.querySelector('h3').textContent : '') || 'Tool preview';
      const image = preview.getAttribute('data-fts-image') || '';
      const filename = preview.getAttribute('data-fts-filename') || '';
      const target = lightbox.querySelector('#ftsLightboxTarget');
      const caption = lightbox.querySelector('#ftsLightboxCaption');
      const heading = lightbox.querySelector('#ftsLightboxTitle');

      if (heading) heading.textContent = title + ' – Visual Preview';
      if (caption) caption.textContent = image
        ? 'Current preview image: ' + filename
        : 'Placeholder for ' + filename + '. Replace the image file to update this preview.';
      if (target) {
        target.innerHTML = image
          ? '<img src="' + escapeHtml(image) + '" alt="' + escapeHtml(title) + ' interface preview" />'
          : '<div class="fts-preview-frame">' +
              '<span class="fts-preview-icon" aria-hidden="true">' +
                '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="M8 21h8M12 18v3"/></svg>' +
              '</span>' +
              '<span class="fts-preview-label">' + escapeHtml(filename) + '</span>' +
              '<span class="fts-preview-hint">Screenshot preview coming soon</span>' +
            '</div>';
      }
      openModal(lightbox);
    });
  });

  document.querySelectorAll('.fts-modal').forEach(function (modal) {
    modal.addEventListener('click', function (event) {
      if (event.target === modal) closeModal(modal);
    });
    const closeBtn = modal.querySelector('.fts-modal-close');
    if (closeBtn) closeBtn.addEventListener('click', function () { closeModal(modal); });
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      document.querySelectorAll('.fts-modal.is-open').forEach(closeModal);
    }
  });
})();
