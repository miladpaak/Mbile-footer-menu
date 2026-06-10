/* Mobile Footer Menu – Frontend Script */
(function () {
  'use strict';

  const cfg = window.mfmConfig || {};
  const nav = document.getElementById('mfm-nav');
  if (!nav) return;

  /* ============================================================
     1. Smart Scroll – hide on scroll down, show on scroll up
     ============================================================ */
  if (cfg.smartScroll) {
    let lastY    = window.scrollY;
    let ticking  = false;
    let hidden   = false;

    window.addEventListener('scroll', () => {
      if (!ticking) {
        requestAnimationFrame(() => {
          const y    = window.scrollY;
          const diff = y - lastY;

          if (diff > 8 && y > 100) {
            if (!hidden) { nav.classList.add('mfm-hidden');    hidden = true; }
          } else if (diff < -4) {
            if (hidden)  { nav.classList.remove('mfm-hidden'); hidden = false; }
          }
          lastY   = y;
          ticking = false;
        });
        ticking = true;
      }
    }, { passive: true });
  }

  /* ============================================================
     2. Active state – match current URL
     ============================================================ */
  const currentPath = window.location.pathname;
  nav.querySelectorAll('.mfm-item').forEach(el => {
    const href = el.getAttribute('href');
    if (!href) return;
    try {
      const itemPath = new URL(href, window.location.origin).pathname;
      if (itemPath === currentPath || (itemPath !== '/' && currentPath.startsWith(itemPath))) {
        el.classList.add('mfm-active');
      } else {
        el.classList.remove('mfm-active');
      }
    } catch(e) {}
  });

  /* ============================================================
     3. Ripple + Bounce animation
     ============================================================ */
  function spawnRipple(el, e) {
    const ripple = el.querySelector('.mfm-ripple, .mfm-fab-ripple');
    if (!ripple) return;
    ripple.classList.remove('mfm-animate');
    void ripple.offsetWidth; // reflow
    ripple.classList.add('mfm-animate');
    ripple.addEventListener('animationend', () => {
      ripple.classList.remove('mfm-animate');
    }, { once: true });
  }

  function bounceIcon(el) {
    el.classList.remove('mfm-bounce');
    void el.offsetWidth;
    el.classList.add('mfm-bounce');
    el.addEventListener('animationend', () => el.classList.remove('mfm-bounce'), { once: true });
  }

  /* ============================================================
     4. Click handler – animation + analytics
     ============================================================ */
  nav.addEventListener('click', function(e) {
    const item    = e.target.closest('.mfm-item');
    const fab     = e.target.closest('.mfm-fab');
    const target  = item || fab;
    if (!target) return;

    // Ripple
    spawnRipple(target, e);

    // Bounce (items only)
    if (item) bounceIcon(item);

    // FAB pulse
    if (fab) {
      fab.classList.add('mfm-pressed');
      setTimeout(() => fab.classList.remove('mfm-pressed'), 300);
    }

    // Analytics
    if (cfg.analytics && cfg.ajaxUrl) {
      const id    = target.dataset.mfmId    || '';
      const label = target.dataset.mfmLabel || '';
      const fd    = new FormData();
      fd.append('action',     'mfm_track');
      fd.append('nonce',      cfg.nonce);
      fd.append('item_id',    id);
      fd.append('item_label', label);
      fd.append('event',      'click');

      // Fire & forget – don't block navigation
      navigator.sendBeacon
        ? navigator.sendBeacon(cfg.ajaxUrl, fd)
        : fetch(cfg.ajaxUrl, { method:'POST', body: fd, keepalive: true }).catch(() => {});
    }
  });

  /* ============================================================
     5. iOS safe-area body padding
     ============================================================ */
  function applyBodyPad() {
    const height = nav.getBoundingClientRect().height || 80;
    document.body.style.paddingBottom = (height + 8) + 'px';
  }
  applyBodyPad();
  window.addEventListener('resize', applyBodyPad, { passive: true });

})();
