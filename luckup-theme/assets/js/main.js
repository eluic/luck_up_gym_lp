/**
 * LUCK UP GYM — Main JavaScript
 * Mobile menu, pricing tabs, FAQ accordion, scroll animations, header scroll
 *
 * @package LuckUp
 */

(function () {
  'use strict';

  /* ============================================================== */
  /*  DOM Ready                                                      */
  /* ============================================================== */
  document.addEventListener('DOMContentLoaded', init);

  function init() {
    initMobileMenu();
    initHeaderScroll();
    initFixedCTA();
    initPricingTabs();
    initSmoothScroll();
    initFadeUp();
  }

  /* ============================================================== */
  /*  Mobile Menu                                                    */
  /* ============================================================== */
  function initMobileMenu() {
    var burger  = document.getElementById('burger-btn');
    var menu    = document.getElementById('mobile-menu');
    var overlay = document.getElementById('mobile-overlay');
    var close   = document.getElementById('mobile-close');

    if (!burger || !menu) return;

    function openMenu() {
      menu.hidden = false;
      burger.classList.add('is-open');
      burger.setAttribute('aria-expanded', 'true');
      document.body.style.overflow = 'hidden';
    }

    function closeMenu() {
      menu.hidden = true;
      burger.classList.remove('is-open');
      burger.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    }

    burger.addEventListener('click', function () {
      menu.hidden ? openMenu() : closeMenu();
    });

    if (overlay) overlay.addEventListener('click', closeMenu);
    if (close) close.addEventListener('click', closeMenu);

    // Close on link click
    var links = menu.querySelectorAll('a[href^="#"]');
    for (var i = 0; i < links.length; i++) {
      links[i].addEventListener('click', closeMenu);
    }

    // Close on Escape key
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !menu.hidden) closeMenu();
    });
  }

  /* ============================================================== */
  /*  Header Scroll Effect                                           */
  /* ============================================================== */
  function initHeaderScroll() {
    var header = document.getElementById('site-header');
    if (!header) return;

    var lastScroll = 0;
    var ticking = false;

    window.addEventListener('scroll', function () {
      lastScroll = window.pageYOffset;
      if (!ticking) {
        window.requestAnimationFrame(function () {
          header.classList.toggle('is-scrolled', lastScroll > 50);
          ticking = false;
        });
        ticking = true;
      }
    }, { passive: true });
  }

  /* ============================================================== */
  /*  Fixed CTA Bar (mobile)                                         */
  /* ============================================================== */
  function initFixedCTA() {
    var cta = document.getElementById('fixed-cta');
    if (!cta) return;

    var ticking = false;

    window.addEventListener('scroll', function () {
      if (!ticking) {
        window.requestAnimationFrame(function () {
          cta.classList.toggle('is-visible', window.pageYOffset > 600);
          ticking = false;
        });
        ticking = true;
      }
    }, { passive: true });
  }

  /* ============================================================== */
  /*  Pricing Tabs                                                   */
  /* ============================================================== */
  function initPricingTabs() {
    var tabs = document.querySelectorAll('.pricing__tab');
    if (!tabs.length) return;

    for (var i = 0; i < tabs.length; i++) {
      tabs[i].addEventListener('click', handleTabClick);
    }

    function handleTabClick() {
      var targetId = this.getAttribute('aria-controls');
      if (!targetId) return;

      // Deactivate all tabs
      for (var j = 0; j < tabs.length; j++) {
        tabs[j].classList.remove('is-active');
        tabs[j].setAttribute('aria-selected', 'false');
      }

      // Hide all panels
      var panels = document.querySelectorAll('.pricing__panel');
      for (var k = 0; k < panels.length; k++) {
        panels[k].classList.remove('is-active');
        panels[k].hidden = true;
      }

      // Activate clicked tab and panel
      this.classList.add('is-active');
      this.setAttribute('aria-selected', 'true');

      var panel = document.getElementById(targetId);
      if (panel) {
        panel.classList.add('is-active');
        panel.hidden = false;

        // Re-trigger fade-up animations in new panel
        var fadeItems = panel.querySelectorAll('.fade-up');
        for (var m = 0; m < fadeItems.length; m++) {
          fadeItems[m].classList.remove('is-visible');
          void fadeItems[m].offsetWidth; // Force reflow
          fadeItems[m].classList.add('is-visible');
        }
      }
    }
  }

  /* ============================================================== */
  /*  Smooth Scroll for anchor links                                 */
  /* ============================================================== */
  function initSmoothScroll() {
    var anchors = document.querySelectorAll('a[href^="#"]');

    for (var i = 0; i < anchors.length; i++) {
      anchors[i].addEventListener('click', function (e) {
        var hash = this.getAttribute('href');
        if (hash === '#' || hash.length < 2) return;

        var target = document.querySelector(hash);
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
          // Update URL without scroll jump
          history.pushState(null, '', hash);
        }
      });
    }
  }

  /* ============================================================== */
  /*  Fade Up on Scroll (Intersection Observer)                      */
  /* ============================================================== */
  function initFadeUp() {
    var elements = document.querySelectorAll('.fade-up');
    if (!elements.length) return;

    // Fallback for old browsers
    if (!('IntersectionObserver' in window)) {
      for (var i = 0; i < elements.length; i++) {
        elements[i].classList.add('is-visible');
      }
      return;
    }

    var observer = new IntersectionObserver(function (entries) {
      for (var j = 0; j < entries.length; j++) {
        if (entries[j].isIntersecting) {
          entries[j].target.classList.add('is-visible');
          observer.unobserve(entries[j].target);
        }
      }
    }, {
      threshold: 0.1,
      rootMargin: '0px 0px -40px 0px'
    });

    for (var k = 0; k < elements.length; k++) {
      observer.observe(elements[k]);
    }
  }

})();
