# Alfalen sitesini yayına alma (bir kerelik)

## 1. Alan adı
- alfalen.com'u al (Cloudflare ya da Hostinger). Cloudflare'den alınırsa DNS Cloudflare'de yönetilir:
  - `A` kaydı: `@` → Hostinger'daki sitenin IP adresi (hPanel > Web siteleri > alfalen.com > Plan ayrıntıları), **Proxy kapalı (gri bulut)**
  - `CNAME` kaydı: `www` → `alfalen.com`, Proxy kapalı
  - SSL sertifikası Hostinger'da çıktıktan sonra istersen proxy açılabilir (SSL modu: Full).

## 2. Hostinger'da site
1. hPanel > Web siteleri > **Site oluştur / Web sitesi ekle** > "Boş PHP/HTML sitesi" > alan adı `alfalen.com` (Premium paketteki son boş yer). Diğer sitelere dokunulmaz.
2. Dosya Yöneticisi > `domains/alfalen.com/public_html/` > `alfalen-ilk-kurulum.zip`'i yükle > **Çıkart**. `index.php`, `app/`, `css/`… doğrudan `public_html` içinde olmalı. Varsayılan `default.php` silinebilir.
3. `app/AYARLAR-ORNEK.txt`'nin kopyasını `app/ayarlar.env` adıyla oluştur ve doldur (en azından `ADMIN_PASSWORD`). Hostinger editöründe kaydettikten sonra sağ üstteki **Dağıt**'a da bas.
4. PHP yapılandırması: PHP 8.2 ya da 8.3 (`curl`, `intl`, `zip` açık; varsayılan olarak açıktır).
5. Güvenlik > SSL: ücretsiz sertifika + "HTTPS'i zorla".
6. (İsteğe bağlı) Gelişmiş > Cron İşleri, 15 dakikada bir: `/usr/bin/php /home/KULLANICI/domains/alfalen.com/public_html/app/cron.php`

## 3. Otomatik güncelleme (GitHub)
1. GitHub Desktop > File > Add local repository > `C:\Users\Cem\Desktop\AlfalenWeb` > "create a repository" > Create.
2. **Publish repository** > Name: `alfalen-site` > "Keep this code private" işaretini **kaldır** (sunucu depoyu şifresiz indiriyor; gizli dosyalar zaten .gitignore'da).
3. github.com/cemyurtlak/alfalen-site > Settings > Secrets and variables > Actions:
   - **Secret** `GUNCELLEME_ANAHTARI` = `GUNCELLEME_ANAHTARI.txt` dosyasındaki tek satır.
   - Alan adı henüz yönlenmediyse **Variable** `YEDEK_ADRES` = Hostinger'ın geçici adresi (ör. `https://xxx.hostingersite.com`).
4. Actions > "Siteyi guncelle" > Run workflow → çıktının sonunda **BİTTİ ✓** görünmeli.
- Bundan sonra: değiştir → Commit to main → Push origin → ~30 saniyede site güncellenir.

## 4. WhatsApp bot hattı (0544 916 84 83) ve yapay zekâ
- `app/ayarlar.env`: `WHATSAPP_TOKEN`, `WHATSAPP_PHONE_NUMBER_ID` (0544'ün kimliği), `WHATSAPP_VERIFY_TOKEN` (kendin uydurduğun bir kelime), `WHATSAPP_APP_SECRET`, `ANTHROPIC_API_KEY`. `ASISTAN_BILDIRIM_NUMARASI=905534534321` hazır.
- Meta > WhatsApp > Yapılandırma > Webhook: `https://alfalen.com/api/whatsapp`, doğrulama belirteci = `WHATSAPP_VERIFY_TOKEN`, `messages` aboneliği açık.
- **Dikkat:** Meta'da webhook adresi uygulama başınadır. 0544 numarası Aynur Tümen'in asistanıyla aynı Meta uygulamasındaysa, iki numaranın mesajları tek adrese gider. En temizi Alfalen için ayrı bir Meta uygulaması (ya da 0544'ün bulunduğu WhatsApp hesabı için ayrı webhook adresi). Alfalen kodu başka numaranın mesajlarını zaten yok sayar.
- Bildirimlerin 24 saat dışında da gelmesi için: Cem'in numarasından bot hattına günde bir kez "aç" yazmak yeterli (ya da Meta'da onaylı bir şablon → `WA_SABLON_BILDIRIM`).
- Ayarlar girilmeden de site çalışır: sohbet penceresi yerine WhatsApp butonu görünür, iletişim formu Cem'e hazır WhatsApp mesajı olarak açılır.
