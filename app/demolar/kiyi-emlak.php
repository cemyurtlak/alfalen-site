<?php
// Tanıtım sayfası (10.000 TL) · Emlak örneği: tek sayfa
return [
  'paket' => 'tanitim', 'sektor' => 'emlak',
  'ad' => 'Kıyı Emlak', 'slogan' => 'Konyaaltı',
  'aciklama' => 'Konyaaltı’nda satılık ve kiralık daire, villa; ev değerleme ve kiralama hizmeti.',
  'renk' => '#123b4a', 'fontlar' => ['DM Serif Display', 'Manrope'], 'on_yukle' => ['dm-serif-display-latin-400-normal.woff2'],
  'logo' => '<span class="logo-yazi">Kıyı<small>emlak</small></span>',
  'menu' => [['İlanlar', 'ilanlar'], ['Hizmetler', 'hizmetler'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Bize ulaşın', 'iletisim'],
  'alt_yazi' => 'Konyaaltı’nda satılık ve kiralık evler.',
  'alt_bilgi' => [['Adres', 'Konyaaltı / Antalya'], ['Hafta içi', '09:00–19:00'], ['Cumartesi', '10:00–17:00']],
  'sayfalar' => ['' => ['bolumler' => [
    ['tip' => 'kahraman', 'gorsel' => 'emlak-k1', 'alt' => 'Deniz manzaralı villa', 'ust' => 'Konyaaltı · Antalya',
      'baslik' => 'Denize yakın<br><em>bir ev arıyorsanız</em>',
      'metin' => 'Konyaaltı ve çevresinde satılık, kiralık daire ve villalar. Evinizi satmak ya da kiraya vermek için de bize yazın.',
      'dugmeler' => [['İlanlara bakın', '#ilanlar'], ['Evimi değerlendirin', '#iletisim']],
      'bilgi' => [['Bölge', 'Konyaaltı, Lara, Kemer'], ['Hizmet', 'Satış ve kiralama'], ['Değerleme', 'Ücretsiz ön görüşme']]],
    ['tip' => 'kartlar', 'id' => 'ilanlar', 'baslik' => 'Öne çıkan ilanlar', 'ozet' => 'Bütün ilanlarımız için WhatsApp’tan yazın; fotoğraf ve konum hemen gelsin.', 'ogeler' => d_ev_kartlari(['e1', 'e5', 'e6'], '#iletisim')],
    ['tip' => 'ozellikler', 'id' => 'hizmetler', 'tema' => 'acik', 'baslik' => 'Hizmetlerimiz', 'ogeler' => [
      ['konum', 'Satılık ve kiralık', 'Daire, villa, rezidans'], ['tarama', 'Ev değerleme', 'Bölge verisiyle fiyat önerisi'], ['kalkan', 'Tapu işlemleri', 'Randevu ve evrak takibi'],
      ['kart', 'Kredi desteği', 'Konut kredisi başvurusu'], ['takvim', 'Kiracı bulma', 'Sözleşme ve teslim'], ['yildiz', 'Yabancı alıcılar', 'İngilizce ve Rusça hizmet']]],
    ['tip' => 'iletisim', 'id' => 'iletisim', 'baslik' => 'Bize ulaşın', 'ozet' => 'Ev arıyorsanız ya da evinizi satmak istiyorsanız WhatsApp’tan yazın ya da arayın.',
      'satirlar' => [['konum', 'Adres', 'Konyaaltı / Antalya'], ['saat', 'Çalışma saatleri', 'Hafta içi 09:00–19:00, Cumartesi 10:00–17:00'], ['whatsapp', 'WhatsApp', 'İlan fotoğrafları ve konum']],
      'harita' => 'Konyaaltı, Antalya'],
  ]]],
];
