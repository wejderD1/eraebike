/**
 * Era E-Bike — Autoplay + Interactive Diagnostic Systems Slider (Vanilla JS)
 */
(function () {
  'use strict';

  function getPerView() {
    if (window.innerWidth <= 680) return 1;
    if (window.innerWidth <= 1040) return 2;
    return 3;
  }

  function initSysSlider(root) {
    var track = root.querySelector('[data-sys-track]');
    var slides = Array.prototype.slice.call(root.querySelectorAll('[data-sys-slide]'));
    var prevBtn = root.querySelector('[data-sys-prev]');
    var nextBtn = root.querySelector('[data-sys-next]');
    var dotsWrap = root.querySelector('[data-sys-dots]');

    if (!track || slides.length === 0) return;

    var index = 0;
    var timer = null;

    function getMaxIndex() {
      return Math.max(0, slides.length - getPerView());
    }

    function renderDots() {
      if (!dotsWrap) return;
      var count = getMaxIndex() + 1;
      dotsWrap.innerHTML = '';
      for (var i = 0; i < count; i++) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'era-sys-dot' + (i === index ? ' is-active' : '');
        b.setAttribute('aria-label', 'Slajd ' + (i + 1));
        (function (idx) {
          b.addEventListener('click', function () {
            goTo(idx);
            restartAuto();
          });
        })(i);
        dotsWrap.appendChild(b);
      }
    }

    function update() {
      var maxIdx = getMaxIndex();
      if (index > maxIdx) index = 0;
      if (index < 0) index = maxIdx;

      var target = slides[index];
      var offset = target ? target.offsetLeft : 0;
      track.style.transform = 'translateX(-' + offset + 'px)';

      if (dotsWrap) {
        var dots = dotsWrap.querySelectorAll('.era-sys-dot');
        for (var i = 0; i < dots.length; i++) {
          dots[i].classList.toggle('is-active', i === index);
        }
      }
    }

    function goTo(nextIdx) {
      var maxIdx = getMaxIndex();
      if (nextIdx > maxIdx) {
        index = 0;
      } else if (nextIdx < 0) {
        index = maxIdx;
      } else {
        index = nextIdx;
      }
      update();
    }

    function startAuto() {
      stopAuto();
      if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
      }
      timer = setInterval(function () {
        goTo(index + 1);
      }, 4500);
    }

    function stopAuto() {
      if (timer) {
        clearInterval(timer);
        timer = null;
      }
    }

    function restartAuto() {
      stopAuto();
      startAuto();
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        goTo(index - 1);
        restartAuto();
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        goTo(index + 1);
        restartAuto();
      });
    }

    root.addEventListener('mouseenter', stopAuto);
    root.addEventListener('mouseleave', startAuto);

    var touchStartX = 0;
    track.addEventListener('touchstart', function (e) {
      if (e.touches && e.touches.length === 1) {
        touchStartX = e.touches[0].clientX;
        stopAuto();
      }
    }, { passive: true });

    track.addEventListener('touchend', function (e) {
      if (!e.changedTouches || !e.changedTouches.length) return;
      var dx = e.changedTouches[0].clientX - touchStartX;
      if (Math.abs(dx) > 45) {
        goTo(dx < 0 ? index + 1 : index - 1);
      }
      startAuto();
    }, { passive: true });

    var resizeTimer = null;
    window.addEventListener('resize', function () {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(function () {
        renderDots();
        update();
      }, 120);
    });

    renderDots();
    update();
    startAuto();
  }

  function boot() {
    var sliders = document.querySelectorAll('[data-era-sys-slider]');
    for (var i = 0; i < sliders.length; i++) {
      initSysSlider(sliders[i]);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
