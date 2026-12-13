<?php
// Kurumsal web sitesi (20.000 TL) · Güzellik merkezi örneği: 6 sayfa
$u = fn(string $p = '') => '/ornek/selvi-guzellik' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
$fiyat = [
  ['Cilt bakımı', [['Klasik cilt bakımı', '1.400 TL', '60 dk'], ['Derin temizlik bakımı', '1.800 TL', '75 dk'], ['Nem ve aydınlık bakımı', '1.700 TL', '60 dk'], ['4 seanslık bakım paketi', '5.900 TL', 'Ayda bir, dört bakım']]],
  ['Ağda', [['Tüm vücut', '1.500 TL', 'Sir ağda'], ['Tüm bacak', '700 TL', ''], ['Koltuk altı', '250 TL', ''], ['Yüz', '350 TL', 'İpek ağda']]],
  ['Kaş ve kirpik', [['Kaş tasarımı', '400 TL', ''], ['Kaş laminasyonu', '850 TL', ''], ['Kirpik lifting', '950 TL', 'Boyama dahil']]],
  ['Tırnak', [['Manikür', '450 TL', ''], ['Kalıcı oje', '650 TL', ''], ['Protez tırnak', '1.300 TL', 'İlk uygulama'], ['Pedikür', '550 TL', '']]],
  ['Makyaj ve masaj', [['Gün makyajı', '1.200 TL', ''], ['Gelin makyajı', '4.500 TL', 'Prova dahil'], ['Rahatlatıcı masaj', '1.500 TL', '50 dk']]],
];
return [
  'paket' => 'kurumsal', 'sektor' => 'guzellik',
  'ad' => 'Selvi Güzellik Merkezi', 'slogan' => 'Konyaaltı',
  'aciklama' => 'Konyaaltı’nda cilt bakımı, ağda, kaş-kirpik, tırnak, makyaj ve masaj hizmetleri.',
  'renk' => '#4f6b55', 'fontlar' => ['Cormorant Garamond', 'Outfit'], 'on_yukle' => ['cormorant-garamond-latin-wght-normal.woff2'],
  'logo' => '<svg class="logo-selvi" viewBox="0 0 24 32" aria-hidden="true"><path d="M12 2c5 7 7 13 7 18a7 7 0 0 1-14 0c0-5 2-11 7-18z" fill="currentColor"/><path d="M12 10v20" stroke="#fff" stroke-width="1.6"/></svg><span class="logo-yazi">Selvi<small>güzellik merkezi</small></span>',
  'menu' => [['Ana sayfa', ''], ['Hizmetler', 'hizmetler'], ['Fiyatlar', 'fiyatlar'], ['Hakkımızda', 'hakkimizda'], ['Galeri', 'galeri'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Randevu', 'iletisim'],
  'alt_yazi' => 'Konyaaltı’nda sakin, ferah bir güzellik merkezi.',
  'alt_bilgi' => [['Adres', 'Konyaaltı / Antalya'], ['Hafta içi', '10:00–20:00'], ['Cumartesi', '10:00–19:00']],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'selvi-kahraman', 'alt' => 'Merkezin girişi', 'ust' => 'Konyaaltı · Antalya',
        'baslik' => 'Bakım bir alışkanlık,<br><em>acele değil</em>',
        'metin' => 'Cildinizi tanıyan bir uzmanla, size uygun aralıklarla. Cilt bakımından makyaja, tek merkezde.',
        'dugmeler' => [['Randevu alın', $u('iletisim')], ['Hizmetler', $u('hizmetler')]],
        'bilgi' => [['Uzman ekip', 'Sertifikalı güzellik uzmanları'], ['Hijyen', 'Tek kullanımlık malzeme'], ['Paketler', 'Düzenli bakıma indirim']]],
      ['tip' => 'kartlar', 'baslik' => 'En çok tercih edilenler', 'ogeler' => [
        ['gorsel' => 'guzel-1', 'ad' => 'Cilt bakımı', 'metin' => 'Cilt analiziyle başlayan, cildinize göre seçilen bakım.', 'link' => ['Ayrıntılar', $u('hizmetler')]],
        ['gorsel' => 'guzel-6', 'ad' => 'Kaş ve kirpik', 'metin' => 'Kaş tasarımı, laminasyon ve kirpik lifting.', 'link' => ['Ayrıntılar', $u('hizmetler')]],
        ['gorsel' => 'guzel-2', 'ad' => 'Tırnak bakımı', 'metin' => 'Manikür, pedikür, kalıcı oje ve protez tırnak.', 'link' => ['Ayrıntılar', $u('hizmetler')]]]],
      ['tip' => 'alinti', 'metin' => 'Her bakımdan önce cildinizi dinliyoruz; size gerekmeyen bir şeyi önermiyoruz.', 'kim' => 'Selvi Güzellik Merkezi'],
      ['tip' => 'cta', 'baslik' => 'Gelin hazırlığı', 'metin' => 'Prova, bakım günü ve düğün sabahı makyajı tek planda. Tarihinizi yazın, size özel bir program hazırlayalım.', 'dugme' => ['Bize yazın', $u('iletisim')], 'gorsel' => 'guzel-4'],
    ]],
    'hizmetler' => ['title' => 'Hizmetler', 'bolumler' => [
      $sb('Hizmetler', 'Her hizmet kapalı odada, randevuyla.', 'guzel-1'),
      ['tip' => 'liste', 'ogeler' => [
        ['Cilt bakımı', 'Cilt analiziyle başlar; temizlik, peeling, maske ve nem. Kuru, yağlı ve hassas ciltler için ayrı bakımlar.'],
        ['Ağda', 'Sir ve ipek ağda, tek kullanımlık spatula ve örtüyle.'],
        ['Kaş ve kirpik', 'Yüz hatlarınıza göre kaş tasarımı, kaş laminasyonu, kirpik lifting ve boyama.'],
        ['Tırnak bakımı', 'Manikür, pedikür, kalıcı oje ve protez tırnak; aletler her müşteriden sonra sterilize edilir.'],
        ['Makyaj', 'Gün ve gece makyajı, gelin makyajı (prova dahil).'],
        ['Masaj', 'Rahatlatıcı ve sıcak taş masajı, ayrı ve loş bir odada.'],
      ]],
    ]],
    'fiyatlar' => ['title' => 'Fiyatlar', 'bolumler' => [
      $sb('Fiyatlar', 'Güncel fiyat listemiz. Paket ve gelin hazırlığı için bize yazın.'),
      ['tip' => 'menu', 'tema' => 'acik', 'kategoriler' => $fiyat, 'not' => 'Fiyatlara KDV dahildir.'],
    ]],
    'hakkimizda' => ['title' => 'Hakkımızda', 'bolumler' => [
      $sb('Hakkımızda', 'Konyaaltı’nda sakin bir güzellik merkezi.', 'selvi-kahraman'),
      ['tip' => 'metin-gorsel', 'ust' => 'Biz', 'h' => 'Az ama doğru bakım', 'metin' => "Selvi’yi, düzenli ve sade bakımın en iyi sonucu verdiğine inanan bir ekip kurdu. Her yeni müşteriyle önce kısa bir görüşme yapıyor, cildini ve beklentisini dinliyoruz.\n\nÜrünlerimizi, içeriğini bildiğimiz markalardan seçiyoruz.", 'gorsel' => 'guzel-3'],
      ['tip' => 'ozellikler', 'tema' => 'acik', 'baslik' => 'Neye önem veriyoruz', 'ogeler' => [['kalkan', 'Hijyen', 'Tek kullanımlık malzeme, sterilize aletler'], ['yaprak', 'Dürüstlük', 'Gerekmeyen hizmeti önermeyiz'], ['saat', 'Dakiklik', 'Randevulu, beklemesiz']]],
    ]],
    'galeri' => ['title' => 'Galeri', 'bolumler' => [
      $sb('Galeri', 'Merkezimizden kareler.'),
      ['tip' => 'galeri', 'gorseller' => [['selvi-kahraman', 'Karşılama'], ['guzel-1', 'Bakım odası'], ['guzel-2', 'Tırnak masası'], ['guzel-5', 'Masaj odası'], ['guzel-4', 'Makyaj köşesi'], ['guzel-3', 'Ürünlerimiz']]],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Randevu için formu doldurun ya da WhatsApp’tan yazın.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Konyaaltı / Antalya'], ['saat', 'Çalışma saatleri', 'Hafta içi 10:00–20:00, Cumartesi 10:00–19:00'], ['otopark', 'Otopark', 'Binanın önünde']],
        'form' => ['baslik' => 'Randevu isteği', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['secim', 'hizmet', 'Hizmet', false, ['Cilt bakımı', 'Ağda', 'Kaş ve kirpik', 'Tırnak', 'Makyaj', 'Masaj', 'Gelin hazırlığı'], 'tam'], ['metin', 'mesaj', 'Tercih ettiğiniz gün ve saat', false]]],
        'harita' => 'Konyaaltı, Antalya'],
    ]],
  ],
];
