<?php
// Kurumsal web sitesi (20.000 TL) · Pilates merkezi örneği: 6 sayfa
$u = fn(string $p = '') => '/ornek/nefes-pilates-merkezi' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
return [
  'paket' => 'kurumsal', 'sektor' => 'pilates',
  'ad' => 'Nefes Pilates Merkezi', 'slogan' => 'Lara',
  'aciklama' => 'Lara’da reformer, mat ve hamilelik pilatesi; özel dersler ve küçük gruplar.',
  'renk' => '#5c4a3d', 'fontlar' => ['Cormorant Garamond', 'Figtree'], 'on_yukle' => ['cormorant-garamond-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi">Nefes<small>pilates merkezi</small></span>',
  'menu' => [['Ana sayfa', ''], ['Dersler', 'dersler'], ['Ders programı', 'program'], ['Ücretler', 'ucretler'], ['Hakkımızda', 'hakkimizda'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Deneme dersi', 'iletisim'],
  'alt_yazi' => 'Reformer, mat ve özel pilates dersleri.',
  'alt_bilgi' => [['Adres', 'Lara / Antalya'], ['Hafta içi', '07:00–21:30'], ['Hafta sonu', '09:00–16:00']],
  'veri' => ['dersler' => d_program([
    [1, '08:00', 'Reformer başlangıç', 'Pilates eğitmeni', 50, 6, 5], [1, '18:30', 'Reformer orta', 'Pilates eğitmeni', 50, 6, 6], [1, '19:30', 'Mat pilates', 'Pilates eğitmeni', 50, 10, 6],
    [2, '10:00', 'Hamilelik pilatesi', 'Pilates eğitmeni', 45, 6, 3], [2, '18:30', 'Reformer başlangıç', 'Pilates eğitmeni', 50, 6, 4],
    [3, '08:00', 'Reformer orta', 'Pilates eğitmeni', 50, 6, 5], [3, '19:30', 'Mat pilates', 'Pilates eğitmeni', 50, 10, 8],
    [4, '10:00', 'Hamilelik pilatesi', 'Pilates eğitmeni', 45, 6, 4], [4, '18:30', 'Reformer ileri', 'Pilates eğitmeni', 50, 6, 3],
    [5, '08:00', 'Reformer başlangıç', 'Pilates eğitmeni', 50, 6, 2], [5, '18:30', 'Esneme ve nefes', 'Pilates eğitmeni', 45, 10, 5],
    [6, '10:00', 'Reformer orta', 'Pilates eğitmeni', 50, 6, 6]])],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'pilates-k2', 'alt' => 'Mat pilates salonu', 'ust' => 'Lara · Antalya',
        'baslik' => 'Yavaş, doğru<br><em>ve düzenli</em>',
        'metin' => 'Reformer ve mat derslerinde en fazla altı kişi. Başlamadan önce eğitmeninizle kısa bir görüşme yapıp size uygun grubu seçeriz.',
        'dugmeler' => [['Ders programı', $u('program')], ['Deneme dersi', $u('iletisim')]],
        'bilgi' => [['Grup', 'En fazla 6 kişi'], ['Hamilelik pilatesi', 'Salı ve perşembe'], ['Özel ders', 'Her gün']]],
      ['tip' => 'kartlar', 'baslik' => 'Dersler', 'ogeler' => [
        ['gorsel' => 'pilates-1', 'ad' => 'Reformer', 'metin' => 'Başlangıç, orta ve ileri gruplar.', 'link' => ['Ayrıntılar', $u('dersler')]],
        ['gorsel' => 'pilates-2', 'ad' => 'Mat pilates', 'metin' => 'Yardımcı ekipmanla 10 kişilik gruplar.', 'link' => ['Ayrıntılar', $u('dersler')]],
        ['gorsel' => 'pilates-k3', 'ad' => 'Özel ders', 'metin' => 'Size göre hazırlanan birebir program.', 'link' => ['Ayrıntılar', $u('dersler')]]]],
      ['tip' => 'metin-gorsel', 'tema' => 'acik', 'ust' => 'Başlamadan önce', 'h' => 'Önce tanışıyoruz', 'metin' => "İlk dersten önce 15 dakikalık bir görüşmede hedefinizi ve hareket alışkanlıklarınızı konuşuruz. Bir sağlık durumunuz varsa doktorunuzun onayıyla başlamanızı isteriz.", 'dugme' => ['Deneme dersi isteyin', $u('iletisim')], 'gorsel' => 'pilates-k1'],
    ]],
    'dersler' => ['title' => 'Dersler', 'bolumler' => [
      $sb('Dersler', 'Seviyenize ve hedefinize göre.', 'pilates-k1'),
      ['tip' => 'liste', 'ogeler' => [['Reformer başlangıç', 'Temel ilkeler, nefes ve aletin kullanımı.'], ['Reformer orta ve ileri', 'Daha uzun seriler ve denge çalışmaları.'], ['Mat pilates', 'Vücut ağırlığı, top, çember ve bantla.'], ['Hamilelik pilatesi', 'Doktor onayıyla, hamileliğin ikinci üç ayından itibaren.'], ['Özel ders', 'Tek ya da iki kişiyle, size göre hazırlanan program.'], ['Esneme ve nefes', 'Haftanın sonunda yavaş bir ders.']]],
    ]],
    'program' => ['title' => 'Ders programı', 'bolumler' => [
      $sb('Haftalık ders programı', 'Grup derslerinin günü ve saati. Yer ayırmak için bize yazın.'),
      ['tip' => 'dersler', 'tema' => 'acik', 'sade' => true],
    ]],
    'ucretler' => ['title' => 'Ücretler', 'bolumler' => [
      $sb('Ücretler', 'Paketlerin geçerlilik süresi içinde dondurma hakkı vardır.'),
      ['tip' => 'menu', 'tema' => 'acik', 'kategoriler' => [
        ['Reformer', [['Deneme dersi', '600 TL', ''], ['8 ders', '4.800 TL', '6 hafta'], ['12 ders', '6.600 TL', '8 hafta'], ['16 ders', '8.300 TL', '10 hafta']]],
        ['Diğer', [['Mat 8 ders', '2.900 TL', '6 hafta'], ['Hamilelik 8 ders', '4.200 TL', ''], ['Özel ders', '1.600 TL', '50 dakika'], ['Özel 10 ders', '14.500 TL', '']]]]],
    ]],
    'hakkimizda' => ['title' => 'Hakkımızda', 'bolumler' => [
      $sb('Hakkımızda', 'Lara’da bir pilates merkezi.'),
      ['tip' => 'metin-gorsel', 'ust' => 'Biz', 'h' => 'Küçük gruplar, sakin bir yer', 'metin' => "Merkezimizde iki salon var: altı reformerli salon ve mat salonu. Grupları bilerek küçük tutuyoruz.\n\nEğitmenlerimiz sertifikalı pilates eğitmenleridir.", 'gorsel' => 'pilates-k3'],
      ['tip' => 'ozellikler', 'tema' => 'acik', 'ogeler' => [['kalkan', 'Küçük gruplar', 'En fazla 6 kişi'], ['takvim', 'Dondurma', 'Paket süresince'], ['yildiz', 'Duş ve soyunma', 'Havlu verilir']]],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Deneme dersi için formu doldurun.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Lara / Antalya'], ['saat', 'Ders saatleri', 'Hafta içi 07:00–21:30, hafta sonu 09:00–16:00'], ['whatsapp', 'WhatsApp', 'Deneme dersi ve paketler']],
        'form' => ['baslik' => 'Deneme dersi isteyin', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['secim', 'ders', 'Ders', false, ['Reformer', 'Mat pilates', 'Hamilelik pilatesi', 'Özel ders'], 'tam'], ['metin', 'mesaj', 'Not', false]]],
        'harita' => 'Lara, Antalya'],
    ]],
  ],
];
