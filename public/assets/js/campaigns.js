/* AutoCom campaign adverts: Christmas magazine slideshow (fast crossfade, pause on hover/focus, swipe, keys). */
(function () {
  'use strict';
  document.querySelectorAll('[data-xm]').forEach(function (root) {
    var slides = Array.prototype.slice.call(root.querySelectorAll('.xm-slide'));
    var dots = Array.prototype.slice.call(root.querySelectorAll('.xm-dots button'));
    var now = root.querySelector('[data-xm-now]');
    if (slides.length < 2) return;
    var delay = parseInt(root.getAttribute('data-interval') || '3500', 10);
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var i = 0, timer = null, hover = false, focus = false, hidden = false;
    root.style.setProperty('--xm-delay', delay + 'ms');

    function show(n) {
      i = (n + slides.length) % slides.length;
      slides.forEach(function (s, k) {
        var on = k === i;
        s.classList.toggle('is-on', on);
        s.setAttribute('aria-hidden', String(!on));
        if (on) s.removeAttribute('inert'); else s.setAttribute('inert', '');
      });
      dots.forEach(function (d, k) {
        d.setAttribute('aria-current', String(k === i));
        d.classList.toggle('is-done', k < i);
      });
      if (now) now.textContent = (i < 9 ? '0' : '') + (i + 1);
      restartBar();
    }
    function restartBar() {
      var d = dots[i];
      if (!d) return;
      d.classList.remove('run');
      void d.offsetWidth;
      if (!reduce) d.classList.add('run');
    }
    function stop() { clearTimeout(timer); timer = null; }
    function play() {
      stop();
      var paused = hover || focus || hidden || reduce;
      root.classList.toggle('is-paused', paused);
      if (!paused) { restartBar(); timer = setTimeout(function () { show(i + 1); play(); }, delay); }
    }
    function go(n) { show(n); play(); }

    root.querySelector('.xm-prev').addEventListener('click', function () { go(i - 1); });
    root.querySelector('.xm-next').addEventListener('click', function () { go(i + 1); });
    dots.forEach(function (d, k) { d.addEventListener('click', function () { go(k); }); });

    root.addEventListener('mouseenter', function () { hover = true; play(); });
    root.addEventListener('mouseleave', function () { hover = false; play(); });
    root.addEventListener('focusin', function () { focus = true; play(); });
    root.addEventListener('focusout', function (e) { if (!root.contains(e.relatedTarget)) { focus = false; play(); } });
    root.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') { e.preventDefault(); go(i + 1); }
      if (e.key === 'ArrowLeft') { e.preventDefault(); go(i - 1); }
    });
    document.addEventListener('visibilitychange', function () { hidden = document.hidden; play(); });

    // Swipe: horizontal drags change slide; vertical scrolling is left alone.
    var x0 = null, y0 = null;
    root.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; y0 = e.touches[0].clientY; hover = true; play(); }, { passive: true });
    root.addEventListener('touchend', function (e) {
      if (x0 !== null) {
        var dx = e.changedTouches[0].clientX - x0, dy = e.changedTouches[0].clientY - y0;
        if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) show(i + (dx < 0 ? 1 : -1));
      }
      x0 = y0 = null; hover = false; play();
    }, { passive: true });

    // Only run while the advert is on screen.
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (en) { hidden = !en[0].isIntersecting || document.hidden; play(); }, { threshold: 0.25 }).observe(root);
    }
    show(0);
    play();
  });
})();

/* Compare & Choose: pick, replace or remove two laptops; Compare Now opens the full spec table. */
(function () {
  'use strict';
  document.querySelectorAll('[data-cmp]').forEach(function (root) {
    var dataEl = root.querySelector('[data-cmp-json]');
    if (!dataEl) return;
    var data;
    try { data = JSON.parse(dataEl.textContent); } catch (e) { return; }
    var items = data.items || [];
    var slots = {};
    root.querySelectorAll('[data-cmp-slot]').forEach(function (el) { slots[el.getAttribute('data-cmp-slot')] = el; });
    var go = root.querySelector('[data-cmp-go]');
    var table = root.querySelector('.cmp-table');
    var tbody = table.querySelector('tbody');

    function sel(side) { var v = slots[side].querySelector('[data-cmp-select]').value; return v === '' ? null : items[+v] || null; }

    function paint(side) {
      var el = slots[side], it = sel(side);
      var body = el.querySelector('.cmp-body'), empty = el.querySelector('.cmp-empty'), x = el.querySelector('[data-cmp-remove]');
      body.hidden = !it; empty.hidden = !!it; x.hidden = !it;
      el.classList.toggle('is-empty', !it);
      if (!it) return;
      var href = '/product/' + it.slug;
      el.querySelectorAll('.cmp-img, .cmp-name a').forEach(function (a) { a.setAttribute('href', href); });
      var img = el.querySelector('.cmp-img img');
      img.src = it.img;
      el.querySelector('.cmp-name a').textContent = it.name;
      el.querySelector('.cmp-price').textContent = it.price;
      el.querySelectorAll('.cmp-specs li').forEach(function (li) {
        var v = it.key[li.getAttribute('data-k')];
        li.classList.toggle('is-missing', !v);
        li.querySelector('.cmp-v').textContent = v || 'Not listed';
      });
      el.classList.remove('is-swap'); void el.offsetWidth; el.classList.add('is-swap');
    }

    // A laptop can only be on one side at a time.
    function lock() {
      ['a', 'b'].forEach(function (side) {
        var other = slots[side === 'a' ? 'b' : 'a'].querySelector('[data-cmp-select]').value;
        slots[side].querySelectorAll('option').forEach(function (o) { o.disabled = o.value !== '' && o.value === other; });
      });
      var ready = !!(sel('a') && sel('b'));
      go.disabled = !ready;
      if (!ready) close();
      else if (!table.hidden) fill();
    }

    function fill() {
      var a = sel('a'), b = sel('b');
      root.querySelector('[data-cmp-th="a"]').textContent = a.name;
      root.querySelector('[data-cmp-th="b"]').textContent = b.name;
      // Same meaning, different wording (a MacBook lists "Chip", others "Processor"): one row each.
      var alias = { chip: 'Processor', cpu: 'Processor', processor: 'Processor', ram: 'Memory', memory: 'Memory', ssd: 'Storage', storage: 'Storage', screen: 'Display', display: 'Display', os: 'Operating system', 'operating system': 'Operating system' };
      var canon = function (k) { return alias[k.toLowerCase()] || k; };
      var keys = [], seen = {};
      [a, b].forEach(function (it) { it.all.forEach(function (r) { var k = canon(r[0]); if (!seen[k.toLowerCase()]) { seen[k.toLowerCase()] = 1; keys.push(k); } }); });
      var find = function (it, k) { for (var i = 0; i < it.all.length; i++) if (canon(it.all[i][0]).toLowerCase() === k.toLowerCase()) return it.all[i][1]; return null; };
      tbody.textContent = '';
      var addRow = function (label, va, vb, cls) {
        var tr = document.createElement('tr');
        if (cls) tr.className = cls;
        var th = document.createElement('th'); th.scope = 'row'; th.textContent = label; tr.appendChild(th);
        [va, vb].forEach(function (v) { var td = document.createElement('td'); if (v instanceof Node) td.appendChild(v); else { td.textContent = v || 'Not listed'; if (!v) td.className = 'is-missing'; } tr.appendChild(td); });
        tbody.appendChild(tr);
      };
      addRow('Price', a.price, b.price, 'is-price');
      keys.forEach(function (k) { addRow(k, find(a, k), find(b, k)); });
      var link = function (it) { var l = document.createElement('a'); l.href = '/product/' + it.slug; l.className = 'cmp-view'; l.textContent = 'View product'; return l; };
      addRow('', link(a), link(b), 'is-links');
    }
    function close() { table.hidden = true; go.setAttribute('aria-expanded', 'false'); go.firstChild.nodeValue = 'Compare Now '; }

    ['a', 'b'].forEach(function (side) {
      var s = slots[side];
      s.querySelector('[data-cmp-select]').addEventListener('change', function () { paint(side); lock(); });
      s.querySelector('[data-cmp-remove]').addEventListener('click', function () {
        var select = s.querySelector('[data-cmp-select]');
        select.value = '';
        paint(side); lock();
        select.focus();
      });
    });
    go.addEventListener('click', function () {
      if (go.disabled) return;
      if (table.hidden) {
        fill();
        table.hidden = false;
        go.setAttribute('aria-expanded', 'true');
        go.firstChild.nodeValue = 'Hide comparison ';
        table.scrollIntoView({ block: 'nearest', behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
      } else {
        close();
      }
    });
    lock();
  });
})();
