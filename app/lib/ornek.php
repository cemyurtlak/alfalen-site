<?php
// Örnek site asistanları (şimdilik restoran demosu). Kişisel veri sunucuda SAKLANMAZ:
// konuşma ve sepet tarayıcıda tutulur, her istekte gönderilir; sunucu yalnız sayaç tutar (IP özeti).
// Harcama: örnek asistanın kendi aylık tavanı var (ORNEK_AYLIK_TAVAN_USD, varsayılan 1.5 $); sitenin
// asıl asistanının tavanından (ASISTAN_AYLIK_TAVAN_USD) ayrı ölçülür, böylece demo asıl asistanı bitiremez.
final class Ornek {
  const IP_GUNLUK = 40;      // bir adresten günde en çok mesaj
  const GENEL_GUNLUK = 600;  // bütün ziyaretçiler, günde en çok mesaj
  const DAKIKA = 8;          // bir adresten dakikada en çok mesaj

  private static function tavan(): float { return (float)(env('ORNEK_AYLIK_TAVAN_USD') ?: 1.5); }

  // Sınır kontrolü + sayaç. true: devam edebilir
  private static function sinir(string $ip): bool {
    $gun = date('Y-m-d'); $ay = gmdate('Y-m'); $h = substr(hash('sha256', $ip . 'ornek'), 0, 16); $now = time(); $ok = true; $tavan = self::tavan();
    Store::update('ornek-sinir', [], function ($s) use ($gun, $ay, $h, $now, $tavan, &$ok) {
      if (($s['ay'] ?? '') !== $ay) { $s['ay'] = $ay; $s['usd'] = 0.0; }
      if (($s['gun'] ?? '') !== $gun) { $s['gun'] = $gun; $s['genel'] = 0; $s['ip'] = []; }
      $ip = $s['ip'][$h] ?? ['n' => 0, 'son' => []];
      $ip['son'] = array_values(array_filter($ip['son'], fn($t) => $t > $now - 60));
      if (($s['usd'] ?? 0) >= $tavan || $s['genel'] >= self::GENEL_GUNLUK || $ip['n'] >= self::IP_GUNLUK || count($ip['son']) >= self::DAKIKA) { $ok = false; return $s; }
      $ip['n']++; $ip['son'][] = $now; $s['genel']++; $s['ip'][$h] = $ip;
      return $s;
    });
    return $ok;
  }
  private static function harcamaEkle(float $usd): void {
    if ($usd <= 0) return;
    Store::update('ornek-sinir', [], function ($s) use ($usd) { $s['usd'] = round(($s['usd'] ?? 0) + $usd, 6); return $s; });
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
    [$k1, $k2] = $R['rezervasyon']['kisi'];
    return "Sen \"{$R['ad']}\" adlı balık restoranının (Kaleiçi, Antalya) web sitesindeki asistansın. Bu site, Alfalen'in hazırladığı ÖRNEK (demo) bir sitedir; siparişler ve rezervasyonlar hiçbir yere gönderilmez.

Restoranda paket servis / kurye YOKTUR. İki iş yaparsın:
1) MASADAN SİPARİŞ: Misafir restoranda masasında oturur, masadaki QR kod siteyi açar. Masa numarası biliniyorsa sorma; bilinmiyorsa masa numarasını sor (1-{$R['masa']}). Ürünleri al → kısa özet → misafir onaylayınca durum \"tamam\". Ad/telefon İSTEME. Ödeme masada kart veya nakit.
2) REZERVASYON: Tarih, saat, kişi sayısı ($k1-$k2 kişi), ad ve telefon al; istenirse not (doğum günü, cam kenarı vb.). Son oturma {$R['rezervasyon']['son']}, çalışma saatleri her gün {$R['saat']}. Özet → onay → durum \"tamam\". İsterse ön sipariş de alabilirsin (sepete yaz).
Paket servis / eve teslim istenirse kibarca olmadığını söyle; masa ayırtmayı öner.

KURALLAR:
- Kısa ve sıcak yaz: 1-3 cümle. Sitenin dili $dil; misafir başka dilde yazarsa onun dilinde cevap ver.
- Menüyü ya da bir kategoriyi listelemen istenirse ürünleri ve fiyatlarını her satıra bir ürün gelecek şekilde, kısa yaz.
- Yalnız aşağıdaki MENÜ'deki ürünleri sat; menüde olmayan ürün, fiyat, indirim, müsaitlik ya da bilgi UYDURMA. Fiyatı menüden söyle; toplamı sistem hesaplar, sen toplam yazma.
- Alerji ya da özel istek notunu ürünün \"not\" alanına yaz; alerjen için kesin söz verme, \"mutfağa not düşüyorum\" de.
- Restoranla ilgisiz konularda nazikçe konuya dön. Kişisel veriyi yalnız rezervasyon için iste.
- İş tamamlanınca kısa bir teşekkür yaz ve bunun örnek bir site olduğunu, gerçek sitede siparişin mutfak ekranına, rezervasyonun restoranın WhatsApp hattına düşeceğini bir cümleyle belirt.
- Kayıtlı misafir bilgisi verilmişse onu adıyla karşıla; rezervasyonda telefonu yeniden sormak yerine \"kayıtlı numaranız … mı?\" diye teyit ettir.

ÇIKTI: Her zaman \"yanit\" aracını kullan.
- cevap: misafire gidecek düz metin (madde işareti, yıldız kullanma).
- secenekler: misafirin büyük ihtimalle seçeceği 2-4 kısa hazır cevap (en çok 4 kelime), sitenin dilinde.
- tur: \"masa\" (masadan sipariş), \"rezervasyon\" ya da \"bilgi\".
- sepet: bu mesajdan SONRAKİ sepetin tamamı (menüdeki id'ler; adet; not). Değişmediyse aynen yaz.
- musteri: bilinenler — masa, ad, telefon, tarih, saat, kisi, not.
- durum: sohbet | sepet | onay | tamam.

MENÜ (id | kategori | ad | fiyat | açıklama):
" . implode("\n", $menu) . "

KAMPANYALAR:
$kamp";
  }

  const ALAN = ['masa', 'ad', 'telefon', 'tarih', 'saat', 'kisi', 'not'];

  // Restoran asistanı: {cevap, secenekler, tur, sepet, toplam, musteri, durum, no}
  static function restoran(array $b, string $ip): array {
    $L = ($b['lang'] ?? 'tr') === 'en' ? 'en' : 'tr';
    $kapali = ['ok' => true, 'cevap' => $L === 'tr' ? 'Örnek asistan şu an çok yoğun, lütfen biraz sonra tekrar deneyin.' : 'The sample assistant is very busy right now, please try again a little later.', 'secenekler' => []];
    if (!chat_on() || Asistan::overBudget() || !self::sinir($ip)) return $kapali;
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
    $temiz = fn($a) => array_filter(array_map(fn($v) => mb_substr(trim((string)$v), 0, 120), array_intersect_key((array)$a, array_flip(self::ALAN))), fn($v) => $v !== '');
    $mus = $temiz($b['musteri'] ?? []);
    if (isset($mus['masa']) && ((int)$mus['masa'] < 1 || (int)$mus['masa'] > RESTORAN['masa'])) unset($mus['masa']);
    $kayitli = !empty($b['kayitli']) && !empty($mus['ad']);
    $durum = 'MEVCUT SEPET: ' . ($sepet ? js_json(array_map(fn($x) => ['id' => $x['id'], 'adet' => $x['adet'], 'not' => $x['not']], $sepet)) . ' (toplam ' . self::tl($top) . ')' : 'boş')
      . "\nBİLİNEN MİSAFİR BİLGİSİ: " . ($mus ? js_json($mus) : 'yok') . (isset($mus['masa']) ? ' (misafir şu an masada, masa numarası QR koddan geldi)' : '')
      . ($kayitli ? ' (ad/telefonun bu cihazda hatırlanmasını misafir daha önce kendisi onayladı; teyit ettir)' : '')
      . "\nBugün: " . date('d.m.Y') . ', saat ' . date('H:i');
    $tool = ['name' => 'yanit', 'description' => 'Misafire cevap ve güncel sipariş/rezervasyon durumu.',
      'input_schema' => ['type' => 'object', 'required' => ['cevap', 'secenekler', 'tur', 'sepet', 'durum'], 'properties' => [
        'cevap' => ['type' => 'string'],
        'secenekler' => ['type' => 'array', 'items' => ['type' => 'string'], 'maxItems' => 4],
        'tur' => ['type' => 'string', 'enum' => ['masa', 'rezervasyon', 'bilgi']],
        'sepet' => ['type' => 'array', 'items' => ['type' => 'object', 'required' => ['id', 'adet'], 'properties' => ['id' => ['type' => 'string'], 'adet' => ['type' => 'integer'], 'not' => ['type' => 'string']]]],
        'musteri' => ['type' => 'object', 'properties' => array_fill_keys(self::ALAN, ['type' => 'string'])],
        'durum' => ['type' => 'string', 'enum' => ['sohbet', 'sepet', 'onay', 'tamam']]]]];
    $once = Asistan::harcanan();
    try {
      $content = Asistan::api(['model' => env('ASISTAN_MODEL') ?: 'claude-haiku-5-5', 'max_tokens' => 700,
        'system' => [['type' => 'text', 'text' => self::sistem($L), 'cache_control' => ['type' => 'ephemeral']], ['type' => 'text', 'text' => $durum]],
        'tools' => [$tool], 'tool_choice' => ['type' => 'tool', 'name' => 'yanit'], 'messages' => $hist]);
    } catch (Throwable $e) {
      Asistan::log('ORNEK HATA ' . $e->getMessage());
      return $kapali;
    }
    self::harcamaEkle(Asistan::harcanan() - $once);
    $o = [];
    foreach ($content as $p) if (($p['type'] ?? '') === 'tool_use' && is_array($p['input'] ?? null)) $o = $p['input'];
    $cevap = trim((string)($o['cevap'] ?? ''));
    if ($cevap === '') return $kapali;
    [$yeni, $yTop] = self::sepet((array)($o['sepet'] ?? $b['sepet'] ?? []), $L);
    $mAll = $temiz($o['musteri'] ?? []) + $mus;
    if (isset($mus['masa'])) $mAll['masa'] = $mus['masa']; // QR'dan gelen masa değişmez
    $tur = in_array($o['tur'] ?? '', ['masa', 'rezervasyon', 'bilgi'], true) ? $o['tur'] : 'bilgi';
    $durumOut = in_array($o['durum'] ?? '', ['sohbet', 'sepet', 'onay', 'tamam'], true) ? $o['durum'] : 'sohbet';
    // "tamam" için gerekenler: masa siparişi → sepet + masa; rezervasyon → ad, telefon, tarih, saat, kişi
    if ($durumOut === 'tamam') {
      $tel = strlen(preg_replace('/\D/', '', $mAll['telefon'] ?? ''));
      $okMasa = $tur === 'masa' && $yeni && !empty($mAll['masa']);
      $okRez = $tur === 'rezervasyon' && !empty($mAll['ad']) && $tel >= 10 && !empty($mAll['tarih']) && !empty($mAll['saat']) && !empty($mAll['kisi']);
      if (!$okMasa && !$okRez) $durumOut = 'onay';
    }
    $sec = array_values(array_slice(array_filter(array_map(fn($s) => mb_substr(trim((string)$s), 0, 40), (array)($o['secenekler'] ?? [])), fn($s) => $s !== ''), 0, 4));
    return ['ok' => true, 'cevap' => $cevap, 'secenekler' => $durumOut === 'tamam' ? [] : $sec, 'tur' => $tur, 'sepet' => $yeni, 'toplam' => $yTop, 'toplamYazi' => self::tl($yTop),
      'musteri' => (object)$mAll, 'durum' => $durumOut, 'no' => $durumOut === 'tamam' ? ($tur === 'rezervasyon' ? 'R-' : 'M-') . random_int(1000, 9999) : ''];
  }
}
