<?php
// Kurumsal web sitesi (20.000 TL) · Otomotiv örneği: 5 sayfa
$u = fn(string $p = '') => '/ornek/toros-otomotiv' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
return [
  'paket' => 'kurumsal', 'sektor' => 'otomotiv',
  'ad' => 'Toros Otomotiv', 'slogan' => 'Antalya',
  'aciklama' => 'Antalya’da ikinci el araç galerisi: ekspertizli araçlar, aracınızı satın formu, takas ve kredi.',
  'renk' => '#1c1f23', 'fontlar' => ['Jost', 'Inter Tight'], 'on_yukle' => ['jost-latin-wght-normal.woff2'],
  'logo' => '<svg class="logo-dag" viewBox="0 0 40 24" aria-hidden="true"><path d="M2 22 14 6l6 8 5-6 13 14z" fill="currentColor"/></svg><span class="logo-yazi">TOROS<small>otomotiv</small></span>',
  'menu' => [['Ana sayfa', ''], ['Araçlar', 'araclar'], ['Aracınızı satın', 'aracinizi-satin'], ['Hizmetler', 'hizmetler'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Aracınızı satın', 'aracinizi-satin'],
  'alt_yazi' => 'Antalya’da ekspertizli ikinci el araçlar; takas, kredi ve noter işlemleri tek yerde.',
  'alt_bilgi' => [['Adres', 'Döşemealtı yolu, Antalya'], ['Hafta içi', '09:00–19:00'], ['Cumartesi', '10:00–17:00']],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'toros-kahraman', 'alt' => 'Showroom', 'ust' => 'Antalya',
        'baslik' => 'Doğru araç,<br><em>doğru fiyat</em>',
        'metin' => 'Ekspertizli ikinci el araçlar, açık tramer kaydı ve aynı gün noter işlemi.',
        'dugmeler' => [['Araçları görün', $u('araclar')], ['Aracınızı satın', $u('aracinizi-satin')]],
        'bilgi' => [['Ekspertiz', 'Her araçta'], ['Takas', 'Değerinde'], ['Kredi', 'Anlaşmalı bankalar']]],
      ['tip' => 'kartlar', 'baslik' => 'Yeni gelen araçlar', 'ozet' => 'Bütün araçlarımız bağımsız ekspertizden geçer.', 'ogeler' => d_arac_kartlari(['a2', 'a4', 'a8'], $u('iletisim'))],
      ['tip' => 'metin-gorsel', 'tema' => 'acik', 'ust' => 'Aracınızı satın', 'h' => 'Aracınızın fiyatını aynı gün öğrenin', 'metin' => "Formu doldurun, birkaç fotoğraf ekleyin; değerlendirip aynı gün size teklif verelim. Anlaşırsak ödeme noterde.", 'dugme' => ['Formu doldurun', $u('aracinizi-satin')], 'gorsel' => 'servis'],
      ['tip' => 'cta', 'baslik' => 'Aradığınız aracı söyleyin, biz bulalım', 'metin' => 'Listede olmayan bir aracı arıyorsanız bize yazın; bulduğumuzda haber verelim.', 'dugme' => ['WhatsApp', '#'], 'dugme2' => ['Arayın', '#'], 'gorsel' => 'toros-kahraman'],
    ]],
    'araclar' => ['title' => 'Araçlar', 'bolumler' => [
      $sb('Araçlar', 'Galerimizdeki araçlar. Fotoğraf, ekspertiz raporu ve tramer kaydı için bize yazın.'),
      ['tip' => 'kartlar', 'ogeler' => d_arac_kartlari(['a1', 'a2', 'a4', 'a5', 'a6', 'a9'], $u('iletisim'))],
    ]],
    'aracinizi-satin' => ['title' => 'Aracınızı satın', 'bolumler' => [
      $sb('Aracınızı satın', 'Bilgileri ve birkaç fotoğrafı gönderin; aynı gün size fiyat teklifi verelim.', 'arac-ic'),
      ['tip' => 'html', 'html' => d_form(['baslik' => 'Araç bilgileri', 'dugme' => 'Teklif isteyin', 'alanlar' => [
        ['text', 'marka', 'Marka', true], ['text', 'model', 'Model', true], ['number', 'yil', 'Yıl', true], ['number', 'km', 'Kilometre', true],
        ['secim', 'yakit', 'Yakıt', false, ['Benzin', 'Dizel', 'Hibrit', 'Elektrik', 'LPG']], ['secim', 'vites', 'Vites', false, ['Otomatik', 'Manuel']],
        ['file', 'foto', 'Fotoğraflar', false, 'tam'], ['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['metin', 'not', 'Hasar, boya, değişen bilgisi', false]]])],
    ]],
    'hizmetler' => ['title' => 'Hizmetler', 'bolumler' => [
      $sb('Hizmetler', 'Araç alırken ve satarken ihtiyacınız olan her şey.', 'servis'),
      ['tip' => 'liste', 'ogeler' => [['Ekspertiz', 'Bütün araçlar bağımsız ekspertizden geçer; rapor size verilir.'], ['Takas', 'Aracınızı değerlendirir, farkı hemen hesaplarız.'], ['Kredi', 'Anlaşmalı bankalarla taşıt kredisi başvurusunu biz yaparız.'], ['Noter ve sigorta', 'Noter randevusu, trafik sigortası ve kasko işlemleri.'], ['Araç bulma', 'Aradığınız aracı bulduğumuzda size haber veririz.'], ['Garanti', 'Seçili araçlarda motor ve şanzıman garantisi.']]],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Galeriyi ziyaret edin ya da formdan yazın.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Döşemealtı yolu, Antalya'], ['saat', 'Çalışma saatleri', 'Hafta içi 09:00–19:00, Cumartesi 10:00–17:00'], ['otopark', 'Otopark', 'Galerinin önünde']],
        'form' => ['baslik' => 'Bize yazın', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['secim', 'konu', 'Konu', false, ['Araç almak istiyorum', 'Aracımı satmak istiyorum', 'Takas', 'Kredi'], 'tam'], ['metin', 'mesaj', 'Mesajınız', false]]],
        'harita' => 'Döşemealtı, Antalya'],
    ]],
  ],
];
