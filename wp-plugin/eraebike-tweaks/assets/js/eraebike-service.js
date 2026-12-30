/**
 * Era E-Bike — Service Gallery Lightbox Viewer (Vanilla JS)
 */
(function () {
  'use strict';

  function boot() {
    var lb = document.querySelector('[data-era-lightbox]');
    var triggers = Array.prototype.slice.call(document.querySelectorAll('[data-era-lightbox-open]'));
    if (!lb || triggers.length === 0) return;

    // Teleport lightbox to <body> so Spectra containers cannot break position: fixed
    if (lb.parentElement !== document.body) {
      document.body.appendChild(lb);
    }

    var imgEl = lb.querySelector('[data-era-lb-img]');
    var capEl = lb.querySelector('[data-era-lb-caption]');
    var currentIdx = 0;

    function showIndex(idx) {
      if (idx < 0) idx = triggers.length - 1;
      if (idx >= triggers.length) idx = 0;
      currentIdx = idx;

      var item = triggers[currentIdx];
      var src = item.getAttribute('data-src') || '';
      var cap = item.getAttribute('data-caption') || '';
      if (imgEl) {
        imgEl.src = src;
        imgEl.alt = cap;
      }
      if (capEl) {
        capEl.textContent = cap;
      }
    }

    function openAt(idx) {
      showIndex(idx);
      lb.hidden = false;
      document.body.style.overflow = 'hidden';
    }

    function closeLb() {
      lb.hidden = true;
      document.body.style.overflow = '';
    }

    triggers.forEach(function (btn, idx) {
      btn.addEventListener('click', function () {
        openAt(idx);
      });
    });

    lb.addEventListener('click', function (e) {
      if (e.target.closest('[data-era-lb-close]')) {
        closeLb();
      } else if (e.target.closest('[data-era-lb-prev]')) {
        showIndex(currentIdx - 1);
      } else if (e.target.closest('[data-era-lb-next]')) {
        showIndex(currentIdx + 1);
      }
    });

    document.addEventListener('keydown', function (e) {
      if (lb.hidden) return;
      if (e.key === 'Escape') closeLb();
      if (e.key === 'ArrowLeft') showIndex(currentIdx - 1);
      if (e.key === 'ArrowRight') showIndex(currentIdx + 1);
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
