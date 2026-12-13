<?php
// Dinamik web sitesi (30.000 TL) · Dans okulu örneği: online ders rezervasyonu, ders hakkı takibi, panel, asistan
$u = fn(string $p = '') => '/ornek/adim-dans' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
$hak = '<div class="seans gor" data-seans><div class="seans-ic"><h2>Kaç ders hakkınız kaldı?</h2><p>Kayıtlı telefon numaranızı yazın; paketinizde kalan dersleri ve sıradaki rezervasyonunuzu görün.</p><form data-seans-form><input type="tel" inputmode="tel" placeholder="05xx xxx xx xx" aria-label="Telefon numarası" required><button class="dg" type="submit">Göster</button></form><div class="seans-sonuc" data-seans-sonuc hidden></div></div></div>';
return [
  'paket' => 'dinamik', 'sektor' => 'dans',
  'ad' => 'Adım Dans Okulu', 'slogan' => 'Lara',
  'aciklama' => 'Lara’da dans okulu: online ders rezervasyonu, ders hakkı takibi, yapay zekâ asistanı.',
  'renk' => '#17141f', 'fontlar' => ['Outfit'], 'on_yukle' => ['outfit-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi">adım<small>dans okulu</small></span>',
  'menu' => [['Ana sayfa', ''], ['Ders programı', 'program'], ['Ücretler', 'ucretler'], ['Ders hakkım', 'hakkim'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Derse yer ayırın', 'program'],
  'alt_yazi' => 'Online rezervasyon, ders hakkı takibi ve 7/24 asistan.',
  'alt_bilgi' => [['Adres', 'Lara / Antalya'], ['Hafta içi', '16:00–22:30'], ['Hafta sonu', '10:00–19:00']],
  'asistan' => ['Merhaba, Adım Dans Okulu’nun asistanıyım. Dersler, saatler, ücretler ya da deneme dersi hakkında sorun; size uygun grubu bulayım.', ['Yeni başlayanlar için hangi ders?', 'Çocuğum 7 yaşında', 'Salsa ne zaman?', 'Deneme dersi istiyorum']],
  'veri' => [
    'dersler' => d_program([
      [1, '18:00', 'Salsa başlangıç', 'Salsa eğitmeni', 60, 16, 11], [1, '19:15', 'Bachata başlangıç', 'Salsa eğitmeni', 60, 16, 16], [1, '20:30', 'Tango', 'Tango eğitmeni', 75, 14, 9],
      [2, '17:00', 'Çocuk dans (6–10 yaş)', 'Çocuk eğitmeni', 50, 12, 7], [2, '19:00', 'Hip hop', 'Hip hop eğitmeni', 60, 18, 12], [2, '20:15', 'Heels', 'Modern dans eğitmeni', 60, 14, 13],
      [3, '18:00', 'Salsa orta', 'Salsa eğitmeni', 60, 16, 10], [3, '19:15', 'Bachata orta', 'Salsa eğitmeni', 60, 16, 8], [3, '20:30', 'Tango', 'Tango eğitmeni', 75, 14, 6],
      [4, '17:00', 'Çocuk dans (6–10 yaş)', 'Çocuk eğitmeni', 50, 12, 10], [4, '19:00', 'Modern dans', 'Modern dans eğitmeni', 75, 14, 7],
      [5, '19:00', 'Salsa başlangıç', 'Salsa eğitmeni', 60, 16, 9], [5, '20:30', 'Sosyal dans gecesi', 'Bütün eğitmenler', 120, 40, 22],
      [6, '11:00', 'Çocuk dans (6–10 yaş)', 'Çocuk eğitmeni', 50, 12, 12], [6, '13:00', 'Hip hop (gençler)', 'Hip hop eğitmeni', 60, 18, 11], [6, '15:00', 'Düğün dansı atölyesi', 'Tango eğitmeni', 90, 8, 5],
      [7, '12:00', 'Bachata pratik', 'Salsa eğitmeni', 90, 30, 14]]),
    'seansOrnek' => ['ad' => 'Deniz', 'hitap' => '', 'paket' => '8 derslik aylık paket', 'toplam' => 8, 'biten' => 5, 'birim' => 'ders hakkınız', 'sonrakiEt' => 'Sıradaki rezervasyonunuz', 'sonraki' => 'Çarşamba 18:00 Salsa orta'],
    'panelAd' => 'Adım · Panel', 'panelMenu' => ['Ders programı', 'Üyeler', 'Paketler', 'Asistan konuşmaları'],
    'asistanGorev' => 'Görevin: ders, seviye, saat, ücret, deneme dersi ve rezervasyon sorularını okulun bilgileriyle yanıtlamak; yeni başlayana başlangıç grubunu, çocuğa yaşına uygun dersi önermek; derse yer ayırmak isteyene Ders programı sayfasını önermek ya da ders, ad ve telefonu alıp talep oluşturmak. Dolu derse yer olduğunu söyleme; iptal edilen dersi belirt. Kalan ders hakkını Ders hakkım sayfasından görebileceğini söyle. Ücret listesinde olmayan fiyat uydurma. Sakatlık ya da sağlık sorusunda hekime danışmasını öner.',
  ],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'dans-k2', 'alt' => 'Dans salonu', 'ust' => 'Lara · Antalya',
        'baslik' => 'Derse yerinizi<br><em>iki dokunuşla</em> ayırın',
        'metin' => 'Haftalık programdan dersi seçin, yeriniz ayrılsın. Paketinizde kaç ders kaldığını da buradan görün.',
        'dugmeler' => [['Ders programı', $u('program')], ['Ücretler', $u('ucretler')]],
        'bilgi' => [['Online rezervasyon', 'Kontenjanlı'], ['Ders hakkı', 'Telefon numaranızla'], ['Asistan', '7/24']]],
      ['tip' => 'dersler', 'baslik' => 'Bu haftanın dersleri', 'ozet' => 'Bir derse dokunun, yeriniz ayrılsın. Tekrar dokunursanız iptal olur.'],
      ['tip' => 'kartlar', 'tema' => 'acik', 'baslik' => 'Neler öğretiyoruz', 'ogeler' => [
        ['gorsel' => 'dans-1', 'ad' => 'Salsa ve bachata', 'metin' => 'Başlangıçtan sosyal dans gecesine.'],
        ['gorsel' => 'dans-k1', 'ad' => 'Tango ve modern', 'metin' => 'Arjantin tangosu, modern dans, heels.'],
        ['gorsel' => 'dans-3', 'ad' => 'Çocuk ve genç', 'metin' => '6–10 yaş dans, gençler için hip hop.']]],
      ['tip' => 'html', 'html' => $hak],
      ['tip' => 'cta', 'baslik' => 'Ders programı bir panelden yönetiliyor', 'metin' => 'Okul kontenjanı değiştirir, bir dersi iptal eder; program, rezervasyon ve asistan hemen güncellenir. Kendiniz deneyin.', 'dugme' => ['Yönetim panelini açın', $u('panel')], 'dugme2' => ['Ders programı', $u('program')], 'gorsel' => 'dans-k3'],
    ]],
    'program' => ['title' => 'Ders programı', 'bolumler' => [
      $sb('Ders programı ve rezervasyon', 'Dersi seçin, yeriniz ayrılsın. Dolu derslerde bekleme listesi için asistana yazın.'),
      ['tip' => 'dersler', 'tema' => 'acik'],
    ]],
    'ucretler' => ['title' => 'Ücretler', 'bolumler' => [
      $sb('Ücretler', 'Paketler 30 gün geçerli; kalan dersleri sitede takip edin.', 'dans-1'),
      ['tip' => 'menu', 'tema' => 'acik', 'kategoriler' => [
        ['Paketler', [['4 ders', '1.400 TL', '30 gün geçerli'], ['8 ders', '2.500 TL', '30 gün geçerli'], ['Sınırsız', '3.300 TL', '30 gün, bütün yetişkin dersleri'], ['Çocuk aylık', '1.700 TL', 'Haftada 2 ders']]],
        ['Tek seferlik', [['Deneme dersi', 'Ücretsiz', 'İlk ders'], ['Tek ders', '450 TL', ''], ['Sosyal dans gecesi', '250 TL', 'Paketlilere ücretsiz'], ['Düğün dansı atölyesi', '3.900 TL', '4 hafta, çift']]]]],
    ]],
    'hakkim' => ['title' => 'Ders hakkım', 'bolumler' => [
      $sb('Ders hakkım', 'Paketinizde kalan dersleri ve sıradaki rezervasyonunuzu görün.'),
      ['tip' => 'html', 'html' => $hak],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Okula uğrayın ya da formdan yazın.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Lara / Antalya'], ['saat', 'Ders saatleri', 'Hafta içi 16:00–22:30, hafta sonu 10:00–19:00'], ['whatsapp', 'WhatsApp', 'Rezervasyon ve paketler']],
        'form' => ['baslik' => 'Bize yazın', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['metin', 'mesaj', 'Mesajınız', true]]],
        'harita' => 'Lara, Antalya'],
    ]],
    'panel' => ['title' => 'Yönetim paneli', 'bolumler' => [
      $sb('Yönetim paneli', 'Okulun gördüğü ekran. Bir dersin kontenjanını değiştirin ya da dersi iptal edin; sonra ders programına bakın.'),
      ['tip' => 'panel', 'tema' => 'acik', 'not' => 'Gerçek sitede panel şifreyle korunur; rezervasyonlar ve paketler buradan izlenir, üyeye SMS ya da WhatsApp ile bildirim gider.'],
    ]],
  ],
];
