# Geliştirme Günlüğü – alfalen.com

(En yeni aşama en üstte. Bu dosyadan önceki işler `CLAUDE.md` notlarında ve git geçmişindedir.)

---

## Aşama 9 – Örnek sitelerde iletişim bölümü: yazılar solda, harita sağda (13.12.2026)
**İstek:** Cem: "Yer sorun", "Masa ayırtın" gibi iletişim bölümlerinde harita aşağı kaymış görünüyor; yazılar solda, harita sağda, dikeyde ortalı olsun.

**Yapılanlar:** Formsuz iletişim bölümlerinde başlık ve açıklama sol sütuna alındı; sol sütun ve harita yan yana, dikeyde ortalı. Harita yüksekliği sabitlendi (masaüstü 320–440 px, mobil 300 px). Mobilde tek sütun: yazılar üstte, harita altta. Formlu iletişim sayfaları (kurumsal/dinamik) değişmedi.

**Değişen dosyalar:** app/views/demolar.php, css/demo/ortak.css, GELISTIRME_GUNLUGU.md

**Test durumu:** Sardunya ve Çınaraltı masaüstünde, Nane mobilde (390 px) kontrol edildi.

## Aşama 8 – Her paket için örnek siteler: otel, restoran, diş hekimi (13.12.2026)
**İstek:** Cem: Fiyatlar sayfasında 10 bin, 20 bin ve 30 bin TL paketlerinin altında otel, restoran ve diş hekimi için örnekler olsun; tıklanınca yeni sekmede açılsın. Amatör demo değil, önceki müşteri siteleri kadar profesyonel olsun; "uydurma" gibi garip yazılar olmasın.

**Yapılanlar:**
- 8 yeni örnek site (restoran dinamik örneği mevcut Pupa):
  - Tanıtım sayfası (tek sayfa): Sardunya Pansiyon (Kaleiçi), Çınaraltı Ocakbaşı (Muratpaşa), Nane Diş Muayenehanesi (Konyaaltı).
  - Kurumsal web sitesi (5–6 sayfa, formlu): Kordon Butik Otel (Konyaaltı), Fesleğen Bistro (Lara; menü, özel günler formu), Mavi Lale Ağız ve Diş Sağlığı Polikliniği (tedaviler, hasta rehberi, randevu talebi).
  - Dinamik web sitesi: Lavanta Koy Otel (Kemer; tarih seçip müsaitlik ve toplam fiyat, kampanya, yönetim paneli), Lumen Diş Kliniği (Lara; online randevu: işlem–gün–saat, duyurular, yönetim paneli).
- Her sitenin kendi renkleri, yazı tipleri (yerel woff2) ve imza ayrıntıları var; ortak iskelet: menü, mobil menü, kaydırınca beliren bölümler, galeri büyütme, formlar, Google harita.
- Fotoğraflar Cem’in Gemini hesabıyla üretildi (her site için bir kapak + dört fotoğraf).
- Dinamik örneklerde panelde yapılan değişiklik (fiyat, satışta, kampanya; çalışma saati, kapalı gün, duyuru) siteye anında yansır; örnekte yalnız ziyaretçinin tarayıcısında saklanır.
- Fiyatlar sayfası (ve ana sayfadaki fiyat bölümü): her paketin altında "Örnek tasarımlar: Otel · Restoran · Diş hekimi" bağlantıları, yeni sekmede.
- `/ornek-siteler` yeniden düzenlendi: paket paket 9 örnek, yeni sekmede açılır (7 dil).
- Asistanın bilgi kaynağına (bilgi_body) örnek sitelerin listesi eklendi.

**Değişen dosyalar:** app/views/demolar.php (yeni), app/demolar/*.php + _fontlar.json (yeni), css/demo/*.css (yeni), js/demo.js (yeni), fonts/demo/* (yeni), images/demo/* (yeni), app/views/ornekler.php, app/views/pages.php, app/router.php, app/bootstrap.php, css/site.css, app/locales/{en,ru,de,es,fr,ar}.json, CLAUDE.md, GELISTIRME_GUNLUGU.md

**Test durumu:** Çeviri denetimi 6 dilde 0 eksik. 9 örneğin bütün sayfaları 200; olmayan sayfa 404. Masaüstü (1366) ve mobil (390) ekran görüntüleri kontrol edildi; Lavanta müsaitlik/fiyat ve panel, Lumen online randevu çalışıyor, konsolda hata yok. Fiyatlar sayfası TR masaüstü ve AR mobilde kontrol edildi.

## Aşama 7 – Restoran demosu: masadan sipariş + rezervasyon, daha hareketli tasarım, demo harcama tavanı (11.12.2026)
**İstek:** Cem: hazır cevap düğmelerinin bir kısmı görünmüyor; balık restoranları genelde kurye hizmeti vermez, sipariş restoran içi gibi olsun; site daha hareketli olsun, gereksiz boşluklar kalksın; çok mesajla Claude bütçesi bitebilir mi; şeritteki "Bu, Alfalen’in hazırladığı uydurma bir restoranın sitesidir." yazısı kalksın; örnek siteler yeni sekmede açılsın.

**Yapılanlar:**
- Kavram: paket servis kaldırıldı. Asistan iki iş yapar: **masadan sipariş** (masadaki QR `?masa=N` ile açılır, asistan masa numarasını bilir ve kendiliğinden açılır; ad/telefon istenmez; "mutfağa iletildi" kartı) ve **rezervasyon** (tarih, saat, kişi, ad, telefon, not; özet + onay). "Bilgilerimi hatırla" artık yalnız rezervasyonda ad + telefon için. Paket servis sorulursa olmadığını söyleyip masa ayırtmayı önerir. Sunucu "tamam"ı yalnız gerekli bilgiler varsa kabul eder.
- Hazır cevap düğmeleri alt satıra kayıyor (hepsi görünür).
- Hareket: kahramanda tek açılış sahnesi (başlık satırları yükselir, görsel kemer biçiminde açılır), sarı kayan şerit (yemek adları), öne çıkan yemek kartlarında kalkma + yakınlaşma ve "+" düğmesi, kampanya kartlarında kalkma, menü sekmesi değişince satırlar sırayla gelir, "+ Ekle"de "Eklendi ✓" ve asistan düğmesinde zıplayan sipariş sayısı, haritada nabız atan işaret, bölümler kaydırınca belirir. "Hareketi azalt" ayarında hepsi kapalı.
- Bölüm boşlukları küçültüldü.
- Şerit cümlesi kaldırıldı; şeritte yalnız "Örnek site · Dinamik web sitesi + site içi yapay zekâ asistanı". Sayfadaki "uydurma" ifadeleri kaldırıldı ("Fiyatlar örnektir.").
- `/ornek-siteler`: demo bağlantıları yeni sekmede açılır; metinler masadan sipariş/rezervasyona göre güncellendi (7 dil). Kart görselleri yenilendi.
- Harcama güvenliği: demonun kendi aylık tavanı (`ORNEK_AYLIK_TAVAN_USD`, varsayılan 1,5 $) asıl asistanın tavanından ayrı ölçülür (`Asistan::harcanan()` farkı); dolunca demo "çok yoğun" der, sitenin asıl asistanı etkilenmez. Günlük sınırlar: adres başına 40, dakikada 8, toplam 600. Cevap üst sınırı 700 token.

**Değişen dosyalar:** app/views/ornekler.php, app/lib/ornek.php, app/lib/asistan.php, js/ornek-restoran.js, css/ornek-restoran.css, images/ornek/ornek-restoran-kart.webp, images/ornek/ornek-restoran-en-kart.webp, app/views/pages.php, app/locales/{en,ru,de,es,fr,ar}.json, CLAUDE.md, GELISTIRME_GUNLUGU.md

**Test durumu:** Çeviri denetimi 6 dilde 0 eksik. Sahte Claude API ile mobilde uçtan uca: rezervasyon (özet → hatırla → onay kartı), QR masa (`?masa=3`) ile asistanın kendiliğinden açılması, "+ Ekle" → masa siparişi → mutfak kartı; düğmeler alt satıra kayıyor; demo harcama sayacı yazılıyor. Konsolda hata yok.

## Aşama 6 – Örnek siteler: restoran demosu ve yapay zekâyla sipariş (11.12.2026)
**İstek:** Cem: Ana sayfadaki Sky Hotel yalnızca bir telefon görseli, ziyaretçi örnek siteye ulaşamıyor. "Örnek siteler" bölümü olsun; otel, restoran, okul, şirket gibi örnekler konsun, site yaptıracak kişi neye sahip olacağını görsün. Önce restoran.

**Yapılanlar:**
- `/ornek-siteler` (7 dil): hazır demoları referans vitrini düzeninde gösterir; "Otel, okul ve şirket örnekleri de yakında burada." Alt bilgide (Sayfalar), Referanslar sayfasında yönlendirme kutusu, site haritasında (7 dil) ve asistanın bilgi kaynağında (`bilgi_body()`, gerçek müşteri değil diye) yer alıyor.
- `/ornek/restoran` (TR) ve `/en/ornek/restoran` (EN): uydurma "Pupa Balık & Meze", Kaleiçi. Kendi tasarımı (koyu deniz mavisi, açık kırık beyaz, deniz camı yeşili, limon sarısı; Lora + DM Sans, yerel woff2). Bölümler: kahraman görsel, öne çıkan 3 yemek, kategori sekmeli menü (20 ürün, noktalı fiyat çizgisi, "Sepete ekle"), kampanyalar, hikâye + saat/teslimat/ödeme, çizim harita, alt bilgi. Üstte sarı şerit: "Örnek site … Paket: Dinamik web sitesi + site içi yapay zekâ asistanı" ve Fiyatlar / Diğer örnekler bağlantıları. Fiyatlar, adres ve telefon açıkça "örnek" yazılı. `noindex`.
- Yemek fotoğrafları Cem'in Gemini hesabıyla üretildi (`images/ornek/`): kahraman, meze, levrek, kalamar, deniz börülcesi; liste kartı görselleri demonun ekran görüntüsü (TR ve EN).
- Sipariş asistanı (`app/lib/ornek.php`, `js/ornek-restoran.js`, `POST /api/ornek-sohbet`): sohbet penceresi (logo, "Çevrimiçi", hazır cevap düğmeleri, sepet çubuğu, sipariş özeti kartı, onay kartı + sipariş no). Claude Haiku araç çıktısıyla sepet/müşteri/durum döner; sepet menüye göre doğrulanır ve tutarı sunucu hesaplar (model hesap yapmaz, menüde olmayan ürün düşer). Sipariş "tamam" sayılması için sepet + ad + telefon şart. Kişisel veri sunucuda tutulmaz; konuşma sekmede (sessionStorage). "Bilgilerimi bu cihazda hatırla" kutusu işaretlenirse ad/telefon/adres yalnız o tarayıcıda (localStorage) kalır ve sonraki gelişte "Tekrar hoş geldiniz …, yine kayıtlı adresinize mi?" diye teyit ettirir. Sınırlar: aylık asistan tavanı, Spam kalkanı, adres başına günde 60 / dakikada 10, toplam günde 800 mesaj.
- Mobil: kahramandaki sipariş düğmesi görünürken yüzen "Sipariş ver" düğmesi gizlenir; sohbet penceresi telefonda tam ekran.

**Değişen dosyalar:** app/views/ornekler.php (yeni), app/lib/ornek.php (yeni), css/ornek-restoran.css (yeni), js/ornek-restoran.js (yeni), fonts/{lora,lora-italic,dmsans}.woff2 (yeni), images/ornek/* (yeni), app/bootstrap.php, app/router.php, app/views/layout.php, app/views/pages.php, css/site.css, app/locales/{en,ru,de,es,fr,ar}.json, tools/ceviri-denetim.php, .gitignore, CLAUDE.md, GELISTIRME_GUNLUGU.md

**Test durumu:** Çeviri denetimi 6 dilde 0 eksik. Yerelde masaüstü (1366) ve mobil (390) ekran görüntüleri kontrol edildi (TR, EN, AR). Sahte Claude API ile uçtan uca: sepete ekle → sohbet → özet kartı → onay → sipariş no; menüde olmayan ürün düştü, toplam doğru (1.480 ₺); "hatırla" sonrası yeniden açılışta karşılama doğru. Tarayıcı konsolunda hata yok. PHP sözdizimi temiz.

**Sonraki:** otel (Sky Hotel görseli buna bağlanacak), okul ve şirket demoları.

## Aşama 5 – "Stüdyo" ifadesi kaldırıldı; spam engellenince e-posta + öğrenme (03.12.2026)
**İstek:** Cem: Alfalen'in bir stüdyosu yok, "stüdyo" kelimesi kullanılmasın ("…web tasarım ve yazılım çözümleri" gibi olsun). Spam engellenince WhatsApp'a değil cemyurtlak@gmail.com'a e-posta gelsin; panelde «spam değil» derse yapay zekâ öğrensin, kişinin engeli kalksın.

**Yapılanlar:**
- "stüdyo" geçen bütün metinler değişti (6 dilde çeviriyle): varsayılan açıklama ve JSON-LD açıklaması "…web tasarım ve yazılım çözümleri", Hakkımızda açıklaması "…web tasarım ve özel yazılım çözümleri", Hakkımızda giriş cümlesi "Antalya merkezli bir yazılım firmasıyız." Çevirilerdeki studio/студия/estudio/استوديو da kalktı. Kullanılmayan eski bir çeviri anahtarı silindi. Spam yapay zekâsına verilen iş tanımında da "yazılım firması".
- `app/lib/spam.php` (dört sitede aynı dosya):
  - Yeni spam kararında **cemyurtlak@gmail.com**'a e-posta gider: site, neden, formdaki alanlar ve yönetim paneli bağlantısı. WhatsApp bildirimi gönderilmez, yapay zekâ yanıtı harcanmaz. Engelli adresin tekrar gönderimlerinde ve bot tuzağında e-posta gitmez. Günde en fazla 20 e-posta (`SPAM_EPOSTA_GUNLUK`). Adres `SPAM_BILDIRIM_EPOSTA` ile değişir, `SPAM_EPOSTA=0` kapatır.
  - E-posta sitenin kendi e-posta sistemiyle (Mailer/Eposta), o çalışmazsa sunucunun `mail()` gönderimiyle gider.
  - Öğrenme: spam sayılan mesaj metni adres özetiyle `spam-ornek.json`'da 45 gün bekler. Panelde «Spam değil» denince (`Spam::spamDegil`) engel kalkar ve o metin "gerçek mesaj örneği" olur. Son 15 örnek, yapay zekânın sistem metnine "bunlara benzeyenlere spam deme" diye eklenir.
  - Hata düzeltmesi: `kendiAlan` boşken bağlantı kontrolündeki regex uyarı veriyordu.
- `router.php`: «Spam değil» ve engel kaldırma artık `Spam::spamDegil` çağırıyor.
- `AYARLAR-ORNEK.txt`: spam ayarları belgelendi. `.gitignore`: `spam-ornek.json`.

**Değişen dosyalar:** app/views/layout.php, app/views/pages.php, app/router.php, app/lib/spam.php, app/locales/{en,ru,de,es,fr,ar}.json, app/AYARLAR-ORNEK.txt, .gitignore, GELISTIRME_GUNLUGU.md

**Test durumu:** Çeviri denetimi 6 dilde 0 eksik; sitede "stüdyo/studio" kalmadı. Sahte Mailer ve sahte Claude API ile yerelde: SEO teklifi spam → 1 e-posta (doğru alıcı, panel bağlantısı); engelli adresin tekrarı e-posta göndermedi; «spam değil» sonrası engel kalktı, örnek kaydedildi ve sonraki istekte sistem metninde göründü; günlük tavan çalıştı. PHP sözdizimi temiz.

## Aşama 4 – Ana sayfa başlığı ve Google açıklaması bütün hizmetleri anlatsın (03.12.2026)
**İstek:** Cem: Google'da "Antalya'da web tasarım…" yazıyor; "Antalya merkezli" olsun. Açıklamayı gören yalnız web tasarımı yaptığımızı sanıyor, oysa hizmetler daha geniş.

**Yapılanlar:** `layout()` varsayılan başlık ve açıklaması (ana sayfa ve kendi açıklaması olmayan sayfalar) değişti:
- Başlık: "Antalya Merkezli Web Tasarım, Yazılım ve Yapay Zekâ | Alfalen" (eski: "Antalya Web Tasarım ve Özel Yazılım | Alfalen")
- Açıklama (155 karakter): "Antalya merkezli web tasarım ve yazılım stüdyosu. Web sitesi, özel yazılım, WhatsApp yapay zekâ asistanı, sosyal medya, eğitici oyun ve proje danışmanlığı."
- EN, RU, DE, ES, FR, AR çevirileri eklendi. Google açıklamayı bazen sayfa metninden kendisi seçer; yeniden taramadan sonra güncellenir (Search Console'dan dizine ekleme istendi).

**Değişen dosyalar:** app/views/layout.php, app/locales/{en,ru,de,es,fr,ar}.json, GELISTIRME_GUNLUGU.md

**Test durumu:** Çeviri denetimi 6 dilde 0 eksik; yerelde /, /en, /ar başlık ve açıklama doğru, /hizmetler kendi açıklamasını koruyor.

## Aşama 3 – Google özetinde "Cem YurtlakKurucu" bitişik görünmesi (03.12.2026)
**İstek:** Cem: Google'da "cem yurtlak kimdir" aramasında özet "Cem Yurtlak Cem YurtlakKurucu · Yazılım geliştirici" diye çıkıyor, kötü duruyor.

**Neden:** Kurucu kartının alt yazısında ad (`<b>`) ve unvan (`<small>`) arasında hiçbir karakter yok; ekranda CSS ile alt alta durdukları için sorun görünmüyor ama Google metni düz okuyunca bitiştiriyor.

**Yapılanlar:** `kurucu_bolum()` figcaption'ına ekran okuyucu/arama motoru için görünmez ayraçlar (`sr-only`) eklendi: metin artık "Cem Yurtlak, Kurucu · Yazılım geliştirici." olarak okunuyor. Görünüm değişmedi; ayraçlarda harf olmadığı için çeviri gerekmiyor.

**Değişen dosyalar:** app/views/pages.php, GELISTIRME_GUNLUGU.md

**Test durumu:** Yerelde /hakkimizda, /en/hakkimizda ve ana sayfada düz metin doğru; çeviri denetimi 0 eksik. Google özeti yeniden taramadan sonra değişir (Search Console'dan "Dizine eklenmesini iste" hızlandırır).

## Aşama 2 – Form spam kalkanı ve IP engeli (03.12.2026)
**İstek:** Cem: WhatsApp'a "Siteden yeni mesaj" olarak SEO/arama motoru kaydı teklifleri geliyor (ör. siteindex.pro, "With your permission I would like to send you a SEO Report"). Bu tür gönderenler sitede engellensin; yapay zekâ spam/dolandırıcılığı anlasın.

**Yapılanlar:**
- Yeni `app/lib/spam.php` (Hedef, Aynur Tümen ve Yükseliş sitelerinde de aynı dosya): kural puanı + Claude Haiku sınıflandırması + IP özeti engeli (30 gün). Kurallarda işaret yoksa yapay zekâya hiç sorulmaz (masraf yok); ayrı aylık tavan 1$.
- `POST /iletisim`: spam ise mesaj `spam` nedeni ve IP özetiyle kaydedilir, Cem'e WhatsApp bildirimi GİTMEZ, gönderene normal başarı sayfası gösterilir. Gizli alan (bot tuzağı) dolduranın adresi de engellenir.
- `POST /api/sohbet`: engelli adreste yapay zekâ çalışmaz (kısa sabit cevap).
- `/yonetim`: spam mesajlar sarı uyarıyla ve "Spam değil" düğmesiyle görünür (engeli kaldırır ve bildirimi o an Cem'e gönderir); altta "Engelli adresler" listesi ve "Kaldır".
- `.gitignore`: spam-engel.json, spam-kullanim.json.

**Değişen dosyalar:** app/lib/spam.php (yeni), app/bootstrap.php, app/router.php, app/views/admin.php, .gitignore, CLAUDE.md, GELISTIRME_GUNLUGU.md

**Test durumu:** Yerelde Cem'in gönderdiği iki örnek mesaj yapay zekâsız da spam ayrıldı (7 ve 6 puan); Türkçe müşteri mesajı, İngilizce otel sahibi mesajı ve "SEO yapıyor musunuz, sitemiz www…" mesajı geçti. Sahte API sunucusuyla yapay zekâ yolu denendi (karar, harcama kaydı, panel görünümü, engelli adreste sohbet). Gerçek Claude ile canlıda denenmedi.

## Aşama 1 – Referanslara Hedef Danışmanlık eklendi (03.12.2026)
**İstek:** Cem: hedefsurdurulebilir.com'u da kendisi yaptı; alfalen.com/referanslar sayfasına eklensin. Yükseliş Koleji yeni sitesi canlıya geçince o da eklenecek. Ayrıca yaptığı sitelerin alt bilgisine Alfalen bağlantısı istendi (o işler müşteri sitelerinin kendi klasörlerinde).

**Yapılanlar:**
- `app/views/pages.php`: `REFERANSLAR`'a üçüncü kayıt "Hedef Danışmanlık · Sürdürülebilirlik danışmanlığı · https://www.hedefsurdurulebilir.com" ve kısa açıklama (Wix'ten taşınan site, site içi yapay zekâ asistanı, başvuru formları ve yönetim paneli, hizmet sayfaları, dijital kartvizit). `ref_vitrin()` görsel eşlemesine `ref-hedef` eklendi. Asistanın bilgi kaynağı ve /llms.txt referansları bu diziden okuduğu için kendiliğinden güncellenir.
- `images/ref-hedef.webp` (1200×549): HedefWeb'in kendi test ekran görüntüsünden (`test_ekranlari/ana-1366.jpg`), "Deneme sürümü" şeridi kırpılarak.
- 4 yeni metnin EN, RU, DE, ES, FR, AR çevirileri `app/locales/*.json`'a eklendi. `tools/ceviri-denetim.php` AYNI listesine "Hedef Danışmanlık" ve "hedefsurdurulebilir.com" eklendi.
- Kayıt kuralı için bu dosya açıldı; `CLAUDE.md`'ye kayıt ve referans notları eklendi.

**Değişen dosyalar:** app/views/pages.php, app/locales/{en,ru,de,es,fr,ar}.json, images/ref-hedef.webp (yeni), tools/ceviri-denetim.php, CLAUDE.md, GELISTIRME_GUNLUGU.md (yeni)

**Test durumu:** `php tools/ceviri-denetim.php` → 6 dilde 0 eksik. Yerel sunucuda /referanslar, /en/referanslar, /ar/referanslar 200; 1366 ve 390 px'te yatay taşma yok, Arapçada sağdan sola düzgün. Yayın için Cem GitHub Desktop'ta Commit + Push yapar.
