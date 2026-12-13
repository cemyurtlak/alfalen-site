// Mobil menü ve kaydırınca üst çizgi
(() => {
  const btn = document.querySelector('[data-menu]');
  const nav = document.getElementById('menu');
  if (btn && nav) {
    const set = on => { btn.setAttribute('aria-expanded', on ? 'true' : 'false'); nav.classList.toggle('acik', on); document.documentElement.classList.toggle('menu-acik', on); };
    btn.addEventListener('click', () => set(btn.getAttribute('aria-expanded') !== 'true'));
    nav.addEventListener('click', e => { if (e.target.closest('a')) set(false); });
    // Menü açıkken menü ve düğme dışında bir yere dokunulursa kapanır
    document.addEventListener('click', e => { if (btn.getAttribute('aria-expanded') === 'true' && !nav.contains(e.target) && !btn.contains(e.target)) set(false); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') set(false); });
    window.addEventListener('resize', () => { if (window.innerWidth > 1240) set(false); });
  }
  const top = document.querySelector('[data-top]');
  if (top) { const f = () => top.classList.toggle('kaydi', window.scrollY > 8); f(); window.addEventListener('scroll', f, { passive: true }); }
})();

// Yazılım talebi: seçilen ihtiyaçlar iletişim formuna hazır yazılır
(() => {
  const kutu = document.querySelector('[data-talep-kutu]');
  if (!kutu) return;
  const git = kutu.querySelector('[data-talep-git]');
  const taban = git.getAttribute('href').split('?')[0]; // dil önekini korur (/en/iletisim)
  const guncelle = () => {
    const secili = [...kutu.querySelectorAll('.chip[aria-pressed=true]')].map(c => c.dataset.talep);
    git.href = taban + '?konu=yazilim' + (secili.length ? '&ihtiyac=' + encodeURIComponent(secili.join(', ')) : '');
    git.textContent = secili.length ? git.dataset.dolu : git.dataset.bos; // metinler sayfanın dilinde gelir
  };
  kutu.querySelectorAll('.chip').forEach(c => c.addEventListener('click', () => {
    c.setAttribute('aria-pressed', c.getAttribute('aria-pressed') === 'true' ? 'false' : 'true');
    guncelle();
  }));
})();

// Dil seçici: dışarı dokununca ya da Esc ile kapanır
(() => {
  const d = document.querySelector('[data-dil]');
  if (!d) return;
  document.addEventListener('click', e => { if (d.open && !d.contains(e.target)) d.open = false; });
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && d.open) { d.open = false; d.querySelector('summary').focus(); } });
})();

/* Ana sayfa sahnesi: örnek site videoları (sayfa açıldıktan sonra yüklenir; hareket azaltmada ve veri tasarrufunda sabit kare) */
(() => {
  const s = document.querySelector('[data-sahne]');
  if (!s) return;
  const az = matchMedia('(prefers-reduced-motion: reduce)').matches, tasarruf = navigator.connection && navigator.connection.saveData;
  if (az || tasarruf) return;
  const vt = s.querySelector('.sahne-v-t'), vf = s.querySelector('.sahne-v-f'), adres = s.querySelector('[data-sahne-adres]'), bil = s.querySelector('[data-sahne-bildirim]');
  let sinir = []; try { sinir = JSON.parse(s.dataset.sinir); } catch (e) {}
  const yukle = () => {
    vt.src = (innerWidth < 700 && vt.dataset.srcKucuk) ? vt.dataset.srcKucuk : vt.dataset.src;
    vf.src = vf.dataset.src;
    s.setAttribute('data-oynuyor', '');
    [vt, vf].forEach(v => { v.preload = 'auto'; const p = v.play(); if (p) p.catch(() => {}); });
  };
  vt.addEventListener('timeupdate', () => {
    let u = sinir.length ? sinir[0][1] : '';
    for (const [t, x] of sinir) if (vt.currentTime >= t) u = x;
    if (adres && u && adres.textContent !== u) adres.textContent = u;
  });
  vf.addEventListener('timeupdate', () => { if (bil) bil.classList.toggle('gorunur', vf.currentTime >= 15.1 && vf.currentTime < 19.3); });
  // Ekranda değilken durdur, görününce oynat
  if ('IntersectionObserver' in window) new IntersectionObserver(es => es.forEach(e => {
    if (!s.hasAttribute('data-oynuyor')) return;
    [vt, vf].forEach(v => e.isIntersecting ? v.play().catch(() => {}) : v.pause());
  })).observe(s);
  if (document.readyState === 'complete') setTimeout(yukle, 300); else addEventListener('load', () => setTimeout(yukle, 300));
})();
