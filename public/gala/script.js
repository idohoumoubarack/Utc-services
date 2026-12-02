/* =========================================================
   LA NUIT D'OR — interactions (intégration Laravel)
   ========================================================= */
(() => {
  'use strict';

  const CONFIG = {
    eventDate: '2026-12-19T18:30:00+01:00',
    prices: { standard: 5000, vip: 10000 },
    labels: { standard: 'Standard', vip: 'VIP' },
    maxQty: 6
  };

  const $ = (sel, ctx = document) => ctx.querySelector(sel);
  const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));
  const clamp = (v, min, max) => Math.min(Math.max(v, min), max);
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia('(pointer: fine)').matches;

  document.documentElement.classList.replace('no-js', 'js');

  const fcfa = n => `${new Intl.NumberFormat('fr-FR').format(n)} FCFA`;

  /* ---------------- préloader ---------------- */
  const preloader = $('#preloader');
  if (preloader) {
    const hide = () => {
      preloader.classList.add('is-done');
      setTimeout(() => preloader.remove(), 2000);
    };
    if (reduced) preloader.remove();
    else if (document.readyState === 'complete') setTimeout(hide, 950);
    else window.addEventListener('load', () => setTimeout(hide, 950), { once: true });
    setTimeout(() => { if (document.body.contains(preloader)) hide(); }, 2600);
  }

  /* ---------------- navigation ---------------- */
  const nav = $('#nav');
  const burger = $('#burger');
  const mobileMenu = $('#mobileMenu');

  const closeMenu = () => {
    if (!nav || !burger) return;
    nav.classList.remove('is-open');
    burger.setAttribute('aria-expanded', 'false');
    burger.setAttribute('aria-label', 'Ouvrir le menu');
  };

  if (burger) {
    burger.addEventListener('click', () => {
      const open = nav.classList.toggle('is-open');
      burger.setAttribute('aria-expanded', String(open));
      burger.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
    });
  }

  if (mobileMenu) {
    $$('a', mobileMenu).forEach(a => a.addEventListener('click', closeMenu));
  }

  const onScrollNav = () => {
    if (nav) nav.classList.toggle('is-scrolled', window.scrollY > 40);
  };
  onScrollNav();

  const navLinks = $$('.nav__link');
  const sections = navLinks
    .map(link => ({ link, section: $(link.getAttribute('href')) }))
    .filter(item => item.section);

  if ('IntersectionObserver' in window && sections.length) {
    const obs = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const found = sections.find(s => s.section === entry.target);
        if (!found) return;
        navLinks.forEach(l => l.classList.remove('is-active'));
        found.link.classList.add('is-active');
      });
    }, { rootMargin: '-42% 0px -52% 0px', threshold: 0 });
    sections.forEach(s => obs.observe(s.section));
  }

  /* ---------------- reveal ---------------- */
  $$('.stagger').forEach(group => {
    Array.from(group.children).forEach((child, i) => {
      child.classList.add('reveal');
      child.style.setProperty('--d', `${Math.min(i * 0.09, 0.55)}s`);
    });
  });

  const revealEls = $$('.reveal');
  if ('IntersectionObserver' in window && !reduced) {
    const revealObs = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-in');
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
    revealEls.forEach(el => revealObs.observe(el));
  } else {
    revealEls.forEach(el => el.classList.add('is-in'));
  }

  /* ---------------- compte à rebours ---------------- */
  const target = new Date(CONFIG.eventDate).getTime();
  const units = ['days', 'hours', 'minutes', 'seconds'].map(u => ({
    unit: u,
    els: $$(`[data-unit="${u}"]`),
    last: null
  }));

  const tickCountdown = () => {
    const diff = Math.max(0, target - Date.now());
    const values = {
      days: Math.floor(diff / 86400000),
      hours: Math.floor(diff / 3600000) % 24,
      minutes: Math.floor(diff / 60000) % 60,
      seconds: Math.floor(diff / 1000) % 60
    };
    units.forEach(entry => {
      const val = String(values[entry.unit]).padStart(2, '0');
      if (val === entry.last) return;
      entry.els.forEach(el => {
        el.textContent = val;
        if (entry.unit === 'seconds') {
          el.classList.remove('is-tick');
          void el.offsetWidth;
          el.classList.add('is-tick');
        }
      });
      entry.last = val;
    });
  };
  tickCountdown();
  setInterval(tickCountdown, 1000);

  /* ---------------- poussière d'or (hero) ---------------- */
  const dust = $('#dust');
  if (dust && !reduced) {
    const ctx = dust.getContext('2d');
    let w = 0, h = 0, dpr = 1, particles = [], raf = 0, running = true;

    const make = () => {
      const count = Math.round(clamp((w * h) / 26000, 26, 78));
      particles = Array.from({ length: count }, () => ({
        x: Math.random() * w,
        y: Math.random() * h,
        r: 0.6 + Math.random() * 1.9,
        vy: -(0.06 + Math.random() * 0.3),
        vx: (Math.random() - 0.5) * 0.18,
        a: 0.15 + Math.random() * 0.55,
        tw: Math.random() * Math.PI * 2,
        ts: 0.004 + Math.random() * 0.012
      }));
    };

    const resize = () => {
      dpr = Math.min(window.devicePixelRatio || 1, 2);
      w = dust.clientWidth;
      h = dust.clientHeight;
      dust.width = Math.round(w * dpr);
      dust.height = Math.round(h * dpr);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      make();
    };

    const draw = () => {
      if (!running) return;
      ctx.clearRect(0, 0, w, h);
      for (const p of particles) {
        p.x += p.vx;
        p.y += p.vy;
        p.tw += p.ts;
        if (p.y < -8) { p.y = h + 8; p.x = Math.random() * w; }
        if (p.x < -8) p.x = w + 8;
        if (p.x > w + 8) p.x = -8;
        const alpha = p.a * (0.55 + 0.45 * Math.sin(p.tw));
        ctx.beginPath();
        ctx.fillStyle = `rgba(238,206,124,${alpha.toFixed(3)})`;
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fill();
      }
      raf = requestAnimationFrame(draw);
    };

    resize();
    draw();
    window.addEventListener('resize', resize);

    if ('IntersectionObserver' in window) {
      new IntersectionObserver(([entry]) => {
        running = entry.isIntersecting;
        if (running) { cancelAnimationFrame(raf); draw(); }
      }, { threshold: 0 }).observe(dust);
    }
    document.addEventListener('visibilitychange', () => {
      running = !document.hidden;
      if (running) { cancelAnimationFrame(raf); draw(); }
    });
  }

  /* ---------------- spotlight hero ---------------- */
  const hero = $('.hero');
  if (hero && finePointer && !reduced) {
    let hx = 0, hy = 0, queued = false;
    hero.addEventListener('pointermove', e => {
      hx = e.clientX;
      hy = e.clientY - hero.getBoundingClientRect().top;
      if (queued) return;
      queued = true;
      requestAnimationFrame(() => {
        hero.style.setProperty('--mx', `${hx}px`);
        hero.style.setProperty('--my', `${hy}px`);
        queued = false;
      });
    }, { passive: true });
  }

  /* ---------------- curseur ---------------- */
  if (finePointer && !reduced) {
    const ring = $('.cursor-ring');
    if (ring) {
      document.body.classList.add('has-cursor');
      let mx = -100, my = -100, rx = -100, ry = -100, visible = false;

      document.addEventListener('pointermove', e => {
        mx = e.clientX; my = e.clientY;
        if (!visible) { rx = mx; ry = my; visible = true; document.body.classList.add('has-cursor'); }
      }, { passive: true });

      document.addEventListener('pointerleave', () => {
        visible = false;
        document.body.classList.remove('has-cursor');
      });

      const loop = () => {
        rx += (mx - rx) * 0.16;
        ry += (my - ry) * 0.16;
        ring.style.transform = `translate3d(${rx}px,${ry}px,0)`;
        requestAnimationFrame(loop);
      };
      loop();

      const hoverables = 'a, button, summary, .pick, .tcard, .alumni__card, [data-tilt], input, select, label';
      document.addEventListener('pointerover', e => {
        if (e.target.closest(hoverables)) ring.classList.add('is-hover');
      });
      document.addEventListener('pointerout', e => {
        if (e.target.closest(hoverables)) ring.classList.remove('is-hover');
      });
    }
  }

  /* ---------------- aimantation des boutons ---------------- */
  if (finePointer && !reduced) {
    $$('.btn').forEach(btn => {
      btn.addEventListener('pointermove', e => {
        const r = btn.getBoundingClientRect();
        const dx = ((e.clientX - r.left) / r.width - 0.5) * 8;
        const dy = ((e.clientY - r.top) / r.height - 0.5) * 6;
        btn.style.transform = `translate(${dx.toFixed(2)}px,${(dy - 2).toFixed(2)}px)`;
      });
      btn.addEventListener('pointerleave', () => { btn.style.transform = ''; });
    });
  }

  /* ---------------- tilt 3D ---------------- */
  if (finePointer && !reduced) {
    $$('[data-tilt]').forEach(card => {
      const max = 6;
      card.addEventListener('pointermove', e => {
        const r = card.getBoundingClientRect();
        const px = (e.clientX - r.left) / r.width - 0.5;
        const py = (e.clientY - r.top) / r.height - 0.5;
        card.style.transform =
          `perspective(950px) rotateX(${(-py * max).toFixed(2)}deg) rotateY(${(px * max).toFixed(2)}deg)`;
      });
      card.addEventListener('pointerleave', () => {
        card.style.transform = 'perspective(950px) rotateX(0deg) rotateY(0deg)';
      });
    });
  }

  /* ---------------- progression timeline ---------------- */
  const timeline = $('.timeline');
  if (timeline) {
    let queued = false;
    const updateTimeline = () => {
      const r = timeline.getBoundingClientRect();
      const total = r.height;
      const p = clamp((window.innerHeight * 0.82 - r.top) / Math.max(total, 1), 0, 1);
      timeline.style.setProperty('--p', p.toFixed(3));
      queued = false;
    };
    const requestTimeline = () => {
      if (queued) return;
      queued = true;
      requestAnimationFrame(updateTimeline);
    };
    updateTimeline();
    window.addEventListener('scroll', requestTimeline, { passive: true });
    window.addEventListener('resize', requestTimeline);
  }

  /* ---------------- réservation ---------------- */
  const modal = $('#booking');
  const form = $('#bookingForm');

  if (modal && form) {
    const panel = $('.modal__panel', modal);
    const qtyOut = $('#qtyOut');
    const ticketHidden = form.elements.ticket_type;
    const qtyHidden = form.elements.quantity;
    const totalEls = $$('[data-total]', modal);
    const errorEl = $('#formError');
    let lastFocus = null;
    let qty = 1;

    const selectedTicket = () => {
      const checked = form.querySelector('input[name="ticket"]:checked');
      return checked ? checked.value : 'standard';
    };

    const updateTotal = () => {
      const total = CONFIG.prices[selectedTicket()] * qty;
      totalEls.forEach(el => { el.textContent = fcfa(total); });
    };

    const sync = () => {
      if (ticketHidden) ticketHidden.value = selectedTicket();
      if (qtyHidden) qtyHidden.value = String(qty);
      if (qtyOut) qtyOut.textContent = String(qty);
      updateTotal();
    };

    const setStep = n => {
      $$('.step', form).forEach(s => { s.hidden = Number(s.dataset.step) !== n; });
      $$('[data-step-ind]', modal).forEach(li => {
        const i = Number(li.dataset.stepInd);
        li.classList.toggle('is-done', i < n);
        li.classList.toggle('is-active', i === n);
      });
      if (panel) panel.scrollTop = 0;
      sync();
    };

    const openBooking = (type, step = 1) => {
      lastFocus = document.activeElement;
      if (type && form.querySelector(`input[name="ticket"][value="${type}"]`)) {
        form.querySelector(`input[name="ticket"][value="${type}"]`).checked = true;
      }
      qty = clamp(Number(qtyHidden && qtyHidden.value) || 1, 1, CONFIG.maxQty);
      sync();
      setStep(step);
      modal.hidden = false;
      document.body.classList.add('is-locked');
      closeMenu();
      requestAnimationFrame(() => modal.classList.add('is-open'));
      setTimeout(() => {
        const first = $$('button, [href], input, select', panel)
          .find(el => el.getClientRects().length && !el.closest('[hidden]'));
        if (first) first.focus({ preventScroll: true });
      }, 120);
    };

    const closeBooking = () => {
      modal.classList.remove('is-open');
      document.body.classList.remove('is-locked');
      setTimeout(() => { modal.hidden = true; }, 380);
      if (lastFocus && lastFocus.focus) lastFocus.focus({ preventScroll: true });
    };

    $$('[data-open-booking]').forEach(btn => {
      btn.addEventListener('click', () => openBooking(btn.dataset.ticket || 'standard'));
    });

    $$('[data-close]', modal).forEach(el => el.addEventListener('click', closeBooking));

    document.addEventListener('keydown', e => {
      if (modal.hidden) return;
      if (e.key === 'Escape') { closeBooking(); return; }
      if (e.key === 'Tab') {
        const focusables = $$('a[href], button:not([disabled]), input:not([disabled]), select, textarea', panel)
          .filter(el => el.getClientRects().length > 0);
        if (!focusables.length) return;
        const first = focusables[0];
        const last = focusables[focusables.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });

    form.addEventListener('change', e => {
      if (e.target.name === 'ticket') sync();
    });

    $$('[data-qty]', form).forEach(btn => {
      btn.addEventListener('click', () => {
        qty = clamp(qty + Number(btn.dataset.qty), 1, CONFIG.maxQty);
        sync();
      });
    });

    $$('[data-next]', form).forEach(btn => {
      btn.addEventListener('click', () => setStep(Number(btn.dataset.next)));
    });
    $$('[data-back]', form).forEach(btn => {
      btn.addEventListener('click', () => setStep(Number(btn.dataset.back)));
    });

    const showError = message => {
      if (!errorEl) return;
      errorEl.textContent = message;
      errorEl.hidden = false;
    };

    form.addEventListener('submit', e => {
      sync();
      const digits = (form.elements.phone.value || '').replace(/\D/g, '');
      if (digits.length < 8 || digits.length > 15) {
        e.preventDefault();
        showError('Numéro de téléphone invalide — vérifiez le numéro saisi.');
        form.elements.phone.focus();
        return;
      }
      if (errorEl) errorEl.hidden = true;
      const btn = form.querySelector('button[type="submit"]');
      if (btn) {
        btn.disabled = true;
        btn.classList.add('is-loading');
        const label = btn.querySelector('span');
        if (label) label.textContent = 'Envoi en cours…';
      }
    });

    if (form.dataset.open === '1') {
      openBooking(selectedTicket(), 2);
    }
  }

  /* ---------------- générateur de QR (visuel) ---------------- */
  const qrSvg = seed => {
    const N = 25, cell = 4, size = N * cell;
    let h = 2166136261;
    for (let i = 0; i < seed.length; i++) {
      h ^= seed.charCodeAt(i);
      h = Math.imul(h, 16777619);
    }
    let s = h >>> 0;
    const rnd = () => {
      s ^= s << 13; s >>>= 0;
      s ^= s >>> 17;
      s ^= s << 5; s >>>= 0;
      return s / 4294967296;
    };
    const inFinder = (x, y) =>
      (x < 7 && y < 7) || (x >= N - 7 && y < 7) || (x < 7 && y >= N - 7);
    let cells = '';
    for (let y = 0; y < N; y++) {
      for (let x = 0; x < N; x++) {
        if (inFinder(x, y)) continue;
        if (rnd() > 0.52) {
          cells += `<rect x="${x * cell}" y="${y * cell}" width="${cell}" height="${cell}"/>`;
        }
      }
    }
    const finder = (fx, fy) =>
      `<rect x="${fx * cell}" y="${fy * cell}" width="${7 * cell}" height="${7 * cell}" fill="#0B1640"/>` +
      `<rect x="${(fx + 1) * cell}" y="${(fy + 1) * cell}" width="${5 * cell}" height="${5 * cell}" fill="#FBF2D9"/>` +
      `<rect x="${(fx + 2) * cell}" y="${(fy + 2) * cell}" width="${3 * cell}" height="${3 * cell}" fill="#0B1640"/>`;
    return `<svg viewBox="0 0 ${size} ${size}" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Code du billet">` +
      `<rect width="${size}" height="${size}" fill="#FBF2D9"/>` +
      `<g fill="#0B1640">${cells}</g>${finder(0, 0)}${finder(N - 7, 0)}${finder(0, N - 7)}</svg>`;
  };

  /* ---------------- page de confirmation ---------------- */
  const sheet = $('#ticketSheet');
  if (sheet) {
    const qrBox = $('#ticketQr');
    if (qrBox) qrBox.innerHTML = qrSvg(sheet.dataset.ref || 'UTC-GALA');
    const printBtn = $('#printBtn');
    if (printBtn) printBtn.addEventListener('click', () => window.print());
    if (!reduced) setTimeout(confetti, 450);
  }

  /* ---------------- confettis ---------------- */
  function confetti() {
    const canvas = $('#confetti');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    canvas.width = Math.round(window.innerWidth * dpr);
    canvas.height = Math.round(window.innerHeight * dpr);
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

    const W = window.innerWidth, H = window.innerHeight;
    const colors = ['#E7C25C', '#F7E4A6', '#FBF2D9', '#1FC8C8', '#1E5CE6', '#B4882C', '#FFFFFF'];
    const pieces = Array.from({ length: 150 }, () => ({
      x: W / 2 + (Math.random() - 0.5) * Math.min(W * 0.6, 460),
      y: H * 0.42 + (Math.random() - 0.5) * 100,
      vx: (Math.random() - 0.5) * 12,
      vy: -(Math.random() * 12 + 3),
      w: 4 + Math.random() * 7,
      h: 6 + Math.random() * 10,
      rot: Math.random() * Math.PI,
      vr: (Math.random() - 0.5) * 0.32,
      color: colors[Math.floor(Math.random() * colors.length)]
    }));
    const start = performance.now();
    const duration = 2600;

    const frame = now => {
      const t = now - start;
      ctx.clearRect(0, 0, W, H);
      for (const p of pieces) {
        p.vy += 0.3;
        p.x += p.vx;
        p.y += p.vy;
        p.vx *= 0.99;
        p.rot += p.vr;
        ctx.save();
        ctx.translate(p.x, p.y);
        ctx.rotate(p.rot);
        ctx.globalAlpha = Math.max(0, 1 - t / duration);
        ctx.fillStyle = p.color;
        ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
        ctx.restore();
      }
      if (t < duration) requestAnimationFrame(frame);
      else ctx.clearRect(0, 0, W, H);
    };
    requestAnimationFrame(frame);
  }

  /* ---------------- divers ---------------- */
  window.addEventListener('scroll', onScrollNav, { passive: true });

  window.addEventListener('resize', () => {
    if (window.innerWidth > 1024) closeMenu();
  });
})();
