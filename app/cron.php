<?php
// İsteğe bağlı zamanlanmış görev (Hostinger > Gelişmiş > Cron İşleri, 15 dakikada bir):
//   /usr/bin/php /home/KULLANICI/domains/alfalen.com/public_html/app/cron.php
// Kurulmasa da site çalışır: takip mesajları ziyaretçi ya da mesaj geldikçe arka planda gönderilir.
require __DIR__ . '/bootstrap.php';
Asistan::tick(true);
echo "tamam\n";
