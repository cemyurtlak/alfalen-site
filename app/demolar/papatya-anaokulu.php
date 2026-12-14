<?php
// Tanıtım sayfası (10.000 TL) · Okul örneği: tek sayfa anaokulu
return [
  'paket' => 'tanitim', 'sektor' => 'okul',
  'ad' => 'Papatya Anaokulu', 'slogan' => 'Konyaaltı',
  'aciklama' => 'Konyaaltı’nda 3–6 yaş anaokulu: oyun temelli eğitim, İngilizce, bahçe ve servis.',
  'renk' => '#e08a1e', 'fontlar' => ['Bricolage Grotesque'], 'on_yukle' => ['bricolage-grotesque-latin-wght-normal.woff2'],
  'logo' => '<span class="logo-yazi">papatya<small>anaokulu</small></span>',
  'menu' => [['Programımız', 'program'], ['Bir günümüz', 'gun'], ['İletişim', 'iletisim']],
  'ust_dugme' => ['Okulu gezin', 'iletisim'],
  'alt_yazi' => 'Konyaaltı’nda 3–6 yaş anaokulu.',
  'alt_bilgi' => [['Adres', 'Konyaaltı / Antalya'], ['Hafta içi', '07:30–18:30'], ['Yaş grubu', '3–6 yaş']],
  'sayfalar' => ['' => ['bolumler' => [
    ['tip' => 'kahraman', 'gorsel' => 'okul-k5', 'alt' => 'Sınıf', 'ust' => 'Konyaaltı · Antalya',
      'baslik' => 'Oyunla öğrenen,<br><em>bahçede büyüyen</em>',
      'metin' => '3–6 yaş için oyun temelli eğitim, her gün İngilizce, bahçe saati ve ev yemekleri. Okulu gezmek için randevu alın.',
      'dugmeler' => [['Okulu gezin', '#iletisim'], ['Programımız', '#program']],
      'bilgi' => [['Yaş', '3–6'], ['Sınıf mevcudu', 'En fazla 14'], ['Servis', 'Konyaaltı ve Muratpaşa']]],
    ['tip' => 'ozellikler', 'id' => 'program', 'baslik' => 'Programımız', 'ogeler' => [
      ['yildiz', 'Oyun temelli eğitim', 'MEB okul öncesi programı'], ['konum', 'Her gün İngilizce', 'Şarkı ve oyunla'], ['takvim', 'Bahçe saati', 'Her gün açık havada'],
      ['kalkan', 'Ev yemekleri', 'Mutfağımızda hazırlanır'], ['kart', 'Sanat ve müzik', 'Haftada üç gün'], ['tarama', 'Veli bilgilendirme', 'Günlük fotoğraf ve not']]],
    ['tip' => 'liste', 'id' => 'gun', 'tema' => 'acik', 'baslik' => 'Bir günümüz', 'ogeler' => [['07:30–09:00', 'Karşılama ve kahvaltı'], ['09:00–11:30', 'Etkinlikler ve İngilizce'], ['11:30–12:30', 'Öğle yemeği'], ['12:30–14:30', 'Dinlenme'], ['14:30–16:30', 'Bahçe, sanat ve müzik'], ['16:30–18:30', 'İkindi kahvaltısı ve serbest oyun']]],
    ['tip' => 'iletisim', 'id' => 'iletisim', 'baslik' => 'Okulu gezin', 'ozet' => 'Okulu çocuğunuzla birlikte gezmek için WhatsApp’tan yazın; size uygun bir saat ayarlayalım.',
      'satirlar' => [['konum', 'Adres', 'Konyaaltı / Antalya'], ['saat', 'Çalışma saatleri', 'Hafta içi 07:30–18:30'], ['whatsapp', 'WhatsApp', 'Kayıt ve gezi randevusu']],
      'harita' => 'Konyaaltı, Antalya'],
  ]]],
];
