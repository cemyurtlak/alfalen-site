<?php
// İstek yönlendirici: hangi adres hangi sayfayı açar
require __DIR__ . '/bootstrap.php';

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
if ($path !== '/' && str_ends_with($path, '/')) { header('Location: ' . rtrim($path, '/'), true, 301); exit; }
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method === 'HEAD') $method = 'GET';
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';

function html(string $s, int $code = 200): void { http_response_code($code); header('Content-Type: text/html; charset=utf-8'); echo $s; }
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

$route = "$method $path";
switch (true) {
  case $route === 'GET /': html(page_home()); break;
  case $route === 'GET /hizmetler': html(page_hizmetler()); break;
  case $route === 'GET /referanslar': html(page_referanslar()); break;
  case $route === 'GET /hakkimizda': html(page_hakkimizda()); break;
  case $route === 'GET /fiyatlar': html(page_fiyatlar()); break;
  case $route === 'GET /iletisim': html(page_iletisim()); break;
  case $route === 'GET /kvkk': html(page_kvkk()); break;
  case $route === 'GET /bilgi': header('X-Robots-Tag: noindex'); html(page_bilgi()); break;

  /* ---------- İletişim formu: Cem'in WhatsApp'ına bildirim (ziyaretçinin WhatsApp'ı açılmaz) ---------- */
  case $route === 'POST /iletisim':
    $b = $_POST;
    if (!empty($b['website'])) { html(page_iletisim(true)); break; } // bot tuzağı
    $tel = preg_replace('/\D/', '', (string)($b['phone'] ?? ''));
    if (trim((string)($b['name'] ?? '')) === '' || strlen($tel) < 10 || trim((string)($b['message'] ?? '')) === '' || empty($b['kvkk'])) {
      html(page_iletisim(null, 'Lütfen adınızı, telefon numaranızı ve mesajınızı yazıp KVKK onayını işaretleyin.', $b), 400); break;
    }
    $msg = ['id' => rand_hex(4), 'at' => gmdate('Y-m-d\TH:i:s\Z'), 'name' => mb_substr(trim((string)$b['name']), 0, 120), 'company' => mb_substr(trim((string)($b['company'] ?? '')), 0, 120),
      'phone' => mb_substr(trim((string)$b['phone']), 0, 40), 'topic' => mb_substr((string)($b['topic'] ?? ''), 0, 60), 'message' => mb_substr(trim((string)$b['message']), 0, 3000), 'read' => false];
    Store::update('messages', [], function ($l) use ($msg) { $l[] = $msg; return array_slice($l, -500); });
    if (form_wa_on()) {
      $ok = Asistan::team('📩 Siteden yeni mesaj (alfalen.com)', $msg['name'] . ($msg['company'] !== '' ? ' · ' . $msg['company'] : '') . ' · ' . $msg['phone'],
        'Konu: ' . $msg['topic'] . "\n" . $msg['message'] . "\n👉 wa.me/" . tel_intl($msg['phone']));
      if ($ok) { html(page_iletisim(true)); break; }
    }
    // Bot hattı ayarlı değilse ya da gönderilemezse: ziyaretçinin WhatsApp'ında Cem'e hazır mesaj açılır
    $wa = implode("\n", array_merge(['Merhaba, alfalen.com sitesinden yazıyorum.', '', 'Ad soyad: ' . $msg['name']], $msg['company'] !== '' ? ['İşletme: ' . $msg['company']] : [], ['Telefon: ' . $msg['phone'], 'Konu: ' . $msg['topic'], '', $msg['message']]));
    redirect(wa($wa), 303); break;

  /* ---------- Site sohbet asistanı ---------- */
  case $route === 'POST /api/sohbet':
    $b = body();
    if (!chat_on()) { json_out(['ok' => false], 503); break; }
    json_out(Asistan::web((string)($b['sid'] ?? ''), (string)($b['mesaj'] ?? ''), 'tr', (string)($_SERVER['REMOTE_ADDR'] ?? ''), (string)($b['sayfa'] ?? ''))); break;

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

  /* ---------- Yönetim ---------- */
  case $route === 'GET /yonetim': admin_ok() ? html(admin_messages()) : html(admin_login()); break;
  case $route === 'POST /yonetim/giris':
    admin_ok();
    $pw = env('ADMIN_PASSWORD');
    $f = DATA_DIR . '/.giris-deneme'; $n = is_file($f) && filemtime($f) > time() - 900 ? (int)file_get_contents($f) : 0;
    if ($n >= 8) { html(admin_login('Çok fazla deneme. 15 dakika sonra tekrar deneyin.'), 429); break; }
    if (strlen($pw) >= 10 && hash_equals($pw, (string)($_POST['sifre'] ?? ''))) { session_regenerate_id(true); $_SESSION['admin'] = time() + 12 * 3600; @unlink($f); redirect('/yonetim', 303); break; }
    @file_put_contents($f, (string)($n + 1)); html(admin_login('Şifre yanlış.'), 401); break;
  case $route === 'GET /yonetim/cikis': admin_ok(); $_SESSION = []; session_destroy(); redirect('/yonetim'); break;

  /* ---------- Arama motorları ---------- */
  case $route === 'GET /robots.txt':
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nDisallow: /yonetim\nDisallow: /bilgi\nDisallow: /api/\n\nSitemap: " . site_url() . "/sitemap.xml\n"; break;
  case $route === 'GET /sitemap.xml':
    header('Content-Type: application/xml; charset=utf-8');
    $u = site_url();
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach (['/', '/hizmetler', '/fiyatlar', '/referanslar', '/hakkimizda', '/iletisim', '/kvkk'] as $p) echo "<url><loc>$u$p</loc></url>";
    echo '</urlset>'; break;

  default: html(page_404(), 404);
}
