<?php
// Paket örnek siteleri: otel, restoran ve diş hekimi için her fiyat paketinden bir örnek.
// Her sitenin içeriği app/demolar/<slug>.php dosyasındadır; tasarımı css/demo/<slug>.css (ortak iskelet: css/demo/ortak.css).
// Adres: /ornek/<slug> ve çok sayfalı sitelerde /ornek/<slug>/<sayfa>. Arama motorlarına kapalıdır (noindex), Türkçedir.

const DEMO_PAKETLER = [
  'tanitim' => ['Tanıtım sayfası', '10.000'],
  'kurumsal' => ['Kurumsal web sitesi', '20.000'],
  'dinamik' => ['Dinamik web sitesi', '30.000'],
];
const DEMO_SEKTORLER = ['otel' => 'Otel', 'restoran' => 'Restoran', 'dis' => 'Diş hekimi', 'otomotiv' => 'Otomotiv', 'hastane' => 'Hastane', 'okul' => 'Okul', 'guzellik' => 'Güzellik merkezi', 'emlak' => 'Emlak ofisi', 'dans' => 'Dans okulu', 'spor' => 'Spor salonu', 'pilates' => 'Pilates merkezi', 'hukuk' => 'Hukuk bürosu', 'muhasebe' => 'Mali müşavirlik'];

// Paket => sektör => adres. Restoran dinamik örneği ayrı dosyadadır (ornekler.php, /ornek/restoran).
const DEMO_HARITA = [
  'tanitim' => ['otel' => 'sardunya-pansiyon', 'restoran' => 'cinaralti-ocakbasi', 'dis' => 'nane-dis', 'otomotiv' => 'liman-otomotiv', 'hastane' => 'defne-tip-merkezi', 'okul' => 'papatya-anaokulu', 'guzellik' => 'nar-cicegi-guzellik', 'emlak' => 'kiyi-emlak', 'dans' => 'ritim-dans', 'spor' => 'demir-spor', 'pilates' => 'denge-pilates', 'hukuk' => 'terazi-hukuk', 'muhasebe' => 'bilanco-muhasebe'],
  'kurumsal' => ['otel' => 'kordon-butik-otel', 'restoran' => 'feslegen-bistro', 'dis' => 'mavi-lale-dis', 'otomotiv' => 'toros-otomotiv', 'hastane' => 'akasya-hastanesi', 'okul' => 'yelken-koleji', 'guzellik' => 'selvi-guzellik', 'emlak' => 'mavi-kapi-gayrimenkul', 'dans' => 'sahne-dans-akademisi', 'spor' => 'form-atolyesi-spor', 'pilates' => 'nefes-pilates-merkezi', 'hukuk' => 'kale-hukuk', 'muhasebe' => 'defter-mali-musavirlik'],
  'dinamik' => ['otel' => 'lavanta-koy-otel', 'restoran' => 'restoran', 'dis' => 'lumen-dis', 'otomotiv' => 'atlas-otomotiv', 'hastane' => 'ladin-hastanesi', 'okul' => 'pruva-koleji', 'guzellik' => 'kamelya-guzellik', 'emlak' => 'teras-gayrimenkul', 'dans' => 'adim-dans', 'spor' => 'kuvvet-spor', 'pilates' => 'cekirdek-pilates', 'hukuk' => 'mizan-hukuk', 'muhasebe' => 'hesap-mali-musavirlik'],
];

function demo_site(string $slug): ?array {
  static $c = [];
  if (!preg_match('/^[a-z0-9-]+$/', $slug)) return null;
  if (!array_key_exists($slug, $c)) {
    $f = APP_DIR . "/demolar/$slug.php";
    $c[$slug] = is_file($f) ? (require $f) + ['slug' => $slug, '_ana' => '/ornek/' . $slug, 'veri' => [], 'on_yukle' => []] : null;
  }
  return $c[$slug];
}

/* ---------- Küçük yardımcılar ---------- */
function d_img(string $ad, string $alt = '', string $cls = '', bool $tembel = true, string $boyut = ''): string {
  return '<img src="/images/demo/' . esc($ad) . '.webp"' . ($boyut ? ' ' . $boyut : '') . ' alt="' . esc($alt) . '"' . ($cls ? ' class="' . $cls . '"' : '') . ($tembel ? ' loading="lazy" decoding="async"' : ' fetchpriority="high"') . '>';
}
function d_p(string $t): string { // paragraflar: boş satırla ayrılır
  return implode('', array_map(fn($p) => '<p>' . esc(trim($p)) . '</p>', array_filter(preg_split('/\n\s*\n/', $t), 'trim')));
}
function d_ikon(string $ad): string {
  $p = [
    'wifi' => 'M2 9a15 15 0 0 1 20 0M5 12.5a10 10 0 0 1 14 0M8.5 16a5 5 0 0 1 7 0M12 19.5h.01',
    'kahvalti' => 'M4 10h13v4a6 6 0 0 1-6 6H10a6 6 0 0 1-6-6zM17 11h1.5a2.5 2.5 0 0 1 0 5H17M8 3v3M12 3v3',
    'klima' => 'M12 3v18M5 7l14 10M19 7 5 17',
    'havuz' => 'M3 17c2 0 2-1.5 4.5-1.5S10 17 12 17s2-1.5 4.5-1.5S19 17 21 17M7 14V5a2 2 0 0 1 4 0M13 14V5a2 2 0 0 1 4 0M7 8h6M7 11h6',
    'otopark' => 'M6 20V4h6a5 5 0 0 1 0 10H6',
    'deniz' => 'M3 15c2 0 2-2 4.5-2S10 15 12 15s2-2 4.5-2S19 15 21 15M3 19c2 0 2-2 4.5-2S10 19 12 19s2-2 4.5-2S19 19 21 19M17 4a3 3 0 1 1 0 6',
    'spa' => 'M12 21c-4-2-7-5-7-9 3 0 5 1 7 4 2-3 4-4 7-4 0 4-3 7-7 9zM12 16V4M9 7l3-3 3 3',
    'havaalani' => 'M3 14l8-2V5.5a1.5 1.5 0 0 1 3 0V12l8 2v2l-8-1.5V19l2 1.5V22l-3.5-1-3.5 1v-1.5l2-1.5v-4.5L3 16z',
    'saat' => 'M12 7v5l3 2M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18z',
    'konum' => 'M12 21s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12zM12 11.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z',
    'telefon' => 'M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2',
    'whatsapp' => 'M4 20l1.3-4A8 8 0 1 1 8 18.7zM9 8.5c0 3.5 3 6.5 6.5 6.5l1-1.6-2-1-1 1a4.5 4.5 0 0 1-2.4-2.4l1-1-1-2z',
    'kalp' => 'M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z',
    'kalkan' => 'M12 3 5 6v5c0 4.5 3 8 7 10 4-2 7-5.5 7-10V6z M9 12l2 2 4-4',
    'yildiz' => 'M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z',
    'cocuk' => 'M12 7a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM6 22v-6l-2-3 4-4h8l4 4-2 3v6',
    'takvim' => 'M4 6h16v15H4zM4 10h16M8 3v5M16 3v5',
    'ates' => 'M12 22c4 0 7-2.7 7-7 0-4-3-6-4-9-1 2-2 3-3 3 0-2-1-4-3-6 0 4-4 7-4 12 0 4.3 3 7 7 7z',
    'yaprak' => 'M5 19C5 10 10 5 20 4c-1 10-6 15-15 15zM5 19l8-8',
    'dis' => 'M7 3c-2 0-4 2-4 5 0 4 2 5 2 9 0 2 1 4 2.5 4S9 17 12 17s3 4 4.5 4S19 19 19 17c0-4 2-5 2-9 0-3-2-5-4-5-2.5 0-3 1.5-5 1.5S9.5 3 7 3z',
    'tarama' => 'M4 8V4h4M16 4h4v4M20 16v4h-4M8 20H4v-4M8 12h8',
    'kahve' => 'M5 9h11v5a5 5 0 0 1-5 5h-1a5 5 0 0 1-5-5zM16 10h1.5a2.5 2.5 0 0 1 0 5H16M8 3c0 1 1 1 1 2s-1 1-1 2M12 3c0 1 1 1 1 2s-1 1-1 2',
    'kart' => 'M3 6h18v12H3zM3 10h18M7 15h3',
    'evcil' => 'M6 11a2 2 0 1 0 0-4 2 2 0 0 0 0 4zM10 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4zM14 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4zM18 11a2 2 0 1 0 0-4 2 2 0 0 0 0 4zM12 11c-3 0-6 4-6 7 0 2 2 3 6 2 4 1 6 0 6-2 0-3-3-7-6-7z',
  ];
  return '<svg class="ikon" viewBox="0 0 24 24" aria-hidden="true"><path d="' . ($p[$ad] ?? $p['yildiz']) . '"/></svg>';
}
function d_font_css(array $aileler): string {
  static $harita = null;
  $harita ??= json_decode((string)file_get_contents(APP_DIR . '/demolar/_fontlar.json'), true) ?: [];
  $css = '';
  foreach ($aileler as $a) foreach ($harita[$a] ?? [] as [$st, $w, $dosya, $aralik])
    $css .= "@font-face{font-family:'$a';font-style:$st;font-weight:$w;font-display:swap;src:url(/fonts/demo/$dosya) format('woff2');unicode-range:$aralik}";
  return $css;
}
function d_url(array $s, string $sayfa = ''): string { return '/ornek/' . $s['slug'] . ($sayfa !== '' ? '/' . $sayfa : ''); }

/* ---------- Bölümler ---------- */
function d_bolum(array $s, array $b): string {
  $id = isset($b['id']) ? ' id="' . $b['id'] . '"' : '';
  $cls = 'b b-' . $b['tip'] . (isset($b['tema']) ? ' tema-' . $b['tema'] : '') . (isset($b['varyant']) ? ' v-' . $b['varyant'] : '');
  $bas = '';
  if (!empty($b['baslik'])) $bas = '<header class="b-bas gor">' . (!empty($b['ust']) ? '<p class="ust-yazi">' . esc($b['ust']) . '</p>' : '') . '<h2>' . $b['baslik'] . '</h2>' . (!empty($b['ozet']) ? '<p class="b-ozet">' . esc($b['ozet']) . '</p>' : '') . '</header>';
  $ic = '';
  switch ($b['tip']) {
    case 'kahraman':
      $dug = '';
      foreach ($b['dugmeler'] ?? [] as $i => [$yazi, $href]) $dug .= '<a class="dg' . ($i ? ' dg-2' : '') . '" href="' . esc($href) . '"' . (str_starts_with($href, '#') && strlen($href) > 1 ? '' : '') . '>' . esc($yazi) . '</a>';
      $bilgi = '';
      foreach ($b['bilgi'] ?? [] as [$k, $v]) $bilgi .= '<li><b>' . esc($k) . '</b><span>' . esc($v) . '</span></li>';
      return '<section class="' . $cls . '"' . $id . '><div class="k-gorsel">' . d_img($b['gorsel'], $b['alt'] ?? '', '', false, 'width="1600" height="900"') . '</div>'
        . '<div class="k-ic"><div class="k-metin">' . (!empty($b['ust']) ? '<p class="ust-yazi k-anim">' . esc($b['ust']) . '</p>' : '') . '<h1 class="k-anim">' . $b['baslik'] . '</h1>'
        . (!empty($b['metin']) ? '<p class="k-alt k-anim">' . esc($b['metin']) . '</p>' : '') . ($dug ? '<div class="k-dg k-anim">' . $dug . '</div>' : '') . '</div>'
        . ($bilgi ? '<ul class="k-bilgi k-anim">' . $bilgi . '</ul>' : '') . '</div></section>';
    case 'sayfa-bas':
      return '<section class="' . $cls . '"><div class="sb-ic"><h1 class="k-anim">' . $b['baslik'] . '</h1>' . (!empty($b['metin']) ? '<p class="k-anim">' . esc($b['metin']) . '</p>' : '') . '</div>'
        . (!empty($b['gorsel']) ? '<div class="sb-gorsel">' . d_img($b['gorsel'], '', '', false) . '</div>' : '') . '</section>';
    case 'metin-gorsel':
      $ic = '<div class="mg' . (!empty($b['ters']) ? ' ters' : '') . '"><div class="mg-metin gor">' . (!empty($b['ust']) ? '<p class="ust-yazi">' . esc($b['ust']) . '</p>' : '') . '<h2>' . $b['h'] . '</h2>' . d_p($b['metin'])
        . (!empty($b['liste']) ? '<ul class="tikli">' . implode('', array_map(fn($x) => '<li>' . esc($x) . '</li>', $b['liste'])) . '</ul>' : '')
        . (!empty($b['dugme']) ? '<p><a class="dg dg-2" href="' . esc($b['dugme'][1]) . '">' . esc($b['dugme'][0]) . '</a></p>' : '') . '</div>'
        . '<figure class="mg-gorsel gor">' . d_img($b['gorsel'], $b['alt'] ?? '') . (!empty($b['gorsel2']) ? d_img($b['gorsel2'], '', 'mg-ikinci') : '') . '</figure></div>';
      break;
    case 'kartlar':
      $k = '';
      foreach ($b['ogeler'] as $i => $o) {
        $ust = !empty($o['etiket']) ? '<span class="kt-etiket">' . esc($o['etiket']) . '</span>' : '';
        $alt = !empty($o['ozellik']) ? '<ul class="kt-oz">' . implode('', array_map(fn($x) => '<li>' . esc($x) . '</li>', $o['ozellik'])) . '</ul>' : '';
        $fiyat = !empty($o['fiyat_id']) ? '<p class="kt-fiyat" data-oda-fiyat="' . esc($o['fiyat_id']) . '">&nbsp;</p>' : (!empty($o['fiyat']) ? '<p class="kt-fiyat">' . esc($o['fiyat']) . '</p>' : '');
        $link = !empty($o['link']) ? '<a class="kt-link" href="' . esc($o['link'][1]) . '">' . esc($o['link'][0]) . '</a>' : '';
        $k .= '<article class="kt gor" style="--i:' . $i . '">' . (!empty($o['gorsel']) ? '<div class="kt-gorsel">' . d_img($o['gorsel'], $o['ad']) . $ust . '</div>' : '')
          . '<div class="kt-ic">' . (!empty($o['ikon']) ? d_ikon($o['ikon']) : '') . '<h3>' . esc($o['ad']) . '</h3>' . (!empty($o['metin']) ? '<p>' . esc($o['metin']) . '</p>' : '') . $alt . $fiyat . $link . '</div></article>';
      }
      $ic = '<div class="kartlar k' . count($b['ogeler']) . '">' . $k . '</div>' . (!empty($b['alt']) ? '<p class="b-not">' . $b['alt'] . '</p>' : '');
      break;
    case 'menu':
      $sek = ''; $lst = '';
      foreach ($b['kategoriler'] as $i => [$kad, $urunler]) {
        $li = '';
        foreach ($urunler as [$ad, $fiyat, $acik]) $li .= '<li><div class="mn-sat"><span class="mn-ad">' . esc($ad) . '</span><span class="mn-cizgi"></span><span class="mn-fiyat">' . esc($fiyat) . '</span></div>' . ($acik ? '<p>' . esc($acik) . '</p>' : '') . '</li>';
        $sek .= '<button type="button" data-sekme="m' . $i . '" aria-selected="' . ($i ? 'false' : 'true') . '">' . esc($kad) . '</button>';
        $lst .= '<ul class="mn-liste" data-panel="m' . $i . '"' . ($i ? ' hidden' : '') . '>' . $li . '</ul>';
      }
      $ic = '<div class="menu gor"><div class="sekmeler" role="tablist">' . $sek . '</div>' . $lst . (!empty($b['not']) ? '<p class="b-not">' . esc($b['not']) . '</p>' : '') . '</div>';
      break;
    case 'liste': // iki sütunlu başlık + açıklama listesi (tedaviler, olanaklar)
      $li = '';
      foreach ($b['ogeler'] as [$ad, $acik]) $li .= '<li class="gor"><h3>' . esc($ad) . '</h3><p>' . esc($acik) . '</p></li>';
      $ic = '<ul class="liste">' . $li . '</ul>';
      break;
    case 'ozellikler':
      $li = '';
      foreach ($b['ogeler'] as [$ik, $ad, $acik]) $li .= '<li class="gor">' . d_ikon($ik) . '<div><b>' . esc($ad) . '</b>' . ($acik ? '<span>' . esc($acik) . '</span>' : '') . '</div></li>';
      $ic = '<ul class="ozellikler">' . $li . '</ul>' . (!empty($b['dugme']) ? '<p class="ilan-tumu"><a class="dg dg-2" href="' . esc($b['dugme'][1]) . '">' . esc($b['dugme'][0]) . '</a></p>' : '');
      break;
    case 'galeri':
      $g = '';
      foreach ($b['gorseller'] as $i => [$ad, $alt]) $g .= '<a class="gl gor" href="/images/demo/' . esc($ad) . '.webp" data-buyut style="--i:' . $i . '">' . d_img($ad, $alt) . '</a>';
      $ic = '<div class="galeri g' . count($b['gorseller']) . '">' . $g . '</div>';
      break;
    case 'alinti':
      return '<section class="' . $cls . '"' . $id . '><blockquote class="gor"><p>' . esc($b['metin']) . '</p>' . (!empty($b['kim']) ? '<cite>' . esc($b['kim']) . '</cite>' : '') . '</blockquote></section>';
    case 'sss':
      $li = '';
      foreach ($b['ogeler'] as [$s1, $c1]) $li .= '<details class="gor"><summary>' . esc($s1) . '</summary><div>' . d_p($c1) . '</div></details>';
      $ic = '<div class="sss">' . $li . '</div>';
      break;
    case 'iletisim':
      $sat = '';
      foreach ($b['satirlar'] as [$ik, $k, $v]) $sat .= '<li>' . d_ikon($ik) . '<div><b>' . esc($k) . '</b><span>' . $v . '</span></div></li>';
      $dg = '<div class="il-dg"><a class="dg" href="#" data-demo-dugme="whatsapp">' . d_ikon('whatsapp') . 'WhatsApp</a><a class="dg dg-2" href="#" data-demo-dugme="ara">' . d_ikon('telefon') . 'Arayın</a></div>';
      $sag = !empty($b['form']) ? d_form($b['form']) : '<div class="harita">' . d_harita($b['harita']) . '</div>';
      // Formsuz iletişimde başlık sol sütuna alınır; harita sağda, ikisi dikeyde ortalı
      $solBas = '';
      if (empty($b['form']) && $bas !== '') { $solBas = str_replace('b-bas gor', 'b-bas', $bas); $bas = ''; }
      $ic = '<div class="il gor' . (empty($b['form']) ? ' il-harita' : '') . '"><div class="il-sol">' . $solBas . '<ul class="il-satir">' . $sat . '</ul>' . $dg . '</div><div class="il-sag">' . $sag . '</div></div>'
        . (!empty($b['form']) && !empty($b['harita']) ? '<div class="harita harita-genis gor">' . d_harita($b['harita']) . '</div>' : '');
      break;
    case 'cta':
      return '<section class="' . $cls . '"' . $id . '><div class="cta-ic gor"><h2>' . $b['baslik'] . '</h2>' . (!empty($b['metin']) ? '<p>' . esc($b['metin']) . '</p>' : '')
        . '<div class="cta-dg"><a class="dg" href="' . esc($b['dugme'][1]) . '"' . (str_starts_with($b['dugme'][1], '#') && $b['dugme'][1] === '#' ? ' data-demo-dugme="whatsapp"' : '') . '>' . esc($b['dugme'][0]) . '</a>'
        . (!empty($b['dugme2']) ? '<a class="dg dg-2" href="' . esc($b['dugme2'][1]) . '"' . ($b['dugme2'][1] === '#' ? ' data-demo-dugme="ara"' : '') . '>' . esc($b['dugme2'][0]) . '</a>' : '') . '</div></div>'
        . (!empty($b['gorsel']) ? '<div class="cta-gorsel">' . d_img($b['gorsel']) . '</div>' : '') . '</section>';
    case 'yazilar': // duyuru / blog listesi (dinamik sitelerde panelden)
      $ic = '<div class="yazilar" data-yazilar></div><noscript><p>Duyurular için JavaScript gerekir.</p></noscript>';
      break;
    case 'musaitlik': $ic = d_musaitlik($s); break;
    case 'dersler': $ic = '<div class="dersler gor" data-dersler' . (!empty($b['sade']) ? ' data-sade' : '') . '></div>'; break;
    case 'evler': $ic = '<div class="ilan gor" data-evler' . (!empty($b['sinir']) ? ' data-sinir="' . (int)$b['sinir'] . '"' : '') . (!empty($b['durum']) ? ' data-durum="' . esc($b['durum']) . '"' : '') . '></div>' . (!empty($b['dugme']) ? '<p class="ilan-tumu"><a class="dg dg-2" href="' . esc($b['dugme'][1]) . '">' . esc($b['dugme'][0]) . '</a></p>' : ''); break;
    case 'ilanlar': $ic = '<div class="ilan gor" data-ilanlar' . (!empty($b['sinir']) ? ' data-sinir="' . (int)$b['sinir'] . '"' : '') . '></div>' . (!empty($b['dugme']) ? '<p class="ilan-tumu"><a class="dg dg-2" href="' . esc($b['dugme'][1]) . '">' . esc($b['dugme'][0]) . '</a></p>' : ''); break;
    case 'randevu': $ic = d_randevu($s); break;
    case 'panel': $ic = '<div class="panel gor" data-panel-ui></div><p class="b-not">' . esc($b['not'] ?? '') . '</p>'; break;
    case 'html': $ic = $b['html']; break;
  }
  return '<section class="' . $cls . '"' . $id . '><div class="b-ic">' . $bas . $ic . '</div></section>';
}

function d_harita(string $yer): string {
  return '<iframe title="Harita" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=' . rawurlencode($yer) . '&amp;z=15&amp;output=embed"></iframe>';
}

function d_form(array $f): string {
  $alan = '';
  foreach ($f['alanlar'] as $a) {
    [$tip, $ad, $etiket] = $a; $zor = !empty($a[3]) ? ' required' : '';
    $i = 'f-' . $ad;
    if ($tip === 'secim') $alan .= '<label class="f-' . ($a[5] ?? 'yarim') . '"><span>' . esc($etiket) . '</span><select id="' . $i . '" name="' . $ad . '"' . $zor . '>' . implode('', array_map(fn($o) => '<option>' . esc($o) . '</option>', $a[4])) . '</select></label>';
    elseif ($tip === 'metin') $alan .= '<label class="f-tam"><span>' . esc($etiket) . '</span><textarea id="' . $i . '" name="' . $ad . '" rows="4"' . $zor . '></textarea></label>';
    else $alan .= '<label class="f-' . ($a[4] ?? 'yarim') . '"><span>' . esc($etiket) . '</span><input id="' . $i . '" type="' . $tip . '" name="' . $ad . '"' . $zor . ($tip === 'tel' ? ' inputmode="tel" autocomplete="tel"' : '') . ($ad === 'ad' ? ' autocomplete="name"' : '') . '></label>';
  }
  return '<form class="form" data-demo-form novalidate>' . (!empty($f['baslik']) ? '<h3>' . esc($f['baslik']) . '</h3>' : '') . '<div class="f-izgara">' . $alan . '</div>'
    . '<label class="f-onay"><input type="checkbox" required> <span>Kişisel verilerimin talebimi yanıtlamak için işlenmesini kabul ediyorum.</span></label>'
    . '<button class="dg" type="submit">' . esc($f['dugme'] ?? 'Gönder') . '</button><p class="f-sonuc" role="status" hidden></p></form>';
}

function d_araclar(): array { static $a = null; return $a ??= require APP_DIR . '/demolar/_araclar.php'; }
function d_tl(int $n): string { return number_format($n, 0, ',', '.') . "\u{00A0}₺"; }
// Statik araç kartları (tanıtım ve kurumsal örnekler)
function d_arac_kartlari(array $idler, string $link = ''): array {
  $out = [];
  foreach (d_araclar() as $a) if (in_array($a['id'], $idler, true))
    $out[] = ['ad' => $a['marka'] . ' ' . $a['model'], 'gorsel' => $a['gorsel'], 'etiket' => (string)$a['yil'], 'ozellik' => [number_format($a['km'], 0, ',', '.') . ' km', $a['yakit'], $a['vites']], 'fiyat' => d_tl($a['fiyat'])] + ($link ? ['link' => ['Bu araç için yazın', $link]] : []);
  return $out;
}

/* ---------- Dinamik bileşenler (veri panelden gelir; örnekte tarayıcıda saklanır) ---------- */
function d_musaitlik(array $s): string {
  return '<div class="musait gor" data-musait><form class="m-ara" data-m-ara><label><span>Giriş</span><input type="date" name="giris" required></label><label><span>Çıkış</span><input type="date" name="cikis" required></label>'
    . '<label><span>Kişi</span><select name="kisi"><option>1</option><option selected>2</option><option>3</option><option>4</option></select></label><button class="dg" type="submit">Müsaitliği gösterin</button></form>'
    . '<div class="m-sonuc" data-m-sonuc aria-live="polite"></div></div>';
}
function d_randevu(array $s): string {
  return '<div class="randevu gor" data-randevu><div class="r-adim"><h3>1. ' . esc($s['veri']['randevuEtiket'] ?? 'İşlem') . '</h3><div class="r-secim" data-r-islem></div></div>'
    . '<div class="r-adim"><h3>2. Gün</h3><div class="r-gunler" data-r-gun></div></div><div class="r-adim"><h3>3. Saat</h3><div class="r-saatler" data-r-saat><p class="r-bos">Önce bir gün seçin.</p></div></div>'
    . '<form class="r-form" data-r-form hidden><h3>4. Bilgileriniz</h3><div class="f-izgara"><label class="f-yarim"><span>Adınız soyadınız</span><input name="ad" required autocomplete="name"></label><label class="f-yarim"><span>Telefon</span><input name="tel" type="tel" required inputmode="tel"></label></div>'
    . '<p class="r-ozet" data-r-ozet></p><label class="f-onay"><input type="checkbox" required> <span>Kişisel verilerimin randevu için işlenmesini kabul ediyorum.</span></label><button class="dg" type="submit">Randevuyu onaylayın</button></form><div class="r-tamam" data-r-tamam hidden></div></div>';
}

/* ---------- Sayfa ---------- */
function demo_sayfa(string $slug, string $sayfa = ''): ?string {
  $s = demo_site($slug);
  if (!$s) return null;
  $sayfalar = $s['sayfalar'];
  if (!isset($sayfalar[$sayfa])) return null;
  $p = $sayfalar[$sayfa];
  [$paketAd, $paketTl] = DEMO_PAKETLER[$s['paket']];
  $V = asset_version();
  $baslik = esc(($p['title'] ?? '') !== '' ? $p['title'] . ' · ' . $s['ad'] : $s['ad'] . ($s['slogan'] ? ' · ' . $s['slogan'] : ''));
  $tek = count($sayfalar) === 1;

  $nav = '';
  foreach ($s['menu'] as [$yazi, $hedef]) {
    $href = $tek ? '#' . $hedef : d_url($s, $hedef);
    $akt = !$tek && $hedef === $sayfa ? ' aria-current="page"' : '';
    $nav .= '<a href="' . $href . '"' . $akt . '>' . esc($yazi) . '</a>';
  }
  [$ctaYazi, $ctaHedef] = $s['ust_dugme'];
  $ctaHref = str_starts_with($ctaHedef, '#') ? $ctaHedef : ($tek ? '#' . $ctaHedef : d_url($s, $ctaHedef));
  $govde = '';
  foreach ($p['bolumler'] as $b) $govde .= d_bolum($s, $b);

  $alt = '';
  foreach ($s['alt_bilgi'] as [$k, $v]) $alt .= '<div><b>' . esc($k) . '</b><span>' . $v . '</span></div>';
  $altNav = $tek ? '' : '<nav class="a-nav">' . implode('', array_map(fn($m) => '<a href="' . d_url($s, $m[1]) . '">' . esc($m[0]) . '</a>', $s['menu'])) . '</nav>';
  $veri = !empty($s['veri']) ? '<script type="application/json" id="demo-veri">' . js_json($s['veri'] + ['slug' => $slug]) . '</script>' : '';
  $fontlar = d_font_css($s['fontlar']);
  $on = '';
  foreach ($s['on_yukle'] ?? [] as $f) $on .= '<link rel="preload" href="/fonts/demo/' . $f . '" as="font" type="font/woff2" crossorigin>';
  $logo = $s['logo'];
  $robot = '<meta name="robots" content="noindex, follow">';
  $tema = esc($s['renk']);
  $seritUrl = '/fiyatlar';
  $asistan = '';
  if (!empty($s['asistan'])) {
    [$aBas, $aSecenek] = $s['asistan'];
    $cfg = esc(js_json(['demo' => $slug, 'selam' => $aBas, 'cipler' => $aSecenek, 'acik' => chat_on()]));
    $asistan = '<div class="asis" data-asis data-cfg="' . $cfg . '"><button type="button" class="asis-ac" data-asis-ac aria-expanded="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M4 4h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H9l-5 4v-4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Zm4 6.2a1.3 1.3 0 1 0 0 .1Zm4 0a1.3 1.3 0 1 0 0 .1Zm4 0a1.3 1.3 0 1 0 0 .1Z"/></svg><span>Asistan</span></button>'
      . '<section class="asis-panel" data-asis-panel hidden aria-label="Site asistanı"><header><span class="asis-logo">' . esc(mb_substr($s['ad'], 0, 1)) . '</span><div><b>' . esc($s['ad']) . '</b><small><i></i>Çevrimiçi · yapay zekâ asistanı</small></div><button type="button" data-asis-kapat aria-label="Kapat">×</button></header>'
      . '<div class="asis-log" data-asis-log aria-live="polite"></div><div class="asis-cip" data-asis-cip></div><form data-asis-form><input type="text" maxlength="400" placeholder="Mesajınızı yazın…" aria-label="Mesaj" autocomplete="off"><button type="submit" aria-label="Gönder">→</button></form>'
      . '<p class="asis-alt">Örnek asistan · Mesajlar işletmeye gönderilmez</p></section></div>';
  }
  $seritEk = isset($sayfalar['panel']) ? '<a href="' . d_url($s, 'panel') . '">Yönetim paneli</a>' : '';
  $govdeCls = 'paket-' . $s['paket'] . ' sektor-' . $s['sektor'] . ($tek ? ' tek' : '');

  return <<<HTML
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>$baslik</title>
$robot
<meta name="description" content="{$s['aciklama']}">
<meta name="theme-color" content="$tema">
<link rel="icon" href="/favicon.ico" sizes="48x48">
$on
<style>$fontlar</style>
<link rel="stylesheet" href="/css/demo/ortak.css?v=$V">
<link rel="stylesheet" href="/css/demo/{$slug}.css?v=$V">
</head>
<body class="$govdeCls">
<div class="ornek-serit" role="note"><p><b>Örnek site</b><span>$paketAd paketi · $paketTl TL + KDV</span></p><nav>$seritEk<a href="$seritUrl">Fiyatlar</a><a href="/ornek-siteler">Diğer örnekler</a></nav></div>
<header class="ust" data-ust>
  <a class="logo" href="{$s['_ana']}">$logo</a>
  <nav class="ust-nav" id="ust-nav" aria-label="Ana menü">$nav</nav>
  <a class="dg ust-dg" href="$ctaHref">$ctaYazi</a>
  <button class="menu-ac" type="button" aria-controls="ust-nav" aria-expanded="false" aria-label="Menüyü aç"><span></span><span></span></button>
</header>
<main>
$govde
</main>
<footer class="alt">
  <div class="alt-ic">
    <div class="alt-marka"><a class="logo" href="{$s['_ana']}">$logo</a><p>{$s['alt_yazi']}</p></div>
    <div class="alt-bilgi">$alt</div>
  </div>
  $altNav
  <p class="alt-imza"><span>© 2026 {$s['ad']}</span><span>Web sitesi: <a href="/">Alfalen</a></span></p>
</footer>
$asistan
<div class="toast" data-toast role="status" hidden></div>
$veri
<script src="/js/demo.js?v=$V" defer></script>
</body>
</html>
HTML;
}

// Router için: /ornek/<slug>[/<sayfa>] → HTML ya da null (404)
function demo_yonlendir(string $path): ?string {
  if (!preg_match('#^/ornek/([a-z0-9-]+)(?:/([a-z0-9-]+))?/?$#', $path, $m)) return null;
  $s = demo_site($m[1]);
  if (!$s) return null;
  $h = demo_sayfa($m[1], $m[2] ?? '');
  return $h === null ? null : demo_kisisel($s, $h);
}

/* ---------- İşletmenin adıyla örnek (Aşama 51) ----------
   Instagram'da "yorumlara işletmenin adını yaz" gönderisine yorum yazana DM'den /siteni-gor?ad=… gider.
   ?ad= (ya da 3 gün saklanan demo_ad çerezi) örnek sitedeki işletme adını ve logoyu bu adla değiştirir. Yalnız görünüm; hiçbir şey kaydedilmez. */
function demo_ad_temizle(string $a): string {
  $a = preg_replace('/@\S+|#\S+|https?:\/\/\S+/u', ' ', $a);
  $a = preg_replace('/[^\p{L}\p{N} &.\'’\-]+/u', ' ', (string)$a);
  $a = trim(preg_replace('/\s+/u', ' ', (string)$a), " .-'’");
  if (mb_strlen($a) < 2 || !preg_match('/\p{L}/u', $a)) return '';
  return mb_substr($a, 0, 40);
}
function demo_kisi(): string {
  if (isset($_GET['ad'])) {
    $a = demo_ad_temizle((string)$_GET['ad']);
    if (!headers_sent()) setcookie('demo_ad', $a, ['expires' => $a === '' ? time() - 3600 : time() + 3 * 86400, 'path' => '/', 'samesite' => 'Lax', 'secure' => true, 'httponly' => true]);
    return $a;
  }
  return demo_ad_temizle((string)($_COOKIE['demo_ad'] ?? ''));
}
function demo_kisisel(array $s, string $h): string {
  $k = demo_kisi();
  if ($k === '' || ($s['slug'] ?? '') === '') return $h;
  $e = esc($k);
  $h = str_replace($s['logo'], '<span class="logo-yazi">' . $e . '</span>', $h);
  $h = str_replace([esc($s['ad']), $s['ad']], $e, $h);
  return str_replace('<b>Örnek site</b>', '<b>' . $e . ' için örnek site</b>', $h);
}

// Fiyatlar sayfası ve örnek siteler listesi için: [paket => [[sektör, ad, url, görsel], ...]]
function demo_liste(): array {
  $out = [];
  foreach (DEMO_HARITA as $paket => $sek) foreach ($sek as $sektor => $slug) {
    if ($slug === 'restoran') { $out[$paket][] = [$sektor, 'Pupa Balık & Meze', '/ornek/restoran', 'ornek-restoran']; continue; }
    $s = demo_site($slug);
    if ($s) $out[$paket][] = [$sektor, $s['ad'], '/ornek/' . $slug, 'kart-' . $slug];
  }
  return $out;
}

// Emlak örnekleri: ortak ilan listesi ve kart yardımcıları
function d_evler(): array { static $e; return $e ??= require APP_DIR . '/demolar/_evler.php'; }
function d_ev_fiyat(array $e): string { return number_format($e['fiyat'], 0, ',', '.') . ' TL' . ($e['durum'] === 'Kiralık' ? ' / ay' : ''); }
function d_ev_kartlari(array $idler, string $link): array {
  $hepsi = array_column(d_evler(), null, 'id'); $out = [];
  foreach ($idler as $id) { $e = $hepsi[$id]; $out[] = ['gorsel' => $e['gorsel'], 'etiket' => $e['durum'], 'ad' => $e['baslik'], 'metin' => "{$e['bolge']} · {$e['oda']} · {$e['m2']} m²", 'fiyat' => d_ev_fiyat($e), 'link' => ['Bilgi alın', $link]]; }
  return $out;
}


// Haftalık ders programı: [gün 1-7, saat, ders, eğitmen, süre dk, kontenjan, dolu]
function d_program(array $satirlar): array {
  $o = [];
  foreach ($satirlar as $i => [$g, $s, $a, $e, $su, $k, $d]) $o[] = ['id' => 'd' . ($i + 1), 'gun' => $g, 'saat' => $s, 'ad' => $a, 'egitmen' => $e, 'sure' => $su, 'kont' => $k, 'dolu' => $d, 'iptal' => false];
  return $o;
}
