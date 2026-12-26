<?php
// Instagram otomasyonu, 2. bölüm (Aşama 26) — @alfalen.web
//  IgDm   : gelen DM'leri tarar; anahtar kelimeye rehber gönderir, diğer mesajlara Alfalen asistanı (Claude) cevap verir,
//           teklif/site incelemesi gibi konuşmaları özetiyle Cem'e WhatsApp'tan bildirir. Cem DM'ye kendisi yazarsa
//           o konuşmada asistan INSAN_SAAT boyunca susar. Yalnız son 24 saatteki mesajlara cevap verilir (Meta kuralı).
//           Kurala uymayan SORU niteliğindeki yorumlara da kısa, herkese açık bir cevap yazar (IgDm::yorumCevap).
//  IgYayin: app/ig-plan.json'daki paylaşım takvimini zamanı gelince Instagram'a yayınlar (resim, carousel, reels).
//           Görseller/videolar git'e girmez: /yonetim/instagram'dan yüklenir, sunucuda /ig-medya/<id>/ altında durur.
//           Yayın için token'da instagram_business_content_publish izni gerekir; izin yoksa Cem'e bildirim gider.
// Ayarlar: IG_DM_ASISTAN=0 → DM asistanı kapalı, IG_YAYIN=0 → otomatik yayın kapalı.

final class IgDm {
  const INSAN_SAAT = 12;
  const PENCERE_SN = 86400;

  static function on(): bool { return Instagram::on() && env('IG_DM_ASISTAN') !== '0' && env('ANTHROPIC_API_KEY') !== ''; }

  static function tara(): array {
    if (!self::on()) return ['ok' => false, 'not' => 'kapalı'];
    $kilit = fopen(DATA_DIR . '/.ig-dm.lock', 'c');
    if (!flock($kilit, LOCK_EX | LOCK_NB)) return ['ok' => true, 'not' => 'zaten taranıyor'];
    try { return self::tara2(); } finally { flock($kilit, LOCK_UN); fclose($kilit); }
  }
  private static function tara2(): array {
    $d = Store::read('ig-dm', []);
    $d += ['baslangic' => time(), 'konusma' => [], 'bot' => []];
    $me = env('IG_USER_ID');
    $r = Instagram::api('GET', "$me/conversations", ['platform' => 'instagram', 'fields' => 'id,updated_time', 'limit' => 20]);
    if (!$r['ok']) {
      if ((int)($d['uyari_at'] ?? 0) < time() - 86400) { $d['uyari_at'] = time(); Store::write('ig-dm', $d); Instagram::uyar('Instagram DM’leri okunamıyor', $r['error']); }
      return ['ok' => false, 'hata' => $r['error']];
    }
    $cevap = 0;
    foreach ($r['data']['data'] ?? [] as $k) {
      $cid = (string)$k['id']; $u = strtotime((string)($k['updated_time'] ?? '')) ?: 0;
      if ($u < $d['baslangic'] || ($d['konusma'][$cid]['u'] ?? 0) >= $u) continue;
      $m = Instagram::api('GET', $cid, ['fields' => 'messages.limit(12){id,created_time,from,to,message}']);
      if (!$m['ok']) continue;
      $msgs = array_reverse($m['data']['messages']['data'] ?? []); // eskiden yeniye
      if (self::isle($cid, $msgs, $d)) $cevap++;
      $d['konusma'][$cid]['u'] = $u;
    }
    $d['bot'] = array_slice($d['bot'], -500, null, true);
    if (count($d['konusma']) > 600) $d['konusma'] = array_slice($d['konusma'], -400, null, true);
    $d['son'] = time();
    Store::write('ig-dm', $d);
    return ['ok' => true, 'cevap' => $cevap];
  }

  // Bir konuşma: bizim son mesajımızdan sonra gelen kişi mesajlarını toplar, gerekiyorsa cevaplar
  private static function isle(string $cid, array $msgs, array &$d): bool {
    $me = env('IG_USER_ID');
    $kisi = ''; $kadi = ''; $bekleyen = []; $insanSon = 0;
    foreach ($msgs as $x) {
      $from = (string)($x['from']['id'] ?? '');
      $t = strtotime((string)($x['created_time'] ?? '')) ?: 0;
      if ($from === $me) {
        $bekleyen = [];
        if (!isset($d['bot'][(string)$x['id']])) $insanSon = max($insanSon, $t); // Cem elle yazdı
        continue;
      }
      $kisi = $from; $kadi = (string)($x['from']['username'] ?? $kadi);
      if ($t >= $d['baslangic'] && !isset($d['konusma'][$cid]['islenen'][(string)$x['id']])) $bekleyen[] = $x;
    }
    if (!$bekleyen || $kisi === '') return false;
    foreach ($bekleyen as $x) $d['konusma'][$cid]['islenen'][(string)$x['id']] = 1;
    $d['konusma'][$cid]['islenen'] = array_slice($d['konusma'][$cid]['islenen'] ?? [], -40, null, true);
    $son = end($bekleyen);
    if ((strtotime((string)$son['created_time']) ?: 0) < time() - self::PENCERE_SN + 600) return false; // 24 saat geçti
    if ($insanSon > time() - self::INSAN_SAAT * 3600) return false; // Cem konuşmada
    $metin = trim(implode("\n", array_map(fn($x) => (string)($x['message'] ?? ''), $bekleyen)));
    $ad = $kadi !== '' ? '@' . $kadi : '';
    if ($metin === '') { // fotoğraf, ses, hikâye yanıtı vb.
      Instagram::uyar('📷 Instagram DM: ' . ($ad ?: 'biri') . ' dosya/medya gönderdi', 'Instagram gelen kutusundan bakın.');
      return false;
    }
    // Tek başına anahtar kelime yazdıysa (ör. "FİYAT") ilgili rehber gider
    $k = mb_strlen($metin) <= 40 ? Instagram::eslesen($metin) : null;
    if ($k && empty($k['bildir'])) {
      $yanit = strtr((string)$k['dm'], ['{kullanici}' => $ad, '{site}' => site_url()]);
      $o = ['devret' => false];
    } else {
      $o = self::asistan($msgs, $ad);
      $yanit = trim((string)($o['cevap'] ?? ''));
    }
    if ($yanit === '') return false;
    // Meta kuralı: otomatik sohbet, konuşmanın başında (ve uzun aradan sonra) otomatik olduğunu söyler
    $tan = (int)($d['konusma'][$cid]['tanitim'] ?? 0);
    if ($tan < time() - 7 * 86400) { $yanit = "🤖 Alfalen dijital asistanı\n" . $yanit; $d['konusma'][$cid]['tanitim'] = time(); }
    $s = Instagram::api('POST', "$me/messages", [], ['recipient' => ['id' => $kisi], 'message' => ['text' => mb_substr($yanit, 0, 950)]]);
    if ($s['ok'] && !empty($s['data']['message_id'])) $d['bot'][(string)$s['data']['message_id']] = time();
    Instagram::kaydet(['tur' => 'dm', 'kural' => $k['ad'] ?? 'asistan', 'kullanici' => $kadi, 'yorum' => mb_substr($metin, 0, 200), 'ok' => $s['ok'],
      'not' => $s['ok'] ? 'DM cevabı: ' . mb_substr($yanit, 0, 160) : 'DM gönderilemedi: ' . $s['error']]);
    if (!empty($o['devret']) || ($k && !empty($k['bildir'])) || !$s['ok']) {
      $neden = ['teklif' => 'Teklif / görüşme isteği', 'destek' => 'Destek isteği', 'acil' => '⚠️ ACİL', 'bilinmiyor' => 'Cevabı bilinmeyen soru'][$o['neden'] ?? ''] ?? 'Dönüş bekliyor';
      Instagram::uyar("🔔 Instagram DM · $neden", ($ad ?: 'Biri') . "\nMesaj: " . mb_substr($metin, 0, 300)
        . (!empty($o['ozet']) ? "\n📝 Özet: " . mb_substr((string)$o['ozet'], 0, 400) : '') . (!empty($o['telefon']) ? "\n📞 " . $o['telefon'] : '')
        . ($kadi !== '' ? "\n👉 instagram.com/$kadi" : '') . ($s['ok'] ? '' : "\n⚠️ Cevap gönderilemedi: " . $s['error']));
    }
    return $s['ok'];
  }

  // Konuşma geçmişiyle Alfalen asistanına sorar
  private static function asistan(array $msgs, string $ad): array {
    if (Asistan::overBudget()) return ['cevap' => '', 'devret' => true, 'neden' => 'bilinmiyor', 'ozet' => 'Asistan aylık bütçesi doldu; DM elle cevaplanmalı.'];
    $me = env('IG_USER_ID'); $hist = [];
    foreach (array_slice($msgs, -12) as $x) {
      $t = trim((string)($x['message'] ?? '')); if ($t === '') continue;
      $role = ((string)($x['from']['id'] ?? '')) === $me ? 'assistant' : 'user';
      if ($hist && end($hist)['role'] === $role) { $hist[count($hist) - 1]['content'] .= "\n" . $t; continue; }
      if (!$hist && $role === 'assistant') continue;
      $hist[] = ['role' => $role, 'content' => $t];
    }
    if (!$hist || end($hist)['role'] !== 'user') return ['cevap' => ''];
    $durum = 'KANAL: Instagram DM (@alfalen.web). Kişi ' . ($ad ?: 'bir Instagram kullanıcısı') . '. Instagram’da samimi ama saygılı ol; “siz” yerine kişi “sen” diye yazıyorsa “sen” diyebilirsin. En fazla 2-3 kısa cümle, Markdown yok. '
      . 'Önceki mesajlarımızda rehber bağlantısı gönderilmiş olabilir; kişi teşekkür ederse kısa karşılık ver. '
      . 'Kişi sitesinin adresini paylaşırsa (ör. "SİTEM" yazıp adres gönderdiyse) Cem Yurtlak’ın siteye bakıp buradan döneceğini söyle ve devret (neden: teklif); siteyi incelemiş gibi yorum yapma. '
      . 'Kişi hizmet, fiyat ya da görüşme isterse kısa bilgi ver ve telefon numarasını isteyebilirsin; vermek istemezse Instagram’dan devam edileceğini söyle, ısrar etme; devret (neden: teklif). '
      . 'Bağlantı verirken yalnız alfalen.com adreslerini kullan (ör. https://alfalen.com/fiyatlar, https://alfalen.com/ornek-siteler, https://alfalen.com/rehber).';
    try { return Asistan::claude($hist, $durum); }
    catch (Throwable $e) { Asistan::log('IG DM HATA ' . $e->getMessage()); return ['cevap' => '', 'devret' => true, 'neden' => 'bilinmiyor', 'ozet' => 'Asistan hata verdi: ' . $e->getMessage()]; }
  }

  // Kurala uymayan yorum: soru ise kısa, herkese açık cevap (fiyat/kişisel bilgi vermeden DM'ye davet). Döner: cevap yazıldı mı
  static function yorumCevap(array $y, string $link): bool {
    if (!self::on() || env('IG_YORUM_ASISTAN') === '0' || Asistan::overBudget()) return false;
    $t = trim((string)($y['text'] ?? ''));
    if (mb_strlen($t) < 6 || !preg_match('/\?|nasıl|nasil|kaç|kac|ne kadar|nedir|mümkün|mumkun|olur mu|var mı|var mi|yapıyor musunuz|yapar mısınız|how|price|cost/iu', $t)) return false;
    $tool = ['name' => 'yorum', 'description' => 'Instagram yorumuna herkese açık kısa cevap', 'input_schema' => ['type' => 'object', 'required' => ['yanitla', 'cevap'], 'properties' => [
      'yanitla' => ['type' => 'boolean', 'description' => 'Yorum gerçek bir soru mu ve cevap vermek uygun mu?'],
      'cevap' => ['type' => 'string', 'description' => 'En fazla 2 kısa cümle, bir emoji olabilir']]]];
    $sys = 'Alfalen’in (@alfalen.web, web sitesi ve yapay zekâ asistanı yapan yazılım firması, Antalya) Instagram hesabısın. Gönderinin altındaki yoruma herkese açık, kısa ve samimi bir cevap yaz. '
      . 'Genel bir soruysa kısaca cevapla; kişiye özel konu, fiyat teklifi ya da ayrıntı gerekiyorsa “DM’den yazarsan detaylı anlatalım 📩” gibi davet et. Fiyat rakamı, söz ya da garanti verme. Hakaret, spam ya da reklam ise yanitla=false. Yorumun dilinde yaz.';
    try {
      $c = Asistan::api(['model' => env('ASISTAN_MODEL') ?: 'claude-haiku-5-5', 'max_tokens' => 300, 'system' => $sys, 'tools' => [$tool], 'tool_choice' => ['type' => 'tool', 'name' => 'yorum'],
        'messages' => [['role' => 'user', 'content' => 'Yorum: ' . mb_substr($t, 0, 500)]]]);
    } catch (Throwable $e) { return false; }
    $o = [];
    foreach ($c as $p) if (($p['type'] ?? '') === 'tool_use') $o = $p['input'];
    if (empty($o['yanitla']) || trim((string)($o['cevap'] ?? '')) === '') return false;
    $r = Instagram::api('POST', (string)$y['id'] . '/replies', [], ['message' => mb_substr(trim((string)$o['cevap']), 0, 300)]);
    Instagram::kaydet(['tur' => 'yorum-cevap', 'kullanici' => (string)($y['from']['username'] ?? $y['username'] ?? ''), 'yorum' => mb_substr($t, 0, 200), 'medya' => $link, 'ok' => $r['ok'],
      'not' => $r['ok'] ? 'Yorum cevabı: ' . $o['cevap'] : 'Yorum cevabı yazılamadı: ' . $r['error']]);
    return $r['ok'];
  }
}

final class IgYayin {
  const GEC_KALMA_SAAT = 20; // zamanı bundan fazla geçmiş gönderi otomatik yayınlanmaz (Cem'e sorulur)

  static function on(): bool { return Instagram::on() && env('IG_YAYIN') !== '0'; }
  static function plan(): array {
    $j = json_decode((string)@file_get_contents(APP_DIR . '/ig-plan.json'), true);
    return $j['gonderiler'] ?? [];
  }
  static function medyaDir(): string { return PUBLIC_DIR . '/ig-medya'; }
  // Ortak çalışan (collab) daveti (Aşama 46): planda "ortak": ["cemyurtlak"]. Instagram en fazla 3 kullanıcı kabul eder.
  static function ortak(array $g): string {
    $l = array_slice(array_values(array_filter(array_map(fn($u) => preg_replace('/[^a-z0-9._]/', '', strtolower(ltrim((string)$u, '@'))), (array)($g['ortak'] ?? [])))), 0, 3);
    return implode(',', $l);
  }
  static function medyaVar(array $g): bool {
    foreach ((array)$g['medya'] as $f) if (!is_file(self::medyaDir() . '/' . $g['id'] . '/' . $f)) return false;
    return true;
  }
  // Aşama 45: durum eskiden 'ig-yayin' deposundaydı; deponun kilit dosyası (.ig-yayin.lock) tara() kilidiyle aynıydı ve
  // tara() içinden yapılan ilk yazma kendini sonsuza dek bekletiyordu (ilk gönderi hiç yayınlanmadı). Depo ve kilit ayrıldı.
  const DEPO = 'ig-yayin-durum';
  static function durum(): array {
    $d = Store::read(self::DEPO, null);
    return is_array($d) ? $d : Store::read('ig-yayin', []);   // eski depodaki kayıtlar okunur (kilitsiz)
  }
  private static function set(string $id, array $v): void {
    $eski = Store::read('ig-yayin', []);
    Store::update(self::DEPO, null, function ($s) use ($id, $v, $eski) { $s = is_array($s) ? $s : $eski; $s[$id] = $v + ($s[$id] ?? []); return $s; });
  }

  // Zamanı gelen gönderileri yayınlar. Reels'te konteyner hazır olana kadar sonraki çalışmalarda bekler.
  static function tara(?string $zorla = null): array {
    if (!self::on()) return ['ok' => false, 'not' => 'kapalı'];
    $kilit = fopen(DATA_DIR . '/.ig-yayin-tara.lock', 'c');
    if (!flock($kilit, LOCK_EX | LOCK_NB)) return ['ok' => true, 'not' => 'zaten çalışıyor'];
    $sonuc = [];
    try {
      $st = self::durum();
      foreach (self::plan() as $g) {
        $id = (string)$g['id']; $s = $st[$id] ?? [];
        if (in_array($s['durum'] ?? '', ['yayinda', 'atlandi', 'silindi'], true)) continue;
        $zaman = strtotime((string)$g['zaman']);
        if ($zorla !== $id) {
          // kapali: video henüz hazır değil; video (medya) yüklendiği an gönderi takvime girer
          if ((!empty($g['kapali']) && !self::medyaVar($g)) || $zaman > time()) continue;
          if ($zaman < time() - self::GEC_KALMA_SAAT * 3600 && ($s['durum'] ?? '') !== 'konteyner') {
            if (($s['durum'] ?? '') !== 'gecikti') { self::set($id, ['durum' => 'gecikti', 'at' => time()]); Instagram::uyar('⏰ Instagram gönderisi zamanında yayınlanmadı: ' . ($g['baslik'] ?? $id), 'Yönetim sayfasından “Şimdi yayınla” ile paylaşılabilir: ' . site_url() . '/yonetim/instagram'); }
            continue;
          }
        }
        $sonuc[$id] = self::yayinla($g, $s);
      }
    } finally { flock($kilit, LOCK_UN); fclose($kilit); }
    return ['ok' => true, 'sonuc' => $sonuc];
  }

  private static function url(array $g, string $f): string { return site_url() . '/ig-medya/' . rawurlencode((string)$g['id']) . '/' . rawurlencode($f); }

  private static function yayinla(array $g, array $s): string {
    $id = (string)$g['id']; $me = env('IG_USER_ID');
    if (!self::medyaVar($g)) {
      if (($s['durum'] ?? '') !== 'medya-yok') { self::set($id, ['durum' => 'medya-yok', 'at' => time()]); Instagram::uyar('⚠️ Instagram gönderisinin görselleri sunucuda yok: ' . ($g['baslik'] ?? $id), 'Görselleri ' . site_url() . '/yonetim/instagram sayfasından yükleyin.'); }
      return 'medya-yok';
    }
    $hata = function (string $e) use ($id, $g, $s) {
      $n = (int)($s['deneme'] ?? 0) + 1;
      self::set($id, ['durum' => $n >= 3 ? 'hata' : 'bekliyor', 'hata' => $e, 'deneme' => $n, 'at' => time()]);
      if ($n >= 3 || str_contains($e, 'permission') || str_contains($e, 'izin')) Instagram::uyar('⚠️ Instagram gönderisi yayınlanamadı: ' . ($g['baslik'] ?? $id), $e . "\n" . site_url() . '/yonetim/instagram');
      return 'hata: ' . $e;
    };
    $kap = (string)($g['aciklama'] ?? '');
    $kon = (string)($s['konteyner'] ?? '');
    if ($kon === '') {
      $tur = $g['tur'] ?? 'resim'; $m = (array)$g['medya'];
      if ($tur === 'reels') {
        $q = ['media_type' => 'REELS', 'video_url' => self::url($g, $m[0]), 'caption' => $kap, 'share_to_feed' => 'true'];
        if (!empty($g['kapak'])) $q['cover_url'] = self::url($g, (string)$g['kapak']);
        // Yapay zekâ etiketi (Aşama 42): Reels'lerimizin seslendirmesi ElevenLabs ile üretiliyor; Instagram gerçekçi
        // yapay zekâ sesini etiketsiz paylaşanların yeni kitlelere önerilmesini kısıtlıyor. Planda "yapay_zeka": false ile kapatılır.
        if (($g['yapay_zeka'] ?? true) !== false) $q['is_ai_generated'] = 'true';
        if ($ort = self::ortak($g)) $q['collaborators'] = $ort;
        $r = Instagram::api('POST', "$me/media", $q);
        if (!$r['ok'] && isset($q['collaborators']) && stripos((string)$r['error'], 'collaborat') !== false) {
          unset($q['collaborators']);   // ortak çalışan eklenemezse gönderi ortaksız yayınlanır
          $r = Instagram::api('POST', "$me/media", $q);
          if ($r['ok']) Instagram::uyar('ℹ️ Ortak çalışan eklenemedi: ' . ($g['baslik'] ?? $id), 'Gönderi yalnızca @alfalen.web’de yayınlanıyor.');
        }
        if (!$r['ok'] && isset($q['is_ai_generated']) && stripos((string)$r['error'], 'is_ai_generated') !== false) {
          unset($q['is_ai_generated']);   // API parametreyi reddederse etiketsiz yayınla, Cem'e haber ver
          $r = Instagram::api('POST', "$me/media", $q);
          if ($r['ok']) Instagram::uyar('ℹ️ Instagram yapay zekâ etiketi API ile eklenemedi: ' . ($g['baslik'] ?? $id), 'Gönderi etiketsiz yayınlanıyor; uygulamadan “Yapay zekâ bilgisi” etiketini elle ekleyin.');
        }
      } elseif ($tur === 'carousel' && count($m) > 1) {
        $ch = [];
        foreach (array_slice($m, 0, 10) as $f) {
          $c = Instagram::api('POST', "$me/media", ['image_url' => self::url($g, $f), 'is_carousel_item' => 'true']);
          if (!$c['ok']) return $hata('carousel öğesi: ' . $c['error']);
          $ch[] = $c['data']['id'];
        }
        $q = ['media_type' => 'CAROUSEL', 'children' => implode(',', $ch), 'caption' => $kap];
        if (!empty($g['yapay_zeka'])) $q['is_ai_generated'] = 'true';   // karuseller varsayılan olarak etiketsiz (ekran görüntüsü/tasarım)
        if ($ort = self::ortak($g)) $q['collaborators'] = $ort;
        $r = Instagram::api('POST', "$me/media", $q);
      } else {
        $q = ['image_url' => self::url($g, $m[0]), 'caption' => $kap];
        if ($ort = self::ortak($g)) $q['collaborators'] = $ort;
        $r = Instagram::api('POST', "$me/media", $q);
      }
      if (!$r['ok']) return $hata($r['error']);
      $kon = (string)$r['data']['id'];
      self::set($id, ['durum' => 'konteyner', 'konteyner' => $kon, 'at' => time()]);
    }
    // Konteyner hazır mı? (reels'te dakikalar sürebilir)
    $c = Instagram::api('GET', $kon, ['fields' => 'status_code,status']);
    $sc = (string)($c['data']['status_code'] ?? '');
    if ($sc === 'IN_PROGRESS' || ($sc === '' && !$c['ok'])) return 'işleniyor';
    if ($sc === 'ERROR' || $sc === 'EXPIRED') { self::set($id, ['konteyner' => '']); return $hata('konteyner ' . $sc . ': ' . ($c['data']['status'] ?? '')); }
    $p = Instagram::api('POST', "$me/media_publish", ['creation_id' => $kon]);
    if (!$p['ok']) return $hata($p['error']);
    $mid = (string)$p['data']['id'];
    $l = Instagram::api('GET', $mid, ['fields' => 'permalink']);
    self::set($id, ['durum' => 'yayinda', 'medya_id' => $mid, 'link' => (string)($l['data']['permalink'] ?? ''), 'at' => time(), 'hata' => '']);
    Instagram::kaydet(['tur' => 'yayin', 'kural' => $g['baslik'] ?? $id, 'medya' => (string)($l['data']['permalink'] ?? ''), 'ok' => true, 'not' => 'Gönderi yayınlandı']);
    if (!empty($g['bildir'])) Instagram::uyar('✅ Instagram’da yayınlandı: ' . ($g['baslik'] ?? $id), (string)($l['data']['permalink'] ?? ''));
    if ($ort = self::ortak($g)) Instagram::uyar('🤝 Ortak gönderi daveti: ' . ($g['baslik'] ?? $id), 'Bağlantıyı @' . str_replace(',', ', @', $ort) . ' hesabıyla açın ve gönderideki daveti kabul edin (bildirim gelmeyebilir): ' . (string)($l['data']['permalink'] ?? ''));
    return 'yayinda';
  }

  // Yönetim sayfasından yükleme: tek tek dosya ya da zip. Zip içindeki klasör adı gönderi kimliğidir (<id>/1.jpg).
  static function yukle(array $files, string $hedefId = ''): array {
    $n = 0; $hatalar = [];
    $izinli = '/\.(jpe?g|png|mp4|mov)$/i';
    $koy = function (string $id, string $ad, string $tmp, bool $tasi) use (&$n, &$hatalar, $izinli) {
      $id = preg_replace('/[^a-z0-9\-]/', '', strtolower($id)); $ad = basename($ad);
      if ($id === '' || !preg_match($izinli, $ad)) { $hatalar[] = "$ad atlandı"; return; }
      $dir = self::medyaDir() . "/$id"; if (!is_dir($dir)) @mkdir($dir, 0755, true);
      $ok = $tasi ? move_uploaded_file($tmp, "$dir/$ad") : copy($tmp, "$dir/$ad");
      if ($ok) $n++; else $hatalar[] = "$ad yazılamadı";
    };
    $names = (array)($files['name'] ?? []); $tmps = (array)($files['tmp_name'] ?? []);
    foreach ($names as $i => $name) {
      $tmp = $tmps[$i] ?? ''; if ($tmp === '' || !is_uploaded_file($tmp)) continue;
      if (preg_match('/\.zip$/i', $name)) {
        $z = new ZipArchive();
        if ($z->open($tmp) !== true) { $hatalar[] = "$name açılamadı"; continue; }
        $gec = sys_get_temp_dir() . '/igz' . bin2hex(random_bytes(4)); @mkdir($gec);
        for ($k = 0; $k < $z->numFiles; $k++) {
          $e = $z->getNameIndex($k); if (str_ends_with($e, '/') || str_contains($e, '..')) continue;
          $p = explode('/', trim($e, '/')); if (count($p) < 2) { if ($hedefId === '') continue; array_unshift($p, $hedefId); }
          $f = $gec . '/' . bin2hex(random_bytes(6)); file_put_contents($f, $z->getFromIndex($k));
          $koy($p[count($p) - 2], $p[count($p) - 1], $f, false); @unlink($f);
        }
        $z->close(); @rmdir($gec);
      } else {
        if ($hedefId === '') { $hatalar[] = "$name: gönderi seçilmedi"; continue; }
        $koy($hedefId, $name, $tmp, true);
      }
    }
    return ['ok' => !$hatalar, 'yuklenen' => $n, 'hatalar' => $hatalar];
  }

  static function atla(string $id, bool $geri = false): void { self::set($id, ['durum' => $geri ? 'bekliyor' : 'atlandi', 'at' => time(), 'konteyner' => '', 'deneme' => 0]); }

  // Yönetimden "Sil": gönderi takvimde gizlenir, hiç yayınlanmaz ve sunucudaki görsel/videoları silinir.
  // ig-plan.json git'ten geldiği için kayıt dosyadan çıkarılmaz; durum (data/ig-yayin-durum.json) kalıcıdır.
  static function sil(string $id): void {
    $id = preg_replace('/[^a-z0-9\-]/', '', strtolower($id)); if ($id === '') return;
    $dir = self::medyaDir() . "/$id";
    if (is_dir($dir)) { foreach (glob("$dir/*") ?: [] as $f) if (is_file($f)) @unlink($f); @rmdir($dir); }
    self::set($id, ['durum' => 'silindi', 'at' => time(), 'konteyner' => '', 'deneme' => 0]);
  }
  // Gönderinin sunucudaki dosyaları (önizleme için): önce plandaki sıra, sonra kapak
  static function dosyalar(array $g): array {
    $dir = self::medyaDir() . '/' . $g['id']; $l = [];
    foreach (array_merge((array)($g['medya'] ?? []), !empty($g['kapak']) ? [(string)$g['kapak']] : []) as $f)
      if ($f !== '' && is_file("$dir/$f") && !in_array($f, $l, true)) $l[] = $f;
    return $l;
  }
}
