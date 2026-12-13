<?php
// Kurumsal web sitesi (20.000 TL) · Diş hekimi örneği: 5 sayfa
$u = fn(string $p = '') => '/ornek/mavi-lale-dis' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
$tedavi = [
  ['ad' => 'Genel diş hekimliği', 'ikon' => 'dis', 'metin' => 'Muayene, dolgu, diş taşı temizliği ve kanal tedavisi.'],
  ['ad' => 'İmplant', 'ikon' => 'kalkan', 'metin' => 'Eksik dişler için implant ve implant üstü protezler.'],
  ['ad' => 'Ortodonti', 'ikon' => 'tarama', 'metin' => 'Braket ve şeffaf plak tedavileri; çocuk ve yetişkin.'],
  ['ad' => 'Çocuk diş hekimliği', 'ikon' => 'cocuk', 'metin' => 'Çocuklara özel oda; koruyucu tedaviler ve ilk muayene.'],
  ['ad' => 'Estetik diş hekimliği', 'ikon' => 'yildiz', 'metin' => 'Beyazlatma, lamina ve estetik dolgular.'],
  ['ad' => 'Ağız, diş ve çene cerrahisi', 'ikon' => 'kalp', 'metin' => 'Gömülü diş çekimi ve küçük cerrahi işlemler.'],
];
return [
  'paket' => 'kurumsal', 'sektor' => 'dis',
  'ad' => 'Mavi Lale Ağız ve Diş Sağlığı Polikliniği', 'slogan' => 'Muratpaşa',
  'aciklama' => 'Muratpaşa’da ağız ve diş sağlığı polikliniği: genel diş hekimliği, implant, ortodonti, çocuk diş hekimliği ve estetik tedaviler.',
  'renk' => '#1f3f78', 'fontlar' => ['Figtree', 'Newsreader'], 'on_yukle' => ['figtree-latin-wght-normal.woff2'],
  'logo' => '<svg class="logo-lale" viewBox="0 0 32 32" aria-hidden="true"><path d="M16 29V17" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M8 6c3 2 5 2 8-2 3 4 5 4 8 2 1 7-2 12-8 12S7 13 8 6z" fill="currentColor"/></svg><span class="logo-yazi">Mavi Lale<small>Ağız ve Diş Sağlığı Polikliniği</small></span>',
  'menu' => [['Ana sayfa', ''], ['Tedaviler', 'tedaviler'], ['Kliniğimiz', 'klinigimiz'], ['Hasta rehberi', 'hasta-rehberi'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Randevu', 'iletisim'],
  'alt_yazi' => 'Beş hekim, altı tedavi odası ve çocuklar için ayrı bir oda.',
  'alt_bilgi' => [['Adres', 'Muratpaşa / Antalya'], ['Hafta içi', '09:00–19:00'], ['Cumartesi', '09:00–15:00']],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'varyant' => 'mavi', 'gorsel' => 'mavilale-kahraman', 'alt' => 'Polikliniğin karşılama alanı', 'ust' => 'Muratpaşa · Antalya',
        'baslik' => 'Bütün aile için<br><em>tek bir adres</em>',
        'metin' => 'Genel diş hekimliğinden implanta, ortodontiden çocuk diş hekimliğine kadar her tedavi aynı çatı altında.',
        'dugmeler' => [['Randevu talebi', $u('iletisim')], ['Tedaviler', $u('tedaviler')]],
        'bilgi' => [['5 hekim', 'Farklı uzmanlık alanları'], ['Dijital röntgen', 'Panoramik ve 3B'], ['Çocuk odası', 'Ayrı bekleme ve tedavi']]],
      ['tip' => 'kartlar', 'baslik' => 'Tedavilerimiz', 'ozet' => 'Tedavi planını muayeneden sonra, seçenekleri ve süreleri anlatarak yazılı olarak veriyoruz.', 'ogeler' => array_map(fn($t) => $t + ['link' => ['Ayrıntılar', $u('tedaviler')]], array_slice($tedavi, 0, 3))],
      ['tip' => 'metin-gorsel', 'tema' => 'acik', 'ust' => 'Çocuklar', 'h' => 'Çocuklar için ayrı bir oda', 'metin' => "İlk diş hekimi deneyimi, ömür boyu sürecek alışkanlıkları belirler. Bu yüzden çocuklar için ayrı bir bekleme alanı ve tedavi odamız var.\n\nİlk muayenede tedavi yapmıyoruz; önce tanışıyor, aletleri birlikte inceliyoruz.", 'dugme' => ['Çocuk diş hekimliği', $u('tedaviler')], 'gorsel' => 'mavilale-3', 'alt' => 'Çocuk tedavi köşesi'],
      ['tip' => 'cta', 'baslik' => 'Randevunuzu birkaç dakikada oluşturun', 'metin' => 'Formu doldurun, size uygun saatle hemen dönelim.', 'dugme' => ['Randevu talebi', $u('iletisim')], 'dugme2' => ['Arayın', '#']],
    ]],
    'tedaviler' => ['title' => 'Tedaviler', 'bolumler' => [
      $sb('Tedaviler', 'Polikliniğimizde uygulanan tedaviler. Her tedavi öncesinde muayene ve gerekirse röntgen yapılır.'),
      ['tip' => 'kartlar', 'ogeler' => $tedavi],
      ['tip' => 'liste', 'tema' => 'acik', 'baslik' => 'Tedavi süreci', 'ogeler' => [['1. Muayene', 'Ağız içi muayene ve gerekirse dijital röntgen.'], ['2. Plan', 'Seçenekler, süre ve ücret yazılı olarak verilir.'], ['3. Tedavi', 'Randevulu seanslar; bekleme süresi olmadan.'], ['4. Kontrol', 'Tedavi sonrası ücretsiz kontrol randevusu.']]],
    ]],
    'klinigimiz' => ['title' => 'Kliniğimiz', 'bolumler' => [
      $sb('Kliniğimiz', 'Altı tedavi odası, dijital röntgen ve sterilizasyon ünitesi.', 'mavilale-kahraman'),
      ['tip' => 'metin-gorsel', 'ust' => 'Teknoloji', 'h' => 'Dijital röntgen ve 3B görüntüleme', 'metin' => "Panoramik ve üç boyutlu (CBCT) röntgen cihazımız klinikte; başka bir merkeze gitmeniz gerekmez.\n\nDijital röntgen, geleneksel filmlere göre çok daha düşük dozla çalışır.", 'gorsel' => 'mavilale-2'],
      ['tip' => 'metin-gorsel', 'tema' => 'acik', 'ters' => true, 'ust' => 'Hijyen', 'h' => 'Her hastadan sonra sterilizasyon', 'metin' => "Bütün aletler her hastadan sonra B sınıfı otoklavda sterilize edilir ve paketlenir. Paketler hastanın önünde açılır.", 'gorsel' => 'mavilale-1'],
      ['tip' => 'galeri', 'baslik' => 'Kliniğimizden', 'gorseller' => [['mavilale-kahraman', 'Karşılama'], ['mavilale-1', 'Tedavi odası'], ['mavilale-2', 'Röntgen'], ['mavilale-3', 'Çocuk odası'], ['mavilale-4', 'Görüşme odası']]],
    ]],
    'hasta-rehberi' => ['title' => 'Hasta rehberi', 'bolumler' => [
      $sb('Hasta rehberi', 'Randevu, ödeme ve tedavi sonrası bakımla ilgili sık sorulanlar.'),
      ['tip' => 'sss', 'ogeler' => [
        ['Randevumu nasıl alırım?', 'İletişim sayfasındaki formu doldurabilir, WhatsApp’tan yazabilir ya da arayabilirsiniz. Size uygun saati birlikte belirleriz.'],
        ['İlk muayenede ne yapılıyor?', 'Ağız içi muayene ve gerekiyorsa röntgen. Ardından tedavi seçeneklerini ve sürelerini anlatıyor, yazılı bir plan veriyoruz.'],
        ['Özel sigortalarla anlaşmanız var mı?', 'Birçok özel sağlık sigortasıyla çalışıyoruz. Randevu alırken sigortanızı söylerseniz kapsamı önceden kontrol ederiz.'],
        ['Ödemeyi taksitle yapabilir miyim?', 'Kredi kartına taksit seçeneklerimiz var; ayrıntıları tedavi planıyla birlikte paylaşıyoruz.'],
        ['Diş çekiminden sonra nelere dikkat etmeliyim?', "İlk iki saat bir şey yemeyin, ilk gün sıcak içecek ve sigaradan uzak durun, çekim bölgesini çalkalamayın.\n\nKanama ya da şişlik geçmezse bizi arayın."],
        ['Çocuğumu ilk kez ne zaman getirmeliyim?', 'İlk dişler çıktıktan sonra, genellikle bir yaş civarında bir tanışma muayenesi öneriyoruz.'],
      ]],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('Randevu ve iletişim', 'Formu doldurun; hekim ve saat seçeneklerini size telefonla iletelim.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Muratpaşa / Antalya'], ['saat', 'Çalışma saatleri', 'Hafta içi 09:00–19:00, Cumartesi 09:00–15:00'], ['otopark', 'Otopark', 'Binanın önünde, hastalarımıza ücretsiz']],
        'form' => ['baslik' => 'Randevu talebi', 'dugme' => 'Talebi gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['secim', 'tedavi', 'Tedavi', false, ['Muayene', 'Diş taşı temizliği', 'Dolgu', 'Kanal tedavisi', 'İmplant', 'Ortodonti', 'Çocuk diş hekimliği', 'Estetik']], ['secim', 'zaman', 'Size uygun zaman', false, ['Sabah', 'Öğleden sonra', 'Akşamüstü', 'Cumartesi']], ['metin', 'not', 'Şikâyetiniz ya da notunuz', false]]],
        'harita' => 'Muratpaşa, Antalya'],
    ]],
  ],
];
