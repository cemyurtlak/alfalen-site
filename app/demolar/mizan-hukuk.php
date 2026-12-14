<?php
// Dinamik web sitesi (30.000 TL) · Hukuk bürosu örneği: online görüşme randevusu, duyurular, panel, asistan (hukuki görüş vermez). Fiyat, referans, başarı iddiası yok.
$u = fn(string $p = '') => '/ornek/mizan-hukuk' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
return [
  'paket' => 'dinamik', 'sektor' => 'hukuk',
  'ad' => 'Mizan Hukuk Bürosu', 'slogan' => 'Lara',
  'aciklama' => 'Lara’da hukuk bürosu: online görüşme randevusu, mevzuat duyuruları, yapay zekâ asistanı.',
  'renk' => '#14303a', 'fontlar' => ['Fraunces', 'Manrope'], 'on_yukle' => ['fraunces-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi">Mizan<small>hukuk bürosu</small></span>',
  'menu' => [['Ana sayfa', ''], ['Çalışma alanları', 'alanlar'], ['Görüşme randevusu', 'randevu'], ['Duyurular', 'duyurular'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Randevu alın', 'randevu'],
  'alt_yazi' => 'Online görüşme randevusu ve 7/24 asistan.',
  'alt_bilgi' => [['Adres', 'Lara / Antalya'], ['Hafta içi', '09:00–18:00'], ['Görüşme', 'Randevuyla']],
  'asistan' => ['Merhaba, Mizan Hukuk Bürosu’nun asistanıyım. Çalışma alanları ve görüşme randevusu konusunda yardımcı olabilirim. Hukuki görüş veremem; sorunuzu avukatla görüşmeniz için randevu oluşturabilirim.', ['Hangi konularda çalışıyorsunuz?', 'Randevu almak istiyorum', 'Online görüşme var mı?', 'Görüşmeye ne getirmeliyim?']],
  'veri' => [
    'islemler' => [['İlk görüşme · aile hukuku (45 dk)', 45], ['İlk görüşme · iş hukuku (45 dk)', 45], ['İlk görüşme · kira ve gayrimenkul (45 dk)', 45], ['İlk görüşme · ticaret ve şirketler (60 dk)', 60], ['İlk görüşme · icra (45 dk)', 45], ['Online görüşme (45 dk)', 45]],
    'randevuEtiket' => 'Görüşme konusu', 'randevuYer' => 'büronun randevu takvimine',
    'calisma' => ['09:00', '18:00'], 'kapaliGunler' => [0, 6],
    'panelMenu' => ['Randevu takvimi', 'Çalışma saatleri', 'Duyurular', 'Asistan konuşmaları'],
    'duyurular' => [
      ['tarih' => '10 Aralık 2026', 'baslik' => 'Yılbaşı çalışma düzeni', 'metin' => '1 Ocak’ta büro kapalıdır; online görüşme randevusu almaya devam edebilirsiniz.'],
      ['tarih' => '18 Kasım 2026', 'baslik' => 'Kira uyuşmazlıklarında arabuluculuk', 'metin' => 'Kira uyuşmazlıklarında dava açmadan önce arabulucuya başvurmak zorunludur. Ayrıntıları görüşmede konuşabiliriz.'],
    ],
    'panelAd' => 'Mizan · Panel',
    'asistanGorev' => "Görevin: büronun çalışma alanları, görüşme randevusu, çalışma saatleri, görüşmeye getirilecek belgeler ve duyurular hakkında bilgi vermek; randevu isteyene Görüşme randevusu sayfasını önermek ya da görüşme konusu, gün/saat tercihi, ad ve telefonu alıp talep oluşturmak.\nKESİN KURALLAR: Hukuki görüş, yorum ya da tavsiye verme; 'davayı kazanırsınız', 'şu kadar tazminat alırsınız' gibi sonuç ya da tutar söyleme; süre hesabı yapma. Böyle bir soruda kısaca bunun avukatla görüşmede değerlendirilmesi gerektiğini söyle ve randevu öner; süre kaçırma riski varsa (dava ya da itiraz süresi) beklemeden büroyu aramasını söyle. Avukatlık ücreti sorulursa rakam verme; ücretin işin niteliğine göre yazılı sözleşmeyle ve Avukatlık Asgari Ücret Tarifesi dikkate alınarak belirlendiğini söyle. Büroyu ya da avukatları övme, başka bürolarla karşılaştırma, başarı iddiasında bulunma. Ziyaretçiden kimlik numarası ya da dosya ayrıntısı isteme; talep özetine yalnız konu başlığını yaz. Yabancı ziyaretçi hangi dilde yazarsa o dilde cevap ver.",
  ],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'hukuk-k3', 'alt' => 'Çalışma masası', 'ust' => 'Lara · Antalya',
        'baslik' => 'Görüşme randevunuzu<br><em>şimdi alın</em>',
        'metin' => 'Konuyu, günü ve saati seçin; randevunuz büronun takvimine düşsün. Sorularınız için sağ alttaki asistan da gece gündüz açık.',
        'dugmeler' => [['Görüşme randevusu', $u('randevu')], ['Çalışma alanları', $u('alanlar')]],
        'bilgi' => [['Randevu', 'Online'], ['Görüşme', 'Büroda ya da görüntülü'], ['Asistan', '7/24']]],
      ['tip' => 'ozellikler', 'baslik' => 'Çalışma alanları', 'ogeler' => [
        ['kalkan', 'Aile hukuku', 'Boşanma, velayet, nafaka'], ['kart', 'İş hukuku', 'İşçilik alacakları, arabuluculuk'], ['konum', 'Kira ve gayrimenkul', 'Tahliye, tapu, kat mülkiyeti'],
        ['tarama', 'Ticaret hukuku', 'Şirketler ve sözleşmeler'], ['takvim', 'İcra hukuku', 'Takip ve itiraz'], ['yildiz', 'Tüketici hukuku', 'Ayıplı mal ve hizmet']]],
      ['tip' => 'yazilar', 'tema' => 'acik', 'baslik' => 'Duyurular', 'ozet' => 'Büronun duyuruları ve mevzuat notları.'],
      ['tip' => 'cta', 'baslik' => 'Çalışma saatleri ve duyurular bir panelden yönetiliyor', 'metin' => 'Büro çalışma saatlerini, kapalı günleri ve duyuruları panelden değiştirir; randevu takvimi ve asistan hemen güncellenir. Kendiniz deneyin.', 'dugme' => ['Yönetim panelini açın', $u('panel')], 'dugme2' => ['Görüşme randevusu', $u('randevu')], 'gorsel' => 'hukuk-k1'],
    ]],
    'alanlar' => ['title' => 'Çalışma alanları', 'bolumler' => [
      $sb('Çalışma alanları', 'Danışmanlık ve dava takibi yaptığımız konular.', 'hukuk-1'),
      ['tip' => 'liste', 'ogeler' => [['Aile hukuku', 'Anlaşmalı ve çekişmeli boşanma, velayet, nafaka, mal rejimi.'], ['İş hukuku', 'İşçilik alacakları, işe iade, zorunlu arabuluculuk süreci.'], ['Kira ve gayrimenkul', 'Tahliye, kira tespiti, tapu iptal ve tescil, ortaklığın giderilmesi.'], ['Ticaret hukuku', 'Şirket kuruluşu, ticari sözleşmeler, alacak uyuşmazlıkları.'], ['İcra hukuku', 'İlamlı ve ilamsız takip, itiraz ve şikâyet.'], ['Tüketici hukuku', 'Ayıplı mal ve hizmet, tüketici hakem heyeti başvuruları.']]],
      ['tip' => 'metin-gorsel', 'tema' => 'acik', 'ust' => 'Ücret', 'h' => 'Avukatlık ücreti', 'metin' => 'Avukatlık ücreti, işin niteliğine göre yazılı sözleşmeyle ve Avukatlık Asgari Ücret Tarifesi dikkate alınarak belirlenir. İlk görüşmede bu konuyu açıkça konuşuruz.', 'gorsel' => 'hukuk-2'],
    ]],
    'randevu' => ['title' => 'Görüşme randevusu', 'bolumler' => [
      $sb('Görüşme randevusu', 'Görüşme konusunu, günü ve saati seçin. Dolu saatler gri görünür. Lütfen dosya ayrıntısı yazmayın; görüşmede konuşalım.'),
      ['tip' => 'randevu', 'tema' => 'acik'],
    ]],
    'duyurular' => ['title' => 'Duyurular', 'bolumler' => [
      $sb('Duyurular', 'Büronun duyuruları ve genel bilgilendirme notları. Notlar hukuki görüş değildir.'),
      ['tip' => 'yazilar', 'tema' => 'acik'],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Büroya uğramadan önce randevu almanızı rica ederiz.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Lara / Antalya'], ['saat', 'Çalışma saatleri', 'Hafta içi 09:00–18:00'], ['whatsapp', 'WhatsApp', 'Yalnız randevu için']],
        'harita' => 'Lara, Antalya'],
    ]],
    'panel' => ['title' => 'Yönetim paneli', 'bolumler' => [
      $sb('Yönetim paneli', 'Büronun gördüğü ekran. Çalışma saatlerini, kapalı günleri ve duyuruları değiştirin; sonra randevu sayfasına bakın.'),
      ['tip' => 'panel', 'tema' => 'acik', 'not' => 'Gerçek sitede panel şifreyle korunur; randevular büronun takvimine düşer.'],
    ]],
  ],
];
