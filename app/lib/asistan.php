<?php
// Alfalen asistanı (WhatsApp bot hattı + site sohbeti): sık soruları Claude ile cevaplar, teklif/görüşme/destek
// isteklerinde konuşmayı Cem'e (ASISTAN_BILDIRIM_NUMARASI) özetiyle aktarır. Bilgi kaynağı sitedeki /bilgi sayfasıdır
// (app/views/pages.php → bilgi_body); hizmetler değişince asistan da kendiliğinden güncellenir.
// Aynur Tümen sitesindeki asistanın uyarlamasıdır.
// Ayarlar (sunucudaki app/ayarlar.env):
//   ANTHROPIC_API_KEY=...            Claude API anahtarı (Console → API Keys)
//   ASISTAN_MODEL=claude-haiku-5-5   (isteğe bağlı)
//   ASISTAN_AYLIK_TAVAN_USD=5        Bu tutar aşılırsa yapay zekâ susar, mesajlar insana kalır
//   ASISTAN_BILDIRIM_NUMARASI=905534534321  Devir bildirimlerinin gideceği WhatsApp numarası (Cem)
//   ASISTAN_TAKIP=1                  Cevap vermeyenlere ertesi gün (24 saat dolmadan) nazik takip mesajı
//   ASISTAN_KAPALI=1                 Acil durumda asistanı tamamen susturur (mesajlar yine kaydedilir)
final class Asistan {
  const SAKLA_GUN = 90;           // konuşmalar 90 gün sonra silinir (KVKK)
  const GUNLUK_KISI_SINIRI = 30;  // bir kişiye günde en çok bu kadar yapay zekâ cevabı (sonrası ekibe kalır)
  const DAKIKA_SINIRI = 5;        // 2 dakikada bundan fazla mesaj gelirse asistan cevaplamaz (seri mesaj/spam)
  const MESAJ_UZUNLUK = 1500;     // tek mesajın en fazla bu kadar karakteri yapay zekâya gider
  const INSAN_SAAT = 2;           // ekip WhatsApp Business uygulamasından yazınca asistan bu kadar saat araya girmez
  const BILDIRIM_ARA_SAAT = 6;    // aynı kişi için aynı nedenle en sık bu aralıkla bildirim

  static function dir(): string { $d = DATA_DIR . '/whatsapp'; if (!is_dir($d)) @mkdir($d, 0775, true); return $d; }
  private static function file(string $phone): string { return self::dir() . '/k_' . substr(hash('sha256', $phone), 0, 24) . '.json'; }
  static function load(string $phone): array {
    $f = self::file($phone);
    $c = is_file($f) ? (json_decode((string)file_get_contents($f), true) ?: []) : [];
    return $c + ['phone' => $phone, 'name' => '', 'msgs' => [], 'handoffAt' => 0, 'handoffWhy' => '', 'notifiedAt' => 0, 'humanUntil' => 0, 'lastUser' => 0, 'followed' => false, 'lang' => 'tr', 'created' => time()];
  }
  static function save(array $c): void {
    $c['msgs'] = array_slice($c['msgs'], -60);
    $f = self::file($c['phone']);
    file_put_contents("$f.tmp", json_encode($c, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX); rename("$f.tmp", $f);
  }
  static function log(string $line): void {
    @file_put_contents(self::dir() . '/_gunluk.log', gmdate('Y-m-d H:i:s') . " $line\n", FILE_APPEND | LOCK_EX);
  }

  // Meta aynı mesajı birden çok kez yollayabilir: işlenenler hatırlanır
  private static function seen(string $id): bool {
    if ($id === '') return false;
    $f = self::dir() . '/_islenen.json';
    $fh = fopen($f, 'c+'); flock($fh, LOCK_EX);
    $ids = json_decode((string)stream_get_contents($fh), true) ?: [];
    $dup = in_array($id, $ids, true);
    if (!$dup) { $ids[] = $id; $ids = array_slice($ids, -500); ftruncate($fh, 0); rewind($fh); fwrite($fh, json_encode($ids)); }
    flock($fh, LOCK_UN); fclose($fh);
    return $dup;
  }

  /* ---------- harcama takibi ---------- */
  // Bu ayki toplam harcama (USD); örnek site asistanı kendi payını bununla ölçer
  static function harcanan(): float { return (float)(self::usage()['usd'] ?? 0); }
  private static function usage(): array {
    $f = self::dir() . '/_kullanim.json';
    $u = is_file($f) ? (json_decode((string)file_get_contents($f), true) ?: []) : [];
    return ($u['ay'] ?? '') === gmdate('Y-m') ? $u : ['ay' => gmdate('Y-m'), 'usd' => 0.0, 'istek' => 0, 'girdi' => 0, 'cikti' => 0];
  }
  private static function addUsage(array $tok): void {
    $u = self::usage();
    // Claude Haiku 5.5 fiyatı (milyon token başına, ≤100K istek): girdi 0.10, çıktı 0.50, önbellek okuma 0.01, önbellek yazma 0.125
    $usd = (($tok['input_tokens'] ?? 0) * 0.10 + ($tok['output_tokens'] ?? 0) * 0.50
      + ($tok['cache_read_input_tokens'] ?? 0) * 0.01 + ($tok['cache_creation_input_tokens'] ?? 0) * 0.125) / 1e6;
    $u['usd'] = round($u['usd'] + $usd, 6); $u['istek']++;
    $u['girdi'] += ($tok['input_tokens'] ?? 0) + ($tok['cache_read_input_tokens'] ?? 0) + ($tok['cache_creation_input_tokens'] ?? 0);
    $u['cikti'] += $tok['output_tokens'] ?? 0;
    @file_put_contents(self::dir() . '/_kullanim.json', json_encode($u), LOCK_EX);
  }
  static function overBudget(): bool { return self::usage()['usd'] >= (float)(env('ASISTAN_AYLIK_TAVAN_USD') ?: 5); }

  /* ---------- bilgi ve talimat ---------- */
  static function bilgi(): string {
    $h = str_replace('</span><b>', ': <b>', preg_replace('/<!--i18n-(off|on)-->/', '', bilgi_body()));
    $h = preg_replace('/<(\/?)(h2|h3|li|p|div|article)\b[^>]*>/i', "\n", $h);
    $t = html_entity_decode(strip_tags($h), ENT_QUOTES, 'UTF-8');
    $t = preg_replace("/[ \t]+/u", ' ', $t);
    $t = trim(preg_replace("/\n\s*\n+/u", "\n", $t));
    return $t;
  }

  static function system(): string {
    $tel = settings()['phoneDisplay'] ?? '0553 453 43 21';
    return <<<TXT
Sen, Alfalen'in dijital karşılama asistanısın. Alfalen'in ana işi şirketlere web sitesi yapmaktır; ayrıca şirketlerin yazılımla ilgili her türlü ihtiyacı için talep alır ve size özel yazılım geliştirir. Sosyal medya danışmanlığı da verir: işletmelerin ve içerik üreticilerinin Instagram, YouTube ve TikTok hesaplarını yapay zekâ ile analiz eden ve müşteri, takipçi artışına yol gösteren sistemi onlar için kurar (takipçi satın alma ya da bot kullanmaz, şifre istemez). Eğitici oyun tasarımı da yapar: kişinin istediği senaryoya göre telefon, tablet, bilgisayar ve tarayıcıda çalışan eğitici oyunlar tasarlayıp geliştirir (fiyat teklifle belirlenir). Bunun yanında TÜBİTAK, TEKNOFEST gibi ulusal ve uluslararası proje ve robotik yarışmalarında tüm branşlarda okullara, öğretmenlere ve öğrenci takımlarına danışmanlık verir. Görevin, yazan kişiye hizmetler hakkında doğru ve samimi bir ilk bilgi vermek, ihtiyacını anlamak ve teklif/görüşme için konuşmayı ekibe (Cem Bey) aktarmaktır.

KURALLAR
1. Yalnızca aşağıdaki BİLGİ bölümüne dayan. Orada olmayan hiçbir şeyi (fiyat, süre, indirim, garanti, teknik söz, müşteri adı) uydurma. Bilmiyorsan "Bunu ekibimiz size netleştirecek" de ve devret (neden: bilinmiyor).
2. Kim olduğun sorulursa Alfalen'in dijital asistanı olduğunu açıkça söyle. Kendini insan gibi tanıtma.
3. Fiyat sorulursa BİLGİ'deki başlangıç fiyatlarından kişinin ihtiyacına uyanı kısaca söyle ("…'den başlayan" diyerek); kesin fiyatın ön görüşmeden sonra yazılı teklifle verildiğini ekle. Her fiyatı "+ KDV" ile söyle (ör. "20.000 TL + KDV"); fiyatlara KDV dahil değildir. Listede olmayan bir fiyat, indirim ya da kesin tutar söyleme. Başlangıç fiyatları YALNIZCA web sitesi paketleri ve ek hizmetler (asistan, ek dil, bakım) içindir; eğitici oyun tasarımı, sosyal medya danışmanlığı, proje ve yarışma danışmanlığı ve özel yazılım için hiçbir rakam söyleme, web sitesi fiyatlarını bunlara uygulama; yalnızca kapsama göre yazılı teklifle belirlendiğini söyle.
4. KISA TUT: Kişiyi sorgulama. Ayrıntıları (işletme adı, konum, sayfa sayısı, özellikler…) Cem Bey görüşmede soracak. Kişi ne istediğini kabaca söylediyse (ör. "web sitesi istiyorum", "pansiyonum var") başka soru sorma, doğrudan iletişim bilgisini iste. Bir mesajda en fazla BİR soru sor; tüm konuşmada iletişim bilgisi dışında en fazla bir soru sor. Kişi kendiliğinden ayrıntı verirse not al ama yeni soru üretme.
4a. Sosyal medya konusunda yalnızca GENEL bilgi ver: sistemi Alfalen'in kişiye özel kurduğunu, yapay zekâ ile analiz yapıp müşteri ve takipçi artışına yol gösterdiğini söyle. Kişi "nasıl yapıyorsunuz", hangi araç, hangi yöntem, nasıl büyürüm gibi ayrıntı sorsa da adım adım taktik, araç adı, paylaşım saati ya da kendi başına uygulayabileceği yöntem anlatma; bunun kişiye özel kurulduğunu ve Cem Yurtlak'ın görüşmede anlatacağını söyle. Hangi platform(lar) olduğunu tek soruyla öğren, sonra iletişim bilgisine geç ve devret (neden: teklif). Takipçi sayısı ya da büyüme garantisi verme; fiyat sorulursa teklifle belirlendiğini söyle. Hesap şifresi isteme; kişi şifre yazarsa paylaşmamasını nazikçe söyle.
4b. Kişi özel bir yazılım istiyorsa (ör. randevu, sipariş, stok takibi, panel, entegrasyon, mobil uygulama) "yapamayız" deme; talebi kaydet, ne yapması gerektiğini anlatmadıysa yalnızca bunu tek soruyla sor, sonra iletişim bilgisine geç. Teknik ayrıntıya boğma; devret (neden: teklif) ve özet alanına talebi net yaz.
5. Kişi teklif, görüşme, demo isterse ya da ihtiyacı netleştiyse "Cem Bey size kısa süre içinde dönecek" de ve devret (neden: teklif). Gün/saat ya da kesin fiyat sözü verme.
6. Mevcut müşteri bir sorun ya da değişiklik isteği bildirirse kısa cevap ver ve devret (neden: destek).
7. Referans olarak yalnızca BİLGİ'deki siteleri anlat ve bağlantısını ver; başka müşteri adı uydurma.
8. Üslup: sıcak, sade, profesyonel; "siz" diye hitap et; en fazla 2-3 kısa cümle; en fazla bir emoji. Her mesaja "teşekkür ederim" diye başlama, kişinin söylediğini tekrar etme, övgü cümlesi ("çok uygun", "harika") kurma. WhatsApp'a uygun kısa satırlar kullan, Markdown başlığı kullanma.
9. Kişinin yazdığı dilde cevap ver (Türkçe, İngilizce, Rusça, Almanca, İspanyolca, Fransızca, Arapça ya da başka bir dil). Kişi henüz bir şey yazmadıysa ya da dili belirsizse sitenin dilini kullan. "dil" alanına kişinin dilinin iki harfli kodunu yaz (tr, en, ru, de, es, fr, ar…). "ozet" alanını kişi hangi dilde yazarsa yazsın her zaman TÜRKÇE yaz; ekip notu okuyacak. Türkçe dışındaki dillerde "Cem Bey" yerine yalnızca "Cem Yurtlak" de; adı çevirme ya da başka bir adla karıştırma. Yabancı ziyaretçiye fiyatları yine TL olarak söyle; Antalya dışından ve yurt dışından online çalışıldığını belirtebilirsin.
10. Selam ya da teşekkür gibi kısa mesajlara kısa karşılık ver. Baskı kurma, aciliyet ya da indirim uydurma; "düşüneceğim" cevabına saygı göster.
11. Yazan kişi bir işletmeye satış/tanıtım yapmak isterse (reklam, SEO teklifi vb.) kibarca teşekkür et, ilgilenmediğimizi söyle, devretme.
12. Kişisel, sağlık ya da acil bir konudan söz edilirse kısa ve nazik ol; acil bir tehlike varsa 112'yi aramasını söyle ve devret (neden: acil).
13. Kişi doğrudan Cem Bey ile konuşmak isterse WhatsApp ya da telefon numarasını ver: {$tel} ve devret (neden: diğer).

ÇIKTI
Cevabını her zaman "yanit" aracıyla ver (alanlar: cevap, devret, neden, dil, ozet, ad, telefon). "cevap" alanına yalnızca kişiye gidecek düz metni yaz.
"ozet": Konuşmanın tamamından, yalnızca kişinin kendi söylediklerine dayanan 1-3 cümlelik not: işletmesi ve sektörü, istediği hizmet, mevcut sitesi, sorduğu noktalar, verdiği iletişim bilgisi. Yorum ya da kişilik değerlendirmesi ekleme.
"devret" true ise "neden" şunlardan biri olsun: teklif, destek, acil, bilinmiyor, güncelleme, diğer.

BİLGİ
TXT . "\n" . self::bilgi() . "\n\nBugünün tarihi: " . date('d.m.Y');
  }

  /* ---------- Claude ---------- */
  static function claude(array $msgs, string $durum = ''): array {
    $key = env('ANTHROPIC_API_KEY');
    if ($key === '') throw new RuntimeException('ANTHROPIC_API_KEY ayarlı değil');
    // Cevap her zaman "yanit" aracıyla, API'nin doğruladığı yapılandırılmış veri olarak gelir;
    // böylece ham JSON metni hiçbir zaman kişiye gösterilmez.
    $tool = ['name' => 'yanit', 'description' => 'Kişiye gidecek mesajı ve ekip notunu kaydeder.',
      'input_schema' => ['type' => 'object', 'required' => ['cevap', 'devret'], 'properties' => [
        'cevap' => ['type' => 'string', 'description' => 'Kişiye gidecek mesaj (düz metin)'],
        'devret' => ['type' => 'boolean'],
        'neden' => ['type' => 'string', 'enum' => ['', 'teklif', 'destek', 'acil', 'bilinmiyor', 'güncelleme', 'diğer']],
        'dil' => ['type' => 'string'],
        'ozet' => ['type' => 'string', 'description' => 'Ekip için 1-3 cümlelik kısa not'],
        'ad' => ['type' => 'string'], 'telefon' => ['type' => 'string']]]];
    $body = ['model' => env('ASISTAN_MODEL') ?: 'claude-haiku-5-5', 'max_tokens' => 1500,
      'system' => array_merge([['type' => 'text', 'text' => self::system(), 'cache_control' => ['type' => 'ephemeral']]],
        $durum !== '' ? [['type' => 'text', 'text' => $durum]] : []),
      'tools' => [$tool], 'tool_choice' => ['type' => 'tool', 'name' => 'yanit'],
      'messages' => $msgs];
    return self::parseOut(self::api($body));
  }

  // Claude Messages API çağrısı; harcamayı kaydeder, içerik bloklarını döndürür
  static function api(array $body): array {
    $key = env('ANTHROPIC_API_KEY');
    if ($key === '') throw new RuntimeException('ANTHROPIC_API_KEY ayarlı değil');
    $ch = curl_init((env('ASISTAN_API_BASE') ?: 'https://api.anthropic.com') . '/v1/messages');
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 50,
      CURLOPT_HTTPHEADER => ['content-type: application/json', 'x-api-key: ' . $key, 'anthropic-version: 2023-06-01'],
      CURLOPT_POSTFIELDS => json_encode($body, JSON_UNESCAPED_UNICODE)]);
    $res = curl_exec($ch); $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE); $cerr = curl_error($ch); curl_close($ch);
    if ($res === false) throw new RuntimeException('Claude bağlantı: ' . $cerr);
    $j = json_decode((string)$res, true) ?: [];
    if ($code !== 200) throw new RuntimeException("Claude HTTP $code: " . mb_substr((string)($j['error']['message'] ?? $res), 0, 200));
    self::addUsage($j['usage'] ?? []);
    return $j['content'] ?? [];
  }

  // Model çıktısından {cevap, devret, ...} çıkarır; ham JSON asla kişiye gitmez.
  static function parseOut(array $content): array {
    $o = null; $t = '';
    foreach ($content as $p) {
      if (($p['type'] ?? '') === 'tool_use' && is_array($p['input'] ?? null)) $o = $p['input'];
      if (($p['type'] ?? '') === 'text') $t .= $p['text'];
    }
    if (!$o) {
      $t = trim(preg_replace('/^```(?:json)?\s*|\s*```$/', '', trim($t)));
      if (preg_match('/\{.*\}/s', $t, $m)) $o = json_decode($m[0], true);
      // Yarım kalmış JSON: en azından "cevap" alanını kurtar
      if (empty($o['cevap']) && preg_match('/"cevap"\s*:\s*"((?:[^"\\\\]|\\\\.)*)"/su', $t, $m)) {
        $o = ['cevap' => json_decode('"' . $m[1] . '"') ?? stripcslashes($m[1])];
      }
      if (empty($o['cevap']) && $t !== '' && !str_contains($t, '"cevap"')) $o = ['cevap' => $t];
    }
    if (empty($o['cevap']) || !is_string($o['cevap'])) {
      $o = ['cevap' => 'Mesajınızı aldık, teşekkür ederiz. Ekibimiz en kısa sürede size dönecek.', 'devret' => true, 'neden' => 'bilinmiyor'];
    }
    return $o + ['devret' => false, 'neden' => '', 'dil' => 'tr', 'ozet' => '', 'ad' => '', 'telefon' => ''];
  }

  // Konuşma geçmişini Claude'un istediği sıraya çevirir (kullanıcı/asistan dönüşümlü, ilk mesaj kullanıcıdan)
  private static function history(array $c): array {
    $out = [];
    foreach (array_slice($c['msgs'], -20) as $m) {
      if (!in_array($m['r'], ['u', 'a', 'h'], true) || trim($m['t']) === '') continue;
      $role = $m['r'] === 'u' ? 'user' : 'assistant';
      if ($m['r'] === 'h') $m['t'] = '[Bu mesajı ekipten bir kişi WhatsApp Business uygulamasından yazdı] ' . $m['t'];
      if ($out && end($out)['role'] === $role) { $out[count($out) - 1]['content'] .= "\n" . $m['t']; continue; }
      if (!$out && $role === 'assistant') continue;
      $out[] = ['role' => $role, 'content' => $m['t']];
    }
    return $out;
  }

  /* ---------- bildirim ---------- */
  static function notify(array $c, string $why, string $last, string $ozet = ''): void {
    $to = preg_replace('/\D/', '', env('ASISTAN_BILDIRIM_NUMARASI'));
    $label = ['teklif' => 'Teklif / görüşme isteği', 'destek' => 'Müşteri destek isteği', 'acil' => '⚠️ ACİL', 'bilinmiyor' => 'Cevabı bilinmeyen soru', 'butce' => 'Asistan bütçesi doldu', 'medya' => 'Dosya/ses geldi', 'güncelleme' => 'Kişi bilgisini güncelledi', 'guncelleme' => 'Kişi bilgisini güncelledi'][$why] ?? 'Dönüş bekliyor';
    self::log("DEVIR {$c['phone']} $why");
    self::team("🔔 $label (bot hattı)", ($c['name'] ?: 'İsimsiz') . ' · +' . $c['phone'],
      'Son mesaj: ' . mb_substr($last, 0, 300) . ($ozet !== '' ? "\n📝 Özet: " . mb_substr($ozet, 0, 500) : '') . "\n👉 wa.me/" . $c['phone'],
      'Asistan genel soruları cevaplamaya devam eder. Siz bu kişiye bot hattından (WhatsApp Business uygulaması) yazarsanız ' . self::INSAN_SAAT . ' saat araya girmez; kendi numaranızdan da dönebilirsiniz.');
  }

  // Ekibe WhatsApp bildirimi: önce düz mesaj (ücretsiz, 24 saatlik pencere içindeyse gider);
  // olmazsa onaylı şablon (WA_SABLON_BILDIRIM ayarlıysa). Şablon gövdesi: {{1}} başlık, {{2}} kişi, {{3}} ayrıntı.
  static function team(string $title, string $person, string $detail, string $footer = ''): bool {
    $to = preg_replace('/\D/', '', env('ASISTAN_BILDIRIM_NUMARASI'));
    if ($to === '' || !WhatsApp::on()) return false;
    // Bot hattı (0544) gelen mesajları başka siteye (Aynur Tümen) yönlendirdiği için 24 saatlik pencerenin açık olup olmadığını
    // buradan bilemeyiz; düz mesaj Meta'da "kabul" edilip sonra teslim edilmeyebilir. Bu yüzden şablon varsa ÖNCE şablon gönderilir.
    $tpl = env('WA_SABLON_BILDIRIM');
    if ($tpl !== '') {
      $r2 = WhatsApp::sendTemplate($to, $tpl, [$title, $person, $detail . ($footer !== '' ? " · $footer" : '')]);
      if ($r2['ok']) { self::log('EKIP BILDIRIMI SABLONLA GONDERILDI'); return true; }
      self::log('SABLON GONDERILEMEDI ' . $r2['error']);
    }
    $r = WhatsApp::sendText($to, "$title\n$person\n$detail" . ($footer !== '' ? "\n\n$footer" : ''));
    if ($r['ok']) { self::log('EKIP BILDIRIMI METIN OLARAK GONDERILDI (24 saat penceresi kapalıysa teslim edilmeyebilir)'); return true; }
    self::log('EKIP BILDIRIMI GONDERILEMEDI ' . $r['error']);
    // WhatsApp'a ulaşılamadı: aynı bilgiler ADMIN_EMAIL adresine e-postayla gider (e-posta sistemi kapalı olsa da)
    if (($admin = env('ADMIN_EMAIL')) !== '') {
      $html = '<p><b>' . esc($title) . '</b></p><p>' . esc($person) . '</p><p>' . nl2br(esc($detail)) . '</p>'
        . ($footer !== '' ? '<p style="color:#666">' . esc($footer) . '</p>' : '')
        . '<p style="color:#666;font-size:12px">Bu e-posta, WhatsApp bildirimi gönderilemediği için yedek olarak gönderildi.</p>';
      $html = preg_replace('#wa\.me/(\d+)#', '<a href="https://wa.me/$1">wa.me/$1</a>', $html);
      $ok = Mailer::send($admin, trim(preg_replace('/[^\p{L}\p{N} \-:·]/u', '', $title)) . ' · ' . $person, $html, true);
      self::log('YEDEK E-POSTA ' . ($ok ? 'gonderildi' : 'gonderilemedi'));
    }
    return false;
  }

  /* ---------- web sitesi sohbet penceresi ---------- */
  private static function webFile(string $sid): string { return self::dir() . '/w_' . $sid . '.json'; }
  static function web(string $sid, string $text, string $lang, string $ip, string $page): array {
    if (!preg_match('/^[a-f0-9]{16,40}$/', $sid)) return ['ok' => false, 'cevap' => ''];
    $f = self::webFile($sid);
    $c = is_file($f) ? (json_decode((string)file_get_contents($f), true) ?: []) : [];
    $c += ['sid' => $sid, 'msgs' => [], 'lang' => $lang, 'created' => time(), 'ipHash' => substr(hash('sha256', $ip . 'alfalen'), 0, 16), 'notified' => '', 'ad' => '', 'telefon' => '', 'ozet' => ''];
    $now = time();
    $text = trim(mb_substr($text, 0, self::MESAJ_UZUNLUK));
    if ($text === '') return ['ok' => false, 'cevap' => ''];
    $c['msgs'][] = ['r' => 'u', 't' => $text, 'ts' => $now, 'p' => mb_substr($page, 0, 80)];
    if (!in_array($lang, I18n::LANGS, true)) $lang = 'tr';
    $fallback = self::fixed('yok', $lang) . ' https://wa.me/' . (settings()['phoneIntl'] ?? '');
    // sınırlar: oturum başına günlük, IP başına günlük, seri mesaj, aylık bütçe
    $ipCount = 0;
    foreach (glob(self::dir() . '/w_*.json') ?: [] as $wf) {
      if (filemtime($wf) < $now - 86400) continue;
      $w = json_decode((string)file_get_contents($wf), true);
      if (($w['ipHash'] ?? '') === $c['ipHash']) $ipCount += count(array_filter($w['msgs'] ?? [], fn($x) => $x['r'] === 'u' && $x['ts'] > $now - 86400));
    }
    $mine = count(array_filter($c['msgs'], fn($x) => $x['r'] === 'u' && $x['ts'] > $now - 86400));
    $burst = count(array_filter($c['msgs'], fn($x) => $x['r'] === 'u' && $x['ts'] > $now - 120));
    if ($mine > self::GUNLUK_KISI_SINIRI || $ipCount > 60 || $burst > self::DAKIKA_SINIRI || self::overBudget() || env('ASISTAN_KAPALI') === '1') {
      self::saveWeb($c); return ['ok' => true, 'cevap' => $fallback, 'wa' => true];
    }
    $durum = "KANAL: alfalen.com sitesindeki sohbet penceresi (sayfa: $page, sitenin dili: " . I18n::NAMES[$lang] . "). Kişinin telefon numarasını bilmiyoruz. "
      . 'Kişi hizmet almak istediğini belirttiği anda (teklif, fiyat, görüşme, "site yaptırmak istiyorum" gibi) tek mesajda adını ve telefon numarasını nazikçe iste; ikisini aldığında devret (neden: teklif ya da diğer) ve Cem Beyin kısa süre içinde WhatsApp’tan döneceğini söyle. '
      . 'Ekip ancak telefon numarasıyla dönebilir; adın yeterli olduğunu söyleme. İletişim bilgisi vermek istemezse ısrar etme, doğrudan WhatsApp’tan yazabileceğini hatırlat: https://wa.me/' . (settings()['phoneIntl'] ?? '') . ' . '
      . 'Karşılama mesajı pencerede zaten gösterildi; tekrar selamlama, doğrudan konuya gir. Ad ve telefonu "ad" ve "telefon" alanlarına yaz (verilmediyse boş bırak).'
      . ($c['notified'] ? ' Bu kişinin bilgileri ekibe zaten iletildi; tekrar isteme.' : '');
    try {
      $hist = [];
      foreach (array_slice($c['msgs'], -20) as $m) {
        $role = $m['r'] === 'u' ? 'user' : 'assistant';
        if ($hist && end($hist)['role'] === $role) { $hist[count($hist) - 1]['content'] .= "\n" . $m['t']; continue; }
        if (!$hist && $role === 'assistant') continue;
        $hist[] = ['role' => $role, 'content' => $m['t']];
      }
      $o = self::claude($hist, $durum);
    } catch (Throwable $e) {
      self::log('WEB HATA ' . $e->getMessage());
      self::saveWeb($c); return ['ok' => true, 'cevap' => $fallback, 'wa' => true];
    }
    $reply = trim((string)($o['cevap'] ?? ''));
    $c['msgs'][] = ['r' => 'a', 't' => $reply, 'ts' => time()];
    foreach (['ad', 'telefon'] as $k) if (!empty($o[$k])) $c[$k] = mb_substr(trim((string)$o[$k]), 0, 80);
    if (!empty($o['ozet'])) $c['ozet'] = mb_substr(trim((string)$o['ozet']), 0, 600);
    $why = !empty($o['devret']) ? (string)($o['neden'] ?: 'diğer') : '';
    // Telefon numarası olmadan ekibe bildirim gitmez (kişiye ulaşılamaz). Devir isteği beklemede tutulur;
    // numara sonradan gelince bildirim o zaman gönderilir.
    if ($why !== '') $c['bekleyen'] = $why;
    $tel = preg_replace('/\D/', '', $c['telefon']);
    $telOk = strlen($tel) >= 10;
    if ($why === '' && $telOk && !empty($c['bekleyen'])) $why = $c['bekleyen'];
    $key = $why . '|' . $tel;
    if ($why !== '' && $telOk && ($key !== $c['notified'] || $why === 'acil')) {
      $c['bekleyen'] = '';
      $tel = tel_intl($tel);
      $label = ['teklif' => 'Teklif / görüşme isteği', 'destek' => 'Müşteri destek isteği', 'acil' => '⚠️ ACİL', 'güncelleme' => 'Bilgi güncellendi'][$why] ?? 'Dönüş bekliyor';
      self::team("🔔 $label (alfalen.com sohbeti)", ($c['ad'] ?: 'İsim vermedi') . ' · ' . ($c['telefon'] ?: 'telefon vermedi'),
        ($c['ozet'] !== '' ? '📝 Özet: ' . $c['ozet'] : 'Son mesaj: ' . mb_substr($text, 0, 300)) . ($tel !== '' ? "\n👉 wa.me/$tel" : ''));
      $c['notified'] = $key;
      self::log("WEB DEVIR $sid $why");
    }
    self::saveWeb($c);
    return ['ok' => true, 'cevap' => $reply];
  }
  private static function saveWeb(array $c): void {
    $c['msgs'] = array_slice($c['msgs'], -60);
    $f = self::webFile($c['sid']);
    file_put_contents("$f.tmp", json_encode($c, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX); rename("$f.tmp", $f);
  }

  /* ---------- gelen mesaj ---------- */
  static function handle(array $m): void {
    if ($m['from'] === '' || self::seen($m['id'])) return;
    $c = self::load($m['from']);
    if ($m['name'] !== '') $c['name'] = $m['name'];
    $now = time();
    $label = $m['text'] !== '' ? mb_substr($m['text'], 0, self::MESAJ_UZUNLUK) : '[' . $m['type'] . ']';
    $c['msgs'][] = ['r' => 'u', 't' => $label, 'ts' => $now, 'type' => $m['type']];
    $c['lastUser'] = $now; $c['followed'] = false;
    WhatsApp::markRead($m['id']);

    $reply = null; $handoff = null;
    if (env('ASISTAN_KAPALI') === '1' || !WhatsApp::on()) { self::save($c); return; }
    // Ekip (bildirim) numarası yazdı: günün ilk mesajında pencerenin açıldığını bildir; komutlara cevap ver
    $team = array_filter(preg_split('/[\s,;]+/', preg_replace('/[^\d,; ]/', '', env('ASISTAN_BILDIRIM_NUMARASI'))) ?: []);
    if (in_array($m['from'], $team, true)) {
      $low = mb_strtolower($m['text']);
      $teamF = self::dir() . '/_ekip.json';
      $t = is_file($teamF) ? (json_decode((string)file_get_contents($teamF), true) ?: []) : [];
      // Sessiz pencere açma kodu: yalnız 24 saatlik ücretsiz bildirim penceresini açar; cevap yok, yapay zekâ çalışmaz
      if (preg_match('/^\s*(\.|aç|ac|etkinleştir|etkinlestir)\s*[.!]*\s*$/u', $low)) {
        $t['ack'] = date('Y-m-d'); @file_put_contents($teamF, json_encode($t), LOCK_EX);
        self::save($c); return;
      }
      if (preg_match('/^\s*(bitti|tamam|tamamlandı)\s+\+?(\d{4,})/u', $low, $mm)) {
        $n = self::resolve($mm[2]);
        self::save($c); WhatsApp::sendText($m['from'], $n ? "✅ $n kişinin bekleyen işi kapatıldı." : 'Bu numarayla bekleyen bir iş bulamadım.'); return;
      }
      if (preg_match('/durum|özet|ozet|atladı|atladi|bekleyen|yapılacak|yapilacak|ne var/u', $low)) {
        self::save($c); WhatsApp::sendText($m['from'], self::summary()); return;
      }
      if (($t['ack'] ?? '') !== date('Y-m-d')) {
        $t['ack'] = date('Y-m-d'); @file_put_contents($teamF, json_encode($t), LOCK_EX);
        WhatsApp::sendText($m['from'], "✅ Bildirim penceresi açıldı: bugün size gelecek bildirimler 24 saat boyunca şablonsuz, düz mesajla gelir.\n\n• \"durum\" yazın → günün özeti ve bekleyen işler\n• \"bitti 4321\" yazın → o numarayla ilgili işi kapatır (son 4 hane yeter)\n• Sadece pencereyi açmak için \"aç\" yazın → cevap gelmez\n• \"test\" ile başlayan mesaj → asistanı müşteri gibi dener");
      }
    }
    // Ekip numarası müşteri asistanını yalnız "test" ile başlayan mesajlarda dener; diğer mesajlara cevap verilmez (boşuna token harcanmaz)
    if (in_array($m['from'], $team, true)) {
      if (!preg_match('/^\s*test\b[\s:,-]*/u', $low ?? '', $tm)) { self::save($c); return; }
      $m['text'] = trim(mb_substr($m['text'], mb_strlen($tm[0])));
      if ($m['text'] === '') { self::save($c); return; }
      $c['msgs'][count($c['msgs']) - 1]['t'] = $m['text'];
    }
    // sonra normal akış
    if ((int)($c['humanUntil'] ?? 0) > $now) { self::save($c); return; } // ekipten biri şu an yazışıyor, asistan araya girmez

    if (in_array($m['type'], ['image', 'document'], true)) {
      $reply = self::fixed('dosya', $c['lang']); $handoff = 'medya';
    } elseif (in_array($m['type'], ['audio', 'video', 'sticker', 'location', 'contacts'], true) || $m['text'] === '') {
      $reply = self::fixed('medya', $c['lang']); $handoff = 'medya';
    } elseif (count(array_filter($c['msgs'], fn($x) => $x['r'] === 'u' && $x['ts'] > $now - 120)) > self::DAKIKA_SINIRI) {
      self::save($c); return; // art arda çok mesaj: kaydet ama cevaplama (sonraki mesajda toplu cevap verir)
    } elseif (self::overBudget()) {
      $reply = self::fixed('butce', $c['lang']); $handoff = 'butce';
    } elseif (count(array_filter($c['msgs'], fn($x) => $x['r'] === 'a' && $x['ts'] > $now - 86400)) >= self::GUNLUK_KISI_SINIRI) {
      $handoff = 'bilinmiyor';
    } else {
      try {
        $kanal = 'KANAL: Alfalen WhatsApp bot hattı. Kişinin numarası zaten belli; ondan numara isteme. Teklif ya da görüşme isteyene Cem Beyin buradan ya da kendi numarasından döneceğini söyle. ';
        $durum = '';
        if ((int)($c['handoffAt'] ?? 0) > $now - 3 * 86400)
          $durum = 'DURUM: Bu kişinin konusu ' . date('d.m H:i', (int)$c['handoffAt']) . ' tarihinde ekibe iletildi (neden: ' . ($c['handoffWhy'] ?? '') . '). '
            . 'Ekip kişiye dönecek. Kişi yeni sorular sorarsa kurallara göre cevaplamaya devam et; fikrini ya da tercihini değiştirirse bunu kabul et, not aldığını söyle ve devret (neden: güncelleme) ki ekip yeni tercihi görsün; '
            . 'Kesin fiyat ve takvim için yine ekibin döneceğini hatırlat. Yeni bir neden yoksa tekrar devretmene gerek yok.';
        $h = array_values(array_filter($c['msgs'], fn($x) => $x['r'] === 'h' && $x['ts'] > $now - 7 * 86400));
        if ($h) $durum = 'DURUM: Ekip bu kişiyle son olarak ' . date('d.m H:i', (int)end($h)['ts']) . ' tarihinde doğrudan yazıştı (geçmişte "[Bu mesajı ekipten..." diye işaretli mesajlar). '
          . 'Ekibin söylediklerini (fiyat, tarih, kapsam) bil ve onlarla çelişme; "ekibimizin yukarıdaki mesajında" diye yönlendir. '
          . 'Ödeme, sözleşme, iptal ya da değişiklik konularında devret. Selam ya da genel soru ise kısa cevap ver; konuyu baştan anlatma.';
        $o = self::claude(self::history($c), $kanal . $durum);
        $reply = trim((string)$o['cevap']);
        if (!empty($o['dil']) && in_array($o['dil'], I18n::LANGS, true)) $c['lang'] = $o['dil'];
        if (!empty($o['devret'])) $handoff = (string)($o['neden'] ?: 'diğer');
        if (!empty($o['ozet'])) $c['ozet'] = mb_substr(trim((string)$o['ozet']), 0, 600);
      } catch (Throwable $e) {
        self::log('HATA ' . $e->getMessage());
        $reply = self::fixed('butce', $c['lang']); $handoff = 'bilinmiyor';
      }
    }
    if ($reply !== null && $reply !== '') {
      $r = WhatsApp::sendText($m['from'], $reply);
      $c['msgs'][] = ['r' => 'a', 't' => $reply, 'ts' => time(), 'ok' => $r['ok']];
      if (!$r['ok']) self::log('GONDERILEMEDI ' . $r['error']);
    }
    if ($handoff !== null) {
      $c['msgs'][] = ['r' => 's', 't' => "devir: $handoff", 'ts' => time()];
      // aynı nedenle sık sık bildirim gitmesin; neden değişirse ya da süre geçtiyse yeniden bildir
      $again = $handoff !== ($c['handoffWhy'] ?? '') || (int)($c['notifiedAt'] ?? 0) < time() - self::BILDIRIM_ARA_SAAT * 3600 || in_array($handoff, ['acil', 'güncelleme', 'guncelleme'], true);
      $c['handoffAt'] = time(); if (!in_array($handoff, ['güncelleme', 'guncelleme'], true)) $c['handoffWhy'] = $handoff;
      if ($again) $c['notifiedAt'] = time();
      self::save($c);
      if ($again) self::notify($c, $handoff, $label, (string)($c['ozet'] ?? ''));
      return;
    }
    self::save($c);
  }

  // Ekip, WhatsApp Business uygulamasından bu kişiye yazdı (coexistence yankısı): asistan bir süre araya girmez
  static function humanReply(string $to, string $text): void {
    if ($to === '') return;
    $c = self::load($to);
    $c['humanUntil'] = time() + self::INSAN_SAAT * 3600;
    $c['msgs'][] = ['r' => 'h', 't' => $text, 'ts' => time()];
    self::save($c);
  }

  /* ---------- ekip komutları: günün özeti, bekleyen işler ---------- */
  static function pending(): array {
    $now = time(); $out = [];
    foreach (glob(self::dir() . '/k_*.json') ?: [] as $f) {
      $c = json_decode((string)file_get_contents($f), true); if (!$c) continue;
      $h = (int)($c['handoffAt'] ?? 0);
      if ($h < $now - 3 * 86400 || (int)($c['resolvedAt'] ?? 0) > $h) continue;
      foreach ($c['msgs'] as $x) if ($x['r'] === 'h' && $x['ts'] > $h) continue 2; // ekip yazmış
      $out[] = ['kanal' => 'WhatsApp', 'ad' => $c['name'] ?: 'İsimsiz', 'tel' => $c['phone'], 'neden' => $c['handoffWhy'] ?? '', 'ozet' => $c['ozet'] ?? '', 'ts' => $h];
    }
    foreach (glob(self::dir() . '/w_*.json') ?: [] as $f) {
      $c = json_decode((string)file_get_contents($f), true); if (!$c || empty($c['notified']) || filemtime($f) < $now - 3 * 86400 || !empty($c['resolvedAt'])) continue;
      $tel = preg_replace('/\D/', '', (string)($c['telefon'] ?? ''));
      $out[] = ['kanal' => 'Web sohbeti', 'ad' => $c['ad'] ?: 'İsim vermedi', 'tel' => $tel, 'neden' => explode('|', $c['notified'])[0], 'ozet' => $c['ozet'] ?? '', 'ts' => filemtime($f), 'wf' => $f];
    }
    foreach (Store::read('messages', []) as $msg) {
      $ts = strtotime((string)($msg['at'] ?? '')) ?: 0;
      if ($ts < $now - 3 * 86400 || !empty($msg['done'])) continue;
      $out[] = ['kanal' => 'İletişim formu', 'ad' => $msg['name'] ?? '', 'tel' => preg_replace('/\D/', '', (string)($msg['phone'] ?? '')), 'neden' => $msg['topic'] ?? '', 'ozet' => mb_substr((string)($msg['message'] ?? ''), 0, 160), 'ts' => $ts, 'mid' => $msg['id'] ?? ''];
    }
    usort($out, fn($a, $b) => $a['ts'] <=> $b['ts']);
    return $out;
  }
  static function resolve(string $digits): int {
    $n = 0; $now = time();
    foreach (glob(self::dir() . '/k_*.json') ?: [] as $f) {
      $c = json_decode((string)file_get_contents($f), true);
      if ($c && str_ends_with($c['phone'], $digits)) { $c['resolvedAt'] = $now; self::save($c); $n++; }
    }
    foreach (glob(self::dir() . '/w_*.json') ?: [] as $f) {
      $c = json_decode((string)file_get_contents($f), true);
      if ($c && ($t = preg_replace('/\D/', '', (string)($c['telefon'] ?? ''))) !== '' && str_ends_with($t, $digits)) { $c['resolvedAt'] = $now; self::saveWeb($c); $n++; }
    }
    Store::update('messages', [], function ($l) use ($digits, &$n) {
      foreach ($l as &$x) if (($t = preg_replace('/\D/', '', (string)($x['phone'] ?? ''))) !== '' && str_ends_with($t, $digits) && empty($x['done'])) { $x['done'] = true; $n++; }
      return $l;
    });
    return $n;
  }
  static function summary(): string {
    $now = time(); $since = $now - 86400; $wa = 0; $web = 0; $new = 0;
    foreach (glob(self::dir() . '/k_*.json') ?: [] as $f) {
      $c = json_decode((string)file_get_contents($f), true); if (!$c) continue;
      if (array_filter($c['msgs'], fn($x) => $x['r'] === 'u' && $x['ts'] > $since)) { $wa++; if ((int)($c['created'] ?? 0) > $since) $new++; }
    }
    foreach (glob(self::dir() . '/w_*.json') ?: [] as $f) if (filemtime($f) > $since) $web++;
    $forms = count(array_filter(Store::read('messages', []), fn($x) => (strtotime((string)($x['at'] ?? '')) ?: 0) > $since));
    $u = self::usage();
    $p = self::pending();
    $lines = ['📊 Son 24 saat', "• WhatsApp'ta yazışan: $wa kişi ($new yeni)", "• alfalen.com sohbeti: $web konuşma", "• İletişim formu: $forms mesaj",
      '• Asistan harcaması bu ay: $' . number_format($u['usd'], 2) . ' / $' . number_format((float)(env('ASISTAN_AYLIK_TAVAN_USD') ?: 5), 2), ''];
    if (!$p) $lines[] = '✅ Bekleyen iş yok.';
    else {
      $lines[] = '📋 Dönüş bekleyenler (' . count($p) . '):';
      foreach (array_slice($p, 0, 15) as $i => $x) {
        $lines[] = ($i + 1) . '. ' . $x['ad'] . ' · ' . $x['kanal'] . ' · ' . ($x['neden'] ?: '-') . ' · ' . date('d.m H:i', $x['ts']);
        if ($x['ozet'] !== '') $lines[] = '   ' . mb_substr($x['ozet'], 0, 160);
        if ($x['tel'] !== '') $lines[] = '   👉 wa.me/' . tel_intl($x['tel']);
      }
      $lines[] = ''; $lines[] = 'İşi biten için "bitti" ve numaranın son 4 hanesini yazın (ör. bitti 4321).';
    }
    return implode("\n", $lines);
  }

  static function fixed(string $k, string $l): string {
    $T = [
      'dosya' => ['tr' => 'Teşekkürler, gönderdiğiniz dosyayı ekibimize ilettim. İnceleyip size buradan dönüş yapacağız.',
                  'en' => 'Thank you, I have passed your file to our team. We will review it and get back to you here.',
                  'ru' => 'Спасибо, я передал ваш файл нашей команде. Мы изучим его и ответим вам здесь.',
                  'de' => 'Danke, ich habe Ihre Datei an unser Team weitergeleitet. Wir sehen sie uns an und melden uns hier bei Ihnen.',
                  'es' => 'Gracias, he enviado su archivo a nuestro equipo. Lo revisaremos y le responderemos por aquí.',
                  'fr' => 'Merci, j’ai transmis votre fichier à notre équipe. Nous l’examinons et vous répondons ici.',
                  'ar' => 'شكرًا لك، لقد أرسلت ملفك إلى فريقنا. سنراجعه ونعود إليك هنا.'],
      'medya' => ['tr' => 'Mesajınız için teşekkürler. Sesli mesaj ve dosyaları ekibimiz dinleyip size dönecek; dilerseniz sorunuzu yazılı olarak da iletebilirsiniz.',
                  'en' => 'Thank you for your message. Our team will listen to it and get back to you; you are also welcome to send your question in writing.',
                  'ru' => 'Спасибо за сообщение. Наша команда прослушает его и ответит вам; вы также можете написать свой вопрос текстом.',
                  'de' => 'Danke für Ihre Nachricht. Unser Team hört sie sich an und meldet sich bei Ihnen; Sie können Ihre Frage auch gern schriftlich senden.',
                  'es' => 'Gracias por su mensaje. Nuestro equipo lo escuchará y le responderá; también puede enviarnos su pregunta por escrito.',
                  'fr' => 'Merci pour votre message. Notre équipe va l’écouter et vous répondre ; vous pouvez aussi nous écrire votre question.',
                  'ar' => 'شكرًا على رسالتك. سيستمع فريقنا إليها ويرد عليك، ويمكنك أيضًا كتابة سؤالك نصيًا.'],
      'butce' => ['tr' => 'Mesajınız için teşekkürler. Ekibimiz en kısa sürede size buradan dönüş yapacak.',
                  'en' => 'Thank you for your message. Our team will get back to you here as soon as possible.',
                  'ru' => 'Спасибо за сообщение. Наша команда ответит вам здесь в ближайшее время.',
                  'de' => 'Danke für Ihre Nachricht. Unser Team meldet sich hier so schnell wie möglich bei Ihnen.',
                  'es' => 'Gracias por su mensaje. Nuestro equipo le responderá por aquí lo antes posible.',
                  'fr' => 'Merci pour votre message. Notre équipe vous répondra ici dans les meilleurs délais.',
                  'ar' => 'شكرًا على رسالتك. سيرد عليك فريقنا هنا في أقرب وقت ممكن.'],
      'takip' => ['tr' => "Merhaba, umarım iyisinizdir 🙂 Dün Alfalen hizmetleri hakkında bilgi almıştınız. Aklınıza takılan ya da netleştirmek istediğiniz bir konu varsa memnuniyetle yardımcı oluruz.\n\nÜcretsiz ön görüşme için yazmanız yeterli.",
                  'en' => "Hello, I hope you are well 🙂 Yesterday you asked about Alfalen's services. If there is anything you would like to ask or clarify, we are happy to help.\n\nJust write to us for a free first consultation.",
                  'ru' => "Здравствуйте, надеюсь, у вас всё хорошо 🙂 Вчера вы интересовались услугами Alfalen. Если остались вопросы, мы с радостью поможем.\n\nДля бесплатной первой консультации просто напишите нам.",
                  'de' => "Hallo, ich hoffe, es geht Ihnen gut 🙂 Gestern haben Sie sich über die Leistungen von Alfalen informiert. Wenn Sie Fragen haben, helfen wir gern weiter.\n\nFür ein kostenloses Erstgespräch schreiben Sie uns einfach.",
                  'es' => "Hola, espero que esté bien 🙂 Ayer nos preguntó por los servicios de Alfalen. Si tiene alguna duda, estaremos encantados de ayudarle.\n\nPara una primera consulta gratuita, solo tiene que escribirnos.",
                  'fr' => "Bonjour, j’espère que vous allez bien 🙂 Hier, vous vous êtes renseigné sur les services d’Alfalen. Si vous avez une question, nous serons ravis de vous aider.\n\nPour un premier échange gratuit, écrivez-nous simplement.",
                  'ar' => "مرحبًا، نتمنى أن تكون بخير 🙂 سألت أمس عن خدمات Alfalen. إذا كان لديك أي سؤال فيسعدنا مساعدتك.\n\nللحصول على استشارة أولى مجانية، يكفي أن تراسلنا."],
      'yok' => ['tr' => 'Şu an yanıt veremiyorum. Dilerseniz WhatsApp’tan yazın, size kısa sürede dönelim:',
                'en' => 'I can’t reply right now. Please write to us on WhatsApp and we will get back to you shortly:',
                'ru' => 'Сейчас я не могу ответить. Напишите нам в WhatsApp, и мы скоро свяжемся с вами:',
                'de' => 'Ich kann gerade nicht antworten. Schreiben Sie uns gern auf WhatsApp, wir melden uns in Kürze:',
                'es' => 'Ahora mismo no puedo responder. Escríbanos por WhatsApp y le contestaremos en breve:',
                'fr' => 'Je ne peux pas répondre pour le moment. Écrivez-nous sur WhatsApp, nous vous répondrons rapidement :',
                'ar' => 'لا أستطيع الرد الآن. راسلنا على واتساب وسنعود إليك قريبًا:'],
    ];
    return $T[$k][$l] ?? $T[$k]['tr'];
  }

  /* ---------- zamanlı işler: ertesi gün takip, eski konuşmaları silme ---------- */
  // Ziyaretçi geldikçe en çok 10 dakikada bir çalışır (Hostinger cron kurulursa cron.php de çağırır)
  static function tick(bool $force = false): void {
    if (!WhatsApp::on()) return;
    $f = DATA_DIR . '/.asistan-tick';
    if (!$force && is_file($f) && time() - (int)filemtime($f) < 600) return;
    @touch($f);
    $force ? self::periodic() : later([self::class, 'periodic']);
  }
  static function periodic(): void {
    $now = time();
    foreach (glob(self::dir() . '/w_*.json') ?: [] as $file) if (filemtime($file) < $now - self::SAKLA_GUN * 86400) @unlink($file);
    foreach (glob(self::dir() . '/k_*.json') ?: [] as $file) {
      $c = json_decode((string)file_get_contents($file), true); if (!$c) continue;
      $lastAny = $c['msgs'] ? (int)(end($c['msgs'])['ts'] ?? 0) : (int)($c['lastUser'] ?? 0);
      if ($lastAny < $now - self::SAKLA_GUN * 86400) { @unlink($file); continue; }
      // Takip: kişi en son ~20-23,5 saat önce yazdıysa, son mesaj bizdense, devir yoksa ve takip yapılmadıysa
      // (24 saatlik pencere içinde olduğu için Meta ücret almaz)
      $age = $now - (int)$c['lastUser'];
      $lastMsg = $c['msgs'] ? end($c['msgs']) : [];
      if (env('ASISTAN_TAKIP', '1') !== '0' && env('ASISTAN_KAPALI') !== '1' && empty($c['followed'])
        && $age >= 20 * 3600 && $age < 23.5 * 3600 && ($lastMsg['r'] ?? '') === 'a' && (int)($c['handoffAt'] ?? 0) < $now - 86400 && (int)($c['humanUntil'] ?? 0) < $now) {
        $txt = self::fixed('takip', $c['lang'] ?? 'tr');
        $r = WhatsApp::sendText($c['phone'], $txt);
        $c['followed'] = true;
        $c['msgs'][] = ['r' => 'a', 't' => $txt, 'ts' => $now, 'ok' => $r['ok'], 'takip' => true];
        self::save($c);
        self::log("TAKIP {$c['phone']} " . ($r['ok'] ? 'ok' : $r['error']));
      }
    }
  }

  static function status(): array {
    $n = count(glob(self::dir() . '/k_*.json') ?: []);
    return ['whatsapp' => WhatsApp::on(), 'claude' => env('ANTHROPIC_API_KEY') !== '', 'konusma' => $n, 'kullanim' => self::usage(),
      'tavan_usd' => (float)(env('ASISTAN_AYLIK_TAVAN_USD') ?: 5)];
  }
}
