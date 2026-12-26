<?php
// Instagram yorum → DM otomasyonu (@alfalen.web)
// Biri gönderinin altına anahtar kelime (ör. GOOGLE) yazınca: kişiye Instagram DM'den rehber bağlantısı gider
// (Meta "private reply": yorum başına bir mesaj, yorumdan sonraki 7 gün içinde), yorumun altına kısa bir cevap yazılır.
// Kurallar: app/ig-kurallar.json (git'te). İşlenen yorumlar ve kayıt: data/ig-*.json (git'e girmez).
// Çalışma: yorumlar düzenli taranır (cron.php her çalıştığında, /api/ig-tara?k=… çağrıldığında ve sayfa ziyaretlerinde en çok
// 2 dakikada bir). Meta webhook'u (POST /api/instagram) de hazırdır; Meta "Advanced Access" verirse tarama yerine anında çalışır.
// Ayarlar (yalnız sunucudaki app/ayarlar.env):
//   IG_TOKEN (Instagram User access token, 60 gün; sistem 30 günde bir kendisi yeniler), IG_USER_ID,
//   IG_API_VERSION (varsayılan v23.0), IG_TARAMA_ANAHTARI (dışarıdan tarama tetikleme), IG_VERIFY_TOKEN, IG_APP_SECRET (webhook)
final class Instagram {
  const HOST = 'https://graph.instagram.com';
  const PENCERE_GUN = 7;      // Meta: yorumdan sonra 7 gün içinde özel yanıt
  const MEDYA_GUN = 45;       // bu kadar günden eski gönderilere bakılmaz
  const ARALIK_SN = 110;      // iki tarama arası en az

  static function on(): bool { return self::token() !== '' && env('IG_USER_ID') !== ''; }

  static function token(): string {
    $t = Store::read('ig-token', []);
    return (string)($t['token'] ?? '') ?: env('IG_TOKEN');
  }

  static function kurallar(): array {
    $j = json_decode((string)@file_get_contents(APP_DIR . '/ig-kurallar.json'), true);
    return array_values(array_filter($j['kurallar'] ?? [], fn($k) => empty($k['kapali'])));
  }

  // Türkçe büyük/küçük ve noktalı/noktasız harf farkını yok sayar: "sitem", "SİTEM", "Sıtem" → "SITEM"
  static function normal(string $s): string {
    $s = strtr($s, ['i' => 'I', 'ı' => 'I', 'İ' => 'I', 'ş' => 'S', 'Ş' => 'S', 'ğ' => 'G', 'Ğ' => 'G', 'ü' => 'U', 'Ü' => 'U', 'ö' => 'O', 'Ö' => 'O', 'ç' => 'C', 'Ç' => 'C', 'â' => 'A', 'Â' => 'A']);
    $s = mb_strtoupper($s);
    return trim(preg_replace('/[^A-Z0-9]+/u', ' ', $s));
  }

  // Yorum hangi kurala uyuyor? (Aşama 35)
  // 1) Anahtar kelime ayrı kelime olarak ya da Türkçe ekiyle geçer: "REHBER", "rehberi gönder", "ayarları atar mısın", "fiyatı nedir".
  //    Ek yalnız bilinen hâl/çoğul/iyelik eklerinden olabilir; böylece "görüntü" GÖRÜN'ü, "sitemiz" SİTEM'i tetiklemez.
  // 2) Gönderiye özel: yorum genel bir istekse ("rehber", "gönder", "link", "ben de istiyorum"…) gönderinin açıklamasındaki
  //    "yorumlara X yaz" kelimesinin rehberi gider; genel REHBER (tüm rehberler) yalnız gönderide kelime yoksa gider.
  const EKLER = '/^(LAR|LER)?(I|U|E|A|IN|UN|NI|NU|YI|YU|YA|YE|NA|NE|DA|DE|TA|TE|DAN|DEN|TAN|TEN|INI|UNU|INIZ|UNUZ|NIZ|NUZ|IMIZ|UMUZ|M|IM|UM|MI|MU|N|NIN|NUN)?$/';
  const ISTEK = ['REHBER', 'GONDER', 'YOLLA', 'AT', 'ATAR', 'ATARMISIN', 'ATARMISINIZ', 'ATIN', 'ATABILIR', 'ATABILIRMISIN', 'LINK', 'BAGLANTI', 'DM', 'ISTIYORUM', 'ISTERIM', 'BENDE', 'BEN DE', 'ILETIR'];
  static function kelimeVar(string $n, string $w): bool {
    if ($w === '' ) return false;
    if (str_contains($n, " $w ")) return true;                      // tam kelime (çok kelimeliler dahil: "ALAN ADI")
    if (str_contains($w, ' ') || mb_strlen($w) < 4) return false;  // kısa kelimelere ek eşleşmesi yok
    foreach (explode(' ', trim($n)) as $t)
      if (str_starts_with($t, $w) && preg_match(self::EKLER, substr($t, strlen($w)))) return true;
    return false;
  }
  static function kuralKelime(string $n, array $k): bool {
    foreach ((array)($k['kelimeler'] ?? []) as $w) if (self::kelimeVar($n, self::normal((string)$w))) return true;
    return false;
  }
  // Gönderi açıklamasındaki "yorumlara X yaz" kelimesinin kuralı
  static function gonderiKurali(string $aciklama, array $kurallar): ?array {
    if ($aciklama === '' || !preg_match_all('/YORUMLARA ([A-Z0-9]+(?: [A-Z0-9]+)?) YAZ/', self::normal($aciklama), $m)) return null;
    foreach (array_reverse($m[1]) as $x) {          // açıklamadaki son çağrı esas
      $x = ' ' . $x . ' ';
      foreach ($kurallar as $k) if (empty($k['genel']) && self::kuralKelime($x, $k)) return $k;
    }
    return null;
  }
  static function eslesen(string $yorum, ?string $medya = null, ?string $aciklama = null): ?array {
    $n = ' ' . self::normal($yorum) . ' ';
    $kurallar = array_values(array_filter(self::kurallar(), fn($k) => empty($k['medya']) || $medya === null || in_array($medya, (array)$k['medya'], true)));
    $bulunan = null;
    foreach ($kurallar as $k) if (self::kuralKelime($n, $k)) { $bulunan = $k; break; }
    if ($bulunan && empty($bulunan['genel'])) return $bulunan;      // belirli bir kelime yazılmış
    if ($aciklama === null && $medya !== null) $aciklama = self::aciklama($medya);
    // Aşama 51: açıklamasında kuralın 'aciklamada' ifadesi geçen gönderide her yorum o kurala gider (ör. "yorumlara işletmenin adını yaz")
    $na = ' ' . self::normal((string)$aciklama) . ' ';
    foreach ($kurallar as $k) foreach ((array)($k['aciklamada'] ?? []) as $ifade)
      if ($ifade !== '' && str_contains($na, ' ' . self::normal((string)$ifade) . ' ')) return $k;
    $istek = $bulunan !== null;
    if (!$istek) foreach (self::ISTEK as $w) if (self::kelimeVar($n, $w)) { $istek = true; break; }
    if ($istek && ($g = self::gonderiKurali((string)$aciklama, $kurallar))) return $g;
    return $bulunan;                                                // genel REHBER ya da hiçbiri
  }
  // Gönderi açıklaması (önbellekli; tarama sırasında doldurulur, webhook'ta gerekirse API'den alınır)
  static function aciklama(string $mid): string {
    if ($mid === '') return '';
    $c = Store::read('ig-aciklama', []);
    if (isset($c[$mid])) return (string)$c[$mid];
    if (!self::on()) return '';
    $r = self::api('GET', $mid, ['fields' => 'caption']);
    if (!$r['ok']) return '';
    $t = (string)($r['data']['caption'] ?? '');
    $c[$mid] = $t; Store::write('ig-aciklama', array_slice($c, -150, null, true));
    return $t;
  }

  static function api(string $method, string $path, array $q = [], ?array $json = null): array {
    $url = self::HOST . '/' . (env('IG_API_VERSION') ?: 'v23.0') . '/' . ltrim($path, '/');
    if ($q) $url .= '?' . http_build_query($q);
    $ch = curl_init($url);
    $h = ['Authorization: Bearer ' . self::token()];
    $o = [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20, CURLOPT_CUSTOMREQUEST => $method];
    if ($json !== null) { $h[] = 'Content-Type: application/json'; $o[CURLOPT_POSTFIELDS] = json_encode($json, JSON_UNESCAPED_UNICODE); }
    $o[CURLOPT_HTTPHEADER] = $h;
    curl_setopt_array($ch, $o);
    $raw = (string)curl_exec($ch); $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE); $err = curl_error($ch); curl_close($ch);
    $d = json_decode($raw, true) ?: [];
    if ($code >= 200 && $code < 300 && empty($d['error'])) return ['ok' => true, 'data' => $d];
    return ['ok' => false, 'error' => (string)($d['error']['message'] ?? $err ?: "HTTP $code"), 'code' => (int)($d['error']['code'] ?? $code)];
  }

  // Uzun ömürlü token 60 gün geçerli; 30 günden eskiyse yenilenir (Meta: en az 24 saatlik token yenilenebilir)
  static function tokenYenile(bool $zorla = false): void {
    $t = Store::read('ig-token', []);
    // İlk çalışma: ayarlar.env'deki token yeni üretilmiş kabul edilir, 30 gün sonra ilk yenileme yapılır
    // ayarlar.env'ye YENİ bir token yazıldıysa (ör. yeni izinle üretildi) kayıtlı token yerine o kullanılır
    $env = env('IG_TOKEN');
    if ($env !== '' && (empty($t['token']) || ($t['kaynak'] ?? '') !== sha1($env))) { Store::write('ig-token', $t = ['token' => $env, 'at' => time(), 'bitis' => time() + 60 * 86400, 'kaynak' => sha1($env)]); }
    if (!$zorla && (int)($t['at'] ?? 0) > time() - 30 * 86400) return;
    $ch = curl_init(self::HOST . '/refresh_access_token?' . http_build_query(['grant_type' => 'ig_refresh_token', 'access_token' => self::token()]));
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20]);
    $d = json_decode((string)curl_exec($ch), true) ?: []; curl_close($ch);
    if (!empty($d['access_token'])) {
      Store::write('ig-token', ['token' => $d['access_token'], 'at' => time(), 'bitis' => time() + (int)($d['expires_in'] ?? 5184000), 'kaynak' => $t['kaynak'] ?? sha1(env('IG_TOKEN'))]);
      self::kaydet(['tur' => 'token', 'ok' => true, 'not' => 'token yenilendi']);
    } else {
      self::kaydet(['tur' => 'token', 'ok' => false, 'not' => 'token yenilenemedi: ' . ($d['error']['message'] ?? 'bilinmiyor')]);
      self::uyar('Instagram token yenilenemedi: ' . ($d['error']['message'] ?? 'bilinmiyor') . "\nTarih geçmeden yeni token gerekir (alfalen.com/yonetim/instagram).");
    }
  }

  // Sayfa ziyaretlerinde arka planda (en çok ARALIK_SN'de bir)
  static function tick(): void {
    if (!self::on()) return;
    $f = DATA_DIR . '/.ig-tick';
    if (is_file($f) && time() - (int)filemtime($f) < self::ARALIK_SN) return;
    @touch($f);
    later(function () { self::tara(); if (class_exists('IgDm')) { IgDm::tara(); IgYayin::tara(); } });
  }

  // Son gönderilerin yorumlarını tarar, kurala uyan yeni yorumlara yanıt verir. Dönen: özet
  static function tara(): array {
    if (!self::on()) return ['ok' => false, 'hata' => 'Instagram ayarlı değil'];
    $kilit = fopen(DATA_DIR . '/.ig-tara.lock', 'c');
    if (!flock($kilit, LOCK_EX | LOCK_NB)) return ['ok' => true, 'not' => 'zaten taranıyor'];
    try {
      @touch(DATA_DIR . '/.ig-tick');
      self::tokenYenile();
      $r = self::api('GET', env('IG_USER_ID') . '/media', ['fields' => 'id,timestamp,comments_count,permalink,caption', 'limit' => 25]);
      $durum = Store::read('ig-durum', []);
      $durum['son_tarama'] = time();
      if (!$r['ok']) {
        $durum['son_hata'] = $r['error']; $durum['son_hata_at'] = time();
        Store::write('ig-durum', $durum);
        if ((int)($durum['uyari_at'] ?? 0) < time() - 86400) { $durum['uyari_at'] = time(); Store::write('ig-durum', $durum); self::uyar('Instagram yorumları okunamıyor: ' . $r['error']); }
        return ['ok' => false, 'hata' => $r['error']];
      }
      unset($durum['son_hata']);
      $sayac = $durum['sayac'] ?? [];
      $islenen = Store::read('ig-islenen', []);
      $yeni = 0; $yanit = 0; $acik = Store::read('ig-aciklama', []);
      foreach ($r['data']['data'] ?? [] as $m) if (isset($m['caption'])) $acik[(string)$m['id']] = (string)$m['caption'];
      Store::write('ig-aciklama', array_slice($acik, -150, null, true));
      foreach ($r['data']['data'] ?? [] as $m) {
        $mid = (string)$m['id'];
        if (strtotime((string)($m['timestamp'] ?? '')) < time() - self::MEDYA_GUN * 86400) continue;
        $cc = (int)($m['comments_count'] ?? 0);
        if (($sayac[$mid] ?? -1) === $cc) continue; // yorum sayısı değişmedi
        $c = self::api('GET', "$mid/comments", ['fields' => 'id,text,timestamp,from,username', 'limit' => 50]);
        if (!$c['ok']) continue;
        foreach ($c['data']['data'] ?? [] as $y) {
          $yeni++;
          if (self::isle($y, $mid, (string)($m['permalink'] ?? ''), $islenen)) $yanit++;
        }
        $sayac[$mid] = $cc;
      }
      $durum['sayac'] = $sayac;
      Store::write('ig-durum', $durum);
      Store::write('ig-islenen', array_slice($islenen, -5000, null, true));
      return ['ok' => true, 'yorum' => $yeni, 'yanit' => $yanit];
    } finally { flock($kilit, LOCK_UN); fclose($kilit); }
  }

  // Tek yorum: kurala uyuyorsa DM + yorum cevabı. $islenen referansla güncellenir.
  static function isle(array $y, string $mid, string $link, array &$islenen): bool {
    $cid = (string)($y['id'] ?? '');
    if ($cid === '' || isset($islenen[$cid])) return false;
    $kimden = (string)($y['from']['id'] ?? '');
    $kadi = (string)($y['from']['username'] ?? $y['username'] ?? '');
    $islenen[$cid] = time();
    if ($kimden === env('IG_USER_ID') || strcasecmp($kadi, env('IG_KULLANICI_ADI', 'alfalen.web')) === 0) return false; // kendi yorumumuz
    if (strtotime((string)($y['timestamp'] ?? '')) < time() - self::PENCERE_GUN * 86400 + 3600) return false;    // 7 gün geçti
    $k = self::eslesen((string)($y['text'] ?? ''), $mid);
    if (!$k) return class_exists('IgDm') && IgDm::yorumCevap($y, $link);
    $ad = $kadi !== '' ? '@' . $kadi : '';
    $isim = '';
    if (!empty($k['aciklamada']) && function_exists('demo_ad_temizle')) {          // yorumdaki işletme adı (Aşama 51)
      $isim = demo_ad_temizle((string)($y['text'] ?? ''));
      $ni = ' ' . self::normal($isim) . ' ';
      foreach (self::ISTEK as $w) if (self::kelimeVar($ni, $w)) { $isim = ''; break; }  // "gönder", "link" gibi genel istekler ad sayılmaz
    }
    $dmMetin = (string)(($isim === '' && !empty($k['dm_adsiz'])) ? $k['dm_adsiz'] : $k['dm']);
    $dm = strtr($dmMetin, ['{kullanici}' => $ad, '{site}' => site_url(), '{ad}' => $isim, '{ad_url}' => rawurlencode($isim)]);
    $d = self::api('POST', env('IG_USER_ID') . '/messages', [], ['recipient' => ['comment_id' => $cid], 'message' => ['text' => $dm]]);
    $cevaplar = (array)($k['yorum_cevaplari'] ?? []);
    $c = ['ok' => false, 'error' => 'yok'];
    if ($cevaplar) $c = self::api('POST', "$cid/replies", [], ['message' => $cevaplar[array_rand($cevaplar)]]);
    self::kaydet(['tur' => 'yorum', 'kural' => $k['ad'] ?? '', 'kullanici' => $kadi, 'yorum' => mb_substr((string)($y['text'] ?? ''), 0, 200), 'medya' => $link,
      'ok' => $d['ok'], 'not' => $d['ok'] ? 'DM gönderildi' . ($c['ok'] ? ' + yorum cevabı' : '') : 'DM gönderilemedi: ' . $d['error']]);
    if (!empty($k['bildir']) || !$d['ok']) {
      self::uyar(($d['ok'] ? '📩 Instagram: ' : '⚠️ Instagram DM gönderilemedi: ') . ($ad ?: 'biri') . ' "' . ($k['ad'] ?? '') . '" yazdı', ($k['bildirim_notu'] ?? '') . "\nYorum: " . mb_substr((string)($y['text'] ?? ''), 0, 300) . "\n" . $link . ($d['ok'] ? '' : "\nHata: " . $d['error']));
    }
    return $d['ok'];
  }

  // Meta webhook (comments alanı): gelen yorum doğrudan işlenir
  static function webhook(array $body): void {
    $islenen = Store::read('ig-islenen', []);
    foreach ($body['entry'] ?? [] as $e) foreach ($e['changes'] ?? [] as $ch) {
      if (($ch['field'] ?? '') !== 'comments') continue;
      $v = $ch['value'] ?? [];
      self::isle(['id' => $v['id'] ?? '', 'text' => $v['text'] ?? '', 'timestamp' => gmdate('c'), 'from' => $v['from'] ?? []], (string)($v['media']['id'] ?? ''), '', $islenen);
    }
    Store::write('ig-islenen', array_slice($islenen, -5000, null, true));
  }
  static function verify(array $q): ?string {
    $tok = env('IG_VERIFY_TOKEN');
    if ($tok === '' || ($q['hub_mode'] ?? '') !== 'subscribe' || !hash_equals($tok, (string)($q['hub_verify_token'] ?? ''))) return null;
    return (string)($q['hub_challenge'] ?? '');
  }
  static function signatureOk(string $raw): bool {
    $s = env('IG_APP_SECRET');
    if ($s === '') return false;
    $sig = (string)($_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '');
    return $sig !== '' && hash_equals('sha256=' . hash_hmac('sha256', $raw, $s), $sig);
  }

  static function kaydet(array $e): void {
    $e = ['at' => time()] + $e;
    Store::update('ig-kayit', [], function ($l) use ($e) { $l[] = $e; return array_slice($l, -400); });
  }
  static function uyar(string $baslik, string $detay = ''): void {
    if (class_exists('Asistan') && WhatsApp::on()) Asistan::team($baslik, '@alfalen.web', $detay ?: $baslik);
  }

  static function durum(): array {
    $d = Store::read('ig-durum', []);
    $t = Store::read('ig-token', []);
    return ['on' => self::on(), 'son_tarama' => (int)($d['son_tarama'] ?? 0), 'son_hata' => (string)($d['son_hata'] ?? ''),
      'token_bitis' => (int)($t['bitis'] ?? 0), 'kayit' => array_reverse(Store::read('ig-kayit', []))];
  }
}
