<?php
// Kurumsal web sitesi (20.000 TL) · Okul örneği: 6 sayfa
$u = fn(string $p = '') => '/ornek/yelken-koleji' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
return [
  'paket' => 'kurumsal', 'sektor' => 'okul',
  'ad' => 'Yelken Koleji', 'slogan' => 'Lara',
  'aciklama' => 'Lara’da ilkokul ve ortaokul: yabancı dil, bilim ve sanat atölyeleri, spor kulüpleri, kayıt bilgileri.',
  'renk' => '#173b6c', 'fontlar' => ['Fraunces', 'Figtree'], 'on_yukle' => ['fraunces-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi">Yelken<small>koleji</small></span>',
  'menu' => [['Ana sayfa', ''], ['Kademeler', 'kademeler'], ['Kampüs', 'kampus'], ['Kulüpler', 'kulupler'], ['Kayıt', 'kayit'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Kayıt görüşmesi', 'kayit'],
  'alt_yazi' => 'Lara’da ilkokul ve ortaokul.',
  'alt_bilgi' => [['Adres', 'Lara / Antalya'], ['Okul saatleri', '08:30–16:00'], ['Kayıt ofisi', 'Hafta içi 09:00–17:00']],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'okul-k6', 'alt' => 'Okul kütüphanesi', 'ust' => 'Lara · Antalya',
        'baslik' => 'Merak eden,<br><em>soran, üreten</em>',
        'metin' => 'İlkokul ve ortaokulda yabancı dil, bilim ve sanat atölyeleri, spor kulüpleri. Okulu gezmek ve kayıt görüşmesi için randevu alın.',
        'dugmeler' => [['Kademeler', $u('kademeler')], ['Kayıt görüşmesi', $u('kayit')]],
        'bilgi' => [['Kademe', 'İlkokul, ortaokul'], ['Sınıf mevcudu', 'En fazla 20'], ['Servis', 'Antalya merkez']]],
      ['tip' => 'kartlar', 'baslik' => 'Okulumuzda', 'ogeler' => [
        ['gorsel' => 'okul-5', 'ad' => 'Bilim laboratuvarı', 'metin' => 'Her hafta deney dersi.', 'link' => ['Kampüs', $u('kampus')]],
        ['gorsel' => 'okul-7', 'ad' => 'Sanat atölyesi', 'metin' => 'Resim, seramik, drama.', 'link' => ['Kulüpler', $u('kulupler')]],
        ['gorsel' => 'okul-6', 'ad' => 'Spor salonu', 'metin' => 'Basketbol, voleybol, jimnastik.', 'link' => ['Kulüpler', $u('kulupler')]]]],
      ['tip' => 'metin-gorsel', 'tema' => 'acik', 'ust' => 'Kayıt', 'h' => 'Kayıt dönemi açık', 'metin' => "Okulu çocuğunuzla birlikte gezebilir, kayıt ofisimizle görüşebilirsiniz. Ücret ve burs bilgilerini görüşmede paylaşıyoruz.", 'dugme' => ['Kayıt görüşmesi', $u('kayit')], 'gorsel' => 'okul-k6'],
    ]],
    'kademeler' => ['title' => 'Kademeler', 'bolumler' => [
      $sb('Kademeler', 'İlkokul ve ortaokul.', 'okul-5'),
      ['tip' => 'liste', 'ogeler' => [['İlkokul (1–4. sınıf)', 'Okuma yazma, matematik ve İngilizce; günlük oyun ve sanat saati.'], ['Ortaokul (5–8. sınıf)', 'İkinci yabancı dil, bilim projeleri, LGS hazırlık programı.'], ['Yabancı dil', 'İngilizce her kademede; ortaokulda Almanca ya da İspanyolca.'], ['Etüt', 'Okul sonrası ödev ve tekrar saatleri.']]],
    ]],
    'kampus' => ['title' => 'Kampüs', 'bolumler' => [
      $sb('Kampüs', 'Lara’da tek binada ilkokul ve ortaokul.'),
      ['tip' => 'galeri', 'tema' => 'acik', 'gorseller' => [['okul-k6', 'Kütüphane'], ['okul-5', 'Bilim laboratuvarı'], ['okul-6', 'Spor salonu'], ['okul-7', 'Sanat atölyesi']]],
    ]],
    'kulupler' => ['title' => 'Kulüpler', 'bolumler' => [
      $sb('Kulüpler', 'Okul sonrası kulüp saatleri.'),
      ['tip' => 'ozellikler', 'tema' => 'acik', 'ogeler' => [['yildiz', 'Robotik', 'Ortaokul'], ['tarama', 'Bilim', 'Proje yarışmaları'], ['kart', 'Satranç', 'Her kademe'], ['takvim', 'Drama', 'Yıl sonu gösterisi'], ['kalkan', 'Basketbol ve voleybol', 'Okul takımları'], ['konum', 'Doğa', 'Gezi ve gözlem']]],
    ]],
    'kayit' => ['title' => 'Kayıt', 'bolumler' => [
      $sb('Kayıt', 'Formu doldurun, kayıt ofisimiz sizi arasın.'),
      ['tip' => 'html', 'html' => d_form(['baslik' => 'Kayıt görüşmesi', 'dugme' => 'Gönderin', 'alanlar' => [
        ['text', 'veli', 'Veli adı soyadı', true], ['tel', 'tel', 'Telefon', true], ['secim', 'sinif', 'Kayıt olacağı sınıf', true, ['1. sınıf', '2. sınıf', '3. sınıf', '4. sınıf', '5. sınıf', '6. sınıf', '7. sınıf', '8. sınıf']], ['secim', 'gezi', 'Okulu gezmek ister misiniz?', false, ['Evet', 'Hayır']], ['metin', 'mesaj', 'Not', false]]])],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Okula uğrayın ya da kayıt ofisimizi arayın.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Lara / Antalya'], ['saat', 'Kayıt ofisi', 'Hafta içi 09:00–17:00'], ['whatsapp', 'WhatsApp', 'Kayıt ve servis']],
        'harita' => 'Lara, Antalya'],
    ]],
  ],
];
