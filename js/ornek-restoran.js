// Örnek restoran sitesi: hareketler, menü sekmeleri ve asistan (masadan sipariş + rezervasyon).
// Konuşma ve sepet bu sekmede (sessionStorage) tutulur; misafir isterse adı/telefonu bu cihazda (localStorage) hatırlanır.
(() => {
  const azHareket = matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Kaydırınca beliren bölümler
  const gor = document.querySelectorAll('.gor');
  if ('IntersectionObserver' in window && !azHareket) {
    document.documentElement.classList.add('hareket');
    const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('gorundu'); io.unobserve(e.target); } }), { rootMargin: '0px 0px -8% 0px' });
    gor.forEach(g => io.observe(g));
  }

  // Menü sekmeleri (liste satırları sırayla gelir)
  document.querySelectorAll('[data-kat]').forEach(b => b.addEventListener('click', () => {
    document.querySelectorAll('[data-kat]').forEach(x => x.setAttribute('aria-selected', x === b ? 'true' : 'false'));
    document.querySelectorAll('[data-liste]').forEach(l => {
      const ac = l.dataset.liste === b.dataset.kat;
      l.hidden = !ac;
      if (ac) { l.classList.remove('gel'); void l.offsetWidth; l.classList.add('gel'); }
    });
  }));

  const kok = document.querySelector('[data-asistan]');
  if (!kok) return;
  const cfg = JSON.parse(kok.dataset.cfg);
  const TR = cfg.lang === 'tr';
  const t = (tr, en) => (TR ? tr : en);
  const tl = n => n.toLocaleString('tr-TR') + ' ₺';
  const $ = s => kok.querySelector(s);
  const panel = $('[data-as-panel]'), log = $('[data-as-log]'), cip = $('[data-as-cip]'), form = $('[data-as-form]'), inp = form.querySelector('input'), sepetBar = $('[data-as-sepet]'), rozet = $('[data-as-rozet]');
  const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  // Depolama (bazı tarayıcılarda kapalı olabilir)
  const ss = { get(k) { try { return JSON.parse(sessionStorage.getItem(k)); } catch { return null; } }, set(k, v) { try { sessionStorage.setItem(k, JSON.stringify(v)); } catch {} } };
  const ls = { get(k) { try { return JSON.parse(localStorage.getItem(k)); } catch { return null; } }, set(k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch {} }, del(k) { try { localStorage.removeItem(k); } catch {} } };
  const KEY = 'pupa-demo-2', KAYIT = 'pupa-misafir';
  const yeniDurum = () => ({ mesajlar: [], sepet: [], musteri: { ...(ls.get(KAYIT) || {}) }, bitti: false, cip: [] });
  let S = ss.get(KEY) || yeniDurum();
  let hatirla = !!ls.get(KAYIT), bekliyor = false;

  // Masadaki QR kod siteyi ?masa=N ile açar
  const qm = parseInt(new URLSearchParams(location.search).get('masa'), 10);
  if (qm >= 1 && qm <= cfg.masaSayisi) S.musteri.masa = String(qm);
  const kaydet = () => ss.set(KEY, S);

  // Kahramandaki düğme görünürken yüzen düğmeyi gizle (mobilde üst üste binmesin)
  const kah = document.querySelector('.k-dugmeler');
  if (kah && 'IntersectionObserver' in window) new IntersectionObserver(([e]) => kok.classList.toggle('gizli', e.isIntersecting)).observe(kah);

  const sepetToplam = () => S.sepet.reduce((a, x) => a + (cfg.menu[x.id]?.fiyat || 0) * x.adet, 0);
  const sepetAdet = () => S.sepet.reduce((a, x) => a + x.adet, 0);
  function ustBilgi() {
    const n = sepetAdet();
    sepetBar.hidden = !n;
    sepetBar.innerHTML = n ? `<span>${t('Sipariş', 'Order')}: ${n} ${t('ürün', n > 1 ? 'items' : 'item')}</span><b>${tl(sepetToplam())}</b>` : '';
    rozet.hidden = !n; rozet.textContent = n;
    const m = $('[data-as-masa]');
    m.hidden = !S.musteri.masa; m.textContent = S.musteri.masa ? ' · ' + t('Masa ', 'Table ') + S.musteri.masa : '';
  }

  function balon(r, txt) {
    const d = document.createElement('div');
    d.className = 'bal ' + r; d.textContent = txt;
    log.appendChild(d); log.scrollTop = log.scrollHeight; return d;
  }
  const kalemler = () => S.sepet.map(x => `<li><span>${x.adet} × ${esc(cfg.menu[x.id]?.ad || x.id)}${x.not ? `<small>${esc(x.not)}</small>` : ''}</span><span>${tl((cfg.menu[x.id]?.fiyat || 0) * x.adet)}</span></li>`).join('');
  const toplamSatir = () => `<div class="top"><span>${t('Toplam', 'Total')}</span><span>${tl(sepetToplam())}</span></div>`;
  function rezSatir() {
    const m = S.musteri;
    return `<ul><li><span>${t('Tarih', 'Date')}</span><span>${esc(m.tarih || '–')}</span></li><li><span>${t('Saat', 'Time')}</span><span>${esc(m.saat || '–')}</span></li><li><span>${t('Kişi', 'Guests')}</span><span>${esc(m.kisi || '–')}</span></li><li><span>${t('Ad', 'Name')}</span><span>${esc(m.ad || '–')}</span></li></ul>${m.not ? `<p>${esc(m.not)}</p>` : ''}`;
  }
  function kart(html, cls) {
    const d = document.createElement('div'); d.className = 'kart ' + (cls || ''); d.innerHTML = html;
    log.appendChild(d); log.scrollTop = log.scrollHeight; return d;
  }
  function onayKarti(tur) {
    if (tur === 'rezervasyon') {
      const d = kart(`<h4>${t('Rezervasyon özeti', 'Reservation summary')}</h4>${rezSatir()}${S.sepet.length ? `<h4>${t('Ön sipariş', 'Pre-order')}</h4><ul>${kalemler()}</ul>${toplamSatir()}` : ''}`);
      const l = document.createElement('label'); l.className = 'hatirla';
      l.innerHTML = `<input type="checkbox"${hatirla ? ' checked' : ''}> <span>${t('Adımı ve telefonumu bu cihazda hatırla', 'Remember my name and phone on this device')}</span>`;
      l.querySelector('input').addEventListener('change', e => { hatirla = e.target.checked; if (!hatirla) ls.del(KAYIT); });
      d.appendChild(l);
    } else if (S.sepet.length) {
      kart(`<h4>${t('Sipariş özeti', 'Order summary')}${S.musteri.masa ? ' · ' + t('Masa ', 'Table ') + esc(S.musteri.masa) : ''}</h4><ul>${kalemler()}</ul>${toplamSatir()}`);
    }
  }
  function tamamKarti(tur, no) {
    const govde = tur === 'rezervasyon'
      ? `<h4>${t('Rezervasyon alındı', 'Table booked')} · ${esc(no)}</h4>${rezSatir()}<p><b>${t('Örnek site:', 'Sample site:')}</b> ${t('gerçek sitede rezervasyon restoranın WhatsApp hattına düşer.', 'on a real site the booking goes to the restaurant’s WhatsApp line.')}</p>`
      : `<h4>${t('Sipariş mutfağa iletildi', 'Order sent to the kitchen')} · ${esc(no)}</h4><ul>${kalemler()}</ul>${toplamSatir()}<p>${t('Masa ', 'Table ')}${esc(S.musteri.masa || '')} · ${t('Ödeme masada', 'Pay at the table')}</p><p><b>${t('Örnek site:', 'Sample site:')}</b> ${t('gerçek sitede sipariş mutfak ekranına düşer.', 'on a real site the order appears on the kitchen screen.')}</p>`;
    kart(govde, 'tamam');
  }

  const ilkCipler = () => S.musteri.masa
    ? [t('Menüyü göster', 'Show the menu'), t('Günün balığı ne?', 'Today’s fish?'), t('Kampanyalar', 'Offers'), t('Hesabı istiyorum', 'Bill, please')]
    : [t('Masa ayırtmak istiyorum', 'Book a table'), t('Menüyü göster', 'Show the menu'), t('Kampanyalar', 'Offers'), t('Paket servis var mı?', 'Do you deliver?')];
  function cipler(list) {
    cip.innerHTML = '';
    (list || []).forEach(s => { const b = document.createElement('button'); b.type = 'button'; b.textContent = s; b.onclick = () => gonder(s); cip.appendChild(b); });
  }

  function selam() {
    const m = S.musteri, ad = (m.ad || '').split(' ')[0];
    if (m.masa) return t(`Hoş geldiniz${ad ? ' ' + ad : ''}! Masa ${m.masa}’dasınız. Ne arzu edersiniz? Siparişinizi doğrudan mutfağa iletirim.`, `Welcome${ad ? ', ' + ad : ''}! You’re at table ${m.masa}. What would you like? I’ll send your order straight to the kitchen.`);
    if (ad) return t(`Tekrar hoş geldiniz ${ad}! Yine bir masa ayırtalım mı?`, `Welcome back, ${ad}! Shall we book you a table again?`);
    return t('Merhaba! Ben Pupa’nın asistanıyım. Masa ayırtabilir, menü ve kampanyalar hakkındaki sorularınızı yanıtlayabilirim. Restorandaysanız masanızdan sipariş de verebilirsiniz.', 'Hello! I’m Pupa’s assistant. I can book you a table and answer questions about the menu and offers. If you’re here, you can also order from your table.');
  }

  function ciz() {
    log.innerHTML = '';
    if (!S.mesajlar.length) S.mesajlar.push({ r: 'a', t: selam() });
    S.mesajlar.forEach(m => balon(m.r, m.t));
    if (S.bitti) cipler([t('Yeni sohbet', 'New chat')]); else cipler(S.cip && S.cip.length ? S.cip : (S.mesajlar.length < 2 ? ilkCipler() : []));
    ustBilgi();
  }

  function ac() { kok.classList.add('acik'); panel.hidden = false; $('[data-as-ac]').setAttribute('aria-expanded', 'true'); ciz(); setTimeout(() => inp.focus({ preventScroll: true }), 60); }
  function kapat() { kok.classList.remove('acik'); panel.hidden = true; $('[data-as-ac]').setAttribute('aria-expanded', 'false'); }
  $('[data-as-ac]').addEventListener('click', ac);
  $('[data-as-kapat]').addEventListener('click', kapat);
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && !panel.hidden) kapat(); });

  // "Masa ayırtın" düğmeleri: asistanı açar, ilk soruyu (yapay zekâya gitmeden) sorar
  document.querySelectorAll('[data-asistan-ac]').forEach(b => b.addEventListener('click', () => {
    if (S.bitti) S = yeniDurum();
    if (!S.mesajlar.length) S.mesajlar.push({ r: 'a', t: selam() });
    S.mesajlar.push({ r: 'u', t: t('Masa ayırtmak istiyorum', 'I’d like to book a table') });
    S.mesajlar.push({ r: 'a', t: t('Memnuniyetle! Hangi gün, saat kaçta ve kaç kişi gelmek istersiniz?', 'With pleasure! Which day, what time and for how many guests?') });
    S.cip = [t('Bu akşam 20:00, 2 kişi', 'Tonight 8 pm, 2 guests'), t('Yarın 19:30, 4 kişi', 'Tomorrow 7:30 pm, 4 guests'), t('Cumartesi öğlen', 'Saturday lunch')];
    kaydet(); ac();
  }));

  // "+ Ekle": siparişe ekler, düğmede kısa onay gösterir
  document.querySelectorAll('[data-ekle]').forEach(b => b.addEventListener('click', () => {
    const id = b.dataset.ekle;
    if (S.bitti) S = yeniDurum();
    if (qm >= 1 && qm <= cfg.masaSayisi) S.musteri.masa = String(qm);
    if (!S.mesajlar.length) S.mesajlar.push({ r: 'a', t: selam() });
    const v = S.sepet.find(x => x.id === id);
    if (v) v.adet++; else S.sepet.push({ id, adet: 1, not: '' });
    const ad = cfg.menu[id].ad;
    if (S.musteri.masa) {
      S.mesajlar.push({ r: 'a', t: t(`${ad} siparişinize eklendi. Başka bir şey ister misiniz?`, `${ad} added to your order. Anything else?`) });
      S.cip = [t('Siparişi gönder', 'Send my order'), t('İçecek ekle', 'Add a drink'), t('Meze önerir misin?', 'Suggest a meze')];
    } else {
      S.mesajlar.push({ r: 'a', t: t(`${ad} siparişinize eklendi. Masa numaranız kaç? (Masadaki QR kodda yazar.)`, `${ad} added to your order. What’s your table number? (It’s on the QR code.)`) });
      S.cip = [t('Masa 3', 'Table 3'), t('Masa 7', 'Table 7'), t('Restoranda değilim', 'I’m not at the restaurant')];
    }
    kaydet(); ustBilgi();
    b.classList.add('eklendi'); const eski = b.textContent;
    if (!b.classList.contains('one-ekle')) b.textContent = t('Eklendi ✓', 'Added ✓');
    rozet.classList.remove('zipla'); void rozet.offsetWidth; rozet.classList.add('zipla');
    setTimeout(() => { b.classList.remove('eklendi'); b.textContent = eski; }, 1400);
    if (!panel.hidden) ciz();
  }));

  async function gonder(txt) {
    txt = txt.trim();
    if (!txt || bekliyor) return;
    if (S.bitti) { S = yeniDurum(); if (qm >= 1 && qm <= cfg.masaSayisi) S.musteri.masa = String(qm); kaydet(); ciz(); if (txt === t('Yeni sohbet', 'New chat')) return; }
    S.mesajlar.push({ r: 'u', t: txt }); balon('u', txt); cipler([]); inp.value = ''; kaydet();
    if (!cfg.chat) { const m = t('Asistan şu an kapalı.', 'The assistant is offline right now.'); S.mesajlar.push({ r: 'a', t: m }); balon('a', m); kaydet(); return; }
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
      if (d.durum === 'onay') onayKarti(d.tur);
      if (d.durum === 'tamam') {
        tamamKarti(d.tur, d.no || '');
        if (d.tur === 'rezervasyon' && hatirla && S.musteri.ad) ls.set(KAYIT, { ad: S.musteri.ad, telefon: S.musteri.telefon || '' });
        S.bitti = true; S.cip = [t('Yeni sohbet', 'New chat')];
      }
      cipler(S.cip);
    } catch {
      y.remove();
      balon('a', t('Bağlantıda bir sorun oldu, lütfen tekrar yazın.', 'Something went wrong with the connection, please try again.'));
    }
    bekliyor = false; kaydet(); ustBilgi();
  }
  form.addEventListener('submit', e => { e.preventDefault(); gonder(inp.value); });
  ustBilgi();
  if (S.musteri.masa && qm) setTimeout(ac, 900); // QR'dan gelen misafire asistan kendiliğinden açılır
})();
