<?php
// Dinamik web sitesi (30.000 TL) · Emlak örneği: filtreli ilanlar, sahibinden.com senkronu, panel, asistan
$u = fn(string $p = '') => '/ornek/teras-gayrimenkul' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
return [
  'paket' => 'dinamik', 'sektor' => 'emlak',
  'ad' => 'Teras Gayrimenkul', 'slogan' => 'Antalya',
  'aciklama' => 'Antalya’da satılık ve kiralık konut: filtrelenebilir güncel ilanlar, yapay zekâ asistanı, ev değerleme.',
  'renk' => '#0f2e2a', 'fontlar' => ['Bricolage Grotesque'], 'on_yukle' => ['bricolage-grotesque-latin-wght-normal.woff2'],
  'logo' => '<svg class="logo-teras" viewBox="0 0 32 32" aria-hidden="true"><path d="M4 26h24M7 26V14l9-7 9 7v12" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linejoin="round"/><path d="M13 26v-7h6v7" fill="none" stroke="currentColor" stroke-width="2.6"/></svg><span class="logo-yazi">Teras<small>gayrimenkul</small></span>',
  'menu' => [['Ana sayfa', ''], ['Satılık', 'satilik'], ['Kiralık', 'kiralik'], ['Evinizi satın', 'evinizi-satin'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['İlanlar', 'satilik'],
  'alt_yazi' => 'Güncel ilanlar, şeffaf fiyat, 7/24 asistan.',
  'alt_bilgi' => [['Adres', 'Konyaaltı / Antalya'], ['Hafta içi', '09:00–19:00'], ['Hafta sonu', '10:00–17:00']],
  'asistan' => ['Merhaba, Teras Gayrimenkul’ün asistanıyım. Bütçenizi ve aradığınız bölgeyi yazın, size uygun ilanları bulayım. Hello, I can also help in English.', ['Konyaaltı’nda satılık daire', 'Kiralık eşyalı ev', 'Evimi satmak istiyorum', 'Villa arıyorum']],
  'veri' => ['evler' => d_evler(), 'panelAd' => 'Teras · Panel'],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'emlak-k3', 'alt' => 'Havuzlu site', 'ust' => 'Antalya',
        'baslik' => 'Aradığınız ev,<br><em>dört filtre uzağınızda</em>',
        'metin' => 'İlanlarımız sahibinden.com mağazamızla eş zamanlı güncellenir. Satılık, kiralık; daire, villa, rezidans.',
        'dugmeler' => [['Satılık ilanlar', $u('satilik')], ['Kiralık ilanlar', $u('kiralik')]],
        'bilgi' => [['Güncel ilanlar', 'Her gün eşitlenir'], ['Asistan', 'Türkçe ve İngilizce'], ['Değerleme', 'Ücretsiz']]],
      ['tip' => 'evler', 'baslik' => 'Yeni ilanlar', 'ozet' => 'Bir ilana tıklayın, ayrıntıları görün ya da asistana sorun.', 'sinir' => 6, 'dugme' => ['Bütün satılık ilanlar', $u('satilik')]],
      ['tip' => 'ozellikler', 'tema' => 'acik', 'baslik' => 'Nasıl çalışıyoruz', 'ogeler' => [['konum', 'Yerinde gezme', 'Size uygun saatte'], ['tarama', 'Değerleme', 'Bölge verisiyle'], ['kalkan', 'Tapu ve evrak', 'Baştan sona takip'], ['kart', 'Kredi', 'Bankalarla görüşme'], ['yildiz', 'Yabancı alıcılar', 'İngilizce, Rusça'], ['saat', 'Asistan', '7/24 soru yanıtlar']]],
      ['tip' => 'cta', 'baslik' => 'İlanlar sahibinden.com mağazasıyla eş zamanlı', 'metin' => 'Chrome eklentisi mağazanızdaki ilanları okur; yeni ilan, fiyat değişikliği ve satılan ev siteye kendiliğinden yansır. Paneli kendiniz deneyin.', 'dugme' => ['Yönetim panelini açın', $u('panel')], 'dugme2' => ['İlanlar', $u('satilik')], 'gorsel' => 'emlak-k1'],
    ]],
    'satilik' => ['title' => 'Satılık', 'bolumler' => [
      $sb('Satılık ilanlar', 'Tür, oda sayısı ve bölgeye göre filtreleyin; ilana tıklayıp ayrıntıları görün.'),
      ['tip' => 'evler', 'tema' => 'acik', 'durum' => 'Satılık'],
    ]],
    'kiralik' => ['title' => 'Kiralık', 'bolumler' => [
      $sb('Kiralık ilanlar', 'Fiyatlar aylık kiradır. Eşyalı ve eşyasız evler.'),
      ['tip' => 'evler', 'tema' => 'acik', 'durum' => 'Kiralık'],
    ]],
    'evinizi-satin' => ['title' => 'Evinizi satın', 'bolumler' => [
      $sb('Evinizi satın ya da kiraya verin', 'Bilgileri gönderin, aynı gün değerleme için arayalım. İsterseniz sağ alttaki asistana da yazabilirsiniz.', 'ev-1'),
      ['tip' => 'html', 'html' => d_form(['baslik' => 'Evinizin bilgileri', 'dugme' => 'Değerleme isteyin', 'alanlar' => [
        ['secim', 'islem', 'Satmak mı, kiraya vermek mi?', true, ['Satmak istiyorum', 'Kiraya vermek istiyorum']], ['secim', 'tur', 'Tür', false, ['Daire', 'Villa', 'Rezidans', 'Arsa']],
        ['text', 'bolge', 'Bölge / mahalle', true], ['text', 'oda', 'Oda sayısı', false], ['number', 'm2', 'Metrekare', false], ['file', 'foto', 'Fotoğraflar', false, 'tam'],
        ['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true]]])],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Ofisimize uğrayın ya da formdan yazın.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Konyaaltı / Antalya'], ['saat', 'Çalışma saatleri', 'Hafta içi 09:00–19:00, hafta sonu 10:00–17:00'], ['whatsapp', 'WhatsApp', 'Türkçe, English, Русский']],
        'form' => ['baslik' => 'Bize yazın', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['metin', 'mesaj', 'Mesajınız', true]]],
        'harita' => 'Konyaaltı, Antalya'],
    ]],
    'panel' => ['title' => 'Yönetim paneli', 'bolumler' => [
      $sb('Yönetim paneli', 'Ofisin gördüğü ekran. Bir ilanın fiyatını değiştirin ya da satıldı olarak işaretleyin; sonra ilanlara bakın.'),
      ['tip' => 'panel', 'tema' => 'acik', 'not' => 'Gerçek sitede panel şifreyle korunur; ilanlar sahibinden.com mağazanızla Chrome eklentisi üzerinden eşitlenir.'],
    ]],
  ],
];
