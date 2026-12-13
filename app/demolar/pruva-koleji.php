<?php
// Dinamik web sitesi (30.000 TL) · Okul örneği: veli sorularını yanıtlayan yapay zekâ asistanı, ön kayıt, duyurular, panel
$u = fn(string $p = '') => '/ornek/pruva-koleji' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
return [
  'paket' => 'dinamik', 'sektor' => 'okul',
  'ad' => 'Pruva Koleji', 'slogan' => 'Antalya',
  'aciklama' => 'Antalya’da anaokulundan liseye özel okul: kademeler, kulüpler, ön kayıt ve velilerin sorularını yanıtlayan yapay zekâ asistanı.',
  'renk' => '#14306b', 'fontlar' => ['Fraunces', 'Figtree'], 'on_yukle' => ['fraunces-latin-wght-normal.woff2', 'figtree-latin-wght-normal.woff2'],
  'logo' => '<svg class="logo-pruva" viewBox="0 0 32 32" aria-hidden="true"><path d="M4 21h24l-4 6H8z" fill="currentColor"/><path d="M16 3v16M16 4l9 13h-9" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round"/></svg><span class="logo-yazi">Pruva<small>Koleji</small></span>',
  'menu' => [['Ana sayfa', ''], ['Kademeler', 'kademeler'], ['Kulüpler', 'kulupler'], ['Duyurular', 'duyurular'], ['Ön kayıt', 'on-kayit'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Ön kayıt', 'on-kayit'],
  'alt_yazi' => 'Anaokulu, ilkokul, ortaokul ve lise tek kampüste.',
  'alt_bilgi' => [['Adres', 'Muratpaşa / Antalya'], ['Ders saatleri', '08:40–16:00'], ['Kampüs ziyareti', 'Randevuyla']],
  'asistan' => ['Merhaba, Pruva Koleji’nin asistanıyım. Kademeler, kulüpler, servis, yemek, bursluluk sınavı ya da ön kayıt hakkında sorabilirsiniz.', ['Ön kayıt nasıl yapılır?', 'Servis var mı?', 'Hangi kulüpler var?', 'Bursluluk sınavı ne zaman?']],
  'veri' => [
    'duyurular' => [
      ['tarih' => '8 Aralık 2026', 'baslik' => 'Bursluluk sınavı başvuruları açıldı', 'metin' => '4–11. sınıflar için bursluluk sınavı 14 Şubat Cumartesi 10:00’da. Başvurular ön kayıt sayfasından.'],
      ['tarih' => '1 Aralık 2026', 'baslik' => 'Kış akademisi programı', 'metin' => 'Yarıyıl tatilinde robotik, satranç ve İngilizce atölyeleri; kontenjan sınırlı.'],
      ['tarih' => '20 Kasım 2026', 'baslik' => 'Veli toplantısı takvimi', 'metin' => 'Kademelere göre veli toplantısı günleri duyuruldu; ayrıntılar K12 veli portalında.'],
    ],
    'panelAd' => 'Pruva · Panel',
  ],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'okul-kahraman', 'alt' => 'Okul kampüsü ve bahçesi', 'ust' => 'Muratpaşa · Antalya',
        'baslik' => 'Merakla öğrenen,<br><em>üreten çocuklar</em>',
        'metin' => 'Anaokulundan liseye tek kampüste İngilizce, robotik ve sanatla zenginleşen bir eğitim. Sorularınızı sağ alttaki asistana sorun.',
        'dugmeler' => [['Ön kayıt', $u('on-kayit')], ['Kademeler', $u('kademeler')]],
        'bilgi' => [['Kademeler', 'Anaokulundan liseye'], ['İngilizce', 'Anaokulundan itibaren'], ['Asistan', 'Velilere 7/24 bilgi']]],
      ['tip' => 'kartlar', 'baslik' => 'Kademelerimiz', 'ozet' => 'Her kademede küçük sınıflar ve yakın öğrenci takibi.', 'ogeler' => [
        ['gorsel' => 'okul-3', 'etiket' => '3–5 yaş', 'ad' => 'Anaokulu', 'metin' => 'Oyunla İngilizce, kodlamaya giriş ve sanat atölyeleri.', 'link' => ['Ayrıntılar', $u('kademeler')]],
        ['gorsel' => 'okul-1', 'etiket' => '1–4. sınıf', 'ad' => 'İlkokul', 'metin' => 'Okuma kültürü, matematik ve proje çalışmaları.', 'link' => ['Ayrıntılar', $u('kademeler')]],
        ['gorsel' => 'okul-2', 'etiket' => '5–12. sınıf', 'ad' => 'Ortaokul ve lise', 'metin' => 'LGS ve üniversite hazırlığı, deneme sınavları ve bireysel takip.', 'link' => ['Ayrıntılar', $u('kademeler')]]]],
      ['tip' => 'metin-gorsel', 'tema' => 'acik', 'ust' => 'Yapay zekâ asistanı', 'h' => 'Velilerin sorularını gece gündüz yanıtlar', 'metin' => "Servis güzergâhı, yemek, kulüpler, ders saatleri ya da bursluluk sınavı… Veliler sağ alttaki asistana sorar, cevap okulun kendi bilgilerinden gelir.\n\nKayıt ya da kampüs ziyareti isteyen velinin adını ve telefonunu alır, okulun kayıt ofisine iletir.", 'liste' => ['Okulun kendi bilgileriyle cevap', 'Ön kayıt ve ziyaret talebi', 'Türkçe ve İngilizce'], 'gorsel' => 'okul-1'],
      ['tip' => 'yazilar', 'baslik' => 'Duyurular', 'ozet' => 'Okuldan haberler.'],
      ['tip' => 'cta', 'baslik' => 'Duyurular bir panelden yönetiliyor', 'metin' => 'Okul yeni duyuruyu panelden ekler; ana sayfada ve duyurular sayfasında anında görünür, asistan da öğrenir. Kendiniz deneyin.', 'dugme' => ['Yönetim panelini açın', $u('panel')], 'dugme2' => ['Ön kayıt', $u('on-kayit')], 'gorsel' => 'okul-kahraman'],
    ]],
    'kademeler' => ['title' => 'Kademeler', 'bolumler' => [
      $sb('Kademeler', 'Anaokulundan liseye tek kampüs, her kademede ayrı bina ve bahçe.', 'okul-1'),
      ['tip' => 'liste', 'ogeler' => [
        ['Anaokulu (3–5 yaş)', 'Günlük İngilizce, oyunla kodlama, müzik ve sanat atölyeleri; sınıflar en çok 16 öğrenci.'],
        ['İlkokul (1–4. sınıf)', 'Okuma kültürü, problem çözme ve proje çalışmaları; haftalık İngilizce dersleri ve kulüpler.'],
        ['Ortaokul (5–8. sınıf)', 'LGS hazırlığı, düzenli deneme sınavları, robotik ve Arduino atölyeleri, ikinci yabancı dil.'],
        ['Lise (9–12. sınıf)', 'Üniversite hazırlığı 11. sınıfta başlar; bireysel ve grup etüt, rehberlik ve kariyer planlama.'],
      ]],
      ['tip' => 'sss', 'tema' => 'acik', 'baslik' => 'Velilerin sık sorduğu sorular', 'ogeler' => [
        ['Ders saatleri nedir?', 'Dersler hafta içi 08:40’ta başlar, 16:00’da biter. Ortaokul ve lisede 16:10–17:30 arası isteğe bağlı etüt vardır.'],
        ['Okul servisi var mı?', 'Antalya merkez ilçelerine (Muratpaşa, Konyaaltı, Kepez, Döşemealtı, Aksu) okul servisi var; güzergâh kayıt sırasında belirlenir.'],
        ['Yemek nasıl?', 'Kahvaltı, öğle yemeği ve ikindi ara öğünü okul mutfağında hazırlanır; aylık menü veli portalında yayımlanır. Alerjisi olan öğrenciler için ayrı menü hazırlanır.'],
        ['Öğrencinin durumunu nereden takip ederim?', 'Not, devamsızlık ve ödevler K12 veli portalından takip edilir; rehberlik servisiyle randevuyla görüşebilirsiniz.'],
        ['Hangi yabancı diller öğretiliyor?', 'İngilizce anaokulundan itibaren; ortaokulda ikinci yabancı dil olarak Almanca seçilebilir.'],
      ]],
    ]],
    'kulupler' => ['title' => 'Kulüpler', 'bolumler' => [
      $sb('Kulüpler', 'Ders dışında öğrencilerimizin seçtiği kulüp ve atölyeler.', 'okul-2'),
      ['tip' => 'ozellikler', 'ogeler' => [
        ['tarama', 'Robotik ve kodlama', 'Anaokulundan itibaren'], ['yildiz', 'STEM atölyesi', 'Tasarla, üret, sına'], ['kalkan', 'Satranç', 'Turnuva takımı'],
        ['kalp', 'Tiyatro ve drama', 'Yıl sonu gösterisi'], ['yaprak', 'Resim ve seramik', 'Sanat atölyesi'], ['saat', 'Piyano ve orkestra', 'Bireysel ve grup'],
        ['konum', 'Basketbol ve voleybol', 'Okul takımları'], ['takvim', 'Halk dansları ve bale', 'Gösteri grubu'], ['kart', 'İngilizce münazara', 'Ortaokul ve lise']]],
      ['tip' => 'galeri', 'gorseller' => [['okul-2', 'Robotik atölyesi'], ['okul-4', 'Spor salonu'], ['okul-3', 'Kütüphane']]],
    ]],
    'duyurular' => ['title' => 'Duyurular', 'bolumler' => [
      $sb('Duyurular', 'Okuldan haberler, sınav ve etkinlik takvimi.'),
      ['tip' => 'yazilar'],
    ]],
    'on-kayit' => ['title' => 'Ön kayıt', 'bolumler' => [
      $sb('Ön kayıt', 'Formu doldurun; kayıt ofisimiz sizi arayıp kampüs ziyareti ve görüşme için gün belirlesin.'),
      ['tip' => 'html', 'html' => d_form(['baslik' => 'Ön kayıt formu', 'dugme' => 'Ön kaydı gönderin', 'alanlar' => [
        ['text', 'veli', 'Veli adı soyadı', true], ['tel', 'tel', 'Telefon', true], ['text', 'ogrenci', 'Öğrencinin adı', true],
        ['secim', 'kademe', 'Başvurulan sınıf', true, ['Anaokulu', '1. sınıf', '2. sınıf', '3. sınıf', '4. sınıf', '5. sınıf', '6. sınıf', '7. sınıf', '8. sınıf', '9. sınıf', '10. sınıf', '11. sınıf']],
        ['secim', 'burs', 'Bursluluk sınavına katılmak istiyorum', false, ['Evet', 'Hayır']], ['metin', 'not', 'Eklemek istedikleriniz', false]]])],
      ['tip' => 'sss', 'ogeler' => [
        ['Bursluluk sınavı ne zaman?', '4–11. sınıflar için 14 Şubat Cumartesi 10:00’da okulumuzda yapılır.'],
        ['Kampüsü gezebilir miyim?', 'Evet, hafta içi randevuyla. Ön kayıt formunu doldurun ya da asistana yazın, sizi arayalım.'],
        ['Ücretler ne kadar?', 'Ücret ve indirimleri kayıt ofisimiz görüşmede yazılı olarak iletir.'],
      ]],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Kampüs ziyareti için randevu alın ya da formdan yazın.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Muratpaşa / Antalya'], ['saat', 'Ders saatleri', 'Hafta içi 08:40–16:00'], ['takvim', 'Kampüs ziyareti', 'Hafta içi randevuyla'], ['otopark', 'Servis', 'Antalya merkez ilçelerine okul servisi']],
        'form' => ['baslik' => 'Bize yazın', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['metin', 'mesaj', 'Mesajınız', true]]],
        'harita' => 'Muratpaşa, Antalya'],
    ]],
    'panel' => ['title' => 'Yönetim paneli', 'bolumler' => [
      $sb('Yönetim paneli', 'Okulun gördüğü ekran. Bir duyuru ekleyin; sonra ana sayfaya ve Duyurular sayfasına bakın, asistana da sorun.'),
      ['tip' => 'panel', 'tema' => 'acik', 'not' => 'Gerçek sitede panel şifreyle korunur; ön kayıtlar ve asistan konuşmaları panelde listelenir.'],
    ]],
  ],
];
