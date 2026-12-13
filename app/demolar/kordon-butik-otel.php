<?php
// Kurumsal web sitesi (20.000 TL) · Otel örneği: 6 sayfa
$sb = fn(string $b, string $m, string $g) => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
$iletisimBolum = ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Konyaaltı Sahili, Antalya'], ['telefon', 'Resepsiyon', '24 saat açık'], ['havaalani', 'Havalimanı', 'Araçla yaklaşık 25 dakika']],
  'form' => ['baslik' => 'Rezervasyon talebi', 'dugme' => 'Talebi gönderin', 'alanlar' => [
    ['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true],
    ['date', 'giris', 'Giriş tarihi', true], ['date', 'cikis', 'Çıkış tarihi', true],
    ['secim', 'oda', 'Oda', false, ['Fark etmez', 'Deniz manzaralı oda', 'Balkonlu süit', 'Aile odası']], ['secim', 'kisi', 'Kişi', false, ['1', '2', '3', '4']],
    ['metin', 'not', 'Eklemek istedikleriniz', false]]],
  'harita' => 'Konyaaltı Plajı, Antalya'];
$odalar = [
  ['ad' => 'Deniz manzaralı oda', 'gorsel' => 'kordon-1', 'metin' => '28 m², Fransız balkonlu; yataktan denizi görürsünüz.', 'ozellik' => ['2 kişi', 'King yatak', 'Deniz manzarası']],
  ['ad' => 'Balkonlu süit', 'gorsel' => 'kordon-kahraman', 'metin' => '42 m², oturma bölümü ve geniş balkon; Toroslar’a karşı gün batımı.', 'ozellik' => ['2–3 kişi', 'Oturma alanı', 'Geniş balkon']],
  ['ad' => 'Aile odası', 'gorsel' => 'kordon-5', 'metin' => '36 m², iki ayrı yatak alanı; çocuklu aileler için.', 'ozellik' => ['4 kişi', 'İki yatak alanı', 'Şehir manzarası']],
];
return [
  'paket' => 'kurumsal', 'sektor' => 'otel',
  'ad' => 'Kordon Butik Otel', 'slogan' => 'Konyaaltı',
  'aciklama' => 'Konyaaltı sahilinde 18 odalı butik otel: deniz manzaralı odalar, çatı havuzu, hamam ve teras restoran.',
  'renk' => '#14232f', 'fontlar' => ['Cormorant Garamond', 'Inter Tight'], 'on_yukle' => ['cormorant-garamond-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi"><b>Kordon</b><small>Butik Otel · Konyaaltı</small></span>',
  'menu' => [['Ana sayfa', ''], ['Odalar', 'odalar'], ['Olanaklar', 'olanaklar'], ['Galeri', 'galeri'], ['Hakkımızda', 'hakkimizda'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Rezervasyon', 'iletisim'],
  'alt_yazi' => 'Konyaaltı sahilinde, denize yüz adım uzaklıkta 18 oda.',
  'alt_bilgi' => [['Adres', 'Konyaaltı Sahili, Antalya'], ['Resepsiyon', '24 saat'], ['Giriş · Çıkış', '14:00 · 12:00']],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'kordon-kahraman', 'alt' => 'Çatı terasında havuz ve Konyaaltı manzarası', 'ust' => 'Konyaaltı · Antalya',
        'baslik' => 'Denize yüz adım,<br><em>Toroslar’a karşı</em>',
        'metin' => 'On sekiz odalı butik otelimizde sabah kahvesi denize karşı, akşam yemeği çatı terasında.',
        'dugmeler' => [['Rezervasyon talebi', '/ornek/kordon-butik-otel/iletisim'], ['Odaları görün', '/ornek/kordon-butik-otel/odalar']],
        'bilgi' => [['18 oda', 'Hepsi deniz ya da dağ manzaralı'], ['Çatı havuzu', 'Mayıs–Ekim'], ['Plaja', '1 dakika']]],
      ['tip' => 'metin-gorsel', 'ust' => 'Hoş geldiniz', 'h' => 'Büyük otellerin kalabalığından uzak, sahilin tam ortasında',
        'metin' => "Kordon, Konyaaltı sahil yolunda 1970’lerden kalma bir apartmanın baştan sona yenilenmesiyle açıldı. On sekiz oda, bir çatı terası ve sokağa açılan küçük bir lobi.\n\nMisafirlerimizin çoğu ikinci kez geliyor. Bunu büyük bir otelin sunamayacağı şeye borçluyuz: sizi tanıyan bir ekip.",
        'dugme' => ['Hikâyemiz', '/ornek/kordon-butik-otel/hakkimizda'], 'gorsel' => 'kordon-1', 'alt' => 'Deniz manzaralı oda'],
      ['tip' => 'kartlar', 'tema' => 'acik', 'baslik' => 'Odalar', 'ozet' => 'Üç oda tipi; hepsinde yalıtımlı pencere, yüksek kaliteli yatak ve yağmur duşu.',
        'ogeler' => array_map(fn($o) => $o + ['link' => ['Ayrıntılar', '/ornek/kordon-butik-otel/odalar']], $odalar)],
      ['tip' => 'ozellikler', 'baslik' => 'Konaklamanıza dahil', 'ogeler' => [['kahvalti', 'Açık büfe kahvaltı', 'Çatı terasında 07:30–10:30'], ['havuz', 'Çatı havuzu', 'Mayıs–Ekim arası'], ['spa', 'Hamam', 'Misafirlerimize ücretsiz'], ['wifi', 'Hızlı internet', 'Odalarda ve terasta'], ['deniz', 'Plaj havlusu ve şezlong', 'Karşıdaki plajda'], ['otopark', 'Otopark', 'Ücretsiz, otelin altında']]],
      ['tip' => 'cta', 'baslik' => 'Tarihlerinizi yazın, size en uygun odayı söyleyelim', 'metin' => 'Rezervasyon taleplerine aynı gün içinde dönüş yapıyoruz.', 'dugme' => ['Rezervasyon talebi', '/ornek/kordon-butik-otel/iletisim'], 'dugme2' => ['Arayın', '#'], 'gorsel' => 'kordon-4'],
    ]],
    'odalar' => ['title' => 'Odalar', 'bolumler' => [
      $sb('Odalar', 'On sekiz oda, üç tip. Hepsinde klima, minibar, kasa, yağmur duşu ve ücretsiz internet var.', 'kordon-1'),
      ['tip' => 'kartlar', 'ogeler' => $odalar, 'alt' => 'Fiyatlar sezona ve konaklama süresine göre değişir; rezervasyon talebinize yazılı teklifle dönüyoruz.'],
      ['tip' => 'ozellikler', 'tema' => 'acik', 'baslik' => 'Her odada', 'ogeler' => [['klima', 'Klima', 'Sessiz, ayrı kontrollü'], ['wifi', 'İnternet', 'Ücretsiz, hızlı'], ['kahve', 'Kahve köşesi', 'Kapsül kahve ve çay'], ['kalkan', 'Kasa', 'Dizüstü bilgisayar sığar'], ['yildiz', 'Kaliteli yatak', 'Pamuklu nevresim'], ['spa', 'Banyo ürünleri', 'Doğal, yerel üretim']]],
      ['tip' => 'cta', 'baslik' => 'Hangi oda size uygun?', 'dugme' => ['Rezervasyon talebi', '/ornek/kordon-butik-otel/iletisim'], 'dugme2' => ['WhatsApp', '#']],
    ]],
    'olanaklar' => ['title' => 'Olanaklar', 'bolumler' => [
      $sb('Olanaklar', 'Çatı havuzu, hamam ve teras restoran; hepsi otel misafirlerine ayrılmış.', 'kordon-3'),
      ['tip' => 'metin-gorsel', 'ust' => 'Çatı', 'h' => 'Havuz ve teras', 'metin' => "Çatı katındaki havuz Mayıs–Ekim arası açık. Sabahları kahvaltı, akşamları gün batımı burada.\n\nŞezlong sayısı oda sayısı kadar; yer kapma telaşı yok.", 'gorsel' => 'kordon-kahraman'],
      ['tip' => 'metin-gorsel', 'tema' => 'acik', 'ters' => true, 'ust' => 'Hamam', 'h' => 'Mermer hamam', 'metin' => "Bodrum katta, misafirlerimize ücretsiz bir hamam. Kese ve köpük masajı için resepsiyondan randevu alabilirsiniz.", 'gorsel' => 'kordon-3'],
      ['tip' => 'metin-gorsel', 'ust' => 'Restoran', 'h' => 'Teras restoran', 'metin' => "Akşamları denize bakan terasta Akdeniz mutfağı. Otel dışından misafirler için de açık; rezervasyonla.", 'gorsel' => 'kordon-4'],
    ]],
    'galeri' => ['title' => 'Galeri', 'bolumler' => [
      $sb('Galeri', 'Otelden ve çevreden kareler.', ''),
      ['tip' => 'galeri', 'gorseller' => [['kordon-kahraman', 'Çatı havuzu'], ['kordon-1', 'Deniz manzaralı oda'], ['kordon-4', 'Teras restoran'], ['kordon-2', 'Lobi'], ['kordon-3', 'Hamam'], ['kordon-5', 'Aile odası']]],
    ]],
    'hakkimizda' => ['title' => 'Hakkımızda', 'bolumler' => [
      $sb('Hakkımızda', 'Konyaaltı’nda bir aile işletmesi.', 'kordon-2'),
      ['tip' => 'metin-gorsel', 'ust' => 'Hikâyemiz', 'h' => 'Eski bir apartmandan on sekiz odalı bir otele', 'metin' => "Binamız 1970’lerde sahil yolunda yapılan ilk apartmanlardan biri. Yıkmak yerine yenilemeyi seçtik: eski mozaik merdivenler ve ahşap korkuluklar duruyor.\n\nBugün otelin her işini aynı ekip yürütüyor: resepsiyonda sizi karşılayan, kahvaltıda kahvenizi hatırlayan aynı insanlar.", 'gorsel' => 'kordon-2'],
      ['tip' => 'alinti', 'tema' => 'acik', 'metin' => 'Küçük bir otelde her misafir bir isimdir, oda numarası değil.', 'kim' => 'Kordon ekibi'],
      ['tip' => 'ozellikler', 'baslik' => 'Sürdürülebilirlik', 'ogeler' => [['yaprak', 'Güneş enerjisi', 'Sıcak suyun çoğu çatıdaki panellerden'], ['deniz', 'Plastiksiz odalar', 'Cam şişe, dolum ürünleri'], ['kahvalti', 'Yerel ürün', 'Kahvaltıda Antalya üreticileri']]],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim ve rezervasyon', 'Formu doldurun ya da WhatsApp’tan yazın; aynı gün içinde dönüş yapıyoruz.', ''),
      $iletisimBolum,
    ]],
  ],
];
