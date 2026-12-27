<?php
// Aşama 55: "Yapay zekâ ekibi" — dört ajanın sabah toplantısı (/yonetim/ekip) ve her sabah WhatsApp özeti.
// Rakamlar yalnız gerçek kaynaklardan gelir (Instagram API, ig-plan.json, ig-kayit, site mesajları, haftalık trend raporu);
// yapay zekâ sadece rakamlara bakıp tek paragraflık yorum yazar (aylık asistan tavanı içinde).
final class Ekip {
  const SABAH_SAAT = 9;          // özet bu saatten sonra, günde bir kez
  const ANALIST_ONBELLEK = 3 * 3600;

  static function gun(int $t = 0): string { return date('Y-m-d', $t ?: time()); }

  /* ---------- Analist: Instagram istatistikleri ---------- */
  static function analist(bool $yenile = false): array {
    $c = Store::read('ekip-analist', []);
    if (!$yenile && (int)($c['at'] ?? 0) > time() - self::ANALIST_ONBELLEK) return $c;
    if (!Instagram::on()) return ['at' => time(), 'hata' => 'Instagram bağlantısı yok'];
    $o = ['at' => time(), 'hata' => '', 'izin_hatasi' => ''];
    $me = Instagram::api('GET', 'me', ['fields' => 'username,followers_count,media_count']);
    if (!$me['ok']) { $o['hata'] = $me['error']; Store::write('ekip-analist', $o); return $o; }
    $o['takipci'] = (int)($me['data']['followers_count'] ?? 0);
    $o['gonderi_sayisi'] = (int)($me['data']['media_count'] ?? 0);
    // takipçi geçmişi (gün → sayı), son 120 gün
    $gecmis = Store::read('ekip-takipci', []);
    $gecmis[self::gun()] = $o['takipci']; ksort($gecmis);
    Store::write('ekip-takipci', array_slice($gecmis, -120, null, true));
    $o['takipci_dun'] = self::onceki($gecmis, 1); $o['takipci_7g'] = self::onceki($gecmis, 7);

    $m = Instagram::api('GET', 'me/media', ['fields' => 'id,caption,media_type,media_product_type,timestamp,permalink,like_count,comments_count', 'limit' => 20]);
    $liste = [];
    if ($m['ok']) foreach ((array)($m['data']['data'] ?? []) as $x) {
      $t = strtotime((string)($x['timestamp'] ?? '')) ?: 0;
      $g = ['id' => (string)$x['id'], 'at' => $t, 'tur' => (string)($x['media_product_type'] ?? $x['media_type'] ?? ''),
        'baslik' => mb_strimwidth(trim(strtok((string)($x['caption'] ?? ''), "\n") ?: ''), 0, 70, '…'), 'link' => (string)($x['permalink'] ?? ''),
        'begeni' => (int)($x['like_count'] ?? 0), 'yorum' => (int)($x['comments_count'] ?? 0)];
      // son 30 günün gönderileri için istatistik (izin yoksa bir kez denenir, hata kaydedilir)
      if ($t > time() - 30 * 86400 && $o['izin_hatasi'] === '') {
        $i = Instagram::api('GET', $g['id'] . '/insights', ['metric' => 'reach,saved,shares,views,total_interactions']);
        if ($i['ok']) foreach ((array)($i['data']['data'] ?? []) as $v) $g[(string)$v['name']] = (int)($v['values'][0]['value'] ?? $v['total_value']['value'] ?? 0);
        else $o['izin_hatasi'] = $i['error'];
      }
      $liste[] = $g;
    } else $o['hata'] = $m['error'];
    $o['gonderiler'] = $liste;
    Store::write('ekip-analist', $o);
    return $o;
  }
  private static function onceki(array $gecmis, int $gunOnce): ?int {
    $hedef = self::gun(time() - $gunOnce * 86400); $v = null;
    foreach ($gecmis as $g => $n) if ($g <= $hedef) $v = (int)$n;
    return $v;
  }

  /* ---------- Dağıtıcı: paylaşım takvimi ---------- */
  static function dagitici(): array {
    $st = IgYayin::durum(); $son24 = []; $sirada = []; $sorun = []; $medyaYok = 0;
    foreach (IgYayin::plan() as $g) {
      $id = (string)$g['id']; $s = $st[$id] ?? []; $z = strtotime((string)$g['zaman']) ?: 0; $d = (string)($s['durum'] ?? 'bekliyor');
      if ($d === 'yayinda' && (int)($s['at'] ?? 0) > time() - 86400) $son24[] = ['baslik' => $g['baslik'] ?? $id, 'link' => $s['link'] ?? ''];
      if (in_array($d, ['hata', 'gecikti', 'medya-yok'], true)) $sorun[] = ['baslik' => $g['baslik'] ?? $id, 'durum' => $d, 'hata' => $s['hata'] ?? ''];
      if (!in_array($d, ['yayinda', 'atlandi', 'silindi'], true) && $z > time()) {
        if (!IgYayin::medyaVar($g)) $medyaYok++;
        $sirada[] = ['baslik' => $g['baslik'] ?? $id, 'zaman' => $z, 'tur' => $g['tur'] ?? '', 'medya' => IgYayin::medyaVar($g)];
      }
    }
    usort($sirada, fn($a, $b) => $a['zaman'] <=> $b['zaman']);
    $bos = 0; // önümüzdeki 7 günde paylaşımı olmayan gün sayısı
    for ($k = 1; $k <= 7; $k++) { $gg = self::gun(time() + $k * 86400); if (!array_filter($sirada, fn($x) => self::gun($x['zaman']) === $gg)) $bos++; }
    return ['son24' => $son24, 'sirada' => count($sirada), 'siradaki' => array_slice($sirada, 0, 3), 'sorun' => $sorun, 'medya_yok' => $medyaYok, 'bos_gun_7' => $bos];
  }

  /* ---------- Yorumcu: yorum → DM, DM asistanı, site mesajları ---------- */
  static function yorumcu(): array {
    $s = time() - 86400; $o = ['yorum_dm' => 0, 'yorum_cevap' => 0, 'dm' => 0, 'hata' => 0, 'kurallar' => [], 'site_mesaj' => 0, 'site_spam' => 0];
    foreach (Store::read('ig-kayit', []) as $e) {
      if ((int)($e['at'] ?? 0) < $s) continue;
      $tur = (string)($e['tur'] ?? '');
      if (empty($e['ok'])) { if ($tur !== 'yayin' && $tur !== 'token') $o['hata']++; continue; }
      if ($tur === 'yorum') { $o['yorum_dm']++; $k = (string)($e['kural'] ?? '?'); $o['kurallar'][$k] = ($o['kurallar'][$k] ?? 0) + 1; }
      elseif ($tur === 'yorum-cevap') $o['yorum_cevap']++;
      elseif ($tur === 'dm') $o['dm']++;
    }
    arsort($o['kurallar']);
    foreach (Store::read('messages', []) as $m) {
      if ((strtotime((string)($m['at'] ?? '')) ?: 0) < $s) continue;
      empty($m['spam']) ? $o['site_mesaj']++ : $o['site_spam']++;
    }
    return $o;
  }

  /* ---------- Trend Avcısı: haftalık tarama raporu (zamanlanmış görev panele yazar) ---------- */
  static function trend(): array { return Store::read('ekip-trend', []); }
  // Haftalık tarama görevi panel oturumu olmadan da yazabilsin diye ayrı, yalnız trend raporu yazabilen anahtar (data/ekip-anahtar.json, git'e girmez)
  static function anahtar(): string {
    $a = (string)(Store::read('ekip-anahtar', [])['k'] ?? '');
    if (strlen($a) < 32) { $a = bin2hex(random_bytes(16)); Store::write('ekip-anahtar', ['k' => $a, 'at' => time()]); }
    return $a;
  }
  // Panel oturumuyla anahtar atama (Cem'in izniyle zamanlanmış görevin anahtarı buradan kaydedilir)
  static function anahtarAyarla(string $k): bool {
    if (!preg_match('/^[a-f0-9]{32,64}$/', $k)) return false;
    Store::write('ekip-anahtar', ['k' => $k, 'at' => time(), 'elle' => true]); return true;
  }
  static function trendKaydet(array $b): array {
    $kirp = fn($v, $n = 400) => mb_substr(trim((string)$v), 0, $n);
    $ozet = array_values(array_filter(array_map(fn($x) => $kirp($x, 300), array_slice((array)($b['ozet'] ?? []), 0, 8))));
    $oneri = [];
    foreach (array_slice((array)($b['oneriler'] ?? []), 0, 6) as $x) if (is_array($x) && trim((string)($x['baslik'] ?? '')) !== '')
      $oneri[] = ['baslik' => $kirp($x['baslik'], 160), 'format' => $kirp($x['format'] ?? '', 60), 'kanca' => $kirp($x['kanca'] ?? '', 200),
        'kelime' => $kirp($x['kelime'] ?? '', 30), 'gun' => $kirp($x['gun'] ?? '', 30), 'durum' => 'oneri'];
    if (!$ozet && !$oneri) return ['ok' => false, 'hata' => 'özet ya da öneri yok'];
    $r = ['at' => time(), 'hafta' => $kirp($b['hafta'] ?? self::gun(), 30), 'ozet' => $ozet, 'oneriler' => $oneri];
    Store::write('ekip-trend', $r);
    Store::update('ekip-trend-arsiv', [], function ($l) use ($r) { $l[] = $r; return array_slice($l, -26); });
    return ['ok' => true, 'oneri' => count($oneri)];
  }
  static function oneriDurum(int $i, string $d): void {
    if (!in_array($d, ['oneri', 'uretilecek', 'gec'], true)) return;
    Store::update('ekip-trend', [], function ($t) use ($i, $d) { if (isset($t['oneriler'][$i])) $t['oneriler'][$i]['durum'] = $d; return $t; });
  }

  /* ---------- Toplantı: hepsi bir arada + yapay zekâ yorumu ---------- */
  static function toplanti(bool $yenile = false): array {
    return ['at' => time(), 'analist' => self::analist($yenile), 'dagitici' => self::dagitici(), 'yorumcu' => self::yorumcu(), 'trend' => self::trend(),
      'yorum' => Store::read('ekip-durum', [])['yorum'] ?? ''];
  }

  // En iyi gönderi: erişim varsa erişime, yoksa beğeni+yorum*3'e göre (son 14 gün)
  static function enIyi(array $an): ?array {
    $l = array_filter((array)($an['gonderiler'] ?? []), fn($g) => $g['at'] > time() - 14 * 86400);
    if (!$l) return null;
    usort($l, fn($a, $b) => (($b['reach'] ?? 0) ?: ($b['begeni'] + 3 * $b['yorum'])) <=> (($a['reach'] ?? 0) ?: ($a['begeni'] + 3 * $a['yorum'])));
    return $l[0];
  }

  static function ozetSatirlari(array $t): array {
    $an = $t['analist']; $d = $t['dagitici']; $y = $t['yorumcu']; $tr = $t['trend'];
    $f = fn($n) => number_format((int)$n, 0, ',', '.');
    $fark = fn($a, $b) => $b === null ? '' : ' (' . (($a - $b) >= 0 ? '+' : '') . ($a - $b) . ')';
    $s = [];
    if (!empty($an['takipci'])) $s[] = '📊 Analist: ' . $f($an['takipci']) . ' takipçi' . $fark($an['takipci'], $an['takipci_dun'] ?? null) . (isset($an['takipci_7g']) ? ', 7 günde ' . (($an['takipci'] - $an['takipci_7g']) >= 0 ? '+' : '') . ($an['takipci'] - $an['takipci_7g']) : '')
      . (($b = self::enIyi($an)) ? '. En iyi: “' . $b['baslik'] . '”' . (isset($b['reach']) ? ' ' . $f($b['reach']) . ' erişim' : ' ' . $b['begeni'] . ' beğeni') : '');
    elseif (!empty($an['hata'])) $s[] = '📊 Analist: Instagram okunamadı (' . mb_substr($an['hata'], 0, 80) . ')';
    $s[] = '📮 Dağıtıcı: son 24 saatte ' . count($d['son24']) . ' paylaşım, sırada ' . $d['sirada'] . ' gönderi' . ($d['siradaki'] ? ', sıradaki ' . date('d.m H:i', $d['siradaki'][0]['zaman']) . ' “' . $d['siradaki'][0]['baslik'] . '”' : '')
      . ($d['sorun'] ? '. ⚠️ ' . count($d['sorun']) . ' sorunlu gönderi' : '') . ($d['bos_gun_7'] ? '. 7 günde ' . $d['bos_gun_7'] . ' boş gün' : '');
    $s[] = '💬 Yorumcu: ' . $y['yorum_dm'] . ' yorum DM’e döndü, ' . $y['dm'] . ' DM cevaplandı, siteden ' . $y['site_mesaj'] . ' mesaj' . ($y['site_spam'] ? ' (+' . $y['site_spam'] . ' spam)' : '') . ($y['hata'] ? ', ' . $y['hata'] . ' hata' : '');
    $bekleyen = array_filter((array)($tr['oneriler'] ?? []), fn($o) => ($o['durum'] ?? '') === 'oneri');
    $s[] = '🔎 Trend Avcısı: ' . ($tr ? 'son tarama ' . date('d.m', (int)$tr['at']) . ', ' . count($bekleyen) . ' öneri onay bekliyor' . ($bekleyen ? ' (“' . reset($bekleyen)['baslik'] . '”)' : '') : 'henüz rapor yok (pazar taraması panele yazacak)');
    return $s;
  }

  static function aiYorum(array $t): string {
    if (env('ANTHROPIC_API_KEY') === '') return '';
    $st = Asistan::status(); if ($st['kullanim']['usd'] >= $st['tavan_usd']) { self::hata('aylık asistan tavanı doldu'); return ''; }
    $veri = ['analist' => array_intersect_key($t['analist'], array_flip(['takipci', 'takipci_dun', 'takipci_7g', 'gonderiler', 'izin_hatasi'])),
      'dagitici' => $t['dagitici'], 'yorumcu' => $t['yorumcu'], 'trend' => array_intersect_key((array)$t['trend'], array_flip(['ozet', 'oneriler']))];
    $veri['analist']['gonderiler'] = array_slice((array)($veri['analist']['gonderiler'] ?? []), 0, 10);
    try {
      $c = Asistan::api(['model' => env('ASISTAN_MODEL') ?: 'claude-haiku-5-5', 'max_tokens' => 2500, // model önce düşünüyor; 400 jeton düşünmeye gidip metin boş kalıyordu
        'system' => 'Sen Alfalen’in (Antalya’da küçük işletmelere web sitesi ve yapay zekâ asistanı yapan, Instagram’da @alfalen.web) içerik analistisin. Sana verilen gerçek rakamlara bakıp Cem’e Türkçe, en fazla 3 kısa cümle yaz: dün ne oldu, hangi içerik türü daha iyi gidiyor, bugün tek bir somut öneri. Yalnız verilen rakamları kullan; rakam uydurma, veri yoksa “veri az” de. Emoji ve başlık kullanma.',
        'messages' => [['role' => 'user', 'content' => json_encode($veri, JSON_UNESCAPED_UNICODE)]]]);
      $x = ''; foreach ($c as $p) if (($p['type'] ?? '') === 'text') $x .= $p['text'];
      if (trim($x) === '') self::hata('boş cevap: ' . mb_substr(json_encode($c, JSON_UNESCAPED_UNICODE), 0, 200));
      return trim($x);
    } catch (Throwable $e) { self::hata($e->getMessage()); return ''; }
  }

  private static function hata(string $m): void { Store::update('ekip-durum', [], function ($d) use ($m) { $d['yorum_hata'] = mb_substr($m, 0, 300); $d['yorum_hata_at'] = time(); return $d; }); }

  /* ---------- Her sabah bir kez: rapor + WhatsApp ---------- */
  static function tick(): void {
    if ((int)date('G') < self::SABAH_SAAT) return;
    $d = Store::read('ekip-durum', []);
    if (($d['son_gun'] ?? '') === self::gun()) return;
    $d['son_gun'] = self::gun(); Store::write('ekip-durum', $d); // aynı gün ikinci kez çalışmasın
    later(function () { self::sabah(); });
  }
  static function sabah(): array {
    $t = self::toplanti(true);
    $yorum = self::aiYorum($t);
    Store::update('ekip-durum', [], function ($d) use ($yorum) { $d['yorum'] = $yorum; $d['yorum_at'] = time(); return $d; });
    $satir = self::ozetSatirlari($t);
    $ok = Asistan::team('☀️ Sabah toplantısı · ' . date('d.m.Y'), '@alfalen.web yapay zekâ ekibi', mb_strimwidth(implode(' · ', $satir) . ($yorum !== '' ? ' · 🧠 ' . $yorum : ''), 0, 900, '…'), site_url() . '/yonetim/ekip');
    return ['ok' => $ok, 'satirlar' => $satir, 'yorum' => $yorum];
  }
}
