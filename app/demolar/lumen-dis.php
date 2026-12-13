<?php
// Dinamik web sitesi (30.000 TL) · Diş hekimi örneği: online randevu ve duyurular yönetim panelinden
$u = fn(string $p = '') => '/ornek/lumen-dis' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
return [
  'paket' => 'dinamik', 'sektor' => 'dis',
  'ad' => 'Lumen Diş Kliniği', 'slogan' => 'Lara',
  'aciklama' => 'Lara’da diş kliniği: online randevu, dijital gülüş tasarımı, implant ve estetik diş hekimliği.',
  'renk' => '#0e3b43', 'fontlar' => ['Bodoni Moda', 'Outfit'], 'on_yukle' => ['bodoni-moda-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi">LUMEN<small>diş kliniği</small></span>',
  'menu' => [['Ana sayfa', ''], ['Tedaviler', 'tedaviler'], ['Online randevu', 'randevu'], ['Duyurular', 'duyurular'], ['Kliniğimiz', 'klinigimiz'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Randevu alın', 'randevu'],
  'alt_yazi' => 'Dijital diş hekimliği, sakin bir ortam ve dakik randevular.',
  'alt_bilgi' => [['Adres', 'Lara, Muratpaşa / Antalya'], ['Hafta içi', '09:00–19:00'], ['Online randevu', '7/24']],
  'asistan' => ['Merhaba! Lumen Diş Kliniği’nin asistanıyım. Tedaviler, çalışma saatleri ya da randevu hakkında yardımcı olabilirim.', ['Randevu almak istiyorum', 'Çalışma saatleri', 'İmplant hakkında', 'Otopark var mı?']],
  'veri' => [
    'islemler' => [['Muayene ve kontrol', 30], ['Diş taşı temizliği', 45], ['Dolgu', 45], ['Kanal tedavisi', 60], ['Beyazlatma', 60], ['İmplant görüşmesi', 30]],
    'calisma' => ['09:00', '19:00'], 'kapaliGunler' => [0],
    'duyurular' => [
      ['tarih' => '2 Aralık 2026', 'baslik' => 'Cumartesi randevuları başladı', 'metin' => 'Aralık ayından itibaren cumartesi günleri de 09:00–14:00 arası randevu veriyoruz.'],
      ['tarih' => '18 Kasım 2026', 'baslik' => 'Diş fırçası nasıl seçilir?', 'metin' => 'Sert fırça diş etine zarar verebilir. Yumuşak ya da orta sertlikte, küçük başlı bir fırça çoğu kişi için en iyisidir.'],
      ['tarih' => '4 Kasım 2026', 'baslik' => 'Ağız içi tarayıcıya geçtik', 'metin' => 'Ölçü artık macunla değil dijital tarayıcıyla alınıyor; birkaç dakika sürüyor ve bulantı yapmıyor.'],
    ],
    'panelAd' => 'Lumen · Panel',
  ],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'varyant' => 'cerceve', 'gorsel' => 'lumen-kahraman', 'alt' => 'Aydınlık, ahşap detaylı tedavi odası', 'ust' => 'Lara · Antalya',
        'baslik' => 'Sakin bir klinik,<br><em>dakik bir randevu</em>',
        'metin' => 'Müsait saatleri görün, randevunuzu bir dakikada kendiniz oluşturun.',
        'dugmeler' => [['Online randevu', $u('randevu')], ['Tedaviler', $u('tedaviler')]],
        'bilgi' => [['Online randevu', 'Gece gündüz'], ['Dijital ölçü', 'Macunsuz'], ['Hatırlatma', 'SMS ile bir gün önce']]],
      ['tip' => 'liste', 'baslik' => 'Neler yapıyoruz', 'ozet' => 'Muayeneden implanta kadar; tedavi planı ve ücreti muayeneden sonra yazılı verilir.', 'ogeler' => [['Genel diş hekimliği', 'Muayene, temizlik, dolgu ve kanal tedavisi.'], ['Dijital gülüş tasarımı', 'Tedaviden önce sonucu ekranda birlikte görüyoruz.'], ['İmplant', '3B görüntüleme ile planlanan implant tedavisi.'], ['Estetik', 'Beyazlatma, lamina ve porselen kronlar.']]],
      ['tip' => 'metin-gorsel', 'tema' => 'acik', 'ust' => 'Dijital', 'h' => 'Ölçü artık macunla değil, tarayıcıyla', 'metin' => "Ağız içi tarayıcımız dişlerinizin üç boyutlu modelini birkaç dakikada çıkarır. Kronlar ve plaklar kliniğimizdeki laboratuvarda üretilir.\n\nBu sayede birçok tedavi daha az seansta biter.", 'gorsel' => 'lumen-2', 'gorsel2' => 'lumen-4'],
      ['tip' => 'yazilar', 'baslik' => 'Duyurular', 'ozet' => 'Klinikten haberler ve kısa bilgiler.'],
      ['tip' => 'cta', 'baslik' => 'Bu sitenin randevu takvimi ve duyuruları bir panelden yönetiliyor', 'metin' => 'Klinik çalışma saatlerini, kapalı günleri ve duyuruları panelden değiştirir; site anında güncellenir. Kendiniz deneyin.', 'dugme' => ['Yönetim panelini açın', $u('panel')], 'dugme2' => ['Online randevu', $u('randevu')], 'gorsel' => 'lumen-3'],
    ]],
    'tedaviler' => ['title' => 'Tedaviler', 'bolumler' => [
      $sb('Tedaviler', 'Her tedavi öncesinde muayene ve gerekirse dijital görüntüleme yapılır.', 'lumen-1'),
      ['tip' => 'kartlar', 'ogeler' => [
        ['ad' => 'Muayene ve temizlik', 'ikon' => 'dis', 'metin' => 'Altı ayda bir kontrol, diş taşı temizliği ve cilalama.', 'link' => ['Randevu alın', $u('randevu')]],
        ['ad' => 'Dolgu ve kanal', 'ikon' => 'kalkan', 'metin' => 'Diş rengi dolgular; döner aletlerle kanal tedavisi.', 'link' => ['Randevu alın', $u('randevu')]],
        ['ad' => 'İmplant', 'ikon' => 'tarama', 'metin' => '3B tomografi ile planlama, rehberli cerrahi.', 'link' => ['Randevu alın', $u('randevu')]],
        ['ad' => 'Dijital gülüş tasarımı', 'ikon' => 'yildiz', 'metin' => 'Sonucu tedaviden önce ekranda görün.', 'link' => ['Randevu alın', $u('randevu')]],
        ['ad' => 'Beyazlatma', 'ikon' => 'kalp', 'metin' => 'Klinikte ya da evde, kontrollü beyazlatma.', 'link' => ['Randevu alın', $u('randevu')]],
        ['ad' => 'Şeffaf plak', 'ikon' => 'yaprak', 'metin' => 'Tel kullanmadan diş düzeltme.', 'link' => ['Randevu alın', $u('randevu')]],
      ]],
    ]],
    'randevu' => ['title' => 'Online randevu', 'bolumler' => [
      $sb('Online randevu', 'İşlemi, günü ve saati seçin; randevunuz hemen oluşturulsun. Dolu saatler gri görünür.'),
      ['tip' => 'randevu', 'tema' => 'acik'],
    ]],
    'duyurular' => ['title' => 'Duyurular', 'bolumler' => [
      $sb('Duyurular', 'Klinikten haberler, çalışma saatleri ve ağız sağlığıyla ilgili kısa bilgiler.'),
      ['tip' => 'yazilar'],
    ]],
    'klinigimiz' => ['title' => 'Kliniğimiz', 'bolumler' => [
      $sb('Kliniğimiz', 'Üç tedavi odası, dijital laboratuvar ve bekleme salonu yerine bir dinlenme alanı.', 'lumen-kahraman'),
      ['tip' => 'metin-gorsel', 'ust' => 'Dinlenme alanı', 'h' => 'Beklemek zorunda kalmayın', 'metin' => "Randevuları dakik tutuyoruz. Erken geldiyseniz dinlenme alanımızda bir kahve için.", 'gorsel' => 'lumen-3'],
      ['tip' => 'galeri', 'tema' => 'acik', 'baslik' => 'Kliniğimizden', 'gorseller' => [['lumen-kahraman', 'Tedavi odası'], ['lumen-1', 'Tedavi odası'], ['lumen-2', 'Ağız içi tarayıcı'], ['lumen-4', 'Laboratuvar'], ['lumen-3', 'Dinlenme alanı']]],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Randevu için online randevu sayfasını, diğer sorularınız için formu kullanabilirsiniz.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Lara, Muratpaşa / Antalya'], ['saat', 'Çalışma saatleri', 'Hafta içi 09:00–19:00, Cumartesi 09:00–14:00'], ['takvim', 'Online randevu', '<a href="' . $u('randevu') . '">Müsait saatleri görün</a>']],
        'form' => ['baslik' => 'Bize yazın', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['metin', 'mesaj', 'Mesajınız', true]]],
        'harita' => 'Lara, Muratpaşa, Antalya'],
    ]],
    'panel' => ['title' => 'Yönetim paneli', 'bolumler' => [
      $sb('Yönetim paneli', 'Kliniğin gördüğü ekran. Çalışma saatini değiştirin, bir günü kapatın ya da duyuru ekleyin; sonra Online randevu ve Duyurular sayfalarına bakın.'),
      ['tip' => 'panel', 'tema' => 'acik', 'not' => 'Gerçek sitede panel şifreyle korunur, randevular kliniğin takvimine ve WhatsApp’ına düşer.'],
    ]],
  ],
];
