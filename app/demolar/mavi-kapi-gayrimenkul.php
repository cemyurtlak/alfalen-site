<?php
// Kurumsal web sitesi (20.000 TL) · Emlak örneği: 6 sayfa
$u = fn(string $p = '') => '/ornek/mavi-kapi-gayrimenkul' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
return [
  'paket' => 'kurumsal', 'sektor' => 'emlak',
  'ad' => 'Mavi Kapı Gayrimenkul', 'slogan' => 'Lara',
  'aciklama' => 'Antalya’da satılık ve kiralık konut, ev değerleme, yabancılara satış danışmanlığı.',
  'renk' => '#1d3557', 'fontlar' => ['Cormorant Garamond', 'Manrope'], 'on_yukle' => ['cormorant-garamond-latin-wght-normal.woff2'],
  'logo' => '<svg class="logo-kapi" viewBox="0 0 24 32" aria-hidden="true"><path d="M3 30V12a9 9 0 0 1 18 0v18z" fill="currentColor"/><circle cx="16" cy="20" r="1.4" fill="#fff"/></svg><span class="logo-yazi">Mavi Kapı<small>gayrimenkul</small></span>',
  'menu' => [['Ana sayfa', ''], ['İlanlar', 'ilanlar'], ['Evinizi satın', 'evinizi-satin'], ['Hizmetler', 'hizmetler'], ['Hakkımızda', 'hakkimizda'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Bize ulaşın', 'iletisim'],
  'alt_yazi' => 'Antalya’da konut alım, satım ve kiralama.',
  'alt_bilgi' => [['Adres', 'Lara / Antalya'], ['Hafta içi', '09:00–19:00'], ['Cumartesi', '10:00–17:00']],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'emlak-k2', 'alt' => 'Ofisimiz', 'ust' => 'Lara · Antalya',
        'baslik' => 'Doğru evi bulmak<br><em>zaman almamalı</em>',
        'metin' => 'İhtiyacınızı dinliyor, size uygun ilanları seçip birlikte geziyoruz. Tapu gününe kadar yanınızdayız.',
        'dugmeler' => [['İlanlar', $u('ilanlar')], ['Evinizi satın', $u('evinizi-satin')]],
        'bilgi' => [['Bölgeler', 'Lara, Konyaaltı, Muratpaşa'], ['Diller', 'Türkçe, İngilizce, Rusça'], ['Değerleme', 'Ücretsiz']]],
      ['tip' => 'kartlar', 'baslik' => 'Yeni ilanlar', 'ogeler' => d_ev_kartlari(['e6', 'e3', 'e4'], $u('iletisim'))],
      ['tip' => 'metin-gorsel', 'tema' => 'acik', 'ust' => 'Evinizi satın', 'h' => 'Evinizin değerini öğrenin', 'metin' => "Bölgedeki son satışlara ve ilanlara bakarak evinize gerçekçi bir fiyat öneriyoruz. Fotoğraf çekimi, ilan ve gezdirmeyi biz üstleniyoruz.", 'dugme' => ['Değerleme isteyin', $u('evinizi-satin')], 'gorsel' => 'ev-6'],
      ['tip' => 'cta', 'baslik' => 'Yurt dışından mı alıyorsunuz?', 'metin' => 'Yabancılara satış, tapu ve oturma izni süreçlerinde İngilizce ve Rusça yardımcı oluyoruz.', 'dugme' => ['Bize yazın', $u('iletisim')], 'gorsel' => 'emlak-k3'],
    ]],
    'ilanlar' => ['title' => 'İlanlar', 'bolumler' => [
      $sb('İlanlar', 'Satılık ve kiralık ilanlarımız. Fotoğraf, konum ve gezme randevusu için bize yazın.'),
      ['tip' => 'kartlar', 'ogeler' => d_ev_kartlari(['e1', 'e2', 'e3', 'e4', 'e5', 'e6'], $u('iletisim'))],
    ]],
    'evinizi-satin' => ['title' => 'Evinizi satın', 'bolumler' => [
      $sb('Evinizi satın ya da kiraya verin', 'Bilgileri gönderin, size değerleme ve satış planıyla dönelim.', 'ev-1'),
      ['tip' => 'html', 'html' => d_form(['baslik' => 'Evinizin bilgileri', 'dugme' => 'Değerleme isteyin', 'alanlar' => [
        ['secim', 'islem', 'Satmak mı, kiraya vermek mi?', true, ['Satmak istiyorum', 'Kiraya vermek istiyorum']], ['secim', 'tur', 'Tür', false, ['Daire', 'Villa', 'Rezidans', 'Arsa']],
        ['text', 'bolge', 'Bölge / mahalle', true], ['text', 'oda', 'Oda sayısı', false], ['number', 'm2', 'Metrekare', false], ['file', 'foto', 'Fotoğraflar', false, 'tam'],
        ['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true]]])],
    ]],
    'hizmetler' => ['title' => 'Hizmetler', 'bolumler' => [
      $sb('Hizmetler', 'Alım, satım ve kiralamanın her adımında.', 'emlak-k2'),
      ['tip' => 'liste', 'ogeler' => [['Satış danışmanlığı', 'Değerleme, fotoğraf, ilan ve gezdirme.'], ['Kiralama', 'Kiracı araştırması, sözleşme ve teslim tutanağı.'], ['Alım danışmanlığı', 'İhtiyacınıza uygun ilanları seçip birlikte geziyoruz.'], ['Tapu ve evrak', 'Tapu randevusu, DASK, abonelik devirleri.'], ['Kredi', 'Konut kredisi başvurusunda bankalarla görüşme.'], ['Yabancılara satış', 'İngilizce ve Rusça danışmanlık, tapu ve oturma izni süreçleri.']]],
    ]],
    'hakkimizda' => ['title' => 'Hakkımızda', 'bolumler' => [
      $sb('Hakkımızda', 'Lara’da bir gayrimenkul ofisi.'),
      ['tip' => 'metin-gorsel', 'ust' => 'Biz', 'h' => 'Az ilan, iyi bilinen ilan', 'metin' => "Portföyümüzü bilerek küçük tutuyoruz; gösterdiğimiz her evi bizzat görmüş, sahibini tanıyor oluyoruz.\n\nYetki belgeli danışmanlarımızla çalışıyoruz.", 'gorsel' => 'ev-5'],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Ofisimize uğrayın ya da formdan yazın.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Lara / Antalya'], ['saat', 'Çalışma saatleri', 'Hafta içi 09:00–19:00, Cumartesi 10:00–17:00'], ['whatsapp', 'WhatsApp', 'Türkçe, İngilizce, Rusça']],
        'form' => ['baslik' => 'Bize yazın', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['secim', 'konu', 'Konu', false, ['Ev arıyorum', 'Evimi satmak istiyorum', 'Evimi kiraya vermek istiyorum', 'Diğer'], 'tam'], ['metin', 'mesaj', 'Mesajınız', false]]],
        'harita' => 'Lara, Antalya'],
    ]],
  ],
];
