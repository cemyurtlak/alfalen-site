<?php
// Dinamik web sitesi (30.000 TL) · Muhasebe bürosu örneği: online görüşme randevusu, vergi takvimi duyuruları, panel, asistan. Fiyat ve referans yok.
$u = fn(string $p = '') => '/ornek/hesap-mali-musavirlik' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
return [
  'paket' => 'dinamik', 'sektor' => 'muhasebe',
  'ad' => 'Hesap Mali Müşavirlik', 'slogan' => 'Konyaaltı',
  'aciklama' => 'Konyaaltı’nda mali müşavirlik: online görüşme randevusu, vergi takvimi ve duyurular, yapay zekâ asistanı.',
  'renk' => '#26304a', 'fontlar' => ['Outfit'], 'on_yukle' => ['outfit-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi">hesap<small>mali müşavirlik</small></span>',
  'menu' => [['Ana sayfa', ''], ['Hizmetler', 'hizmetler'], ['Görüşme randevusu', 'randevu'], ['Duyurular', 'duyurular'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Randevu alın', 'randevu'],
  'alt_yazi' => 'Online randevu, vergi duyuruları ve 7/24 asistan.',
  'alt_bilgi' => [['Adres', 'Konyaaltı / Antalya'], ['Hafta içi', '08:30–18:00'], ['Cumartesi', '09:30–13:00']],
  'asistan' => ['Merhaba, Hesap Mali Müşavirlik’in asistanıyım. Hizmetlerimiz, beyanname tarihleri ve görüşme randevusu hakkında sorabilirsiniz.', ['Şirket kurmak istiyorum', 'KDV beyannamesi ne zaman?', 'Hangi evrakları göndermeliyim?', 'Randevu almak istiyorum']],
  'veri' => [
    'islemler' => [['Yeni iş / şirket kuruluşu görüşmesi (45 dk)', 45], ['Muhasebe hizmeti görüşmesi (30 dk)', 30], ['Bordro ve SGK görüşmesi (30 dk)', 30], ['Vergi danışmanlığı (45 dk)', 45], ['Online görüşme (30 dk)', 30]],
    'randevuEtiket' => 'Görüşme konusu', 'randevuYer' => 'büronun randevu takvimine',
    'calisma' => ['08:30', '18:00'], 'kapaliGunler' => [0],
    'panelMenu' => ['Randevu takvimi', 'Çalışma saatleri', 'Duyurular', 'Asistan konuşmaları'],
    'duyurular' => [
      ['tarih' => '14 Aralık 2026', 'baslik' => 'Kasım dönemi beyannameleri', 'metin' => '26 Aralık cumartesiye denk geldiği için muhtasar ve prim hizmet beyannamesi de KDV beyannamesi gibi 28 Aralık Pazartesi’ye kadar verilebilir. Kasım evrakınızı lütfen 20 Aralık’a kadar gönderin.'],
      ['tarih' => '1 Aralık 2026', 'baslik' => 'Yıl sonu sayımı', 'metin' => 'Stoklu çalışan mükelleflerimiz 31 Aralık itibarıyla sayım listelerini ocak ayının ilk haftasında göndermelidir.'],
    ],
    'panelAd' => 'Hesap · Panel',
    'asistanGorev' => "Görevin: büronun hizmetleri, çalışma saatleri, görüşme randevusu, evrak gönderimi, beyanname son günleri ve duyurular hakkında bilgi vermek; randevu isteyene Görüşme randevusu sayfasını önermek ya da görüşme konusu, gün/saat tercihi, ad ve telefonu alıp talep oluşturmak.\nKURALLAR: Kişiye özel vergi hesabı yapma, ödenecek vergi ya da ceza tutarı söyleme, vergi planlaması tavsiyesi verme; bunların mali müşavirle görüşmede değerlendirileceğini söyle ve randevu öner. Genel tarihleri (muhtasar ayın 26’sı, KDV izleyen ayın 28’i, yıllık gelir vergisi mart, kurumlar vergisi nisan) söyleyebilirsin ama son gün tatile denk gelirse süre izleyen iş günü biter de. Hizmet ücreti sorulursa rakam verme; ücretin işin kapsamına göre belirlendiğini, görüşmede konuşulacağını söyle. Ziyaretçiden kimlik numarası, vergi numarası ya da şifre isteme. Büroyu övme, başka bürolarla karşılaştırma.",
  ],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'muhasebe-k3', 'alt' => 'Çalışma masası', 'ust' => 'Konyaaltı · Antalya',
        'baslik' => 'Muhasebeciye ulaşmak<br><em>bu kadar kolay</em>',
        'metin' => 'Görüşme randevunuzu online alın, beyanname tarihlerini duyurulardan takip edin. Sorularınız için asistan gece gündüz açık.',
        'dugmeler' => [['Görüşme randevusu', $u('randevu')], ['Hizmetler', $u('hizmetler')]],
        'bilgi' => [['Randevu', 'Online'], ['Görüşme', 'Büroda ya da görüntülü'], ['Asistan', '7/24']]],
      ['tip' => 'yazilar', 'baslik' => 'Duyurular', 'ozet' => 'Beyanname tarihleri ve büro duyuruları.'],
      ['tip' => 'kartlar', 'tema' => 'acik', 'baslik' => 'Hizmetler', 'ogeler' => [
        ['gorsel' => 'muhasebe-k1', 'ad' => 'Muhasebe ve beyanname', 'metin' => 'Defter, e-defter ve bütün beyannameler.'],
        ['gorsel' => 'muhasebe-1', 'ad' => 'Bordro ve SGK', 'metin' => 'Aylık bordro, bildirgeler, teşvikler.'],
        ['gorsel' => 'muhasebe-2', 'ad' => 'Şirket kuruluşu', 'metin' => 'Şahıs, limited ve anonim şirket.']]],
      ['tip' => 'cta', 'baslik' => 'Duyurular ve çalışma saatleri bir panelden yönetiliyor', 'metin' => 'Büro yeni bir duyuru ekler ya da çalışma saatlerini değiştirir; site, randevu takvimi ve asistan hemen güncellenir. Kendiniz deneyin.', 'dugme' => ['Yönetim panelini açın', $u('panel')], 'dugme2' => ['Görüşme randevusu', $u('randevu')], 'gorsel' => 'muhasebe-k2'],
    ]],
    'hizmetler' => ['title' => 'Hizmetler', 'bolumler' => [
      $sb('Hizmetler', 'Mükellef türünüze göre.', 'muhasebe-k1'),
      ['tip' => 'liste', 'ogeler' => [['Defter tutma', 'İşletme hesabı ve bilanço esası, e-defter.'], ['Beyannameler', 'KDV, muhtasar ve prim hizmet, geçici vergi, yıllık gelir ve kurumlar vergisi.'], ['Bordro ve SGK', 'İşe giriş-çıkış, aylık bordro, teşvik takibi.'], ['Şirket kuruluşu', 'Şahıs, limited ve anonim şirket kuruluşu ve tadil işlemleri.'], ['E-dönüşüm', 'E-fatura, e-arşiv, e-defter geçişi.'], ['Danışmanlık', 'Vergi incelemesine hazırlık, teşvik başvuruları.']]],
    ]],
    'randevu' => ['title' => 'Görüşme randevusu', 'bolumler' => [
      $sb('Görüşme randevusu', 'Görüşme konusunu, günü ve saati seçin. Dolu saatler gri görünür.'),
      ['tip' => 'randevu', 'tema' => 'acik'],
    ]],
    'duyurular' => ['title' => 'Duyurular', 'bolumler' => [
      $sb('Duyurular', 'Beyanname tarihleri ve büro duyuruları. Son gün resmî tatile denk gelirse süre izleyen ilk iş günü biter.'),
      ['tip' => 'yazilar', 'tema' => 'acik'],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Büroya uğrayın ya da formdan yazın.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Konyaaltı / Antalya'], ['saat', 'Çalışma saatleri', 'Hafta içi 08:30–18:00, Cumartesi 09:30–13:00'], ['whatsapp', 'WhatsApp', 'Evrak ve sorular']],
        'form' => ['baslik' => 'Bize yazın', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['metin', 'mesaj', 'Mesajınız', true]]],
        'harita' => 'Konyaaltı, Antalya'],
    ]],
    'panel' => ['title' => 'Yönetim paneli', 'bolumler' => [
      $sb('Yönetim paneli', 'Büronun gördüğü ekran. Çalışma saatlerini değiştirin ya da yeni bir duyuru ekleyin; sonra ana sayfaya ve randevu sayfasına bakın.'),
      ['tip' => 'panel', 'tema' => 'acik', 'not' => 'Gerçek sitede panel şifreyle korunur; randevular büronun takvimine düşer.'],
    ]],
  ],
];
