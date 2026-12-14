<?php
// Kurumsal web sitesi (20.000 TL) · Hastane örneği: 6 sayfa. Sağlıkta reklam kuralları gereği fiyat, "en iyi" ve başarı iddiası yok.
$u = fn(string $p = '') => '/ornek/akasya-hastanesi' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
return [
  'paket' => 'kurumsal', 'sektor' => 'hastane',
  'ad' => 'Akasya Hastanesi', 'slogan' => 'Muratpaşa',
  'aciklama' => 'Muratpaşa’da özel hastane: poliklinikler, check-up, laboratuvar ve görüntüleme, 7/24 acil servis.',
  'renk' => '#1b3f6b', 'fontlar' => ['Newsreader', 'Manrope'], 'on_yukle' => ['newsreader-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi">Akasya<small>hastanesi</small></span>',
  'menu' => [['Ana sayfa', ''], ['Bölümler', 'bolumler'], ['Hasta rehberi', 'hasta-rehberi'], ['Anlaşmalı kurumlar', 'kurumlar'], ['Hakkımızda', 'hakkimizda'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Randevu', 'iletisim'],
  'alt_yazi' => 'Muratpaşa’da özel hastane. Acil servis 7/24.',
  'alt_bilgi' => [['Adres', 'Muratpaşa / Antalya'], ['Poliklinikler', 'Hafta içi 08:00–20:00'], ['Acil servis', '7/24']],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'tip-k2', 'alt' => 'Hastane girişi', 'ust' => 'Muratpaşa · Antalya',
        'baslik' => 'Poliklinikten<br><em>yatışa kadar</em>',
        'metin' => 'Dahili ve cerrahi bölümler, laboratuvar, görüntüleme ve 7/24 acil servis. Randevu için çağrı merkezimizi arayın ya da formdan yazın.',
        'dugmeler' => [['Bölümler', $u('bolumler')], ['Randevu', $u('iletisim')]],
        'bilgi' => [['Acil servis', '7/24'], ['Poliklinikler', 'Hafta içi 08:00–20:00'], ['Otopark', 'Kapalı']]],
      ['tip' => 'kartlar', 'baslik' => 'Hastanemizde', 'ogeler' => [
        ['gorsel' => 'tip-1', 'ad' => 'Poliklinikler', 'metin' => 'Dahili ve cerrahi bölümlerde muayene.', 'link' => ['Bölümler', $u('bolumler')]],
        ['gorsel' => 'tip-2', 'ad' => 'Laboratuvar ve görüntüleme', 'metin' => 'Tahlil, röntgen, ultrason, MR.', 'link' => ['Bölümler', $u('bolumler')]],
        ['gorsel' => 'tip-3', 'ad' => 'Yatan hasta', 'metin' => 'Tek kişilik odalar, refakatçi koltuğu.', 'link' => ['Hasta rehberi', $u('hasta-rehberi')]]]],
      ['tip' => 'metin-gorsel', 'tema' => 'acik', 'ust' => 'Acil servis', 'h' => 'Acil servisimiz 7/24 açık', 'metin' => "Hayati tehlike durumunda vakit kaybetmeden 112’yi arayın. Acil servisimize randevusuz başvurabilirsiniz.", 'dugme' => ['Ulaşım', $u('iletisim')], 'gorsel' => 'tip-k1'],
    ]],
    'bolumler' => ['title' => 'Bölümler', 'bolumler' => [
      $sb('Bölümler', 'Poliklinik randevusu için çağrı merkezimizi arayın.', 'tip-1'),
      ['tip' => 'liste', 'ogeler' => [['Dahiliye', 'Genel muayene, kronik hastalık takibi, check-up.'], ['Kardiyoloji', 'EKG, efor testi, ekokardiyografi.'], ['Çocuk sağlığı', 'Muayene, aşı takibi.'], ['Kadın hastalıkları ve doğum', 'Muayene, gebelik takibi.'], ['Genel cerrahi ve ortopedi', 'Muayene ve ameliyat.'], ['Laboratuvar ve radyoloji', 'Tahlil, röntgen, ultrason, MR.']]],
    ]],
    'hasta-rehberi' => ['title' => 'Hasta rehberi', 'bolumler' => [
      $sb('Hasta rehberi', 'Hastaneye gelmeden önce bilmeniz gerekenler.'),
      ['tip' => 'liste', 'tema' => 'acik', 'ogeler' => [['Randevu', 'Çağrı merkezimizden ya da formdan randevu alabilirsiniz.'], ['Gelirken', 'Kimlik kartınızı ve varsa önceki tahlil sonuçlarınızı getirin.'], ['Ziyaret saatleri', 'Her gün 13:00–15:00 ve 18:00–20:00.'], ['Refakatçi', 'Yatan her hasta için bir refakatçi kalabilir.'], ['Tahlil sonuçları', 'Sonuçlarınız SMS ile bildirilir.']]],
    ]],
    'kurumlar' => ['title' => 'Anlaşmalı kurumlar', 'bolumler' => [
      $sb('Anlaşmalı kurumlar', 'Sigortanızın kapsamını randevu alırken çağrı merkezimize sorun.'),
      ['tip' => 'ozellikler', 'tema' => 'acik', 'ogeler' => [['kalkan', 'SGK', 'Fark ücreti uygulanır'], ['kart', 'Özel sağlık sigortaları', 'Anlaşmalı şirketler'], ['yildiz', 'Tamamlayıcı sigorta', 'Anlaşmalı şirketler'], ['konum', 'Kurumsal anlaşmalar', 'Şirket çalışanları için']]],
    ]],
    'hakkimizda' => ['title' => 'Hakkımızda', 'bolumler' => [
      $sb('Hakkımızda', 'Muratpaşa’da bir özel hastane.'),
      ['tip' => 'metin-gorsel', 'ust' => 'Hastanemiz', 'h' => 'Tek çatı altında', 'metin' => "Polikliniklerimiz, laboratuvarımız, görüntüleme ünitemiz ve yatan hasta katlarımız aynı binada.\n\nTek kişilik hasta odalarımızda refakatçi koltuğu bulunur.", 'gorsel' => 'tip-3'],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Randevu talebinizi bırakın, çağrı merkezimiz sizi arasın. Acil durumlarda 112’yi arayın.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Muratpaşa / Antalya'], ['saat', 'Poliklinikler', 'Hafta içi 08:00–20:00, Cumartesi 08:00–14:00'], ['whatsapp', 'WhatsApp', 'Randevu ve bilgi']],
        'form' => ['baslik' => 'Randevu talebi', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['secim', 'bolum', 'Bölüm', false, ['Dahiliye', 'Kardiyoloji', 'Çocuk sağlığı', 'Kadın hastalıkları ve doğum', 'Genel cerrahi', 'Ortopedi'], 'tam'], ['metin', 'mesaj', 'Uygun gün ve saat', false]]],
        'harita' => 'Muratpaşa, Antalya'],
    ]],
  ],
];
