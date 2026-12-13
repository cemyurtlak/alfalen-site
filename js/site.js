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
