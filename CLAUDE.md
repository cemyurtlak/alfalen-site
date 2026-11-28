# Alfalen web sitesi (alfalen.com) – yapay zekâ için çalışma notları

Bu klasör **Alfalen'in canlı sitesinin kaynağıdır** (Cem Yurtlak'ın markası). Yapı, Aynur Tümen sitesinin (`Yapay Zeka Projeleri\instagram\websitesi\aynurtumen-php`) PHP mimarisinin sadeleştirilmiş hâlidir.

## Kurallar
- Her zaman **Türkçe** cevap ver. Site şimdilik yalnız Türkçe.
- **İletişim numarası her yerde Cem'in numarası: 0553 453 43 21 (905534534321)** → `app/data/settings.json`.
- **Bot hattı 0544 916 84 83**: yalnız WhatsApp Cloud API bot numarasıdır (`WHATSAPP_PHONE_NUMBER_ID`), sitede gösterilmez.
- **Bütün bildirimler Cem'e gider**: `ASISTAN_BILDIRIM_NUMARASI=905534534321` (sunucudaki `app/ayarlar.env`).
- Her değişiklikten sonra **mobil görünüm** kontrol edilir (~390 px).
- Gizli dosyalar GitHub'a gitmez (`.gitignore`): `app/ayarlar.env`, `app/guncelle_anahtar.php`, `GUNCELLEME_ANAHTARI.txt`. Depo herkese açık olacak; içine anahtar yazılmaz.
- Referans sitelerini (Aynur Tümen, Balkar Otomotiv) göstermek için müşterilerin onayı alınmalı.
- Fiyat, rakam, müşteri adı uydurulmaz.

## Yapı
- Kök = sunucudaki `public_html`. `index.php` her isteği `app/router.php`'ye verir.
- `app/views/pages.php`: sayfa metinleri + `HIZMETLER`, `REFERANSLAR`, `SURECLER`, `SSS` dizileri. Asistanın bilgi kaynağı (`/bilgi`, `bilgi_body()`) bu dizilerden üretilir; hizmet değişince asistan da güncellenir.
- `app/lib/asistan.php` (Claude Haiku 5.5) + `app/lib/whatsapp.php` (Meta Cloud API). Webhook: `GET/POST /api/whatsapp`. Başka numaraya ait webhook mesajları (`metadata.phone_number_id` farklıysa) yok sayılır.
- İletişim formu (`POST /iletisim`): bot hattı ayarlıysa mesaj `Asistan::team()` ile Cem'e WhatsApp bildirimi olarak gider; ziyaretçinin WhatsApp'ı açılmaz. Bot ayarlı değilse ya da gönderilemezse ziyaretçinin WhatsApp'ında Cem'e hazır mesaj açılır. Mesajlar `app/data/messages.json`'a da yazılır, `/yonetim`'de görünür.
- Site sohbeti: `js/sohbet.js` → `POST /api/sohbet` → `Asistan::web()`. Ad + telefon alınınca Cem'e özetli bildirim.
- Ekip (Cem) bot hattına yazınca: "durum" → günün özeti ve bekleyenler, "bitti 4321" → işi kapatır, "aç" → 24 saatlik ücretsiz bildirim penceresini açar, "test …" → asistanı müşteri gibi dener.
- Yazı tipleri yerel (`fonts/`, Poppins), Google'a istek yok. Logo: `images/alfa.webp|png` (şeffaf α), favicon ve paylaşım görseli `images/`.
- Bilgisayarda deneme: `php -S 127.0.0.1:8080 dev-router.php` → http://127.0.0.1:8080

## Güncelleme
GitHub Desktop → Commit → Push (depo: cemyurtlak/alfalen-site, dal: main) → GitHub Actions sunucudaki `guncelle.php`'yi anahtarla çağırır → dosyalar güncellenir (hiçbir dosya silinmez; ayarlar, mesajlar, konuşmalar korunur). Ayrıntı: `KURULUM.md`.
