<?php
// Sayfalar. Metinler doğrudan burada; asistanın bilgi kaynağı da aynı verilerden (/bilgi) üretilir.

const HIZMETLER = [
  ['web', 'Kurumsal web sitesi', 'Mobil uyumlu, hızlı açılan, Google’da bulunabilir bir site. İsterseniz birden çok dilde.',
    ['Telefonda ve bilgisayarda kusursuz görünüm', 'Google için temel arama motoru ayarları ve site haritası', 'İletişim formu ve WhatsApp butonları', 'İsteğe bağlı çok dilli yapı (Türkçe, İngilizce, Rusça, Almanca…)']],
  ['seo', 'SEO kurulumu', 'Sitenizin Google’da doğru taranması ve bulunabilmesi için gereken teknik ve içerik ayarlarını yapıyoruz. Sıralama garantisi vermiyoruz; yaptığımız her işi ve ilk sonuçları raporluyoruz.',
    ['Google Search Console kurulumu, site haritası gönderimi ve dizin kontrolü', 'Her sayfaya başlık, açıklama ve paylaşım önizlemesi', 'Hız, mobil uyum ve yapılandırılmış veri (schema) düzenlemesi', 'Google İşletme Profili ve yerel arama ayarları', 'Çok dilli sitelerde dil etiketleri (hreflang)', 'Kurulumdan sonra gösterim, tıklama ve arama sözcükleri raporu']],
  ['ozel', 'Size özel yazılım', 'Hazır programların yetmediği yerde ihtiyacınızı dinliyor, işletmenize özel yazılımı sıfırdan geliştiriyoruz.',
    ['Randevu, rezervasyon, sipariş ve stok takibi', 'Müşteri ve talep yönetimi, raporlama ekranları', 'Mevcut programlarınızla bağlantı (entegrasyon)', 'Web, tablet ve telefondan kullanılabilir paneller']],
  ['wa', 'WhatsApp yapay zekâ asistanı', 'İşletmenizin WhatsApp hattına yazanlara gece gündüz ilk cevabı veren dijital asistan.',
    ['Sık sorulan soruları sizin bilgilerinize göre cevaplar', 'Kayıt, randevu ve teklif taleplerini toplar', 'Gereken durumda konuşmayı size özetiyle birlikte aktarır', 'Siz yazmaya başlayınca kenara çekilir']],
  ['ig', 'Instagram yorum ve DM asistanı', 'Gönderinize yorum yazana otomatik mesaj gönderen, Instagram’dan gelen mesajları gece gündüz cevaplayan asistan.',
    ['Yorumdaki anahtar kelimeye göre DM’den bağlantı, rehber ya da bilgi gönderir', 'Gelen mesajları sizin bilgilerinize göre yapay zekâ ile cevaplar', 'Önemli konuşmaları WhatsApp’ınıza bildirir, siz yazınca kenara çekilir', 'Instagram’ın resmî bağlantısıyla çalışır; şifre istemez, bot ya da hile yok']],
  ['sohbet', 'Site içi sohbet asistanı', 'Sitenizi ziyaret edenin sorusunu anında cevaplayan, iletişim bilgisini alıp size ileten pencere.',
    ['Ziyaretçiyi sayfadan ayrılmadan bilgilendirir', 'Ad ve telefonu alınca size WhatsApp’tan bildirim gönderir', 'Uydurmaz: bilmediği konuda sizi devreye sokar']],
  ['oto', 'Otomasyon ve yönetim paneli', 'Tekrarlayan işleri yazılıma bırakın: içerik güncelleme, ilan aktarımı, form ve talep takibi.',
    ['Site içeriğini WhatsApp mesajıyla güncelleme', 'İlan sitelerinden otomatik aktarım', 'Yapay zekâ ile ürün ve ilan açıklaması', 'Talepleri tek ekranda görme ve Excel’e aktarma']],
  ['bakim', 'Alan adı, barındırma ve bakım', 'Teknik işlerle uğraşmayın: kurulum, güvenlik sertifikası, yedekleme ve güncellemeler bizde.',
    ['Alan adı ve barındırma kurulumu', 'SSL (güvenli bağlantı) sertifikası', 'Değişikliklerin otomatik yayına alınması', 'Düzenli yedek ve küçük düzeltmeler']],
  ['sosyal', 'Sosyal medya danışmanlığı', 'Sosyal medya hesaplarınızı yapay zekâ ile analiz eden ve müşteri, takipçi artışınıza yol gösteren sistemi sizin için kuruyoruz.',
    ['Yapay zekâ destekli analiz sistemi kurulumu', 'Instagram, YouTube ve TikTok', 'Müşteri ve takipçi artışına yönelik öneriler', 'Takipçi satın alma ya da bot yok']],
  ['oyun', 'Eğitici oyun tasarımı', 'İstediğiniz senaryoya göre telefonda, tablette, bilgisayarda ve tarayıcıda çalışan eğitici oyunlar tasarlayıp geliştiriyoruz.',
    ['Senaryo, karakter ve oyun kurgusu', 'Telefon, tablet, bilgisayar ve web', 'Kamera ve hareketle oynanan oyunlar dahil', 'Okullar, kurumlar ve markalar için']],
  ['danis', 'Proje ve yarışma danışmanlığı', 'TÜBİTAK ve TEKNOFEST başta olmak üzere ulusal ve uluslararası proje ve robotik yarışmalarında, tüm branşlarda danışmanlık.',
    ['Proje fikri, araştırma planı ve yöntem', 'Proje raporu, poster ve sunum hazırlığı', 'Robotik, yazılım ve yapay zekâ uygulamaları', 'Okullar, öğretmenler ve öğrenci takımları için']],
];

// Site haritasına girecek sayfalar: adres => [içeriğini üreten dosyalar, öncelik]. Yeni sayfa eklenince buraya da ekleyin.
const SITE_HARITASI = [
  '/' => [['views/pages.php', 'views/layout.php'], '1.0'],
  '/hizmetler' => [['views/pages.php'], '0.9'],
  '/fiyatlar' => [['views/pages.php'], '0.9'],
  '/whatsapp-asistani' => [['views/pages.php'], '0.8'],
  '/instagram-asistani' => [['views/pages.php'], '0.8'],
  '/proje-danismanligi' => [['views/pages.php'], '0.8'],
  '/sosyal-medya-danismanligi' => [['views/pages.php'], '0.8'],
  '/egitici-oyun-tasarimi' => [['views/pages.php'], '0.8'],
  '/referanslar' => [['views/pages.php'], '0.7'],
  '/ornek-siteler' => [['views/ornekler.php'], '0.7'],
  '/web-sitesi/otel' => [['views/sektor.php'], '0.7'], '/web-sitesi/restoran' => [['views/sektor.php'], '0.7'], '/web-sitesi/dis-klinigi' => [['views/sektor.php'], '0.7'], '/web-sitesi/oto-galeri' => [['views/sektor.php'], '0.7'], '/web-sitesi/hastane' => [['views/sektor.php'], '0.7'], '/web-sitesi/okul' => [['views/sektor.php'], '0.7'], '/web-sitesi/guzellik-merkezi' => [['views/sektor.php'], '0.7'],
  '/web-sitesi/emlak' => [['views/sektor.php'], '0.7'], '/web-sitesi/dans-okulu' => [['views/sektor.php'], '0.7'], '/web-sitesi/spor-salonu' => [['views/sektor.php'], '0.7'], '/web-sitesi/pilates' => [['views/sektor.php'], '0.7'], '/web-sitesi/hukuk-burosu' => [['views/sektor.php'], '0.7'], '/web-sitesi/mali-musavir' => [['views/sektor.php'], '0.7'],
  '/rehber' => [['views/rehber.php'], '0.7'], '/rehber/google' => [['views/rehber.php'], '0.7'], '/rehber/asistan' => [['views/rehber.php'], '0.6'], '/rehber/kontrol-listesi' => [['views/rehber.php'], '0.7'], '/rehber/whatsapp-ile-guncelle' => [['views/rehber.php'], '0.6'], '/rehber/google-yorumlari' => [['views/rehber2.php'], '0.7'], '/rehber/web-sitesi-fiyatlari' => [['views/rehber2.php'], '0.7'], '/rehber/whatsapp-business' => [['views/rehber2.php'], '0.7'], '/rehber/alan-adi' => [['views/rehber2.php'], '0.7'], '/rehber/yasal-metinler' => [['views/rehber2.php'], '0.7'], '/rehber/google-da-cikmiyor' => [['views/rehber2.php'], '0.7'], '/rehber/yapay-zeka-komutlari' => [['views/rehber2.php'], '0.7'], '/rehber/direkt-rezervasyon' => [['views/rehber2.php'], '0.7'], '/rehber/google-ayarlari' => [['views/rehber2.php'], '0.7'], '/rehber/komut-olusturucu' => [['views/rehber2.php'], '0.7'], '/rehber/ucretsiz-araclar' => [['views/rehber2.php'], '0.7'], '/rehber/yapay-zeka-secimi' => [['views/rehber2.php'], '0.7'], '/rehber/komut-arsivi' => [['views/rehber2.php'], '0.7'], '/rehber/3b-sahne-komutlari' => [['views/rehber2.php'], '0.7'], '/rehber/yapay-zeka-video' => [['views/rehber2.php'], '0.7'], '/rehber/oyun-hissi' => [['views/rehber2.php'], '0.7'], '/rehber/pomelli' => [['views/rehber2.php'], '0.7'], '/rehber/yapay-zeka-ekibi' => [['views/rehber2.php'], '0.7'],
  '/hakkimizda' => [['views/pages.php'], '0.7'],
  '/iletisim' => [['views/pages.php'], '0.7'],
];
const FORM_KONULAR = ['Web sitesi', 'SEO kurulumu', 'Özel yazılım talebi', 'WhatsApp asistanı', 'Site sohbet asistanı', 'Otomasyon / panel', 'Sosyal medya danışmanlığı', 'Eğitici oyun tasarımı', 'Proje ve yarışma danışmanlığı', 'Diğer'];

const REFERANSLAR = [
  ['Yükseliş Koleji Antalya', 'Özel okul · Antalya', 'https://yukselisokullariantalya.com.tr', 'yukselisokullariantalya.com.tr',
    'WordPress’ten kendi altyapımıza taşınan okul sitesi; okulun bilgileriyle cevap veren yapay zekâ asistanı, bursluluk, ön kayıt ve kış akademisi başvuru formları, akademik takvim, haber ve etkinlik sayfaları, yönetim paneli.'],
  ['Aynur Tümen', 'Aile dizimi ve konstelasyon', 'https://www.aynurtumen.com.tr', 'aynurtumen.com.tr',
    'Dört dilli (Türkçe, İngilizce, Rusça, Almanca) site; WhatsApp yapay zekâ asistanı, site içi sohbet, randevu akışı ve WhatsApp mesajıyla güncellenen etkinlik takvimi.'],
  ['Balkar Otomotiv', 'İkinci el araç galerisi · Antalya', 'https://balkarotomotiv.com', 'balkarotomotiv.com',
    'Dört dilli galeri sitesi; ilan sitesinden otomatik araç aktarımı, yapay zekâ ile ilan açıklaması, “aracını sat” formu, kredi hesaplayıcı ve yönetim paneli.'],
  ['Hedef Danışmanlık', 'Sürdürülebilirlik danışmanlığı', 'https://www.hedefsurdurulebilir.com', 'hedefsurdurulebilir.com',
    'Wix’ten kendi altyapımıza taşınan kurumsal danışmanlık sitesi; site içi yapay zekâ asistanı, başvuru formları ve yönetim paneli, ayrıntılı hizmet sayfaları ve dijital kartvizit.'],
];

const SURECLER = [
  ['Tanışma', 'İşletmenizi ve ihtiyacınızı dinliyor, neye gerçekten ihtiyacınız olduğunu birlikte belirliyoruz.'],
  ['Teklif ve plan', 'Kapsamı, takvimi ve fiyatı netleştirip size yazılı olarak iletiyoruz.'],
  ['Tasarım ve kurulum', 'Siteyi ve asistanı kuruyor, sizin onayınızla son hâline getiriyoruz.'],
  ['Yayın ve destek', 'Sitenizi yayına alıyor, sonrasında güncelleme ve destekle yanınızda oluyoruz.'],
];

const SSS = [
  ['Bir web sitesinin fiyatı ne kadar?', 'Başlangıç fiyatları: tanıtım sayfası 10.000 TL + KDV, kurumsal site 20.000 TL + KDV, dinamik site 30.000 TL + KDV. Site içi yapay zekâ asistanı tanıtım ve kurumsal pakete +5.000 TL + KDV, dinamik pakette hediye. Kesin fiyatı kısa bir görüşmeden sonra yazılı teklif olarak veriyoruz.'],
  ['Alan adı ve barındırma kimin adına olur?', 'Alan adı işletmenizin adına kaydedilir. Barındırmayı isterseniz biz yönetiriz, isterseniz kendi hesabınızda kurarız.'],
  ['Yapay zekâ asistanı yanlış bilgi verir mi?', 'Asistan yalnızca sizin verdiğiniz bilgilere dayanır. Bilmediği bir konu ya da kayıt, ödeme gibi önemli bir adım olduğunda konuşmayı size aktarır.'],
  ['Sitede değişiklik yapmak istersem ne olur?', 'Değişiklik isteğinizi WhatsApp’tan iletmeniz yeterli. Panel kurduğumuz sitelerde içerikleri kendiniz de güncelleyebilirsiniz.'],
  ['Hazır bir programda olmayan bir şey istiyorum, yapabilir misiniz?', 'Evet. İhtiyacınızı dinleyip işletmenize özel yazılım geliştiriyoruz. Önce ne istediğinizi kısaca yazın; inceleyip size yol haritası ve teklifle dönelim.'],
  ['SEO yapıyor musunuz? Google’da ilk sıraya çıkar mıyım?', 'SEO kurulumu 2.000 TL + KDV: Search Console ve site haritası, sayfa başlık ve açıklamaları, hız ve mobil uyum, yapılandırılmış veri, Google İşletme Profili ve yerel arama ayarlarını yapıyor, sonra gösterim ve tıklamaları raporluyoruz. Sıralamayı Google belirlediği için kimse ilk sırayı garanti edemez; biz yaptığımız işi ve sonuçları açıkça gösteririz.'],
  ['Mevcut sitemi yenileyebilir misiniz?', 'Evet. Eski sitenizdeki içerikleri ve Google’daki adreslerinizi koruyarak yeni siteye taşıyoruz.'],
];

function hizmet_ikon(string $k): string {
  $p = [
    'web' => '<rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8M12 17v4M3 8h18"/>',
    'wa' => '<path d="M12 3a9 9 0 0 0-7.8 13.5L3 21l4.6-1.2A9 9 0 1 0 12 3Z"/><path d="M9 10h6M9 13.5h4"/>',
    'ig' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".9"/>',
    'sohbet' => '<path d="M4.5 4h11A2.5 2.5 0 0 1 18 6.5v6A2.5 2.5 0 0 1 15.5 15H10l-4 3v-3h-1.5A2.5 2.5 0 0 1 2 12.5v-6A2.5 2.5 0 0 1 4.5 4Z"/><path d="M21 9v7.5a2 2 0 0 1-2 2h-.5V21l-3-2.5"/>',
    'ozel' => '<path d="m8 8-4 4 4 4M16 8l4 4-4 4M13.5 5l-3 14"/>',
    'oto' => '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M2 12h3M19 12h3M4.9 19.1 7 17M17 7l2.1-2.1"/>',
    'bakim' => '<path d="M12 3 4 6v6c0 4.5 3.4 8.3 8 9 4.6-.7 8-4.5 8-9V6l-8-3Z"/><path d="m8.5 12 2.5 2.5 4.5-5"/>',
    'sosyal' => '<path d="M3 20h18"/><path d="m5 15 4-4 3 3 7-7"/><path d="M15 7h4v4"/>',
    'seo' => '<circle cx="10.5" cy="10.5" r="6"/><path d="m15 15 6 6M8 11.5l2 2 3.5-4"/>',
    'oyun' => '<rect x="2" y="7" width="20" height="11" rx="5"/><path d="M7 10.5v4M5 12.5h4"/><circle cx="15.5" cy="11.5" r=".9"/><circle cx="18" cy="14" r=".9"/>',
    'danis' => '<path d="M8 21h8M12 17v4M7 4h10v4a5 5 0 0 1-10 0V4Z"/><path d="M7 6H4v1a3 3 0 0 0 3 3M17 6h3v1a3 3 0 0 1-3 3"/>',
  ][$k] ?? '';
  return '<svg class="hz-ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">' . $p . '</svg>';
}

function cta_bant(string $baslik = 'Bir sonraki proje sizinki olsun'): string {
  $wa = esc(wa('Merhaba, alfalen.com sitesinden yazıyorum. İşletmem için bilgi almak istiyorum.'));
  return '<section class="cta"><div class="wrap cta-in"><div class="cta-metin"><h2>' . esc($baslik) . '</h2><p>Ne istediğinizi dinleyip size yazılı bir yol haritası ve teklif hazırlıyoruz.</p>'
    . '<div class="cta-btns"><a class="btn btn-parlak" href="' . $wa . '" target="_blank" rel="noopener">' . WA_ICON . 'WhatsApp’tan yazın</a><a class="btn btn-cizgi" href="/iletisim">İletişim formu</a></div></div>'
    . '<img class="cta-alfa" src="/images/alfa.webp" width="480" height="361" alt="" loading="lazy"></div></section>';
}

function demo_sahne(): string {
  // Ana sayfa sahnesi: tarayıcıda gerçek örnek sitelerimiz, telefonda Atlas Otomotiv'in yapay zekâ asistanı (video, /videos)
  $sinir = esc('[[0.0, "alfalen.com/ornek/lavanta-koy-otel"], [4.13, "alfalen.com/ornek/atlas-otomotiv/araclar"], [8.53, "alfalen.com/ornek/feslegen-bistro"], [12.93, "alfalen.com/ornek/ladin-hastanesi"], [17.33, "alfalen.com/ornek/pruva-koleji"], [21.73, "alfalen.com/ornek/lavanta-koy-otel"]]');
  return <<<HTML
<div class="sahne" data-sahne data-sinir="$sinir" aria-label="Örnek sitelerimizden bir gösterim: otel, otomotiv, restoran, hastane ve okul siteleri; telefonda otomotiv sitesinin yapay zekâ asistanı test sürüşü talebi alıyor" role="img">
  <div class="tarayici">
    <div class="tarayici-bar"><i></i><i></i><i></i><span data-sahne-adres>alfalen.com/ornek/lavanta-koy-otel</span></div>
    <video class="sahne-v sahne-v-t" muted loop playsinline preload="none" poster="/images/sahne-tarayici.webp" width="1280" height="800" data-src="/videos/sahne-tarayici.mp4" data-src-kucuk="/videos/sahne-tarayici-960.mp4" aria-hidden="true"></video>
  </div>
  <div class="telefon telefon-v">
    <video class="sahne-v sahne-v-f" muted loop playsinline preload="none" poster="/images/sahne-telefon.webp" width="540" height="1168" data-src="/videos/sahne-telefon.mp4" aria-hidden="true"></video>
  </div>
  <div class="bildirim" data-sahne-bildirim><span class="bil-ikon">α</span><div><b>Yeni test sürüşü talebi</b><small>Mert · Hyundai Tucson 2022</small></div></div>
</div>
HTML;
}

// Fiyatlar (başlangıç fiyatları; kesin fiyat ön görüşmeden sonra yazılı teklifle verilir). Değiştirmek için yalnız burayı düzenleyin.
const FIYATLAR = [
  ['Tanıtım sayfası', '10.000', 'Tek sayfada işletmenizi, hizmetlerinizi ve iletişim bilgilerinizi anlatan, mobil uyumlu site.', ['Tek sayfa, mobil uyumlu tasarım', 'WhatsApp ve arama düğmeleri', 'Google harita ve temel arama motoru ayarları', 'İlk yıl alan adı ve barındırma dahil', 'Teslim: yaklaşık 1 hafta']],
  ['Kurumsal web sitesi', '20.000', 'Hizmetler, hakkımızda, galeri ve iletişim gibi bölümleri olan çok sayfalı site.', ['5–8 sayfaya kadar', 'İletişim formu, bildirimi WhatsApp’ınıza gelir', 'Hız ve arama motoru ayarları', 'İlk yıl alan adı ve barındırma dahil', 'Teslim: 2–3 hafta']],
  ['Dinamik web sitesi', '30.000', 'İçeriği panelden ya da otomatik olarak güncellenen site; ilan, ürün, etkinlik gibi sık değişen bilgiler için.', ['Yönetim paneli ya da otomatik içerik aktarımı', 'Kurumsal sitedeki her şey', 'Site içi yapay zekâ asistanı hediye', 'Talep ve kayıt takibi', 'İlk yıl alan adı ve barındırma dahil', 'Teslim: 3–5 hafta']],
];
const FIYAT_EK = [
  ['Site içi yapay zekâ asistanı', '+5.000 TL + KDV', 'Ziyaretçi sorularını 7/24 yanıtlar, iletişim bilgisini alıp size iletir. Dinamik web sitesi paketinde hediyedir; mevcut sitenize de eklenebilir.'],
  ['WhatsApp yapay zekâ asistanı', '+7.500 TL + KDV', 'WhatsApp hattınızda ilk cevabı verir, önemli konuşmaları size aktarır. Meta kurulumu dahil.'],
  ['Instagram yorum ve DM asistanı', '+7.500 TL + KDV', 'Yorumlara otomatik DM, gelen mesajlara yapay zekâ ile cevap, önemli konuşmalar için WhatsApp bildirimi. Meta kurulumu dahil. WhatsApp asistanıyla birlikte 12.500 TL + KDV.'],
  ['SEO kurulumu', '2.000 TL + KDV', 'Search Console kurulumu ve site haritası, her sayfaya başlık ve açıklama, hız ve mobil uyum, yapılandırılmış veri, Google İşletme Profili ve yerel arama ayarları, kurulum sonrası rapor. Her pakette temel ayarlar zaten vardır; SEO kurulumu bunların üzerine yapılır, mevcut sitenize de yapılabilir. Google sıralaması için garanti verilmez.'],
  ['Ek dil', '+3.000 TL + KDV / dil', 'İngilizce, Rusça, Almanca gibi dillerde sitenin tamamı.'],
  ['Yapay zekâ ve WhatsApp kullanım ücretleri', 'Aracısız', 'Doğrudan işletmenizin kendi hesabına yansır, üzerine ücret eklemeyiz. Örneğin 10 dolarlık yüklemeyle yapay zekâ yaklaşık 10.000 mesaja cevap verir. WhatsApp’ta her ay ilk 1.000 cevap ücretsizdir; sonrasında 1.000 cevap yaklaşık 1 dolardır.'],
  ['Barındırma ve bakım (2. yıldan itibaren)', '4.000 TL + KDV / yıl', 'İlk yıl paket fiyatına dahildir, ayrıca ödeme yapılmaz. Sonraki yıllarda alan adı, barındırma, SSL, yedekleme ve küçük güncellemeler.'],
];
const FIYAT_NOT = 'Fiyatlar başlangıç fiyatıdır. Kesin fiyat, ön görüşmeden sonra yazılı teklif olarak verilir. Her pakette tasarım, kurulum, mobil uyum ve 2 tur revizyon vardır. Teslim süreleri, metin ve görseller elimize ulaştıktan sonra başlar. Size özel yazılım projeleri ayrıca tekliflendirilir.';

function fiyat_bolum(bool $sayfa = false): string {
  $kart = '';
  $ornek = demo_liste(); $paketAnahtar = array_keys(DEMO_PAKETLER);
  foreach (FIYATLAR as $i => [$ad, $tl, $ozet, $madde]) {
    $li = implode('', array_map(fn($m) => '<li>' . esc($m) . '</li>', $madde));
    $orn = '';
    foreach ($ornek[$paketAnahtar[$i]] ?? [] as [$sektor, $sAd, $url]) {
      $ipucu = ($paketAnahtar[$i] === 'dinamik' && $sektor === 'otomotiv') ? '<span class="ipucu" role="tooltip">sahibinden.com’daki mağazanızla otomatik senkronizasyon yapan Chrome eklentisi dahil</span>' : '';
      $orn .= '<a href="@@' . $url . '" target="_blank" rel="noopener"' . ($ipucu ? ' class="ipuclu"' : '') . '>' . esc(DEMO_SEKTORLER[$sektor]) . $ipucu . '</a>';
    }
    $kart .= '<article class="paket' . ($i === 2 ? ' paket-one' : '') . '">' . ($i === 2 ? '<span class="paket-rozet">En çok tercih edilen</span>' : '')
      . '<h3>' . esc($ad) . '</h3><p class="paket-fiyat"><b>' . esc($tl) . ' TL + KDV</b><span>başlangıç fiyatı</span></p><p>' . esc($ozet) . '</p><ul class="tik">' . $li . '</ul>' . ($orn ? '<div class="paket-ornek"><span>Örnek tasarımlar</span><div>' . $orn . '</div></div>' : '') . '</article>';
  }
  $ek = '';
  foreach (FIYAT_EK as [$ad, $tl, $not]) $ek .= '<li><div><b>' . esc($ad) . '</b><span>' . esc($not) . '</span></div><strong>' . esc($tl) . '</strong></li>';
  $bas = $sayfa ? '' : '<div class="blok-bas"><h2>Şeffaf başlangıç fiyatları</h2><p class="lead">Ne kadar harcayacağınızı baştan bilin. Kesin fiyatı ön görüşmeden sonra yazılı olarak iletiyoruz.</p></div>';
  $alt = $sayfa ? '' : '<p class="fiyat-ai"><b>+ Yapay zekâ asistanı:</b> tanıtım ve kurumsal pakete ya da mevcut sitenize +5.000 TL + KDV, dinamik pakette hediye</p><p class="blok-alt"><a href="/fiyatlar">Tüm fiyatları ve ek hizmetleri görün</a> · <a href="/ornek-siteler">Örnek sitelere bakın</a></p>';
  $ekler = $sayfa ? '<h2 class="ek-bas">Ek hizmetler</h2><ul class="ek-liste">' . $ek . '</ul>' : '';
  return $bas . '<div class="paketler">' . $kart . '</div>' . ($sayfa ? '<p class="blok-alt"><a href="/ornek-siteler">Örnek sitelere bakın</a></p>' : '') . $ekler . '<p class="fiyat-not">' . esc(FIYAT_NOT) . '</p>' . $alt;
}

function page_fiyatlar(): string {
  return layout(['path' => '/fiyatlar', 'title' => 'Web Sitesi Fiyatları ve Paketler', 'description' => 'Web sitesi başlangıç fiyatları: tanıtım sayfası 10.000 TL + KDV, kurumsal web sitesi 20.000 TL + KDV, dinamik site 30.000 TL + KDV. İlk yıl alan adı ve barındırma dahil; yapay zekâ asistanı +5.000 TL + KDV, dinamik pakette hediye.',
    'body' => '<section class="sayfa-bas"><div class="wrap"><h1>Web sitesi fiyatları</h1><p class="lead">Başlangıç fiyatlarımız aşağıda. Kesin fiyatı ön görüşmeden sonra yazılı teklif olarak iletiyoruz.</p></div></section>'
      . '<section class="blok"><div class="wrap">' . fiyat_bolum(true) . '</div></section>' . cta_bant('Size uygun paketi birlikte seçelim')]);
}

/* ---------- Kurucu / hakkımızda ---------- */
function kurucu_bolum(bool $sayfa = false): string {
  $h = $sayfa ? 'h2' : 'h2';
  $ek = $sayfa ? '<p>Bir işletme için yazılım yapmak, önce o işi anlamaktan geçer. Bu yüzden ilk görüşmede teknik konuşmayız; işinizin nasıl yürüdüğünü, nerede zaman kaybettiğinizi dinleriz. Sonra size neyin gerçekten işe yarayacağını, neyin gereksiz olduğunu açıkça söyleriz.</p><p><b>Neden Alfalen?</b> Adını oğlum Alen’den alıyor. Başındaki α ise her işe sağlam bir başlangıçla girme isteğimizi anlatıyor.</p>' : '';
  $buton = $sayfa ? '' : '<p class="kurucu-link"><a href="/hakkimizda">Bizi daha yakından tanıyın</a></p>';
  return <<<HTML
<div class="kurucu">
  <figure class="kurucu-kart">
    <img class="kurucu-foto" src="/images/cem-yurtlak.webp" width="760" height="1071" alt="Alfalen kurucusu Cem Yurtlak" loading="lazy">
    <figcaption class="kurucu-ad"><span><b>Cem Yurtlak</b><span class="sr-only">, </span><small>Kurucu · Yazılım geliştirici</small><span class="sr-only">. </span></span><i class="kurucu-imza" aria-hidden="true"></i></figcaption>
  </figure>
  <div class="kurucu-metin">
    <$h>Alfalen’in arkasında kim var?</$h>
    <p class="lead">Alfalen’i, {YIL} yıllık yazılım tecrübesini işletmelerin gerçekten işine yarayan sitelere ve yazılımlara dönüştürmek için kurdum.</p>
    <p>Aynı zamanda STEM ve proje koordinatörüyüm. TÜBİTAK ve TEKNOFEST başta olmak üzere ulusal ve uluslararası proje ve robotik yarışmalarında, tüm branşlarda okullara, öğretmenlere ve öğrenci takımlarına danışmanlık veriyorum. Yapay zekâyı her gün kullanıyor ve öğretiyorum; size sunduğumuz asistanlar da bu deneyimden geliyor.</p>
    $ek
    <ul class="kurucu-rakam">
      <li><b>{YIL} yıl</b><span>yazılım geliştirme tecrübesi</span></li>
      <li><b>Tek muhatap</b><span>projenizi baştan sona aynı kişiyle konuşursunuz</span></li>
      <li><b>Antalya</b><span>yüz yüze görüşüyoruz; dilerseniz online</span></li>
    </ul>
    <ul class="kurucu-etiket"><li>STEM ve Proje Koordinatörü</li><li>Proje ve yarışma danışmanlığı</li><li>Robotik</li><li>Yapay zekâ</li><li>Web ve mobil</li></ul>
    $buton
  </div>
</div>
HTML;
}

function page_hakkimizda(): string {
  return layout(['path' => '/hakkimizda', 'title' => 'Hakkımızda: Kurucumuz Cem Yurtlak', 'description' => 'Alfalen: {YIL} yıllık yazılım tecrübesiyle Antalya merkezli web tasarım ve özel yazılım çözümleri. Kurucu: yazılım geliştirici, STEM ve proje koordinatörü Cem Yurtlak.',
    'body' => '<section class="sayfa-bas"><div class="wrap"><h1>Hakkımızda</h1><p class="lead">Antalya merkezli bir yazılım firmasıyız. Yaptığımız işin arkasında duruyor, sizinle yüz yüze görüşüyoruz.</p></div></section>'
      . '<section class="blok"><div class="wrap">' . kurucu_bolum(true) . '</div></section>' . cta_bant('Tanışalım, işinizi dinleyelim')]);
}

function page_home(): string {
  $_ = fn($v) => $v;
  $wa = esc(wa('Merhaba, alfalen.com sitesinden yazıyorum. Ön görüşme yapmak istiyorum.'));
  $sss = '';
  foreach (SSS as [$q, $a]) $sss .= '<details><summary>' . esc($q) . '</summary><p>' . esc($a) . '</p></details>';
  $adim = '';
  foreach (SURECLER as $i => [$ad, $not]) $adim .= '<li><span class="adim-no">' . ($i + 1) . '</span><h3>' . esc($ad) . '</h3><p>' . esc($not) . '</p></li>';
  $talepler = ['Randevu / rezervasyon sistemi', 'Sipariş ve stok takibi', 'Müşteri ve talep yönetimi', 'Yönetim paneli ve raporlar', 'Mevcut programlarla entegrasyon', 'Mobil uygulama', 'Başka bir şey'];
  $chips = implode('', array_map(fn($x) => '<button type="button" class="chip" data-talep="' . esc(t($x)) . '" aria-pressed="false">' . esc($x) . '</button>', $talepler));
  $yaziBos = esc(t('Talebi yazmaya başlayın'));
  $yaziDolu = esc(t('Bu talebi yazmaya devam edin'));
  return layout(['path' => '/', 'dark' => true, 'ld' => [faq_ld(SSS)], 'body' => <<<HTML
<section class="hero">
  <div class="hero-isik" aria-hidden="true"></div>
  <div class="wrap hero-in">
    <div class="hero-metin">
      <h1>Şirketiniz için web sitesi. İşiniz için gereken her yazılım.</h1>
      <p class="lead">Antalya’dan Türkiye’nin her yerine ve yurt dışına kurumsal web sitesi kuruyoruz. Randevu, sipariş, panel, WhatsApp asistanı… Aklınızdaki yazılımı anlatın, birlikte planlayıp yapalım.</p>
      <div class="hero-btns"><a class="btn btn-parlak" href="$wa" target="_blank" rel="noopener">{$_(WA_ICON)}Ön görüşme ayarlayın</a><a class="btn btn-cizgi" href="/iletisim?konu=yazilim">Yazılım talebi bırakın</a></div>
    </div>
    {$_(demo_sahne())}
  </div>
</section>

<section class="blok">
  <div class="wrap">
    <div class="blok-bas"><h2>Web sitesinden özel yazılıma, tek elden</h2><p class="lead">Sitenizle başlayın; ihtiyaç büyüdükçe asistan, panel ve otomasyonu aynı ekip eklesin.</p></div>
    <div class="bento">
      <a class="bt bt-web" href="/hizmetler#web">
        <div><h3>Kurumsal web sitesi</h3><p>Telefonda ve bilgisayarda kusursuz, hızlı açılan, Google’da bulunabilen site. İsterseniz birden çok dilde.</p></div>
        <div class="mini-ekran" aria-hidden="true"><div class="me-masa"><i></i><i></i><i></i><b></b><b></b></div><div class="me-tel"><i></i><b></b><b></b></div></div>
      </a>
      <a class="bt bt-ozel" href="/hizmetler#ozel">
        <div><h3>Size özel yazılım</h3><p>Hazır programların yetmediği yerde işletmenize göre sıfırdan geliştiriyoruz.</p></div>
        <div class="mini-tablo" aria-hidden="true">
          <div class="mt-bas"><b>Siparişler</b><span>Bugün</span></div>
          <div class="mt-sat"><i>#1042</i><span>Kahve çekirdeği 1 kg</span><em class="ok">Hazır</em></div>
          <div class="mt-sat"><i>#1043</i><span>Filtre kâğıdı</span><em class="yol">Yolda</em></div>
          <div class="mt-sat"><i>#1044</i><span>French press</span><em class="bek">Bekliyor</em></div>
          <div class="mt-sat"><i>#1045</i><span>Kupa seti</span><em class="ok">Hazır</em></div>
        </div>
      </a>
      <a class="bt bt-wa" href="/whatsapp-asistani">
        <div class="mini-balon" aria-hidden="true"><p class="b">Bugün açık mısınız?</p><p class="a">Evet, 21.00’e kadar açığız.</p></div>
        <div><h3>WhatsApp yapay zekâ asistanı</h3><p>Gece gündüz ilk cevabı verir, önemli konuşmayı size aktarır.</p></div>
      </a>
      <a class="bt bt-sohbet" href="/hizmetler#sohbet">
        <div class="mini-pencere" aria-hidden="true"><span></span><span class="kisa"></span><b>Bizimle iletişime geçin</b></div>
        <div><h3>Site içi sohbet</h3><p>Ziyaretçinin sorusunu anında cevaplar, iletişim bilgisini alıp size iletir.</p></div>
      </a>
      <a class="bt bt-oto" href="/hizmetler#oto">
        <div class="akis" aria-hidden="true"><span>Yeni ilan</span><i></i><span>Açıklama yazıldı</span><i></i><span>Sitede</span></div>
        <div><h3>Otomasyon ve panel</h3><p>İçerik güncelleme, ilan aktarımı, talep takibi: tekrarlayan işleri yazılıma bırakın.</p></div>
      </a>
      <a class="bt bt-bakim" href="/hizmetler#bakim">
        <div><h3>Alan adı, barındırma ve bakım</h3><p>Kurulum, güvenlik sertifikası, yedek ve güncellemeler bizde. Siz işinize bakın.</p></div>
        <ul class="durum-liste" aria-hidden="true"><li>SSL aktif</li><li>Yedek alındı</li><li>Güncel</li></ul>
      </a>
    </div>
    <a class="danis-bant" href="/instagram-asistani">
      {$_(hizmet_ikon('ig'))}
      <div><h3>Instagram yorum ve DM asistanı</h3><p>Gönderinize “bilgi” yazana otomatik mesaj gider, Instagram’dan gelen sorular gece gündüz cevaplanır, önemli konuşmalar size aktarılır.</p></div>
      <ul aria-hidden="true"><li>Yorum → DM</li><li>Yapay zekâ cevap</li><li>WhatsApp bildirimi</li><li>Resmî API</li></ul>
    </a>
    <a class="danis-bant" href="/sosyal-medya-danismanligi">
      {$_(hizmet_ikon('sosyal'))}
      <div><h3>Sosyal medya danışmanlığı</h3><p>Sosyal medya hesaplarınızı yapay zekâ ile analiz eden ve müşteri, takipçi artışınıza yol gösteren sistemi sizin için kuruyoruz.</p></div>
      <ul aria-hidden="true"><li>Instagram</li><li>YouTube</li><li>TikTok</li><li>Yapay zekâ analizi</li></ul>
    </a>
    <a class="danis-bant" href="/egitici-oyun-tasarimi">
      {$_(hizmet_ikon('oyun'))}
      <div><h3>Eğitici oyun tasarımı</h3><p>İstediğiniz senaryoya göre telefonda, tablette, bilgisayarda ve tarayıcıda çalışan eğitici oyunlar tasarlıyoruz.</p></div>
      <ul aria-hidden="true"><li>Telefon</li><li>Tablet</li><li>Bilgisayar</li><li>Web</li></ul>
    </a>
    <a class="danis-bant" href="/proje-danismanligi">
      {$_(hizmet_ikon('danis'))}
      <div><h3>Proje ve yarışma danışmanlığı</h3><p>TÜBİTAK ve TEKNOFEST başta olmak üzere ulusal ve uluslararası proje ve robotik yarışmalarında, tüm branşlarda okullara, öğretmenlere ve öğrenci takımlarına danışmanlık veriyoruz.</p></div>
      <ul aria-hidden="true"><li>TÜBİTAK</li><li>TEKNOFEST</li><li>Robotik yarışmaları</li><li>Uluslararası yarışmalar</li></ul>
    </a>
  </div>
</section>

<section class="blok blok-beyaz">
  <div class="wrap">
    <div class="blok-bas"><h2>Yayındaki işlerimiz</h2><p class="lead">Kurduğumuz siteleri açıp kendiniz deneyebilirsiniz.</p></div>
    {$_(ref_vitrin())}
  </div>
</section>

<section class="talep" id="talep">
  <div class="wrap talep-in">
    <div class="talep-sol">
      <h2>Aklınızdaki yazılımı anlatın</h2>
      <p>Hesap tablosuyla yürüyen bir iş, elle tutulan kayıtlar ya da hiçbir programın tam karşılamadığı bir süreç… Ne istediğinizi seçin, gerisini konuşalım.</p>
    </div>
    <div class="talep-sag" data-talep-kutu>
      <p class="talep-soru" id="talep-soru">Neye ihtiyacınız var?</p>
      <div class="chips" role="group" aria-labelledby="talep-soru">$chips</div>
      <a class="btn btn-parlak" href="/iletisim?konu=yazilim" data-talep-git data-bos="$yaziBos" data-dolu="$yaziDolu">Talebi yazmaya başlayın</a>
    </div>
  </div>
</section>

<section class="blok blok-beyaz" id="fiyatlar">
  <div class="wrap">{$_(fiyat_bolum())}</div>
</section>

<section class="blok">
  <div class="wrap">
    <div class="blok-bas"><h2>Dört adımda yayındasınız</h2></div>
    <ol class="zaman">$adim</ol>
  </div>
</section>

<section class="blok blok-beyaz">
  <div class="wrap">{$_(kurucu_bolum())}</div>
</section>

<section class="blok">
  <div class="wrap sss-kap">
    <h2>Sık sorulanlar</h2>
    <div class="sss">$sss</div>
  </div>
</section>
{$_(cta_bant())}
HTML]);
}

function ref_vitrin(bool $buyuk = false): string {
  $img = ['Yükseliş Koleji Antalya' => 'ref-yukselis', 'Aynur Tümen' => 'ref-aynur', 'Balkar Otomotiv' => 'ref-balkar', 'Hedef Danışmanlık' => 'ref-hedef'];
  $out = '';
  foreach (REFERANSLAR as $i => [$ad, $alan, $url, $etiket, $not]) {
    $out .= '<article class="vitrin' . ($i % 2 ? ' ters' : '') . '"><a class="vitrin-gorsel" href="' . esc($url) . '" target="_blank" rel="noopener" aria-label="' . esc($ad) . ' sitesini açın">'
      . '<div class="tarayici"><div class="tarayici-bar"><i></i><i></i><i></i><span>' . esc($etiket) . '</span></div><img src="/images/' . $img[$ad] . '.webp" width="1200" height="549" alt="' . esc($ad) . ' web sitesinin ana sayfası"></div></a>'
      . '<div class="vitrin-metin"><p class="alan">' . esc($alan) . '</p><h3>' . esc($ad) . '</h3><p>' . esc($not) . '</p><a class="btn btn-koyu" href="' . esc($url) . '" target="_blank" rel="noopener">Siteyi açın</a></div></article>';
  }
  return '<div class="vitrinler">' . $out . '</div>';
}

function page_hizmetler(): string {
  $out = '';
  foreach (HIZMETLER as [$k, $ad, $ozet, $maddeler]) {
    $li = implode('', array_map(fn($m) => '<li>' . esc($m) . '</li>', $maddeler));
    $git = ['wa' => '/whatsapp-asistani', 'ig' => '/instagram-asistani', 'danis' => '/proje-danismanligi', 'sosyal' => '/sosyal-medya-danismanligi', 'oyun' => '/egitici-oyun-tasarimi'][$k] ?? '';
    $out .= '<article class="hz-detay" id="' . $k . '">' . hizmet_ikon($k) . '<div><h2>' . esc($ad) . '</h2><p>' . esc($ozet) . '</p><ul class="tik">' . $li . '</ul>'
      . ($git ? '<p class="hz-git"><a href="' . $git . '">Ayrıntılı bilgi</a></p>' : '')
      . ($k === 'web' ? '<p class="hz-git"><a href="/ornek-siteler">Örnek sitelere bakın</a> · <a href="/fiyatlar">Fiyatlar</a></p>' : '') . '</div></article>';
  }
  return layout(['path' => '/hizmetler', 'title' => 'Web Tasarım, Özel Yazılım ve Yapay Zekâ Hizmetleri', 'description' => 'Kurumsal web sitesi tasarımı, işletmeye özel yazılım, WhatsApp yapay zekâ asistanı (chatbot), site içi sohbet asistanı, otomasyon, alan adı ve barındırma; sosyal medya danışmanlığı; eğitici oyun tasarımı; TÜBİTAK ve TEKNOFEST proje danışmanlığı.',
    'body' => '<section class="sayfa-bas"><div class="wrap"><h1>Web tasarım ve yazılım hizmetleri</h1><p class="lead">İşletmenize göre seçin, birlikte kuralım. Her hizmeti ayrı ayrı ya da birlikte alabilirsiniz. Fiyat, seçtiğiniz kapsama göre netleşir.</p></div></section>'
      . '<section class="blok"><div class="wrap hz-liste">' . $out . '</div></section>' . cta_bant('Hangisinin size uygun olduğundan emin değil misiniz?')]);
}

function page_referanslar(): string {
  return layout(['path' => '/referanslar', 'title' => 'Referanslar ve Örnek Web Siteleri', 'description' => 'Alfalen’in yaptığı, yayındaki web siteleri: çok dilli kurumsal siteler, WhatsApp yapay zekâ asistanı, ilan aktarımı ve yönetim paneli örnekleri.',
    'body' => '<section class="sayfa-bas"><div class="wrap"><h1>Yayındaki işlerimiz</h1><p class="lead">Kurduğumuz siteleri bizzat ziyaret edip deneyebilirsiniz.</p></div></section>'
      . '<section class="blok"><div class="wrap">' . ref_vitrin() . '</div></section>' . cta_bant()]);
}

function page_iletisim(?bool $ok = null, string $err = '', array $b = []): string {
  $_ = fn($v) => $v;
  $s = settings();
  $waOn = form_wa_on();
  $msg = $ok === true ? '<p class="uyari ok" role="status">Mesajınız bize ulaştı, teşekkürler. En kısa sürede size dönüş yapacağız.</p>'
    : ($err !== '' ? '<p class="uyari hata" role="alert">' . esc($err) . '</p>' : '');
  if (!isset($b['message']) && ($ih = trim((string)($_GET['ihtiyac'] ?? ''))) !== '') $b['message'] = t('İhtiyacım:') . ' ' . mb_substr($ih, 0, 200) . "\n\n";
  $v = fn($k) => esc($b[$k] ?? '');
  $konu = (string)($_GET['konu'] ?? '');
  $sec = $b['topic'] ?? (['yazilim' => 'Özel yazılım talebi', 'whatsapp' => 'WhatsApp asistanı', 'danismanlik' => 'Proje ve yarışma danışmanlığı', 'sosyal' => 'Sosyal medya danışmanlığı', 'oyun' => 'Eğitici oyun tasarımı'][$konu] ?? '');
  // Görünen metin ziyaretçinin dilinde, gönderilen değer Türkçe (bildirim Cem'e Türkçe gider)
  $opt = implode('', array_map(fn($k) => '<option value="' . esc($k) . '"' . ($sec === $k ? ' selected' : '') . '>' . esc($k) . '</option>', FORM_KONULAR));
  $btn = $waOn ? 'Gönder' : 'WhatsApp’ta gönder';
  $not = $waOn ? 'Mesajınız doğrudan bize iletilir; size WhatsApp’tan dönüş yaparız.' : 'Gönder’e bastığınızda bilgileriniz WhatsApp’ta hazır mesaj olarak açılır.';
  $wa = esc(wa());
  $tel = esc('+' . ($s['phoneIntl'] ?? ''));
  $phone = '<bdi dir="ltr">' . esc($s['phoneDisplay'] ?? '') . '</bdi>'; // Arapça sayfada numara ters dönmesin
  $form = $ok === true ? '' : <<<HTML
<form class="form" method="post" action="/iletisim" novalidate>
  <div class="alan"><label for="f-ad">Adınız soyadınız</label><input id="f-ad" name="name" autocomplete="name" required value="{$v('name')}"></div>
  <div class="alan"><label for="f-isletme">İşletmeniz <small>(isteğe bağlı)</small></label><input id="f-isletme" name="company" autocomplete="organization" value="{$v('company')}"></div>
  <div class="alan"><label for="f-tel">Telefon numaranız</label><input id="f-tel" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="05xx xxx xx xx" required value="{$v('phone')}"></div>
  <div class="alan"><label for="f-konu">Konu</label><select id="f-konu" name="topic">$opt</select></div>
  <div class="alan alan-tam"><label for="f-mesaj">Mesajınız <small>(yazılım talebiyse: ne yapmasını istiyorsunuz, kimler kullanacak; sosyal medya için: hangi hesaplar; proje danışmanlığı için: hangi yarışma, hangi branş, kaç kişilik ekip)</small></label><textarea id="f-mesaj" name="message" rows="5" maxlength="3000" required>{$v('message')}</textarea></div>
  <div class="tuzak" aria-hidden="true"><label for="f-web">Bu alanı boş bırakın</label><input id="f-web" name="website" tabindex="-1" autocomplete="off"></div>
  <label class="onay alan-tam"><input type="checkbox" name="kvkk" value="1" required> <span><a href="/kvkk" target="_blank">KVKK aydınlatma metnini</a> okudum; bana dönüş yapılması için bilgilerimin kullanılmasını kabul ediyorum.</span></label>
  <div class="alan-tam form-alt"><button class="btn" type="submit">$btn</button><small>$not</small></div>
</form>
HTML;
  return layout(['path' => '/iletisim', 'title' => 'İletişim ve Teklif Alın', 'description' => 'Alfalen ile iletişime geçin: web sitesi, özel yazılım, WhatsApp asistanı ve proje danışmanlığı için telefon, WhatsApp ve iletişim formu. Antalya’da yüz yüze, her yerde online.',
    'body' => <<<HTML
<section class="sayfa-bas"><div class="wrap"><h1>Bize ulaşın</h1><p class="lead">Web sitesi, yazılım, sosyal medya ya da proje ve yarışma danışmanlığı talebinizi formdan iletin veya doğrudan WhatsApp’tan yazın.</p></div></section>
<section class="blok"><div class="wrap iletisim">
  <div class="iletisim-form">$msg$form</div>
  <aside class="iletisim-yan">
    <h2>Doğrudan iletişim</h2>
    <a class="kanal" href="$wa" target="_blank" rel="noopener">{$_(WA_ICON)}<span><b>WhatsApp</b>$phone</span></a>
    <a class="kanal" href="tel:$tel">{$_(PHONE_ICON)}<span><b>Telefon</b>$phone</span></a>
    <p class="kucuk">Sitenin sağ altındaki asistana da sorularınızı yazabilirsiniz.</p>
  </aside>
</div></section>
HTML]);
}

function page_kvkk(): string {
  $s = settings();
  $phone = '<bdi dir="ltr">' . esc($s['phoneDisplay'] ?? '') . '</bdi>'; // Arapça sayfada numara ters dönmesin
  return layout(['path' => '/kvkk', 'title' => 'KVKK ve gizlilik', 'description' => 'Alfalen kişisel verilerin korunması aydınlatma metni.', 'noindex' => true, 'body' => <<<HTML
<section class="sayfa-bas"><div class="wrap dar"><h1>KVKK aydınlatma metni ve gizlilik</h1></div></section>
<section class="blok"><div class="wrap dar metin">
<p>Bu metin, 6698 sayılı Kişisel Verilerin Korunması Kanunu kapsamında alfalen.com üzerinden paylaştığınız kişisel verilerin nasıl işlendiğini açıklar.</p>
<h2>Hangi verileri topluyoruz?</h2>
<p>İletişim formunda ve sohbet asistanında kendi isteğinizle yazdığınız ad soyad, işletme adı, telefon numarası ve mesaj içeriği. WhatsApp hattımıza yazdığınızda telefon numaranız, WhatsApp profil adınız ve mesajlarınız.</p>
<h2>Ne amaçla kullanıyoruz?</h2>
<p>Yalnızca size dönüş yapmak, sorularınızı cevaplamak ve talep ettiğiniz hizmet için teklif hazırlamak amacıyla. Verileriniz pazarlama listelerine eklenmez ve üçüncü kişilere satılmaz.</p>
<h2>Yapay zekâ asistanı</h2>
<p>Sitedeki sohbet penceresi ve WhatsApp hattımızdaki ilk cevaplar bir yapay zekâ asistanı tarafından verilir. Mesajlarınız, cevap üretilmesi için Anthropic (Claude) hizmetine iletilir. Asistan kişilik ya da psikolojik değerlendirme yapmaz; yalnızca yazdıklarınızdan kısa bir not çıkarır. Konuşmalar en geç 90 gün sonra silinir.</p>
<h2>Verileri kimlerle paylaşıyoruz?</h2>
<p>Hizmetin çalışması için gerekli altyapı sağlayıcılarıyla: barındırma (Hostinger), WhatsApp (Meta) ve yapay zekâ (Anthropic). Bu sağlayıcıların bir kısmının sunucuları yurt dışındadır.</p>
<h2>Haklarınız</h2>
<p>Kanunun 11. maddesi uyarınca verilerinizin işlenip işlenmediğini öğrenme, düzeltilmesini ya da silinmesini isteme haklarına sahipsiniz. Talebinizi WhatsApp ya da telefonla iletebilirsiniz: <b>$phone</b></p>
<h2>Çerezler</h2>
<p>Site, reklam ya da izleme çerezi kullanmaz. Sohbet penceresi, konuşmanın sayfalar arasında sürmesi için yalnızca tarayıcı sekmeniz açıkken geçerli olan geçici bir kayıt tutar.</p>
</div></section>
HTML]);
}

// Asistanın bilgi kaynağı (arama motorlarına kapalı). Hizmetler ya da süreç değişince asistan da kendiliğinden güncellenir.
function bilgi_body(): string {
  $s = settings();
  $h = '<h2>Alfalen hakkında</h2><p>Alfalen; şirketlere web sitesi yapar. Bunun yanında şirketlerin yazılımla ilgili her türlü ihtiyacı için talep alır, iletişime geçer ve size özel yazılım geliştirir (randevu/sipariş/stok takibi, paneller, entegrasyonlar, WhatsApp yapay zekâ asistanı, otomasyon). Barındırma ve bakım da verir. Kurucusu Cem Yurtlak: ' . tecrube_yili() . ' yıllık yazılım tecrübesi var; aynı zamanda STEM ve proje koordinatörü, robotik ve yapay zekâ alanında öğrencilerle TÜBİTAK, TEKNOFEST ve NASA Space Apps projeleri geliştiriyor. Projeyi baştan sona aynı kişiyle konuşursunuz. Antalya merkezli; Antalya’da yüz yüze görüşülebilir, isteyen online çalışabilir. Telefon ve WhatsApp: ' . esc($s['phoneDisplay'] ?? '') . '. Web: alfalen.com</p><h2>Hizmetler</h2>';
  foreach (HIZMETLER as [$k, $ad, $ozet, $m]) $h .= '<h3>' . esc($ad) . '</h3><p>' . esc($ozet) . '</p><ul>' . implode('', array_map(fn($x) => '<li>' . esc($x) . '</li>', $m)) . '</ul>';
  $h .= '<h2>Referanslar</h2>';
  foreach (REFERANSLAR as [$ad, $alan, $url, $etiket, $not]) $h .= '<p><b>' . esc($ad) . '</b> (' . esc($alan) . ', ' . esc($etiket) . '): ' . esc($not) . '</p>';
  $h .= '<h2>Örnek siteler</h2><p>Alfalen her fiyat paketi için otel, restoran, diş hekimi, otomotiv, güzellik merkezi, emlak ofisi, dans okulu, spor salonu, pilates merkezi, hukuk bürosu ve mali müşavirlik örnek siteleri, dinamik paket için ayrıca hastane ve okul örnekleri hazırladı (örnek işletmelerdir, gerçek müşteri değildir; referans olarak sunma). Hepsi alfalen.com/ornek-siteler sayfasında ve Fiyatlar sayfasında her paketin altında “Örnek tasarımlar” olarak yer alır. Tanıtım sayfası (10.000 TL + KDV): Sardunya Pansiyon, Çınaraltı Ocakbaşı, Nane Diş Muayenehanesi, Liman Otomotiv, Nar Çiçeği Güzellik Salonu, Kıyı Emlak, Ritim Dans Okulu, Demir Spor Salonu, Denge Pilates, Terazi Hukuk Bürosu, Bilanço Muhasebe, Defne Tıp Merkezi, Papatya Anaokulu. Kurumsal web sitesi (20.000 TL + KDV): Kordon Butik Otel, Fesleğen Bistro, Mavi Lale Ağız ve Diş Sağlığı Polikliniği, Toros Otomotiv (aracınızı satın formu), Selvi Güzellik Merkezi, Mavi Kapı Gayrimenkul (evinizi satın/kiralayın formu), Sahne Dans Akademisi (haftalık ders programı, deneme dersi formu), Form Atölyesi Spor Kulübü (programlar, grup dersi saatleri, üyelik, tesis galerisi), Nefes Pilates Merkezi (dersler, haftalık program, ücretler, deneme dersi formu), Kale Hukuk & Danışmanlık (çalışma alanları, ekip, makaleler; fiyat ve referans yok), Defter Mali Müşavirlik (hizmetler, yeni iş kuracaklara rehber, vergi takvimi), Akasya Hastanesi (bölümler, hasta rehberi, anlaşmalı kurumlar, randevu formu), Yelken Koleji (kademeler, kampüs, kulüpler, kayıt formu). Dinamik web sitesi (30.000 TL + KDV, site içi yapay zekâ asistanı hediye): Lavanta Koy Otel (online müsaitlik ve fiyat, yönetim paneli), Pupa Balık &amp; Meze (asistanla masadan sipariş ve rezervasyon), Lumen Diş Kliniği (online randevu, duyurular, yönetim paneli), Atlas Otomotiv (filtrelenebilir ilanlar, sahibinden.com mağazasıyla otomatik eşitleme yapan Chrome eklentisi, yönetim paneli), Ladin Hastanesi (hasta şikâyetini anlatınca asistan uygun polikliniği önerir ve randevu talebi alır; teşhis koymaz, acil belirtilerde 112’ye yönlendirir; online randevu, yönetim paneli), Pruva Koleji (okul sitesi; asistan velilerin kademe, servis, yemek, kulüp, bursluluk sınavı ve ön kayıt sorularını okulun bilgileriyle yanıtlar; duyurular panelden), Kamelya Güzellik Merkezi (online randevu, telefon numarasıyla seans paketi takibi, ay sonuna geri sayan kampanya, asistan; lazer epilasyon gibi tıbbi işlemler yok), Teras Gayrimenkul (satılık ve kiralık ilanlar tür, oda, bölge filtresiyle; sahibinden.com mağazasıyla eşitleme, yönetim paneli, asistan ilan önerir ve gezme talebi alır), Adım Dans Okulu (haftalık ders programından kontenjanlı online rezervasyon, telefon numarasıyla kalan ders hakkı takibi, panelden kontenjan ve ders iptali, asistan uygun grubu önerir), Kuvvet Spor Kulübü (grup dersi rezervasyonu, kişisel antrenman seans takibi, panelden kontenjan ve iptal, asistan sağlık sorularında hekime yönlendirir), Çekirdek Pilates (online reformer rezervasyonu, ders hakkı takibi, panel, asistan sağlık durumlarında doktor onayı önerir), Mizan Hukuk Bürosu (online görüşme randevusu, panelden duyurular; asistan hukuki görüş vermez, randevuya yönlendirir), Hesap Mali Müşavirlik (online görüşme randevusu, beyanname duyuruları; asistan kişiye özel vergi hesabı yapmaz). Hukuk bürosu örneklerinde avukatlık meslek kuralları gereği fiyat, referans ve başarı iddiası yoktur. Sektöre göre web sitesi sayfaları: /web-sitesi/otel, /web-sitesi/restoran, /web-sitesi/dis-klinigi, /web-sitesi/oto-galeri, /web-sitesi/hastane, /web-sitesi/okul, /web-sitesi/guzellik-merkezi, /web-sitesi/emlak, /web-sitesi/dans-okulu, /web-sitesi/spor-salonu, /web-sitesi/pilates, /web-sitesi/hukuk-burosu, /web-sitesi/mali-musavir. Dinamik örneklerin hepsinde sağ altta yapay zekâ asistanı var.</p>';
  $h .= '<h2>Çalışma süreci</h2><ol>' . implode('', array_map(fn($x) => '<li>' . esc($x[0]) . ': ' . esc($x[1]) . '</li>', SURECLER)) . '</ol>';
  $h .= '<h2>Sık sorulanlar</h2>' . implode('', array_map(fn($x) => '<p><b>' . esc($x[0]) . '</b> ' . esc($x[1]) . '</p>', array_merge(SSS, WA_SSS, IG_SSS, SOSYAL_SSS, OYUN_SSS, DANIS_SSS)));
  $h .= '<h2>Sayfalar</h2><p>Hizmetler: alfalen.com/hizmetler · WhatsApp asistanı: alfalen.com/whatsapp-asistani · Instagram yorum ve DM asistanı: alfalen.com/instagram-asistani · Sosyal medya danışmanlığı: alfalen.com/sosyal-medya-danismanligi · Eğitici oyun tasarımı: alfalen.com/egitici-oyun-tasarimi · Proje danışmanlığı: alfalen.com/proje-danismanligi · İletişim: alfalen.com/iletisim · Site Türkçe, İngilizce, Rusça, Almanca, İspanyolca, Fransızca ve Arapça (ör. alfalen.com/en).</p>';
  $h .= '<h2>Fiyat (başlangıç fiyatları)</h2><ul>';
  foreach (FIYATLAR as [$ad, $tl, $ozet, $m]) $h .= '<li>' . esc($ad) . ': ' . esc($tl) . ' TL + KDV’den başlayan. ' . esc($ozet) . ' (' . esc(implode('; ', $m)) . ')</li>';
  foreach (FIYAT_EK as [$ad, $tl, $not]) $h .= '<li>' . esc($ad) . ': ' . esc($tl) . '. ' . esc($not) . '</li>';
  $h .= '</ul><p>' . esc(FIYAT_NOT) . ' Tüm fiyatlar: alfalen.com/fiyatlar</p>';
  return $h;
}
function page_bilgi(): string {
  return layout(['path' => '/bilgi', 'title' => 'Bilgi', 'noindex' => true, 'noChat' => true, 'body' => '<section class="blok"><div class="wrap dar metin">' . bilgi_body() . '</div></section>']);
}

/* ---------- Konu sayfaları (aramada doğrudan bulunmak için) ---------- */
const WA_SSS = [
  ['Mevcut WhatsApp numaramı kullanabilir miyim?', 'Çoğu durumda evet. Kurulumda numaranızın durumuna göre en uygun yolu birlikte seçiyoruz; isterseniz asistan için ayrı bir numara da kullanılabilir.'],
  ['Her ay size ücret ödeyecek miyim?', 'Hayır, bize aylık abonelik ödemezsiniz. Yapay zekâ ve WhatsApp (Meta) kullanım ücretleri aracısız olarak doğrudan sizin hesabınıza yansır. Örneğin 10 dolarlık yüklemeyle yapay zekâ yaklaşık 10.000 mesaja cevap verir. WhatsApp’ta her ay ilk 1.000 cevap ücretsizdir; sonrasında 1.000 cevap yaklaşık 1 dolardır.'],
  ['Asistan yanlış bilgi verir mi?', 'Asistan yalnızca sizin verdiğiniz bilgilere dayanır. Bilmediği bir konu ya da kayıt, ödeme gibi önemli bir adım olduğunda konuşmayı size aktarır.'],
  ['Hangi dillerde cevap verir?', 'Müşteriniz hangi dilde yazarsa asistan o dilde cevap verir: Türkçe, İngilizce, Rusça, Almanca, Arapça ve daha fazlası. Turizm bölgelerindeki işletmeler için büyük kolaylık.'],
  ['Kurulum ne kadar sürer?', 'Bilgileriniz hazırsa ve Meta onayı gecikmezse genellikle bir hafta içinde hattınız çalışır hâle gelir.'],
];
const IG_SSS = [
  ['Hesabım kapatılır ya da engellenir mi?', 'Hayır. Sistem Meta’nın resmî Instagram API’siyle, Meta’da onaylı bir uygulama üzerinden çalışır. Takip etme, beğenme ya da toplu mesaj gibi bot işleri yapmaz; yalnızca size yazan kişiye ve yorum yapan kişiye cevap verir, Instagram’ın sınırlarına uyar.'],
  ['Şifremi vermem gerekiyor mu?', 'Hayır. Hesabınızı Instagram’ın kendi giriş ekranından siz bağlarsınız; şifreniz bizde olmaz. İstediğiniz an bağlantıyı kaldırabilirsiniz.'],
  ['Hangi hesaplarda çalışır?', 'İşletme ya da içerik üreticisi (profesyonel) Instagram hesaplarında. Kişisel hesabınızı birkaç dokunuşla ücretsiz olarak profesyonel hesaba çevirebilirsiniz.'],
  ['Her ay size ücret ödeyecek miyim?', 'Hayır, bize aylık abonelik ödemezsiniz. Instagram mesajları için Meta ücret almaz. Yapay zekâ kullanım ücreti aracısız olarak doğrudan sizin hesabınıza yansır; örneğin 10 dolarlık yüklemeyle yaklaşık 10.000 mesaja cevap verilir.'],
  ['Asistan her mesaja cevap verir mi?', 'Mesaj atan herkese Instagram’ın izin verdiği süre içinde cevap verir. Yorum yapana gönderilen mesaj, Instagram kuralı gereği her yoruma bir kez gider. Fiyat pazarlığı, şikâyet ya da özel bir durumda konuşmayı size aktarır; siz yazmaya başlayınca kenara çekilir.'],
  ['Hangi dillerde cevap verir?', 'Kim hangi dilde yazarsa o dilde: Türkçe, İngilizce, Rusça, Almanca, Arapça ve daha fazlası.'],
];
const DANIS_SSS = [
  ['Projeyi siz mi yazıyorsunuz?', 'Hayır. Proje öğrencinin emeğidir. Biz fikri geliştirmeye, yöntemi kurmaya, raporu ve sunumu güçlendirmeye rehberlik ediyoruz.'],
  ['Hangi branşlarda destek veriyorsunuz?', 'Tüm branşlarda: fen bilimleri, matematik, yazılım, robotik, yapay zekâ, sosyal bilimler ve daha fazlası.'],
  ['Online danışmanlık veriyor musunuz?', 'Evet. Antalya’da yüz yüze, diğer şehirlerde ve yurt dışında online çalışıyoruz.'],
  ['Ücret nasıl belirleniyor?', 'Yarışmaya, takım sayısına ve görüşme sıklığına göre. Kısa bir görüşmeden sonra yazılı teklif veriyoruz.'],
];

function faq_ld(array $sss): array {
  return ['@type' => 'FAQPage', 'mainEntity' => array_map(fn($x) => ['@type' => 'Question', 'name' => t($x[0]), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => t($x[1])]], $sss)];
}
function sss_h(array $sss): string {
  return implode('', array_map(fn($x) => '<details><summary>' . esc($x[0]) . '</summary><p>' . esc($x[1]) . '</p></details>', $sss));
}
function liste_h(array $l, string $cls = 'tik'): string {
  return '<ul class="' . $cls . '">' . implode('', array_map(fn($m) => '<li>' . esc($m) . '</li>', $l)) . '</ul>';
}
function adim_h(array $adimlar): string {
  $o = '';
  foreach ($adimlar as $i => [$ad, $not]) $o .= '<li><span class="adim-no">' . ($i + 1) . '</span><h3>' . esc($ad) . '</h3><p>' . esc($not) . '</p></li>';
  return '<ol class="zaman zaman-3">' . $o . '</ol>';
}

function page_wa(): string {
  $_ = fn($v) => $v;
  $wa = esc(wa('Merhaba, alfalen.com sitesinden yazıyorum. WhatsApp yapay zekâ asistanı hakkında bilgi almak istiyorum.'));
  $yapar = ['Fiyat, adres, çalışma saati gibi sık soruları sizin bilgilerinizle cevaplar', 'Randevu, rezervasyon ve teklif taleplerini ad ve telefonla birlikte toplar', 'Müşteri hangi dilde yazarsa o dilde cevap verir',
    'Önemli bir konuşmayı özetiyle birlikte WhatsApp’ınıza bildirir', 'Siz konuşmaya girince kenara çekilir', 'Bilmediği konuda uydurmaz, sizi devreye sokar'];
  $kimler = ['Oteller ve pansiyonlar', 'Klinikler ve sağlık merkezleri', 'Galeriler ve emlak ofisleri', 'Restoranlar ve kafeler', 'Eğitim kurumları ve kurslar', 'Danışmanlar ve serbest çalışanlar'];
  $adim = adim_h([['Bilgilerinizi topluyoruz', 'Hizmetleriniz, fiyatlarınız ve sık gelen sorular asistanın bilgi kaynağı olur.'],
    ['WhatsApp Business API kurulumu', 'Numara onayı, mesaj şablonları ve güvenli bağlantı bizde; Meta tarafındaki işleri biz yürütüyoruz.'],
    ['Test edip yayına alıyoruz', 'Birlikte deniyoruz; cevaplar sizin üslubunuza uyunca hattı açıyoruz.']]);
  return layout(['path' => '/whatsapp-asistani', 'title' => 'WhatsApp Yapay Zekâ Asistanı ve Chatbot Kurulumu',
    'description' => 'İşletmeniz için WhatsApp yapay zekâ asistanı (chatbot): 7/24 ilk cevap, randevu ve teklif toplama, çok dilli destek, size bildirim. WhatsApp Business API kurulumu dahil, +7.500 TL + KDV.',
    'ld' => [faq_ld(WA_SSS), ['@type' => 'Service', 'name' => t('WhatsApp yapay zekâ asistanı'), 'serviceType' => 'WhatsApp chatbot', 'provider' => ['@id' => site_url() . '/#alfalen'], 'areaServed' => 'Worldwide']],
    'body' => <<<HTML
<section class="sayfa-bas"><div class="wrap"><h1>WhatsApp yapay zekâ asistanı</h1><p class="lead">İşletmenizin WhatsApp hattına yazan herkese gece gündüz, saniyeler içinde ilk cevabı veren dijital asistan. Sık soruları cevaplar, randevu ve teklif taleplerini toplar, önemli konuşmayı size aktarır.</p>
<div class="hero-btns"><a class="btn btn-parlak" href="$wa" target="_blank" rel="noopener">{$_(WA_ICON)}Asistanı konuşalım</a><a class="btn btn-cizgi" href="/iletisim?konu=whatsapp">İletişim formu</a></div></div></section>
<section class="blok"><div class="wrap konu-iki">
  <div><h2>Neler yapar?</h2>{$_(liste_h($yapar))}</div>
  <div><h2>Kimler için?</h2>{$_(liste_h($kimler, 'etiketler'))}<p class="kucuk">Gece gelen mesajı sabaha bırakmak istemeyen her işletme için.</p></div>
</div></section>
<section class="blok blok-beyaz"><div class="wrap"><div class="blok-bas"><h2>Üç adımda kurulum</h2></div>$adim</div></section>
<section class="blok"><div class="wrap konu-fiyat">
  <h2>Fiyat</h2>
  <p><b>Kurulum +7.500 TL + KDV.</b> Meta kurulumu dahildir. Yapay zekâ ve WhatsApp kullanım ücretleri aracısız olarak doğrudan sizin hesabınıza yansır, üzerine ücret eklemeyiz. Örneğin 10 dolarlık yüklemeyle yapay zekâ yaklaşık 10.000 mesaja cevap verir. WhatsApp’ta her ay ilk 1.000 cevap ücretsizdir; sonrasında 1.000 cevap yaklaşık 1 dolardır.</p>
  <p><a href="/fiyatlar">Tüm fiyatları görün</a></p>
</div></section>
<section class="blok blok-beyaz"><div class="wrap sss-kap"><h2>Sık sorulanlar</h2><div class="sss">{$_(sss_h(WA_SSS))}</div></div></section>
{$_(cta_bant('Müşterileriniz cevapsız kalmasın'))}
HTML]);
}

function page_ig(): string {
  $_ = fn($v) => $v;
  $wa = esc(wa('Merhaba, alfalen.com sitesinden yazıyorum. Instagram yorum ve DM asistanı hakkında bilgi almak istiyorum.'));
  $yapar = ['Gönderinize anahtar kelime yazan kişiye DM’den bağlantı, rehber ya da bilgi gönderir', 'Yorumun altına kısa bir “DM’den gönderdim” cevabı yazar', 'DM’den gelen soruları sizin bilgilerinizle, yapay zekâ ile cevaplar',
    'Randevu, sipariş ve fiyat taleplerini toplayıp WhatsApp’ınıza bildirir', 'Siz konuşmaya girince kenara çekilir', 'Bilmediği konuda uydurmaz, konuşmayı size aktarır'];
  $kimler = ['Reels ve kampanya paylaşan işletmeler', 'Klinikler, güzellik merkezleri, spor salonları', 'Oteller, restoranlar, kafeler', 'Galeriler ve emlak ofisleri', 'Eğitmenler, danışmanlar ve içerik üreticileri', 'Kurslar ve eğitim kurumları'];
  $adim = adim_h([['Anahtar kelimeleri ve bilgileri belirliyoruz', 'Hangi kelimeye ne gönderileceğini, sık gelen soruları ve cevaplarınızı birlikte yazıyoruz.'],
    ['Hesabınızı resmî yolla bağlıyoruz', 'Meta uygulaması ve izinler bizde; hesabınızı Instagram’ın giriş ekranından siz onaylarsınız.'],
    ['Deneyip yayına alıyoruz', 'Birlikte test ediyoruz; cevaplar sizin üslubunuza uyunca sistemi açıyoruz.']]);
  return layout(['path' => '/instagram-asistani', 'title' => 'Instagram Yorum ve DM Asistanı (Otomatik Mesaj) Kurulumu',
    'description' => 'Instagram’da yorum yazana otomatik DM, gelen mesajlara 7/24 yapay zekâ ile cevap, önemli konuşmalar için WhatsApp bildirimi. Meta’nın resmî API’si, şifre gerekmez. Kurulum +7.500 TL + KDV.',
    'ld' => [faq_ld(IG_SSS), ['@type' => 'Service', 'name' => t('Instagram yorum ve DM asistanı'), 'serviceType' => 'Instagram DM automation', 'provider' => ['@id' => site_url() . '/#alfalen'], 'areaServed' => 'Worldwide']],
    'body' => <<<HTML
<section class="sayfa-bas"><div class="wrap"><h1>Instagram yorum ve DM asistanı</h1><p class="lead">Gönderinize “bilgi”, “fiyat” ya da belirlediğiniz bir kelimeyi yazan herkese saniyeler içinde DM’den mesaj gider. Instagram’dan gelen sorular gece gündüz cevaplanır, önemli konuşmalar size aktarılır.</p>
<div class="hero-btns"><a class="btn btn-parlak" href="$wa" target="_blank" rel="noopener">{$_(WA_ICON)}Asistanı konuşalım</a><a class="btn btn-cizgi" href="https://www.instagram.com/alfalen.web/" target="_blank" rel="noopener">Kendiniz deneyin</a></div>
<p class="kucuk">Denemek için @alfalen.web hesabındaki herhangi bir gönderiye <b>REHBER</b> yazın; birkaç dakika içinde DM’den mesaj gelir.</p></div></section>
<section class="blok"><div class="wrap konu-iki">
  <div><h2>Neler yapar?</h2>{$_(liste_h($yapar))}</div>
  <div><h2>Kimler için?</h2>{$_(liste_h($kimler, 'etiketler'))}<p class="kucuk">Yorumlara “fiyat?” yazıp cevap alamayan müşteriyi kaybetmek istemeyen her işletme için.</p></div>
</div></section>
<section class="blok blok-beyaz"><div class="wrap"><div class="blok-bas"><h2>Üç adımda kurulum</h2></div>$adim</div></section>
<section class="blok"><div class="wrap konu-fiyat">
  <h2>Fiyat</h2>
  <p><b>Kurulum +7.500 TL + KDV.</b> Meta kurulumu ve anahtar kelime kuralları dahildir. WhatsApp yapay zekâ asistanıyla birlikte <b>12.500 TL + KDV</b>. Bize aylık abonelik ödemezsiniz; Instagram mesajları için Meta ücret almaz, yapay zekâ kullanım ücreti aracısız olarak doğrudan sizin hesabınıza yansır.</p>
  <p><a href="/fiyatlar">Tüm fiyatları görün</a> · <a href="/whatsapp-asistani">WhatsApp asistanı</a></p>
</div></section>
<section class="blok blok-beyaz"><div class="wrap sss-kap"><h2>Sık sorulanlar</h2><div class="sss">{$_(sss_h(IG_SSS))}</div></div></section>
{$_(cta_bant('Yorumlar cevapsız, mesajlar sabaha kalmasın'))}
HTML]);
}

const SOSYAL_SSS = [
  ['Hesaplarımın şifresini vermem gerekiyor mu?', 'Hayır. Sistemi hesaplarınıza platformların resmî bağlantı yöntemleriyle bağlıyoruz; şifrenizi istemiyoruz.'],
  ['Takipçi satın alıyor musunuz?', 'Hayır. Takipçi ya da beğeni satın almak ve bot kullanmak hesabınıza zarar verir. Yalnızca platform kurallarına uygun, kalıcı yöntemlerle çalışıyoruz.'],
  ['Sosyal medyamı bir ajans yönetiyor, yine de kurabilir miyiz?', 'Evet. Sistem hesaplarınızı bağımsız olarak inceler ve sonuçları size açıkça raporlar.'],
  ['Ücret nasıl belirleniyor?', 'Hesap sayısına ve platformlara göre. Kısa bir görüşmeden sonra yazılı teklif veriyoruz.'],
];

function page_sosyal(): string {
  $_ = fn($v) => $v;
  $wa = esc(wa('Merhaba, alfalen.com sitesinden yazıyorum. Sosyal medya danışmanlığı hakkında bilgi almak istiyorum.'));
  $yapilan = ['İşletmenize özel, yapay zekâ destekli analiz sistemi kurulumu', 'Instagram, YouTube ve TikTok hesaplarının düzenli takibi', 'Müşteri ve takipçi artışına yönelik net öneriler', 'Anlaşılır, düzenli raporlar'];
  $kimler = ['İçerik üreticileri', 'Danışmanlar ve eğitmenler', 'Oteller, restoranlar ve kafeler', 'Okullar ve eğitim kurumları', 'Yerel işletmeler', 'Markalar ve e-ticaret'];
  $adim = adim_h([['Tanışma', 'Hesaplarınızı ve hedeflerinizi dinliyoruz.'],
    ['Sistemi kuruyoruz', 'Yapay zekâ destekli analiz sistemini hesaplarınıza bağlayıp işletmenize göre ayarlıyoruz.'],
    ['Sonuçları takip ediyoruz', 'Sistem düzenli olarak öneri ve rapor üretir; biz de yanınızda oluruz.']]);
  return layout(['path' => '/sosyal-medya-danismanligi', 'title' => 'Sosyal Medya Danışmanlığı ve Yapay Zekâ Analizi',
    'description' => 'Sosyal medya danışmanlığı: Instagram, YouTube ve TikTok hesaplarınızı yapay zekâ ile analiz eden ve müşteri, takipçi artışınıza yol gösteren sistemi işletmenize özel kuruyoruz. Takipçi satın alma yok.',
    'ld' => [faq_ld(SOSYAL_SSS), ['@type' => 'Service', 'name' => t('Sosyal medya danışmanlığı'), 'serviceType' => 'Social media consulting', 'provider' => ['@id' => site_url() . '/#alfalen'], 'areaServed' => 'Worldwide']],
    'body' => <<<HTML
<section class="sayfa-bas"><div class="wrap"><h1>Sosyal medya danışmanlığı</h1><p class="lead">Sosyal medya hesaplarınızı yapay zekâ ile analiz eden, size daha çok müşteri ve takipçi kazandıracak adımları gösteren sistemi işletmenize özel kuruyoruz.</p>
<div class="hero-btns"><a class="btn btn-parlak" href="$wa" target="_blank" rel="noopener">{$_(WA_ICON)}Bilgi alın</a><a class="btn btn-cizgi" href="/iletisim?konu=sosyal">İletişim formu</a></div></div></section>
<section class="blok"><div class="wrap konu-iki">
  <div><h2>Neler yapıyoruz?</h2>{$_(liste_h($yapilan))}</div>
  <div><h2>Kimler için?</h2>{$_(liste_h($kimler, 'etiketler'))}<p class="kucuk">Sosyal medyası bir ajansla yönetilen ama sonuçlarını net göremeyen işletmeler için de.</p></div>
</div></section>
<section class="blok blok-beyaz"><div class="wrap"><div class="blok-bas"><h2>Nasıl çalışıyoruz?</h2></div>$adim</div></section>
<section class="blok"><div class="wrap konu-fiyat">
  <h2>Neden farklı?</h2>
  <p>Büyüme vaat eden araçların çoğu takipçi satın alma ya da otomatik beğeni gibi hesabınıza zarar veren yöntemler kullanır. Biz yalnızca platformların kurallarına uygun, kalıcı yöntemlerle çalışıyoruz.</p>
</div></section>
<section class="blok blok-beyaz"><div class="wrap sss-kap"><h2>Sık sorulanlar</h2><div class="sss">{$_(sss_h(SOSYAL_SSS))}</div></div></section>
{$_(cta_bant('Hesabınız neden büyümüyor, birlikte bakalım'))}
HTML]);
}

const OYUN_SSS = [
  ['Oyun hangi cihazlarda çalışır?', 'Telefon, tablet, bilgisayar ve tarayıcıda. Oyunu kurulum gerektirmeden bir bağlantıyla açılacak şekilde de hazırlayabiliyoruz.'],
  ['Senaryoyu bizim mi yazmamız gerekiyor?', 'Hayır. Bir fikriniz ya da öğretmek istediğiniz konu yeterli; senaryoyu birlikte geliştiriyoruz.'],
  ['Ücret nasıl belirleniyor?', 'Oyunun kapsamına, bölüm sayısına ve platformlara göre. Kısa bir görüşmeden sonra yazılı teklif veriyoruz.'],
];

function page_oyun(): string {
  $_ = fn($v) => $v;
  $wa = esc(wa('Merhaba, alfalen.com sitesinden yazıyorum. Eğitici oyun tasarımı hakkında bilgi almak istiyorum.'));
  $yapilan = ['Senaryo, karakter ve bölüm tasarımı', 'Ders konusuna ve yaş grubuna uygun içerik', 'Telefon, tablet, bilgisayar ve tarayıcıda çalışan oyunlar', 'Kamera ve hareketle oynanan etkileşimli oyunlar', 'Puan, seviye ve ilerleme takibi', 'İsteğe bağlı çok dilli oyunlar'];
  $kimler = ['Okullar ve öğretmenler', 'Eğitim kurumları ve kurslar', 'Müzeler ve bilim merkezleri', 'Markalar ve kurumlar', 'Proje ve yarışma takımları'];
  $adim = adim_h([['Senaryoyu konuşuyoruz', 'Öğretmek istediğiniz konuyu, hedef kitleyi ve oyunun hikâyesini birlikte belirliyoruz.'],
    ['Tasarlıyor ve geliştiriyoruz', 'Oyunu adım adım geliştiriyor, her aşamada size deneme sürümü gönderiyoruz.'],
    ['Yayına alıyoruz', 'Oyunu istediğiniz platformda yayına alıyor, güncellemelerde yanınızda oluyoruz.']]);
  return layout(['path' => '/egitici-oyun-tasarimi', 'title' => 'Eğitici Oyun Tasarımı ve Geliştirme',
    'description' => 'Eğitici oyun tasarımı: istediğiniz senaryoya göre telefon, tablet, bilgisayar ve tarayıcıda çalışan eğitsel oyunlar. Okullar, eğitim kurumları ve markalar için; Antalya’da yüz yüze, her yerde online.',
    'ld' => [faq_ld(OYUN_SSS), ['@type' => 'Service', 'name' => t('Eğitici oyun tasarımı'), 'serviceType' => 'Educational game design and development', 'provider' => ['@id' => site_url() . '/#alfalen'], 'areaServed' => 'Worldwide']],
    'body' => <<<HTML
<section class="sayfa-bas"><div class="wrap"><h1>Eğitici oyun tasarımı</h1><p class="lead">Aklınızdaki senaryoyu her platformda çalışan bir oyuna dönüştürüyoruz: telefon, tablet, bilgisayar ya da doğrudan tarayıcı. Öğretirken eğlendiren oyunlar.</p>
<div class="hero-btns"><a class="btn btn-parlak" href="$wa" target="_blank" rel="noopener">{$_(WA_ICON)}Oyun fikrimi anlatayım</a><a class="btn btn-cizgi" href="/iletisim?konu=oyun">İletişim formu</a></div></div></section>
<section class="blok"><div class="wrap konu-iki">
  <div><h2>Neler yapıyoruz?</h2>{$_(liste_h($yapilan))}</div>
  <div><h2>Kimler için?</h2>{$_(liste_h($kimler, 'etiketler'))}</div>
</div></section>
<section class="blok blok-beyaz"><div class="wrap"><div class="blok-bas"><h2>Nasıl çalışıyoruz?</h2></div>$adim</div></section>
<section class="blok"><div class="wrap sss-kap"><h2>Sık sorulanlar</h2><div class="sss">{$_(sss_h(OYUN_SSS))}</div></div></section>
{$_(cta_bant('Oyun fikrinizi birlikte hayata geçirelim'))}
HTML]);
}

function page_danis(): string {
  $_ = fn($v) => $v;
  $wa = esc(wa('Merhaba, alfalen.com sitesinden yazıyorum. Proje ve yarışma danışmanlığı hakkında bilgi almak istiyorum.'));
  $yarisma = ['TÜBİTAK 2204-A Lise Öğrencileri Araştırma Projeleri', 'TÜBİTAK 2204-B Ortaokul Öğrencileri Araştırma Projeleri', 'TÜBİTAK 4006 Bilim Fuarları', 'TEKNOFEST teknoloji yarışmaları', 'Ulusal ve uluslararası robotik yarışmaları', 'NASA Space Apps Challenge ve uluslararası proje yarışmaları'];
  $yapilan = ['Proje fikri, araştırma planı ve yöntem', 'Proje raporu, poster ve sunum hazırlığı', 'Robotik, yazılım ve yapay zekâ uygulamaları', 'Jüri sunumu provası ve geri bildirim', 'Öğretmenlere proje yazma ve yürütme eğitimleri'];
  $kimler = ['Okul yöneticileri ve STEM koordinatörleri', 'Danışman öğretmenler', 'Öğrenci takımları ve veliler'];
  $adim = adim_h([['Tanışma', 'Yarışmayı, takımı ve elinizdeki fikri dinliyoruz.'], ['Yol haritası', 'Takvime göre araştırma, geliştirme ve rapor adımlarını planlıyoruz.'], ['Düzenli görüşmeler', 'Yüz yüze ya da online görüşmelerle projeyi başvuruya ve finale hazırlıyoruz.']]);
  return layout(['path' => '/proje-danismanligi', 'title' => 'TÜBİTAK ve TEKNOFEST Proje Danışmanlığı',
    'description' => 'TÜBİTAK 2204, 4006, TEKNOFEST ve robotik yarışmaları için proje danışmanlığı: fikir, yöntem, rapor, poster ve sunum. Okullara, öğretmenlere ve öğrenci takımlarına; Antalya’da yüz yüze, her yerde online.',
    'ld' => [faq_ld(DANIS_SSS), ['@type' => 'Service', 'name' => t('Proje ve yarışma danışmanlığı'), 'serviceType' => 'Educational consulting', 'provider' => ['@id' => site_url() . '/#alfalen'], 'areaServed' => 'TR']],
    'body' => <<<HTML
<section class="sayfa-bas"><div class="wrap"><h1>TÜBİTAK ve TEKNOFEST proje danışmanlığı</h1><p class="lead">Okullara, öğretmenlere ve öğrenci takımlarına; ulusal ve uluslararası proje ve robotik yarışmalarında, tüm branşlarda fikirden finale danışmanlık.</p>
<div class="hero-btns"><a class="btn btn-parlak" href="$wa" target="_blank" rel="noopener">{$_(WA_ICON)}Danışmanlık için yazın</a><a class="btn btn-cizgi" href="/iletisim?konu=danismanlik">İletişim formu</a></div></div></section>
<section class="blok"><div class="wrap konu-iki">
  <div><h2>Hangi yarışmalar?</h2>{$_(liste_h($yarisma))}</div>
  <div><h2>Neler yapıyoruz?</h2>{$_(liste_h($yapilan))}<h3 class="konu-alt">Kimler için?</h3>{$_(liste_h($kimler, 'etiketler'))}</div>
</div></section>
<section class="blok blok-beyaz"><div class="wrap"><div class="blok-bas"><h2>Nasıl çalışıyoruz?</h2></div>$adim</div></section>
<section class="blok"><div class="wrap konu-fiyat">
  <h2>Danışmanınız</h2>
  <p>Cem Yurtlak; STEM ve proje koordinatörü, robotik uzmanı ve {YIL} yıllık yazılım geliştirici. Her yıl öğretmenlere öğrenci projesi yürütme ve proje yazma eğitimleri veriyor; öğrenci takımlarıyla TÜBİTAK, TEKNOFEST ve NASA Space Apps projeleri geliştiriyor.</p>
  <p><a href="/hakkimizda">Hakkımızda</a></p>
</div></section>
<section class="blok blok-beyaz"><div class="wrap sss-kap"><h2>Sık sorulanlar</h2><div class="sss">{$_(sss_h(DANIS_SSS))}</div></div></section>
{$_(cta_bant('Bu yılın projesini birlikte güçlendirelim'))}
HTML]);
}

function page_404(): string {
  return layout(['path' => '/404', 'title' => 'Sayfa bulunamadı', 'noindex' => true, 'body' => '<section class="sayfa-bas"><div class="wrap"><h1>Aradığınız sayfa bulunamadı</h1><p class="lead">Adres değişmiş olabilir.</p><p><a class="btn" href="/">Ana sayfaya dönün</a></p></div></section>']);
}
