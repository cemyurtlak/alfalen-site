// Yönetim: işletme bulucu taraması ve site kontrolü (sırayla, tek tek istek; sunucu zaman aşımına düşmesin)
(() => {
  const form = document.querySelector('[data-tara]');
  const post = (url, body) => fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body || {}), credentials: 'same-origin' }).then(r => r.json());
  if (form) {
    const log = form.querySelector('[data-log]');
    const tahmin = form.querySelector('[data-tahmin]');
    const secili = ad => [...form.querySelectorAll(`input[name="${ad}"]:checked`)].map(i => i.value);
    const guncelle = () => { const n = secili('sektor').length * secili('bolge').length; tahmin.textContent = n ? `${n} arama · en çok ${n * 3} Google isteği` : ''; };
    form.addEventListener('change', guncelle);
    form.querySelector('[data-hepsi]').addEventListener('click', () => { form.querySelectorAll('input[name="bolge"]').forEach(i => { i.checked = true; }); guncelle(); });
    form.addEventListener('submit', async e => {
      e.preventDefault();
      const isler = secili('sektor').flatMap(s => secili('bolge').map(b => [s, b]));
      if (!isler.length) { alertYok(); return; }
      const btn = form.querySelector('button[type=submit]');
      btn.disabled = true; log.hidden = false; log.textContent = '';
      let yeni = 0;
      for (const [i, [sektor, bolge]] of isler.entries()) {
        log.textContent += `${i + 1}/${isler.length} ${sektor} · ${bolge} … `;
        try {
          const r = await post('/yonetim/isletmeler/tara', { sektor, bolge });
          if (r.hata) { log.textContent += `HATA: ${r.hata}\n`; if (/sınır|anahtar|ayarlı|403|400/.test(r.hata)) break; continue; }
          yeni += r.yeni; log.textContent += `${r.toplam} sonuç, ${r.yeni} yeni\n`;
        } catch (err) { log.textContent += 'bağlantı hatası\n'; }
        log.scrollTop = log.scrollHeight;
      }
      log.textContent += `\nBitti. Toplam ${yeni} yeni işletme. Sayfa yenileniyor…`;
      setTimeout(() => location.reload(), 1500);
    });
    function alertYok() { log.hidden = false; log.textContent = 'En az bir sektör ve bir bölge seçin.'; }
    guncelle();
  }
  const kb = document.querySelector('[data-kontrol]');
  if (kb) kb.addEventListener('click', async () => {
    const out = document.querySelector('[data-kontrol-log]');
    kb.disabled = true; let top = 0;
    for (;;) {
      const r = await post('/yonetim/isletmeler/kontrol').catch(() => ({ hata: 1 }));
      if (r.hata || !r.kontrol) break;
      top += r.kontrol; out.textContent = `${top} site kontrol edildi, ${r.kalan} kaldı…`;
      if (!r.kalan) break;
    }
    out.textContent = `${top} site kontrol edildi. Sayfa yenileniyor…`;
    setTimeout(() => location.reload(), 1200);
  });
  // Satır düzenleme: durum, geç, not
  document.querySelectorAll('[data-duzen]').forEach(f => f.addEventListener('submit', async e => {
    e.preventDefault();
    const out = f.querySelector('[data-durum-log]');
    out.textContent = 'Kaydediliyor…';
    const r = await post('/yonetim/isletmeler/guncelle', { id: f.dataset.duzen, site_durum: f.site_durum.value, gec: f.gec.checked, not: f.not.value }).catch(() => ({ hata: 'bağlantı hatası' }));
    out.textContent = r.tamam ? 'Kaydedildi' : (r.hata || 'Hata');
    if (r.tamam) { const tr = f.closest('tr'); tr.classList.toggle('gecildi', f.gec.checked); const et = tr.querySelector('[class^=etiket-]'); et.className = 'etiket-' + r.site_durum; et.textContent = r.ad; }
  }));
})();
