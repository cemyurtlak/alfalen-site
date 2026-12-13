<?php
// Dinamik web sitesi (30.000 TL) · Hastane örneği: yapay zekâ asistanı hastayı doğru polikliniğe yönlendirir, online randevu, panel
$u = fn(string $p = '') => '/ornek/ladin-hastanesi' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
$poli = [['Dahiliye (İç hastalıkları)', 0], ['Kardiyoloji', 0], ['Kulak Burun Boğaz', 0], ['Göz hastalıkları', 0], ['Ortopedi ve travmatoloji', 0], ['Kadın hastalıkları ve doğum', 0], ['Çocuk sağlığı ve hastalıkları', 0], ['Dermatoloji (Cildiye)', 0], ['Nöroloji', 0], ['Genel cerrahi', 0], ['Üroloji', 0], ['Fizik tedavi ve rehabilitasyon', 0]];
return [
  'paket' => 'dinamik', 'sektor' => 'hastane',
  'ad' => 'Ladin Hastanesi', 'slogan' => 'Antalya',
  'aciklama' => 'Antalya’da özel hastane: yapay zekâ asistanıyla doğru polikliniği bulun, online randevu alın.',
  'renk' => '#173f35', 'fontlar' => ['Figtree'], 'on_yukle' => ['figtree-latin-wght-normal.woff2'],
  'logo' => '<svg class="logo-ladin" viewBox="0 0 32 32" aria-hidden="true"><rect x="2" y="2" width="28" height="28" rx="8" fill="currentColor"/><path d="M16 8v16M8 16h16" stroke="#fff" stroke-width="3.2" stroke-linecap="round"/></svg><span class="logo-yazi">Ladin<small>Hastanesi</small></span>',
  'menu' => [['Ana sayfa', ''], ['Bölümlerimiz', 'bolumler'], ['Online randevu', 'randevu'], ['Hasta rehberi', 'hasta-rehberi'], ['Duyurular', 'duyurular'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Online randevu', 'randevu'],
  'alt_yazi' => '12 poliklinik, 7/24 acil servis ve online randevu.',
  'alt_bilgi' => [['Adres', 'Muratpaşa / Antalya'], ['Poliklinikler', 'Hafta içi 08:30–17:30'], ['Acil servis', '7/24 açık']],
  'asistan' => ['Merhaba, Ladin Hastanesi asistanıyım. Şikâyetinizi kısaca anlatın, hangi polikliniğe başvurabileceğinizi söyleyeyim ve randevu almanıza yardımcı olayım. Acil bir durumdaysanız lütfen hemen 112’yi arayın.', ['Hangi polikliniğe gitmeliyim?', 'Randevu almak istiyorum', 'Anlaşmalı sigortalar', 'Ziyaret saatleri']],
  'veri' => [
    'islemler' => $poli, 'randevuEtiket' => 'Poliklinik', 'randevuYer' => 'hastanenin randevu sistemine',
    'calisma' => ['08:30', '17:30'], 'kapaliGunler' => [0],
    'panelMenu' => ['Randevu takvimi', 'Poliklinik saatleri', 'Duyurular', 'Doktorlar', 'Asistan konuşmaları'],
    'duyurular' => [
      ['tarih' => '5 Aralık 2026', 'baslik' => 'Grip aşısı randevuları açıldı', 'metin' => 'Dahiliye ve çocuk polikliniklerinde grip aşısı için online randevu alabilirsiniz.'],
      ['tarih' => '21 Kasım 2026', 'baslik' => 'Cumartesi poliklinik hizmeti', 'metin' => 'Dahiliye, çocuk ve KBB poliklinikleri cumartesi 09:00–14:00 arası açık.'],
      ['tarih' => '7 Kasım 2026', 'baslik' => 'Check-up paketleri yenilendi', 'metin' => 'Yaşınıza ve şikâyetlerinize göre hazırlanan check-up paketleri için bize yazın.'],
    ],
    'panelAd' => 'Ladin · Panel',
  ],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'varyant' => 'bolunmus', 'gorsel' => 'ladin-kahraman', 'alt' => 'Hastane binası ve giriş meydanı', 'ust' => 'Muratpaşa · Antalya',
        'baslik' => 'Şikâyetinizi anlatın,<br><em>doğru bölüme gidin</em>',
        'metin' => 'Sağ alttaki asistana ne hissettiğinizi yazın; size uygun polikliniği söylesin ve randevunuzu birlikte oluşturalım.',
        'dugmeler' => [['Online randevu', $u('randevu')], ['Bölümlerimiz', $u('bolumler')]],
        'bilgi' => [['Acil servis', '7/24 açık'], ['Poliklinik', '12 bölüm'], ['Asistan', 'Doğru bölümü önerir']]],
      ['tip' => 'ozellikler', 'baslik' => 'Bölümlerimiz', 'ozet' => 'Hangi bölüme gideceğinizden emin değilseniz asistana sorun.', 'ogeler' => [
        ['kalp', 'Kardiyoloji', 'Çarpıntı, tansiyon, efor testi'], ['kalkan', 'Dahiliye', 'Genel muayene ve check-up'], ['yildiz', 'Çocuk sağlığı', 'Aşı takibi ve muayene'],
        ['tarama', 'Ortopedi', 'Eklem, bel ve boyun ağrıları'], ['yaprak', 'Kadın doğum', 'Gebelik takibi, muayene'], ['saat', 'Kulak Burun Boğaz', 'Sinüzit, işitme, horlama']],
        'dugme' => ['Bütün bölümler', $u('bolumler')]],
      ['tip' => 'metin-gorsel', 'tema' => 'acik', 'ust' => 'Yapay zekâ asistanı', 'h' => 'Hangi polikliniğe gideceğinizi sorun', 'metin' => "“Üç gündür boğazım ağrıyor ve ateşim var” gibi, şikâyetinizi kendi cümlelerinizle yazın. Asistan size uygun polikliniği söyler, müsait günü sorar ve randevu talebinizi oluşturur.\n\nAsistan teşhis koymaz, ilaç önermez. Göğüs ağrısı, nefes darlığı, bilinç kaybı gibi acil belirtilerde sizi hemen 112’ye ve acil servise yönlendirir.", 'liste' => ['Kendi cümlelerinizle anlatın', 'Uygun poliklinik önerisi', 'Randevu talebi tek konuşmada'], 'gorsel' => 'ladin-1'],
      ['tip' => 'yazilar', 'baslik' => 'Duyurular', 'ozet' => 'Hastaneden haberler.'],
      ['tip' => 'cta', 'baslik' => 'Poliklinik saatleri ve duyurular bir panelden yönetiliyor', 'metin' => 'Hastane çalışma saatlerini, kapalı günleri ve duyuruları panelden değiştirir; online randevu ekranı anında güncellenir. Kendiniz deneyin.', 'dugme' => ['Yönetim panelini açın', $u('panel')], 'dugme2' => ['Online randevu', $u('randevu')], 'gorsel' => 'ladin-4'],
    ]],
    'bolumler' => ['title' => 'Bölümlerimiz', 'bolumler' => [
      $sb('Bölümlerimiz', 'On iki poliklinik ve 7/24 acil servis. Hangi bölüme gideceğinizi bilmiyorsanız sağ alttaki asistana sorun.', 'ladin-2'),
      ['tip' => 'liste', 'ogeler' => [
        ['Dahiliye (İç hastalıkları)', 'Halsizlik, ateş, mide ve sindirim şikâyetleri, şeker ve tiroid takibi, check-up.'],
        ['Kardiyoloji', 'Göğüste baskı hissi, çarpıntı, yüksek tansiyon; EKG, efor testi ve ekokardiyografi.'],
        ['Kulak Burun Boğaz', 'Boğaz ağrısı, sinüzit, burun tıkanıklığı, işitme kaybı, baş dönmesi, horlama.'],
        ['Göz hastalıkları', 'Görme bozukluğu, göz kızarıklığı, katarakt ve göz tansiyonu takibi.'],
        ['Ortopedi ve travmatoloji', 'Eklem, bel, boyun ve diz ağrıları, spor yaralanmaları, kırık takibi.'],
        ['Kadın hastalıkları ve doğum', 'Gebelik takibi, adet düzensizliği, jinekolojik muayene ve kontroller.'],
        ['Çocuk sağlığı ve hastalıkları', '0–18 yaş muayene, aşı takibi, büyüme ve gelişim kontrolü.'],
        ['Dermatoloji (Cildiye)', 'Sivilce, egzama, kaşıntı, ben kontrolü, saç ve tırnak sorunları.'],
        ['Nöroloji', 'Baş ağrısı ve migren, uyuşma, denge sorunları, unutkanlık.'],
        ['Genel cerrahi', 'Fıtık, safra kesesi, apandisit; ameliyat öncesi değerlendirme.'],
        ['Üroloji', 'İdrar yolu şikâyetleri, böbrek taşı, prostat kontrolü.'],
        ['Fizik tedavi ve rehabilitasyon', 'Ameliyat sonrası iyileşme, kas ve eklem ağrılarında fizik tedavi.'],
      ]],
      ['tip' => 'cta', 'baslik' => 'Hangi bölüm size uygun, emin değil misiniz?', 'metin' => 'Şikâyetinizi sağ alttaki asistana yazın; uygun polikliniği önersin ve randevunuzu oluştursun.', 'dugme' => ['Online randevu', $u('randevu')], 'gorsel' => 'ladin-4'],
    ]],
    'randevu' => ['title' => 'Online randevu', 'bolumler' => [
      $sb('Online randevu', 'Polikliniği, günü ve saati seçin; randevunuz hemen oluşturulsun. Dolu saatler gri görünür. Acil durumlarda randevu beklemeyin, 112’yi arayın.'),
      ['tip' => 'randevu', 'tema' => 'acik'],
    ]],
    'hasta-rehberi' => ['title' => 'Hasta rehberi', 'bolumler' => [
      $sb('Hasta rehberi', 'Muayeneye gelmeden önce bilmeniz gerekenler.', 'ladin-3'),
      ['tip' => 'sss', 'ogeler' => [
        ['Muayeneye gelirken yanımda ne olmalı?', 'Kimlik kartınız, varsa önceki tahlil ve raporlarınız ve kullandığınız ilaçların listesi.'],
        ['Hangi sigortalarla anlaşmanız var?', 'SGK ve özel sağlık sigortalarıyla çalışıyoruz. Sigortanızın anlaşmalı olup olmadığını öğrenmek için asistana ya da hasta hizmetlerine sorun.'],
        ['Randevuma geç kalırsam ne olur?', 'Randevu saatinizden 15 dakika önce gelmenizi rica ediyoruz. Geç kalırsanız müsait ilk saate alınırsınız.'],
        ['Hasta ziyaret saatleri nedir?', 'Servislerde ziyaret her gün 13:00–15:00 ve 18:00–20:00 arasıdır; yoğun bakımda ziyaret ayrıca düzenlenir.'],
        ['Tahlil sonuçlarımı nereden görürüm?', 'Sonuçlarınız hazır olduğunda SMS ile bildirilir; e-Nabız üzerinden de görüntüleyebilirsiniz.'],
        ['Otopark var mı?', 'Hastanenin altında hasta ve yakınları için kapalı otopark var.'],
      ]],
    ]],
    'duyurular' => ['title' => 'Duyurular', 'bolumler' => [
      $sb('Duyurular', 'Hastaneden haberler, poliklinik saatleri ve sağlık bilgileri.'),
      ['tip' => 'yazilar'],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Randevu için online randevu sayfasını, diğer sorularınız için formu kullanabilirsiniz.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Muratpaşa / Antalya'], ['saat', 'Poliklinikler', 'Hafta içi 08:30–17:30, Cumartesi 09:00–14:00'], ['kalp', 'Acil servis', '7/24 açık. Acil durumda 112’yi arayın.'], ['otopark', 'Otopark', 'Hastanenin altında kapalı otopark']],
        'form' => ['baslik' => 'Hasta hizmetlerine yazın', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['metin', 'mesaj', 'Mesajınız', true]]],
        'harita' => 'Muratpaşa, Antalya'],
    ]],
    'panel' => ['title' => 'Yönetim paneli', 'bolumler' => [
      $sb('Yönetim paneli', 'Hastanenin gördüğü ekran. Poliklinik saatini değiştirin, bir günü kapatın ya da duyuru ekleyin; sonra Online randevu ve Duyurular sayfalarına bakın.'),
      ['tip' => 'panel', 'tema' => 'acik', 'not' => 'Gerçek sitede panel şifreyle korunur; randevular hastanenin randevu sistemine aktarılır, asistan konuşmaları panelde listelenir.'],
    ]],
  ],
];
