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
    v.islemler.forEach(([ad, dk]) => { const b = document.createElement('button'); b.type = 'button'; b.innerHTML = `${esc(ad)} <small>· ${dk} dk</small>`; b.onclick = () => { sec.islem = [ad, dk]; bas(islemEl, b); saatleri(); }; islemEl.appendChild(b); });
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
      tamam.innerHTML = `<h3>Randevunuz oluşturuldu</h3><p>${ozet.innerHTML}</p><p>Randevudan bir gün önce SMS ile hatırlatma gönderilir. (Örnek sitede randevu kaydedilmez; gerçek sitede kliniğin takvimine ve WhatsApp’ına düşer.)</p>`;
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
    if (v.odalar) {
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
      pnl.innerHTML = yan('Randevu takvimi', ['Randevu takvimi', 'Çalışma saatleri', 'Duyurular', 'Tedaviler', 'Hastalardan gelen mesajlar'])
        + `<div class="panel-ic"><div><h3>Çalışma saatleri</h3><div style="display:flex;gap:.6rem;align-items:center;flex-wrap:wrap"><input type="text" value="${v.calisma[0]}" data-p-bas style="max-width:90px" aria-label="Açılış"> – <input type="text" value="${v.calisma[1]}" data-p-bit style="max-width:90px" aria-label="Kapanış"></div></div>`
        + `<div><h3>Kapalı günler</h3><div style="display:flex;flex-wrap:wrap;gap:.8rem 1.2rem">${gunler.map((g, i) => `<label style="display:flex;gap:.4rem;align-items:center"><input type="checkbox" data-p-gun="${i}" ${v.kapaliGunler.includes(i) ? 'checked' : ''}> ${g}</label>`).join('')}</div></div>`
        + `<div><h3>Yeni duyuru</h3><input type="text" placeholder="Başlık" data-p-db aria-label="Duyuru başlığı"><textarea rows="3" placeholder="Duyuru metni" data-p-dm style="margin-top:.6rem" aria-label="Duyuru metni"></textarea></div>`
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
