<?php
// Tanıtım sayfası (10.000 TL) · Pilates merkezi örneği: tek sayfa
return [
  'paket' => 'tanitim', 'sektor' => 'pilates',
  'ad' => 'Denge Pilates', 'slogan' => 'Konyaaltı',
  'aciklama' => 'Konyaaltı’nda reformer ve mat pilates; küçük gruplar ve özel dersler.',
  'renk' => '#4f6b58', 'fontlar' => ['Newsreader', 'Manrope'], 'on_yukle' => ['newsreader-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi">denge<small>pilates</small></span>',
  'menu' => [['Dersler', 'dersler'], ['Ücretler', 'ucretler'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Deneme dersi', 'iletisim'],
  'alt_yazi' => 'Konyaaltı’nda reformer ve mat pilates.',
  'alt_bilgi' => [['Adres', 'Konyaaltı / Antalya'], ['Hafta içi', '07:30–21:00'], ['Cumartesi', '09:00–15:00']],
  'sayfalar' => ['' => ['bolumler' => [
    ['tip' => 'kahraman', 'gorsel' => 'pilates-k1', 'alt' => 'Reformer salonu', 'ust' => 'Konyaaltı · Antalya',
      'baslik' => 'Altı reformer,<br><em>altı kişilik gruplar</em>',
      'metin' => 'Her derste eğitmeniniz sizi görecek kadar yakında. İlk dersinizde duruşunuza ve hedefinize göre başlangıç seviyenizi belirleriz.',
      'dugmeler' => [['Deneme dersi', '#iletisim'], ['Ücretler', '#ucretler']],
      'bilgi' => [['Grup', 'En fazla 6 kişi'], ['Seviye', 'Başlangıçtan ileriye'], ['Deneme', 'İndirimli ilk ders']]],
    ['tip' => 'kartlar', 'id' => 'dersler', 'baslik' => 'Dersler', 'ogeler' => [
      ['gorsel' => 'pilates-1', 'ad' => 'Reformer grup', 'metin' => '6 kişilik gruplarda 50 dakika.'],
      ['gorsel' => 'pilates-2', 'ad' => 'Mat pilates', 'metin' => 'Top, çember ve bantla 10 kişilik gruplar.'],
      ['gorsel' => 'pilates-k3', 'ad' => 'Özel ders', 'metin' => 'Tek ya da iki kişiyle, size göre program.']]],
    ['tip' => 'menu', 'id' => 'ucretler', 'tema' => 'acik', 'baslik' => 'Ücretler', 'kategoriler' => [
      ['Reformer', [['Deneme dersi', '500 TL', 'İlk ders'], ['8 ders', '4.400 TL', '6 hafta geçerli'], ['12 ders', '6.000 TL', '8 hafta geçerli']]],
      ['Mat ve özel', [['Mat 8 ders', '2.600 TL', ''], ['Özel ders', '1.400 TL', '50 dakika'], ['İki kişilik özel', '1.900 TL', '50 dakika']]]]],
    ['tip' => 'iletisim', 'id' => 'iletisim', 'baslik' => 'Deneme dersine gelin', 'ozet' => 'WhatsApp’tan uygun gün ve saati yazın, size yer ayıralım.',
      'satirlar' => [['konum', 'Adres', 'Konyaaltı / Antalya'], ['saat', 'Ders saatleri', 'Hafta içi 07:30–21:00, Cumartesi 09:00–15:00'], ['whatsapp', 'WhatsApp', 'Deneme dersi ve paketler']],
      'harita' => 'Konyaaltı, Antalya'],
  ]]],
];
