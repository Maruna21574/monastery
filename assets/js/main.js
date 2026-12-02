/* Hostinec Monastery – interakcie (bez knižníc) */
(() => {
  'use strict';
  document.documentElement.classList.add('js');

  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Hlavička + plávajúce tlačidlo ---------- */
  const header = $('[data-header]');
  const floatCta = $('[data-float]');
  const onScroll = () => {
    const y = window.scrollY;
    header?.classList.toggle('is-scrolled', y > 40);
    floatCta?.classList.toggle('is-visible', y > window.innerHeight * 0.6);
  };
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  /* ---------- Mobilná navigácia ---------- */
  const burger = $('[data-burger]');
  const nav = $('[data-nav]');
  const setNav = (open) => {
    if (!burger || !nav) return;
    burger.setAttribute('aria-expanded', String(open));
    burger.setAttribute('aria-label', open ? 'Zavrieť navigáciu' : 'Otvoriť navigáciu');
    nav.classList.toggle('is-open', open);
    document.body.classList.toggle('nav-open', open);
  };
  if (burger && nav) {
    burger.addEventListener('click', () => setNav(burger.getAttribute('aria-expanded') !== 'true'));
    nav.addEventListener('click', (e) => { if (e.target.closest('a')) setNav(false); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setNav(false); });
    window.matchMedia('(min-width: 1120px)').addEventListener('change', (e) => { if (e.matches) setNav(false); });
  }

  /* ---------- Hero – prelínanie fotiek ---------- */
  const slides = $$('[data-slide]');
  const dots = $$('[data-dot]');
  if (slides.length > 1 && !reduceMotion) {
    let current = 0;
    setInterval(() => {
      slides[current].classList.remove('is-active');
      dots[current]?.classList.remove('is-active');
      current = (current + 1) % slides.length;
      const img = slides[current].querySelector('img');
      if (img) img.loading = 'eager';
      slides[current].classList.add('is-active');
      dots[current]?.classList.add('is-active');
    }, 7000);
  }

  /* ---------- Objavovanie pri skrolovaní ---------- */
  const reveals = $$('[data-reveal]');
  if ('IntersectionObserver' in window && !reduceMotion) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (!en.isIntersecting) return;
        const sibs = Array.from(en.target.parentElement.children).filter((c) => c.hasAttribute('data-reveal'));
        en.target.style.transitionDelay = Math.min(Math.max(sibs.indexOf(en.target), 0) * 90, 360) + 'ms';
        en.target.classList.add('is-visible');
        io.unobserve(en.target);
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    reveals.forEach((el) => io.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('is-visible'));
  }

  /* ---------- Vyskakovacie okno s denným menu ---------- */
  const modal = $('[data-menu-modal]');
  if (modal && typeof modal.showModal === 'function') {
    const open = () => {
      setNav(false);
      modal.showModal();
      document.body.classList.add('modal-open');
    };
    const close = () => modal.close();
    $$('[data-menu-open]').forEach((b) => b.addEventListener('click', (e) => { e.preventDefault(); open(); }));
    $$('[data-menu-close]', modal).forEach((b) => b.addEventListener('click', close));
    modal.addEventListener('close', () => document.body.classList.remove('modal-open'));
    // klik mimo obsahu zatvorí okno
    modal.addEventListener('click', (e) => { if (e.target === modal) close(); });

    const tabs = $$('[data-mm-tab]', modal);
    const days = $$('[data-mm-day]', modal);
    const show = (i, focus) => {
      tabs.forEach((t) => {
        const on = t.dataset.mmTab === String(i);
        t.classList.toggle('is-active', on);
        t.setAttribute('aria-selected', String(on));
        t.tabIndex = on ? 0 : -1;
        if (on && focus) t.focus();
      });
      days.forEach((d) => { d.hidden = d.dataset.mmDay !== String(i); });
    };
    tabs.forEach((t, idx) => {
      t.tabIndex = t.classList.contains('is-active') ? 0 : -1;
      t.addEventListener('click', () => show(t.dataset.mmTab));
      t.addEventListener('keydown', (e) => {
        if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
        e.preventDefault();
        show((idx + (e.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length, true);
      });
    });
    if (location.hash === '#denne-menu') open();
  } else {
    // starý prehliadač – presmerovanie na stránku menu
    $$('[data-menu-open]').forEach((b) => b.addEventListener('click', () => { location.href = (document.querySelector('link[rel=canonical]')?.href || '/').replace(/\/[^/]*$/, '/') + 'denne-menu'; }));
  }

  /* ---------- Vyskakovacie okno s rezerváciou ---------- */
  const rmodal = $('[data-reserve-modal]');
  if (rmodal && typeof rmodal.showModal === 'function') {
    const openReserve = () => {
      setNav(false);
      if (modal && modal.open) modal.close();
      const date = $('[data-reserve-date]', rmodal);
      if (date) date.min = new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 10);
      rmodal.showModal();
      document.body.classList.add('modal-open');
    };
    $$('[data-reserve-open]').forEach((b) => b.addEventListener('click', (e) => { e.preventDefault(); openReserve(); }));
    $$('[data-reserve-close]', rmodal).forEach((b) => b.addEventListener('click', () => rmodal.close()));
    rmodal.addEventListener('close', () => document.body.classList.remove('modal-open'));
    rmodal.addEventListener('click', (e) => { if (e.target === rmodal) rmodal.close(); });
    if (location.hash === '#rezervacia') openReserve();
  }

  $$('[data-print]').forEach((b) => b.addEventListener('click', () => window.print()));

  /* ---------- Filter galérie ---------- */
  const filters = $('[data-filters]');
  const masonry = $('[data-masonry]');
  if (filters && masonry) {
    filters.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-filter]');
      if (!btn) return;
      const f = btn.dataset.filter;
      $$('[data-filter]', filters).forEach((b) => {
        b.classList.toggle('is-active', b === btn);
        b.setAttribute('aria-pressed', String(b === btn));
      });
      $$('[data-cat]', masonry).forEach((it) => it.classList.toggle('is-hidden', f !== 'all' && it.dataset.cat !== f));
    });
  }

  /* ---------- Lightbox ---------- */
  const lbLinks = $$('[data-lightbox]');
  if (lbLinks.length) {
    const svg = (d) => `<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="${d}"/></svg>`;
    const lb = document.createElement('div');
    lb.className = 'lightbox';
    lb.setAttribute('role', 'dialog');
    lb.setAttribute('aria-modal', 'true');
    lb.setAttribute('aria-label', 'Fotografia');
    lb.innerHTML = `
      <figure class="lightbox__figure"><img class="lightbox__img" alt=""><figcaption class="lightbox__cap"></figcaption></figure>
      <button class="lightbox__btn lightbox__close" type="button" aria-label="Zavrieť">${svg('M18 6 6 18M6 6l12 12')}</button>
      <button class="lightbox__btn lightbox__prev" type="button" aria-label="Predchádzajúca">${svg('m15 18-6-6 6-6')}</button>
      <button class="lightbox__btn lightbox__next" type="button" aria-label="Ďalšia">${svg('m9 18 6-6-6-6')}</button>`;
    document.body.appendChild(lb);
    const img = $('.lightbox__img', lb);
    const cap = $('.lightbox__cap', lb);
    let group = [], index = 0, lastFocus = null;

    const visible = (a) => !a.classList.contains('is-hidden') && a.offsetParent !== null;
    const show = (i) => {
      index = (i + group.length) % group.length;
      const a = group[index];
      img.src = a.getAttribute('href');
      img.alt = a.dataset.caption || '';
      cap.textContent = a.dataset.caption || '';
      if (group.length > 1) {
        const n = document.createElement('span');
        n.textContent = `${index + 1} / ${group.length}`;
        cap.appendChild(n);
      }
      [index + 1, index - 1].forEach((j) => { const nb = group[(j + group.length) % group.length]; if (nb) new Image().src = nb.getAttribute('href'); });
    };
    const openLb = (a) => {
      const scope = a.closest('[data-gallery]');
      group = scope ? $$('[data-lightbox]', scope).filter(visible) : [a];
      if (!group.includes(a)) group = [a];
      lastFocus = document.activeElement;
      show(group.indexOf(a));
      lb.classList.add('is-open');
      document.body.style.overflow = 'hidden';
      $('.lightbox__close', lb).focus();
    };
    const closeLb = () => {
      lb.classList.remove('is-open');
      document.body.style.overflow = '';
      if (lastFocus) lastFocus.focus();
    };
    lbLinks.forEach((a) => a.addEventListener('click', (e) => { e.preventDefault(); openLb(a); }));
    $('.lightbox__close', lb).addEventListener('click', closeLb);
    $('.lightbox__prev', lb).addEventListener('click', () => show(index - 1));
    $('.lightbox__next', lb).addEventListener('click', () => show(index + 1));
    lb.addEventListener('click', (e) => { if (e.target === lb) closeLb(); });
    document.addEventListener('keydown', (e) => {
      if (!lb.classList.contains('is-open')) return;
      if (e.key === 'Escape') closeLb();
      if (e.key === 'ArrowRight') show(index + 1);
      if (e.key === 'ArrowLeft') show(index - 1);
      if (e.key === 'Tab') {
        const f = $$('button', lb), first = f[0], last = f[f.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });
    let sx = null;
    lb.addEventListener('touchstart', (e) => { sx = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', (e) => {
      if (sx === null) return;
      const dx = e.changedTouches[0].clientX - sx;
      if (Math.abs(dx) > 50) show(index + (dx < 0 ? 1 : -1));
      sx = null;
    });
  }

  /* ---------- Mapa až po kliknutí ---------- */
  $$('[data-map-load]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const wrap = btn.closest('[data-map]');
      const iframe = document.createElement('iframe');
      iframe.src = btn.dataset.src;
      iframe.title = 'Mapa – Hostinec Monastery';
      iframe.loading = 'lazy';
      iframe.referrerPolicy = 'no-referrer-when-downgrade';
      wrap.appendChild(iframe);
      $('.map__placeholder', wrap)?.remove();
    });
  });

  /* ---------- Formulár ---------- */
  $$('[data-inquiry]').forEach((form) => {
    const status = $('[data-status]', form);
    const setStatus = (type, msg) => {
      status.className = 'inquiry__status' + (type ? ' is-' + type : '');
      status.textContent = msg || '';
    };
    const markError = (name, msg) => {
      const field = form.elements[name]?.closest('.field');
      if (!field) return;
      field.classList.add('has-error');
      let err = $('.field__error', field);
      if (!err) { err = document.createElement('span'); err.className = 'field__error'; field.appendChild(err); }
      err.textContent = msg;
    };
    form.addEventListener('input', (e) => e.target.closest('.field')?.classList.remove('has-error'));
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      $$('.has-error', form).forEach((f) => f.classList.remove('has-error'));
      const errors = {};
      if (!form.elements.name.value.trim()) errors.name = 'Vyplňte meno.';
      if (!/^[0-9 +()/-]{9,}$/.test(form.elements.phone.value.trim())) errors.phone = 'Zadajte platné telefónne číslo.';
      const em = form.elements.email.value.trim();
      if (em && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(em)) errors.email = 'E-mail nemá správny tvar.';
      if (!form.elements.consent.checked) errors.consent = 'Potrebujeme váš súhlas.';
      if (Object.keys(errors).length) {
        Object.entries(errors).forEach(([k, v]) => markError(k, v));
        setStatus('error', 'Skontrolujte prosím zvýraznené polia.');
        form.elements[Object.keys(errors)[0]]?.focus();
        return;
      }
      form.classList.add('is-loading');
      setStatus('', '');
      try {
        const res = await fetch(form.action, {
          method: 'POST',
          body: new FormData(form),
          headers: { 'X-Requested-With': 'fetch', Accept: 'application/json' },
        });
        const data = await res.json();
        if (data.ok) {
          setStatus('success', data.message);
          form.classList.add('is-done');
        } else {
          Object.entries(data.errors || {}).forEach(([k, v]) => markError(k, v));
          setStatus('error', data.message);
        }
      } catch {
        setStatus('error', 'Spojenie zlyhalo. Skúste to prosím znova alebo nám zavolajte.');
      } finally {
        form.classList.remove('is-loading');
      }
    });
  });

  /* ---------- Slider recenzií ---------- */
  $$('[data-reviews]').forEach((box) => {
    const track = $('[data-rev-track]', box);
    const step = () => (track.firstElementChild?.getBoundingClientRect().width || 320) + 20;
    $('[data-rev-prev]', box)?.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
    $('[data-rev-next]', box)?.addEventListener('click', () => {
      const end = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
      track.scrollTo({ left: end ? 0 : track.scrollLeft + step(), behavior: 'smooth' });
    });
  });
})();

/* ---------- Efekty: ukazovateľ skrolovania a reflektor na dlaždiciach ---------- */
(() => {
  const bar = document.createElement('div');
  bar.className = 'scroll-progress';
  bar.setAttribute('aria-hidden', 'true');
  document.body.appendChild(bar);
  let ticking = false;
  const update = () => {
    const h = document.documentElement.scrollHeight - innerHeight;
    bar.style.transform = `scaleX(${h > 0 ? Math.min(1, scrollY / h) : 0})`;
    ticking = false;
  };
  addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
  update();

  if (matchMedia('(hover: hover)').matches) {
    document.querySelectorAll('.tile').forEach((t) => {
      t.addEventListener('pointermove', (e) => {
        const r = t.getBoundingClientRect();
        t.style.setProperty('--mx', (e.clientX - r.left) + 'px');
        t.style.setProperty('--my', (e.clientY - r.top) + 'px');
      });
    });
  }
})();

/* ---------- Pohyb: nadpisy po slovách, parallax, rozsvecovanie textu, magnetické tlačidlá ---------- */
(() => {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));
  const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
  const desktop = matchMedia('(min-width: 900px)');

  /* Rozdelenie textu na slová (zachová <em> aj <br>) */
  const wrapWords = (root, cls) => {
    let i = 0;
    const walk = (node) => {
      Array.from(node.childNodes).forEach((n) => {
        if (n.nodeType === 3) {
          const frag = document.createDocumentFragment();
          n.textContent.split(/([ \t\r\n]+)/).forEach((part) => {
            if (!part) return;
            if (/^[ \t\r\n]+$/.test(part)) { frag.appendChild(document.createTextNode(' ')); return; }
            const w = document.createElement('span');
            if (cls === 'lw') {
              w.className = 'lw';
              w.textContent = part;
            } else {
              w.className = 'w';
              const inner = document.createElement('span');
              inner.className = 'wi';
              inner.style.setProperty('--i', i++);
              inner.textContent = part;
              w.appendChild(inner);
            }
            frag.appendChild(w);
          });
          n.replaceWith(frag);
        } else if (n.nodeType === 1 && n.tagName !== 'BR') walk(n);
      });
    };
    walk(root);
  };

  /* Nadpisy: slová vyjazdia, keď sa nadpis objaví na obrazovke */
  const titles = $$('[data-split], .sec-title, .phero__title, .cta__title');
  const io = 'IntersectionObserver' in window ? new IntersectionObserver((entries) => {
    entries.forEach((en) => {
      if (!en.isIntersecting) return;
      en.target.classList.add('is-in');
      io.unobserve(en.target);
    });
  }, { rootMargin: '0px 0px -10% 0px', threshold: 0.15 }) : null;

  titles.forEach((el) => {
    el.setAttribute('aria-label', el.textContent.replace(/\s+/g, ' ').trim());
    wrapWords(el, 'w');
    el.classList.add('is-split');
    if (el.dataset.split === 'now' || el.classList.contains('phero__title') || !io) {
      requestAnimationFrame(() => requestAnimationFrame(() => el.classList.add('is-in')));
    } else {
      io.observe(el);
    }
  });

  /* Úvodný text: slová sa rozsvecujú podľa skrolovania */
  const lit = document.querySelector('[data-lit]');
  let litWords = [];
  if (lit) {
    wrapWords(lit, 'lw');
    litWords = Array.from(lit.querySelectorAll('.lw'));
  }

  /* Parallax, hero a rozsvecovanie textu: jeden rAF cyklus */
  const para = $$('[data-parallax]').map((el) => ({ el, k: parseFloat(el.dataset.parallax) || 0 }));
  const heroSlides = document.querySelector('.hero__slides');
  const hero = document.querySelector('.hero');
  let ticking = false;
  const frame = () => {
    ticking = false;
    const vh = innerHeight;
    if (heroSlides && hero && desktop.matches && scrollY < hero.offsetHeight + 100) {
      heroSlides.style.transform = 'translate3d(0,' + (scrollY * 0.22).toFixed(1) + 'px,0)';
    }
    if (desktop.matches) {
      para.forEach(({ el, k }) => {
        const r = el.getBoundingClientRect();
        if (r.bottom < -200 || r.top > vh + 200) return;
        const d = (r.top + r.height / 2) - vh / 2;
        el.style.translate = '0 ' + (d * k).toFixed(1) + 'px';
      });
    }
    if (lit && litWords.length) {
      const r = lit.getBoundingClientRect();
      const p = clamp((vh * 0.85 - r.top) / (vh * 0.3 + r.height), 0, 1);
      const n = Math.round(p * litWords.length);
      litWords.forEach((w, i) => w.classList.toggle('on', i < n));
    }
  };
  const req = () => { if (!ticking) { ticking = true; requestAnimationFrame(frame); } };
  addEventListener('scroll', req, { passive: true });
  addEventListener('resize', req);
  frame();

  /* Magnetické tlačidlá (len myš) */
  if (matchMedia('(hover: hover) and (pointer: fine)').matches) {
    $$('.btn--lg, .header__actions .btn').forEach((b) => {
      b.addEventListener('pointermove', (e) => {
        const r = b.getBoundingClientRect();
        const x = (e.clientX - (r.left + r.width / 2)) * 0.18;
        const y = (e.clientY - (r.top + r.height / 2)) * 0.28;
        b.style.translate = x.toFixed(1) + 'px ' + y.toFixed(1) + 'px';
      });
      b.addEventListener('pointerleave', () => { b.style.translate = ''; });
    });
  }
})();

/* ===== Kalkulačka ponuky (catering / oslavy) ===== */
(function () {
  const root = document.querySelector('[data-calc]');
  if (!root) return;
  const $ = (s, r = root) => r.querySelector(s);
  const $$ = (s, r = root) => Array.from(r.querySelectorAll(s));
  const cfg = JSON.parse($('[data-calc-config]').textContent);
  const fmt = (n) => Math.round(n).toLocaleString('sk-SK').replace(/ /g, ' ') + ' €';
  const round10 = (n) => Math.round(n / 10) * 10;
  const panels = $$('[data-panel]');
  const dots = $$('[data-step-dot]');
  const nav = $('.calc__nav');
  const back = $('[data-back]'), next = $('[data-next]'), hint = $('[data-hint]');
  const range = $('[data-g-range]'), out = $('[data-g-out]');
  const hints = ['Vyberte typ akcie.', 'Nastavte počet hostí a miesto.', 'Vyberte jedlo a doplnky.', ''];
  let step = 1;
  let menuTouched = false;

  const val = (name) => $(`input[name="${name}"]:checked`)?.value;
  const guests = () => +range.value;
  const place = () => val('place') || 'sala';

  function syncExtras() {
    const p = place();
    $$('.opt--check').forEach((el) => {
      const w = el.dataset.where;
      const show = w === 'all' || w === p;
      el.hidden = !show;
      if (!show) $('input', el).checked = false;
    });
  }
  function setGuests(n) {
    n = Math.max(+range.min, Math.min(+range.max, n));
    range.value = n;
    out.textContent = n;
  }
  function lines() {
    const g = guests();
    const res = [];
    const menu = $('input[name="menu"]:checked');
    let total = 0;
    if (menu) {
      const a = +menu.dataset.pp * g;
      total += a;
      res.push({ n: menu.closest('.opt').querySelector('strong').textContent, d: `${g} × ${fmt(+menu.dataset.pp)}`, a });
    }
    $$('input[name="extra"]:checked').forEach((cb) => {
      const a = cb.dataset.pp ? +cb.dataset.pp * g : +cb.dataset.fixed;
      total += a;
      res.push({ n: cb.dataset.name, d: cb.dataset.pp ? `${g} × ${fmt(+cb.dataset.pp)}` : 'jednorazovo', a });
    });
    return { res, total };
  }
  function summaryText() {
    const ev = cfg.events[val('ev')];
    const { res, total } = lines();
    const t = ['Dopyt zostavený v kalkulačke na webe.', `Akcia: ${ev?.label || '—'}`, `Hostia: ${guests()}`, `Miesto: ${place() === 'sala' ? 'u nás v hostinci' : 'catering k zákazníkovi'}`, 'Výber:'];
    res.forEach((l) => t.push(` - ${l.n}` + (cfg.showPrice ? ` (${l.d} = ${fmt(l.a)})` : '')));
    if (cfg.showPrice) t.push(`Orientačná cena: ${fmt(round10(total * (1 - cfg.spread)))} – ${fmt(round10(total * (1 + cfg.spread)))} (cca ${fmt(total / guests())} / osoba)`);
    const note = $('[data-note]').value.trim();
    if (note) t.push('', 'Poznámka zákazníka:', note);
    return t.join('\n');
  }
  function renderResult() {
    const ev = cfg.events[val('ev')];
    const { res, total } = lines();
    $('[data-r-title]').textContent = `${ev?.label || 'Akcia'} pre ${guests()} hostí`;
    const ul = $('[data-r-lines]');
    ul.innerHTML = '';
    res.forEach((l) => {
      const li = document.createElement('li');
      const left = document.createElement('span');
      left.textContent = l.n;
      if (cfg.showPrice) { const s = document.createElement('small'); s.textContent = l.d; left.appendChild(s); }
      li.appendChild(left);
      if (cfg.showPrice) { const r = document.createElement('span'); r.textContent = fmt(l.a); li.appendChild(r); }
      ul.appendChild(li);
    });
    if (cfg.showPrice) {
      $('[data-r-total]').textContent = `${fmt(round10(total * (1 - cfg.spread)))} – ${fmt(round10(total * (1 + cfg.spread)))}`;
      $('[data-r-pp]').textContent = `cca ${fmt(total / guests())} na osobu`;
    }
    const f = $('.calc__form');
    f.elements.type.value = ev?.type || 'Iné';
    f.elements.guests.value = guests();
    f.elements.message.value = summaryText();
  }
  function canNext() {
    if (step === 1) return !!val('ev');
    if (step === 3) return !!val('menu');
    return true;
  }
  function show(n, focus) {
    step = n;
    panels.forEach((p) => p.classList.toggle('is-active', +p.dataset.panel === n));
    dots.forEach((d, i) => { d.classList.toggle('is-active', i + 1 === n); d.classList.toggle('is-done', i + 1 < n); });
    back.hidden = n === 1;
    nav.classList.toggle('is-last', n === 4);
    hint.textContent = hints[n - 1];
    next.disabled = !canNext();
    if (n === 2 || n === 3) syncExtras();
    if (n === 4) renderResult();
    if (focus) root.scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' });
  }

  root.addEventListener('change', (e) => {
    const t = e.target;
    if (t.name === 'ev') {
      const m = cfg.events[t.value]?.menu;
      if (m && !menuTouched) { const r = $(`input[name="menu"][value="${m}"]`); if (r) r.checked = true; }
    }
    if (t.name === 'menu') menuTouched = true;
    if (t.name === 'place') {
      syncExtras();
      const sala = $('input[name="extra"][value="sala"]'), dovoz = $('input[name="extra"][value="dovoz"]');
      if (sala) sala.checked = place() === 'sala';
      if (dovoz) dovoz.checked = place() === 'dovoz';
    }
    next.disabled = !canNext();
  });
  range.addEventListener('input', () => { out.textContent = range.value; });
  $('[data-g-minus]').addEventListener('click', () => setGuests(guests() - 5));
  $('[data-g-plus]').addEventListener('click', () => setGuests(guests() + 5));
  next.addEventListener('click', () => { if (canNext() && step < 4) show(step + 1, true); });
  back.addEventListener('click', () => { if (step > 1) show(step - 1, true); });
  $('[data-note]').addEventListener('input', () => { $('.calc__form').elements.message.value = summaryText(); });
  dots.forEach((d, i) => d.addEventListener('click', () => { if (i + 1 < step) show(i + 1, true); }));

  // predvolený výber z odkazu: /catering?akcia=svadba#ponuka
  const pre = new URLSearchParams(location.search).get('akcia');
  const preEl = pre && $(`input[name="ev"][value="${CSS.escape(pre)}"]`);
  if (preEl) { preEl.checked = true; preEl.dispatchEvent(new Event('change', { bubbles: true })); }
  syncExtras();
  const salaBox = $('input[name="extra"][value="sala"]');
  if (salaBox) salaBox.checked = true;
  show(1);
})();
