# Alfalen web sitesi (alfalen.com) – yapay zekâ için çalışma notları

Bu klasör **Alfalen'in canlı sitesinin kaynağıdır** (Cem Yurtlak'ın markası). Yapı, Aynur Tümen sitesinin (`Yapay Zeka Projeleri\instagram\websitesi\aynurtumen-php`) PHP mimarisinin sadeleştirilmiş hâlidir.

## Kurallar
- Her zaman **Türkçe** cevap ver.
- **Site 7 dilli**: Türkçe (kök `/`, x-default), `/en`, `/ru`, `/de`, `/es`, `/fr`, `/ar` (Arapça sağdan sola). **Yeni bir metin ya da sayfa eklenince bütün dillere çevirisi de eklenir** ve mobil görünüm her dilde kontrol edilir (özellikle Arapça).
- **İletişim numarası her yerde Cem'in numarası: 0553 453 43 21 (905534534321)** → `app/data/settings.json`.
- **Bot hattı 0544 916 84 83**: yalnız WhatsApp Cloud API bot numarasıdır (`WHATSAPP_PHONE_NUMBER_ID`), sitede gösterilmez.
- **Bütün bildirimler Cem'e gider**: `ASISTAN_BILDIRIM_NUMARASI=905534534321` (sunucudaki `app/ayarlar.env`).
- Her değişiklikten sonra **mobil görünüm** kontrol edilir (~390 px).
- Gizli dosyalar GitHub'a gitmez (`.gitignore`): `app/ayarlar.env`, `app/guncelle_anahtar.php`, `GUNCELLEME_ANAHTARI.txt`. Depo herkese açık olacak; içine anahtar yazılmaz.
- Referans sitelerini (Aynur Tümen, Balkar Otomotiv) göstermek için müşterilerin onayı alınmalı.
- Fiyat, rakam, müşteri adı uydurulmaz.
- **Kayıt:** her değişiklik `GELISTIRME_GUNLUGU.md`'ye yeni aşama olarak (en yeni en üstte) yazılır. Kök .md dosyaları sunucuya gitmez (guncelle.php atlar, .htaccess engeller).
- **Referanslar** (`REFERANSLAR` + `ref_vitrin()` görsel eşlemesi + `images/ref-*.webp` 1200×549 + 6 dil çevirisi + `tools/ceviri-denetim.php` AYNI listesi): Yükseliş Koleji Antalya (en başta, Aşama 21), Aynur Tümen, Balkar Otomotiv, Hedef Danışmanlık. Görseller canlı ana sayfanın 1200×549 ekran görüntüsü (açılır pencere, duyuru şeridi ve yüzen düğmeler gizlenerek).
- **Spam kalkanı** (`app/lib/spam.php`, diğer sitelerle aynı dosya; değişirse hepsine kopyalanır): iletişim formunda kural + Claude sınıflandırması; spam WhatsApp bildirimi göndermez, cemyurtlak@gmail.com'a e-posta gider; IP özeti 30 gün engellenir, /yonetim'de "Spam değil" (engel kalkar, metin yapay zekâya gerçek-mesaj örneği olur).
- Tanıtım metinlerinde **"stüdyo" kelimesi kullanılmaz** (Cem'in stüdyosu yok); "yazılım çözümleri", "yazılım firması" denir.
- Cem'in yaptığı müşteri sitelerinin alt bilgisinde "Web tasarım: Alfalen" imzası var (`?utm_source=<site>&utm_medium=footer`); bağlantı metni yalnız marka adı.
- Sosyal medya danışmanlığı sitede ve asistanda yalnız GENEL anlatılır (yapay zekâ ile analiz eden sistemi biz kuruyoruz); kişinin kendi başına uygulayabileceği yöntem/araç ayrıntısı verilmez.

## Yapı
- Kök = sunucudaki `public_html`. `index.php` her isteği `app/router.php`'ye verir.
- `app/views/pages.php`: sayfa metinleri + `HIZMETLER`, `REFERANSLAR`, `SURECLER`, `SSS` dizileri. Asistanın bilgi kaynağı (`/bilgi`, `bilgi_body()`) bu dizilerden üretilir; hizmet değişince asistan da güncellenir.
- `app/lib/asistan.php` (Claude Haiku 5.5) + `app/lib/whatsapp.php` (Meta Cloud API). Webhook: `GET/POST /api/whatsapp`. Başka numaraya ait webhook mesajları (`metadata.phone_number_id` farklıysa) yok sayılır.
- İletişim formu (`POST /iletisim`): bot hattı ayarlıysa mesaj `Asistan::team()` ile Cem'e WhatsApp bildirimi olarak gider; ziyaretçinin WhatsApp'ı açılmaz. Bot ayarlı değilse ya da gönderilemezse ziyaretçinin WhatsApp'ında Cem'e hazır mesaj açılır. Mesajlar `app/data/messages.json`'a da yazılır, `/yonetim`'de görünür.
- Site sohbeti: `js/sohbet.js` → `POST /api/sohbet` → `Asistan::web()`. Ad + telefon alınınca Cem'e özetli bildirim.
- Ekip (Cem) bot hattına yazınca: "durum" → günün özeti ve bekleyenler, "bitti 4321" → işi kapatır, "aç" → 24 saatlik ücretsiz bildirim penceresini açar, "test …" → asistanı müşteri gibi dener.
- Sol altta WhatsApp + Instagram düğmeleri (`.sosyal-fab`, Aşama 22); Instagram düğmesi `settings.json` → `social.instagram` doluysa görünür.
- Yazı tipleri yerel (`fonts/`), Google'a istek yok. Logo: `images/alfa.webp|png` (şeffaf α), favicon ve paylaşım görseli `images/`.
- **Paket örnek siteleri** (`app/views/demolar.php`, içerik `app/demolar/<slug>.php`, tasarım `css/demo/ortak.css` + `css/demo/<slug>.css`, `js/demo.js`, görseller `images/demo/`, yazı tipleri `fonts/demo/` + `app/demolar/_fontlar.json`): her paket için otel/restoran/diş hekimi/otomotiv örneği (dinamikte ayrıca hastane ve okul), adres `/ornek/<slug>[/<sayfa>]`, yalnız Türkçe, `noindex`. Eşleme `DEMO_HARITA` sabitinde; Fiyatlar sayfasında her paketin altında “Örnek tasarımlar” bağlantıları (yeni sekme) ve `/ornek-siteler` listesi buradan üretilir. Dinamik örneklerde (Lavanta Koy, Lumen) panel `/ornek/<slug>/panel`; değişiklikler yalnız ziyaretçinin tarayıcısında (localStorage) saklanır. Örnek sitelerde "uydurma" gibi ifadeler kullanılmaz; üstte yalnız "Örnek site · paket adı · fiyat" şeridi olur. Telefon/WhatsApp düğmeleri örnekte yalnız bilgi kutusu gösterir. Dinamik örneklerin hepsinde sağ altta site içi yapay zekâ asistanı vardır (dinamik pakette hediye): site dosyasında `'asistan' => [selam, [hazır cevaplar]]`, uç `POST /api/ornek-asistan` → `Ornek::genel()` (izinli siteler `Ornek::GENEL`; sitenin sayfa metinleri `app/data/ornek-bilgi-<slug>.txt` önbelleğine çıkarılır, gitignore'da). Otomotiv: araç listesi tek kaynak `app/demolar/_araclar.php` (`d_araclar()`, `d_arac_kartlari()`, bölüm tipi `ilanlar` = filtreli liste + ayrıntı penceresi); Atlas panelinde sahibinden.com senkron kutusu (örnekte temsili). Asistana tarayıcıdan yalnız fiyat ve satıldı bilgisi gider, araç bilgileri sunucudaki listeden. Hastane asistanı teşhis koymaz, acil belirtide 112'ye yönlendirir (Ornek::genel içindeki kurallar korunmalı). Örnek görseller Gemini'de üretildi; öğrenci/kişi yüzü yok. Fiyatlar sayfasında dinamik paketin Otomotiv bağlantısının üstüne gelince sahibinden.com Chrome eklentisi notu çıkar (`.ipucu`).
- **Örnek siteler** (`app/views/ornekler.php`, `app/lib/ornek.php`): `/ornek-siteler` 7 dilli liste sayfası (üst menüde "Örnek siteler" sekmesi; Hizmetler, ana sayfa fiyat bölümü ve Fiyatlar'dan bağlantı). Demolar uydurma işletmedir, `noindex`, kendi tasarımıyla `layout()` dışında üretilir, yalnız Türkçe + İngilizce (`/en/ornek/...`; diğer dil önekleri İngilizce açılır). Üstte sarı "Örnek site" şeridi ve paket adı zorunlu. Restoran: `/ornek/restoran` (Pupa Balık & Meze) — paket servis YOK; asistan masadan sipariş (masadaki QR `?masa=N` açar, ad/telefon istenmez) ve rezervasyon alır. Menü tek kaynak `RESTORAN` sabiti; `POST /api/ornek-sohbet` → `Ornek::restoran()`: kişisel veri sunucuda tutulmaz, sepet tutarını menü hesaplar. Harcama: demonun kendi aylık tavanı `ORNEK_AYLIK_TAVAN_USD` (varsayılan 1,5 $; asıl asistanın tavanından ayrı sayılır) + adres başına günde 40 / dakikada 8, toplam günde 600 mesaj (`app/data/ornek-sinir.json`). Demo bağlantıları yeni sekmede açılır. Sayfada "uydurma" kelimesi kullanılmaz. Yeni demo (otel/okul/şirket) eklenince `ORNEKLER` listesine ve `bilgi_body()` "Örnek siteler" paragrafına eklenir.
- Bilgisayarda deneme: `php -S 127.0.0.1:8080 dev-router.php` → http://127.0.0.1:8080

## Çok dil ve SEO (Balkar/Aynur derslerine göre)
- `app/lib/i18n.php`: sayfalar Türkçe üretilir; `I18n::translateHtml` metinleri `app/locales/<dil>.json` sözlüğünden çevirir, iç bağlantılara dil önekini ekler. PHP içindeki metinler (başlık, açıklama, WhatsApp hazır mesajı, JSON-LD) `t()` ile çevrilir. Çevrilmeyecek bölüm: `<!--i18n-off-->…<!--i18n-on-->`; önek eklenmeyecek bağlantı: `href="@@/…"`.
- **Denetim**: `php tools/ceviri-denetim.php` → her dilde eksik çeviri 0 olmalı (eksik metin Türkçe görünür). `php tools/ceviri-denetim.php topla` çevrilecek tüm Türkçe metinleri listeler.
- Tarayıcı diline göre **yönlendirme yok**; kök adres Türkçe içerik verir. `/tr/...` → 301 köke, `www` → 301, sondaki `/` → 301.
- Bilinmeyen adres ve dil önekli iç adresler (`/en/bilgi`, `/en/api`…) gerçek **404** döner.
- Her sayfada self-canonical + 7 dil `hreflang` + `x-default`; KVKK, `/bilgi`, 404 `noindex, follow` ve site haritasında yok.
- `sitemap.xml`: `SITE_HARITASI` (pages.php) × 7 dil, `xhtml:link` karşılıkları ve `lastmod`. **Yeni sayfa eklenince `SITE_HARITASI`'na da eklenir.**
- Konu sayfaları: `/whatsapp-asistani`, `/instagram-asistani` (Instagram yorum→DM + DM asistanı; +7.500 TL + KDV, WhatsApp asistanıyla 12.500), `/sosyal-medya-danismanligi`, `/egitici-oyun-tasarimi`, `/proje-danismanligi` (aramalarda doğrudan bulunmak için; FAQPage verisiyle).
- Yazı tipi: Poppins (Latin) + aynı ad altında Montserrat (Kiril) ve Cairo (Arapça), hepsi yerel.
- Yapay zekâ aramaları: `/llms.txt` asistanın bilgi kaynağından (`bilgi_body()`) otomatik üretilir (hizmet/fiyat değişince kendiliğinden güncellenir). IndexNow: anahtar `app/indexnow-key.php`, doğrulama `/<anahtar>.txt` (router); guncelle.php site haritası değiştiyse adresleri Bing'e bildirir (durum `app/data/indexnow-son.txt`). Bing Webmaster Tools'a Search Console'dan aktarıldı, site haritası gönderildi; Brave'e ana sayfa bildirildi.
- Google Search Console: alfalen.com alan adı mülkü, Hostinger DNS'teki `google-site-verification` TXT kaydıyla doğrulanır — **bu kayıt asla silinmez**.

## Güncelleme
GitHub Desktop → Commit → Push (depo: cemyurtlak/alfalen-site, dal: main) → GitHub Actions sunucudaki `guncelle.php`'yi anahtarla çağırır → dosyalar güncellenir (hiçbir dosya silinmez; ayarlar, mesajlar, konuşmalar korunur). Ayrıntı: `KURULUM.md`.

## Instagram yorum → DM (@alfalen.web, Aşama 24)
- `app/lib/instagram.php` + kurallar `app/ig-kurallar.json` (kelime → DM metni + yorum cevapları; `bildir` → Cem'e WhatsApp). Yorumlar taranır (ziyaretlerde en çok 2 dk'da bir, cron.php, `/api/ig-tara?k=`), webhook `/api/instagram` hazır. Meta kuralı: yorum başına tek özel yanıt, yorumdan sonra 7 gün içinde. Yönetim: `/yonetim/instagram`.
- DM'lerdeki bağlantılar `/rehber/<slug>` sayfalarına gider (`app/views/rehber.php`, `REHBERLER`). **Rehberler kalıcı bölüm ve 7 dilli** (Aşama 25): alt bilgide "Rehberler" bağlantısı, `SITE_HARITASI`'nda her dilde, metinler `app/locales/*.json`'da (denetim aracı rehberleri de tarar). Yeni rehber eklenince: REHBERLER + `rehber_<slug>()` + SITE_HARITASI + 6 dil çevirisi + Instagram kuralı + Search Console'da site haritası gönderimi ve yeni adres için dizine ekleme isteği. Paragraf içinde `<b>` gibi satır içi etiket kullanılmaz (çeviri parçalara bölünür).
- Ayarlar ayarlar.env'de: IG_TOKEN, IG_USER_ID, IG_TARAMA_ANAHTARI (token ve anahtar sohbete/GitHub'a yazılmaz).
- **Aşama 26** (`app/lib/igotomat.php`): `IgDm` gelen DM'lere asistanla cevap verir (anahtar kelime → rehber; Cem elle yazınca 12 saat susar; devir → WhatsApp bildirimi), `IgDm::yorumCevap` soru içeren yorumlara kısa cevap yazar, `IgYayin` `app/ig-plan.json` takvimini zamanı gelince yayınlar (medya `/ig-medya/<id>/`, git'e girmez, `/yonetim/instagram`'dan yüklenir; `kapali: true` olan yayınlanmaz). Kapatma anahtarları: IG_DM_ASISTAN=0, IG_YORUM_ASISTAN=0, IG_YAYIN=0. Yayın için token'da instagram_business_content_publish izni gerekir.
- Rehberler iki dosyada: `rehber.php` (ilk 4 + REHBERLER sabiti, liste ve stil) ve `rehber2.php` (Aşama 26'daki 8 rehber + Aşama 34 `google-ayarlari`, Instagram kelimesi AYAR). Instagram içerik dili: Cem'in isteğiyle ön görüşme için "ücretsiz" yazılmaz; videolarda arka plan müziği kullanılmaz (Instagram'ın kendi müziği eklenir); video konusu Cem'le önceden netleştirilir.

## İşletme bulucu (/yonetim/isletmeler)
- Google Places API (New) Text Search ile Antalya'da sektör × bölge taraması; web sitesi olmayan / yalnız sosyal medya ya da rezervasyon sayfası olan / sitesi açılmayan işletmeleri listeler. Mesaj GÖNDERMEZ.
- Anahtar: ayarlar.env → `GOOGLE_PLACES_KEY` (git'e girmez). Aylık 950 istek tavanı (Google'ın aylık 1.000 ücretsiz Text Search Enterprise isteğinin altında); sayaç data/isletme-kullanim.json.
- Kayıtlar data/isletmeler.json (git'e girmez). CSV indirme Excel uyumlu (UTF-8 BOM, `;`).
- Ek yapay zekâ API'si kullanılmaz; yorumlama Cem ile sohbette yapılır.

- Instagram paylaşım takvimi (Aşama 27): 45 gönderi; `a..` ön ekliler yapay zekâ bilgi serisi, `s01` Instagram asistanı tanıtımı. Yapay zekâ bilgi gönderilerinde menü/ayar adları ve araç yetenekleri resmî yardım sayfalarından doğrulanmadan yazılmaz (Cem: “doğru ve işe yarar olsun”).
- Videolar (Aşama 29, Cem kuralı): sessiz video yok — her videoda ElevenLabs seslendirmesi (ikinci hesap "ikinci elevlabs") + altyazı; arka plan müziği yok. Konu ve metin önce Cem'le netleşir.
- Yönetim /yonetim/instagram (Aşama 30): sekmeler #plan / #kurallar / #islemler; görüntüleyici (video + tam boy görsel); "Sil" = durum `silindi` + medya dosyaları silinir (plan dosyasından çıkarılmaz).
- Video metinleri (Aşama 32, Cem kuralı): "gece saat 1/2" gibi saatli kalıp girişler ve yapmacık kapanış cümleleri yok; konsept önce internetten araştırılır (tutan formatlar, gerçek rakam/kaynak), aynı format üst üste tekrarlanmaz.
