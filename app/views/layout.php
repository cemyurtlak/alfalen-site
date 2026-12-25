<?php
// Sayfa iskeleti: başlık, menü, alt bilgi, paylaşım etiketleri, sohbet asistanı
function asset_version(): string {
  static $v = null;
  if ($v !== null) return $v;
  $m = 0;
  foreach (['/css/site.css', '/js/site.js', '/js/hareket.js', '/js/sohbet.js'] as $f) $m = max($m, (int)@filemtime(PUBLIC_DIR . $f));
  return $v = base_convert((string)$m, 10, 36); // dosya değişince tarayıcı yeni sürümü alır
}

const NAV = [['/', 'Ana sayfa'], ['/hizmetler', 'Hizmetler'], ['/fiyatlar', 'Fiyatlar'], ['/ornek-siteler', 'Örnek siteler'], ['/referanslar', 'Referanslar'], ['/hakkimizda', 'Hakkımızda'], ['/iletisim', 'İletişim']];

function logo_h(string $cls = ''): string {
  return '<a class="logo ' . $cls . '" href="/" aria-label="Alfalen ana sayfa"><img src="/images/alfa.webp" width="48" height="36" alt=""><span>alfalen</span></a>';
}

function lang_switch(string $path): string {
  $cur = I18n::lang();
  $li = '';
  foreach (I18n::LANGS as $l) {
    $li .= '<li><a href="@@' . esc(I18n::prefix($path, $l)) . '" hreflang="' . $l . '" lang="' . $l . '"' . ($l === $cur ? ' aria-current="true"' : '') . '><b>' . strtoupper($l) . '</b>' . esc(I18n::NAMES[$l]) . '</a></li>';
  }
  return '<details class="dil" data-dil><summary aria-label="Dil seçin"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 12h18M12 3c2.6 2.6 3.8 5.6 3.8 9s-1.2 6.4-3.8 9c-2.6-2.6-3.8-5.6-3.8-9S9.4 5.6 12 3Z" fill="none" stroke="currentColor" stroke-width="1.7"/></svg><!--i18n-off--><span>' . strtoupper($cur) . '</span><!--i18n-on--></summary>'
    . '<!--i18n-off--><ul>' . $li . '</ul><!--i18n-on--></details>';
}

function layout(array $o): string {
  $_ = fn($v) => $v;
  $V = asset_version();
  $s = settings();
  $site = site_url();
  $L = I18n::lang();
  $dir = I18n::dir();
  $path = $o['path'] ?? '/';
  $title = esc(!empty($o['title']) ? t($o['title']) . ' | Alfalen' : t('Antalya Merkezli Web Tasarım, Yazılım ve Yapay Zekâ | Alfalen'));
  $desc = esc(t($o['description'] ?? 'Antalya merkezli web tasarım ve yazılım çözümleri. Web sitesi, özel yazılım, WhatsApp yapay zekâ asistanı, sosyal medya, eğitici oyun ve proje danışmanlığı.'));
  $canon = esc(lurl($path));
  $robots = !empty($o['noindex']) ? '<meta name="robots" content="noindex, follow">' : '';
  // Her dilin karşılığı (hreflang) ve varsayılan dil (x-default = Türkçe kök adres). noindex sayfalarda yazılmaz.
  $alt = '';
  $ogAlt = '';
  if (empty($o['noindex']) && empty($o['tek_dil'])) {
    foreach (I18n::LANGS as $l) $alt .= '<link rel="alternate" hreflang="' . $l . '" href="' . esc(lurl($path, $l)) . '">' . "\n";
    $alt .= '<link rel="alternate" hreflang="x-default" href="' . esc(lurl($path, 'tr')) . '">';
    foreach (I18n::LANGS as $l) if ($l !== $L) $ogAlt .= '<meta property="og:locale:alternate" content="' . I18n::OG[$l] . '">' . "\n";
  }
  $og = I18n::OG[$L];
  $nav = '';
  foreach (NAV as [$href, $label]) {
    $cur = $href === '/' ? $path === '/' : str_starts_with($path, $href);
    $nav .= '<a href="' . $href . '"' . ($cur ? ' aria-current="page"' : '') . '>' . $label . '</a>';
  }
  $dil = empty($o['tek_dil']) ? lang_switch($path) : ''; // tek_dil: yalnız Türkçe sayfa (ör. Instagram rehberleri), dil seçici ve hreflang yok
  $waHref = esc(wa());
  $phone = '<bdi dir="ltr">' . esc($s['phoneDisplay'] ?? '') . '</bdi>'; // Arapça sayfada numara ters dönmesin
  $tel = esc('+' . ($s['phoneIntl'] ?? ''));
  $year = date('Y');
  $chat = chat_on() && empty($o['noChat']) ? '<div class="chat" data-chat>'
    . '<button class="chat-fab" type="button" data-chat-open aria-label="Bizimle iletişime geçin" aria-expanded="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.5 3h13A2.5 2.5 0 0 1 20 5.5v8a2.5 2.5 0 0 1-2.5 2.5H10l-4.2 3.6a.5.5 0 0 1-.8-.4V16h-.5A2.5 2.5 0 0 1 2 13.5v-8A2.5 2.5 0 0 1 4.5 3z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="7" cy="9.5" r="1.1" fill="currentColor"/><circle cx="11" cy="9.5" r="1.1" fill="currentColor"/><circle cx="15" cy="9.5" r="1.1" fill="currentColor"/></svg><span>Bizimle iletişime geçin</span></button>'
    . '<section class="chat-panel" data-chat-panel role="dialog" aria-label="Sohbet" hidden>'
    . '<header><div><b>Alfalen</b></div><button type="button" class="chat-x" data-chat-close aria-label="Kapat">×</button></header>'
    . '<div class="chat-log" data-chat-log aria-live="polite"><p class="msg bot">Merhaba, hoş geldiniz 👋 Web sitesi ya da işletmenize özel bir yazılım hakkında aklınıza takılan her şeyi sorabilirsiniz.</p></div>'
    . '<form class="chat-form" data-chat-form><label class="sr-only" for="chat-in">Mesajınız</label><textarea id="chat-in" rows="1" maxlength="1500" placeholder="Mesajınızı yazın…" required></textarea><button type="submit" aria-label="Gönder"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12 20 4l-6 16-2.5-6.5L4 12Z" fill="currentColor"/></svg></button></form>'
    . '<p class="chat-note"><a href="/kvkk">KVKK</a></p>'
    . '<span hidden data-chat-err>Bağlantı kurulamadı. Lütfen biraz sonra tekrar deneyin ya da WhatsApp’tan yazın.</span>'
    . '</section></div>'
    : '';
  // Aşama 22: sol altta WhatsApp ve (ayarlıysa) Instagram düğmeleri; sağ alttaki sohbet düğmesiyle aynı yapıda
  $ig = trim($s['social']['instagram'] ?? '');
  $chat .= empty($o['noChat']) ? '<div class="sosyal-fab"><a class="sf-wa" href="' . $waHref . '" target="_blank" rel="noopener" aria-label="WhatsApp’tan yazın">' . WA_ICON . '<span>WhatsApp’tan yazın</span></a>'
    . ($ig !== '' ? '<a class="sf-ig" href="' . esc($ig) . '" target="_blank" rel="noopener" aria-label="Instagram’da takip edin">' . IG_ICON . '<span>Instagram</span></a>' : '') . '</div>' : '';
  $chatJs = chat_on() && empty($o['noChat']) ? '<script src="/js/sohbet.js?v=' . $V . '" defer></script>' : '';
  // Yapılandırılmış veri: işletme bilgisi (her sayfada) + sayfaya özel ek (ör. sık sorulanlar)
  $org = ['@type' => 'ProfessionalService', '@id' => "$site/#alfalen", 'name' => 'Alfalen', 'url' => "$site/", 'logo' => "$site/images/icon-512.png", 'image' => "$site/images/og.png",
    'telephone' => '+' . ($s['phoneIntl'] ?? ''), 'priceRange' => '₺₺',
    'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Antalya', 'addressCountry' => 'TR'],
    'areaServed' => [['@type' => 'City', 'name' => 'Antalya'], ['@type' => 'Country', 'name' => 'Türkiye'], 'Worldwide'],
    'founder' => ['@type' => 'Person', 'name' => 'Cem Yurtlak', 'jobTitle' => t('Kurucu, yazılım geliştirici')],
    'description' => t('Antalya merkezli web tasarım ve yazılım çözümleri: kurumsal web sitesi, işletmeye özel yazılım, WhatsApp yapay zekâ asistanı, sosyal medya danışmanlığı, eğitici oyun tasarımı ve TÜBİTAK, TEKNOFEST proje danışmanlığı.'),
    'knowsLanguage' => I18n::LANGS,
    'sameAs' => array_values(array_filter([$s['instagram'] ?? '', $s['linkedin'] ?? '']))];
  if (!$org['sameAs']) unset($org['sameAs']);
  $graph = [$org, ['@type' => 'WebSite', '@id' => "$site/#site", 'url' => "$site/", 'name' => 'Alfalen', 'inLanguage' => I18n::LANGS, 'publisher' => ['@id' => "$site/#alfalen"]]];
  foreach ($o['ld'] ?? [] as $x) $graph[] = $x;
  $ld = js_json(['@context' => 'https://schema.org', '@graph' => $graph]);
  return <<<HTML
<!doctype html>
<html lang="$L" dir="$dir">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<!--i18n-off--><title>$title</title><!--i18n-on-->
<meta name="description" content="$desc">
$robots
<link rel="canonical" href="$canon">
$alt
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" href="/images/favicon-96.png" sizes="96x96" type="image/png">
<link rel="icon" href="/images/favicon-192.png" sizes="192x192" type="image/png">
<link rel="apple-touch-icon" href="/images/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">
<meta name="theme-color" content="#1E1B4B">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Alfalen">
<meta property="og:locale" content="$og">
$ogAlt
<meta property="og:title" content="$title">
<meta property="og:description" content="$desc">
<meta property="og:url" content="$canon">
<meta property="og:image" content="$site/images/og.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<link rel="preload" href="/fonts/poppins-latin-600-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/css/site.css?v=$V">
<script type="application/ld+json">$ld</script>
</head>
<body>
<a class="skip" href="#icerik">İçeriğe geç</a>
<header class="top" data-top>
  <div class="wrap top-in">
    {$_(logo_h())}
    $dil
    <button class="menu-btn" type="button" data-menu aria-expanded="false" aria-controls="menu"><span class="sr-only">Menü</span><i></i><i></i><i></i></button>
    <nav id="menu" class="nav" aria-label="Ana menü">$nav<a class="btn btn-sm" href="$waHref" target="_blank" rel="noopener">{$_(WA_ICON)}Bize yazın</a></nav>
  </div>
</header>
<main id="icerik">
{$o['body']}
</main>
<footer class="foot">
  <div class="wrap foot-in">
    <div class="foot-brand">
      {$_(logo_h('logo-light'))}
      <p>Şirketlere web sitesi, ihtiyaca özel yazılım ve sosyal medya danışmanlığı; okullara ve öğrenci takımlarına proje ve yarışma danışmanlığı. Antalya merkezli; yüz yüze ya da online çalışıyoruz.</p>
    </div>
    <div>
      <h2>Hizmetler</h2>
      <ul><li><a href="/hizmetler#web">Kurumsal web sitesi</a></li><li><a href="/hizmetler#ozel">Size özel yazılım</a></li><li><a href="/whatsapp-asistani">WhatsApp yapay zekâ asistanı</a></li><li><a href="/instagram-asistani">Instagram yorum ve DM asistanı</a></li><li><a href="/sosyal-medya-danismanligi">Sosyal medya danışmanlığı</a></li><li><a href="/egitici-oyun-tasarimi">Eğitici oyun tasarımı</a></li><li><a href="/proje-danismanligi">TÜBİTAK ve TEKNOFEST danışmanlığı</a></li></ul>
    </div>
    <div>
      <h2>Sayfalar</h2>
      <ul><li><a href="/hizmetler">Hizmetler</a></li><li><a href="/fiyatlar">Fiyatlar</a></li><li><a href="/referanslar">Referanslar</a></li><li><a href="/ornek-siteler">Örnek siteler</a></li><li><a href="/rehber">Rehberler</a></li><li><a href="/hakkimizda">Hakkımızda</a></li><li><a href="/iletisim">İletişim</a></li><li><a href="/kvkk">KVKK ve gizlilik</a></li></ul>
    </div>
    <div>
      <h2>İletişim</h2>
      <ul><li><a href="tel:$tel">{$_(PHONE_ICON)}$phone</a></li><li><a href="$waHref" target="_blank" rel="noopener">{$_(WA_ICON)}WhatsApp’tan yazın</a></li></ul>
    </div>
  </div>
  <div class="wrap foot-bot"><!--i18n-off--><span>© $year Alfalen</span><!--i18n-on--><span>alfalen.com</span></div>
</footer>
$chat
<script src="/js/site.js?v=$V" defer></script>
<script src="/js/hareket.js?v=$V" defer></script>
$chatJs
</body>
</html>
HTML;
}
