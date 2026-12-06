/**
 * Harbour Health Hub — Main JS
 * Mobile nav toggle, smooth scroll, active nav highlighting
 */

(function () {
  'use strict';

  // ── Mobile nav toggle ──────────────────────────────────────
  const burger   = document.getElementById('burgerBtn');
  const navLinks = document.getElementById('navLinks');

  if (burger && navLinks) {
    burger.addEventListener('click', function () {
      const isOpen = navLinks.classList.toggle('open');
      burger.setAttribute('aria-expanded', isOpen.toString());
    });

    // Close on outside click
    document.addEventListener('click', function (e) {
      if (!burger.contains(e.target) && !navLinks.contains(e.target)) {
        navLinks.classList.remove('open');
        burger.setAttribute('aria-expanded', 'false');
      }
    });

    // Close on ESC key
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        navLinks.classList.remove('open');
        burger.setAttribute('aria-expanded', 'false');
        burger.focus();
      }
    });
  }

  // ── Smooth scroll for anchor links (skip-link excluded so T18 works) ──
  document.querySelectorAll('a[href^="#"]').forEach(function (link) {
    if (link.classList.contains('skip-link')) return;   // let skip-link navigate natively
    link.addEventListener('click', function (e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        target.focus({ preventScroll: true });          // move focus to target
      }
    });
  });

  // ── Navbar shrink on scroll ─────────────────────────────────
  const navbar = document.querySelector('.navbar');
  if (navbar) {
    window.addEventListener('scroll', function () {
      if (window.scrollY > 10) {
        navbar.style.boxShadow = '0 4px 20px rgba(0,0,0,.14)';
      } else {
        navbar.style.boxShadow = '';
      }
    }, { passive: true });
  }
})();
