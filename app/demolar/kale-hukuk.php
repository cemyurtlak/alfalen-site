<?php
// Kurumsal web sitesi (20.000 TL) · Hukuk bürosu örneği: 6 sayfa. Fiyat, referans, başarı iddiası yok.
$u = fn(string $p = '') => '/ornek/kale-hukuk' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
return [
  'paket' => 'kurumsal', 'sektor' => 'hukuk',
  'ad' => 'Kale Hukuk & Danışmanlık', 'slogan' => 'Konyaaltı',
  'aciklama' => 'Antalya’da hukuk ve danışmanlık bürosu: ticaret, iş, gayrimenkul ve yabancılar hukuku.',
  'renk' => '#2b2724', 'fontlar' => ['DM Serif Display', 'Figtree'], 'on_yukle' => ['dm-serif-display-latin-400-normal.woff2'],
  'logo' => '<span class="logo-yazi">KALE<small>hukuk &amp; danışmanlık</small></span>',
  'menu' => [['Ana sayfa', ''], ['Çalışma alanları', 'alanlar'], ['Ekibimiz', 'ekip'], ['Makaleler', 'makaleler'], ['Büro', 'buro'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Görüşme randevusu', 'iletisim'],
  'alt_yazi' => 'Ticaret, iş, gayrimenkul ve yabancılar hukuku.',
  'alt_bilgi' => [['Adres', 'Konyaaltı / Antalya'], ['Hafta içi', '09:00–18:30'], ['Görüşme', 'Randevuyla']],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'hukuk-k2', 'alt' => 'Büro girişi', 'ust' => 'Konyaaltı · Antalya',
        'baslik' => 'Şirketlere ve kişilere<br><em>hukuki danışmanlık</em>',
        'metin' => 'Ticaret, iş, gayrimenkul ve yabancılar hukuku alanlarında danışmanlık ve dava takibi. Türkçe, İngilizce ve Rusça görüşme.',
        'dugmeler' => [['Çalışma alanları', $u('alanlar')], ['Görüşme randevusu', $u('iletisim')]],
        'bilgi' => [['Diller', 'Türkçe, İngilizce, Rusça'], ['Görüşme', 'Büroda ya da online'], ['Çalışma', 'Hafta içi']]],
      ['tip' => 'kartlar', 'baslik' => 'Çalışma alanları', 'ogeler' => [
        ['gorsel' => 'hukuk-k3', 'ad' => 'Ticaret ve şirketler', 'metin' => 'Kuruluş, genel kurul, sözleşmeler, ortaklık uyuşmazlıkları.', 'link' => ['Ayrıntılar', $u('alanlar')]],
        ['gorsel' => 'hukuk-1', 'ad' => 'Gayrimenkul', 'metin' => 'Tapu, kira, kat mülkiyeti ve inşaat sözleşmeleri.', 'link' => ['Ayrıntılar', $u('alanlar')]],
        ['gorsel' => 'hukuk-2', 'ad' => 'Yabancılar hukuku', 'metin' => 'İkamet, çalışma izni ve yabancıların taşınmaz edinimi.', 'link' => ['Ayrıntılar', $u('alanlar')]]]],
      ['tip' => 'metin-gorsel', 'tema' => 'acik', 'ust' => 'İlk görüşme', 'h' => 'Görüşmeden önce', 'metin' => "Randevu aldığınızda, görüşmeye hangi belgeleri getirmeniz gerektiğini size bildiriyoruz. Görüşmede durumunuzu, olası yolları ve süreçleri açıkça anlatıyoruz.", 'dugme' => ['Görüşme randevusu', $u('iletisim')], 'gorsel' => 'hukuk-k1'],
    ]],
    'alanlar' => ['title' => 'Çalışma alanları', 'bolumler' => [
      $sb('Çalışma alanları', 'Danışmanlık ve dava takibi yaptığımız konular.', 'hukuk-k3'),
      ['tip' => 'liste', 'ogeler' => [['Ticaret ve şirketler hukuku', 'Şirket kuruluşu, esas sözleşme değişiklikleri, genel kurul, pay devri, ticari sözleşmeler.'], ['İş hukuku', 'İş sözleşmeleri, işten çıkarma süreçleri, işçilik alacakları, arabuluculuk.'], ['Gayrimenkul hukuku', 'Tapu iptal ve tescil, kira uyuşmazlıkları, kat karşılığı inşaat sözleşmeleri.'], ['Yabancılar hukuku', 'İkamet ve çalışma izinleri, yabancıların taşınmaz edinimi.'], ['İcra ve iflas hukuku', 'Alacak takibi, itiraz ve tahliye süreçleri.'], ['Aile hukuku', 'Anlaşmalı ve çekişmeli boşanma, velayet, nafaka.']]],
    ]],
    'ekip' => ['title' => 'Ekibimiz', 'bolumler' => [
      $sb('Ekibimiz', 'Büromuzda avukatlar, stajyer avukatlar ve büro çalışanları birlikte çalışır.'),
      ['tip' => 'ozellikler', 'tema' => 'acik', 'ogeler' => [['kalkan', 'Kurucu avukat', 'Ticaret ve şirketler hukuku'], ['kart', 'Avukat', 'İş hukuku ve arabuluculuk'], ['konum', 'Avukat', 'Gayrimenkul ve kira hukuku'], ['yildiz', 'Avukat', 'Yabancılar hukuku · İngilizce, Rusça'], ['tarama', 'Stajyer avukat', 'Dosya hazırlığı'], ['takvim', 'Büro sorumlusu', 'Randevu ve evrak']]],
    ]],
    'makaleler' => ['title' => 'Makaleler', 'bolumler' => [
      $sb('Makaleler', 'Sık sorulan konularda genel bilgilendirme yazıları. Yazılar hukuki görüş değildir.'),
      ['tip' => 'liste', 'ogeler' => [['Kira artışında güncel kurallar', 'Konut ve iş yeri kiralarında artış oranının nasıl belirlendiğine genel bir bakış.'], ['İşten çıkarılan işçinin hakları', 'Kıdem ve ihbar tazminatı, arabuluculuk aşaması hakkında genel bilgi.'], ['Yabancıların Türkiye’de ev alması', 'Tapu süreci ve ikamet izniyle ilişkisi hakkında genel bilgi.'], ['Limited şirket kuruluşu', 'Gerekli belgeler ve adımlar hakkında genel bilgi.']]],
    ]],
    'buro' => ['title' => 'Büro', 'bolumler' => [
      $sb('Büro', 'Konyaaltı’nda, toplu taşımaya yakın.', 'hukuk-k2'),
      ['tip' => 'metin-gorsel', 'ust' => 'Görüşmeler', 'h' => 'Büroda ya da online', 'metin' => "Görüşmeleri büromuzda ya da görüntülü olarak yapabiliyoruz. Yurt dışında yaşayan müvekkillerimizle İngilizce ve Rusça görüşüyoruz.\n\nAvukatlık ücreti, işin niteliğine göre yazılı sözleşmeyle ve Avukatlık Asgari Ücret Tarifesi dikkate alınarak belirlenir.", 'gorsel' => 'hukuk-2'],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Görüşme randevusu için formu doldurun. Lütfen dosya ayrıntısı ya da belge göndermeyin; bunları görüşmede konuşalım.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Konyaaltı / Antalya'], ['saat', 'Çalışma saatleri', 'Hafta içi 09:00–18:30'], ['whatsapp', 'WhatsApp', 'Yalnız randevu için']],
        'form' => ['baslik' => 'Görüşme randevusu', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['secim', 'konu', 'Konu', false, ['Ticaret ve şirketler', 'İş hukuku', 'Gayrimenkul', 'Yabancılar hukuku', 'İcra ve iflas', 'Aile hukuku'], 'tam'], ['secim', 'sekil', 'Görüşme', false, ['Büroda', 'Online'], 'tam']]],
        'harita' => 'Konyaaltı, Antalya'],
    ]],
  ],
];
