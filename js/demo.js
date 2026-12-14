// Paket örnek siteleri: menü, hareket, galeri, formlar ve dinamik örnekler (müsaitlik, randevu, duyurular, yönetim paneli).
// Dinamik örneklerde panelde yapılan değişiklikler yalnız bu tarayıcıda (localStorage) saklanır.
(() => {
  const $ = (s, k = document) => k.querySelector(s);
  const $$ = (s, k = document) => [...k.querySelectorAll(s)];
  const azHareket = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const tl = n => Math.round(n).toLocaleString('tr-TR') + ' ₺';
  const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  // Bilgi kutusu
  const toastEl = $('[data-toast]'); let toastZ;
  const toast = m => { toastEl.textContent = m; toastEl.hidden = false; clearTimeout(toastZ); toastZ = setTimeout(() => (toastEl.hidden = true), 3800); };

  // Üst bar gölgesi + mobil menü
  const ust = $('[data-ust]');
  const kay = () => ust.classList.toggle('kaydi', scrollY > 10); kay(); addEventListener('scroll', kay, { passive: true });
  const mAc = $('.menu-ac'), nav = $('#ust-nav');
  const menu = ac => { nav.classList.toggle('acik', ac); mAc.setAttribute('aria-expanded', ac); mAc.setAttribute('aria-label', ac ? 'Menüyü kapat' : 'Menüyü aç'); };
  mAc.addEventListener('click', () => menu(!nav.classList.contains('acik')));
  $$('a', nav).forEach(a => a.addEventListener('click', () => menu(false)));
  addEventListener('keydown', e => { if (e.key === 'Escape') { menu(false); $('.buyut')?.remove(); } });

  // Kaydırınca belirme
  if ('IntersectionObserver' in window && !azHareket) {
    document.documentElement.classList.add('hareket');
    const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('gorundu'); io.unobserve(e.target); } }), { rootMargin: '0px 0px -6% 0px' });
    $$('.gor').forEach(g => io.observe(g));
    window.__gozle = el => io.observe(el);
  } else window.__gozle = () => {};

  // Sekmeler (menü)
  $$('[data-sekme]').forEach(b => b.addEventListener('click', () => {
    const kap = b.closest('.menu');
    $$('[data-sekme]', kap).forEach(x => x.setAttribute('aria-selected', x === b));
    $$('[data-panel]', kap).forEach(p => {
      const ac = p.dataset.panel === b.dataset.sekme; p.hidden = !ac;
      if (ac) { $$('li', p).forEach((li, i) => li.style.setProperty('--i', i)); p.classList.remove('gel'); void p.offsetWidth; p.classList.add('gel'); }
    });
  }));

  // Galeri büyütme
  $$('[data-buyut]').forEach(a => a.addEventListener('click', e => {
    e.preventDefault();
    const d = document.createElement('div'); d.className = 'buyut'; d.innerHTML = `<img src="${a.getAttribute('href')}" alt="">`;
    d.addEventListener('click', () => d.remove()); document.body.appendChild(d);
  }));

  // Arama / WhatsApp düğmeleri
  $$('[data-demo-dugme]').forEach(a => a.addEventListener('click', e => {
    e.preventDefault();
    toast(a.dataset.demoDugme === 'ara' ? 'Bu bir örnek site. Gerçek sitede bu düğme işletmeyi arar.' : 'Bu bir örnek site. Gerçek sitede bu düğme işletmenin WhatsApp’ını açar.');
  }));

  // Formlar
  $$('[data-demo-form]').forEach(f => f.addEventListener('submit', e => {
    e.preventDefault();
    let ok = true;
    $$('[required]', f).forEach(i => { const v = i.type === 'checkbox' ? i.checked : i.value.trim(); i.classList.toggle('gecersiz', !v); if (!v) ok = false; });
    const s = $('.f-sonuc', f); s.hidden = false;
    if (!ok) { s.textContent = 'Lütfen işaretli alanları doldurun.'; return; }
    s.textContent = 'Teşekkürler, talebiniz alındı. En kısa sürede size dönüş yapacağız. (Örnek sitede form bir yere gönderilmez; gerçek sitede bildirim WhatsApp’ınıza ve e-postanıza gelir.)';
    f.reset();
  }));

  /* ---------- Site içi yapay zekâ asistanı ---------- */
  const asis = $('[data-asis]');
  if (asis) {
    const c = JSON.parse(asis.dataset.cfg), log = $('[data-asis-log]', asis), cip = $('[data-asis-cip]', asis), form = $('[data-asis-form]', asis), inp = $('input', form), panel = $('[data-asis-panel]', asis);
    const AK = 'demo-asistan-' + c.demo;
    let M = (() => { try { return JSON.parse(sessionStorage.getItem(AK)) || null; } catch { return null; } })() || { m: [{ r: 'a', t: c.selam }], cip: c.cipler, bitti: false };
    const sakla = () => { try { sessionStorage.setItem(AK, JSON.stringify(M)); } catch {} };
    let bek = false;
    const bal = (r, t) => { const d = document.createElement('div'); d.className = 'asis-b ' + r; d.textContent = t; log.appendChild(d); log.scrollTop = log.scrollHeight; return d; };
    const cipler = l => { cip.innerHTML = ''; (l || []).forEach(x => { const b = document.createElement('button'); b.type = 'button'; b.textContent = x; b.onclick = () => gonder(x); cip.appendChild(b); }); };
    const ciz = () => { log.innerHTML = ''; M.m.forEach(x => bal(x.r, x.t)); cipler(M.bitti ? ['Yeni sohbet'] : M.cip); };
    const ac = () => { asis.classList.add('acik'); panel.hidden = false; $('[data-asis-ac]', asis).setAttribute('aria-expanded', 'true'); ciz(); setTimeout(() => inp.focus({ preventScroll: true }), 60); };
    const kapat = () => { asis.classList.remove('acik'); panel.hidden = true; $('[data-asis-ac]', asis).setAttribute('aria-expanded', 'false'); };
    $('[data-asis-ac]', asis).addEventListener('click', ac);
    $('[data-asis-kapat]', asis).addEventListener('click', kapat);
    addEventListener('keydown', e => { if (e.key === 'Escape' && !panel.hidden) kapat(); });
    async function gonder(t) {
      t = t.trim(); if (!t || bek) return;
      if (M.bitti) { M = { m: [{ r: 'a', t: c.selam }], cip: c.cipler, bitti: false }; ciz(); if (t === 'Yeni sohbet') { sakla(); return; } }
      M.m.push({ r: 'u', t }); bal('u', t); cipler([]); inp.value = ''; sakla();
      if (!c.acik) { const x = 'Asistan şu an kapalı.'; M.m.push({ r: 'a', t: x }); bal('a', x); sakla(); return; }
      bek = true; const y = bal('a y', ''); y.innerHTML = '<span></span><span></span><span></span>';
      let veri = {}; try { veri = JSON.parse(localStorage.getItem('demo-panel-' + c.demo)) || {}; } catch {}
      try {
        const r = await fetch('/api/ornek-asistan', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ demo: c.demo, mesajlar: M.m, veri }) });
        const d = await r.json(); y.remove();
        if (!d.cevap) throw 0;
        M.m.push({ r: 'a', t: d.cevap }); bal('a', d.cevap); M.cip = d.secenekler || [];
        if (d.durum === 'tamam') {
          const k = document.createElement('div'); k.className = 'asis-kart';
          k.innerHTML = `<b>Talebiniz oluşturuldu</b>${esc(d.talep?.ad || '')}${d.talep?.ozet ? ' · ' + esc(d.talep.ozet) : ''}<br><small>Örnek site: gerçek sitede bu talep işletmenin WhatsApp’ına ve e-postasına düşer.</small>`;
          log.appendChild(k); log.scrollTop = log.scrollHeight; M.bitti = true; M.cip = ['Yeni sohbet'];
        }
        cipler(M.cip);
      } catch { y.remove(); bal('a', 'Bağlantıda bir sorun oldu, lütfen tekrar yazın.'); }
      bek = false; sakla();
    }
    form.addEventListener('submit', e => { e.preventDefault(); gonder(inp.value); });
  }

  /* ---------- Dinamik örnekler ---------- */
  const veriEl = $('#demo-veri');
  if (!veriEl) return;
  const V0 = JSON.parse(veriEl.textContent);
  const KEY = 'demo-panel-' + V0.slug;
  const oku = () => { try { return JSON.parse(localStorage.getItem(KEY)) || {}; } catch { return {}; } };
  const yaz = v => { try { localStorage.setItem(KEY, JSON.stringify(v)); } catch {} };
  const V = () => { const d = oku(); return { ...V0, ...d }; };
  const iso = d => d.toISOString().slice(0, 10);
  const gunAd = ['Paz', 'Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt'];
  const ayAd = ['Oca', 'Şub', 'Mar', 'Nis', 'May', 'Haz', 'Tem', 'Ağu', 'Eyl', 'Eki', 'Kas', 'Ara'];

  /* ---------- Kampanya geri sayımı (ay sonuna) ve panelden eklenen son kampanya ---------- */
  const gs = $('[data-geri-sayim]');
  if (gs) {
    const son = () => { const n = new Date(); return new Date(n.getFullYear(), n.getMonth() + 1, 0, 23, 59, 59); };
    const ciz = () => { const k = Math.max(0, son() - new Date()); const g = Math.floor(k / 864e5), sa = Math.floor(k / 36e5) % 24, d = Math.floor(k / 6e4) % 60;
      $('[data-gs=g]', gs).textContent = g; $('[data-gs=s]', gs).textContent = String(sa).padStart(2, '0'); $('[data-gs=d]', gs).textContent = String(d).padStart(2, '0'); };
    ciz(); setInterval(ciz, 30000);
    try { const ek = (V().ekDuyurular || [])[0];
      const kb = gs.closest('.kampanya'); if (ek && kb) { $('h2', kb).textContent = ek.baslik; if (ek.metin) $('p', kb).textContent = ek.metin; } } catch (e) {}
  }

  /* ---------- Seans takibi (örnek veri) ---------- */
  document.querySelectorAll('[data-seans]').forEach(sn => {
    const f = $('[data-seans-form]', sn), out = $('[data-seans-sonuc]', sn);
    f.addEventListener('submit', e => {
      e.preventDefault();
      const tel = $('input', f).value.replace(/\D/g, '');
      if (tel.length < 10) { toast('Telefon numaranızı 10 ya da 11 haneli yazın.'); return; }
      const o = V().seansOrnek; if (!o) return;
      const kalan = o.toplam - o.biten;
      out.innerHTML = `<p class="sn-bas">Merhaba ${esc(o.ad)} ${esc(o.hitap ?? 'Hanım')}</p><h3>${esc(o.paket)}</h3><div class="sn-cubuk" role="img" aria-label="${o.toplam} seanstan ${o.biten} tamamlandı">${Array.from({ length: o.toplam }, (_, i) => `<i class="${i < o.biten ? 'dolu' : ''}"></i>`).join('')}</div><p><b>${kalan} ${esc(o.birim || 'seansınız')} kaldı.</b> ${esc(o.sonrakiEt || 'Sıradaki randevunuz')}: ${esc(o.sonraki)}</p><p class="sn-not">Örnek site: gerçek sitede bilgiler işletmenin kayıtlarından gelir ve numaranıza gelen kodla doğrulanır.</p>`;
      out.hidden = false;
    });
  });

  const hash = s => { let h = 2166136261; for (const c of s) { h ^= c.charCodeAt(0); h = Math.imul(h, 16777619); } return (h >>> 0) / 4294967295; };

  // --- Otel: müsaitlik ve fiyat ---
  const mus = $('[data-musait]');
  if (mus) {
    const f = $('[data-m-ara]', mus), out = $('[data-m-sonuc]', mus);
    const bugun = new Date(); bugun.setHours(12, 0, 0, 0);
    const g = new Date(bugun); g.setDate(g.getDate() + 14); const c = new Date(g); c.setDate(c.getDate() + 3);
    f.giris.value = iso(g); f.cikis.value = iso(c); f.giris.min = iso(bugun); f.cikis.min = iso(bugun);
    const goster = () => {
      const v = V(); const gi = new Date(f.giris.value + 'T12:00'), ci = new Date(f.cikis.value + 'T12:00');
      const gece = Math.round((ci - gi) / 864e5), kisi = +f.kisi.value;
      if (!(gece > 0)) { out.innerHTML = '<p class="m-bilgi">Çıkış tarihi giriş tarihinden sonra olmalı.</p>'; return; }
      const k = v.kampanya && v.kampanya.aktif ? v.kampanya : null;
      let html = `<p class="m-bilgi">${gece} gece · ${kisi} kişi · ${gi.getDate()} ${ayAd[gi.getMonth()]} – ${ci.getDate()} ${ayAd[ci.getMonth()]}${k ? ` · <b>${esc(k.baslik)}</b> fiyatlara yansıtıldı` : ''}</p>`;
      v.odalar.forEach((o, i) => {
        const dolu = !o.acik || kisi > o.kapasite || hash(f.giris.value + o.id) < (o.doluluk ?? .2);
        const gecelik = o.fiyat * (k ? (100 - k.indirim) / 100 : 1);
        html += `<article class="m-oda${dolu ? ' m-yok' : ''}" style="animation-delay:${i * .07}s"><img src="/images/demo/${o.gorsel}.webp" alt="" loading="lazy"><div>${k && !dolu ? `<span class="etiket-kamp">%${k.indirim} indirim</span>` : ''}<h3>${esc(o.ad)}</h3><p>${esc(o.metin)} · En çok ${o.kapasite} kişi</p></div>`
          + `<div class="m-fiyat">${dolu ? `<b>${kisi > o.kapasite ? 'Kapasite yetersiz' : 'Bu tarihlerde dolu'}</b>` : `<small>Gecelik ${tl(gecelik)} · ${gece} gece</small><b>${tl(gecelik * gece)}</b><button class="dg" type="button" data-talep="${esc(o.ad)}">Rezervasyon talebi</button>`}</div></article>`;
      });
      out.innerHTML = html;
      $$('[data-talep]', out).forEach(b => b.addEventListener('click', () => toast(`${b.dataset.talep} için talebiniz alındı. Gerçek sitede otel sizi onay için arar ve bildirim otelin WhatsApp’ına düşer.`)));
    };
    f.addEventListener('submit', e => { e.preventDefault(); goster(); });
    goster();
  }

  // --- Otomotiv: filtreli ilan listesi ---
  $$('[data-ilanlar]').forEach(kap => {
    const sinir = +kap.dataset.sinir || 0;
    const tum = V().araclar;
    const sec = (ad, et, d) => `<label><span>${et}</span><select data-f="${ad}"><option value="">Tümü</option>${d.map(x => `<option>${esc(x)}</option>`).join('')}</select></label>`;
    const uniq = k => [...new Set(tum.map(a => a[k]))].sort();
    if (!sinir) kap.innerHTML = `<form class="ilan-filtre" data-filtre>${sec('marka', 'Marka', uniq('marka'))}${sec('kasa', 'Kasa tipi', uniq('kasa'))}${sec('yakit', 'Yakıt', uniq('yakit'))}${sec('vites', 'Vites', uniq('vites'))}<label><span>En çok fiyat</span><select data-f="max"><option value="">Fark etmez</option><option value="1000000">1.000.000 ₺</option><option value="1500000">1.500.000 ₺</option><option value="2000000">2.000.000 ₺</option></select></label><label><span>Sırala</span><select data-f="sira"><option value="yeni">En yeni ilan</option><option value="ucuz">Fiyat: artan</option><option value="pahali">Fiyat: azalan</option><option value="km">Kilometre: az</option></select></label></form><p class="ilan-sayi" data-sayi></p>`;
    const izgara = document.createElement('div'); izgara.className = 'ilan-izgara'; kap.appendChild(izgara);
    const ciz = () => {
      const f = {}; $$('[data-f]', kap).forEach(s => (f[s.dataset.f] = s.value));
      let l = tum.filter(a => (!f.marka || a.marka === f.marka) && (!f.kasa || a.kasa === f.kasa) && (!f.yakit || a.yakit === f.yakit) && (!f.vites || a.vites === f.vites) && (!f.max || a.fiyat <= +f.max));
      if (f.sira === 'ucuz') l.sort((a, b) => a.fiyat - b.fiyat); else if (f.sira === 'pahali') l.sort((a, b) => b.fiyat - a.fiyat); else if (f.sira === 'km') l.sort((a, b) => a.km - b.km);
      l.sort((a, b) => !!a.satildi - !!b.satildi);
      if (sinir) l = l.filter(a => !a.satildi).slice(0, sinir);
      const sy = $('[data-sayi]', kap); if (sy) sy.textContent = `${l.filter(a => !a.satildi).length} araç listeleniyor`;
      izgara.innerHTML = l.length ? l.map((a, i) => `<article class="ilan-kart${a.satildi ? ' satildi' : ''}" style="animation-delay:${i * .04}s" tabindex="0" role="button" data-arac="${a.id}"><div class="ik-gorsel"><img src="/images/demo/${a.gorsel}.webp" alt="" loading="lazy">${a.satildi ? '<span class="ik-satildi">Satıldı</span>' : `<span class="ik-yil">${a.yil}</span>`}</div><div class="ik-ic"><h3>${esc(a.marka)} <span>${esc(a.model)}</span></h3><ul><li>${a.km.toLocaleString('tr-TR')} km</li><li>${esc(a.yakit)}</li><li>${esc(a.vites)}</li></ul><p class="ik-fiyat">${tl(a.fiyat)}</p></div></article>`).join('') : '<p class="m-bilgi">Bu filtrelere uyan araç yok. Filtreleri değiştirin ya da aradığınız aracı bize yazın.</p>';
      $$('[data-arac]', izgara).forEach(k => { const ac = () => detay(tum.find(a => a.id === k.dataset.arac)); k.addEventListener('click', ac); k.addEventListener('keydown', e => { if (e.key === 'Enter') ac(); }); });
    };
    $$('[data-f]', kap).forEach(s => s.addEventListener('change', ciz));
    ciz();
  });
  // Haftalık ders programı ve rezervasyon (V().dersler: [{id,gun:1-7,saat,ad,egitmen,sure,kont,dolu,iptal}])
  $$('[data-dersler]').forEach(kap => {
    const gunler = ['Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi', 'Pazar'];
    const sade = kap.hasAttribute('data-sade');
    const ciz = () => {
      const l = V().dersler, rez = oku().rez || [];
      kap.innerHTML = `<div class="dp-izgara">${gunler.map((g, i) => `<div class="dp-gun"><h3>${g}</h3>${l.filter(d => d.gun === i + 1).sort((a, b) => a.saat.localeCompare(b.saat)).map(d => {
        const bos = d.kont - d.dolu - (rez.includes(d.id) ? 1 : 0), benim = rez.includes(d.id);
        return `<button type="button" class="dp-ders${d.iptal ? ' iptal' : bos <= 0 ? ' dolu' : ''}${benim ? ' benim' : ''}" data-ders="${d.id}" ${d.iptal || sade ? 'disabled' : ''}><b>${esc(d.saat)}</b><span>${esc(d.ad)}</span><small>${esc(d.egitmen)} · ${d.sure} dk</small><em>${d.iptal ? 'İptal' : benim ? 'Yeriniz ayrıldı' : bos <= 0 ? 'Dolu' : sade ? '' : bos + ' yer'}</em></button>`;
      }).join('') || '<p class="dp-yok">Ders yok</p>'}</div>`).join('')}</div>`;
      $$('[data-ders]', kap).forEach(b => b.addEventListener('click', () => {
        const d = V().dersler.find(x => x.id === b.dataset.ders), o = oku(), r = o.rez || [];
        if (r.includes(d.id)) { o.rez = r.filter(x => x !== d.id); yaz(o); toast('Rezervasyonunuz iptal edildi.'); ciz(); return; }
        if (d.kont - d.dolu <= 0) { toast('Bu ders dolu. Bekleme listesi için bize yazın.'); return; }
        o.rez = [...r, d.id]; yaz(o); ciz();
        toast(`${gunler[d.gun - 1]} ${d.saat} ${d.ad} dersine yeriniz ayrıldı. Gerçek sitede onay SMS ve WhatsApp ile gelir.`);
      }));
    };
    ciz();
  });

  // Emlak ilanları (V().evler): durum, tür, oda, bölge, fiyat filtresi + ayrıntı penceresi
  const evF = e => e.fiyat.toLocaleString('tr-TR') + ' TL' + (e.durum === 'Kiralık' ? ' / ay' : '');
  $$('[data-evler]').forEach(kap => {
    const sinir = +kap.dataset.sinir || 0, tum = V().evler;
    const sec = (ad, et, d, ilk = 'Tümü') => `<label><span>${et}</span><select data-f="${ad}"><option value="">${ilk}</option>${d.map(x => `<option${kap.dataset.durum === x ? ' selected' : ''}>${esc(x)}</option>`).join('')}</select></label>`;
    const uniq = k => [...new Set(tum.map(e => e[k]))].sort();
    if (!sinir) kap.innerHTML = `<form class="ilan-filtre" data-filtre>${sec('durum', 'Satılık / kiralık', ['Satılık', 'Kiralık'])}${sec('tur', 'Tür', uniq('tur'))}${sec('oda', 'Oda sayısı', uniq('oda'))}${sec('bolge', 'Bölge', uniq('bolge'))}<label><span>Sırala</span><select data-f="sira"><option value="yeni">En yeni ilan</option><option value="ucuz">Fiyat: artan</option><option value="pahali">Fiyat: azalan</option><option value="m2">Metrekare: büyük</option></select></label></form><p class="ilan-sayi" data-sayi></p>`;
    const iz = document.createElement('div'); iz.className = 'ilan-izgara'; kap.appendChild(iz);
    const ciz = () => {
      const f = {}; $$('[data-f]', kap).forEach(x => (f[x.dataset.f] = x.value));
      let l = tum.filter(e => ['durum', 'tur', 'oda', 'bolge'].every(k => !f[k] || e[k] === f[k]));
      if (f.sira === 'ucuz') l.sort((a, b) => a.fiyat - b.fiyat); else if (f.sira === 'pahali') l.sort((a, b) => b.fiyat - a.fiyat); else if (f.sira === 'm2') l.sort((a, b) => b.m2 - a.m2);
      l.sort((a, b) => !!a.satildi - !!b.satildi);
      if (sinir) l = l.filter(e => !e.satildi).slice(0, sinir);
      const sy = $('[data-sayi]', kap); if (sy) sy.textContent = `${l.filter(e => !e.satildi).length} ilan listeleniyor`;
      iz.innerHTML = l.length ? l.map((e, i) => `<article class="ilan-kart${e.satildi ? ' satildi' : ''}" style="animation-delay:${i * .04}s" tabindex="0" role="button" data-ev="${e.id}"><div class="ik-gorsel"><img src="/images/demo/${e.gorsel}.webp" alt="" loading="lazy">${e.satildi ? `<span class="ik-satildi">${e.durum === 'Kiralık' ? 'Kiralandı' : 'Satıldı'}</span>` : `<span class="ik-yil">${esc(e.durum)}</span>`}</div><div class="ik-ic"><h3>${esc(e.baslik)}</h3><ul><li>${esc(e.bolge)}</li><li>${esc(e.oda)}</li><li>${e.m2} m²</li></ul><p class="ik-fiyat">${evF(e)}</p></div></article>`).join('') : '<p class="m-bilgi">Bu filtrelere uyan ilan yok. Filtreleri değiştirin ya da aradığınız evi bize yazın.</p>';
      $$('[data-ev]', iz).forEach(k => { const ac = () => evDetay(tum.find(e => e.id === k.dataset.ev)); k.addEventListener('click', ac); k.addEventListener('keydown', ev => { if (ev.key === 'Enter') ac(); }); });
    };
    $$('[data-f]', kap).forEach(x => x.addEventListener('change', ciz));
    ciz();
  });
  function evDetay(e) {
    const d = document.createElement('div'); d.className = 'arac-detay';
    d.innerHTML = `<div class="ad-kutu" role="dialog" aria-modal="true" aria-label="${esc(e.baslik)}"><button class="ad-kapat" type="button" aria-label="Kapat">×</button><img src="/images/demo/${e.gorsel}.webp" alt=""><div class="ad-ic"><h3>${esc(e.baslik)}</h3><p class="ik-fiyat">${e.satildi ? (e.durum === 'Kiralık' ? 'Kiralandı' : 'Satıldı') : evF(e)}</p><dl>${[['Durum', e.durum], ['Tür', e.tur], ['Oda', e.oda], ['Alan', e.m2 + ' m²'], ['Bölge', e.bolge], ['Kat', e.kat]].map(([k, v]) => `<div><dt>${k}</dt><dd>${esc(v)}</dd></div>`).join('')}</dl><p class="ad-not">${(e.ozellik || []).map(esc).join(' · ')}</p><div class="ad-dg"><button class="dg" type="button" data-ad-wa>Yerinde görmek istiyorum</button>${$('[data-asis]') ? '<button class="dg dg-2" type="button" data-ad-asis>Asistana sorun</button>' : ''}</div></div></div>`;
    const kapat = () => d.remove();
    d.addEventListener('click', ev => { if (ev.target === d || ev.target.closest('.ad-kapat')) kapat(); });
    $('[data-ad-wa]', d).addEventListener('click', () => toast('Bu bir örnek site. Gerçek sitede bu düğme, ilan bilgisiyle birlikte ofisin WhatsApp’ını açar.'));
    $('[data-ad-asis]', d)?.addEventListener('click', () => { kapat(); $('[data-asis-ac]').click(); const i = $('[data-asis-form] input'); i.value = `${e.baslik} (${e.bolge}) hakkında bilgi almak istiyorum`; i.focus(); });
    document.body.appendChild(d);
  }
  function detay(a) {
    const d = document.createElement('div'); d.className = 'arac-detay';
    d.innerHTML = `<div class="ad-kutu" role="dialog" aria-modal="true" aria-label="${esc(a.marka + ' ' + a.model)}"><button class="ad-kapat" type="button" aria-label="Kapat">×</button><img src="/images/demo/${a.gorsel}.webp" alt=""><div class="ad-ic"><h3>${esc(a.marka)} ${esc(a.model)}</h3><p class="ik-fiyat">${a.satildi ? 'Satıldı' : tl(a.fiyat)}</p><dl>${[['Yıl', a.yil], ['Kilometre', a.km.toLocaleString('tr-TR') + ' km'], ['Yakıt', a.yakit], ['Vites', a.vites], ['Kasa tipi', a.kasa], ['Renk', a.renk]].map(([k, v]) => `<div><dt>${k}</dt><dd>${esc(v)}</dd></div>`).join('')}</dl><p class="ad-not">Ekspertiz raporu, tramer kaydı ve kredi seçenekleri için bize yazın.</p><div class="ad-dg"><button class="dg" type="button" data-ad-wa>WhatsApp’tan sorun</button>${$('[data-asis]') ? '<button class="dg dg-2" type="button" data-ad-asis>Asistana sorun</button>' : ''}</div></div></div>`;
    const kapat = () => d.remove();
    d.addEventListener('click', e => { if (e.target === d || e.target.closest('.ad-kapat')) kapat(); });
    $('[data-ad-wa]', d).addEventListener('click', () => toast('Bu bir örnek site. Gerçek sitede bu düğme, araç bilgisiyle birlikte galerinin WhatsApp’ını açar.'));
    $('[data-ad-asis]', d)?.addEventListener('click', () => { kapat(); $('[data-asis-ac]').click(); const i = $('[data-asis-form] input'); i.value = `${a.marka} ${a.model} (${a.yil}) hakkında bilgi almak istiyorum`; i.focus(); });
    document.body.appendChild(d);
  }

  // --- Oda fiyat kartları (dinamik: panelden gelir) ---
  $$('[data-oda-fiyat]').forEach(el => {
    const o = V().odalar.find(x => x.id === el.dataset.odaFiyat);
    if (o) el.textContent = o.acik ? `Gecelik ${tl(o.fiyat)}’den` : 'Şu an satışta değil';
  });
  const kampEl = $('[data-kampanya]');
  if (kampEl) {
    const k = V().kampanya;
    if (k && k.aktif) kampEl.innerHTML = `<span class="etiket-kamp">%${k.indirim}</span><b>${esc(k.baslik)}</b><span>${esc(k.metin)}</span>`; else kampEl.hidden = true;
  }

  // --- Diş: randevu ---
  const rnd = $('[data-randevu]');
  if (rnd) {
    const v = V(); const sec = { islem: null, gun: null, saat: null };
    const islemEl = $('[data-r-islem]', rnd), gunEl = $('[data-r-gun]', rnd), saatEl = $('[data-r-saat]', rnd), form = $('[data-r-form]', rnd), ozet = $('[data-r-ozet]', rnd), tamam = $('[data-r-tamam]', rnd);
    const bas = (kap, b) => { $$('button', kap).forEach(x => x.setAttribute('aria-pressed', x === b)); };
    v.islemler.forEach(([ad, dk]) => { const b = document.createElement('button'); b.type = 'button'; b.innerHTML = dk ? `${esc(ad)} <small>· ${dk} dk</small>` : esc(ad); b.onclick = () => { sec.islem = [ad, dk]; bas(islemEl, b); saatleri(); }; islemEl.appendChild(b); });
    const gunler = [];
    for (let i = 1; gunler.length < 10; i++) { const d = new Date(); d.setHours(12, 0, 0, 0); d.setDate(d.getDate() + i); gunler.push(d); }
    gunler.forEach(d => {
      const b = document.createElement('button'); b.type = 'button';
      const kapali = v.kapaliGunler.includes(d.getDay());
      b.innerHTML = `<small>${gunAd[d.getDay()]}</small><b>${d.getDate()}</b><small>${ayAd[d.getMonth()]}</small>`; b.disabled = kapali;
      b.onclick = () => { sec.gun = d; sec.saat = null; bas(gunEl, b); saatleri(); };
      gunEl.appendChild(b);
    });
    function saatleri() {
      if (!sec.gun) return;
      const [bh, bm] = v.calisma[0].split(':').map(Number), [eh, em] = v.calisma[1].split(':').map(Number);
      const cmt = sec.gun.getDay() === 6, bitis = cmt ? 14 * 60 : eh * 60 + em;
      saatEl.innerHTML = '';
      for (let t = bh * 60 + bm; t + 30 <= bitis; t += 30) {
        if (t >= 12 * 60 + 30 && t < 13 * 60 + 30) continue; // öğle arası
        const s = `${String(t / 60 | 0).padStart(2, '0')}:${String(t % 60).padStart(2, '0')}`;
        const b = document.createElement('button'); b.type = 'button'; b.textContent = s;
        b.disabled = hash(iso(sec.gun) + s) < .42;
        b.onclick = () => { sec.saat = s; bas(saatEl, b); hazir(); };
        saatEl.appendChild(b);
      }
      hazir();
    }
    function hazir() {
      const ok = sec.islem && sec.gun && sec.saat; form.hidden = !ok;
      if (ok) ozet.innerHTML = `<b>${esc(sec.islem[0])}</b> · ${sec.gun.getDate()} ${ayAd[sec.gun.getMonth()]} ${gunAd[sec.gun.getDay()]} · saat ${sec.saat}`;
    }
    form.addEventListener('submit', e => {
      e.preventDefault();
      let ok = true; $$('[required]', form).forEach(i => { const x = i.type === 'checkbox' ? i.checked : i.value.trim(); i.classList.toggle('gecersiz', !x); if (!x) ok = false; });
      if (!ok) return;
      tamam.hidden = false; form.hidden = true;
      tamam.innerHTML = `<h3>Randevunuz oluşturuldu</h3><p>${ozet.innerHTML}</p><p>Randevudan bir gün önce SMS ile hatırlatma gönderilir. (Örnek sitede randevu kaydedilmez; gerçek sitede ${esc(v.randevuYer || 'kliniğin takvimine ve WhatsApp’ına')} düşer.)</p>`;
      tamam.scrollIntoView({ behavior: azHareket ? 'auto' : 'smooth', block: 'center' });
    });
  }

  // --- Duyurular / yazılar ---
  const yzEl = $('[data-yazilar]');
  if (yzEl) {
    const liste = [...(V().ekDuyurular || []), ...V0.duyurular];
    yzEl.innerHTML = liste.map((d, i) => `<article class="yz gor" style="--i:${i}"><time>${esc(d.tarih)}</time><h3>${esc(d.baslik)}</h3><p>${esc(d.metin)}</p></article>`).join('');
    $$('.gor', yzEl).forEach(window.__gozle);
  }

  // --- Yönetim paneli önizlemesi ---
  const pnl = $('[data-panel-ui]');
  if (pnl) {
    const v = V();
    const yan = (aktif, ogeler) => `<aside><b>${esc(v.panelAd)}</b>${ogeler.map(o => `<span${o === aktif ? ' class="aktif"' : ''}>${o}</span>`).join('')}</aside>`;
    if (v.dersler) {
      const gk = ['Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt', 'Paz'];
      pnl.innerHTML = yan('Ders programı', v.panelMenu || ['Ders programı', 'Üyeler', 'Paketler', 'Asistan konuşmaları'])
        + `<div class="panel-ic"><div><h3>Ders programı</h3><table><thead><tr><th>Ders</th><th>Kontenjan</th><th>Dolu</th><th>İptal</th></tr></thead><tbody>${v.dersler.map(d => `<tr><td>${gk[d.gun - 1]} ${esc(d.saat)} · ${esc(d.ad)}</td><td><input type="number" min="1" max="60" value="${d.kont}" data-p-dk="${d.id}" aria-label="${esc(d.ad)} kontenjan"></td><td>${d.dolu}</td><td><label class="anahtar"><input type="checkbox" ${d.iptal ? 'checked' : ''} data-p-di="${d.id}" aria-label="${esc(d.ad)} iptal"><i></i></label></td></tr>`).join('')}</tbody></table></div>`
        + `<button class="p-kaydet" type="button" data-p-kaydet>Kaydet ve sitede gör</button><p class="p-not">Kaydettiğinizde ders programı, kontenjanlar ve asistanın bildiği bilgiler hemen güncellenir. Örnekte değişiklikler yalnız bu tarayıcıda saklanır.</p></div>`;
      $('[data-p-kaydet]', pnl).addEventListener('click', () => { const o = oku(); o.dersler = v.dersler.map(d => ({ ...d, kont: +$(`[data-p-dk="${d.id}"]`, pnl).value || d.kont, iptal: $(`[data-p-di="${d.id}"]`, pnl).checked })); yaz(o); toast('Kaydedildi. Ders programında görebilirsiniz.'); });
    } else if (v.evler) {
      pnl.innerHTML = yan('İlanlar', v.panelMenu || ['İlanlar', 'Yeni ilan', 'Gelen talepler', 'Asistan konuşmaları'])
        + `<div class="panel-ic"><div class="p-senkron"><div><b>sahibinden.com mağaza senkronu</b><span data-p-sk>Son eşitleme: 6 dakika önce · ${v.evler.length} ilan</span></div><button class="p-kaydet" type="button" data-p-esitle>Şimdi eşitle</button></div>`
        + `<div><h3>İlanlar</h3><table><thead><tr><th>İlan</th><th>Fiyat (₺)</th><th>Satıldı / kiralandı</th></tr></thead><tbody>${v.evler.map(e => `<tr><td>${esc(e.baslik)} · ${esc(e.bolge)}</td><td><input type="number" min="0" step="1000" value="${e.fiyat}" data-p-ef="${e.id}" aria-label="${esc(e.baslik)} fiyatı"></td><td><label class="anahtar"><input type="checkbox" ${e.satildi ? 'checked' : ''} data-p-es="${e.id}" aria-label="${esc(e.baslik)} satıldı"><i></i></label></td></tr>`).join('')}</tbody></table></div>`
        + `<button class="p-kaydet" type="button" data-p-kaydet>Kaydet ve sitede gör</button><p class="p-not">Kaydettiğinizde ilanlar sayfası ve asistanın bildiği fiyatlar hemen güncellenir. Örnekte değişiklikler yalnız bu tarayıcıda saklanır.</p></div>`;
      $('[data-p-esitle]', pnl).addEventListener('click', ev => { ev.target.disabled = true; ev.target.textContent = 'Eşitleniyor…'; setTimeout(() => { ev.target.disabled = false; ev.target.textContent = 'Şimdi eşitle'; $('[data-p-sk]', pnl).textContent = `Son eşitleme: az önce · ${v.evler.length} ilan güncel`; toast('Eşitleme tamamlandı. Gerçek sitede bu işlemi Chrome eklentisi düzenli olarak yapar.'); }, 1600); });
      $('[data-p-kaydet]', pnl).addEventListener('click', () => { yaz({ evler: v.evler.map(e => ({ ...e, fiyat: +$(`[data-p-ef="${e.id}"]`, pnl).value || e.fiyat, satildi: $(`[data-p-es="${e.id}"]`, pnl).checked })) }); toast('Kaydedildi. İlanlar sayfasında görebilirsiniz.'); });
    } else if (v.araclar) {

      pnl.innerHTML = yan('İlanlar', ['İlanlar', 'Aracını satmak isteyenler', 'Asistan konuşmaları', 'sahibinden.com senkronu', 'Sayfa metinleri'])
        + `<div class="panel-ic"><div class="p-senkron"><div><b>sahibinden.com mağaza senkronu</b><span data-p-sk>Son eşitleme: 4 dakika önce · ${v.araclar.length} ilan</span></div><button class="p-kaydet" type="button" data-p-esitle>Şimdi eşitle</button></div><p class="p-not">Chrome eklentisi sahibinden.com’daki mağazanızdaki ilanları okur; yeni ilan, fiyat değişikliği ve satılan araçlar bu siteye kendiliğinden yansır. İsterseniz aşağıdan elle de düzenleyebilirsiniz.</p>`
        + `<div><h3>İlanlar</h3><table><thead><tr><th>Araç</th><th>Fiyat (₺)</th><th>Satıldı</th></tr></thead><tbody>${v.araclar.map(a => `<tr><td>${esc(a.marka + ' ' + a.model)} · ${a.yil}</td><td><input type="number" min="0" step="5000" value="${a.fiyat}" data-p-af="${a.id}" aria-label="${esc(a.marka)} fiyatı"></td><td><label class="anahtar"><input type="checkbox" ${a.satildi ? 'checked' : ''} data-p-as="${a.id}" aria-label="${esc(a.marka)} satıldı"><i></i></label></td></tr>`).join('')}</tbody></table></div>`
        + `<button class="p-kaydet" type="button" data-p-kaydet>Kaydet ve sitede gör</button><p class="p-not">Kaydettiğinizde Araçlar sayfası ve asistanın bildiği fiyatlar hemen güncellenir. Örnekte değişiklikler yalnız bu tarayıcıda saklanır.</p></div>`;
      $('[data-p-esitle]', pnl).addEventListener('click', e => { e.target.disabled = true; e.target.textContent = 'Eşitleniyor…'; setTimeout(() => { e.target.disabled = false; e.target.textContent = 'Şimdi eşitle'; $('[data-p-sk]', pnl).textContent = `Son eşitleme: az önce · ${v.araclar.length} ilan güncel`; toast('Eşitleme tamamlandı. Gerçek sitede bu işlemi Chrome eklentisi sizin yerinize düzenli olarak yapar.'); }, 1600); });
      $('[data-p-kaydet]', pnl).addEventListener('click', () => {
        yaz({ araclar: v.araclar.map(a => ({ ...a, fiyat: +$(`[data-p-af="${a.id}"]`, pnl).value || a.fiyat, satildi: $(`[data-p-as="${a.id}"]`, pnl).checked })) });
        toast('Kaydedildi. Araçlar sayfasında görebilirsiniz.');
      });
    } else if (!v.calisma) {
      // Okul: yalnız duyurular
      const ek = () => (oku().ekDuyurular || []);
      const ciz = () => {
        pnl.innerHTML = yan('Duyurular', v.panelMenu || ['Duyurular', 'Ön kayıtlar', 'Asistan konuşmaları', 'Sayfa metinleri'])
          + `<div class="panel-ic"><div><h3>Yeni duyuru</h3><input type="text" placeholder="Başlık" data-p-db aria-label="Duyuru başlığı"><textarea rows="3" placeholder="Duyuru metni" data-p-dm style="margin-top:.6rem" aria-label="Duyuru metni"></textarea></div>`
          + `<div><h3>Yayındaki duyurular</h3><ul class="p-duyurular">${[...ek(), ...v.duyurular].map(d => `<li><small>${esc(d.tarih)}</small> ${esc(d.baslik)}</li>`).join('')}</ul></div>`
          + `<button class="p-kaydet" type="button" data-p-kaydet>Kaydet ve sitede gör</button><p class="p-not">Kaydettiğinizde duyuru ana sayfada ve Duyurular sayfasında hemen görünür; asistan da öğrenir. Örnekte değişiklikler yalnız bu tarayıcıda saklanır.</p></div>`;
        $('[data-p-kaydet]', pnl).addEventListener('click', () => {
          const db = $('[data-p-db]', pnl).value.trim(), dm = $('[data-p-dm]', pnl).value.trim();
          if (!db) { toast('Önce duyurunun başlığını yazın.'); return; }
          const d = oku(); const t = new Date();
          d.ekDuyurular = [{ tarih: `${t.getDate()} ${['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'][t.getMonth()]} ${t.getFullYear()}`, baslik: db, metin: dm }, ...(d.ekDuyurular || [])];
          yaz(d); ciz(); toast('Kaydedildi. Duyurular sayfasında görebilirsiniz.');
        });
      };
      ciz();
    } else if (v.odalar) {
      pnl.innerHTML = yan('Odalar ve fiyatlar', ['Odalar ve fiyatlar', 'Kampanyalar', 'Rezervasyon talepleri', 'Galeri', 'Sayfa metinleri'])
        + `<div class="panel-ic"><div><h3>Odalar ve fiyatlar</h3><table><thead><tr><th>Oda</th><th>Gecelik fiyat (₺)</th><th>Satışta</th></tr></thead><tbody>${v.odalar.map(o => `<tr><td>${esc(o.ad)}</td><td><input type="number" min="0" step="50" value="${o.fiyat}" data-p-fiyat="${o.id}" aria-label="${esc(o.ad)} fiyatı"></td><td><label class="anahtar"><input type="checkbox" ${o.acik ? 'checked' : ''} data-p-acik="${o.id}" aria-label="${esc(o.ad)} satışta"><i></i></label></td></tr>`).join('')}</tbody></table></div>`
        + `<div><h3>Kampanya</h3><div style="display:grid;gap:.6rem;grid-template-columns:1fr 120px auto;align-items:center"><input type="text" value="${esc(v.kampanya.baslik)}" data-p-kb aria-label="Kampanya adı"><input type="number" min="0" max="60" value="${v.kampanya.indirim}" data-p-ki aria-label="İndirim yüzdesi"><label class="anahtar"><input type="checkbox" ${v.kampanya.aktif ? 'checked' : ''} data-p-ka aria-label="Kampanya yayında"><i></i></label></div><input type="text" value="${esc(v.kampanya.metin)}" data-p-km aria-label="Kampanya açıklaması" style="margin-top:.6rem"></div>`
        + `<button class="p-kaydet" type="button" data-p-kaydet>Kaydet ve sitede gör</button><p class="p-not">Değiştirin, kaydedin; fiyatlar ve kampanya “Rezervasyon” ve “Odalar” sayfalarında hemen değişir. Örnekte değişiklikler yalnız bu tarayıcıda saklanır.</p></div>`;
      $('[data-p-kaydet]', pnl).addEventListener('click', () => {
        const odalar = v.odalar.map(o => ({ ...o, fiyat: +$(`[data-p-fiyat="${o.id}"]`, pnl).value || o.fiyat, acik: $(`[data-p-acik="${o.id}"]`, pnl).checked }));
        const kampanya = { baslik: $('[data-p-kb]', pnl).value, metin: $('[data-p-km]', pnl).value, indirim: Math.min(60, Math.max(0, +$('[data-p-ki]', pnl).value || 0)), aktif: $('[data-p-ka]', pnl).checked };
        yaz({ odalar, kampanya });
        toast('Kaydedildi. Rezervasyon sayfasında yeni fiyatları görebilirsiniz.');
      });
    } else {
      const gunler = ['Pazar', 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi'];
      pnl.innerHTML = yan('Randevu takvimi', v.panelMenu || ['Randevu takvimi', 'Çalışma saatleri', 'Duyurular', 'Tedaviler', 'Hastalardan gelen mesajlar'])
        + `<div class="panel-ic"><div><h3>Çalışma saatleri</h3><div style="display:flex;gap:.6rem;align-items:center;flex-wrap:wrap"><input type="text" value="${v.calisma[0]}" data-p-bas style="max-width:90px" aria-label="Açılış"> – <input type="text" value="${v.calisma[1]}" data-p-bit style="max-width:90px" aria-label="Kapanış"></div></div>`
        + `<div><h3>Kapalı günler</h3><div style="display:flex;flex-wrap:wrap;gap:.8rem 1.2rem">${gunler.map((g, i) => `<label style="display:flex;gap:.4rem;align-items:center"><input type="checkbox" data-p-gun="${i}" ${v.kapaliGunler.includes(i) ? 'checked' : ''}> ${g}</label>`).join('')}</div></div>`
        + `<div><h3>${v.seansOrnek ? 'Yeni kampanya' : 'Yeni duyuru'}</h3><input type="text" placeholder="Başlık" data-p-db aria-label="Duyuru başlığı"><textarea rows="3" placeholder="Duyuru metni" data-p-dm style="margin-top:.6rem" aria-label="Duyuru metni"></textarea></div>`
        + `<button class="p-kaydet" type="button" data-p-kaydet>Kaydet ve sitede gör</button><p class="p-not">Kaydettiğinizde online randevu ekranı ve duyurular hemen güncellenir. Örnekte değişiklikler yalnız bu tarayıcıda saklanır.</p></div>`;
      $('[data-p-kaydet]', pnl).addEventListener('click', () => {
        const d = oku();
        d.calisma = [$('[data-p-bas]', pnl).value || v.calisma[0], $('[data-p-bit]', pnl).value || v.calisma[1]];
        d.kapaliGunler = $$('[data-p-gun]', pnl).filter(x => x.checked).map(x => +x.dataset.pGun);
        const db = $('[data-p-db]', pnl).value.trim(), dm = $('[data-p-dm]', pnl).value.trim();
        if (db) { const t = new Date(); d.ekDuyurular = [{ tarih: `${t.getDate()} ${['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'][t.getMonth()]} ${t.getFullYear()}`, baslik: db, metin: dm }, ...(d.ekDuyurular || [])]; $('[data-p-db]', pnl).value = ''; $('[data-p-dm]', pnl).value = ''; }
        yaz(d);
        toast('Kaydedildi. Randevu ve duyurular sayfalarında görebilirsiniz.');
      });
    }
  }
})();
