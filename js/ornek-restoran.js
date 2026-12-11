// Örnek restoran sitesi: menü sekmeleri + sipariş asistanı.
// Konuşma ve sepet bu sekmede (sessionStorage) tutulur; misafir isterse bilgileri bu cihazda (localStorage) hatırlanır.
(() => {
  const kok = document.querySelector('[data-asistan]');
  if (!kok) return;
  const cfg = JSON.parse(kok.dataset.cfg);
  const TR = cfg.lang === 'tr';
  const t = (tr, en) => (TR ? tr : en);
  const tl = n => n.toLocaleString('tr-TR') + '\u00a0₺';
  const $ = s => kok.querySelector(s);
  const panel = $('[data-as-panel]'), log = $('[data-as-log]'), cip = $('[data-as-cip]'), form = $('[data-as-form]'), inp = form.querySelector('input'), sepetBar = $('[data-as-sepet]');

  // Kahramandaki sipariş düğmesi görünürken yüzen düğmeyi gizle (mobilde üst üste binmesin)
  const kah = document.querySelector('.k-dugmeler');
  if (kah && 'IntersectionObserver' in window) new IntersectionObserver(([e]) => kok.classList.toggle('gizli', e.isIntersecting)).observe(kah);

  // Menü sekmeleri
  document.querySelectorAll('[data-kat]').forEach(b => b.addEventListener('click', () => {
    document.querySelectorAll('[data-kat]').forEach(x => x.setAttribute('aria-selected', x === b ? 'true' : 'false'));
    document.querySelectorAll('[data-liste]').forEach(l => (l.hidden = l.dataset.liste !== b.dataset.kat));
  }));

  // Depolama (bazı tarayıcılarda kapalı olabilir)
  const ss = { get(k) { try { return JSON.parse(sessionStorage.getItem(k)); } catch { return null; } }, set(k, v) { try { sessionStorage.setItem(k, JSON.stringify(v)); } catch {} } };
  const ls = { get(k) { try { return JSON.parse(localStorage.getItem(k)); } catch { return null; } }, set(k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch {} }, del(k) { try { localStorage.removeItem(k); } catch {} } };
  const KEY = 'pupa-demo', KAYIT = 'pupa-misafir';
  let S = ss.get(KEY) || { mesajlar: [], sepet: [], musteri: {}, bitti: false };
  const kayitli = ls.get(KAYIT);
  if (kayitli && !S.musteri.ad) S.musteri = { ...kayitli };
  let hatirla = !!kayitli, bekliyor = false;
  const kaydet = () => ss.set(KEY, S);

  const sepetToplam = () => S.sepet.reduce((a, x) => a + (cfg.menu[x.id]?.fiyat || 0) * x.adet, 0);
  const sepetAdet = () => S.sepet.reduce((a, x) => a + x.adet, 0);
  function sepetGuncelle() {
    const n = sepetAdet();
    sepetBar.hidden = !n;
    sepetBar.innerHTML = n ? `<span>${t('Sepet', 'Order')}: ${n} ${t('ürün', n > 1 ? 'items' : 'item')}</span><b>${tl(sepetToplam())}</b>` : '';
  }

  function balon(r, txt) {
    const d = document.createElement('div');
    d.className = 'bal ' + r; d.textContent = txt;
    log.appendChild(d); log.scrollTop = log.scrollHeight; return d;
  }
  function sepetKarti(baslik, onay) {
    const d = document.createElement('div'); d.className = 'kart';
    const li = S.sepet.map(x => `<li><span>${x.adet} × ${esc(cfg.menu[x.id]?.ad || x.id)}${x.not ? `<small>${esc(x.not)}</small>` : ''}</span><span>${tl((cfg.menu[x.id]?.fiyat || 0) * x.adet)}</span></li>`).join('');
    d.innerHTML = `<h4>${baslik}</h4><ul>${li}</ul><div class="top"><ul><li><span>${t('Toplam', 'Total')}</span><span>${tl(sepetToplam())}</span></li></ul></div>`;
    if (onay) {
      const l = document.createElement('label'); l.className = 'hatirla';
      l.innerHTML = `<input type="checkbox"${hatirla ? ' checked' : ''}> <span>${t('Bilgilerimi bu cihazda hatırla (bir dahaki siparişte tekrar sormasın)', 'Remember my details on this device (so I am not asked again next time)')}</span>`;
      l.querySelector('input').addEventListener('change', e => { hatirla = e.target.checked; if (!hatirla) ls.del(KAYIT); });
      d.appendChild(l);
    }
    log.appendChild(d); log.scrollTop = log.scrollHeight;
  }
  function tamamKarti(no) {
    const d = document.createElement('div'); d.className = 'kart tamam';
    const m = S.musteri;
    d.innerHTML = `<h4>${t('Sipariş alındı', 'Order received')} · ${esc(no)}</h4><ul>${S.sepet.map(x => `<li><span>${x.adet} × ${esc(cfg.menu[x.id]?.ad || x.id)}</span></li>`).join('')}</ul>`
      + `<div class="top"><ul><li><span>${t('Toplam', 'Total')}</span><span>${tl(sepetToplam())}</span></li></ul></div>`
      + `<p>${esc(m.ad || '')}${m.adres ? ' · ' + esc(m.adres) : ''}</p>`
      + `<p><b>${t('Örnek site:', 'Sample site:')}</b> ${t('gerçek sitede bu sipariş restoranın WhatsApp hattına ve mutfak ekranına düşer.', 'on a real site this order goes straight to the restaurant’s WhatsApp line and kitchen screen.')}</p>`;
    log.appendChild(d); log.scrollTop = log.scrollHeight;
  }
  function esc(s) { return String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c])); }

  const ilkCipler = () => [t('Sipariş vermek istiyorum', 'I’d like to order'), t('Kampanyalar', 'Offers'), t('Teslimat süresi', 'Delivery time'), t('Günün balığı ne?', 'Today’s fish?')];
  function cipler(list) {
    cip.innerHTML = '';
    (list || []).forEach(s => { const b = document.createElement('button'); b.type = 'button'; b.textContent = s; b.onclick = () => gonder(s); cip.appendChild(b); });
  }

  function selam() {
    const m = S.musteri;
    return m.ad && kayitli
      ? t(`Tekrar hoş geldiniz ${m.ad.split(' ')[0]}! Siparişinizi yine ${m.adres ? 'kayıtlı adresinize' : 'sizin adınıza'} mı hazırlayalım? Ne istersiniz?`, `Welcome back, ${m.ad.split(' ')[0]}! Shall we prepare your order for ${m.adres ? 'your saved address' : 'you'} again? What would you like?`)
      : t('Merhaba! Ben Pupa’nın sipariş asistanıyım. Menüden seçmenize yardım edebilir, siparişinizi hemen alabilirim. Ne arzu edersiniz?', 'Hello! I’m Pupa’s order assistant. I can help you pick from the menu and take your order right away. What would you like?');
  }

  function ciz() {
    log.innerHTML = '';
    if (!S.mesajlar.length) S.mesajlar.push({ r: 'a', t: selam() });
    S.mesajlar.forEach(m => balon(m.r, m.t));
    if (S.bitti) cipler([t('Yeni sipariş', 'New order')]); else cipler(S.cip && S.cip.length ? S.cip : (S.mesajlar.length < 2 ? ilkCipler() : []));
    sepetGuncelle();
  }

  function ac() { kok.classList.add('acik'); panel.hidden = false; $('[data-as-ac]').setAttribute('aria-expanded', 'true'); ciz(); setTimeout(() => inp.focus({ preventScroll: true }), 50); }
  function kapat() { kok.classList.remove('acik'); panel.hidden = true; $('[data-as-ac]').setAttribute('aria-expanded', 'false'); }
  $('[data-as-ac]').addEventListener('click', ac);
  $('[data-as-kapat]').addEventListener('click', kapat);
  document.querySelectorAll('[data-siparis]').forEach(b => b.addEventListener('click', ac));
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && !panel.hidden) kapat(); });

  // Menüden "Sepete ekle"
  document.querySelectorAll('[data-ekle]').forEach(b => b.addEventListener('click', () => {
    const id = b.dataset.ekle;
    if (S.bitti) yeni(false);
    if (!S.mesajlar.length) S.mesajlar.push({ r: 'a', t: selam() });
    const v = S.sepet.find(x => x.id === id);
    if (v) v.adet++; else S.sepet.push({ id, adet: 1, not: '' });
    S.mesajlar.push({ r: 'a', t: t(`${cfg.menu[id].ad} sepetinize eklendi. Yanına bir meze ya da içecek ister misiniz?`, `${cfg.menu[id].ad} added to your order. Would you like a meze or a drink with it?`) });
    S.cip = [t('Siparişi tamamla', 'Complete my order'), t('Meze önerir misin?', 'Suggest a meze'), t('İçecek ekle', 'Add a drink')];
    kaydet(); ac();
  }));

  function yeni(selamla = true) {
    S = { mesajlar: [], sepet: [], musteri: ls.get(KAYIT) || {}, bitti: false };
    kaydet(); if (selamla) ciz();
  }

  async function gonder(txt) {
    txt = txt.trim();
    if (!txt || bekliyor) return;
    if (S.bitti) { yeni(); if (txt === t('Yeni sipariş', 'New order')) return; }
    S.mesajlar.push({ r: 'u', t: txt }); balon('u', txt); cipler([]); inp.value = ''; kaydet();
    if (!cfg.chat) { const m = t('Asistan şu an kapalı. Bu bir örnek sitedir.', 'The assistant is offline right now. This is a sample site.'); S.mesajlar.push({ r: 'a', t: m }); balon('a', m); kaydet(); return; }
    bekliyor = true;
    const y = balon('a yaziyor', ''); y.innerHTML = '<span></span><span></span><span></span>';
    try {
      const r = await fetch('/api/ornek-sohbet', { method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ demo: 'restoran', lang: cfg.lang, mesajlar: S.mesajlar, sepet: S.sepet, musteri: S.musteri, kayitli: !!ls.get(KAYIT) }) });
      const d = await r.json();
      y.remove();
      if (!d.cevap) throw 0;
      if (Array.isArray(d.sepet)) S.sepet = d.sepet.map(x => ({ id: x.id, adet: x.adet, not: x.not || '' }));
      if (d.musteri) S.musteri = { ...S.musteri, ...d.musteri };
      S.mesajlar.push({ r: 'a', t: d.cevap }); balon('a', d.cevap);
      S.cip = d.secenekler || [];
      if (d.durum === 'onay' && S.sepet.length) sepetKarti(t('Sipariş özeti', 'Order summary'), true);
      if (d.durum === 'tamam') {
        tamamKarti(d.siparisNo || '');
        if (hatirla && S.musteri.ad) ls.set(KAYIT, { ad: S.musteri.ad, telefon: S.musteri.telefon || '', adres: S.musteri.adres || '' });
        S.bitti = true; S.cip = [t('Yeni sipariş', 'New order')];
      }
      cipler(S.cip);
    } catch {
      y.remove();
      const m = t('Bağlantıda bir sorun oldu, lütfen tekrar yazın.', 'Something went wrong with the connection, please try again.');
      balon('a', m);
    }
    bekliyor = false; kaydet(); sepetGuncelle();
  }
  form.addEventListener('submit', e => { e.preventDefault(); gonder(inp.value); });
})();
