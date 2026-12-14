<?php
// Dinamik web sitesi (30.000 TL) · Güzellik merkezi örneği: online randevu, seans takibi, kampanya, yapay zekâ asistanı, panel
$u = fn(string $p = '') => '/ornek/kamelya-guzellik' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
$hizmet = [['Cilt bakımı (60 dk)', 60], ['Derin temizlik bakımı (75 dk)', 75], ['Ağda · tüm bacak (30 dk)', 30], ['Ağda · tüm vücut (75 dk)', 75], ['Kaş tasarımı (30 dk)', 30], ['Kaş laminasyonu (45 dk)', 45], ['Kirpik lifting (60 dk)', 60], ['Kalıcı oje (60 dk)', 60], ['Protez tırnak (90 dk)', 90], ['Pedikür (45 dk)', 45], ['Gün makyajı (45 dk)', 45], ['Rahatlatıcı masaj (50 dk)', 50]];
$fiyat = [
  ['Cilt bakımı', [['Klasik cilt bakımı', '1.600 TL', '60 dk'], ['Derin temizlik bakımı', '2.000 TL', '75 dk'], ['4 seanslık bakım paketi', '6.400 TL', 'Seans takibi sitede']]],
  ['Ağda', [['Tüm vücut', '1.700 TL', 'Sir ağda'], ['Tüm bacak', '800 TL', ''], ['6 seanslık bacak paketi', '4.200 TL', 'Seans takibi sitede']]],
  ['Kaş, kirpik, tırnak', [['Kaş laminasyonu', '950 TL', ''], ['Kirpik lifting', '1.050 TL', 'Boyama dahil'], ['Kalıcı oje', '700 TL', ''], ['Protez tırnak', '1.450 TL', '']]],
  ['Makyaj ve masaj', [['Gün makyajı', '1.400 TL', ''], ['Gelin makyajı', '5.500 TL', 'Prova dahil'], ['Rahatlatıcı masaj', '1.700 TL', '50 dk']]],
];
$kampanya = '<div class="kampanya gor"><div><span class="kmp-etiket">Bu ayın kampanyası</span><h2>İlk cilt bakımınızda %20 indirim</h2><p>Online randevu alırken “İlk bakım” yazmanız yeterli. Kampanya ay sonunda bitiyor.</p><a class="dg" href="' . $u('randevu') . '">Randevu alın</a></div><div class="geri-sayim" data-geri-sayim aria-label="Kampanyanın bitmesine kalan süre"><div><b data-gs="g">--</b><small>gün</small></div><div><b data-gs="s">--</b><small>saat</small></div><div><b data-gs="d">--</b><small>dakika</small></div></div></div>';
$seans = '<div class="seans gor" data-seans><div class="seans-ic"><h2>Paketinizde kaç seans kaldı?</h2><p>Paket aldığınızda kayıtlı telefon numaranızı yazın; kalan seanslarınızı ve sıradaki randevunuzu görün.</p><form data-seans-form><input type="tel" inputmode="tel" placeholder="05xx xxx xx xx" aria-label="Telefon numarası" required><button class="dg" type="submit">Göster</button></form><div class="seans-sonuc" data-seans-sonuc hidden></div></div></div>';
return [
  'paket' => 'dinamik', 'sektor' => 'guzellik',
  'ad' => 'Kamelya Güzellik Merkezi', 'slogan' => 'Muratpaşa',
  'aciklama' => 'Muratpaşa’da güzellik merkezi: online randevu, seans paketi takibi, kampanyalar ve yapay zekâ asistanı.',
  'renk' => '#3b1f2b', 'fontlar' => ['Bodoni Moda', 'Jost'], 'on_yukle' => ['bodoni-moda-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi">KAMELYA<small>güzellik merkezi</small></span>',
  'menu' => [['Ana sayfa', ''], ['Hizmetler', 'hizmetler'], ['Fiyatlar', 'fiyatlar'], ['Online randevu', 'randevu'], ['Seans takibi', 'seans'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Online randevu', 'randevu'],
  'alt_yazi' => 'Online randevu, seans takibi ve 7/24 asistan.',
  'alt_bilgi' => [['Adres', 'Muratpaşa / Antalya'], ['Hafta içi', '10:00–20:00'], ['Cumartesi', '10:00–19:00']],
  'asistan' => ['Merhaba, Kamelya Güzellik Merkezi’nin asistanıyım. Hizmetler, fiyatlar, paketler ya da randevu hakkında yardımcı olabilirim.', ['Cilt bakımı fiyatı?', 'Cumartesi açık mısınız?', 'Kampanya var mı?', 'Randevu almak istiyorum']],
  'veri' => [
    'islemler' => $hizmet, 'randevuEtiket' => 'Hizmet', 'randevuYer' => 'merkezin randevu takvimine ve WhatsApp’ına',
    'calisma' => ['10:00', '20:00'], 'kapaliGunler' => [0],
    'panelMenu' => ['Randevu takvimi', 'Çalışma saatleri', 'Kampanyalar', 'Seans paketleri', 'Asistan konuşmaları'],
    'duyurular' => [
      ['tarih' => '1 Aralık 2026', 'baslik' => 'İlk cilt bakımınızda %20 indirim', 'metin' => 'Ay sonuna kadar online randevularda geçerli.'],
      ['tarih' => '15 Kasım 2026', 'baslik' => 'Gelin hazırlık paketi', 'metin' => 'Prova, bakım günü ve düğün sabahı makyajı tek pakette.'],
    ],
    'seansOrnek' => ['ad' => 'Ayşe', 'paket' => '6 seanslık bacak ağdası paketi', 'toplam' => 6, 'biten' => 4, 'sonraki' => 'Perşembe 14:30'],
    'panelAd' => 'Kamelya · Panel',
  ],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'kamelya-kahraman', 'alt' => 'Merkezin içi', 'ust' => 'Muratpaşa · Antalya',
        'baslik' => 'Randevunuz<br><em>iki dokunuş uzağınızda</em>',
        'metin' => 'Hizmeti, günü ve saati seçin; onay hemen gelsin. Paket aldıysanız kalan seanslarınızı da buradan görün.',
        'dugmeler' => [['Online randevu', $u('randevu')], ['Fiyatlar', $u('fiyatlar')]],
        'bilgi' => [['Online randevu', '7/24'], ['Seans takibi', 'Telefon numaranızla'], ['Asistan', 'Sorularınızı yanıtlar']]],
      ['tip' => 'html', 'html' => $kampanya],
      ['tip' => 'kartlar', 'baslik' => 'Hizmetlerimiz', 'ogeler' => [
        ['gorsel' => 'guzel-1', 'ad' => 'Cilt bakımı', 'metin' => 'Cilt analiziyle başlayan, size özel bakım.', 'fiyat' => '1.600 TL’den', 'link' => ['Randevu alın', $u('randevu')]],
        ['gorsel' => 'guzel-6', 'ad' => 'Kaş ve kirpik', 'metin' => 'Laminasyon, lifting ve kaş tasarımı.', 'fiyat' => '950 TL’den', 'link' => ['Randevu alın', $u('randevu')]],
        ['gorsel' => 'guzel-2', 'ad' => 'Tırnak bakımı', 'metin' => 'Kalıcı oje, protez tırnak, pedikür.', 'fiyat' => '700 TL’den', 'link' => ['Randevu alın', $u('randevu')]]]],
      ['tip' => 'html', 'html' => $seans],
      ['tip' => 'cta', 'baslik' => 'Kampanyalar ve saatler bir panelden yönetiliyor', 'metin' => 'Merkez çalışma saatini, kapalı günleri ve kampanyaları panelden değiştirir; online randevu ekranı ve asistan hemen güncellenir. Kendiniz deneyin.', 'dugme' => ['Yönetim panelini açın', $u('panel')], 'dugme2' => ['Online randevu', $u('randevu')], 'gorsel' => 'kamelya-kahraman'],
    ]],
    'hizmetler' => ['title' => 'Hizmetler', 'bolumler' => [
      $sb('Hizmetler', 'Her hizmet kapalı odada, randevuyla ve tek kullanımlık malzemeyle.', 'guzel-5'),
      ['tip' => 'liste', 'ogeler' => [
        ['Cilt bakımı', 'Cilt analiziyle başlar; temizlik, peeling, maske ve nem. 4 seanslık paketle düzenli bakım.'],
        ['Ağda', 'Sir ve ipek ağda; bölgesel ya da tüm vücut. 6 seanslık paketlerde seanslarınızı sitede takip edin.'],
        ['Kaş ve kirpik', 'Kaş tasarımı, kaş laminasyonu, kirpik lifting ve boyama.'],
        ['Tırnak', 'Manikür, pedikür, kalıcı oje ve protez tırnak; aletler her müşteriden sonra sterilize edilir.'],
        ['Makyaj', 'Gün, gece ve gelin makyajı; gelin paketinde prova dahil.'],
        ['Masaj', 'Rahatlatıcı ve sıcak taş masajı.'],
      ]],
      ['tip' => 'galeri', 'gorseller' => [['guzel-1', 'Bakım odası'], ['guzel-4', 'Makyaj köşesi'], ['guzel-5', 'Masaj odası']]],
    ]],
    'fiyatlar' => ['title' => 'Fiyatlar', 'bolumler' => [
      $sb('Fiyatlar', 'Güncel fiyatlar. Paketlerde seans takibi sitede.'),
      ['tip' => 'menu', 'tema' => 'acik', 'kategoriler' => $fiyat, 'not' => 'Fiyatlara KDV dahildir.'],
    ]],
    'randevu' => ['title' => 'Online randevu', 'bolumler' => [
      $sb('Online randevu', 'Hizmeti, günü ve saati seçin. Dolu saatler gri görünür.'),
      ['tip' => 'randevu', 'tema' => 'acik'],
    ]],
    'seans' => ['title' => 'Seans takibi', 'bolumler' => [
      $sb('Seans takibi', 'Paketinizde kalan seansları ve sıradaki randevunuzu görün.'),
      ['tip' => 'html', 'html' => $seans],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Sorularınız için formu doldurun ya da sağ alttaki asistana yazın.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Muratpaşa / Antalya'], ['saat', 'Çalışma saatleri', 'Hafta içi 10:00–20:00, Cumartesi 10:00–19:00'], ['otopark', 'Otopark', 'Binanın altında']],
        'form' => ['baslik' => 'Bize yazın', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['metin', 'mesaj', 'Mesajınız', true]]],
        'harita' => 'Muratpaşa, Antalya'],
    ]],
    'panel' => ['title' => 'Yönetim paneli', 'bolumler' => [
      $sb('Yönetim paneli', 'Merkezin gördüğü ekran. Çalışma saatini değiştirin, bir günü kapatın ya da kampanya ekleyin; sonra Online randevu sayfasına bakın.'),
      ['tip' => 'panel', 'tema' => 'acik', 'not' => 'Gerçek sitede panel şifreyle korunur; randevular takvime ve WhatsApp’a düşer, seans paketleri buradan işlenir.'],
    ]],
  ],
];
