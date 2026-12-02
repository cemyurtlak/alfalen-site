# Geliştirme Günlüğü – alfalen.com

(En yeni aşama en üstte. Bu dosyadan önceki işler `CLAUDE.md` notlarında ve git geçmişindedir.)

---

## Aşama 1 – Referanslara Hedef Danışmanlık eklendi (03.12.2026)
**İstek:** Cem: hedefsurdurulebilir.com'u da kendisi yaptı; alfalen.com/referanslar sayfasına eklensin. Yükseliş Koleji yeni sitesi canlıya geçince o da eklenecek. Ayrıca yaptığı sitelerin alt bilgisine Alfalen bağlantısı istendi (o işler müşteri sitelerinin kendi klasörlerinde).

**Yapılanlar:**
- `app/views/pages.php`: `REFERANSLAR`'a üçüncü kayıt "Hedef Danışmanlık · Sürdürülebilirlik danışmanlığı · https://www.hedefsurdurulebilir.com" ve kısa açıklama (Wix'ten taşınan site, site içi yapay zekâ asistanı, başvuru formları ve yönetim paneli, hizmet sayfaları, dijital kartvizit). `ref_vitrin()` görsel eşlemesine `ref-hedef` eklendi. Asistanın bilgi kaynağı ve /llms.txt referansları bu diziden okuduğu için kendiliğinden güncellenir.
- `images/ref-hedef.webp` (1200×549): HedefWeb'in kendi test ekran görüntüsünden (`test_ekranlari/ana-1366.jpg`), "Deneme sürümü" şeridi kırpılarak.
- 4 yeni metnin EN, RU, DE, ES, FR, AR çevirileri `app/locales/*.json`'a eklendi. `tools/ceviri-denetim.php` AYNI listesine "Hedef Danışmanlık" ve "hedefsurdurulebilir.com" eklendi.
- Kayıt kuralı için bu dosya açıldı; `CLAUDE.md`'ye kayıt ve referans notları eklendi.

**Değişen dosyalar:** app/views/pages.php, app/locales/{en,ru,de,es,fr,ar}.json, images/ref-hedef.webp (yeni), tools/ceviri-denetim.php, CLAUDE.md, GELISTIRME_GUNLUGU.md (yeni)

**Test durumu:** `php tools/ceviri-denetim.php` → 6 dilde 0 eksik. Yerel sunucuda /referanslar, /en/referanslar, /ar/referanslar 200; 1366 ve 390 px'te yatay taşma yok, Arapçada sağdan sola düzgün. Yayın için Cem GitHub Desktop'ta Commit + Push yapar.
