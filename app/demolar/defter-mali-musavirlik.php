<?php
// Kurumsal web sitesi (20.000 TL) · Muhasebe bürosu örneği: 6 sayfa. Fiyat ve referans yok.
$u = fn(string $p = '') => '/ornek/defter-mali-musavirlik' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
return [
  'paket' => 'kurumsal', 'sektor' => 'muhasebe',
  'ad' => 'Defter Mali Müşavirlik', 'slogan' => 'Muratpaşa',
  'aciklama' => 'Antalya’da mali müşavirlik: muhasebe, vergi, bordro, şirket kuruluşu ve turizm işletmelerine danışmanlık.',
  'renk' => '#23403a', 'fontlar' => ['Newsreader', 'Inter Tight'], 'on_yukle' => ['newsreader-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi">Defter<small>mali müşavirlik</small></span>',
  'menu' => [['Ana sayfa', ''], ['Hizmetler', 'hizmetler'], ['Yeni iş kuracaklar', 'yeni-is'], ['Vergi takvimi', 'takvim'], ['Hakkımızda', 'hakkimizda'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Bize ulaşın', 'iletisim'],
  'alt_yazi' => 'Muhasebe, vergi ve bordro hizmetleri.',
  'alt_bilgi' => [['Adres', 'Muratpaşa / Antalya'], ['Hafta içi', '08:30–18:00'], ['Cumartesi', '09:30–13:00']],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'muhasebe-k2', 'alt' => 'Toplantı masası', 'ust' => 'Muratpaşa · Antalya',
        'baslik' => 'Rakamlarınızı<br><em>birlikte okuyalım</em>',
        'metin' => 'Her ay beyannamelerinizi hazırlamakla kalmıyor, işinizin gelir-gider tablosunu sizinle konuşuyoruz.',
        'dugmeler' => [['Hizmetler', $u('hizmetler')], ['Bize ulaşın', $u('iletisim')]],
        'bilgi' => [['Mükellef', 'Esnaf, serbest meslek, şirket'], ['Sektör', 'Turizm, ticaret, hizmet'], ['Diller', 'Türkçe, İngilizce']]],
      ['tip' => 'kartlar', 'baslik' => 'Neler yapıyoruz', 'ogeler' => [
        ['gorsel' => 'muhasebe-k3', 'ad' => 'Muhasebe ve beyanname', 'metin' => 'Defter tutma, KDV, muhtasar, gelir ve kurumlar vergisi.', 'link' => ['Ayrıntılar', $u('hizmetler')]],
        ['gorsel' => 'muhasebe-1', 'ad' => 'Bordro ve SGK', 'metin' => 'Personel girişi, çıkışı, aylık bordro ve bildirgeler.', 'link' => ['Ayrıntılar', $u('hizmetler')]],
        ['gorsel' => 'muhasebe-2', 'ad' => 'Şirket kuruluşu', 'metin' => 'Şahıs, limited ve anonim şirket kuruluşu.', 'link' => ['Yeni iş kuracaklar', $u('yeni-is')]]]],
      ['tip' => 'metin-gorsel', 'tema' => 'acik', 'ust' => 'Evrak', 'h' => 'Evrak için büroya gelmeyin', 'metin' => "Faturalarınızı ve belgelerinizi e-posta ya da WhatsApp’tan gönderebilirsiniz. Her ayın başında eksik evrak listesini size biz iletiriz.", 'dugme' => ['Vergi takvimi', $u('takvim')], 'gorsel' => 'muhasebe-k1'],
    ]],
    'hizmetler' => ['title' => 'Hizmetler', 'bolumler' => [
      $sb('Hizmetler', 'Mükellef türünüze göre.', 'muhasebe-k3'),
      ['tip' => 'liste', 'ogeler' => [['Defter tutma', 'İşletme hesabı ve bilanço esasına göre defter, e-defter.'], ['Beyannameler', 'KDV, muhtasar ve prim hizmet, geçici vergi, yıllık gelir ve kurumlar vergisi.'], ['Bordro ve SGK', 'İşe giriş-çıkış bildirgeleri, aylık bordro, teşvik takibi.'], ['E-dönüşüm', 'E-fatura, e-arşiv ve e-defter geçişi.'], ['Turizm işletmeleri', 'Otel, pansiyon ve acenteler için konaklama vergisi ve sezonluk personel.'], ['Danışmanlık', 'Vergi incelemesine hazırlık, teşvik ve hibe başvuruları.']]],
    ]],
    'yeni-is' => ['title' => 'Yeni iş kuracaklar', 'bolumler' => [
      $sb('Yeni iş kuracaklar', 'Şahıs işletmesi mi, şirket mi? İlk görüşmede birlikte karar verelim.', 'muhasebe-2'),
      ['tip' => 'liste', 'ogeler' => [['1. Ön görüşme', 'İşinizi, ortaklık durumunu ve beklenen ciroyu konuşuruz.'], ['2. Şirket türü', 'Şahıs, limited ya da anonim şirket seçenekleri.'], ['3. Kuruluş işlemleri', 'Vergi dairesi, ticaret sicili, oda kaydı ve SGK işyeri tescili.'], ['4. E-dönüşüm', 'Gerekiyorsa e-fatura ve e-defter başvurusu.'], ['5. İlk ay', 'Fatura düzeni ve evrak gönderimini birlikte kurarız.']]],
    ]],
    'takvim' => ['title' => 'Vergi takvimi', 'bolumler' => [
      $sb('Vergi takvimi', 'Sık karşılaşılan beyanname tarihleri. Son gün resmî tatile denk gelirse süre izleyen ilk iş günü biter.'),
      ['tip' => 'liste', 'tema' => 'acik', 'ogeler' => [['Muhtasar ve prim hizmet beyannamesi', 'İzleyen ayın 26’sı'], ['KDV beyannamesi', 'İzleyen ayın 28’i'], ['Yıllık gelir vergisi beyannamesi', '1–31 Mart'], ['Kurumlar vergisi beyannamesi', '1–30 Nisan'], ['Konaklama vergisi', 'İzleyen ayın 26’sı']]],
    ]],
    'hakkimizda' => ['title' => 'Hakkımızda', 'bolumler' => [
      $sb('Hakkımızda', 'Muratpaşa’da bir mali müşavirlik bürosu.'),
      ['tip' => 'metin-gorsel', 'ust' => 'Biz', 'h' => 'Her mükellefin bir sorumlusu var', 'metin' => "Büromuz serbest muhasebeci mali müşavir yönetiminde çalışır. Her mükellefimizin işini takip eden bir sorumlu ekip arkadaşı vardır; sorunuzu kime soracağınızı bilirsiniz.", 'gorsel' => 'muhasebe-k1'],
      ['tip' => 'ozellikler', 'tema' => 'acik', 'ogeler' => [['takvim', 'Aylık hatırlatma', 'Eksik evrak listesi'], ['kart', 'Gelir-gider özeti', 'Her ay'], ['kalkan', 'Gizlilik', 'Bilgileriniz yalnız işiniz için']]],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Formu doldurun, sizi arayalım.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Muratpaşa / Antalya'], ['saat', 'Çalışma saatleri', 'Hafta içi 08:30–18:00, Cumartesi 09:30–13:00'], ['whatsapp', 'WhatsApp', 'Evrak ve sorular']],
        'form' => ['baslik' => 'Bize yazın', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['secim', 'tur', 'Mükellef türü', false, ['Henüz kurmadım', 'Şahıs işletmesi', 'Serbest meslek', 'Limited şirket', 'Anonim şirket'], 'tam'], ['metin', 'mesaj', 'Mesajınız', false]]],
        'harita' => 'Muratpaşa, Antalya'],
    ]],
  ],
];
