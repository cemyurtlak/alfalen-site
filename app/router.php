<?php
// İstek yönlendirici: hangi adres hangi sayfayı açar
require __DIR__ . '/bootstrap.php';

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$qs = (string)($_SERVER['QUERY_STRING'] ?? '');
$qs = $qs !== '' ? "?$qs" : '';
// www.alfalen.com → alfalen.com (tek adres; Google'da kopya sayfa olmasın)
$host = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
if (str_starts_with($host, 'www.')) { header('Location: https://' . substr($host, 4) . $_SERVER['REQUEST_URI'], true, 301); exit; }
if ($path !== '/' && str_ends_with($path, '/')) { header('Location: ' . rtrim($path, '/') . $qs, true, 301); exit; }
// Türkçe kök adreste; /tr ile başlayan adresler köke taşınır
if (preg_match('#^/tr(/.*)?$#', $path, $m)) { header('Location: ' . (($m[1] ?? '') ?: '/') . $qs, true, 301); exit; }
// Dil öneki: /en/hizmetler → dil en, sayfa /hizmetler. Tarayıcı diline göre yönlendirme yapılmaz.
[$lang, $path] = I18n::splitPath($path);
I18n::set($lang);
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method === 'HEAD') $method = 'GET';
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';

function html(string $s, int $code = 200): void { http_response_code($code); header('Content-Type: text/html; charset=utf-8'); header('Content-Language: ' . I18n::lang()); echo str_replace('{YIL}', (string)tecrube_yili(), I18n::translateHtml($s)); }
function redirect(string $to, int $code = 302): void { http_response_code($code); header('Location: ' . $to); }
function json_out($v, int $code = 200): void { http_response_code($code); header('Content-Type: application/json; charset=utf-8'); echo js_json($v); }
function body(): array {
  if (str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) return json_decode((string)file_get_contents('php://input'), true) ?: [];
  return $_POST;
}
function admin_ok(): bool {
  if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('alf_admin');
    session_set_cookie_params(['lifetime' => 12 * 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => (bool)$GLOBALS['https']]);
    session_start();
  }
  return !empty($_SESSION['admin']) && $_SESSION['admin'] > time();
}

// Arka plan: ertesi gün takip mesajları, eski konuşmaların silinmesi (en çok 10 dakikada bir)
Asistan::tick();
Instagram::tick(); // Instagram yorum → DM taraması (en çok 2 dakikada bir, arka planda)
if (Instagram::on()) Ekip::tick(); // Aşama 55: her sabah bir kez yapay zekâ ekibi özeti

$route = "$method $path";
// Yalnız Türkçe olan iç adresler (asistan bilgisi, yönetim, API, arama motoru dosyaları) dil önekiyle açılmaz
if ($lang !== 'tr' && preg_match('#^/(bilgi|yonetim|api|robots\.txt|sitemap\.xml|llms\.txt)(/|$)#', $path)) $route = 'GET /404';
switch (true) {
  case $route === 'GET /': html(page_home()); break;
  case $route === 'GET /hizmetler': html(page_hizmetler()); break;
  case $route === 'GET /referanslar': html(page_referanslar()); break;
  case $route === 'GET /hakkimizda': html(page_hakkimizda()); break;
  case $route === 'GET /fiyatlar': html(page_fiyatlar()); break;
  case $route === 'GET /iletisim': html(page_iletisim()); break;
  case $route === 'GET /kvkk': html(page_kvkk()); break;
  case $route === 'GET /whatsapp-asistani': html(page_wa()); break;
  case $route === 'GET /instagram-asistani': html(page_ig()); break;
  case $route === 'GET /proje-danismanligi': html(page_danis()); break;
  case $route === 'GET /sosyal-medya-danismanligi': html(page_sosyal()); break;
  case $route === 'GET /egitici-oyun-tasarimi': html(page_oyun()); break;
  case $route === 'GET /ornek-siteler': html(page_ornek_siteler()); break;
  case $route === 'GET /siteni-gor': header('X-Robots-Tag: noindex'); html(page_siteni_gor()); break;
  // Rehberler (7 dilli; Instagram DM'lerinde de gönderilir)
  case $route === 'GET /rehber': html(rehber_liste()); break;
  case preg_match('#^GET /rehber/([a-z0-9-]+)$#', $route, $rm) === 1: $h = rehber_sayfa($rm[1]); $h === null ? html(page_404(), 404) : html($h); break;
  case preg_match('#^GET /web-sitesi/([a-z-]+)$#', $route, $wm) === 1: $h = page_sektor($wm[1]); $h === null ? html(page_404(), 404) : html($h); break;
  // Demo siteler kendi tasarımında, Türkçe + İngilizce; Alfalen çeviri sözlüğünden geçmez
  case $route === 'GET /ornek/restoran':
    header('Content-Type: text/html; charset=utf-8'); header('X-Robots-Tag: noindex'); echo page_ornek_restoran(I18n::lang()); break;
  case $method === 'GET' && preg_match('#^/ornek/lal-guzellik(/[a-z0-9-]+)?$#', $path, $lm) === 1:
    header('Location: ' . I18n::prefix('/ornek/kamelya-guzellik' . ($lm[1] ?? ''), $lang), true, 301); break;
  case $method === 'GET' && str_starts_with($path, '/ornek/') && ($demo = demo_yonlendir($path)) !== null:
    header('Content-Type: text/html; charset=utf-8'); header('X-Robots-Tag: noindex'); echo $demo; break;
  case $route === 'POST /api/ornek-asistan':
    if (Spam::engelli()) { json_out(['ok' => true, 'cevap' => '…', 'secenekler' => []]); break; }
    json_out(Ornek::genel(body(), (string)($_SERVER['REMOTE_ADDR'] ?? ''))); break;
  case $route === 'POST /api/ornek-sohbet':
    if (Spam::engelli()) { json_out(['ok' => true, 'cevap' => '…', 'secenekler' => []]); break; }
    json_out(Ornek::restoran(body(), (string)($_SERVER['REMOTE_ADDR'] ?? ''))); break;
  case $route === 'GET /bilgi': header('X-Robots-Tag: noindex'); html(page_bilgi()); break;

  /* ---------- İletişim formu: Cem'in WhatsApp'ına bildirim (ziyaretçinin WhatsApp'ı açılmaz) ---------- */
  case $route === 'POST /iletisim':
    $b = $_POST;
    if (!empty($b['website'])) { Spam::engelle('bot tuzağı (gizli alan dolduruldu)'); html(page_iletisim(true)); break; } // bot tuzağı
    $tel = preg_replace('/\D/', '', (string)($b['phone'] ?? ''));
    if (trim((string)($b['name'] ?? '')) === '' || strlen($tel) < 10 || trim((string)($b['message'] ?? '')) === '' || empty($b['kvkk'])) {
      html(page_iletisim(null, 'Lütfen adınızı, telefon numaranızı ve mesajınızı yazıp KVKK onayını işaretleyin.', $b), 400); break;
    }
    if (!in_array((string)($b['topic'] ?? ''), FORM_KONULAR, true)) $b['topic'] = 'Diğer';
    $msg = ['id' => rand_hex(4), 'at' => gmdate('Y-m-d\TH:i:s\Z'), 'lang' => I18n::lang(), 'name' => mb_substr(trim((string)$b['name']), 0, 120), 'company' => mb_substr(trim((string)($b['company'] ?? '')), 0, 120),
      'phone' => mb_substr(trim((string)$b['phone']), 0, 40), 'topic' => mb_substr((string)($b['topic'] ?? ''), 0, 60), 'message' => mb_substr(trim((string)$b['message']), 0, 3000), 'read' => false];
    // Spam kalkanı: reklam/SEO teklifi/dolandırıcılık ise kaydedilir ama Cem'e bildirim gitmez, gönderen IP'si engellenir.
    // Gönderene her zamanki "mesajınız iletildi" sayfası gösterilir (fark etmesin).
    $sp = Spam::denetle(['Ad' => $msg['name'], 'İşletme' => $msg['company'], 'Telefon' => $msg['phone'], 'Konu' => $msg['topic'], 'Mesaj' => $msg['message']], $msg['phone'],
      'alfalen.com', 'Antalya merkezli yazılım firması; işletmelere web sitesi, özel yazılım, WhatsApp yapay zekâ asistanı, sosyal medya danışmanlığı, eğitici oyun ve proje danışmanlığı hizmeti SATAR', 'alfalen.com');
    if ($sp['spam']) { $msg += ['spam' => $sp['neden'], 'ipk' => Spam::anahtar()]; $msg['read'] = true; }
    Store::update('messages', [], function ($l) use ($msg) { $l[] = $msg; return array_slice($l, -500); });
    if (!empty($msg['spam'])) { html(page_iletisim(true)); break; }
    if (form_wa_on()) {
      $ok = Asistan::team('📩 Siteden yeni mesaj (alfalen.com)', $msg['name'] . ($msg['company'] !== '' ? ' · ' . $msg['company'] : '') . ' · ' . $msg['phone'],
        'Konu: ' . $msg['topic'] . ($msg['lang'] !== 'tr' ? ' · Dil: ' . I18n::NAMES[$msg['lang']] : '') . "\n" . $msg['message'] . "\n👉 wa.me/" . tel_intl($msg['phone']));
      if ($ok) { html(page_iletisim(true)); break; }
    }
    // Bot hattı ayarlı değilse ya da gönderilemezse: ziyaretçinin WhatsApp'ında Cem'e hazır mesaj açılır
    $wa = implode("\n", array_merge([t('Merhaba, alfalen.com sitesinden yazıyorum.'), '', t('Ad soyad:') . ' ' . $msg['name']], $msg['company'] !== '' ? [t('İşletme:') . ' ' . $msg['company']] : [], [t('Telefon:') . ' ' . $msg['phone'], t('Konu:') . ' ' . t($msg['topic']), '', $msg['message']]));
    redirect(waLink(settings()['phoneIntl'] ?? '905534534321', $wa), 303); break;

  /* ---------- Site sohbet asistanı ---------- */
  case $route === 'POST /api/sohbet':
    $b = body();
    if (!chat_on()) { json_out(['ok' => false], 503); break; }
    if (Spam::engelli()) { json_out(['ok' => true, 'cevap' => 'Mesajınızı aldık.']); break; } // spam gönderen adres: yapay zekâ çalıştırılmaz
    $bl = (string)($b['lang'] ?? 'tr');
    json_out(Asistan::web((string)($b['sid'] ?? ''), (string)($b['mesaj'] ?? ''), in_array($bl, I18n::LANGS, true) ? $bl : 'tr', (string)($_SERVER['REMOTE_ADDR'] ?? ''), (string)($b['sayfa'] ?? ''))); break;

  /* ---------- WhatsApp bot hattı (Meta Cloud API webhook) ---------- */
  case $route === 'GET /api/whatsapp':
    $q = []; parse_str((string)($_SERVER['QUERY_STRING'] ?? ''), $q); // PHP hub.mode'u hub_mode yapar
    $ch = WhatsApp::verify($q);
    if ($ch === null) { http_response_code(403); echo 'forbidden'; break; }
    header('Content-Type: text/plain'); echo $ch; break;
  case $route === 'POST /api/whatsapp':
    $raw = (string)file_get_contents('php://input');
    if (!WhatsApp::signatureOk($raw)) { http_response_code(403); echo 'bad signature'; break; }
    $msgs = WhatsApp::parse(json_decode($raw, true) ?: []);
    json_out(['ok' => true]); // Meta'ya hemen 200; cevap arka planda hazırlanır
    if ($msgs) later(function () use ($msgs) { foreach ($msgs as $mm) !empty($mm['echo']) ? Asistan::humanReply($mm['to'], $mm['text']) : Asistan::handle($mm); });
    break;

  /* ---------- Instagram yorum → DM (@alfalen.web) ---------- */
  case $route === 'GET /api/ig-tara':
    // Dışarıdan tetikleme (cron/GitHub Actions): /api/ig-tara?k=IG_TARAMA_ANAHTARI
    $k = env('IG_TARAMA_ANAHTARI');
    if (strlen($k) < 16 || !hash_equals($k, (string)($_GET['k'] ?? ''))) { http_response_code(403); echo 'yetki yok'; break; }
    json_out(['yorum' => Instagram::tara(), 'dm' => IgDm::tara(), 'yayin' => IgYayin::tara()]); break;
  case $route === 'GET /api/instagram':
    $q = []; parse_str((string)($_SERVER['QUERY_STRING'] ?? ''), $q);
    $ch = Instagram::verify($q);
    if ($ch === null) { http_response_code(403); echo 'forbidden'; break; }
    header('Content-Type: text/plain'); echo $ch; break;
  case $route === 'POST /api/instagram':
    $raw = (string)file_get_contents('php://input');
    if (!Instagram::signatureOk($raw)) { http_response_code(403); echo 'bad signature'; break; }
    json_out(['ok' => true]);
    $ib = json_decode($raw, true) ?: [];
    later(fn() => Instagram::webhook($ib)); break;
  case $route === 'GET /yonetim/instagram': admin_ok() ? html(admin_instagram()) : redirect('/yonetim'); break;
  case $route === 'POST /yonetim/instagram/tara':
    if (!admin_ok()) { redirect('/yonetim'); break; }
    $_SESSION['ig_sonuc'] = ['yorum' => Instagram::tara(), 'dm' => IgDm::tara(), 'yayin' => IgYayin::tara()]; redirect('/yonetim/instagram', 303); break;
  case $route === 'POST /yonetim/instagram/yukle':
    if (!admin_ok()) { redirect('/yonetim'); break; }
    $_SESSION['ig_sonuc'] = IgYayin::yukle($_FILES['dosya'] ?? [], (string)($_POST['id'] ?? '')); redirect('/yonetim/instagram#plan', 303); break;
  case $route === 'POST /yonetim/instagram/gonderi':
    if (!admin_ok()) { redirect('/yonetim'); break; }
    $gid = (string)($_POST['id'] ?? ''); $is = (string)($_POST['islem'] ?? '');
    if ($is === 'yayinla') $_SESSION['ig_sonuc'] = IgYayin::tara($gid);
    elseif ($is === 'atla' || $is === 'geri') { IgYayin::atla($gid, $is === 'geri'); $_SESSION['ig_sonuc'] = ['ok' => true, 'islem' => $is]; }
    elseif ($is === 'sil') { IgYayin::sil($gid); $_SESSION['ig_sonuc'] = ['ok' => true, 'islem' => 'sil', 'id' => $gid]; }
    redirect('/yonetim/instagram#plan', 303); break;

  /* ---------- Yönetim ---------- */
  case $route === 'GET /yonetim': admin_ok() ? html(admin_messages()) : html(admin_login()); break;
  case $route === 'GET /yonetim/spam': admin_ok() ? html(admin_messages(true)) : redirect('/yonetim'); break;
  case $route === 'POST /yonetim/giris':
    admin_ok();
    $pw = env('ADMIN_PASSWORD');
    $f = DATA_DIR . '/.giris-deneme'; $n = is_file($f) && filemtime($f) > time() - 900 ? (int)file_get_contents($f) : 0;
    if ($n >= 8) { html(admin_login('Çok fazla deneme. 15 dakika sonra tekrar deneyin.'), 429); break; }
    if (strlen($pw) >= 10 && hash_equals($pw, (string)($_POST['sifre'] ?? ''))) { session_regenerate_id(true); $_SESSION['admin'] = time() + 12 * 3600; @unlink($f); redirect('/yonetim', 303); break; }
    @file_put_contents($f, (string)($n + 1)); html(admin_login('Şifre yanlış.'), 401); break;
  case $route === 'GET /yonetim/isletmeler': admin_ok() ? html(admin_isletmeler()) : redirect('/yonetim'); break;
  case $route === 'GET /yonetim/isletmeler.csv':
    if (!admin_ok()) { redirect('/yonetim'); break; }
    $f = ['durum' => (string)($_GET['durum'] ?? 'hedef'), 'sektor' => (string)($_GET['sektor'] ?? ''), 'bolge' => (string)($_GET['bolge'] ?? ''), 'telli' => !empty($_GET['telli'])];
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="isletmeler-' . date('Y-m-d') . '.csv"');
    echo Isletme::csv(Isletme::liste($f)); break;
  case $route === 'POST /yonetim/isletmeler/tara':
  case $route === 'POST /yonetim/isletmeler/kontrol':
  case $route === 'POST /yonetim/isletmeler/guncelle':
    // Yalnız oturum açmış yönetici ve yalnız bu siteden gelen istek (başka sitenin tetiklemesine karşı)
    $kaynak = (string)($_SERVER['HTTP_ORIGIN'] ?? '');
    if (!admin_ok() || ($kaynak !== '' && parse_url($kaynak, PHP_URL_HOST) !== parse_url(site_url(), PHP_URL_HOST) && !in_array(parse_url($kaynak, PHP_URL_HOST), ['127.0.0.1', 'localhost'], true))) { json_out(['hata' => 'Yetki yok'], 403); break; }
    $b = json_decode((string)file_get_contents('php://input'), true) ?: [];
    if ($route === 'POST /yonetim/isletmeler/guncelle') { json_out(Isletme::guncelle((string)($b['id'] ?? ''), $b)); break; }
    json_out($route === 'POST /yonetim/isletmeler/tara' ? Isletme::tara((string)($b['sektor'] ?? ''), (string)($b['bolge'] ?? '')) : ['kontrol' => Isletme::siteKontrol(), 'kalan' => count(array_filter(Store::read('isletmeler', []), fn($x) => ($x['site_durum'] ?? '') === 'var'))]);
    break;
  case $route === 'POST /yonetim/spam-degil':
    if (!admin_ok()) { redirect('/yonetim'); break; }
    $id = (string)($_POST['id'] ?? ''); $bul = null;
    Store::update('messages', [], function ($l) use ($id, &$bul) {
      foreach ($l as &$x) if (($x['id'] ?? '') === $id && !empty($x['spam'])) { if (!empty($x['ipk'])) Spam::spamDegil($x['ipk']); unset($x['spam'], $x['ipk']); $x['spam_degil'] = true; $bul = $x; }
      return $l;
    });
    if ($bul && form_wa_on()) Asistan::team('📩 Siteden yeni mesaj (alfalen.com · spam değil olarak işaretlendi)', $bul['name'] . ($bul['company'] !== '' ? ' · ' . $bul['company'] : '') . ' · ' . $bul['phone'],
      'Konu: ' . $bul['topic'] . "\n" . $bul['message'] . "\n👉 wa.me/" . tel_intl($bul['phone']));
    redirect('/yonetim', 303); break;
  /* ---------- Yapay zekâ ekibi (Aşama 55) ---------- */
  case $route === 'GET /yonetim/ekip': admin_ok() ? html(admin_ekip(!empty($_GET['yenile']))) : redirect('/yonetim'); break;
  case $route === 'POST /yonetim/ekip/trend':
    // Haftalık trend taraması (Cem'in bilgisayarındaki zamanlanmış görev) panel oturumuyla JSON gönderir
    if (!admin_ok()) { http_response_code(403); json_out(['ok' => false, 'hata' => 'oturum yok']); break; }
    json_out(Ekip::trendKaydet(json_decode((string)file_get_contents('php://input'), true) ?: [])); break;
  case $route === 'POST /api/ekip-trend':
    if (!hash_equals(Ekip::anahtar(), (string)($_GET['k'] ?? ''))) { http_response_code(403); json_out(['ok' => false, 'hata' => 'yetki yok']); break; }
    json_out(Ekip::trendKaydet(json_decode((string)file_get_contents('php://input'), true) ?: [])); break;
  case $route === 'POST /yonetim/ekip/anahtar':
    if (!admin_ok()) { http_response_code(403); json_out(['ok' => false]); break; }
    json_out(['ok' => Ekip::anahtarAyarla((string)($_POST['k'] ?? ''))]); break;
  case $route === 'POST /yonetim/ekip/oneri':
    if (!admin_ok()) { redirect('/yonetim'); break; }
    Ekip::oneriDurum((int)($_POST['i'] ?? -1), (string)($_POST['d'] ?? '')); redirect('/yonetim/ekip#trend', 303); break;
  case $route === 'POST /yonetim/ekip/sabah':
    if (!admin_ok()) { redirect('/yonetim'); break; }
    $_SESSION['ekip_sonuc'] = Ekip::sabah(); redirect('/yonetim/ekip', 303); break;
  case $route === 'POST /yonetim/mesaj-sil':
    if (!admin_ok()) { redirect('/yonetim'); break; }
    $id = (string)($_POST['id'] ?? '');
    if ($id !== '') Store::update('messages', [], fn($l) => array_values(array_filter($l, fn($x) => mesaj_anahtar($x) !== $id)));
    redirect(($_POST['geri'] ?? '') === 'spam' ? '/yonetim/spam' : '/yonetim', 303); break;
  case $route === 'POST /yonetim/spam-temizle':
    if (!admin_ok()) { redirect('/yonetim'); break; }
    Store::update('messages', [], fn($l) => array_values(array_filter($l, fn($x) => empty($x['spam']))));
    redirect('/yonetim/spam', 303); break;
  case $route === 'POST /yonetim/engel-kaldir':
    if (!admin_ok()) { redirect('/yonetim'); break; }
    Spam::spamDegil((string)($_POST['k'] ?? '')); redirect('/yonetim/spam#engelliler', 303); break;
  case $route === 'GET /yonetim/cikis': admin_ok(); $_SESSION = []; session_destroy(); redirect('/yonetim'); break;

  /* ---------- Arama motorları ---------- */
  case $route === 'GET /robots.txt':
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nDisallow: /yonetim\nDisallow: /bilgi\nDisallow: /api/\n\nSitemap: " . site_url() . "/sitemap.xml\n"; break;
  case $route === 'GET /' . (include APP_DIR . '/indexnow-key.php') . '.txt':
    // IndexNow doğrulama dosyası (Bing ve IndexNow kullanan diğer arama motorları)
    header('Content-Type: text/plain; charset=utf-8'); echo include APP_DIR . '/indexnow-key.php'; break;
  case $route === 'GET /llms.txt':
    // Yapay zekâ arama araçları için site özeti (llmstxt.org). Asistanın bilgi kaynağıyla (/bilgi) aynı veriden üretilir.
    $s = settings();
    $md = preg_replace(['#<h2>(.*?)</h2>#s', '#<h3>(.*?)</h3>#s', '#<li>(.*?)</li>#s', '#<b>(.*?)</b>#s', '#</p>|</ul>|</ol>#', '#<p>#'], ["\n## $1\n\n", "\n### $1\n\n", "- $1\n", '**$1**', "\n", ''], bilgi_body());
    $md = html_entity_decode(strip_tags($md), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    header('Content-Type: text/plain; charset=utf-8');
    echo "# " . ($s['name'] ?? 'Alfalen') . "\n\n> " . ($s['tagline'] ?? '') . ". " . ($s['city'] ?? 'Antalya') . " merkezli web sitesi, yapay zekâ asistanı ve özel yazılım hizmetleri. İletişim (telefon ve WhatsApp): " . ($s['phoneDisplay'] ?? '') . " · " . site_url() . "/iletisim\n\n"
      . "Web design, AI assistants (website chat and WhatsApp) and custom software for businesses, based in Antalya, Turkey. Site languages: Turkish, English, Russian, German, Spanish, French, Arabic.\n"
      . preg_replace("/\n{3,}/", "\n\n", $md) . "\n"; break;
  case $route === 'GET /sitemap.xml':
    // Her sayfanın her dildeki adresi + karşılıkları (hreflang). KVKK, bilgi ve yönetim sayfaları bilerek yok (noindex).
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
    foreach (SITE_HARITASI as $p => [$src, $pri]) {
      $mod = 0;
      foreach ((array)$src as $f) $mod = max($mod, (int)@filemtime(APP_DIR . '/' . $f));
      foreach (I18n::LANGS as $mod_l) $mod = max($mod, (int)@filemtime(LOCALE_DIR . "/$mod_l.json"));
      $alts = '';
      foreach (I18n::LANGS as $l) $alts .= '<xhtml:link rel="alternate" hreflang="' . $l . '" href="' . esc(lurl($p, $l)) . '"/>';
      $alts .= '<xhtml:link rel="alternate" hreflang="x-default" href="' . esc(lurl($p, 'tr')) . '"/>';
      foreach (I18n::LANGS as $l) echo '<url><loc>' . esc(lurl($p, $l)) . '</loc><lastmod>' . date('Y-m-d', $mod ?: time()) . '</lastmod><priority>' . ($l === 'tr' ? $pri : number_format(max(0.3, (float)$pri - 0.2), 1)) . '</priority>' . $alts . "</url>\n";
    }
    echo '</urlset>'; break;

  default: html(page_404(), 404);
}
