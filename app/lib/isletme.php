<?php
// İşletme bulucu: Google Places API (New) "Text Search" ile Antalya'daki işletmeleri bulur,
// web sitesi olmayanları ya da sitesi yalnızca sosyal medya / rezervasyon sayfası olanları ayırır.
// Anahtar: ayarlar.env → GOOGLE_PLACES_KEY. Kayıtlar: data/isletmeler.json. Mesaj GÖNDERMEZ, yalnız listeler.
final class Isletme {
  // Taranacak sektörler (Google'da aranacak kelimeler)
  const SEKTORLER = [
    'otel' => 'otel', 'pansiyon' => 'pansiyon', 'apart' => 'apart otel', 'butik' => 'butik otel',
    'tatilkoyu' => 'tatil köyü', 'hostel' => 'hostel', 'bungalov' => 'bungalov', 'villa' => 'kiralık villa',
  ];
  // Antalya'nın ilçe ve turizm bölgeleri
  const BOLGELER = [
    'Muratpaşa', 'Konyaaltı', 'Lara', 'Kepez', 'Döşemealtı', 'Aksu', 'Kemer', 'Beldibi', 'Göynük', 'Tekirova', 'Çıralı', 'Olimpos', 'Adrasan',
    'Kumluca', 'Finike', 'Demre', 'Kaş', 'Kalkan', 'Kaleköy', 'Belek', 'Serik', 'Side', 'Manavgat', 'Kızılağaç', 'Alanya', 'Mahmutlar', 'Konaklı',
    'Avsallar', 'Gazipaşa', 'Elmalı', 'Korkuteli', 'Saklıkent', 'Akseki', 'İbradı', 'Gündoğmuş',
  ];
  // Bu adreslere giden "site", gerçek bir işletme sitesi sayılmaz
  const SITE_DEGIL = [
    'instagram.com', 'facebook.com', 'fb.com', 'm.facebook.com', 'tiktok.com', 'youtube.com', 'x.com', 'twitter.com', 'wa.me', 'whatsapp.com', 'linktr.ee', 'linkin.bio',
    'booking.com', 'airbnb.', 'tripadvisor.', 'hotels.com', 'expedia.', 'agoda.', 'trivago.', 'etstur.com', 'tatilbudur.com', 'jollytur.com', 'otelz.com', 'tatilsepeti.com',
    'hotelrunner.com', 'business.site', 'sites.google.com', 'g.page', 'goo.gl', 'maps.app.goo.gl', 'google.com', 'wixsite.com', 'blogspot.', 'wordpress.com',
  ];
  const AYLIK_TAVAN = 950; // Google'ın aylık 1.000 ücretsiz isteğinin altında kal

  static function on(): bool { return env('GOOGLE_PLACES_KEY') !== ''; }

  static function kullanim(): array {
    $k = Store::read('isletme-kullanim', []);
    return ['ay' => date('Y-m'), 'istek' => ($k['ay'] ?? '') === date('Y-m') ? (int)($k['istek'] ?? 0) : 0];
  }
  private static function say(): void {
    Store::update('isletme-kullanim', [], function ($k) {
      if (($k['ay'] ?? '') !== date('Y-m')) $k = ['ay' => date('Y-m'), 'istek' => 0];
      $k['istek']++;
      return $k;
    });
  }

  // Bir arama (en çok 3 sayfa × 20 sonuç). Dönen: ['yeni' => n, 'toplam' => n, 'istek' => n] ya da ['hata' => '...']
  static function tara(string $sektor, string $bolge): array {
    if (!self::on()) return ['hata' => 'GOOGLE_PLACES_KEY ayarlı değil.'];
    if (!isset(self::SEKTORLER[$sektor]) || !in_array($bolge, self::BOLGELER, true)) return ['hata' => 'Geçersiz sektör ya da bölge.'];
    $sorgu = self::SEKTORLER[$sektor] . ' ' . $bolge . ' Antalya';
    $token = '';
    $bulunan = [];
    $istek = 0;
    for ($sayfa = 0; $sayfa < 3; $sayfa++) {
      if (self::kullanim()['istek'] >= self::AYLIK_TAVAN) return ['hata' => 'Bu ayın ücretsiz kullanım sınırına gelindi (' . self::AYLIK_TAVAN . ' istek). Gelecek ay devam edin.'];
      $govde = ['textQuery' => $sorgu, 'languageCode' => 'tr', 'regionCode' => 'TR', 'pageSize' => 20];
      if ($token !== '') $govde['pageToken'] = $token;
      $c = curl_init((env('PLACES_API_BASE') ?: 'https://places.googleapis.com') . '/v1/places:searchText');
      curl_setopt_array($c, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 25,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'X-Goog-Api-Key: ' . env('GOOGLE_PLACES_KEY'),
          'X-Goog-FieldMask: places.id,places.displayName,places.formattedAddress,places.nationalPhoneNumber,places.internationalPhoneNumber,places.websiteUri,places.rating,places.userRatingCount,places.googleMapsUri,places.businessStatus,places.primaryTypeDisplayName,nextPageToken'],
        CURLOPT_POSTFIELDS => json_encode($govde, JSON_UNESCAPED_UNICODE)]);
      $ham = curl_exec($c);
      $kod = (int)curl_getinfo($c, CURLINFO_HTTP_CODE);
      curl_close($c);
      self::say();
      $istek++;
      $j = json_decode((string)$ham, true) ?: [];
      if ($kod !== 200) return ['hata' => 'Google cevabı ' . $kod . ': ' . ($j['error']['message'] ?? 'bilinmeyen hata')];
      foreach ($j['places'] ?? [] as $p) $bulunan[] = $p;
      $token = (string)($j['nextPageToken'] ?? '');
      if ($token === '') break;
      sleep(1);
    }
    $yeni = 0;
    $simdi = date('c');
    Store::update('isletmeler', [], function ($liste) use ($bulunan, $sektor, $bolge, $simdi, &$yeni) {
      foreach ($bulunan as $p) {
        $id = (string)($p['id'] ?? '');
        if ($id === '') continue;
        $site = (string)($p['websiteUri'] ?? '');
        $eski = $liste[$id] ?? null;
        if (!$eski) $yeni++;
        $liste[$id] = array_merge($eski ?? ['ilk' => $simdi, 'not' => '', 'durum' => 'yeni'], [
          'ad' => (string)($p['displayName']['text'] ?? ''),
          'tur' => (string)($p['primaryTypeDisplayName']['text'] ?? ''),
          'adres' => (string)($p['formattedAddress'] ?? ''),
          'tel' => (string)($p['nationalPhoneNumber'] ?? ''),
          'tel_int' => (string)($p['internationalPhoneNumber'] ?? ''),
          'site' => $site,
          'site_durum' => !empty($eski['elle']) ? $eski['site_durum'] : self::siteTuru($site),
          'puan' => isset($p['rating']) ? (float)$p['rating'] : null,
          'yorum' => (int)($p['userRatingCount'] ?? 0),
          'harita' => (string)($p['googleMapsUri'] ?? ''),
          'acik' => (string)($p['businessStatus'] ?? ''),
          'sektor' => $sektor,
          'bolge' => $bolge,
          'son' => $simdi,
        ]);
      }
      return $liste;
    });
    return ['yeni' => $yeni, 'toplam' => count($bulunan), 'istek' => $istek];
  }

  // yok | sosyal (sosyal medya / rezervasyon sayfası) | var (kontrol edilmedi) | acilmiyor | calisiyor
  static function siteTuru(string $url): string {
    if (trim($url) === '') return 'yok';
    $host = strtolower((string)parse_url($url, PHP_URL_HOST));
    $host = preg_replace('/^www\./', '', $host);
    foreach (self::SITE_DEGIL as $d) {
      // "airbnb." gibi noktayla bitenler: airbnb.com, airbnb.com.tr… ; diğerleri: tam alan adı ya da alt alan adı (crystalhotels.com ≠ hotels.com)
      if (str_ends_with($d, '.') ? preg_match('/(^|\.)' . preg_quote($d, '/') . '/', $host) : ($host === $d || str_ends_with($host, '.' . $d))) return 'sosyal';
    }
    return 'var';
  }

  // Sitesi görünen işletmelerin sitesi gerçekten açılıyor mu (bir seferde en çok $n tane)
  static function siteKontrol(int $n = 15): int {
    // Eski sürümde yanlışlıkla "sosyal" sayılan gerçek siteleri yeniden kontrole al
    Store::update('isletmeler', [], function ($l) {
      foreach ($l as $id => $x) if (($x['site_durum'] ?? '') === 'sosyal' && empty($x['site_kod']) && self::siteTuru((string)$x['site']) === 'var') $l[$id]['site_durum'] = 'var';
      return $l;
    });
    $liste = Store::read('isletmeler', []);
    $sira = array_keys(array_filter($liste, fn($x) => ($x['site_durum'] ?? '') === 'var'));
    $sonuc = [];
    foreach (array_slice($sira, 0, $n) as $id) {
      $c = curl_init($liste[$id]['site']);
      curl_setopt_array($c, [CURLOPT_NOBODY => false, CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_MAXREDIRS => 5, CURLOPT_TIMEOUT => 8, CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_RANGE => '0-2000', CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; AlfalenSiteKontrol/1.0)']);
      curl_exec($c);
      $kod = (int)curl_getinfo($c, CURLINFO_HTTP_CODE);
      $son = (string)curl_getinfo($c, CURLINFO_EFFECTIVE_URL);
      curl_close($c);
      $durum = ($kod >= 200 && $kod < 400) ? 'calisiyor' : 'acilmiyor';
      if ($durum === 'calisiyor' && self::siteTuru($son) === 'sosyal') $durum = 'sosyal';
      $sonuc[$id] = [$durum, $kod];
    }
    if ($sonuc) Store::update('isletmeler', [], function ($l) use ($sonuc) {
      foreach ($sonuc as $id => [$d, $k]) if (isset($l[$id])) { $l[$id]['site_durum'] = $d; $l[$id]['site_kod'] = $k; }
      return $l;
    });
    return count($sonuc);
  }

  const DURUM_AD = ['yok' => 'Sitesi yok', 'sosyal' => 'Yalnız sosyal medya / rezervasyon sayfası', 'acilmiyor' => 'Sitesi açılmıyor', 'guvenlik' => 'Site güvenlik uyarısı veriyor', 'zayif' => 'Sitesi eski / boş / yapım aşamasında', 'var' => 'Sitesi var (kontrol bekliyor)', 'calisiyor' => 'Sitesi çalışıyor'];
  // Hedef sayılan durumlar (web sitesi teklif edilebilecekler)
  const HEDEF = ['yok', 'sosyal', 'acilmiyor', 'guvenlik', 'zayif'];

  // Elle düzeltme: durum, "geç" (listeden çıkar) ve not. Elle verilen durumu otomatik tarama/kontrol değiştirmez.
  static function guncelle(string $id, array $b): array {
    $sonuc = ['hata' => 'Kayıt bulunamadı'];
    Store::update('isletmeler', [], function ($l) use ($id, $b, &$sonuc) {
      if (!isset($l[$id])) return $l;
      if (isset($b['site_durum'])) {
        $d = (string)$b['site_durum'];
        if ($d === 'oto') { unset($l[$id]['elle']); $l[$id]['site_durum'] = self::siteTuru((string)$l[$id]['site']); }
        elseif (isset(self::DURUM_AD[$d])) { $l[$id]['site_durum'] = $d; $l[$id]['elle'] = true; }
      }
      if (isset($b['gec'])) $l[$id]['gec'] = (bool)$b['gec'];
      if (isset($b['not'])) $l[$id]['not'] = mb_substr(trim((string)$b['not']), 0, 1000);
      $l[$id]['kontrol_tarih'] = date('c');
      $sonuc = ['tamam' => true, 'site_durum' => $l[$id]['site_durum'], 'ad' => self::DURUM_AD[$l[$id]['site_durum']] ?? ''];
      return $l;
    });
    return $sonuc;
  }

  // Excel'de düzgün açılan CSV (UTF-8 BOM, noktalı virgül)
  static function csv(array $liste): string {
    $o = fopen('php://temp', 'r+');
    fwrite($o, "\xEF\xBB\xBF");
    fputcsv($o, ['Ad', 'Tür', 'Bölge', 'Sektör', 'Site durumu', 'Site', 'Telefon', 'Uluslararası telefon', 'Puan', 'Yorum sayısı', 'Adres', 'Google Haritalar', 'İşletme durumu', 'İlk bulunma', 'Elle kontrol', 'Geç', 'Not'], ';');
    foreach ($liste as $x) fputcsv($o, [$x['ad'], $x['tur'], $x['bolge'], self::SEKTORLER[$x['sektor']] ?? $x['sektor'], self::DURUM_AD[$x['site_durum']] ?? $x['site_durum'], $x['site'], $x['tel'], $x['tel_int'],
      $x['puan'] === null ? '' : str_replace('.', ',', (string)$x['puan']), $x['yorum'], $x['adres'], $x['harita'], $x['acik'], substr((string)$x['ilk'], 0, 10), substr((string)($x['kontrol_tarih'] ?? ''), 0, 10), empty($x['gec']) ? '' : 'evet', $x['not'] ?? ''], ';');
    rewind($o);
    return stream_get_contents($o);
  }

  // Listeyi filtrele ve sırala: önce sitesi olmayan, sonra yorum sayısı çok olan
  static function liste(array $f): array {
    $l = [];
    foreach (Store::read('isletmeler', []) as $id => $x) $l[] = ['id' => (string)$id] + $x;
    $l = array_filter($l, function ($x) use ($f) {
      if (($x['acik'] ?? '') === 'CLOSED_PERMANENTLY') return false;
      $d = $f['durum'] ?? 'hedef';
      if ($d === 'gec') return !empty($x['gec']);
      if ($d === 'hedef' && (!empty($x['gec']) || !in_array($x['site_durum'], self::HEDEF, true))) return false;
      if ($d === 'notlu' && trim((string)($x['not'] ?? '')) === '') return false;
      if ($d !== '' && !in_array($d, ['hedef', 'notlu'], true) && $x['site_durum'] !== $d) return false;
      if (!empty($f['sektor']) && $x['sektor'] !== $f['sektor']) return false;
      if (!empty($f['bolge']) && $x['bolge'] !== $f['bolge']) return false;
      if (!empty($f['telli']) && $x['tel'] === '') return false;
      return true;
    });
    $oncelik = ['yok' => 0, 'acilmiyor' => 1, 'guvenlik' => 1, 'zayif' => 2, 'sosyal' => 2, 'var' => 3, 'calisiyor' => 4];
    usort($l, fn($a, $b) => [$oncelik[$a['site_durum']] ?? 9, -$a['yorum']] <=> [$oncelik[$b['site_durum']] ?? 9, -$b['yorum']]);
    return $l;
  }
}
