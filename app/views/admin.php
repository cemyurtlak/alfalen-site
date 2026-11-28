<?php
// Basit yönetim sayfası: /yonetim — iletişim formu mesajları ve asistan durumu (ADMIN_PASSWORD ile)
function admin_page(string $inner): string {
  return '<!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>Yönetim | Alfalen</title><link rel="stylesheet" href="/css/site.css?v=' . asset_version() . '"></head><body class="yonetim"><main class="wrap dar">' . $inner . '</main></body></html>';
}
function admin_login(string $err = ''): string {
  $off = strlen(env('ADMIN_PASSWORD')) < 10;
  return admin_page('<h1>Yönetim</h1>' . ($off ? '<p class="uyari hata">Panel kapalı: sunucudaki app/ayarlar.env dosyasına en az 10 karakterlik ADMIN_PASSWORD yazın.</p>' : '')
    . ($err ? '<p class="uyari hata" role="alert">' . esc($err) . '</p>' : '')
    . '<form class="form" method="post" action="/yonetim/giris"><div class="alan alan-tam"><label for="sifre">Şifre</label><input id="sifre" name="sifre" type="password" autocomplete="current-password" required></div><div class="alan-tam"><button class="btn" type="submit">Giriş</button></div></form>');
}
function admin_messages(): string {
  $list = array_reverse(Store::read('messages', []));
  $st = Asistan::status();
  $rows = '';
  foreach ($list as $m) {
    $tel = tel_intl((string)($m['phone'] ?? ''));
    $rows .= '<article class="msg-kart' . (!empty($m['done']) ? ' bitti' : '') . '"><header><b>' . esc($m['name'] ?? '') . '</b>' . (!empty($m['company']) ? ' · ' . esc($m['company']) : '')
      . ' · <a href="https://wa.me/' . esc($tel) . '" target="_blank" rel="noopener">' . esc($m['phone'] ?? '') . '</a><small>' . esc(date('d.m.Y H:i', strtotime((string)($m['at'] ?? '')) ?: 0)) . ' · ' . esc($m['topic'] ?? '') . '</small></header><p>' . nl2br(esc($m['message'] ?? '')) . '</p></article>';
  }
  $durum = '<ul class="durum"><li>WhatsApp hattı: ' . ($st['whatsapp'] ? 'bağlı' : 'ayarlı değil') . '</li><li>Yapay zekâ: ' . ($st['claude'] ? 'açık' : 'anahtar yok') . '</li><li>Bu ay asistan harcaması: $' . number_format($st['kullanim']['usd'], 2) . ' / $' . number_format($st['tavan_usd'], 2) . '</li><li>WhatsApp konuşması: ' . $st['konusma'] . '</li></ul>';
  return admin_page('<p><a href="/yonetim/cikis">Çıkış</a></p><h1>Mesajlar</h1>' . $durum . ($rows ?: '<p>Henüz mesaj yok.</p>'));
}
