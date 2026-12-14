<?php
// Kurumsal web sitesi (20.000 TL) · Spor salonu örneği: 6 sayfa
$u = fn(string $p = '') => '/ornek/form-atolyesi-spor' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
return [
  'paket' => 'kurumsal', 'sektor' => 'spor',
  'ad' => 'Form Atölyesi Spor Kulübü', 'slogan' => 'Konyaaltı',
  'aciklama' => 'Konyaaltı’nda fitness, grup dersleri ve kişisel antrenman; üyelik paketleri.',
  'renk' => '#0d3b4f', 'fontlar' => ['Bricolage Grotesque'], 'on_yukle' => ['bricolage-grotesque-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi">form atölyesi<small>spor kulübü</small></span>',
  'menu' => [['Ana sayfa', ''], ['Programlar', 'programlar'], ['Grup dersleri', 'grup-dersleri'], ['Üyelik', 'uyelik'], ['Tesis', 'tesis'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Ücretsiz deneme', 'iletisim'],
  'alt_yazi' => 'Fitness, grup dersleri ve kişisel antrenman.',
  'alt_bilgi' => [['Adres', 'Konyaaltı / Antalya'], ['Hafta içi', '06:30–23:00'], ['Hafta sonu', '08:00–21:00']],
  'veri' => ['dersler' => d_program([
    [1, '07:00', 'Mobilite', 'Grup antrenörü', 45, 16, 7], [1, '19:00', 'HIIT', 'Grup antrenörü', 45, 20, 14],
    [2, '12:30', 'Core', 'Grup antrenörü', 30, 16, 9], [2, '19:30', 'Spinning', 'Spinning eğitmeni', 45, 18, 18],
    [3, '07:00', 'Mobilite', 'Grup antrenörü', 45, 16, 6], [3, '19:00', 'Kuvvet temeli', 'Grup antrenörü', 60, 12, 10],
    [4, '12:30', 'Core', 'Grup antrenörü', 30, 16, 11], [4, '19:30', 'Spinning', 'Spinning eğitmeni', 45, 18, 15],
    [5, '19:00', 'HIIT', 'Grup antrenörü', 45, 20, 12],
    [6, '10:00', 'Fonksiyonel antrenman', 'Grup antrenörü', 60, 16, 13], [7, '10:30', 'Esneme ve nefes', 'Grup antrenörü', 45, 20, 9]])],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'spor-k2', 'alt' => 'Spor salonu', 'ust' => 'Konyaaltı · Antalya',
        'baslik' => 'Antrenmanı<br><em>planla gelin</em>',
        'metin' => 'Her yeni üyeye ölçüm ve kişisel program. Haftada 11 grup dersi, kişisel antrenörler ve geniş serbest ağırlık alanı.',
        'dugmeler' => [['Üyelik', $u('uyelik')], ['Ücretsiz deneme', $u('iletisim')]],
        'bilgi' => [['Grup dersi', 'Haftada 11'], ['Kişisel program', 'Her üyeye'], ['Otopark', 'Kapalı']]],
      ['tip' => 'kartlar', 'baslik' => 'Neler var', 'ogeler' => [
        ['gorsel' => 'spor-1', 'ad' => 'Fitness', 'metin' => 'Serbest ağırlık, makineler, kardiyo.', 'link' => ['Programlar', $u('programlar')]],
        ['gorsel' => 'spor-2', 'ad' => 'Grup dersleri', 'metin' => 'HIIT, spinning, core, mobilite.', 'link' => ['Ders saatleri', $u('grup-dersleri')]],
        ['gorsel' => 'spor-k3', 'ad' => 'Kişisel antrenman', 'metin' => 'Hedefinize göre birebir çalışma.', 'link' => ['Programlar', $u('programlar')]]]],
      ['tip' => 'metin-gorsel', 'tema' => 'acik', 'ust' => 'İlk gün', 'h' => 'Ölçüm ve kişisel program', 'metin' => "İlk gün antrenörünüzle hedefinizi konuşur, ölçüm yapar ve size haftalık bir program hazırlarız. Her ay programınızı birlikte güncelleriz.", 'dugme' => ['Ücretsiz deneme', $u('iletisim')], 'gorsel' => 'spor-k3'],
    ]],
    'programlar' => ['title' => 'Programlar', 'bolumler' => [
      $sb('Programlar', 'Hedefinize göre başlayın.', 'spor-k2'),
      ['tip' => 'liste', 'ogeler' => [['Yeni başlayanlar', 'İlk dört hafta makinelerde temel hareketler ve doğru teknik.'], ['Kuvvet', 'Temel kaldırışlarla haftada 3 gün kuvvet programı.'], ['Kilo yönetimi', 'Kardiyo ve ağırlık birlikte; beslenme için diyetisyene yönlendirme.'], ['Kişisel antrenman', 'Birebir seanslar; 10 ve 20 seanslık paketler.'], ['Kadınlara özel saat', 'Salı ve perşembe 10:00–13:00.']]],
    ]],
    'grup-dersleri' => ['title' => 'Grup dersleri', 'bolumler' => [
      $sb('Grup dersleri', 'Bütün üyelere dahil. Kontenjan dolunca kapıda sıra numarası verilir.'),
      ['tip' => 'dersler', 'tema' => 'acik', 'sade' => true],
    ]],
    'uyelik' => ['title' => 'Üyelik', 'bolumler' => [
      $sb('Üyelik', 'Bütün üyeliklere grup dersleri ve kişisel program dahil.'),
      ['tip' => 'menu', 'tema' => 'acik', 'kategoriler' => [
        ['Üyelik', [['Aylık', '1.900 TL', ''], ['6 aylık', '9.000 TL', 'Bir ay dondurma'], ['Yıllık', '15.000 TL', 'İki ay dondurma'], ['Öğrenci aylık', '1.400 TL', 'Öğrenci belgesiyle']]],
        ['Kişisel antrenman', [['Tek seans', '1.100 TL', ''], ['10 seans', '9.500 TL', ''], ['20 seans', '17.000 TL', '']]]]],
    ]],
    'tesis' => ['title' => 'Tesis', 'bolumler' => [
      $sb('Tesis', 'İki kat, 1.200 m² antrenman alanı.', 'spor-1'),
      ['tip' => 'ozellikler', 'ogeler' => [['konum', 'Kapalı otopark', 'Üyelere ücretsiz'], ['kalkan', 'Kilitli dolap', 'Şifreli'], ['saat', 'Sabah 06:30', 'Hafta içi her gün'], ['yildiz', 'Duş ve sauna', 'Kadın ve erkek ayrı'], ['takvim', 'Dondurma', '6 ve 12 aylıkta'], ['kart', 'Taksit', 'Kredi kartına 6 taksit']]],
      ['tip' => 'galeri', 'gorseller' => [['spor-1', 'Serbest ağırlık alanı'], ['spor-k2', 'Kardiyo alanı'], ['spor-k3', 'Fonksiyonel alan'], ['spor-2', 'Grup dersi salonu']]],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Ücretsiz deneme günü için formu doldurun.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Konyaaltı / Antalya'], ['saat', 'Açık saatler', 'Hafta içi 06:30–23:00, hafta sonu 08:00–21:00'], ['whatsapp', 'WhatsApp', 'Üyelik ve deneme']],
        'form' => ['baslik' => 'Ücretsiz deneme günü', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['secim', 'hedef', 'Hedefiniz', false, ['Yeni başlıyorum', 'Kuvvet', 'Kilo yönetimi', 'Grup dersleri', 'Kişisel antrenman'], 'tam'], ['metin', 'mesaj', 'Not', false]]],
        'harita' => 'Konyaaltı, Antalya'],
    ]],
  ],
];
