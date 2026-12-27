<?php
// İsteğe bağlı zamanlanmış görev (Hostinger > Gelişmiş > Cron İşleri, her 2-5 dakikada bir; Instagram yorum → DM taraması da burada):
//   /usr/bin/php /home/KULLANICI/domains/alfalen.com/public_html/app/cron.php
// Kurulmasa da site çalışır: takip mesajları ziyaretçi ya da mesaj geldikçe arka planda gönderilir.
// Komut satırında site adresi bilinmez: DM bağlantıları ve medya adresleri https://alfalen.com olsun
if (empty($_SERVER['HTTP_HOST'])) { $_SERVER['HTTP_HOST'] = 'alfalen.com'; $_SERVER['HTTPS'] = 'on'; }
require __DIR__ . '/bootstrap.php';
Asistan::tick(true);
if (Instagram::on()) { $r = Instagram::tara(); echo 'instagram: ' . json_encode($r, JSON_UNESCAPED_UNICODE) . "\n"; }
if (IgDm::on()) echo 'dm: ' . json_encode(IgDm::tara(), JSON_UNESCAPED_UNICODE) . "\n";
if (IgYayin::on()) echo 'yayin: ' . json_encode(IgYayin::tara(), JSON_UNESCAPED_UNICODE) . "\n";
if (Instagram::on()) Ekip::tick(); // her sabah 09:00 sonrası bir kez: sabah toplantısı özeti
echo "tamam\n";
