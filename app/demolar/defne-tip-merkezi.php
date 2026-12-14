<?php
// Tanıtım sayfası (10.000 TL) · Sağlık örneği: tek sayfa tıp merkezi. Sağlıkta reklam kuralları gereği fiyat, "en iyi" ve başarı iddiası yok.
return [
  'paket' => 'tanitim', 'sektor' => 'hastane',
  'ad' => 'Defne Tıp Merkezi', 'slogan' => 'Kepez',
  'aciklama' => 'Kepez’de tıp merkezi: dahiliye, çocuk sağlığı, kadın doğum, kulak burun boğaz poliklinikleri ve laboratuvar.',
  'renk' => '#11545e', 'fontlar' => ['Figtree'], 'on_yukle' => ['figtree-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi">defne<small>tıp merkezi</small></span>',
  'menu' => [['Bölümler', 'bolumler'], ['Çalışma saatleri', 'saatler'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Randevu', 'iletisim'],
  'alt_yazi' => 'Kepez’de tıp merkezi.',
  'alt_bilgi' => [['Adres', 'Kepez / Antalya'], ['Hafta içi', '08:30–19:00'], ['Cumartesi', '09:00–14:00']],
  'sayfalar' => ['' => ['bolumler' => [
    ['tip' => 'kahraman', 'gorsel' => 'tip-k1', 'alt' => 'Karşılama alanı', 'ust' => 'Kepez · Antalya',
      'baslik' => 'Mahallenizdeki<br><em>tıp merkezi</em>',
      'metin' => 'Dahiliye, çocuk sağlığı, kadın doğum ve kulak burun boğaz poliklinikleri ile laboratuvar aynı binada. Randevu için arayın ya da WhatsApp’tan yazın.',
      'dugmeler' => [['Randevu alın', '#iletisim'], ['Bölümler', '#bolumler']],
      'bilgi' => [['Poliklinik', '4 bölüm'], ['Laboratuvar', 'Aynı gün sonuç*'], ['Otopark', 'Bina önünde']]],
    ['tip' => 'ozellikler', 'id' => 'bolumler', 'baslik' => 'Bölümler', 'ogeler' => [
      ['kalkan', 'Dahiliye', 'Genel muayene ve kontroller'], ['yildiz', 'Çocuk sağlığı', 'Aşı takibi ve muayene'], ['takvim', 'Kadın hastalıkları ve doğum', 'Muayene ve takip'],
      ['konum', 'Kulak burun boğaz', 'Muayene ve odyometri'], ['tarama', 'Laboratuvar', 'Kan ve idrar tahlilleri'], ['kart', 'Anlaşmalı kurumlar', 'SGK ve özel sigortalar']]],
    ['tip' => 'liste', 'id' => 'saatler', 'tema' => 'acik', 'baslik' => 'Çalışma saatleri', 'ogeler' => [['Hafta içi', '08:30–19:00'], ['Cumartesi', '09:00–14:00'], ['Pazar', 'Kapalı'], ['Not', '*Tahlillerin çoğu aynı gün çıkar; bazı testler birkaç gün sürebilir. Acil durumlarda 112’yi arayın.']]],
    ['tip' => 'iletisim', 'id' => 'iletisim', 'baslik' => 'Randevu alın', 'ozet' => 'Randevu için arayın ya da WhatsApp’tan bölümü ve uygun gününüzü yazın.',
      'satirlar' => [['konum', 'Adres', 'Kepez / Antalya'], ['saat', 'Çalışma saatleri', 'Hafta içi 08:30–19:00, Cumartesi 09:00–14:00'], ['whatsapp', 'WhatsApp', 'Randevu ve tahlil sonuçları']],
      'harita' => 'Kepez, Antalya'],
  ]]],
];
