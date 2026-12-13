<?php
// Dinamik web sitesi (30.000 TL) · Otel örneği: fiyat, müsaitlik ve kampanya yönetim panelinden
$u = fn(string $p = '') => '/ornek/lavanta-koy-otel' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
$odalar = [
  ['id' => 'bahce', 'ad' => 'Bahçe odası', 'gorsel' => 'lavanta-3', 'metin' => 'Lavanta bahçesine açılan özel teras', 'kapasite' => 2, 'fiyat' => 4200, 'acik' => true, 'doluluk' => .25],
  ['id' => 'deniz', 'ad' => 'Deniz manzaralı oda', 'gorsel' => 'lavanta-1', 'metin' => 'Çamların arasından koy manzarası, geniş balkon', 'kapasite' => 3, 'fiyat' => 5600, 'acik' => true, 'doluluk' => .3],
  ['id' => 'suit', 'ad' => 'Çam süit', 'gorsel' => 'lavanta-2', 'metin' => 'Ayrı oturma odası, havuza bakan teras', 'kapasite' => 4, 'fiyat' => 8900, 'acik' => true, 'doluluk' => .35],
  ['id' => 'villa', 'ad' => 'Koy villası', 'gorsel' => 'lavanta-4', 'metin' => 'Plaja doğrudan çıkışı olan iki yatak odalı villa', 'kapasite' => 4, 'fiyat' => 14500, 'acik' => true, 'doluluk' => .5],
];
$kart = fn($o) => ['ad' => $o['ad'], 'gorsel' => $o['gorsel'], 'metin' => $o['metin'] . '.', 'ozellik' => ['En çok ' . $o['kapasite'] . ' kişi'], 'fiyat_id' => $o['id'], 'link' => ['Müsaitliğe bakın', '/ornek/lavanta-koy-otel/rezervasyon']];
return [
  'paket' => 'dinamik', 'sektor' => 'otel',
  'ad' => 'Lavanta Koy Otel', 'slogan' => 'Kemer',
  'aciklama' => 'Kemer’de çam ormanıyla çevrili bir koyda otel: online müsaitlik, güncel fiyatlar ve kampanyalar.',
  'renk' => '#33402f', 'fontlar' => ['Instrument Serif', 'Jost'], 'on_yukle' => ['instrument-serif-latin-400-normal.woff2'],
  'logo' => '<span class="logo-yazi">Lavanta<i>Koy</i></span>',
  'menu' => [['Ana sayfa', ''], ['Odalar', 'odalar'], ['Rezervasyon', 'rezervasyon'], ['Galeri', 'galeri'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Müsaitlik', 'rezervasyon'],
  'alt_yazi' => 'Kemer’de çamların arasında, kendi koyu olan bir otel.',
  'alt_bilgi' => [['Adres', 'Kemer / Antalya'], ['Rezervasyon', '7/24 online'], ['Sezon', 'Nisan – Kasım']],
  'asistan' => ['Merhaba! Lavanta Koy’a hoş geldiniz. Odalar, fiyatlar ya da rezervasyon hakkında size nasıl yardımcı olabilirim?', ['Oda fiyatları', 'Plaj ve havuz', 'Rezervasyon talebi', 'Transfer var mı?']],
  'veri' => ['odalar' => $odalar, 'kampanya' => ['aktif' => true, 'baslik' => 'Erken rezervasyon', 'metin' => 'Şimdi yapılan bütün rezervasyonlarda geçerli.', 'indirim' => 15], 'panelAd' => 'Lavanta Koy · Panel'],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'lavanta-kahraman', 'alt' => 'Çam ormanıyla çevrili koy ve otel', 'ust' => 'Kemer · Antalya',
        'baslik' => 'Çamların arasında<br><em>kendi koyunuz</em>',
        'metin' => 'Turkuaz bir koy, lavanta bahçeleri ve yalnız otel misafirlerinin kullandığı bir plaj.',
        'dugmeler' => [['Müsaitliğe bakın', $u('rezervasyon')], ['Odalar', $u('odalar')]]],
      ['tip' => 'html', 'html' => '<div class="kampanya-serit gor" data-kampanya></div>'],
      ['tip' => 'kartlar', 'baslik' => 'Odalar ve fiyatlar', 'ozet' => 'Fiyatlar her gün güncellenir; tarihlerinizi seçip toplam tutarı hemen görebilirsiniz.', 'ogeler' => array_map($kart, $odalar)],
      ['tip' => 'metin-gorsel', 'tema' => 'acik', 'ust' => 'Koy', 'h' => 'Plajı yalnız misafirlerimizle paylaşıyoruz', 'metin' => "Otelin önündeki çakıl koy, çamların gölgesinde sessiz bir plaj. Şezlong sayısı oda sayısından fazla; sabah erken kalkmanıza gerek yok.\n\nKoyun ucundaki iskeleden sabahları tekne turları kalkıyor.", 'gorsel' => 'lavanta-4', 'gorsel2' => 'lavanta-2'],
      ['tip' => 'ozellikler', 'baslik' => 'Otelde', 'ogeler' => [['havuz', 'Sonsuzluk havuzu', 'Koya bakan, ısıtmalı'], ['deniz', 'Özel plaj', 'Şezlong ve havlu dahil'], ['spa', 'Spa', 'Lavanta yağıyla bakımlar'], ['kahvalti', 'Kahvaltı', 'Bahçede, 07:30–11:00'], ['cocuk', 'Çocuk kulübü', '4–12 yaş'], ['havaalani', 'Transfer', 'Havalimanına 50 dakika']]],
      ['tip' => 'cta', 'baslik' => 'Bu sitedeki fiyatlar bir panelden yönetiliyor', 'metin' => 'Otel sahibi fiyatı, kampanyayı ya da dolu odayı panelden değiştirir; site anında güncellenir. Kendiniz deneyin.', 'dugme' => ['Yönetim panelini açın', $u('panel')], 'dugme2' => ['Rezervasyon', $u('rezervasyon')], 'gorsel' => 'lavanta-3'],
    ]],
    'odalar' => ['title' => 'Odalar', 'bolumler' => [
      $sb('Odalar', 'Dört oda tipi. Güncel gecelik fiyatlar aşağıda; toplam tutar için tarihlerinizi seçin.', 'lavanta-1'),
      ['tip' => 'kartlar', 'ogeler' => array_map($kart, $odalar)],
      ['tip' => 'ozellikler', 'tema' => 'acik', 'baslik' => 'Bütün odalarda', 'ogeler' => [['klima', 'Klima', ''], ['wifi', 'İnternet', ''], ['kahve', 'Kahve makinesi', ''], ['kalkan', 'Kasa', ''], ['spa', 'Bornoz ve terlik', ''], ['deniz', 'Balkon ya da teras', '']]],
    ]],
    'rezervasyon' => ['title' => 'Rezervasyon', 'bolumler' => [
      $sb('Müsaitlik ve fiyat', 'Tarihleri ve kişi sayısını seçin; uygun odaları ve toplam tutarı hemen görün.'),
      ['tip' => 'musaitlik', 'tema' => 'acik'],
      ['tip' => 'sss', 'baslik' => 'Rezervasyon koşulları', 'ogeler' => [['Ödeme nasıl yapılıyor?', 'Talebinizi aldıktan sonra rezervasyon ekibimiz sizi arar; ön ödeme bağlantısı SMS ile gönderilir.'], ['İptal edebilir miyim?', 'Girişten 7 gün öncesine kadar ücretsiz iptal.'], ['Çocuk fiyatı var mı?', '0–6 yaş ücretsiz, 7–12 yaş yüzde elli indirimli.']]],
    ]],
    'galeri' => ['title' => 'Galeri', 'bolumler' => [
      $sb('Galeri', 'Koydan, odalardan ve bahçeden.'),
      ['tip' => 'galeri', 'gorseller' => [['lavanta-kahraman', 'Koy'], ['lavanta-2', 'Havuz'], ['lavanta-1', 'Deniz manzaralı oda'], ['lavanta-3', 'Lavanta bahçesi'], ['lavanta-4', 'Plaj']]],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Sorularınız için yazın; rezervasyon için müsaitlik sayfasını kullanabilirsiniz.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Kemer / Antalya'], ['havaalani', 'Antalya Havalimanı', 'Araçla yaklaşık 50 dakika'], ['saat', 'Rezervasyon ekibi', 'Her gün 08:00–22:00']],
        'form' => ['baslik' => 'Bize yazın', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['email', 'eposta', 'E-posta', true], ['metin', 'mesaj', 'Mesajınız', true]]],
        'harita' => 'Kemer, Antalya'],
    ]],
    'panel' => ['title' => 'Yönetim paneli', 'bolumler' => [
      $sb('Yönetim paneli', 'Otel sahibinin gördüğü ekran. Bir fiyatı değiştirin, bir odayı satıştan çıkarın ya da kampanyayı kapatın; sonra Rezervasyon sayfasına bakın.'),
      ['tip' => 'panel', 'tema' => 'acik', 'not' => 'Gerçek sitede panel şifreyle korunur ve değişiklikler bütün ziyaretçilere yansır.'],
    ]],
  ],
];
