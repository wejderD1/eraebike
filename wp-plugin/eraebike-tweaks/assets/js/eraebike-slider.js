/**
 * Era E-Bike — 3-Card News Slider with Category Tabs, Progress Bar,
 * Admin Theme Variant Switcher (dark | light | brand) & Modal Viewer.
 */
(function () {
  'use strict';

  function getVisibleCount() {
    if (window.innerWidth <= 680) return 1;
    if (window.innerWidth <= 1024) return 2;
    return 3;
  }

  function pad2(n) {
    return n < 10 ? '0' + n : String(n);
  }

  function initSlider(root) {
    var track = root.querySelector('[data-era-track]');
    var allSlides = Array.prototype.slice.call(root.querySelectorAll('[data-era-slide]'));
    var prevBtn = root.querySelector('[data-era-prev]');
    var nextBtn = root.querySelector('[data-era-next]');
    var dotsWrap = root.querySelector('[data-era-dots]');
    var counterEl = root.querySelector('[data-era-counter]');
    var progressEl = root.querySelector('[data-era-progress]');
    var tabs = Array.prototype.slice.call(root.querySelectorAll('[data-era-tab]'));
    var themeBtns = Array.prototype.slice.call(root.querySelectorAll('[data-set-theme]'));

    if (!track || allSlides.length === 0) return;

    var activeGroup = 'all';
    var currentPage = 0;

    function getActiveSlides() {
      return allSlides.filter(function (s) {
        return !s.hidden;
      });
    }

    function getTotalPages() {
      return Math.max(1, Math.ceil(getActiveSlides().length / getVisibleCount()));
    }

    function renderDots() {
      if (!dotsWrap) return;
      var total = getTotalPages();
      dotsWrap.innerHTML = '';
      for (var i = 0; i < total; i++) {
        var dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'era-news-dot' + (i === currentPage ? ' is-active' : '');
        dot.setAttribute('aria-label', 'Strona ' + (i + 1) + ' z ' + total);
        (function (pageIdx) {
          dot.addEventListener('click', function () {
            goToPage(pageIdx);
          });
        })(i);
        dotsWrap.appendChild(dot);
      }
    }

    function updatePosition() {
      var activeSlides = getActiveSlides();
      var perPage = getVisibleCount();
      var totalPages = getTotalPages();

      if (currentPage >= totalPages) currentPage = 0;
      if (currentPage < 0) currentPage = totalPages - 1;

      var firstIdx = currentPage * perPage;
      var maxStartIdx = Math.max(0, activeSlides.length - perPage);
      if (firstIdx > maxStartIdx) firstIdx = maxStartIdx;

      var targetSlide = activeSlides[firstIdx];
      var offset = targetSlide ? targetSlide.offsetLeft : 0;
      track.style.transform = 'translateX(-' + offset + 'px)';

      if (counterEl) {
        counterEl.textContent = pad2(currentPage + 1) + ' / ' + pad2(totalPages);
      }

      if (progressEl) {
        var pct = Math.round(((currentPage + 1) / totalPages) * 100);
        progressEl.style.width = pct + '%';
      }

      if (dotsWrap) {
        var dots = dotsWrap.querySelectorAll('.era-news-dot');
        for (var i = 0; i < dots.length; i++) {
          dots[i].classList.toggle('is-active', i === currentPage);
        }
      }
    }

    function goToPage(pageIdx) {
      var totalPages = getTotalPages();
      if (pageIdx >= totalPages) {
        currentPage = 0;
      } else if (pageIdx < 0) {
        currentPage = totalPages - 1;
      } else {
        currentPage = pageIdx;
      }
      updatePosition();
    }

    function applyTabFilter(group) {
      activeGroup = group;
      for (var i = 0; i < allSlides.length; i++) {
        var slideGroup = allSlides[i].getAttribute('data-era-group');
        allSlides[i].hidden = !(group === 'all' || slideGroup === group);
      }
      for (var j = 0; j < tabs.length; j++) {
        var isSel = tabs[j].getAttribute('data-era-tab') === group;
        tabs[j].classList.toggle('is-active', isSel);
        tabs[j].setAttribute('aria-selected', isSel ? 'true' : 'false');
      }
      currentPage = 0;
      renderDots();
      updatePosition();
    }

    for (var t = 0; t < tabs.length; t++) {
      (function (tabBtn) {
        tabBtn.addEventListener('click', function () {
          applyTabFilter(tabBtn.getAttribute('data-era-tab') || 'all');
        });
      })(tabs[t]);
    }

    // Live admin theme switcher (dark | light | brand)
    for (var k = 0; k < themeBtns.length; k++) {
      (function (btn) {
        btn.addEventListener('click', function () {
          var nextTheme = btn.getAttribute('data-set-theme');
          if (!nextTheme) return;
          root.classList.remove('era-theme-dark', 'era-theme-light', 'era-theme-brand');
          root.classList.add('era-theme-' + nextTheme);
          root.setAttribute('data-era-theme', nextTheme);
          for (var m = 0; m < themeBtns.length; m++) {
            themeBtns[m].classList.toggle('is-active', themeBtns[m] === btn);
          }
        });
      })(themeBtns[k]);
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        goToPage(currentPage - 1);
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        goToPage(currentPage + 1);
      });
    }

    var touchStartX = 0;
    track.addEventListener('touchstart', function (e) {
      if (e.touches && e.touches.length === 1) {
        touchStartX = e.touches[0].clientX;
      }
    }, { passive: true });

    track.addEventListener('touchend', function (e) {
      if (!e.changedTouches || !e.changedTouches.length) return;
      var dx = e.changedTouches[0].clientX - touchStartX;
      if (Math.abs(dx) > 45) {
        goToPage(dx < 0 ? currentPage + 1 : currentPage - 1);
      }
    }, { passive: true });

    var resizeTimer = null;
    window.addEventListener('resize', function () {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(function () {
        renderDots();
        updatePosition();
      }, 120);
    });

    renderDots();
    updatePosition();
  }

  function initModals() {
    var modal = document.querySelector('[data-era-modal]');
    if (!modal) return;

    if (modal.parentElement !== document.body) {
      document.body.appendChild(modal);
    }

    var titleEl = modal.querySelector('[data-era-modal-title]');
    var tagEl = modal.querySelector('[data-era-modal-tag]');
    var timeEl = modal.querySelector('[data-era-modal-time]');
    var contentEl = modal.querySelector('[data-era-modal-content]');

    function openModal(btn) {
      var card = btn.closest('[data-era-slide]');
      var tpl = card ? card.querySelector('template[data-era-article-body]') : null;

      if (titleEl) titleEl.textContent = btn.getAttribute('data-title') || '';
      if (tagEl) {
        var tag = btn.getAttribute('data-tag') || '';
        tagEl.textContent = tag;
        tagEl.style.display = tag ? 'inline-block' : 'none';
      }
      if (timeEl) {
        var time = btn.getAttribute('data-time') || '';
        timeEl.textContent = time ? ('Czas czytania: ' + time) : '';
      }
      if (contentEl) {
        contentEl.innerHTML = tpl ? tpl.innerHTML : '';
      }

      modal.hidden = false;
      document.body.style.overflow = 'hidden';
    }

    function closeModal() {
      modal.hidden = true;
      document.body.style.overflow = '';
    }

    document.addEventListener('click', function (e) {
      var openBtn = e.target.closest('[data-era-open-modal]');
      if (openBtn) {
        openModal(openBtn);
        return;
      }
      if (e.target.closest('[data-era-close-modal]')) {
        closeModal();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !modal.hidden) {
        closeModal();
      }
    });
  }

  function boot() {
    var sliders = document.querySelectorAll('[data-era-slider]');
    for (var i = 0; i < sliders.length; i++) {
      initSlider(sliders[i]);
    }
    initModals();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
