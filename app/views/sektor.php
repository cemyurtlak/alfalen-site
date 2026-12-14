<?php
/* ---------- Sektör sayfaları: /web-sitesi/<sektör> (SEO için; her sektörün örnekleri, paketleri ve sık sorulanları) ---------- */
// adres => [DEMO_SEKTORLER anahtarı, başlık, giriş cümlesi, [3 madde]]
const SEKTOR_SAYFA = [
  'otel' => ['otel', 'Otel ve pansiyon web sitesi', 'Odalarınızı, fiyatlarınızı ve müsaitliğinizi gösteren, misafirin doğrudan size yazdığı bir site; rezervasyon talebi komisyonsuz size gelir.', ['Oda tanıtımı, galeri ve konum', 'Panelden güncellenen fiyat ve müsaitlik', 'Misafir sorularını yanıtlayan yapay zekâ asistanı']],
  'restoran' => ['restoran', 'Restoran ve kafe web sitesi', 'Menünüzü, fotoğraflarınızı ve rezervasyon bilgisini tek yerde toplayan, telefonda hızlı açılan bir site.', ['Fiyatlı ve kategorili menü', 'Masa rezervasyonu ve paket sipariş talebi', 'Google Haritalar ve WhatsApp bağlantısı']],
  'dis-klinigi' => ['dis', 'Diş kliniği web sitesi', 'Tedavilerinizi ve hekimlerinizi anlatan, hastanın online randevu talebi bıraktığı bir site.', ['Tedavi sayfaları ve sık sorulan sorular', 'Online randevu ve çalışma saatleri', 'Hasta sorularını yanıtlayan asistan']],
  'oto-galeri' => ['otomotiv', 'Oto galeri web sitesi', 'Araçlarınızı filtrelenebilir ilanlarla gösteren, ilan sitesindeki mağazanızla eşitlenen bir site.', ['Marka, fiyat ve yıla göre filtrelenen ilanlar', 'sahibinden.com mağazasıyla eşitleme', 'Test sürüşü ve “aracını sat” formları']],
  'hastane' => ['hastane', 'Hastane ve poliklinik web sitesi', 'Bölümlerinizi ve randevu sürecini anlatan, hastayı doğru polikliniğe yönlendiren bir site.', ['Bölüm ve hekim sayfaları', 'Online randevu', 'Şikâyete göre poliklinik öneren asistan']],
  'okul' => ['okul', 'Okul web sitesi', 'Velilere okulunuzu, kayıt sürecini ve duyurularınızı anlatan bir site.', ['Kademeler, kulüpler ve kampüs tanıtımı', 'Panelden yayınlanan duyurular', 'Velilerin sorularını yanıtlayan asistan']],
  'guzellik-merkezi' => ['guzellik', 'Güzellik merkezi web sitesi', 'Hizmetlerinizi ve fiyatlarınızı gösteren, müşterinin online randevu aldığı bir site.', ['Hizmet ve fiyat listesi', 'Online randevu ve seans takibi', 'Panelden kampanya duyuruları']],
  'emlak' => ['emlak', 'Emlak ofisi web sitesi', 'İlanlarınızı filtrelenebilir biçimde gösteren, ev sahiplerinden değerleme talebi toplayan bir site.', ['Satılık ve kiralık ilanlar, filtreler', 'sahibinden.com mağazasıyla eşitleme', 'Yabancı müşteriye kendi dilinde cevap veren asistan']],
  'dans-okulu' => ['dans', 'Dans okulu web sitesi', 'Ders programınızı gösteren, öğrencinin derse online yer ayırdığı bir site.', ['Haftalık ders programı', 'Kontenjanlı online rezervasyon', 'Kalan ders hakkı takibi']],
  'spor-salonu' => ['spor', 'Spor salonu web sitesi', 'Üyelik paketlerinizi ve grup derslerinizi gösteren, üyenin derse online yer ayırdığı bir site.', ['Üyelik ve kişisel antrenman ücretleri', 'Grup dersi rezervasyonu', 'Kişisel antrenman seans takibi']],
  'pilates' => ['pilates', 'Pilates merkezi web sitesi', 'Reformer ve mat derslerinizi gösteren, üyenin aletini önceden ayırdığı bir site.', ['Haftalık ders programı', 'Kontenjanlı reformer rezervasyonu', 'Kalan ders hakkı takibi']],
  'hukuk-burosu' => ['hukuk', 'Hukuk bürosu web sitesi', 'Çalışma alanlarınızı meslek kurallarına uygun biçimde anlatan, görüşme randevusu alınan bir site.', ['Reklam yasağına uygun, bilgilendirici içerik', 'Online görüşme randevusu', 'Hukuki görüş vermeyen, randevuya yönlendiren asistan']],
  'mali-musavir' => ['muhasebe', 'Mali müşavir web sitesi', 'Hizmetlerinizi ve vergi takvimini gösteren, mükellefin görüşme randevusu aldığı bir site.', ['Hizmetler ve yeni iş kuracaklara rehber', 'Vergi takvimi ve duyurular', 'Online görüşme randevusu']],
];

function sektor_baglantilar(): string {
  $a = '';
  foreach (SEKTOR_SAYFA as $yol => $s) $a .= '<a href="/web-sitesi/' . $yol . '">' . esc($s[1]) . '</a>';
  return '<nav class="sektor-bag" aria-label="Sektöre göre web sitesi"><h2>Sektöre göre web sitesi</h2><div>' . $a . '</div></nav>';
}

function page_sektor(string $yol): ?string {
  if (!isset(SEKTOR_SAYFA[$yol])) return null;
  [$anahtar, $baslik, $giris, $madde] = SEKTOR_SAYFA[$yol];
  $kart = '';
  foreach (demo_liste() as $paket => $liste) foreach ($liste as [$sektor, $ad, $url, $img]) {
    if ($sektor !== $anahtar) continue;
    $pAd = DEMO_PAKETLER[$paket][0];
    $src = $img === 'ornek-restoran' ? '/images/ornek/ornek-restoran' . (I18n::lang() === 'tr' ? '' : '-en') . '-kart.webp' : '/images/demo/' . $img . '.webp';
    $kart .= '<a class="ors-kart" href="@@' . $url . '" target="_blank" rel="noopener"><div class="tarayici"><div class="tarayici-bar"><i></i><i></i><i></i></div><img src="' . $src . '" width="1200" height="750" alt="" loading="lazy"></div>'
      . '<span class="ors-sektor">' . esc($pAd) . '</span><b><!--i18n-off-->' . esc($ad) . '<!--i18n-on--></b><span class="ors-ac">Örneği açın</span></a>';
  }
  $li = implode('', array_map(fn($m) => '<li>' . esc($m) . '</li>', $madde));
  $sss = ''; $faq = [];
  foreach ([0, 1, 3, 5] as $i) {
    [$q, $c] = SSS[$i];
    $sss .= '<details><summary>' . esc($q) . '</summary><p>' . esc($c) . '</p></details>';
    $faq[] = ['@type' => 'Question', 'name' => t($q), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => t($c)]];
  }
  $yolTam = '/web-sitesi/' . $yol;
  $ld = [
    ['@type' => 'Service', 'name' => t($baslik), 'description' => t($giris), 'serviceType' => t('Web sitesi tasarımı'), 'url' => lurl($yolTam), 'provider' => ['@id' => site_url() . '/#alfalen'],
      'areaServed' => [['@type' => 'City', 'name' => 'Antalya'], ['@type' => 'Country', 'name' => 'Türkiye']],
      'offers' => ['@type' => 'AggregateOffer', 'priceCurrency' => 'TRY', 'lowPrice' => '10000', 'highPrice' => '30000', 'description' => t('Fiyatlara KDV dahil değildir.')]],
    ['@type' => 'FAQPage', 'mainEntity' => $faq],
    ['@type' => 'BreadcrumbList', 'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => 'Alfalen', 'item' => lurl('/')], ['@type' => 'ListItem', 'position' => 2, 'name' => t('Örnek siteler'), 'item' => lurl('/ornek-siteler')], ['@type' => 'ListItem', 'position' => 3, 'name' => t($baslik), 'item' => lurl($yolTam)]]],
  ];
  return layout(['path' => $yolTam, 'title' => $baslik, 'description' => $giris, 'ld' => $ld,
    'body' => '<section class="sayfa-bas"><div class="wrap"><h1>' . esc($baslik) . '</h1><p class="lead">' . esc($giris) . '</p></div></section>'
      . '<section class="blok"><div class="wrap sektor-ust"><div><h2>Sitenizde neler olur</h2><ul class="tik">' . $li . '</ul></div><p class="sektor-not">' . esc(FIYAT_NOT) . '</p></div></section>'
      . '<section class="ors-paket ors-acik"><div class="wrap"><header class="ors-bas"><div><h2>Bu sektör için örnek siteler</h2><p>Üç paketin her biri için hazırladığımız örnekler. Hepsi gerçekten çalışır; yeni sekmede açılır.</p></div></header><div class="ors-kartlar sektor-kartlar">' . $kart . '</div></div></section>'
      . '<section class="blok"><div class="wrap"><h2>Sık sorulan sorular</h2><div class="sss">' . $sss . '</div><p class="blok-alt"><a href="/fiyatlar">Paketleri ve ek hizmetleri karşılaştırın</a> · <a href="/ornek-siteler">Bütün örnek siteler</a></p>' . sektor_baglantilar() . '</div></section>'
      . cta_bant('Sizin siteniz de böyle olsun')]);
}
