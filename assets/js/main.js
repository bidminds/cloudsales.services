/* ================================================================
   Cloudsales OÜ — main.js
   Theme toggle, mobile nav, reveal, counters, snap dots, pricing, FAQ
   ================================================================ */

(function () {
    'use strict';

    // ---------------------- THEME ----------------------
    const themeToggle = document.getElementById('themeToggle');
    const root = document.documentElement;

    function setTheme(mode) {
        root.setAttribute('data-theme', mode);
        try { localStorage.setItem('cs-theme', mode); } catch (e) {}
    }

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            setTheme(next);
        });
    }

    // ---------------------- MOBILE NAV ----------------------
    const burger = document.getElementById('navBurger');
    const navMain = document.querySelector('.nav-main');
    if (burger && navMain) {
        burger.addEventListener('click', () => navMain.classList.toggle('open'));
        navMain.querySelectorAll('a').forEach(a => a.addEventListener('click', () => navMain.classList.remove('open')));
    }

    // ---------------------- STICKY HEADER SHADOW ----------------------
    const header = document.getElementById('siteHeader');
    if (header) {
        const onScroll = () => {
            if (window.scrollY > 8) header.style.boxShadow = 'var(--shadow-sm)';
            else header.style.boxShadow = '';
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // ---------------------- REVEAL ON SCROLL ----------------------
    const reveals = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && reveals.length) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('in');
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.15 });
        reveals.forEach(el => io.observe(el));
    } else {
        reveals.forEach(el => el.classList.add('in'));
    }

    // ---------------------- COUNTERS ----------------------
    const counters = document.querySelectorAll('[data-count]');
    if (counters.length && 'IntersectionObserver' in window) {
        const animate = (el) => {
            const target = parseFloat(el.dataset.count);
            const suffix = el.dataset.suffix || '';
            const decimals = parseInt(el.dataset.decimals || '0', 10);
            const duration = 1500;
            const start = performance.now();
            const step = (now) => {
                const p = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - p, 3);
                const val = target * eased;
                el.textContent = val.toFixed(decimals) + suffix;
                if (p < 1) requestAnimationFrame(step);
                else el.textContent = target.toFixed(decimals) + suffix;
            };
            requestAnimationFrame(step);
        };

        const cio = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    animate(e.target);
                    cio.unobserve(e.target);
                }
            });
        }, { threshold: 0.4 });
        counters.forEach(c => cio.observe(c));
    }

    // ---------------------- SNAP DOTS (homepage services) ----------------------
    const snapWrap = document.querySelector('.snap-wrap');
    const dotsContainer = document.querySelector('.snap-dots');
    if (snapWrap && dotsContainer) {
        const sections = snapWrap.querySelectorAll('.snap-section');
        const dots = [];
        sections.forEach((s, i) => {
            const btn = document.createElement('button');
            btn.className = 'snap-dot';
            btn.setAttribute('aria-label', 'Go to slide ' + (i + 1));
            btn.addEventListener('click', () => {
                snapWrap.scrollTo({ top: s.offsetTop, behavior: 'smooth' });
            });
            dotsContainer.appendChild(btn);
            dots.push(btn);
        });
        const setActive = () => {
            const scrollTop = snapWrap.scrollTop;
            const h = snapWrap.clientHeight;
            let idx = Math.round(scrollTop / h);
            if (idx < 0) idx = 0;
            if (idx >= dots.length) idx = dots.length - 1;
            dots.forEach((d, i) => d.classList.toggle('active', i === idx));
        };
        snapWrap.addEventListener('scroll', setActive, { passive: true });
        setActive();
    }

    // ---------------------- PRICING TOGGLE ----------------------
    const billingBtns = document.querySelectorAll('[data-billing]');
    if (billingBtns.length) {
        billingBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const mode = btn.dataset.billing;
                billingBtns.forEach(b => b.classList.toggle('active', b === btn));
                document.querySelectorAll('[data-price-mode]').forEach(el => {
                    el.style.display = el.dataset.priceMode === mode ? '' : 'none';
                });
            });
        });
    }

    // ---------------------- FAQ ACCORDION ----------------------
    document.querySelectorAll('.faq-item').forEach(item => {
        const q = item.querySelector('.faq-q');
        if (!q) return;
        q.addEventListener('click', () => {
            const isOpen = item.classList.contains('open');
            document.querySelectorAll('.faq-item.open').forEach(o => o.classList.remove('open'));
            if (!isOpen) item.classList.add('open');
        });
    });

    // ---------------------- FORM (contact) ----------------------
    const form = document.getElementById('contactForm');
    if (form) {
        form.addEventListener('submit', (e) => {
            // Native client-side required handles most validation.
            // Pass through to PHP submission for success banner.
        });
    }
})();
