<?php
// Tanıtım sayfası (10.000 TL) · Otomotiv örneği: tek sayfa
return [
  'paket' => 'tanitim', 'sektor' => 'otomotiv',
  'ad' => 'Liman Otomotiv', 'slogan' => 'İkinci el araç',
  'aciklama' => 'Antalya’da ekspertizli ikinci el araç alım satımı, takas ve kredi imkânı.',
  'renk' => '#0d1b2a', 'fontlar' => ['Inter Tight', 'Manrope'], 'on_yukle' => ['inter-tight-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi"><b>LİMAN</b><small>otomotiv</small></span>',
  'menu' => [['Araçlar', 'araclar'], ['Hizmetler', 'hizmetler'], ['Aracınızı satın', 'satin'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Bizi arayın', 'iletisim'],
  'alt_yazi' => 'Ekspertizli ikinci el araçlar, şeffaf fiyat ve hızlı işlem.',
  'alt_bilgi' => [['Adres', 'Kepez / Antalya'], ['Hafta içi', '09:00–19:00'], ['Cumartesi', '09:00–17:00']],
  'sayfalar' => ['' => ['bolumler' => [
    ['tip' => 'kahraman', 'gorsel' => 'liman-kahraman', 'alt' => 'Galeride sıralanmış araçlar', 'ust' => 'Kepez · Antalya',
      'baslik' => 'İkinci el araçta<br><em>sürprizsiz alışveriş</em>',
      'metin' => 'Her aracın ekspertiz raporu ve tramer kaydı sizinle paylaşılır. Takas ve kredi için de yardımcı oluyoruz.',
      'dugmeler' => [['Araçları görün', '#araclar'], ['Aracınızı satın', '#satin']],
      'bilgi' => [['Ekspertiz', 'Her araçta rapor'], ['Takas', 'Aracınızı değerlendiririz'], ['Kredi', 'Anlaşmalı bankalar']]],
    ['tip' => 'kartlar', 'id' => 'araclar', 'baslik' => 'Galerideki araçlardan', 'ozet' => 'Güncel araç listesi için WhatsApp’tan yazın; size hemen fotoğraf ve rapor gönderelim.', 'ogeler' => d_arac_kartlari(['a1', 'a3', 'a6'], '#iletisim')],
    ['tip' => 'ozellikler', 'id' => 'hizmetler', 'tema' => 'acik', 'baslik' => 'Hizmetlerimiz', 'ogeler' => [
      ['tarama', 'Ekspertiz raporu', 'Bağımsız ekspertizden, her araçta'],
      ['kalkan', 'Tramer kaydı', 'Hasar geçmişi açıkça paylaşılır'],
      ['kart', 'Kredi', 'Anlaşmalı bankalarla taşıt kredisi'],
      ['takvim', 'Takas', 'Aracınızı alır, farkı hesaplarız'],
      ['yildiz', 'Noter işlemleri', 'Randevu ve evrak takibi bizde'],
      ['konum', 'Test sürüşü', 'Randevulu, size uygun saatte']]],
    ['tip' => 'metin-gorsel', 'id' => 'satin', 'ust' => 'Aracınızı satın', 'h' => 'Aracınızı satmak mı istiyorsunuz?', 'metin' => "Marka, model, yıl ve kilometre bilgisini WhatsApp’tan gönderin; birkaç fotoğrafla birlikte aynı gün size bir fiyat söyleyelim.\n\nAnlaşırsak ödemeyi noterde, aynı gün yapıyoruz.", 'liste' => ['Aynı gün fiyat teklifi', 'Noterde güvenli ödeme', 'Takas imkânı'], 'gorsel' => 'araba-5'],
    ['tip' => 'iletisim', 'id' => 'iletisim', 'baslik' => 'Bize ulaşın', 'ozet' => 'Araç sormak ya da aracınızı satmak için WhatsApp’tan yazın ya da arayın.',
      'satirlar' => [['konum', 'Adres', 'Kepez / Antalya'], ['saat', 'Çalışma saatleri', 'Hafta içi 09:00–19:00, Cumartesi 09:00–17:00'], ['whatsapp', 'WhatsApp', 'Fotoğraf ve rapor hemen gönderilir']],
      'harita' => 'Kepez, Antalya'],
  ]]],
];
