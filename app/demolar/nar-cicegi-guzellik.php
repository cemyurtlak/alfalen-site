<?php
// Tanıtım sayfası (10.000 TL) · Güzellik salonu örneği: tek sayfa
$fiyat = [
  ['Cilt bakımı', [['Klasik cilt bakımı', '1.200 TL', '60 dk · temizlik, peeling, maske'], ['Derin temizlik bakımı', '1.600 TL', '75 dk · siyah nokta ve gözenek temizliği'], ['Nem bakımı', '1.400 TL', '60 dk · kuru ve hassas ciltler için']]],
  ['Ağda', [['Tüm bacak', '650 TL', 'Sir ağda'], ['Yarım bacak', '400 TL', ''], ['Koltuk altı', '200 TL', ''], ['Yüz (tamamı)', '300 TL', 'İpek ağda']]],
  ['Kaş ve kirpik', [['Kaş tasarımı', '350 TL', 'Ölçü ve şekillendirme'], ['Kaş laminasyonu', '750 TL', '4–6 hafta kalıcılık'], ['Kirpik lifting', '850 TL', 'Boyama dahil']]],
  ['El ve ayak', [['Manikür', '400 TL', ''], ['Kalıcı oje', '550 TL', 'Manikür dahil'], ['Pedikür', '500 TL', '']]],
];
return [
  'paket' => 'tanitim', 'sektor' => 'guzellik',
  'ad' => 'Nar Çiçeği Güzellik Salonu', 'slogan' => 'Lara · Antalya',
  'aciklama' => 'Lara’da cilt bakımı, ağda, kaş-kirpik ve tırnak bakımı yapan güzellik salonu.',
  'renk' => '#8f2430', 'fontlar' => ['Instrument Serif', 'Manrope'], 'on_yukle' => ['instrument-serif-latin-400-normal.woff2'],
  'logo' => '<span class="logo-yazi">Nar Çiçeği<small>güzellik salonu</small></span>',
  'menu' => [['Hizmetler', 'hizmetler'], ['Fiyatlar', 'fiyatlar'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Randevu alın', 'iletisim'],
  'alt_yazi' => 'Lara’da küçük, sakin bir güzellik salonu.',
  'alt_bilgi' => [['Adres', 'Lara / Antalya'], ['Hafta içi', '10:00–20:00'], ['Cumartesi', '10:00–18:00']],
  'sayfalar' => ['' => ['bolumler' => [
    ['tip' => 'kahraman', 'gorsel' => 'nar-kahraman', 'alt' => 'Salonun içi', 'ust' => 'Lara · Antalya',
      'baslik' => 'Size ayrılmış<br><em>bir saat</em>',
      'metin' => 'Cilt bakımı, ağda, kaş-kirpik ve tırnak bakımı. Randevunuzu WhatsApp’tan bir mesajla alın.',
      'dugmeler' => [['Randevu alın', '#iletisim'], ['Fiyatlar', '#fiyatlar']],
      'bilgi' => [['Randevu', 'WhatsApp’tan'], ['Hijyen', 'Tek kullanımlık malzeme'], ['Açık', 'Pazar hariç her gün']]],
    ['tip' => 'ozellikler', 'id' => 'hizmetler', 'baslik' => 'Hizmetlerimiz', 'ogeler' => [
      ['yaprak', 'Cilt bakımı', 'Cildinizin tipine göre'], ['yildiz', 'Kaş ve kirpik', 'Tasarım, laminasyon, lifting'], ['kalp', 'Ağda', 'Sir ve ipek ağda'],
      ['kalkan', 'Tırnak bakımı', 'Manikür, pedikür, kalıcı oje'], ['saat', 'Gelin hazırlığı', 'Makyaj ve bakım günü'], ['takvim', 'Paketler', 'Düzenli bakım için indirimli']]],
    ['tip' => 'menu', 'id' => 'fiyatlar', 'tema' => 'acik', 'baslik' => 'Fiyat listesi', 'kategoriler' => $fiyat, 'not' => 'Fiyatlara KDV dahildir. Paketler ve gelin hazırlığı için bize yazın.'],
    ['tip' => 'metin-gorsel', 'ust' => 'Salonumuz', 'h' => 'Her müşteriye ayrı oda, temiz malzeme', 'metin' => "Her bakımı kapalı odada, tek kullanımlık örtü ve spatula ile yapıyoruz. Aletlerimiz her müşteriden sonra sterilize ediliyor.\n\nRandevulu çalıştığımız için beklemezsiniz.", 'liste' => ['Randevulu, beklemesiz', 'Tek kullanımlık malzeme', 'Sterilize aletler'], 'gorsel' => 'guzel-1'],
    ['tip' => 'iletisim', 'id' => 'iletisim', 'baslik' => 'Randevu ve iletişim', 'ozet' => 'Randevu için WhatsApp’tan yazın ya da arayın.',
      'satirlar' => [['konum', 'Adres', 'Lara / Antalya'], ['saat', 'Çalışma saatleri', 'Hafta içi 10:00–20:00, Cumartesi 10:00–18:00'], ['whatsapp', 'WhatsApp', 'Randevu ve sorularınız için']],
      'harita' => 'Lara, Antalya'],
  ]]],
];
