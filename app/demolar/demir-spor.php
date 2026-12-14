<?php
// Tanıtım sayfası (10.000 TL) · Spor salonu örneği: tek sayfa
return [
  'paket' => 'tanitim', 'sektor' => 'spor',
  'ad' => 'Demir Spor Salonu', 'slogan' => 'Kepez',
  'aciklama' => 'Kepez’de fitness, ağırlık ve kardiyo salonu; aylık ve yıllık üyelik.',
  'renk' => '#1c1c1c', 'fontlar' => ['Inter Tight'], 'on_yukle' => ['inter-tight-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi">DEMİR<small>spor salonu</small></span>',
  'menu' => [['Salon', 'salon'], ['Üyelik', 'uyelik'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Ücretsiz deneme', 'iletisim'],
  'alt_yazi' => 'Kepez’de fitness ve ağırlık salonu.',
  'alt_bilgi' => [['Adres', 'Kepez / Antalya'], ['Hafta içi', '06:00–23:00'], ['Hafta sonu', '08:00–21:00']],
  'sayfalar' => ['' => ['bolumler' => [
    ['tip' => 'kahraman', 'gorsel' => 'spor-k1', 'alt' => 'Ağırlık salonu', 'ust' => 'Kepez · Antalya',
      'baslik' => 'Sabah altıda<br><em>kapımız açık</em>',
      'metin' => 'Serbest ağırlık, makineler ve kardiyo alanı. İlk gün antrenörümüz size salonu ve programınızı anlatır.',
      'dugmeler' => [['Bir gün ücretsiz deneyin', '#iletisim'], ['Üyelik ücretleri', '#uyelik']],
      'bilgi' => [['Hafta içi', '06:00–23:00'], ['Otopark', 'Ücretsiz'], ['Deneme', '1 gün ücretsiz']]],
    ['tip' => 'kartlar', 'id' => 'salon', 'baslik' => 'Salonumuz', 'ogeler' => [
      ['gorsel' => 'spor-1', 'ad' => 'Serbest ağırlık', 'metin' => 'Platformlar, dambıl seti ve barlar.'],
      ['gorsel' => 'spor-k2', 'ad' => 'Kardiyo', 'metin' => 'Koşu bandı, bisiklet ve kürek.'],
      ['gorsel' => 'spor-k3', 'ad' => 'Fonksiyonel alan', 'metin' => 'Kettlebell, halat ve çekiş alanı.']]],
    ['tip' => 'menu', 'id' => 'uyelik', 'tema' => 'acik', 'baslik' => 'Üyelik', 'kategoriler' => [
      ['Üyelik', [['Aylık', '1.500 TL', ''], ['3 aylık', '3.900 TL', ''], ['Yıllık', '12.000 TL', 'İki ay dondurma hakkı'], ['Öğrenci aylık', '1.100 TL', 'Öğrenci belgesiyle']]],
      ['Antrenör', [['Kişisel antrenman', '900 TL', 'Tek seans'], ['10 seans paketi', '7.500 TL', ''], ['Program hazırlama', 'Ücretsiz', 'Üyelere']]]]],
    ['tip' => 'iletisim', 'id' => 'iletisim', 'baslik' => 'Bir gün ücretsiz deneyin', 'ozet' => 'WhatsApp’tan adınızı yazın, deneme gününüzü ayarlayalım.',
      'satirlar' => [['konum', 'Adres', 'Kepez / Antalya'], ['saat', 'Açık saatler', 'Hafta içi 06:00–23:00, hafta sonu 08:00–21:00'], ['whatsapp', 'WhatsApp', 'Deneme ve üyelik']],
      'harita' => 'Kepez, Antalya'],
  ]]],
];
