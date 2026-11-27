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
