<?php
// Tanıtım sayfası (10.000 TL) · Muhasebe bürosu örneği: tek sayfa. Meslek kurallarına uygun: fiyat ve referans yok.
return [
  'paket' => 'tanitim', 'sektor' => 'muhasebe',
  'ad' => 'Bilanço Muhasebe', 'slogan' => 'Kepez',
  'aciklama' => 'Kepez’de serbest muhasebeci mali müşavirlik bürosu: defter, beyanname, bordro ve şirket kuruluşu.',
  'renk' => '#1e3a5f', 'fontlar' => ['Plus Jakarta Sans'], 'on_yukle' => ['plus-jakarta-sans-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi">bilanço<small>muhasebe</small></span>',
  'menu' => [['Hizmetler', 'hizmetler'], ['Vergi takvimi', 'takvim'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Bize ulaşın', 'iletisim'],
  'alt_yazi' => 'Kepez’de mali müşavirlik bürosu.',
  'alt_bilgi' => [['Adres', 'Kepez / Antalya'], ['Hafta içi', '08:30–18:00'], ['Cumartesi', '09:00–13:00']],
  'sayfalar' => ['' => ['bolumler' => [
    ['tip' => 'kahraman', 'gorsel' => 'muhasebe-k1', 'alt' => 'Büro', 'ust' => 'Kepez · Antalya',
      'baslik' => 'Defteriniz düzenli,<br><em>beyannameniz zamanında</em>',
      'metin' => 'Esnaf, serbest meslek ve şirketler için muhasebe, beyanname ve bordro işleri. Yeni iş kuracaklar için kuruluş danışmanlığı.',
      'dugmeler' => [['Bize ulaşın', '#iletisim'], ['Hizmetler', '#hizmetler']],
      'bilgi' => [['Mükellef', 'Esnaf, serbest meslek, şirket'], ['Evrak', 'WhatsApp’tan da gönderilir'], ['Çalışma', 'Hafta içi ve cumartesi']]],
    ['tip' => 'ozellikler', 'id' => 'hizmetler', 'baslik' => 'Hizmetler', 'ogeler' => [
      ['tarama', 'Defter tutma', 'İşletme ve bilanço esası'], ['takvim', 'Beyannameler', 'KDV, muhtasar, gelir, kurumlar'], ['kart', 'Bordro ve SGK', 'İşe giriş, çıkış, bildirge'],
      ['kalkan', 'Şirket kuruluşu', 'Şahıs, limited, anonim'], ['konum', 'E-dönüşüm', 'E-fatura, e-defter, e-arşiv'], ['yildiz', 'Danışmanlık', 'Vergi ve teşvik konuları']]],
    ['tip' => 'liste', 'id' => 'takvim', 'tema' => 'acik', 'baslik' => 'Vergi takvimi', 'ogeler' => [
      ['Muhtasar ve prim hizmet beyannamesi', 'İzleyen ayın 26’sı'], ['KDV beyannamesi', 'İzleyen ayın 28’i'], ['Yıllık gelir vergisi beyannamesi', '1–31 Mart'], ['Kurumlar vergisi beyannamesi', '1–30 Nisan'], ['Not', 'Son gün resmî tatile denk gelirse süre izleyen ilk iş günü biter.']]],
    ['tip' => 'iletisim', 'id' => 'iletisim', 'baslik' => 'Bize ulaşın', 'ozet' => 'İşinizi ve ihtiyacınızı WhatsApp’tan kısaca yazın; sizi arayalım.',
      'satirlar' => [['konum', 'Adres', 'Kepez / Antalya'], ['saat', 'Çalışma saatleri', 'Hafta içi 08:30–18:00, Cumartesi 09:00–13:00'], ['whatsapp', 'WhatsApp', 'Evrak ve sorular']],
      'harita' => 'Kepez, Antalya'],
  ]]],
];
