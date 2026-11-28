<?php
// Sayfa iskeleti: başlık, menü, alt bilgi, paylaşım etiketleri, sohbet asistanı
function asset_version(): string {
  static $v = null;
  if ($v !== null) return $v;
  $m = 0;
  foreach (['/css/site.css', '/js/site.js', '/js/hareket.js', '/js/sohbet.js'] as $f) $m = max($m, (int)@filemtime(PUBLIC_DIR . $f));
  return $v = base_convert((string)$m, 10, 36); // dosya değişince tarayıcı yeni sürümü alır
}

const NAV = [['/', 'Ana sayfa'], ['/hizmetler', 'Hizmetler'], ['/fiyatlar', 'Fiyatlar'], ['/referanslar', 'Referanslar'], ['/hakkimizda', 'Hakkımızda'], ['/iletisim', 'İletişim']];

function logo_h(string $cls = ''): string {
  return '<a class="logo ' . $cls . '" href="/" aria-label="Alfalen ana sayfa"><img src="/images/alfa.webp" width="48" height="36" alt=""><span>alfalen</span></a>';
}

function layout(array $o): string {
  $_ = fn($v) => $v;
  $V = asset_version();
  $s = settings();
  $site = site_url();
  $path = $o['path'] ?? '/';
  $title = !empty($o['title']) ? esc($o['title']) . ' | Alfalen' : 'Alfalen | Şirketlere Web Sitesi ve Özel Yazılım';
  $desc = esc($o['description'] ?? 'Şirketlere mobil uyumlu web sitesi ve ihtiyaca özel yazılım: paneller, otomasyon, entegrasyon, WhatsApp yapay zekâ asistanı.');
  $canon = esc($site . $path);
  $robots = !empty($o['noindex']) ? '<meta name="robots" content="noindex, follow">' : '';
  $nav = '';
  foreach (NAV as [$href, $label]) {
    $cur = $href === '/' ? $path === '/' : str_starts_with($path, $href);
    $nav .= '<a href="' . $href . '"' . ($cur ? ' aria-current="page"' : '') . '>' . $label . '</a>';
  }
  $waHref = esc(wa());
  $phone = esc($s['phoneDisplay'] ?? '');
  $tel = esc('+' . ($s['phoneIntl'] ?? ''));
  $year = date('Y');
  $chat = chat_on() && empty($o['noChat']) ? '<div class="chat" data-chat>'
    . '<button class="chat-fab" type="button" data-chat-open aria-label="Soru sorun" aria-expanded="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.5 3h13A2.5 2.5 0 0 1 20 5.5v8a2.5 2.5 0 0 1-2.5 2.5H10l-4.2 3.6a.5.5 0 0 1-.8-.4V16h-.5A2.5 2.5 0 0 1 2 13.5v-8A2.5 2.5 0 0 1 4.5 3z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="7" cy="9.5" r="1.1" fill="currentColor"/><circle cx="11" cy="9.5" r="1.1" fill="currentColor"/><circle cx="15" cy="9.5" r="1.1" fill="currentColor"/></svg><span>Soru sorun</span></button>'
    . '<section class="chat-panel" data-chat-panel role="dialog" aria-label="Sohbet" hidden>'
    . '<header><div><b>Alfalen</b><small>Dijital asistan · ekibe aktarır</small></div><button type="button" class="chat-x" data-chat-close aria-label="Kapat">×</button></header>'
    . '<div class="chat-log" data-chat-log aria-live="polite"><p class="msg bot">Merhaba, hoş geldiniz 👋 Web sitesi ya da işletmenize özel bir yazılım hakkında aklınıza takılan her şeyi sorabilirsiniz.</p></div>'
    . '<form class="chat-form" data-chat-form><label class="sr-only" for="chat-in">Mesajınız</label><textarea id="chat-in" rows="1" maxlength="1500" placeholder="Mesajınızı yazın…" required></textarea><button type="submit" aria-label="Gönder"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12 20 4l-6 16-2.5-6.5L4 12Z" fill="currentColor"/></svg></button></form>'
    . '<p class="chat-note">Bir yapay zekâ asistanıdır. <a href="/kvkk">KVKK</a></p>'
    . '<span hidden data-chat-err>Bağlantı kurulamadı. Lütfen biraz sonra tekrar deneyin ya da WhatsApp’tan yazın.</span>'
    . '</section></div>'
    : '<a class="wa-fab" href="' . $waHref . '" target="_blank" rel="noopener" aria-label="WhatsApp’tan yazın">' . WA_ICON . '<span>WhatsApp</span></a>';
  $chatJs = chat_on() && empty($o['noChat']) ? '<script src="/js/sohbet.js?v=' . $V . '" defer></script>' : '';
  $ld = js_json(['@context' => 'https://schema.org', '@type' => 'ProfessionalService', 'name' => 'Alfalen', 'url' => $site, 'logo' => "$site/images/icon-512.png",
    'telephone' => '+' . ($s['phoneIntl'] ?? ''), 'areaServed' => 'TR', 'description' => 'Yapay zekâ destekli web siteleri ve dijital çözümler']);
  return <<<HTML
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>$title</title>
<meta name="description" content="$desc">
$robots
<link rel="canonical" href="$canon">
<link rel="icon" href="/images/favicon-32.png" sizes="32x32" type="image/png">
<link rel="icon" href="/images/favicon-64.png" sizes="64x64" type="image/png">
<link rel="apple-touch-icon" href="/images/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">
<meta name="theme-color" content="#1E1B4B">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Alfalen">
<meta property="og:locale" content="tr_TR">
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
      <p>Şirketlere web sitesi ve ihtiyaca özel yazılım. Antalya merkezli; yüz yüze ya da online çalışıyoruz.</p>
    </div>
    <div>
      <h2>Sayfalar</h2>
      <ul><li><a href="/hizmetler">Hizmetler</a></li><li><a href="/fiyatlar">Fiyatlar</a></li><li><a href="/referanslar">Referanslar</a></li><li><a href="/hakkimizda">Hakkımızda</a></li><li><a href="/iletisim">İletişim</a></li><li><a href="/kvkk">KVKK ve gizlilik</a></li></ul>
    </div>
    <div>
      <h2>İletişim</h2>
      <ul><li><a href="tel:$tel">{$_(PHONE_ICON)}$phone</a></li><li><a href="$waHref" target="_blank" rel="noopener">{$_(WA_ICON)}WhatsApp’tan yazın</a></li></ul>
    </div>
  </div>
  <div class="wrap foot-bot"><span>© $year Alfalen</span><span>alfalen.com</span></div>
</footer>
$chat
<script src="/js/site.js?v=$V" defer></script>
<script src="/js/hareket.js?v=$V" defer></script>
$chatJs
</body>
</html>
HTML;
}
