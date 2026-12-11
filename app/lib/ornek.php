<?php
// Örnek site asistanları (şimdilik restoran demosu). Kişisel veri sunucuda SAKLANMAZ:
// konuşma ve sepet tarayıcıda tutulur, her istekte gönderilir; sunucu yalnız günlük sayaç tutar (IP özeti).
final class Ornek {
  const IP_GUNLUK = 60;      // bir adresten günde en çok mesaj
  const GENEL_GUNLUK = 800;  // bütün ziyaretçiler, günde en çok mesaj
  const DAKIKA = 10;         // bir adresten dakikada en çok mesaj

  // Sınır kontrolü + sayaç. true: devam edebilir
  private static function sinir(string $ip): bool {
    $gun = date('Y-m-d'); $h = substr(hash('sha256', $ip . 'ornek'), 0, 16); $now = time(); $ok = true;
    Store::update('ornek-sinir', [], function ($s) use ($gun, $h, $now, &$ok) {
      if (($s['gun'] ?? '') !== $gun) $s = ['gun' => $gun, 'genel' => 0, 'ip' => []];
      $ip = $s['ip'][$h] ?? ['n' => 0, 'son' => []];
      $ip['son'] = array_values(array_filter($ip['son'], fn($t) => $t > $now - 60));
      if ($s['genel'] >= self::GENEL_GUNLUK || $ip['n'] >= self::IP_GUNLUK || count($ip['son']) >= self::DAKIKA) { $ok = false; return $s; }
      $ip['n']++; $ip['son'][] = $now; $s['genel']++; $s['ip'][$h] = $ip;
      return $s;
    });
    return $ok;
  }

  private static function tl(int $n): string { return number_format($n, 0, ',', '.') . "\u{00A0}₺"; }

  // Sepeti menüye göre doğrular; fiyatı ve toplamı modele değil menüye göre hesaplar
  static function sepet(array $raw, string $L): array {
    $menu = RESTORAN['menu']; $out = []; $top = 0;
    foreach (array_slice($raw, 0, 30) as $x) {
      $id = (string)($x['id'] ?? ''); $n = (int)($x['adet'] ?? 0);
      if (!isset($menu[$id]) || $n < 1) continue;
      $n = min($n, 20);
      $m = $menu[$id];
      if (isset($out[$id])) { $out[$id]['adet'] = min(20, $out[$id]['adet'] + $n); }
      else $out[$id] = ['id' => $id, 'ad' => $L === 'tr' ? $m[2] : $m[3], 'adet' => $n, 'fiyat' => $m[1], 'not' => mb_substr(trim((string)($x['not'] ?? '')), 0, 80)];
    }
    foreach ($out as &$o) { $o['tutar'] = $o['adet'] * $o['fiyat']; $top += $o['tutar']; } unset($o);
    return [array_values($out), $top];
  }

  private static function sistem(string $L): string {
    $R = RESTORAN;
    $menu = [];
    foreach ($R['menu'] as $id => $m) $menu[] = "$id | " . $R['kategoriler'][$m[0]]['tr'] . " | {$m[2]} ({$m[3]}) | {$m[1]} TL" . ($m[4] !== '' ? " | {$m[4]}" : '');
    $kamp = implode("\n", array_map(fn($k) => '- ' . $k['tr'][0] . ': ' . $k['tr'][1], $R['kampanya']));
    $dil = $L === 'tr' ? 'Türkçe' : 'İngilizce';
    return "Sen \"{$R['ad']}\" adlı balık restoranının (Kaleiçi, Antalya) web sitesindeki sipariş asistanısın. Bu site, Alfalen'in hazırladığı ÖRNEK (demo) bir sitedir; restoran uydurmadır ve siparişler hiçbir yere gönderilmez.

GÖREV: Misafirin menüden sipariş vermesine yardım et, menü/kampanya/teslimat sorularını cevapla.
KURALLAR:
- Kısa ve sıcak yaz: 1-3 cümle. Sitenin dili $dil; misafir başka dilde yazarsa onun dilinde cevap ver.
- Yalnız aşağıdaki MENÜ'deki ürünleri sat; menüde olmayan ürün, fiyat, indirim ya da bilgi UYDURMA. Fiyatı söylerken menüdeki fiyatı kullan; toplamı sistem hesaplar, sen toplam yazma.
- Sipariş akışı: ürünleri al (adet sor gerekiyorsa) → teslimat mı gel-al mı → ad, telefon, (teslimatsa) adres → kısa özet ve onay iste → misafir açıkça onaylayınca durum \"tamam\".
- Teslimat: {$R['teslimat']['alan']['tr']}; hazırlık ve yol {$R['teslimat']['sure']} dk; teslimatta en az " . $R['teslimat']['min'] . " TL. Alan dışındaysa gel-al öner. Ödeme: {$R['odeme']['tr']}. Çalışma saatleri her gün {$R['saat']}.
- Alerji ya da özel istek notunu ürünün \"not\" alanına yaz; alerjen bilgisi için kesin söz verme, \"mutfağa not düşüyorum\" de.
- Restoranla ilgisiz konularda nazikçe siparişe dön. Kişisel veriyi yalnız sipariş için iste.
- Sipariş tamamlanınca kısa bir teşekkür yaz ve bunun örnek bir site olduğunu, gerçek sitede siparişin restoranın WhatsApp hattına ve mutfak ekranına düşeceğini bir cümleyle belirt.
- Kayıtlı misafir bilgisi verilmişse onu adıyla karşıla, adresini ve telefonunu tekrar sormak yerine \"bu adrese mi?\" diye teyit ettir.

ÇIKTI: Her zaman \"yanit\" aracını kullan.
- cevap: misafire gidecek düz metin (madde işareti, yıldız kullanma).
- secenekler: misafirin büyük ihtimalle seçeceği 2-4 kısa hazır cevap (en çok 4 kelime), sitenin dilinde.
- sepet: bu mesajdan SONRAKİ sepetin tamamı (ürün id'leri menüdeki id'ler; adet; not). Sepet değişmediyse mevcut sepeti aynen yaz.
- musteri: bilinen ad, telefon, adres, teslimat (\"teslimat\" ya da \"gel-al\").
- durum: sohbet | sepet | bilgi | onay | tamam.

MENÜ (id | kategori | ad | fiyat | açıklama):
" . implode("\n", $menu) . "

KAMPANYALAR:
$kamp";
  }

  // Restoran sipariş asistanı: {cevap, secenekler, sepet, toplam, musteri, durum, siparisNo}
  static function restoran(array $b, string $ip): array {
    $L = ($b['lang'] ?? 'tr') === 'en' ? 'en' : 'tr';
    $kapali = ['ok' => true, 'cevap' => $L === 'tr' ? 'Asistan şu an yoğun. Bu bir örnek sitedir; birazdan tekrar deneyebilirsiniz.' : 'The assistant is busy right now. This is a sample site; please try again shortly.', 'secenekler' => []];
    if (!chat_on() || Asistan::overBudget() || !self::sinir($ip)) return $kapali;
    // Geçmiş: son 16 mesaj, rol sırası düzeltilir
    $hist = [];
    foreach (array_slice((array)($b['mesajlar'] ?? []), -16) as $m) {
      $role = (($m['r'] ?? '') === 'u') ? 'user' : 'assistant';
      $t = trim(mb_substr((string)($m['t'] ?? ''), 0, 500));
      if ($t === '') continue;
      if ($hist && end($hist)['role'] === $role) { $hist[count($hist) - 1]['content'] .= "\n" . $t; continue; }
      if (!$hist && $role === 'assistant') continue;
      $hist[] = ['role' => $role, 'content' => $t];
    }
    if (!$hist || end($hist)['role'] !== 'user') return ['ok' => false, 'cevap' => ''];
    [$sepet, $top] = self::sepet((array)($b['sepet'] ?? []), $L);
    $mus = array_map(fn($v) => mb_substr(trim((string)$v), 0, 160), array_intersect_key((array)($b['musteri'] ?? []), array_flip(['ad', 'telefon', 'adres', 'teslimat'])));
    $kayitli = !empty($b['kayitli']) && !empty($mus['ad']);
    $durum = 'MEVCUT SEPET: ' . ($sepet ? js_json(array_map(fn($x) => ['id' => $x['id'], 'adet' => $x['adet'], 'not' => $x['not']], $sepet)) . ' (toplam ' . self::tl($top) . ')' : 'boş')
      . "\nBİLİNEN MİSAFİR BİLGİSİ: " . ($mus ? js_json($mus, ) : 'yok') . ($kayitli ? ' (misafir bu cihazda bilgilerinin hatırlanmasını daha önce kendisi onayladı; teyit ettir)' : '')
      . "\nŞu an saat: " . date('H:i');
    $tool = ['name' => 'yanit', 'description' => 'Misafire cevap ve güncel sipariş durumu.',
      'input_schema' => ['type' => 'object', 'required' => ['cevap', 'secenekler', 'sepet', 'durum'], 'properties' => [
        'cevap' => ['type' => 'string'],
        'secenekler' => ['type' => 'array', 'items' => ['type' => 'string'], 'maxItems' => 4],
        'sepet' => ['type' => 'array', 'items' => ['type' => 'object', 'required' => ['id', 'adet'], 'properties' => ['id' => ['type' => 'string'], 'adet' => ['type' => 'integer'], 'not' => ['type' => 'string']]]],
        'musteri' => ['type' => 'object', 'properties' => ['ad' => ['type' => 'string'], 'telefon' => ['type' => 'string'], 'adres' => ['type' => 'string'], 'teslimat' => ['type' => 'string']]],
        'durum' => ['type' => 'string', 'enum' => ['sohbet', 'sepet', 'bilgi', 'onay', 'tamam']]]]];
    try {
      $content = Asistan::api(['model' => env('ASISTAN_MODEL') ?: 'claude-haiku-5-5', 'max_tokens' => 800,
        'system' => [['type' => 'text', 'text' => self::sistem($L), 'cache_control' => ['type' => 'ephemeral']], ['type' => 'text', 'text' => $durum]],
        'tools' => [$tool], 'tool_choice' => ['type' => 'tool', 'name' => 'yanit'], 'messages' => $hist]);
    } catch (Throwable $e) {
      Asistan::log('ORNEK HATA ' . $e->getMessage());
      return $kapali;
    }
    $o = [];
    foreach ($content as $p) if (($p['type'] ?? '') === 'tool_use' && is_array($p['input'] ?? null)) $o = $p['input'];
    $cevap = trim((string)($o['cevap'] ?? ''));
    if ($cevap === '') return $kapali;
    [$yeni, $yTop] = self::sepet((array)($o['sepet'] ?? $b['sepet'] ?? []), $L);
    $mo = array_filter(array_map(fn($v) => mb_substr(trim((string)$v), 0, 160), array_intersect_key((array)($o['musteri'] ?? []), array_flip(['ad', 'telefon', 'adres', 'teslimat']))), fn($v) => $v !== '');
    $durumOut = in_array($o['durum'] ?? '', ['sohbet', 'sepet', 'bilgi', 'onay', 'tamam'], true) ? $o['durum'] : 'sohbet';
    // Sepet boşsa ya da ad/telefon yoksa "tamam" sayılmaz
    $mAll = $mo + $mus;
    if ($durumOut === 'tamam' && (!$yeni || empty($mAll['ad']) || strlen(preg_replace('/\D/', '', $mAll['telefon'] ?? '')) < 10)) $durumOut = 'onay';
    $sec = array_values(array_slice(array_filter(array_map(fn($s) => mb_substr(trim((string)$s), 0, 40), (array)($o['secenekler'] ?? [])), fn($s) => $s !== ''), 0, 4));
    return ['ok' => true, 'cevap' => $cevap, 'secenekler' => $durumOut === 'tamam' ? [] : $sec, 'sepet' => $yeni, 'toplam' => $yTop, 'toplamYazi' => self::tl($yTop),
      'musteri' => (object)$mAll, 'durum' => $durumOut, 'siparisNo' => $durumOut === 'tamam' ? 'PB-' . random_int(1000, 9999) : ''];
  }
}
