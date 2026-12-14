<?php
// Tanıtım sayfası (10.000 TL) · Hukuk bürosu örneği: tek sayfa. Avukatlık meslek kurallarına uygun: fiyat, referans, başarı iddiası yok.
return [
  'paket' => 'tanitim', 'sektor' => 'hukuk',
  'ad' => 'Terazi Hukuk Bürosu', 'slogan' => 'Muratpaşa',
  'aciklama' => 'Muratpaşa’da hukuk bürosu: aile, iş, kira ve ticaret hukuku alanlarında danışmanlık ve dava takibi.',
  'renk' => '#1f2a3a', 'fontlar' => ['Newsreader', 'Inter Tight'], 'on_yukle' => ['newsreader-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi">Terazi<small>hukuk bürosu</small></span>',
  'menu' => [['Çalışma alanları', 'alanlar'], ['Büro', 'buro'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Görüşme randevusu', 'iletisim'],
  'alt_yazi' => 'Muratpaşa / Antalya’da hukuk bürosu.',
  'alt_bilgi' => [['Adres', 'Muratpaşa / Antalya'], ['Hafta içi', '09:00–18:00'], ['Görüşme', 'Randevuyla']],
  'sayfalar' => ['' => ['bolumler' => [
    ['tip' => 'kahraman', 'gorsel' => 'hukuk-k1', 'alt' => 'Toplantı odası', 'ust' => 'Muratpaşa · Antalya',
      'baslik' => 'Hukuki sorununuzu<br><em>önce dinliyoruz</em>',
      'metin' => 'Aile, iş, kira ve ticaret hukuku alanlarında danışmanlık veriyor ve dava takibi yapıyoruz. Görüşmeler randevuyla yapılır.',
      'dugmeler' => [['Görüşme randevusu', '#iletisim'], ['Çalışma alanları', '#alanlar']],
      'bilgi' => [['Görüşme', 'Randevuyla'], ['Dil', 'Türkçe, İngilizce'], ['Çalışma', 'Hafta içi 09:00–18:00']]],
    ['tip' => 'ozellikler', 'id' => 'alanlar', 'baslik' => 'Çalışma alanları', 'ogeler' => [
      ['kalkan', 'Aile hukuku', 'Boşanma, velayet, nafaka, mal paylaşımı'], ['kart', 'İş hukuku', 'İşçi ve işveren uyuşmazlıkları'], ['konum', 'Kira hukuku', 'Tahliye, kira tespiti, kira alacağı'],
      ['tarama', 'Ticaret hukuku', 'Şirket kuruluşu, sözleşmeler'], ['takvim', 'İcra hukuku', 'Takip ve itiraz süreçleri'], ['yildiz', 'Gayrimenkul', 'Tapu ve ortaklığın giderilmesi']]],
    ['tip' => 'metin-gorsel', 'id' => 'buro', 'tema' => 'acik', 'ust' => 'Büro', 'h' => 'Nasıl çalışıyoruz', 'metin' => "İlk görüşmede durumunuzu ve belgelerinizi dinliyor, izlenebilecek yolları ve süreçleri anlatıyoruz. Vekâlet verirseniz dosyanızın her aşamasında sizi bilgilendiriyoruz.\n\nAvukatlık ücreti, işin niteliğine göre yazılı sözleşmeyle ve Avukatlık Asgari Ücret Tarifesi dikkate alınarak belirlenir.", 'gorsel' => 'hukuk-k3'],
    ['tip' => 'iletisim', 'id' => 'iletisim', 'baslik' => 'Görüşme randevusu', 'ozet' => 'Randevu için arayın ya da WhatsApp’tan yazın. Lütfen mesajınıza dosya ayrıntısı ya da belge eklemeyin; bunları görüşmede konuşalım.',
      'satirlar' => [['konum', 'Adres', 'Muratpaşa / Antalya'], ['saat', 'Çalışma saatleri', 'Hafta içi 09:00–18:00'], ['whatsapp', 'WhatsApp', 'Yalnız randevu için']],
      'harita' => 'Muratpaşa, Antalya'],
  ]]],
];
