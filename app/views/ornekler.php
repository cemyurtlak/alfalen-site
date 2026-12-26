<?php
// Örnek siteler: /ornek-siteler (7 dil, Alfalen tasarımı) ve demolar (/ornek/restoran …).
// Demolar gerçek olmayan örnek işletmelerdir; her sayfada "örnek site" şeridi bulunur, arama motorlarına kapalıdır (noindex).
// Demolar Türkçe + İngilizce çalışır (/en/ornek/restoran İngilizce; diğer dil önekleri İngilizce açılır).

/* ---------- Restoran demosu: tek veri kaynağı (sayfa ve sipariş asistanı buradan okur) ---------- */
const RESTORAN = [
  'ad' => 'Pupa Balık & Meze',
  'kisa' => 'Pupa',
  'yer' => ['tr' => 'Kaleiçi, Antalya', 'en' => 'Kaleiçi, Antalya'],
  'saat' => '12:00–23:30',
  'masa' => 12, // masa sayısı; masadaki QR kodu siteyi ?masa=N ile açar
  'rezervasyon' => ['kisi' => [1, 10], 'son' => '22:00'],
  'odeme' => ['tr' => 'Masada kart veya nakit', 'en' => 'Card or cash at the table'],
  'kategoriler' => [
    'meze' => ['tr' => 'Mezeler', 'en' => 'Meze'],
    'ara' => ['tr' => 'Ara sıcaklar', 'en' => 'Hot starters'],
    'balik' => ['tr' => 'Balıklar', 'en' => 'Fish'],
    'salata' => ['tr' => 'Salatalar', 'en' => 'Salads'],
    'tatli' => ['tr' => 'Tatlılar', 'en' => 'Desserts'],
    'icecek' => ['tr' => 'İçecekler', 'en' => 'Drinks'],
  ],
  // id => [kategori, fiyat (TL), tr ad, en ad, tr açıklama, en açıklama]
  'menu' => [
    'haydari'   => ['meze', 180, 'Haydari', 'Haydari', 'Süzme yoğurt, dereotu, sarımsak, kuru nane', 'Strained yoghurt, dill, garlic, dried mint'],
    'patlican'  => ['meze', 190, 'Közlenmiş patlıcan', 'Smoked aubergine', 'Közde patlıcan, zeytinyağı, sarımsak', 'Fire-roasted aubergine, olive oil, garlic'],
    'borulce'   => ['meze', 220, 'Deniz börülcesi', 'Samphire', 'Zeytinyağlı, limonlu, sarımsaklı', 'With olive oil, lemon and garlic'],
    'atom'      => ['meze', 180, 'Atom', 'Atom', 'Yoğurt, kuru biber, tereyağı', 'Yoghurt, dried chilli, brown butter'],
    'humus'     => ['meze', 170, 'Humus', 'Hummus', 'Tahinli, sıcak servis', 'With tahini, served warm'],
    'kalamar'   => ['ara', 420, 'Kalamar tava', 'Fried calamari', 'Tarator sos ile', 'With tarator sauce'],
    'karides'   => ['ara', 480, 'Karides güveç', 'Shrimp casserole', 'Domates, biber, kaşar', 'Tomato, pepper, melted cheese'],
    'pacanga'   => ['ara', 340, 'Paçanga böreği', 'Paçanga börek', 'Pastırma, kaşar, biber', 'Pastrami, cheese, pepper'],
    'ahtapot'   => ['ara', 690, 'Ahtapot ızgara', 'Grilled octopus', 'Zeytinyağı ve limon', 'Olive oil and lemon'],
    'levrek'    => ['balik', 650, 'Levrek ızgara', 'Grilled sea bass', 'Bütün, roka ve soğan salatasıyla', 'Whole, with rocket and onion salad'],
    'cipura'    => ['balik', 620, 'Çipura ızgara', 'Grilled sea bream', 'Bütün, roka ve soğan salatasıyla', 'Whole, with rocket and onion salad'],
    'lagos'     => ['balik', 780, 'Lagos şiş', 'Grouper skewers', 'Biber ve domatesle', 'With pepper and tomato'],
    'sardalya'  => ['balik', 380, 'Sardalya tava', 'Fried sardines', 'Mısır unu ile, limonla', 'Cornmeal coated, with lemon'],
    'roka'      => ['salata', 160, 'Roka salatası', 'Rocket salad', 'Roka, kırmızı soğan, nar ekşisi', 'Rocket, red onion, pomegranate molasses'],
    'gavurdagi' => ['salata', 190, 'Gavurdağı', 'Gavurdağı salad', 'Domates, ceviz, nar ekşisi', 'Tomato, walnut, pomegranate molasses'],
    'sutlac'    => ['tatli', 160, 'Fırın sütlaç', 'Baked rice pudding', 'Ev yapımı', 'Homemade'],
    'helva'     => ['tatli', 190, 'İrmik helvası', 'Semolina halva', 'Dondurma ile, sıcak', 'Warm, with ice cream'],
    'ayran'     => ['icecek', 50, 'Ayran', 'Ayran', '', ''],
    'limonata'  => ['icecek', 90, 'Ev yapımı limonata', 'Homemade lemonade', 'Taze nane ile', 'With fresh mint'],
    'soda'      => ['icecek', 40, 'Maden suyu', 'Mineral water', '', ''],
  ],
  'one_cikan' => ['levrek', 'kalamar', 'borulce'],
  'kampanya' => [
    ['tr' => ['Hafta içi öğle', 'Günün balığı, salata ve içecek: 590 ₺. Pazartesi–Cuma 12:00–15:00.'], 'en' => ['Weekday lunch', 'Fish of the day, salad and a drink: 590 ₺. Mon–Fri 12:00–15:00.']],
    ['tr' => ['İki kişilik deniz sofrası', '4 meze, 2 balık ve tatlı: 2.150 ₺. Akşam rezervasyonla.'], 'en' => ['Sea table for two', '4 meze, 2 fish and dessert: 2,150 ₺. Evenings, booking required.']],
    ['tr' => ['Doğum gününüz bizden', 'Doğum gününüzde masanıza tatlı ikramımız.'], 'en' => ['Birthday treat', 'Dessert on the house on your birthday.']],
  ],
];

/* ---------- Örnek siteler listesi (Alfalen sitesinde, 7 dil) ---------- */
// Paket örnekleri app/views/demolar.php içindedir (DEMO_HARITA); restoran dinamik örneği bu dosyadaki /ornek/restoran'dır.
function page_ornek_siteler(): string {
  $bolum = ''; $i = 0;
  $ozet = ['tanitim' => 'Tek sayfada işletmenizi, hizmetlerinizi ve iletişim bilgilerinizi anlatan site.', 'kurumsal' => 'Hizmetler, hakkımızda, galeri ve iletişim gibi bölümleri olan çok sayfalı site.', 'dinamik' => 'Fiyat, müsaitlik, randevu, ilan ya da menü gibi bilgilerin panelden güncellendiği site; site içi yapay zekâ asistanı hediye.'];
  foreach (demo_liste() as $paket => $liste) {
    [$pAd, $pTl] = DEMO_PAKETLER[$paket];
    $kart = '';
    foreach ($liste as [$sektor, $ad, $url, $img]) {
      $src = $img === 'ornek-restoran' ? '/images/ornek/ornek-restoran' . (I18n::lang() === 'tr' ? '' : '-en') . '-kart.webp' : '/images/demo/' . $img . '.webp';
      $kart .= '<a class="ors-kart" href="@@' . $url . '" target="_blank" rel="noopener"><div class="tarayici"><div class="tarayici-bar"><i></i><i></i><i></i></div><img src="' . $src . '" width="1200" height="750" alt="" loading="lazy"></div>'
        . '<span class="ors-sektor">' . esc(DEMO_SEKTORLER[$sektor]) . '</span><b><!--i18n-off-->' . esc($ad) . '<!--i18n-on--></b><span class="ors-ac">Örneği açın</span></a>';
    }
    $bolum .= '<section class="ors-paket' . ($i++ % 2 ? ' ors-acik' : '') . '"><div class="wrap"><header class="ors-bas"><div><h2>' . esc($pAd) . '</h2><p>' . esc($ozet[$paket]) . '</p></div><p class="ors-fiyat"><b>' . esc($pTl) . ' TL + KDV</b><span>başlangıç fiyatı</span></p></header><div class="ors-kartlar">' . $kart . '</div></div></section>';
  }
  return layout(['path' => '/ornek-siteler', 'title' => 'Örnek Siteler', 'description' => 'Her paket için birçok sektörden örnek siteler: site yaptırdığınızda neye sahip olacağınızı görün.',
    'body' => '<section class="sayfa-bas"><div class="wrap"><h1>Örnek siteler</h1><p class="lead">Her paket için birçok sektörden örnekler. Site yaptırdığınızda tam olarak neye sahip olacağınızı burada görün; örnekler yeni sekmede açılır.</p></div></section>'
      . $bolum . '<section class="blok"><div class="wrap"><p class="blok-alt"><a href="/fiyatlar">Paketleri ve ek hizmetleri karşılaştırın</a></p>' . sektor_baglantilar() . '</div></section>' . cta_bant()]);
}

/* ---------- İşletmenin adıyla örnek siteler (Aşama 51; Instagram DM'den gelinir, noindex) ---------- */
function page_siteni_gor(): string {
  $k = demo_kisi();
  $q = $k === '' ? '' : '?ad=' . rawurlencode($k);
  $kart = '';
  foreach (DEMO_HARITA['kurumsal'] as $sektor => $slug) {
    $kart .= '<a class="ors-kart" href="/ornek/' . $slug . $q . '" target="_blank" rel="noopener"><div class="tarayici"><div class="tarayici-bar"><i></i><i></i><i></i></div><img src="/images/demo/kart-' . $slug . '.webp" width="1200" height="750" alt="" loading="lazy"></div>'
      . '<b>' . esc(DEMO_SEKTORLER[$sektor]) . '</b><span class="ors-ac">' . ($k === '' ? 'Örneği açın' : esc($k) . ' ile açın') . '</span></a>';
  }
  $bas = $k === '' ? '<h1>İşletmenizin adıyla örnek site</h1><p class="lead">İşletmenizin adını yazın, sektörünüzü seçin; örnek sitenin sizin adınızla nasıl görüneceğine hemen bakın.</p>'
    : '<h1>' . esc($k) . ' için örnek siteler</h1><p class="lead">Sektörünüzü seçin, sitenin <b>' . esc($k) . '</b> adıyla nasıl görüneceğine bakın. Örnekler yeni sekmede açılır; metinler ve fotoğraflar örnektir, gerçek sitenizde sizin bilgileriniz olur.</p>';
  $form = '<form class="sg-form" method="get" action="/siteni-gor"><label for="sg-ad">İşletmenizin adı</label><input id="sg-ad" name="ad" maxlength="40" value="' . esc($k) . '" placeholder="Örn. Deniz Kafe" required><button class="btn" type="submit">Göster</button></form>';
  $body = '<!--i18n-off--><section class="sayfa-bas"><div class="wrap">' . $bas . $form . '</div></section>'
    . '<section class="ors-paket"><div class="wrap"><div class="ors-kartlar">' . $kart . '</div></div></section>'
    . '<section class="blok"><div class="wrap"><p class="blok-alt">Beğendiğiniz bir tasarım varsa <a href="/iletisim">bize yazın</a> ya da Instagram\'da <b>@alfalen.web</b> hesabına DM atın; içerikleri, fotoğrafları ve renkleri işletmenize göre birlikte hazırlayalım. <a href="/fiyatlar">Paketler ve fiyatlar</a></p></div></section><!--i18n-on-->'
    . '<style>.sg-form{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-top:22px}.sg-form label{width:100%;font-weight:600}.sg-form input{flex:1;min-width:220px;padding:12px 14px;border:1px solid #d6d0c6;border-radius:12px;font:inherit}</style>';
  return layout(['path' => '/siteni-gor', 'title' => 'İşletmenizin adıyla örnek site', 'description' => 'İşletmenizin adını yazın, sektörünüzü seçin; örnek sitenin sizin adınızla nasıl görüneceğine bakın.', 'noindex' => true, 'tek_dil' => true, 'body' => $body]);
}

/* ---------- Restoran demosu sayfası (kendi tasarımı; Alfalen çevirisinden geçmez) ---------- */
function page_ornek_restoran(string $L): string {
  $L = $L === 'tr' ? 'tr' : 'en';
  $R = RESTORAN;
  $T = fn(string $tr, string $en) => $L === 'tr' ? $tr : $en;
  $V = asset_version();
  $tl = fn(int $n) => number_format($n, 0, ',', '.') . "\u{00A0}₺";
  $base = $L === 'tr' ? '/ornek/restoran' : '/en/ornek/restoran';
  $alf = I18n::lang() === 'tr' ? '' : '/' . I18n::lang(); // Alfalen bağlantıları ziyaretçinin dilinde
  $ad = fn(array $m) => $L === 'tr' ? $m[2] : $m[3];

  // Menü: kategori sekmeleri + liste
  $sek = ''; $liste = ''; $i = 0;
  foreach ($R['kategoriler'] as $k => $kad) {
    $sek .= '<button type="button" role="tab" data-kat="' . $k . '" aria-selected="' . ($i === 0 ? 'true' : 'false') . '">' . esc($kad[$L]) . '</button>';
    $li = ''; $n = 0;
    foreach ($R['menu'] as $id => $m) {
      if ($m[0] !== $k) continue;
      $acik = $L === 'tr' ? $m[4] : $m[5];
      $li .= '<li style="--i:' . $n++ . '"><div class="yemek"><span class="y-ad">' . esc($ad($m)) . '</span><span class="y-nokta" aria-hidden="true"></span><span class="y-fiyat">' . $tl($m[1]) . '</span></div>'
        . '<div class="y-alt"><p>' . esc($acik) . '</p><button type="button" class="y-ekle" data-ekle="' . $id . '" aria-label="' . esc($ad($m)) . ': ' . $T('siparişe ekle', 'add to order') . '">+ ' . $T('Ekle', 'Add') . '</button></div></li>';
    }
    $liste .= '<ul class="menu-liste" data-liste="' . $k . '"' . ($i === 0 ? '' : ' hidden') . '>' . $li . '</ul>';
    $i++;
  }
  $one = '';
  foreach ($R['one_cikan'] as $id) {
    $m = $R['menu'][$id];
    $one .= '<figure class="one"><img src="/images/ornek/restoran-' . $id . '.webp" width="800" height="1000" alt="' . esc($ad($m)) . '" loading="lazy"><figcaption><b>' . esc($ad($m)) . '</b><span>' . $tl($m[1]) . '</span><button type="button" class="one-ekle" data-ekle="' . $id . '" aria-label="' . esc($ad($m)) . ': ' . $T('siparişe ekle', 'add to order') . '">+</button></figcaption></figure>';
  }
  $kamp = '';
  foreach ($R['kampanya'] as $n => $k) $kamp .= '<article class="kamp kamp-' . $n . ' gor"><h3>' . esc($k[$L][0]) . '</h3><p>' . esc($k[$L][1]) . '</p></article>';
  // Kayan şerit: balık adları
  $serit = '';
  foreach ($R['menu'] as $m) if ($m[0] === 'balik' || $m[0] === 'ara') $serit .= '<span>' . esc($ad($m)) . '</span><i aria-hidden="true">✦</i>';

  $menuJson = [];
  foreach ($R['menu'] as $id => $m) $menuJson[$id] = ['ad' => $ad($m), 'fiyat' => $m[1]];
  $cfg = esc(js_json(['lang' => $L, 'menu' => $menuJson, 'chat' => chat_on(), 'masaSayisi' => $R['masa']]));
  $title = esc($R['ad'] . ' · ' . $T('Örnek restoran sitesi', 'Sample restaurant website') . ' | Alfalen');
  $son = $R['rezervasyon']['son']; [$k1, $k2] = $R['rezervasyon']['kisi'];

  return <<<HTML
<!doctype html>
<html lang="$L">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>$title</title>
<meta name="robots" content="noindex, follow">
<meta name="description" content="{$T('Alfalen’in hazırladığı örnek restoran sitesi: menü, kampanyalar, masadan sipariş ve rezervasyon için yapay zekâ asistanı.', 'A sample restaurant website by Alfalen: menu, offers and an AI assistant for table ordering and reservations.')}">
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="preload" href="/fonts/lora-italic.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/css/ornek-restoran.css?v=$V">
<meta name="theme-color" content="#0f2c3a">
</head>
<body>
<div class="demo-serit" role="note">
  <p><b>{$T('Örnek site', 'Sample website')}</b> <span>{$T('Dinamik web sitesi + site içi yapay zekâ asistanı', 'Dynamic website + website AI assistant')}</span></p>
  <nav><a href="$alf/fiyatlar">{$T('Paket ve fiyatlar', 'Packages & prices')}</a><a href="$alf/ornek-siteler">{$T('Diğer örnekler', 'More samples')}</a></nav>
</div>

<header class="ust">
  <a class="marka" href="$base"><span class="m-ad">Pupa</span><span class="m-alt">{$T('Balık & Meze', 'Fish & Meze')} · Kaleiçi</span></a>
  <nav class="ust-nav" aria-label="{$T('Menü', 'Menu')}"><a href="#menu">{$T('Menü', 'Menu')}</a><a href="#kampanyalar">{$T('Kampanyalar', 'Offers')}</a><a href="#biz">{$T('Hikâyemiz', 'Our story')}</a><a href="#ulasim">{$T('Ulaşım', 'Find us')}</a></nav>
  <div class="ust-sag"><span class="dil"><a href="/ornek/restoran"{$T(' aria-current="true"', '')}>TR</a><a href="/en/ornek/restoran"{$T('', ' aria-current="true"')}>EN</a></span><button type="button" class="dugme" data-asistan-ac="rez">{$T('Rezervasyon', 'Book a table')}</button></div>
</header>

<main>
<section class="kahraman">
  <div class="k-metin">
    <h1><span class="satir">{$T('Sabah limandan,', 'From the harbour at dawn,')}</span> <span class="satir"><em>{$T('akşam sofranızda.', 'to your table by dusk.')}</em></span></h1>
    <p>{$T('Kaleiçi’nin taş sokaklarında günlük balık, ev yapımı meze ve denize karşı uzun akşamlar.', 'Daily fish, homemade meze and long evenings by the sea in the stone streets of Kaleiçi.')}</p>
    <div class="k-dugmeler"><button type="button" class="dugme dugme-buyuk" data-asistan-ac="rez">{$T('Masa ayırtın', 'Book a table')}</button><a class="dugme-cizgi" href="#menu">{$T('Menüye göz atın', 'See the menu')}</a></div>
    <ul class="k-bilgi"><li><b>{$T('Bugün açık', 'Open today')}</b> {$R['saat']}</li><li><b>{$T('Masadan sipariş', 'Order at your table')}</b> {$T('QR kodla, garson beklemeden', 'By QR code, no waiting')}</li></ul>
  </div>
  <figure class="k-gorsel"><img src="/images/ornek/restoran-kahraman.webp" width="1600" height="900" alt="{$T('Limana bakan masada ızgara levrek ve mezeler', 'Grilled sea bass and meze on a harbour-side table')}" fetchpriority="high"></figure>
</section>

<div class="kayan" aria-hidden="true"><div>$serit$serit</div></div>

<section class="menu-bolum" id="menu">
  <div class="baslik gor"><h2>{$T('Menü', 'Menu')}</h2><p>{$T('Balıklarımız her sabah gelir. Masanızdaysanız “+ Ekle” ile seçin, siparişiniz doğrudan mutfağa gitsin.', 'Our fish arrives every morning. At your table? Tap “+ Add” and your order goes straight to the kitchen.')}</p></div>
  <div class="one-cikan">$one</div>
  <div class="sekmeler" role="tablist">$sek</div>
  $liste
  <p class="not">{$T('Fiyatlar örnektir.', 'Prices are examples.')}</p>
</section>

<section class="kampanyalar" id="kampanyalar">
  <h2 class="gor">{$T('Kampanyalar', 'Offers')}</h2>
  <div class="kamp-izgara">$kamp</div>
</section>

<section class="biz" id="biz">
  <figure class="gor"><img src="/images/ornek/restoran-meze.webp" width="900" height="1125" alt="{$T('Meze tabakları', 'Meze plates')}" loading="lazy"></figure>
  <div class="gor">
    <h2>{$T('Küçük bir mutfak, <em>uzun bir sofra</em>', 'A small kitchen, <em>a long table</em>')}</h2>
    <p>{$T('Pupa, Kaleiçi’nde on iki masalık bir balıkçı. Mezelerimizi her gün sabah hazırlıyor, balığı tezgâhtan değil tekneden alıyoruz.', 'Pupa is a twelve-table fish house in Kaleiçi. We make our meze every morning and buy our fish from the boats, not the counter.')}</p>
    <dl class="bilgi-liste">
      <div><dt>{$T('Çalışma saatleri', 'Opening hours')}</dt><dd>{$T('Her gün', 'Every day')} {$R['saat']}</dd></div>
      <div><dt>{$T('Rezervasyon', 'Reservations')}</dt><dd>{$T("{$k1}–{$k2} kişi · son oturma $son · asistandan ya da telefonla", "{$k1}–{$k2} guests · last seating $son · via the assistant or by phone")}</dd></div>
      <div><dt>{$T('Masadan sipariş', 'Ordering at your table')}</dt><dd>{$T('Masadaki QR kodu okutun; asistan masa numaranızı bilir.', 'Scan the QR code on your table; the assistant knows your table number.')} <a href="$base?masa=7" data-masa-dene>{$T('Masa 7’den deneyin', 'Try it as table 7')}</a></dd></div>
      <div><dt>{$T('Ödeme', 'Payment')}</dt><dd>{$R['odeme'][$L]}</dd></div>
    </dl>
  </div>
</section>

<section class="ulasim" id="ulasim">
  <div class="gor">
    <h2>{$T('Bizi bulun', 'Find us')}</h2>
    <p class="adres">{$T('Örnek Sokak No: 1, Kaleiçi, Antalya', '1 Sample Street, Kaleiçi, Antalya')}</p>
    <p class="adres">0 (242) 000 00 00</p>
    <p class="kucuk">{$T('Adres ve telefon örnektir.', 'Address and phone are placeholders.')}</p>
    <button type="button" class="dugme" data-asistan-ac="rez">{$T('Masa ayırtın', 'Book a table')}</button>
  </div>
  <svg class="harita gor" viewBox="0 0 600 380" role="img" aria-label="{$T('Kaleiçi çizim haritası', 'Illustrated map of Kaleiçi')}">
    <rect width="600" height="380" fill="#dfe9e4"/>
    <path d="M0 300 C120 280 200 330 320 300 S520 250 600 270 V380 H0Z" fill="#a9cfc6"/>
    <g fill="none" stroke="#fff" stroke-width="10" stroke-linecap="round"><path d="M40 40 L260 120 L300 260"/><path d="M260 120 L540 70"/><path d="M120 220 L300 260 L470 230"/><path d="M400 40 L380 160 L470 230"/></g>
    <g fill="none" stroke="#0f2c3a" stroke-opacity=".18" stroke-width="3"><path d="M150 60 L170 200"/><path d="M330 100 L350 230"/><path d="M430 120 L520 150"/></g>
    <circle class="nabiz" cx="320" cy="205" r="34" fill="#f3d34a" fill-opacity=".35"/><circle cx="320" cy="205" r="12" fill="#0f2c3a"/><circle cx="320" cy="205" r="5" fill="#f3d34a"/>
    <text x="340" y="190" font-family="Lora, serif" font-style="italic" font-size="22" fill="#0f2c3a">Pupa</text>
    <text x="40" y="350" font-family="DM Sans, sans-serif" font-size="14" fill="#0f2c3a" fill-opacity=".6">{$T('Liman', 'Harbour')}</text>
  </svg>
</section>
</main>

<footer class="alt">
  <p><span class="m-ad">Pupa</span> {$T('Balık & Meze · Kaleiçi', 'Fish & Meze · Kaleiçi')}</p>
  <p>{$T('Bu örnek site', 'This sample site was made by')} <a href="$alf/">Alfalen</a>{$T(' tarafından hazırlandı. Sizin işletmeniz için de:', '. The same for your business:')} <a href="$alf/fiyatlar">{$T('paketler', 'packages')}</a>.</p>
</footer>

<div class="asistan" data-asistan data-cfg="$cfg">
  <button type="button" class="as-ac" data-as-ac aria-expanded="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M4 4h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H9l-5 4v-4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Zm4 6.2a1.3 1.3 0 1 0 0 .1Zm4 0a1.3 1.3 0 1 0 0 .1Zm4 0a1.3 1.3 0 1 0 0 .1Z"/></svg><span>{$T('Asistan', 'Assistant')}</span><b class="as-rozet" data-as-rozet hidden></b></button>
  <section class="as-panel" data-as-panel hidden aria-label="{$T('Pupa asistanı', 'Pupa assistant')}">
    <header><span class="as-logo">P</span><div><b>Pupa {$T('Asistan', 'Assistant')}</b><small><i></i>{$T('Çevrimiçi', 'Online')}<span class="as-masa" data-as-masa hidden></span></small></div><button type="button" data-as-kapat aria-label="{$T('Kapat', 'Close')}">×</button></header>
    <div class="as-log" data-as-log aria-live="polite"></div>
    <div class="as-sepet" data-as-sepet hidden></div>
    <div class="as-cipler" data-as-cip></div>
    <form data-as-form><input type="text" maxlength="400" placeholder="{$T('Mesajınızı yazın…', 'Type your message…')}" aria-label="{$T('Mesaj', 'Message')}" autocomplete="off"><button type="submit" aria-label="{$T('Gönder', 'Send')}">→</button></form>
    <p class="as-alt">{$T('Örnek asistan · Siparişler restorana gönderilmez', 'Sample assistant · Orders are not sent anywhere')} · <a href="$alf/whatsapp-asistani">Alfalen</a></p>
  </section>
</div>
<script src="/js/ornek-restoran.js?v=$V" defer></script>
</body>
</html>
HTML;
}
