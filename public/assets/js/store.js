/* AutoCom storefront behaviour. Progressive enhancement: every feature works without JS. */
(() => {
  'use strict';
  document.documentElement.classList.add('js');
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const csrf = () => (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
  const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  // Toast
  let toastTimer;
  function toast(html) {
    const t = $('#toast');
    if (!t) return;
    t.innerHTML = html;
    t.hidden = false;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => { t.hidden = true; }, 4000);
  }

  async function post(form) {
    const res = await fetch(form.action, {
      method: 'POST',
      body: new FormData(form),
      headers: { 'X-Requested-With': 'fetch', 'X-CSRF-Token': csrf(), Accept: 'application/json' },
      credentials: 'same-origin',
    });
    let data = {};
    try { data = await res.json(); } catch (e) { /* non-JSON */ }
    return { res, data };
  }

  // Dropdowns (Account / Help)
  $$('.dd').forEach((dd) => {
    const btn = $('button', dd);
    const menu = $('.dd-menu', dd);
    if (!btn || !menu) return;
    const close = () => { menu.hidden = true; btn.setAttribute('aria-expanded', 'false'); };
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const open = menu.hidden;
      $$('.dd-menu').forEach((m) => { m.hidden = true; });
      $$('.dd > button').forEach((b) => b.setAttribute('aria-expanded', 'false'));
      menu.hidden = !open;
      btn.setAttribute('aria-expanded', String(open));
    });
    document.addEventListener('click', (e) => { if (!dd.contains(e.target)) close(); });
    dd.addEventListener('keydown', (e) => { if (e.key === 'Escape') { close(); btn.focus(); } });
  });

  // Drawer
  const drawer = $('#drawer');
  const menuBtn = $('.hdr-menu');
  if (drawer && menuBtn) {
    const open = () => { drawer.hidden = false; menuBtn.setAttribute('aria-expanded', 'true'); document.body.classList.add('no-scroll'); $('.drawer-close', drawer).focus(); };
    const close = () => { drawer.hidden = true; menuBtn.setAttribute('aria-expanded', 'false'); document.body.classList.remove('no-scroll'); menuBtn.focus(); };
    menuBtn.addEventListener('click', open);
    $('.drawer-close', drawer).addEventListener('click', close);
    drawer.addEventListener('click', (e) => { if (e.target === drawer) close(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !drawer.hidden) close(); });
  }

  // Search suggestions
  const sform = $('form[data-suggest]');
  if (sform) {
    const input = $('input[name="q"]', sform);
    const box = $('#suggest');
    let timer; let last = ''; let ctrl;
    const hide = () => { box.hidden = true; input.setAttribute('aria-expanded', 'false'); };
    input.addEventListener('input', () => {
      clearTimeout(timer);
      const q = input.value.trim();
      if (q.length < 2) { hide(); return; }
      timer = setTimeout(async () => {
        if (q === last) return;
        last = q;
        if (ctrl) ctrl.abort();
        ctrl = new AbortController();
        try {
          const r = await fetch('/api/suggest?q=' + encodeURIComponent(q), { signal: ctrl.signal });
          const d = await r.json();
          let html = '';
          if (d.categories.length) {
            html += '<p class="sg-h">Categories</p>' + d.categories.map((c) => `<a role="option" href="${esc(c.url)}"><span class="sg-ph">▦</span><span>${esc(c.name)}<small>${c.count} products</small></span></a>`).join('');
          }
          if (d.products.length) {
            html += '<p class="sg-h">Products</p>' + d.products.map((p) => `<a role="option" href="${esc(p.url)}">${p.thumb ? `<img src="${esc(p.thumb)}" alt="" width="40" height="40">` : '<span class="sg-ph">•</span>'}<span>${esc(p.name)}<small>${esc(p.price || '')}${p.price && p.category ? ' · ' : ''}${p.category ? esc(p.category) : ''}</small></span></a>`).join('');
          }
          html += `<a class="sg-all" role="option" href="/shop?q=${encodeURIComponent(q)}">See all results for “${esc(q)}”</a>`;
          box.innerHTML = html;
          box.hidden = false;
          input.setAttribute('aria-expanded', 'true');
        } catch (e) { /* aborted */ }
      }, 180);
    });
    input.addEventListener('keydown', (e) => {
      const opts = $$('a', box);
      if (box.hidden || !opts.length) return;
      const i = opts.findIndex((o) => o.getAttribute('aria-selected') === 'true');
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        e.preventDefault();
        opts.forEach((o) => o.removeAttribute('aria-selected'));
        const n = e.key === 'ArrowDown' ? (i + 1) % opts.length : (i <= 0 ? opts.length - 1 : i - 1);
        opts[n].setAttribute('aria-selected', 'true');
      } else if (e.key === 'Enter' && i >= 0) {
        e.preventDefault();
        location.href = opts[i].href;
      } else if (e.key === 'Escape') { hide(); }
    });
    document.addEventListener('click', (e) => { if (!sform.contains(e.target)) hide(); });
  }

  // Announcement bar: rotate messages every 4.5 s (paused on hover/focus; static with reduced motion)
  $$('[data-annc]').forEach((bar) => {
    const items = $$('.annc-list li', bar);
    if (items.length < 2 || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    let k = 0; let paused = false;
    bar.addEventListener('mouseenter', () => { paused = true; });
    bar.addEventListener('mouseleave', () => { paused = false; });
    bar.addEventListener('focusin', () => { paused = true; });
    bar.addEventListener('focusout', () => { paused = false; });
    setInterval(() => { if (paused) return; items[k].hidden = true; k = (k + 1) % items.length; items[k].hidden = false; }, 4500);
  });

  // Carousel
  $$('[data-carousel]').forEach((car) => {
    const slides = $$('.slide', car);
    const dots = $$('.car-dots button', car);
    if (slides.length < 2) return;
    let i = 0; let timer;
    const sliding = car.classList.contains('hero-x');
    const fading = car.classList.contains('hero-fade'); // crossfade instead of sliding
    const delay = parseInt(car.dataset.interval || '6000', 10);
    const track = $('.carousel-track', car);
    const bar = $('.car-progress', car);
    const show = (n) => {
      i = (n + slides.length) % slides.length;
      if (fading) {
        slides.forEach((s, k) => { s.hidden = false; s.classList.toggle('is-on', k === i); s.inert = k !== i; s.setAttribute('aria-hidden', String(k !== i)); });
      } else if (sliding) {
        track.style.transform = `translateX(${-100 * i}%)`;
        slides.forEach((s, k) => { s.hidden = false; s.inert = k !== i; s.setAttribute('aria-hidden', String(k !== i)); });
      } else {
        slides.forEach((s, k) => { s.hidden = k !== i; });
      }
      dots.forEach((d, k) => d.setAttribute('aria-current', String(k === i)));
    };
    const runBar = () => { if (bar) { bar.style.transitionDuration = delay + 'ms'; bar.classList.remove('run'); void bar.offsetWidth; bar.classList.add('run'); } };
    const stopBar = () => { if (bar) bar.classList.remove('run'); };
    const play = () => { if (!matchMedia('(prefers-reduced-motion: reduce)').matches) { clearInterval(timer); runBar(); timer = setInterval(() => { show(i + 1); runBar(); }, delay); } };
    if (sliding) {
      show(0);
      let x0 = null;
      car.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; clearInterval(timer); stopBar(); }, { passive: true });
      car.addEventListener('touchend', (e) => { if (x0 === null) return; const dx = e.changedTouches[0].clientX - x0; if (Math.abs(dx) > 40) show(i + (dx < 0 ? 1 : -1)); x0 = null; play(); });
      car.addEventListener('keydown', (e) => { if (e.key === 'ArrowRight') { show(i + 1); play(); } if (e.key === 'ArrowLeft') { show(i - 1); play(); } });
    }
    $('.car-prev', car).addEventListener('click', () => { show(i - 1); play(); });
    $('.car-next', car).addEventListener('click', () => { show(i + 1); play(); });
    dots.forEach((d, k) => d.addEventListener('click', () => { show(k); play(); }));
    car.addEventListener('mouseenter', () => { clearInterval(timer); stopBar(); });
    car.addEventListener('mouseleave', play);
    car.addEventListener('focusin', () => { clearInterval(timer); stopBar(); });
    play();
  });

  // Rails: scroll buttons
  $$('.rail-body').forEach((body) => {
    const track = $('.rail-track', body);
    const prev = $('.rail-prev', body);
    const next = $('.rail-next', body);
    if (!track || !prev) return;
    const update = () => {
      prev.hidden = track.scrollLeft < 8;
      next.hidden = track.scrollLeft + track.clientWidth >= track.scrollWidth - 8;
    };
    const how = () => (window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth');
    prev.addEventListener('click', () => track.scrollBy({ left: -track.clientWidth * 0.9, behavior: how() }));
    next.addEventListener('click', () => track.scrollBy({ left: track.clientWidth * 0.9, behavior: how() }));
    // Keyboard: arrow keys scroll the focused row.
    track.addEventListener('keydown', (e) => {
      if (e.target !== track) return;
      if (e.key === 'ArrowRight') { e.preventDefault(); track.scrollBy({ left: track.clientWidth * 0.6, behavior: how() }); }
      if (e.key === 'ArrowLeft') { e.preventDefault(); track.scrollBy({ left: -track.clientWidth * 0.6, behavior: how() }); }
    });
    track.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    update();
  });

  // Add to cart (AJAX)
  document.addEventListener('submit', async (e) => {
    const form = e.target;
    if (form.matches('form[data-add]')) {
      e.preventDefault();
      const btn = $('button[type="submit"]', form);
      btn.disabled = true;
      try {
        const { res, data } = await post(form);
        if (data && 'count' in data) {
          $$('[data-cart-count]').forEach((el) => { el.textContent = data.count; el.hidden = !data.count; });
        }
        if (res.ok && data.ok) toast(`${esc(data.message)} <a href="/cart">View cart</a>`);
        else if (data.message) toast(esc(data.message));
        else form.submit();
      } catch (err) { form.submit(); }
      btn.disabled = false;
    } else if (form.matches('form[data-wish]')) {
      e.preventDefault();
      try {
        const { res, data } = await post(form);
        if (res.status === 401 && data.login) { location.href = data.login; return; }
        if (data.ok) {
          const b = $('.wish-btn', form);
          b.setAttribute('aria-pressed', String(data.saved));
          const label = $('span', b);
          if (label) label.textContent = data.saved ? 'Saved' : 'Save for later';
          toast(data.saved ? 'Saved to your wishlist. <a href="/account/wishlist">View</a>' : 'Removed from your wishlist.');
        }
      } catch (err) { form.submit(); }
    }
  });

  // Quantity stepper on product page
  $$('[data-step]').forEach((b) => b.addEventListener('click', () => {
    const input = $('input[name="qty"]', b.closest('.qty-step'));
    const v = Math.min(20, Math.max(1, (parseInt(input.value, 10) || 1) + parseInt(b.dataset.step, 10)));
    input.value = v;
  }));

  // Product photo hover zoom (fine pointers only)
  if (matchMedia('(hover: hover) and (pointer: fine)').matches) {
    $$('[data-zoom]').forEach((z) => {
      const img = $('img', z);
      if (!img) return;
      z.addEventListener('mousemove', (e) => {
        const r = z.getBoundingClientRect();
        img.style.transformOrigin = `${((e.clientX - r.left) / r.width) * 100}% ${((e.clientY - r.top) / r.height) * 100}%`;
        z.classList.add('is-zoom');
      });
      z.addEventListener('mouseleave', () => z.classList.remove('is-zoom'));
    });
  }

  // Delivery location: show the matching delivery note
  $$('[data-deliv]').forEach((d) => {
    const sel = $('[data-deliv-loc]', d);
    if (!sel) return;
    sel.addEventListener('change', () => $$('[data-deliv-msg]', d).forEach((p) => { p.hidden = p.dataset.delivMsg !== sel.value; }));
  });

  // Gallery
  $$('[data-gallery]').forEach((g) => {
    const stage = $('[data-stage]', g);
    $$('.gallery-thumbs button', g).forEach((b) => b.addEventListener('click', () => {
      if (!stage) return;
      stage.src = b.dataset.src;
      stage.alt = b.dataset.alt;
      $$('.gallery-thumbs button', g).forEach((x) => x.removeAttribute('aria-current'));
      b.setAttribute('aria-current', 'true');
    }));
    // Click the main photo to view it enlarged (Esc, click or the close button to dismiss).
    if (stage) {
      stage.classList.add('zoomable');
      stage.setAttribute('tabindex', '0');
      stage.setAttribute('role', 'button');
      stage.setAttribute('aria-label', 'Enlarge photo');
      const open = () => {
        const ov = document.createElement('div');
        ov.className = 'zoom-overlay';
        ov.setAttribute('role', 'dialog');
        ov.setAttribute('aria-modal', 'true');
        ov.setAttribute('aria-label', 'Enlarged photo');
        const img = document.createElement('img');
        img.src = stage.src; img.alt = stage.alt;
        const close = document.createElement('button');
        close.type = 'button'; close.className = 'zoom-close'; close.setAttribute('aria-label', 'Close'); close.textContent = '×';
        ov.append(img, close);
        const done = () => { ov.remove(); document.removeEventListener('keydown', esc); stage.focus(); };
        const esc = (e) => { if (e.key === 'Escape') done(); };
        ov.addEventListener('click', (e) => { if (e.target !== img) done(); });
        img.addEventListener('click', () => img.classList.toggle('zoomed'));
        document.addEventListener('keydown', esc);
        document.body.append(ov);
        close.focus();
      };
      stage.addEventListener('click', open);
      stage.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(); } });
    }
  });

  // Filters drawer + autosubmit
  const filters = $('#filters');
  if (filters) {
    const openBtn = $('.filters-open');
    const closeBtn = $('.filters-close', filters);
    if (openBtn) openBtn.addEventListener('click', () => { filters.classList.add('is-open'); document.body.classList.add('no-scroll'); closeBtn.focus(); });
    if (closeBtn) closeBtn.addEventListener('click', () => { filters.classList.remove('is-open'); document.body.classList.remove('no-scroll'); });
    // On desktop, ticking a checkbox applies the filter immediately.
    filters.addEventListener('change', (e) => {
      if (e.target.type === 'checkbox' && matchMedia('(min-width: 1024px)').matches) e.target.form.submit();
    });
  }
  $$('form[data-autosubmit] select').forEach((s) => s.addEventListener('change', () => s.form.submit()));

  // Checkout: show address fields only for delivery
  const radios = $$('[data-toggle-delivery]');
  const dfields = $('[data-delivery-fields]');
  if (radios.length && dfields) {
    const sync = () => { dfields.hidden = !radios.some((r) => r.checked && r.value === 'delivery'); };
    radios.forEach((r) => r.addEventListener('change', sync));
    sync();
  }

  // Countdown for flash deals
  $$('.countdown[data-ends]').forEach((el) => {
    const end = new Date(el.dataset.ends).getTime();
    const out = $('b', el);
    const tick = () => {
      let s = Math.max(0, Math.floor((end - Date.now()) / 1000));
      const d = Math.floor(s / 86400); s %= 86400;
      const h = String(Math.floor(s / 3600)).padStart(2, '0'); s %= 3600;
      const m = String(Math.floor(s / 60)).padStart(2, '0');
      const sec = String(s % 60).padStart(2, '0');
      out.textContent = (d ? d + 'd ' : '') + `${h}h : ${m}m : ${sec}s`;
    };
    tick();
    setInterval(tick, 1000);
  });

  // Flash-sale timer (only rendered for an approved promotion with an end date)
  $$('.flash-timer[data-ends]').forEach((el) => {
    const end = new Date(el.dataset.ends).getTime();
    const set = (k, v) => { const b = $(`[data-${k}]`, el); if (b) b.textContent = String(v).padStart(2, '0'); };
    const tick = () => {
      let s = Math.max(0, Math.floor((end - Date.now()) / 1000));
      set('d', Math.floor(s / 86400)); s %= 86400;
      set('h', Math.floor(s / 3600)); s %= 3600;
      set('m', Math.floor(s / 60)); set('s', s % 60);
    };
    tick();
    setInterval(tick, 1000);
  });

  // Scroll reveal: sections fade up as they enter (skipped for reduced motion / old browsers)
  const reveal = $$('[data-reveal]');
  if (reveal.length) {
    if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) {
      reveal.forEach((el) => el.classList.add('in'));
    } else {
      const io = new IntersectionObserver((entries) => entries.forEach((en) => {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      }), { rootMargin: '0px 0px -8% 0px' });
      reveal.forEach((el) => io.observe(el));
    }
  }

  // Tabs (Explore more): click or arrow keys
  $$('[data-tabs]').forEach((box) => {
    const tabs = $$('[role="tab"]', box);
    const show = (t) => {
      tabs.forEach((x) => {
        const on = x === t;
        x.setAttribute('aria-selected', on ? 'true' : 'false');
        x.tabIndex = on ? 0 : -1;
        const p = document.getElementById(x.getAttribute('aria-controls'));
        if (p) p.hidden = !on;
      });
      t.focus();
    };
    tabs.forEach((t, i) => {
      t.addEventListener('click', () => show(t));
      t.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
          e.preventDefault();
          show(tabs[(i + (e.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length]);
        }
      });
    });
  });

  // Listing view toggle (grid / list)
  $$('[data-view]').forEach((b) => b.addEventListener('click', () => {
    const grid = $('.grid-p');
    if (!grid) return;
    const list = b.dataset.view === 'list';
    grid.classList.toggle('is-list', list);
    $$('[data-view]').forEach((x) => x.setAttribute('aria-pressed', x === b ? 'true' : 'false'));
    try { localStorage.setItem('ac-view', list ? 'list' : 'grid'); } catch (e) { /* private mode */ }
  }));
  try {
    if (localStorage.getItem('ac-view') === 'list') { const lb = $('[data-view="list"]'); if (lb) lb.click(); }
  } catch (e) { /* ignore */ }
})();

/* Brand search inside the filter panel: hides brands that don't match what is typed. */
(function () {
  document.querySelectorAll('[data-brand-search]').forEach(function (input) {
    var list = input.parentElement.querySelector('[data-brand-list]');
    if (!list) return;
    input.addEventListener('input', function () {
      var q = input.value.trim().toLowerCase();
      list.querySelectorAll('label').forEach(function (l) {
        l.hidden = q !== '' && l.textContent.toLowerCase().indexOf(q) === -1;
      });
    });
  });
})();

/* Footer: on phones the four link groups start collapsed (they stay open on larger screens and without JS). */
(function () {
  if (!window.matchMedia || !window.matchMedia('(max-width: 600px)').matches) return;
  document.querySelectorAll('.afx-col[open]').forEach(function (d) { d.removeAttribute('open'); });
})();
