/**
 * SMS Academy Optical Liquid Glass Engine
 * - Generates smooth toroidal bevel refraction maps for SVG feDisplacementMap filters
 * - Runs interactive sliding glass lens capsules on both Mobile Dock and Desktop Navbar
 * - Tracks pointer specular glare (--lg-gx / --lg-gy) across Liquid Glass cards
 */
(function (window, document) {
  'use strict';

  const reducedMotion = () =>
    window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function buildToroidalLensDataUrl(width, height, bezelRatio) {
    try {
      const canvas = document.createElement('canvas');
      canvas.width = width;
      canvas.height = height;
      const ctx = canvas.getContext('2d');
      if (!ctx) return null;

      const imgData = ctx.createImageData(width, height);
      const data = imgData.data;
      const cx = width * 0.5;
      const cy = height * 0.5;
      const cornerR = Math.min(cx, cy);

      for (let y = 0; y < height; y++) {
        for (let x = 0; x < width; x++) {
          const idx = (y * width + x) * 4;
          const dx = x - cx;
          const dy = y - cy;
          const innerW = Math.max(1, cx - cornerR);
          const qx = Math.max(0, Math.abs(dx) - innerW);
          const qy = Math.abs(dy);
          const distToArc = Math.hypot(qx, qy);
          const edgeNorm = 1 - Math.min(1, distToArc / cornerR);

          let nx = 0;
          let ny = 0;
          if (edgeNorm < bezelRatio) {
            const t = (bezelRatio - edgeNorm) / bezelRatio;
            const bend = Math.sin(t * Math.PI * 0.5);
            const len = Math.max(1, distToArc);
            nx = (qx === 0 ? 0 : Math.sign(dx) * (qx / len)) * bend;
            ny = (qy / len) * bend;
          } else {
            nx = (dx / cx) * 0.16;
            ny = (dy / cy) * 0.16;
          }

          data[idx] = Math.round(128 + nx * 127);
          data[idx + 1] = Math.round(128 + ny * 127);
          data[idx + 2] = 128;
          data[idx + 3] = 255;
        }
      }
      ctx.putImageData(imgData, 0, 0);
      return canvas.toDataURL('image/png');
    } catch {
      return null;
    }
  }

  function applyOpticalRefractionMaps() {
    if (reducedMotion()) return;
    const targets = [
      { id: 'sms-glass-refraction-map', w: 260, h: 72, bevel: 0.36 },
      { id: 'sms-glass-pill-refraction-map', w: 128, h: 64, bevel: 0.44 },
      { id: 'sms-glass-card-refraction-map', w: 220, h: 140, bevel: 0.24 },
    ];
    targets.forEach((t) => {
      const el = document.getElementById(t.id);
      if (!el || el.getAttribute('data-baked')) return;
      const url = buildToroidalLensDataUrl(t.w, t.h, t.bevel);
      if (url) {
        el.setAttribute('href', url);
        el.setAttributeNS('http://www.w3.org/1999/xlink', 'xlink:href', url);
        el.setAttribute('data-baked', '1');
      }
    });
  }

  function initInteractiveGlassLens(containerEl, trackSelector, itemSelector, mode) {
    if (!containerEl || containerEl.dataset.liquidGlassBound === '1') return;
    const track = containerEl.querySelector(trackSelector);
    if (!track) return;
    containerEl.dataset.liquidGlassBound = '1';

    const lens = document.createElement('div');
    lens.className = 'sms-glass-lens-cursor';
    lens.setAttribute('aria-hidden', 'true');
    track.insertBefore(lens, track.firstChild);

    const getItems = () => Array.from(track.querySelectorAll(itemSelector));

    const placeLens = (rect, trackRect, gx, gy) => {
      if (!rect || rect.width === 0) return;
      const left = rect.left - trackRect.left;
      const top = rect.top - trackRect.top;
      lens.style.setProperty('--lens-w', Math.round(rect.width) + 'px');
      lens.style.setProperty('--lens-h', Math.round(rect.height) + 'px');
      lens.style.width = Math.round(rect.width) + 'px';
      lens.style.height = Math.round(rect.height) + 'px';
      lens.style.transform = `translate3d(${Math.round(left)}px, ${Math.round(top)}px, 0)`;
      lens.style.opacity = '1';
      if (typeof gx === 'number' && typeof gy === 'number') {
        containerEl.style.setProperty('--lg-gx', gx.toFixed(1) + '%');
        containerEl.style.setProperty('--lg-gy', gy.toFixed(1) + '%');
      }
    };

    const settleToActive = () => {
      const items = getItems();
      items.forEach((it) => it.classList.remove('is-glass-magnified'));
      const active = items.find((it) => it.classList.contains('active'));
      if (!active) {
        if (mode === 'desktop') lens.style.opacity = '0';
        return;
      }
      const trackRect = track.getBoundingClientRect();
      if (trackRect.width <= 0) return;
      placeLens(active.getBoundingClientRect(), trackRect, 50, 20);
    };

    if (mode === 'desktop') {
      getItems().forEach((item) => {
        item.addEventListener('mouseenter', (e) => {
          const trackRect = track.getBoundingClientRect();
          const itemRect = item.getBoundingClientRect();
          const gx = ((e.clientX - trackRect.left) / Math.max(1, trackRect.width)) * 100;
          placeLens(itemRect, trackRect, gx, 24);
          item.classList.add('is-glass-magnified');
        });
        item.addEventListener('mouseleave', () => {
          item.classList.remove('is-glass-magnified');
        });
      });
      track.addEventListener('mouseleave', settleToActive);
    } else {
      let scrubbing = false;
      const trackPointer = (clientX, clientY) => {
        const items = getItems();
        const trackRect = track.getBoundingClientRect();
        if (trackRect.width <= 0) return;
        const relX = ((clientX - trackRect.left) / trackRect.width) * 100;
        const relY = ((clientY - trackRect.top) / trackRect.height) * 100;

        let closest = null;
        let minDist = Infinity;
        items.forEach((it) => {
          const r = it.getBoundingClientRect();
          const d = Math.abs(clientX - (r.left + r.width * 0.5));
          if (d < minDist) {
            minDist = d;
            closest = it;
          }
          it.classList.remove('is-glass-magnified');
        });

        if (closest) {
          closest.classList.add('is-glass-magnified');
          const r = closest.getBoundingClientRect();
          const followLeft = Math.max(4, Math.min(trackRect.width - r.width - 4, clientX - trackRect.left - r.width * 0.5));
          const snapLeft = r.left - trackRect.left;
          const blendedLeft = followLeft * 0.42 + snapLeft * 0.58;
          lens.style.width = Math.round(r.width) + 'px';
          lens.style.height = Math.round(r.height) + 'px';
          lens.style.transform = `translate3d(${blendedLeft.toFixed(1)}px, ${Math.round(r.top - trackRect.top)}px, 0)`;
          lens.style.opacity = '1';
        }
        containerEl.style.setProperty('--lg-gx', Math.max(0, Math.min(100, relX)).toFixed(1) + '%');
        containerEl.style.setProperty('--lg-gy', Math.max(0, Math.min(100, relY)).toFixed(1) + '%');
      };

      containerEl.addEventListener('pointerdown', (e) => {
        if (reducedMotion()) return;
        scrubbing = true;
        containerEl.classList.add('is-glass-interacting');
        trackPointer(e.clientX, e.clientY);
      }, { passive: true });
      containerEl.addEventListener('pointermove', (e) => {
        if (reducedMotion()) return;
        if (scrubbing || e.pointerType === 'mouse') {
          containerEl.classList.add('is-glass-interacting');
          trackPointer(e.clientX, e.clientY);
        }
      }, { passive: true });
      containerEl.addEventListener('pointerleave', () => {
        if (!scrubbing) {
          containerEl.classList.remove('is-glass-interacting');
          settleToActive();
        }
      });
      const endScrub = () => {
        if (!scrubbing) return;
        scrubbing = false;
        containerEl.classList.remove('is-glass-interacting');
        setTimeout(settleToActive, 90);
      };
      window.addEventListener('pointerup', endScrub, { passive: true });
      window.addEventListener('pointercancel', endScrub, { passive: true });
    }

    window.addEventListener('resize', settleToActive, { passive: true });
    setTimeout(settleToActive, 60);
  }

  function initCardSpecularTracking() {
    if (reducedMotion()) return;
    document.querySelectorAll('.liquid-glass-card, .btn, .filter-btn').forEach((el) => {
      el.addEventListener('pointermove', (e) => {
        const r = el.getBoundingClientRect();
        if (r.width <= 0 || r.height <= 0) return;
        const gx = ((e.clientX - r.left) / r.width) * 100;
        const gy = ((e.clientY - r.top) / r.height) * 100;
        el.style.setProperty('--lg-gx', gx.toFixed(1) + '%');
        el.style.setProperty('--lg-gy', gy.toFixed(1) + '%');
      }, { passive: true });
    });
  }

  function initMobileSheetMenu() {
    const backdrop = document.getElementById('sms-mobile-sheet-backdrop');
    const openBtn = document.getElementById('mobile-menu-open');
    const closeBtn = document.getElementById('mobile-menu-close');
    if (!backdrop || !openBtn) return;

    const close = () => {
      backdrop.classList.remove('is-open');
      setTimeout(() => backdrop.setAttribute('hidden', 'hidden'), 180);
    };
    const open = () => {
      backdrop.removeAttribute('hidden');
      requestAnimationFrame(() => backdrop.classList.add('is-open'));
    };
    openBtn.addEventListener('click', open);
    if (closeBtn) closeBtn.addEventListener('click', close);
    backdrop.addEventListener('click', (e) => {
      if (e.target === backdrop) close();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !backdrop.hasAttribute('hidden')) close();
    });
  }

  function boot() {
    applyOpticalRefractionMaps();
    initInteractiveGlassLens(
      document.querySelector('.desktop-navbar-inner'),
      '.nav-links',
      'a',
      'desktop'
    );
    initInteractiveGlassLens(
      document.querySelector('.sms-mobile-dock'),
      '.sms-mobile-dock-inner',
      '.sms-dock-item',
      'mobile'
    );
    initCardSpecularTracking();
    initMobileSheetMenu();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})(window, document);
