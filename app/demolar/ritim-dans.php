<?php
// Tanıtım sayfası (10.000 TL) · Dans okulu örneği: tek sayfa
return [
  'paket' => 'tanitim', 'sektor' => 'dans',
  'ad' => 'Ritim Dans Okulu', 'slogan' => 'Muratpaşa',
  'aciklama' => 'Muratpaşa’da salsa, bachata, tango ve çocuklar için dans dersleri.',
  'renk' => '#7a1f3d', 'fontlar' => ['Instrument Serif', 'Figtree'], 'on_yukle' => ['instrument-serif-latin-400-normal.woff2'],
  'logo' => '<span class="logo-yazi">Ritim<small>dans okulu</small></span>',
  'menu' => [['Dersler', 'dersler'], ['Ücretler', 'ucretler'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Deneme dersi', 'iletisim'],
  'alt_yazi' => 'Muratpaşa’da eşli dans ve çocuk dersleri.',
  'alt_bilgi' => [['Adres', 'Muratpaşa / Antalya'], ['Hafta içi', '17:00–22:00'], ['Cumartesi', '11:00–18:00']],
  'sayfalar' => ['' => ['bolumler' => [
    ['tip' => 'kahraman', 'gorsel' => 'dans-k1', 'alt' => 'Dans salonu', 'ust' => 'Muratpaşa · Antalya',
      'baslik' => 'Hiç dans etmediyseniz<br><em>tam zamanı</em>',
      'metin' => 'Başlangıç gruplarında eşiniz olmasa da gelebilirsiniz. İlk deneme dersi ücretsiz.',
      'dugmeler' => [['Deneme dersine gelin', '#iletisim'], ['Dersler', '#dersler']],
      'bilgi' => [['Başlangıç grubu', 'Her ay yeni'], ['Deneme dersi', 'Ücretsiz'], ['Yaş', '6 yaştan itibaren']]],
    ['tip' => 'kartlar', 'id' => 'dersler', 'baslik' => 'Dersler', 'ogeler' => [
      ['gorsel' => 'dans-1', 'ad' => 'Salsa ve bachata', 'metin' => 'Başlangıç ve orta seviye eşli dans grupları.'],
      ['gorsel' => 'dans-k2', 'ad' => 'Arjantin tangosu', 'metin' => 'Temel adımlardan milonga gecelerine.'],
      ['gorsel' => 'dans-2', 'ad' => 'Çocuk dans', 'metin' => '6–12 yaş için bale temelli ritim ve hareket.']]],
    ['tip' => 'menu', 'id' => 'ucretler', 'tema' => 'acik', 'baslik' => 'Ücretler', 'kategoriler' => [
      ['Aylık üyelik', [['Haftada 1 ders', '1.400 TL', 'Ayda 4 ders'], ['Haftada 2 ders', '2.400 TL', 'Ayda 8 ders'], ['Çocuk grubu', '1.600 TL', 'Haftada 2 ders']]],
      ['Tek seferlik', [['Deneme dersi', 'Ücretsiz', 'İlk ders'], ['Özel ders', '1.200 TL', '60 dakika, çift ya da tek'], ['Düğün dansı', '4.800 TL', '5 özel ders']]]]],
    ['tip' => 'iletisim', 'id' => 'iletisim', 'baslik' => 'Deneme dersine gelin', 'ozet' => 'Hangi derse katılmak istediğinizi WhatsApp’tan yazın, size uygun grubu söyleyelim.',
      'satirlar' => [['konum', 'Adres', 'Muratpaşa / Antalya'], ['saat', 'Ders saatleri', 'Hafta içi 17:00–22:00, Cumartesi 11:00–18:00'], ['whatsapp', 'WhatsApp', 'Deneme dersi ve grup bilgisi']],
      'harita' => 'Muratpaşa, Antalya'],
  ]]],
];
