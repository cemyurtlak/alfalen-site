<?php
// Dinamik web sitesi (30.000 TL) · Otomotiv örneği: ilanlar panelden ve sahibinden.com senkronundan; yapay zekâ asistanı
$u = fn(string $p = '') => '/ornek/atlas-otomotiv' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
return [
  'paket' => 'dinamik', 'sektor' => 'otomotiv',
  'ad' => 'Atlas Otomotiv', 'slogan' => 'Antalya',
  'aciklama' => 'Antalya’da ikinci el araç: filtrelenebilir güncel ilanlar, aracınızı satın, takas ve kredi; yapay zekâ asistanı.',
  'renk' => '#0b1320', 'fontlar' => ['Plus Jakarta Sans'], 'on_yukle' => ['plus-jakarta-sans-latin-wght-normal.woff2'],
  'logo' => '<svg class="logo-atlas" viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3 29 28H3z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M9.5 20h13" stroke="currentColor" stroke-width="3"/></svg><span class="logo-yazi">ATLAS<small>otomotiv</small></span>',
  'menu' => [['Ana sayfa', ''], ['Araçlar', 'araclar'], ['Aracınızı satın', 'aracinizi-satin'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Aracınızı satın', 'aracinizi-satin'],
  'alt_yazi' => 'Güncel ilanlar, şeffaf fiyat ve aynı gün noter.',
  'alt_bilgi' => [['Adres', 'Konyaaltı / Antalya'], ['Hafta içi', '09:00–20:00'], ['Hafta sonu', '10:00–18:00']],
  'asistan' => ['Merhaba! Atlas Otomotiv’in asistanıyım. Aradığınız aracı bulmanıza, aracınızı satmanıza ya da takas ve kredi sorularınıza yardımcı olabilirim.', ['SUV arıyorum', '1,5 milyon altı araçlar', 'Aracımı satmak istiyorum', 'Kredi var mı?']],
  'veri' => ['araclar' => d_araclar(), 'panelAd' => 'Atlas · Panel'],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'atlas-kahraman', 'alt' => 'Akşam ışıklarında showroom', 'ust' => 'Konyaaltı · Antalya',
        'baslik' => 'Aradığınız araç<br><em>bir filtre uzağınızda</em>',
        'metin' => 'İlanlarımız sahibinden.com mağazamızla eş zamanlı güncellenir; sitede gördüğünüz araç galeride sizi bekliyor.',
        'dugmeler' => [['Araçları filtreleyin', $u('araclar')], ['Aracınızı satın', $u('aracinizi-satin')]],
        'bilgi' => [['Güncel ilanlar', 'Her gün eşitlenir'], ['Ekspertiz', 'Her araçta rapor'], ['Asistan', '7/24 soru yanıtlar']]],
      ['tip' => 'ilanlar', 'baslik' => 'Yeni gelenler', 'ozet' => 'Bir araca tıklayın, ayrıntılarını görün ya da asistana sorun.', 'sinir' => 6, 'dugme' => ['Bütün araçlar', $u('araclar')]],
      ['tip' => 'ozellikler', 'tema' => 'acik', 'baslik' => 'Neden Atlas', 'ogeler' => [['tarama', 'Ekspertiz', 'Bağımsız rapor her araçta'], ['kalkan', 'Tramer', 'Hasar geçmişi açık'], ['kart', 'Kredi', 'Anlaşmalı bankalar'], ['takvim', 'Takas', 'Aracınız değerinde'], ['yildiz', 'Garanti', 'Seçili araçlarda'], ['saat', 'Aynı gün noter', 'Evrak takibi bizde']]],
      ['tip' => 'cta', 'baslik' => 'Bu sitenin ilanları sahibinden.com mağazasıyla eş zamanlı', 'metin' => 'Chrome eklentisi mağazanızdaki ilanları okur; yeni ilan, fiyat değişikliği ve satılan araç siteye kendiliğinden yansır. Paneli kendiniz deneyin.', 'dugme' => ['Yönetim panelini açın', $u('panel')], 'dugme2' => ['Araçlar', $u('araclar')], 'gorsel' => 'atlas-kahraman'],
    ]],
    'araclar' => ['title' => 'Araçlar', 'bolumler' => [
      $sb('Araçlar', 'Marka, kasa tipi, yakıt, vites ve fiyata göre filtreleyin; araca tıklayıp ayrıntıları görün.'),
      ['tip' => 'ilanlar', 'tema' => 'acik'],
    ]],
    'aracinizi-satin' => ['title' => 'Aracınızı satın', 'bolumler' => [
      $sb('Aracınızı satın', 'Bilgileri ve fotoğrafları gönderin, aynı gün teklif alın. İsterseniz sağ alttaki asistana da yazabilirsiniz.', 'arac-ic'),
      ['tip' => 'html', 'html' => d_form(['baslik' => 'Araç bilgileri', 'dugme' => 'Teklif isteyin', 'alanlar' => [
        ['text', 'marka', 'Marka', true], ['text', 'model', 'Model', true], ['number', 'yil', 'Yıl', true], ['number', 'km', 'Kilometre', true],
        ['secim', 'yakit', 'Yakıt', false, ['Benzin', 'Dizel', 'Hibrit', 'Elektrik', 'LPG']], ['secim', 'vites', 'Vites', false, ['Otomatik', 'Manuel']],
        ['file', 'foto', 'Fotoğraflar', false, 'tam'], ['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['metin', 'not', 'Hasar, boya, değişen bilgisi', false]]])],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Galeriyi ziyaret edin ya da formdan yazın.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Konyaaltı / Antalya'], ['saat', 'Çalışma saatleri', 'Hafta içi 09:00–20:00, hafta sonu 10:00–18:00'], ['otopark', 'Otopark', 'Galerinin önünde']],
        'form' => ['baslik' => 'Bize yazın', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['metin', 'mesaj', 'Mesajınız', true]]],
        'harita' => 'Konyaaltı, Antalya'],
    ]],
    'panel' => ['title' => 'Yönetim paneli', 'bolumler' => [
      $sb('Yönetim paneli', 'Galerinin gördüğü ekran. Bir aracın fiyatını değiştirin ya da satıldı olarak işaretleyin; sonra Araçlar sayfasına bakın.'),
      ['tip' => 'panel', 'tema' => 'acik', 'not' => 'Gerçek sitede panel şifreyle korunur; ilanlar sahibinden.com mağazanızla Chrome eklentisi üzerinden eşitlenir.'],
    ]],
  ],
];
