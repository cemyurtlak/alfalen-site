<?php
// Dinamik web sitesi (30.000 TL) · Spor salonu örneği: grup dersi rezervasyonu, PT seans takibi, panel, asistan
$u = fn(string $p = '') => '/ornek/kuvvet-spor' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
$hak = '<div class="seans gor" data-seans><div class="seans-ic"><h2>Kaç seansınız kaldı?</h2><p>Kişisel antrenman paketi aldığınız telefon numarasını yazın; kalan seanslarınızı ve sıradaki antrenmanınızı görün.</p><form data-seans-form><input type="tel" inputmode="tel" placeholder="05xx xxx xx xx" aria-label="Telefon numarası" required><button class="dg" type="submit">Göster</button></form><div class="seans-sonuc" data-seans-sonuc hidden></div></div></div>';
return [
  'paket' => 'dinamik', 'sektor' => 'spor',
  'ad' => 'Kuvvet Spor Kulübü', 'slogan' => 'Muratpaşa',
  'aciklama' => 'Muratpaşa’da spor kulübü: grup dersi rezervasyonu, kişisel antrenman seans takibi, yapay zekâ asistanı.',
  'renk' => '#0b1f3a', 'fontlar' => ['Jost'], 'on_yukle' => ['jost-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi">KUVVET<small>spor kulübü</small></span>',
  'menu' => [['Ana sayfa', ''], ['Grup dersleri', 'dersler'], ['Üyelik', 'uyelik'], ['Seanslarım', 'seanslarim'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Derse yer ayırın', 'dersler'],
  'alt_yazi' => 'Ders rezervasyonu, seans takibi ve 7/24 asistan.',
  'alt_bilgi' => [['Adres', 'Muratpaşa / Antalya'], ['Hafta içi', '06:00–23:30'], ['Hafta sonu', '08:00–22:00']],
  'asistan' => ['Merhaba, Kuvvet Spor Kulübü’nün asistanıyım. Üyelik, grup dersleri, kişisel antrenman ya da çalışma saatleri hakkında sorun.', ['Üyelik ücretleri?', 'Yeni başlıyorum, ne önerirsin?', 'Yarın HIIT var mı?', 'Deneme günü istiyorum']],
  'veri' => [
    'dersler' => d_program([
      [1, '07:00', 'HIIT', 'Grup antrenörü', 45, 20, 12], [1, '12:30', 'Core', 'Grup antrenörü', 30, 16, 8], [1, '19:00', 'Kuvvet temeli', 'Kuvvet antrenörü', 60, 12, 12], [1, '20:15', 'Spinning', 'Spinning eğitmeni', 45, 18, 11],
      [2, '07:00', 'Mobilite', 'Grup antrenörü', 45, 16, 5], [2, '19:00', 'Boks kondisyon', 'Boks antrenörü', 60, 14, 13], [2, '20:15', 'HIIT', 'Grup antrenörü', 45, 20, 16],
      [3, '07:00', 'HIIT', 'Grup antrenörü', 45, 20, 10], [3, '12:30', 'Core', 'Grup antrenörü', 30, 16, 6], [3, '19:00', 'Kuvvet temeli', 'Kuvvet antrenörü', 60, 12, 9],
      [4, '07:00', 'Mobilite', 'Grup antrenörü', 45, 16, 4], [4, '19:00', 'Boks kondisyon', 'Boks antrenörü', 60, 14, 10], [4, '20:15', 'Spinning', 'Spinning eğitmeni', 45, 18, 18],
      [5, '07:00', 'HIIT', 'Grup antrenörü', 45, 20, 9], [5, '19:00', 'Kuvvet temeli', 'Kuvvet antrenörü', 60, 12, 7],
      [6, '10:00', 'Fonksiyonel antrenman', 'Grup antrenörü', 60, 18, 15], [6, '12:00', 'Spinning', 'Spinning eğitmeni', 45, 18, 9],
      [7, '10:30', 'Esneme ve nefes', 'Grup antrenörü', 45, 20, 8]]),
    'seansOrnek' => ['ad' => 'Mert', 'hitap' => 'Bey', 'paket' => '12 seanslık kişisel antrenman paketi', 'toplam' => 12, 'biten' => 7, 'sonrakiEt' => 'Sıradaki antrenmanınız', 'sonraki' => 'Perşembe 18:00'],
    'panelAd' => 'Kuvvet · Panel', 'panelMenu' => ['Grup dersleri', 'Üyeler', 'PT seansları', 'Asistan konuşmaları'],
    'asistanGorev' => 'Görevin: üyelik, ücret, grup dersi, kişisel antrenman ve çalışma saati sorularını kulübün bilgileriyle yanıtlamak; yeni başlayana uygun dersi önermek; derse yer ayırmak isteyene Grup dersleri sayfasını önermek; deneme günü isteyenden ad ve telefon alıp talep oluşturmak. Dolu derse yer olduğunu söyleme; iptal edilen dersi belirt. Kalan PT seanslarını Seanslarım sayfasından görebileceğini söyle. Ücret listesinde olmayan fiyat uydurma. Sakatlık, hastalık, ilaç ya da takviye sorularında tavsiye verme, hekime ya da diyetisyene yönlendir.',
  ],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'spor-k3', 'alt' => 'Antrenman alanı', 'ust' => 'Muratpaşa · Antalya',
        'baslik' => 'Derse yerinizi<br><em>evden ayırın</em>',
        'metin' => 'Haftada 18 grup dersi. Programdan dersi seçin, kapıda sıra beklemeyin. Kişisel antrenman seanslarınızı da buradan izleyin.',
        'dugmeler' => [['Grup dersleri', $u('dersler')], ['Üyelik', $u('uyelik')]],
        'bilgi' => [['Grup dersi', 'Haftada 18'], ['Rezervasyon', 'Online'], ['Asistan', '7/24']]],
      ['tip' => 'dersler', 'baslik' => 'Bu haftanın dersleri', 'ozet' => 'Bir derse dokunun, yeriniz ayrılsın. Tekrar dokunursanız iptal olur.'],
      ['tip' => 'kartlar', 'tema' => 'acik', 'baslik' => 'Kulüpte neler var', 'ogeler' => [
        ['gorsel' => 'spor-1', 'ad' => 'Kuvvet alanı', 'metin' => '6 platform, serbest ağırlık, makineler.'],
        ['gorsel' => 'spor-2', 'ad' => 'Grup dersleri', 'metin' => 'HIIT, spinning, boks, mobilite.'],
        ['gorsel' => 'spor-k2', 'ad' => 'Kardiyo', 'metin' => 'Koşu bandı, bisiklet, kürek, merdiven.']]],
      ['tip' => 'html', 'html' => $hak],
      ['tip' => 'cta', 'baslik' => 'Dersler bir panelden yönetiliyor', 'metin' => 'Kulüp kontenjanı değiştirir ya da bir dersi iptal eder; program, rezervasyon ve asistan hemen güncellenir. Kendiniz deneyin.', 'dugme' => ['Yönetim panelini açın', $u('panel')], 'dugme2' => ['Grup dersleri', $u('dersler')], 'gorsel' => 'spor-k1'],
    ]],
    'dersler' => ['title' => 'Grup dersleri', 'bolumler' => [
      $sb('Grup dersleri ve rezervasyon', 'Bütün üyeliklere dahil. Dersi seçin, yeriniz ayrılsın.'),
      ['tip' => 'dersler', 'tema' => 'acik'],
    ]],
    'uyelik' => ['title' => 'Üyelik', 'bolumler' => [
      $sb('Üyelik', 'Bütün üyeliklere grup dersleri dahil.', 'spor-k2'),
      ['tip' => 'menu', 'tema' => 'acik', 'kategoriler' => [
        ['Üyelik', [['Aylık', '2.100 TL', ''], ['3 aylık', '5.700 TL', ''], ['Yıllık', '18.000 TL', 'İki ay dondurma'], ['Sabah üyeliği', '1.500 TL / ay', '06:00–14:00 arası']]],
        ['Kişisel antrenman', [['Tek seans', '1.200 TL', ''], ['12 seans', '12.600 TL', 'Seans takibi sitede'], ['Deneme günü', 'Ücretsiz', 'İlk gelişte']]]]],
    ]],
    'seanslarim' => ['title' => 'Seanslarım', 'bolumler' => [
      $sb('Seanslarım', 'Kişisel antrenman paketinizde kalan seansları görün.'),
      ['tip' => 'html', 'html' => $hak],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Kulübe uğrayın ya da formdan yazın.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Muratpaşa / Antalya'], ['saat', 'Açık saatler', 'Hafta içi 06:00–23:30, hafta sonu 08:00–22:00'], ['whatsapp', 'WhatsApp', 'Üyelik ve deneme günü']],
        'form' => ['baslik' => 'Bize yazın', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['metin', 'mesaj', 'Mesajınız', true]]],
        'harita' => 'Muratpaşa, Antalya'],
    ]],
    'panel' => ['title' => 'Yönetim paneli', 'bolumler' => [
      $sb('Yönetim paneli', 'Kulübün gördüğü ekran. Bir dersin kontenjanını değiştirin ya da dersi iptal edin; sonra grup derslerine bakın.'),
      ['tip' => 'panel', 'tema' => 'acik', 'not' => 'Gerçek sitede panel şifreyle korunur; rezervasyonlar, üyelikler ve PT seansları buradan izlenir.'],
    ]],
  ],
];
