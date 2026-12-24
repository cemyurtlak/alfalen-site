<?php
// İsteğe bağlı zamanlanmış görev (Hostinger > Gelişmiş > Cron İşleri, her 2-5 dakikada bir; Instagram yorum → DM taraması da burada):
//   /usr/bin/php /home/KULLANICI/domains/alfalen.com/public_html/app/cron.php
// Kurulmasa da site çalışır: takip mesajları ziyaretçi ya da mesaj geldikçe arka planda gönderilir.
require __DIR__ . '/bootstrap.php';
Asistan::tick(true);
if (Instagram::on()) { $r = Instagram::tara(); echo 'instagram: ' . json_encode($r, JSON_UNESCAPED_UNICODE) . "\n"; }
echo "tamam\n";
