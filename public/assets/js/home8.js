/* Homepage v12: Cameras & Drones film strip, Highway Towers video (and the photo crossfade if [data-fade] is used).
   Both pause on hover/focus and when the tab is hidden; neither auto-advances under prefers-reduced-motion. */
(() => {
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');

  function rotator(root, items, dots, delay, onShow) {
    if (items.length < 2) return;
    let i = 0;
    let timer = null;
    const show = (n) => {
      i = (n + items.length) % items.length;
      items.forEach((el, k) => {
        el.classList.toggle('is-on', k === i);
        if (k === i) el.removeAttribute('aria-hidden'); else el.setAttribute('aria-hidden', 'true');
        if (el.tagName === 'A') { if (k === i) el.removeAttribute('tabindex'); else el.setAttribute('tabindex', '-1'); }
      });
      dots.forEach((d, k) => { if (k === i) d.setAttribute('aria-current', 'true'); else d.removeAttribute('aria-current'); });
      if (onShow) onShow(i);
    };
    const stop = () => { clearInterval(timer); timer = null; };
    const play = () => {
      stop();
      if (reduce.matches || document.hidden) return;
      timer = setInterval(() => show(i + 1), delay);
    };
    dots.forEach((d, k) => d.addEventListener('click', () => { show(k); play(); }));
    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', play);
    root.addEventListener('focusin', stop);
    root.addEventListener('focusout', (e) => { if (!root.contains(e.relatedTarget)) play(); });
    document.addEventListener('visibilitychange', () => (document.hidden ? stop() : play()));
    if (reduce.addEventListener) reduce.addEventListener('change', play);
    // Start only once the section is near the viewport, so the first photo is seen first.
    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver((es) => es.forEach((e) => (e.isIntersecting ? play() : stop())), { rootMargin: '100px' });
      io.observe(root);
    } else {
      play();
    }
  }

  document.querySelectorAll('[data-fade]').forEach((root) => {
    const imgs = [...root.querySelectorAll('.sk-photo')];
    // Load every photo before it is needed, so a fade never shows an empty frame.
    imgs.forEach((im) => { im.loading = 'eager'; });
    rotator(root, imgs, [...root.querySelectorAll('.sk-dots button')], parseInt(root.dataset.fade, 10) || 3500);
  });

  document.querySelectorAll('[data-film]').forEach((root) => {
    rotator(root, [...root.querySelectorAll('.cms-frame')], [...root.querySelectorAll('.cms-thumbs button')], parseInt(root.dataset.film, 10) || 4000);
  });

  // Highway Towers video: fetched only when the band nears the screen, muted and looping, paused off-screen and in hidden
  // tabs. Under prefers-reduced-motion it stays on its poster frame.
  document.querySelectorAll('video[data-lazy-video]').forEach((v) => {
    v.muted = true;
    let loaded = false;
    const load = () => {
      if (loaded) return;
      loaded = true;
      v.querySelectorAll('source[data-src]').forEach((s) => { s.src = s.dataset.src; });
      v.load();
    };
    const play = () => {
      if (reduce.matches || document.hidden) return;
      const p = v.play();
      if (p && p.catch) p.catch(() => {}); // autoplay refused: the poster frame stays in place
    };
    const calm = () => { if (reduce.matches) { v.pause(); v.removeAttribute('autoplay'); } };
    calm();
    if (reduce.addEventListener) reduce.addEventListener('change', () => { calm(); if (!reduce.matches) play(); });
    document.addEventListener('visibilitychange', () => (document.hidden ? v.pause() : play()));
    if ('IntersectionObserver' in window) {
      new IntersectionObserver((es) => es.forEach((e) => {
        if (e.isIntersecting) { load(); play(); } else if (loaded) { v.pause(); }
      }), { rootMargin: '300px' }).observe(v);
    } else {
      load(); play();
    }
  });
})();
