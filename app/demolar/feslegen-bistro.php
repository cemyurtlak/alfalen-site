<?php
// Kurumsal web sitesi (20.000 TL) · Restoran örneği: 6 sayfa
$u = fn(string $p = '') => '/ornek/feslegen-bistro' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
$menu = [
  ['Başlangıçlar', [['Burrata', '360 ₺', 'Domates, fesleğen yağı, ekşi maya ekmek'], ['Mevsim salatası', '280 ₺', 'Bahçe yeşillikleri, keçi peyniri, ceviz'], ['Bruschetta', '220 ₺', 'Közlenmiş biber ve ezilmiş domates'], ['Günün çorbası', '180 ₺', 'Garsonunuza sorun']]],
  ['Makarnalar', [['Tagliatelle pomodoro', '380 ₺', 'Ev yapımı makarna, San Marzano domates, fesleğen'], ['Pesto linguine', '400 ₺', 'Fesleğen, çam fıstığı, parmesan'], ['Mantarlı risotto', '440 ₺', 'Kestane mantarı, parmesan, kekik'], ['Karidesli spaghetti', '520 ₺', 'Sarımsak, pul biber, limon kabuğu']]],
  ['Ana yemekler', [['Fırın levrek', '620 ₺', 'Patates püresi, kapari sos'], ['Tavuk göğsü', '460 ₺', 'Ot marinesi, közlenmiş sebze'], ['Dana bonfile', '880 ₺', 'Biberli sos, fırın patates']]],
  ['Tatlılar', [['Tiramisu', '240 ₺', 'Her gün taze hazırlanır'], ['Limonlu tart', '220 ₺', 'Kavrulmuş beze ile'], ['Dondurma', '160 ₺', 'İki top, günün çeşitleri']]],
];
return [
  'paket' => 'kurumsal', 'sektor' => 'restoran',
  'ad' => 'Fesleğen Bistro', 'slogan' => 'Lara',
  'aciklama' => 'Lara’da ev yapımı makarna, mevsim mutfağı ve bahçe terası. Rezervasyon ve özel günler için bize yazın.',
  'renk' => '#2f5d3a', 'fontlar' => ['DM Serif Display', 'Manrope'], 'on_yukle' => ['dm-serif-display-latin-400-normal.woff2'],
  'logo' => '<svg class="logo-yaprak" viewBox="0 0 32 32" aria-hidden="true"><path d="M16 29V14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M16 15c-6 0-10-4-10-11 7 0 10 4 10 11zM16 20c6 0 10-4 10-10-7 0-10 4-10 10z" fill="currentColor"/></svg><span class="logo-yazi">Fesleğen<small>bistro · Lara</small></span>',
  'menu' => [['Ana sayfa', ''], ['Menü', 'menu'], ['Hakkımızda', 'hakkimizda'], ['Özel günler', 'ozel-gunler'], ['Galeri', 'galeri'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Masa ayırtın', 'iletisim'],
  'alt_yazi' => 'Ev yapımı makarna, mevsimin sebzesi ve bahçede uzun akşamlar.',
  'alt_bilgi' => [['Adres', 'Lara, Muratpaşa / Antalya'], ['Açık', 'Salı–Pazar 12:00–23:00'], ['Pazartesi', 'Kapalı']],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'varyant' => 'kart', 'gorsel' => 'feslegen-kahraman', 'alt' => 'Bitkilerle dolu aydınlık bistro salonu', 'ust' => 'Lara · Antalya',
        'baslik' => 'Makarnamız her sabah <em>burada</em> açılıyor',
        'metin' => 'Mevsimin sebzesi, ev yapımı makarna ve bahçede uzun akşamlar. Öğle ve akşam açığız.',
        'dugmeler' => [['Masa ayırtın', $u('iletisim')], ['Menüye bakın', $u('menu')]]],
      ['tip' => 'kartlar', 'baslik' => 'Bu hafta sevilenler', 'ozet' => 'Menünün tamamı mevsime göre değişir; bunlar hiç eksik olmayanlar.',
        'ogeler' => [
          ['ad' => 'Tagliatelle pomodoro', 'gorsel' => 'feslegen-1', 'metin' => 'Ev yapımı makarna, San Marzano domates ve bahçemizden fesleğen.', 'fiyat' => '380 ₺'],
          ['ad' => 'Mantarlı risotto', 'gorsel' => 'feslegen-2', 'metin' => 'Kestane mantarı, yıllanmış parmesan ve kekik.', 'fiyat' => '440 ₺'],
          ['ad' => 'Tiramisu', 'gorsel' => 'feslegen-3', 'metin' => 'Her gün taze, kahvesi bizden.', 'fiyat' => '240 ₺'],
        ]],
      ['tip' => 'metin-gorsel', 'tema' => 'acik', 'ust' => 'Bahçe', 'h' => 'Akşamları bahçede', 'metin' => "Nisan’dan Ekim’e kadar akşamları arka bahçemizi açıyoruz: limon ağaçlarının altında yirmi masa.\n\nHafta sonu akşamları bahçe çabuk doluyor; rezervasyon yapmanızı öneririz.", 'dugme' => ['Masa ayırtın', $u('iletisim')], 'gorsel' => 'feslegen-4', 'alt' => 'Işıklarla süslü bahçe terası'],
      ['tip' => 'cta', 'baslik' => 'Doğum günü, nişan ya da iş yemeği mi?', 'metin' => 'Otuz kişiye kadar özel menülerle ağırlıyoruz.', 'dugme' => ['Özel günler', $u('ozel-gunler')]],
    ]],
    'menu' => ['title' => 'Menü', 'bolumler' => [
      $sb('Menü', 'Mevsime göre değişen kısa bir menü. Glütensiz makarna her gün var; garsonunuza sorun.'),
      ['tip' => 'menu', 'kategoriler' => $menu, 'not' => 'Fiyatlara KDV dahildir. Alerjiniz varsa lütfen sipariş verirken belirtin.'],
    ]],
    'hakkimizda' => ['title' => 'Hakkımızda', 'bolumler' => [
      $sb('Hakkımızda', 'Küçük bir mutfak, kısa bir menü.', 'feslegen-kahraman'),
      ['tip' => 'metin-gorsel', 'ust' => 'Mutfak', 'h' => 'Makarna makinesi sabah yedide çalışmaya başlar', 'metin' => "Fesleğen’i bir aşçı ve bir pastacı birlikte açtı. Menüyü kısa tutuyoruz ki her tabağı her gün aynı özenle hazırlayabilelim.\n\nSebzeyi Antalya’daki küçük üreticilerden, unu taş değirmenden alıyoruz. Fesleğen ise arka bahçeden.", 'gorsel' => 'feslegen-1'],
      ['tip' => 'ozellikler', 'tema' => 'acik', 'baslik' => 'Neye önem veriyoruz', 'ogeler' => [['yaprak', 'Mevsim', 'Menü her ay değişir'], ['ates', 'Ev yapımı', 'Makarna, ekmek, tatlı'], ['kalp', 'Yerel üretici', 'Antalya’dan sebze ve peynir']]],
    ]],
    'ozel-gunler' => ['title' => 'Özel günler', 'bolumler' => [
      $sb('Özel günler', 'Doğum günleri, nişanlar, iş yemekleri: otuz kişiye kadar bahçede ya da salonda.', 'feslegen-4'),
      ['tip' => 'liste', 'baslik' => 'Nasıl çalışıyoruz', 'ogeler' => [['Menü', 'Üç ya da dört tabaklık sabit menüler; içecekleri birlikte seçiyoruz.'], ['Mekân', 'Bahçe (30 kişi) ya da salon (24 kişi), tamamen size ayrılır.'], ['Pasta', 'Pastacımız sizin için özel pasta hazırlar.'], ['Teklif', 'Formu doldurun, iki gün içinde yazılı teklif gönderelim.']]],
      ['tip' => 'html', 'tema' => 'acik', 'html' => d_form(['baslik' => 'Özel gün talebi', 'dugme' => 'Talebi gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['date', 'tarih', 'Tarih', true], ['number', 'kisi', 'Kişi sayısı', true], ['secim', 'tur', 'Etkinlik', false, ['Doğum günü', 'Nişan', 'İş yemeği', 'Diğer'], 'tam'], ['metin', 'not', 'Eklemek istedikleriniz', false]]])],
    ]],
    'galeri' => ['title' => 'Galeri', 'bolumler' => [
      $sb('Galeri', 'Mutfaktan, salondan ve bahçeden.'),
      ['tip' => 'galeri', 'gorseller' => [['feslegen-kahraman', 'Salon'], ['feslegen-4', 'Bahçe'], ['feslegen-1', 'Tagliatelle'], ['feslegen-2', 'Risotto'], ['feslegen-3', 'Tiramisu']]],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('Rezervasyon ve iletişim', 'Formu doldurun ya da WhatsApp’tan yazın; size hemen dönelim.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Lara, Muratpaşa / Antalya'], ['saat', 'Çalışma saatleri', 'Salı–Pazar 12:00–23:00, Pazartesi kapalı'], ['otopark', 'Otopark', 'Vale hizmeti akşamları']],
        'form' => ['baslik' => 'Masa ayırtın', 'dugme' => 'Rezervasyon talebi gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['date', 'tarih', 'Tarih', true], ['time', 'saat', 'Saat', true], ['secim', 'kisi', 'Kişi', false, ['2', '3', '4', '5', '6', '7–10']], ['secim', 'yer', 'Tercih', false, ['Fark etmez', 'Bahçe', 'Salon']], ['metin', 'not', 'Not', false]]],
        'harita' => 'Lara, Muratpaşa, Antalya'],
    ]],
  ],
];
