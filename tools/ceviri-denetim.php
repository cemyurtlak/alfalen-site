<?php
// Çeviri denetimi: tüm sayfaları her dilde üretir, sözlükte karşılığı olmayan metinleri listeler.
// Kullanım: php tools/ceviri-denetim.php            → eksikleri dil dil gösterir
//           php tools/ceviri-denetim.php topla      → çevrilecek tüm Türkçe metinleri JSON olarak yazar
define('PUBLIC_DIR', dirname(__DIR__));
$_SERVER['HTTP_HOST'] = 'alfalen.com'; $_SERVER['HTTPS'] = 'on';
require dirname(__DIR__) . '/app/bootstrap.php';
// Ayarlardan bağımsız: sohbet penceresi ve formun her iki hâli de üretilsin
$sayfalar = function () {
  $out = [];
  foreach (['0', '1'] as $acik) {
  putenv('ANTHROPIC_API_KEY' . ($acik === '1' ? '=x' : '')); putenv('ASISTAN_BILDIRIM_NUMARASI' . ($acik === '1' ? '=905000000000' : ''));
  putenv('WHATSAPP_TOKEN' . ($acik === '1' ? '=x' : '')); putenv('WHATSAPP_PHONE_NUMBER_ID' . ($acik === '1' ? '=1' : ''));
  foreach (['page_home', 'page_hizmetler', 'page_fiyatlar', 'page_wa', 'page_ig', 'page_sosyal', 'page_oyun', 'page_danis', 'page_referanslar', 'page_ornek_siteler', 'page_hakkimizda', 'page_kvkk', 'page_404'] as $f) $out[] = $f();
  $out[] = rehber_liste(); foreach (array_keys(REHBERLER) as $rs) $out[] = rehber_sayfa($rs);
  $out[] = page_iletisim();
  $out[] = page_iletisim(true);
  $out[] = page_iletisim(null, 'Lütfen adınızı, telefon numaranızı ve mesajınızı yazıp KVKK onayını işaretleyin.', []);
  }
  foreach (FORM_KONULAR as $k) t($k);
  foreach (['Merhaba, alfalen.com sitesinden yazıyorum.', 'Ad soyad:', 'İşletme:', 'Telefon:', 'Konu:'] as $k) t($k);
  return $out;
};
// Aynı kalan özel adlar (çevrilmez)
const AYNI = ['Alfalen', 'alfalen', 'WhatsApp', 'KVKK', 'Aynur Tümen', 'Balkar Otomotiv', 'Cem Yurtlak', 'TÜBİTAK', 'TEKNOFEST', 'Sky Hotel', 'skyhotel.com', 'Sky', 'Hotel', 'aynurtumen.com.tr', 'balkarotomotiv.com', 'alfalen.com', 'Hedef Danışmanlık', 'hedefsurdurulebilir.com', 'Yükseliş Koleji Antalya', 'yukselisokullariantalya.com.tr',
  'S', 'α', '#1042', '#1043', '#1044', '#1045', 'French press', 'SSL', '×', 'Antalya', 'Instagram', 'YouTube', 'TikTok', 'Pupa Balık & Meze'];
$mod = $argv[1] ?? '';
if ($mod === 'topla') {
  I18n::set('en'); I18n::$missing = [];
  $all = [];
  foreach ($sayfalar() as $h) { $c = []; I18n::translateHtml($h, 'en', $c); $all += $c; }
  $all += I18n::$missing;
  $keys = array_values(array_filter(array_keys($all), fn($k) => !in_array($k, AYNI, true) && !preg_match('/^[\d\s.+\-–:\/%₺TL]+$/u', $k)));
  echo json_encode($keys, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit;
}
$top = 0;
foreach (I18n::LANGS as $l) {
  if ($l === 'tr') continue;
  I18n::set($l); I18n::$missing = [];
  $all = [];
  foreach ($sayfalar() as $h) { $c = []; I18n::translateHtml($h, $l, $c); $all += $c; }
  $all += I18n::$missing;
  $eks = array_filter(array_keys($all), fn($k) => !I18n::has($k, $l) && !in_array($k, AYNI, true) && !preg_match('/^[\d\s.+\-–:\/%₺TL]+$/u', $k));
  $top += count($eks);
  echo strtoupper($l) . ': ' . count($eks) . " eksik\n";
  foreach (array_slice($eks, 0, 8) as $k) echo "   - $k\n";
}
exit($top ? 1 : 0);
