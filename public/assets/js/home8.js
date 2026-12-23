/* Homepage v12: Highway Towers crossfade and the Cameras & Drones film strip.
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
})();
