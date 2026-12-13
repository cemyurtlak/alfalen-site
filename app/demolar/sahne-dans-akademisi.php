<?php
// Kurumsal web sitesi (20.000 TL) · Dans okulu örneği: 6 sayfa
$u = fn(string $p = '') => '/ornek/sahne-dans-akademisi' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
return [
  'paket' => 'kurumsal', 'sektor' => 'dans',
  'ad' => 'Sahne Dans Akademisi', 'slogan' => 'Konyaaltı',
  'aciklama' => 'Konyaaltı’nda bale, modern dans, Latin ve çocuk dans eğitimi; yıl sonu gösterisi.',
  'renk' => '#2d1838', 'fontlar' => ['Fraunces', 'Inter Tight'], 'on_yukle' => ['fraunces-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi">Sahne<small>dans akademisi</small></span>',
  'menu' => [['Ana sayfa', ''], ['Branşlar', 'branslar'], ['Ders programı', 'program'], ['Ücretler', 'ucretler'], ['Hakkımızda', 'hakkimizda'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Deneme dersi', 'iletisim'],
  'alt_yazi' => 'Çocuklar ve yetişkinler için dans eğitimi.',
  'alt_bilgi' => [['Adres', 'Konyaaltı / Antalya'], ['Hafta içi', '15:00–22:00'], ['Hafta sonu', '10:00–18:00']],
  'veri' => ['dersler' => d_program([
    [1, '17:00', 'Çocuk bale (6–9 yaş)', 'Bale eğitmeni', 60, 12, 9], [1, '19:30', 'Modern dans', 'Modern dans eğitmeni', 75, 14, 8],
    [2, '18:00', 'Salsa başlangıç', 'Latin eğitmeni', 60, 16, 12], [2, '20:00', 'Bachata', 'Latin eğitmeni', 60, 16, 14],
    [3, '17:00', 'Çocuk bale (6–9 yaş)', 'Bale eğitmeni', 60, 12, 9], [3, '19:30', 'Yetişkin bale', 'Bale eğitmeni', 75, 12, 6],
    [4, '18:00', 'Salsa orta', 'Latin eğitmeni', 60, 16, 10], [4, '20:00', 'Hip hop (13+)', 'Hip hop eğitmeni', 60, 18, 15],
    [5, '19:00', 'Modern dans', 'Modern dans eğitmeni', 75, 14, 11],
    [6, '11:00', 'Minikler dans (4–6 yaş)', 'Bale eğitmeni', 45, 10, 8], [6, '13:00', 'Hip hop (9–12 yaş)', 'Hip hop eğitmeni', 60, 18, 13],
    [7, '12:00', 'Latin pratik gecesi', 'Latin eğitmeni', 90, 30, 18]])],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'dans-k3', 'alt' => 'Bale salonu', 'ust' => 'Konyaaltı · Antalya',
        'baslik' => 'Her yaşta<br><em>sahneye çıkmak</em>',
        'metin' => '4 yaşından yetişkinlere bale, modern dans, Latin ve hip hop. Her yıl sonunda öğrencilerimiz sahnede.',
        'dugmeler' => [['Ders programı', $u('program')], ['Deneme dersi', $u('iletisim')]],
        'bilgi' => [['Branş', 'Bale, modern, Latin, hip hop'], ['Yaş', '4 yaştan itibaren'], ['Gösteri', 'Her yıl haziran']]],
      ['tip' => 'kartlar', 'baslik' => 'Branşlar', 'ogeler' => [
        ['gorsel' => 'dans-2', 'ad' => 'Çocuk bale', 'metin' => 'Duruş, esneklik ve müzikle tanışma.', 'link' => ['Ayrıntılar', $u('branslar')]],
        ['gorsel' => 'dans-1', 'ad' => 'Latin', 'metin' => 'Salsa ve bachata; eşli ya da tek.', 'link' => ['Ayrıntılar', $u('branslar')]],
        ['gorsel' => 'dans-k2', 'ad' => 'Modern dans', 'metin' => 'Doğaçlama ve koreografi çalışması.', 'link' => ['Ayrıntılar', $u('branslar')]]]],
      ['tip' => 'metin-gorsel', 'tema' => 'acik', 'ust' => 'Yıl sonu gösterisi', 'h' => 'Bütün yıl bir sahne için', 'metin' => "Her haziran öğrencilerimiz bir tiyatro salonunda gösteri yapar. Çocuklar için kostüm ve prova takvimini velilere önceden bildiririz.", 'gorsel' => 'dans-k2'],
      ['tip' => 'cta', 'baslik' => 'İlk ders ücretsiz', 'metin' => 'Hangi branşın size ya da çocuğunuza uygun olduğunu deneme dersinde birlikte görelim.', 'dugme' => ['Deneme dersi isteyin', $u('iletisim')], 'gorsel' => 'dans-k1'],
    ]],
    'branslar' => ['title' => 'Branşlar', 'bolumler' => [
      $sb('Branşlar', 'Seviyeye göre gruplar; her dönem başında seviye görüşmesi.', 'dans-k1'),
      ['tip' => 'liste', 'ogeler' => [['Minikler dans (4–6 yaş)', 'Oyunla ritim, koordinasyon ve müzik.'], ['Çocuk bale (6–9 yaş)', 'Klasik bale temeli; duruş ve esneklik.'], ['Yetişkin bale', 'Hiç bale yapmamış yetişkinler için.'], ['Modern dans', 'Doğaçlama, zemin çalışması ve koreografi.'], ['Salsa ve bachata', 'Başlangıç ve orta seviye; pazar pratik gecesi.'], ['Hip hop', '9–12 yaş ve 13 yaş üstü iki grup.']]],
    ]],
    'program' => ['title' => 'Ders programı', 'bolumler' => [
      $sb('Haftalık ders programı', 'Grup derslerinin günü ve saati. Kayıt ve deneme dersi için bize yazın.'),
      ['tip' => 'dersler', 'tema' => 'acik', 'sade' => true],
    ]],
    'ucretler' => ['title' => 'Ücretler', 'bolumler' => [
      $sb('Ücretler', 'Aylık üyelik; kardeş ve aile indirimi.'),
      ['tip' => 'menu', 'tema' => 'acik', 'kategoriler' => [
        ['Çocuk', [['Haftada 2 ders', '1.900 TL / ay', 'Bale, minikler, hip hop'], ['Gösteri kostümü', '1.200 TL', 'Yılda bir kez'], ['Kardeş indirimi', '%15', 'İkinci çocuktan itibaren']]],
        ['Yetişkin', [['Haftada 1 ders', '1.500 TL / ay', ''], ['Haftada 2 ders', '2.600 TL / ay', ''], ['Sınırsız', '3.400 TL / ay', 'Bütün yetişkin dersleri'], ['Özel ders', '1.300 TL', '60 dakika']]]]],
    ]],
    'hakkimizda' => ['title' => 'Hakkımızda', 'bolumler' => [
      $sb('Hakkımızda', 'Konyaaltı’nda bir dans okulu.'),
      ['tip' => 'metin-gorsel', 'ust' => 'Biz', 'h' => 'Üç salon, küçük gruplar', 'metin' => "Ahşap zeminli üç salonumuzda grupları küçük tutuyoruz; her öğrenciyle eğitmen birebir ilgilenebilsin diye.\n\nÇocuk derslerinde veliler bekleme salonundan dersi izleyebilir.", 'gorsel' => 'dans-k1'],
      ['tip' => 'ozellikler', 'tema' => 'acik', 'ogeler' => [['kalkan', 'Esnek zemin', 'Sakatlığa karşı yaylı ahşap'], ['takvim', 'Telafi dersi', 'Kaçırılan ders telafi edilir'], ['yildiz', 'Yıl sonu gösterisi', 'Bütün gruplar sahnede']]],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Deneme dersi ya da kayıt için formdan yazın.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Konyaaltı / Antalya'], ['saat', 'Ders saatleri', 'Hafta içi 15:00–22:00, hafta sonu 10:00–18:00'], ['whatsapp', 'WhatsApp', 'Kayıt ve deneme dersi']],
        'form' => ['baslik' => 'Deneme dersi isteyin', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['secim', 'brans', 'Branş', false, ['Minikler dans', 'Çocuk bale', 'Yetişkin bale', 'Modern dans', 'Salsa ve bachata', 'Hip hop'], 'tam'], ['metin', 'mesaj', 'Not (çocuk için yaşını yazın)', false]]],
        'harita' => 'Konyaaltı, Antalya'],
    ]],
  ],
];
