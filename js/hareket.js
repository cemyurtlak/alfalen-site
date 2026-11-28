// Alfalen – sayfa hareketleri: kaydırınca beliren bölümler, fareyi izleyen kartlar, hafif 3D eğilme, ana sahnede parallax.
// "Hareketi azalt" ayarı açık olan ziyaretçilerde hiçbir şey gizlenmez ve oynatılmaz.
(() => {
  const az = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const ince = matchMedia('(hover: hover) and (pointer: fine)').matches;

  /* 1) Kaydırınca belirme */
  if (!az && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver(es => es.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('gor'); io.unobserve(e.target); }
    }), { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });

    // [seçici, kardeşler arası gecikme (ms)]
    const gruplar = [
      ['.blok-bas', 0], ['.sayfa-bas .wrap > *', 90], ['.cta-metin > *', 90], ['.cta-alfa', 0],
      ['.bento > .bt', 90], ['.vitrinler > .vitrin', 0], ['.zaman > li', 140], ['.sss-kap > *', 120], ['.sss details', 50],
      ['.hz-liste > .hz-detay', 70], ['.talep-sol > *', 90], ['.talep-sag > *', 90], ['.chips .chip', 35],
      ['.iletisim-yan > *', 80], ['.iletisim-form', 0], ['.metin > *', 0], ['.kurucu-kart', 0], ['.danis-bant', 0], ['.paketler > .paket', 110], ['.ek-liste > li', 60], ['.fiyat-not', 0], ['.kurucu-metin > *', 80],
    ];
    const isaretli = new Set();
    for (const [sec, ara] of gruplar) {
      const sira = new Map();
      document.querySelectorAll(sec).forEach(el => {
        if (isaretli.has(el) || el.closest('.hero')) return;
        isaretli.add(el);
        const i = sira.get(el.parentElement) || 0; sira.set(el.parentElement, i + 1);
        el.classList.add('rv');
        if (ara) el.style.setProperty('--rv-d', Math.min(i * ara, 700) + 'ms');
        io.observe(el);
      });
    }
    // Süreç çizgisi soldan sağa çizilir
    document.querySelectorAll('.zaman').forEach(z => { z.classList.add('ciz'); io.observe(z); });
  }

  if (az || !ince) return;

  /* 2) Kartlar: fareyi izleyen ışık + hafif eğilme */
  const egil = (el, hedef, gx, gy) => {
    el.addEventListener('pointermove', e => {
      const r = el.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
      hedef.style.setProperty('--mx', (x * 100).toFixed(1) + '%');
      hedef.style.setProperty('--my', (y * 100).toFixed(1) + '%');
      hedef.style.setProperty('--rx', ((0.5 - y) * gx).toFixed(2) + 'deg');
      hedef.style.setProperty('--ry', ((x - 0.5) * gy).toFixed(2) + 'deg');
    });
    el.addEventListener('pointerleave', () => { hedef.style.removeProperty('--rx'); hedef.style.removeProperty('--ry'); });
  };
  document.querySelectorAll('.bt').forEach(k => egil(k, k, 5, 7));
  document.querySelectorAll('.kurucu-kart').forEach(k => egil(k, k, 6, 8));
  document.querySelectorAll('.hz-detay, .kanal').forEach(k => egil(k, k, 0, 0));
  document.querySelectorAll('.vitrin-gorsel').forEach(v => { const t = v.querySelector('.tarayici'); if (t) egil(v, t, 4, 6); });

  /* 3) Ana sahnede parallax: tarayıcı ve telefon fareye zıt yönde kayar */
  const hero = document.querySelector('.hero'), sahne = document.querySelector('.sahne');
  if (hero && sahne) {
    let raf = 0, px = 0, py = 0;
    hero.addEventListener('pointermove', e => {
      const r = hero.getBoundingClientRect();
      px = (e.clientX - r.left) / r.width - 0.5; py = (e.clientY - r.top) / r.height - 0.5;
      if (!raf) raf = requestAnimationFrame(() => { raf = 0; sahne.style.setProperty('--px', px.toFixed(3)); sahne.style.setProperty('--py', py.toFixed(3)); });
    });
    hero.addEventListener('pointerleave', () => { sahne.style.setProperty('--px', 0); sahne.style.setProperty('--py', 0); });
  }
})();
