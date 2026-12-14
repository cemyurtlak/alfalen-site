<?php
// Dinamik web sitesi (30.000 TL) · Pilates merkezi örneği: online reformer rezervasyonu, ders hakkı takibi, panel, asistan
$u = fn(string $p = '') => '/ornek/cekirdek-pilates' . ($p ? "/$p" : '');
$sb = fn(string $b, string $m, string $g = '') => ['tip' => 'sayfa-bas', 'baslik' => $b, 'metin' => $m, 'gorsel' => $g];
$hak = '<div class="seans gor" data-seans><div class="seans-ic"><h2>Kaç dersiniz kaldı?</h2><p>Kayıtlı telefon numaranızı yazın; paketinizde kalan dersleri ve sıradaki rezervasyonunuzu görün.</p><form data-seans-form><input type="tel" inputmode="tel" placeholder="05xx xxx xx xx" aria-label="Telefon numarası" required><button class="dg" type="submit">Göster</button></form><div class="seans-sonuc" data-seans-sonuc hidden></div></div></div>';
return [
  'paket' => 'dinamik', 'sektor' => 'pilates',
  'ad' => 'Çekirdek Pilates', 'slogan' => 'Muratpaşa',
  'aciklama' => 'Muratpaşa’da pilates merkezi: online reformer rezervasyonu, ders hakkı takibi, yapay zekâ asistanı.',
  'renk' => '#3f3a36', 'fontlar' => ['Plus Jakarta Sans'], 'on_yukle' => ['plus-jakarta-sans-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi">çekirdek<small>pilates</small></span>',
  'menu' => [['Ana sayfa', ''], ['Ders programı', 'program'], ['Ücretler', 'ucretler'], ['Ders hakkım', 'hakkim'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Reformer ayırın', 'program'],
  'alt_yazi' => 'Online rezervasyon, ders hakkı takibi ve 7/24 asistan.',
  'alt_bilgi' => [['Adres', 'Muratpaşa / Antalya'], ['Hafta içi', '07:00–21:30'], ['Hafta sonu', '09:00–17:00']],
  'asistan' => ['Merhaba, Çekirdek Pilates’in asistanıyım. Dersler, seviyeler, ücretler ya da deneme dersi hakkında sorun; size uygun dersi bulayım.', ['Hiç pilates yapmadım', 'Reformer ve mat farkı?', 'Akşam dersleri hangi gün?', 'Deneme dersi istiyorum']],
  'veri' => [
    'dersler' => d_program([
      [1, '07:30', 'Reformer başlangıç', 'Reformer eğitmeni', 50, 6, 4], [1, '12:30', 'Mat pilates', 'Mat eğitmeni', 45, 10, 5], [1, '18:30', 'Reformer orta', 'Reformer eğitmeni', 50, 6, 6], [1, '19:30', 'Reformer başlangıç', 'Reformer eğitmeni', 50, 6, 5],
      [2, '09:30', 'Hamilelik pilatesi', 'Mat eğitmeni', 45, 6, 2], [2, '18:30', 'Reformer ileri', 'Reformer eğitmeni', 50, 6, 4], [2, '19:30', 'Mat pilates', 'Mat eğitmeni', 45, 10, 7],
      [3, '07:30', 'Reformer orta', 'Reformer eğitmeni', 50, 6, 3], [3, '12:30', 'Mat pilates', 'Mat eğitmeni', 45, 10, 4], [3, '18:30', 'Reformer başlangıç', 'Reformer eğitmeni', 50, 6, 6],
      [4, '09:30', 'Hamilelik pilatesi', 'Mat eğitmeni', 45, 6, 4], [4, '18:30', 'Reformer orta', 'Reformer eğitmeni', 50, 6, 5], [4, '19:30', 'Esneme ve mobilite', 'Mat eğitmeni', 45, 10, 3],
      [5, '07:30', 'Reformer başlangıç', 'Reformer eğitmeni', 50, 6, 3], [5, '18:30', 'Reformer ileri', 'Reformer eğitmeni', 50, 6, 2],
      [6, '10:00', 'Reformer orta', 'Reformer eğitmeni', 50, 6, 6], [6, '11:15', 'Reformer başlangıç', 'Reformer eğitmeni', 50, 6, 4], [7, '11:00', 'Mat pilates', 'Mat eğitmeni', 45, 10, 6]]),
    'seansOrnek' => ['ad' => 'Elif', 'paket' => '12 derslik reformer paketi', 'toplam' => 12, 'biten' => 8, 'birim' => 'ders hakkınız', 'sonrakiEt' => 'Sıradaki rezervasyonunuz', 'sonraki' => 'Perşembe 18:30 Reformer orta'],
    'panelAd' => 'Çekirdek · Panel', 'panelMenu' => ['Ders programı', 'Üyeler', 'Paketler', 'Asistan konuşmaları'],
    'asistanGorev' => 'Görevin: ders, seviye, saat, ücret, deneme dersi ve rezervasyon sorularını merkezin bilgileriyle yanıtlamak; hiç yapmamış olana reformer başlangıç ya da mat dersini önermek; yer ayırmak isteyene Ders programı sayfasını önermek ya da ders, ad ve telefonu alıp talep oluşturmak. Dolu derse yer olduğunu söyleme; iptal edilen dersi belirt. Kalan ders hakkını Ders hakkım sayfasından görebileceğini söyle. Ücret listesinde olmayan fiyat uydurma. Bel fıtığı, ameliyat sonrası, hamilelik gibi sağlık durumlarında pilatesin tedavi edeceğini söyleme; doktor onayıyla başlamasını ve özel ders görüşmesini öner. Pilatesle kilo verme ya da ağrı geçirme sözü verme.',
  ],
  'sayfalar' => [
    '' => ['bolumler' => [
      ['tip' => 'kahraman', 'gorsel' => 'pilates-k3', 'alt' => 'Reformer salonu', 'ust' => 'Muratpaşa · Antalya',
        'baslik' => 'Reformerınızı<br><em>önceden ayırın</em>',
        'metin' => 'Haftalık programdan dersi seçin, aletiniz sizi beklesin. Paketinizde kaç ders kaldığını da buradan görün.',
        'dugmeler' => [['Ders programı', $u('program')], ['Ücretler', $u('ucretler')]],
        'bilgi' => [['Grup', 'En fazla 6 kişi'], ['Rezervasyon', 'Online'], ['Asistan', '7/24']]],
      ['tip' => 'dersler', 'baslik' => 'Bu haftanın dersleri', 'ozet' => 'Bir derse dokunun, yeriniz ayrılsın. Tekrar dokunursanız iptal olur.'],
      ['tip' => 'kartlar', 'tema' => 'acik', 'baslik' => 'Dersler', 'ogeler' => [
        ['gorsel' => 'pilates-1', 'ad' => 'Reformer', 'metin' => 'Başlangıç, orta, ileri; 6 kişilik gruplar.'],
        ['gorsel' => 'pilates-2', 'ad' => 'Mat ve mobilite', 'metin' => 'Yardımcı ekipmanla 10 kişilik gruplar.'],
        ['gorsel' => 'pilates-k2', 'ad' => 'Hamilelik pilatesi', 'metin' => 'Doktor onayıyla, küçük gruplarda.']]],
      ['tip' => 'html', 'html' => $hak],
      ['tip' => 'cta', 'baslik' => 'Ders programı bir panelden yönetiliyor', 'metin' => 'Merkez kontenjanı değiştirir ya da bir dersi iptal eder; program, rezervasyon ve asistan hemen güncellenir. Kendiniz deneyin.', 'dugme' => ['Yönetim panelini açın', $u('panel')], 'dugme2' => ['Ders programı', $u('program')], 'gorsel' => 'pilates-k1'],
    ]],
    'program' => ['title' => 'Ders programı', 'bolumler' => [
      $sb('Ders programı ve rezervasyon', 'Dersi seçin, reformerınız ayrılsın. Dolu derslerde bekleme listesi için asistana yazın.'),
      ['tip' => 'dersler', 'tema' => 'acik'],
    ]],
    'ucretler' => ['title' => 'Ücretler', 'bolumler' => [
      $sb('Ücretler', 'Kalan derslerinizi sitede takip edin.', 'pilates-k2'),
      ['tip' => 'menu', 'tema' => 'acik', 'kategoriler' => [
        ['Reformer', [['Deneme dersi', '550 TL', 'İlk ders'], ['8 ders', '4.600 TL', '6 hafta'], ['12 ders', '6.300 TL', '8 hafta']]],
        ['Mat ve özel', [['Mat 8 ders', '2.700 TL', '6 hafta'], ['Hamilelik 8 ders', '4.000 TL', ''], ['Özel ders', '1.500 TL', '50 dakika']]]]],
    ]],
    'hakkim' => ['title' => 'Ders hakkım', 'bolumler' => [
      $sb('Ders hakkım', 'Paketinizde kalan dersleri ve sıradaki rezervasyonunuzu görün.'),
      ['tip' => 'html', 'html' => $hak],
    ]],
    'iletisim' => ['title' => 'İletişim', 'bolumler' => [
      $sb('İletişim', 'Merkeze uğrayın ya da formdan yazın.'),
      ['tip' => 'iletisim', 'satirlar' => [['konum', 'Adres', 'Muratpaşa / Antalya'], ['saat', 'Ders saatleri', 'Hafta içi 07:00–21:30, hafta sonu 09:00–17:00'], ['whatsapp', 'WhatsApp', 'Rezervasyon ve paketler']],
        'form' => ['baslik' => 'Bize yazın', 'dugme' => 'Gönderin', 'alanlar' => [['text', 'ad', 'Adınız soyadınız', true], ['tel', 'tel', 'Telefon', true], ['metin', 'mesaj', 'Mesajınız', true]]],
        'harita' => 'Muratpaşa, Antalya'],
    ]],
    'panel' => ['title' => 'Yönetim paneli', 'bolumler' => [
      $sb('Yönetim paneli', 'Merkezin gördüğü ekran. Bir dersin kontenjanını değiştirin ya da dersi iptal edin; sonra ders programına bakın.'),
      ['tip' => 'panel', 'tema' => 'acik', 'not' => 'Gerçek sitede panel şifreyle korunur; rezervasyonlar ve paketler buradan izlenir, üyeye SMS ya da WhatsApp ile bildirim gider.'],
    ]],
  ],
];
