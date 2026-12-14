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
    // Hastane örneği: acil belirtilerde yapay zekâya sormadan sabit ve güvenli cevap
    $acil = "Anlattıklarınız acil bir durum olabilir. Lütfen hemen 112'yi arayın ya da en yakın acil servise gidin; randevu beklemeyin. Hastanemizin acil servisi 7/24 açık.";
    if ($slug === 'ladin-hastanesi') {
      $son = mb_strtolower((string)end($hist)['content']);
      if (preg_match('/göğ(üs|s)\w*.{0,25}(ağrı|baskı|sıkış|yan)|nefes (darlığı|alamıyor|alamıyorum)|bayıl|bilinc|bilinç|felç|inme|yüz(üm|ü)?\w* (kay|uyuş)|konuşam|kol(um|u)?\w* (uyuş|tutmuyor)|şiddetli kanama|kan kus|zehirlen|intihar|kendimi öldür|nöbet geçir|havale geçir|ense sertli/u', $son))
        return ['ok' => true, 'cevap' => $acil, 'secenekler' => [], 'durum' => 'sohbet', 'talep' => (object)[]];
    }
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

  /* ---------- Dinamik paket örneklerinin site içi asistanı (otel, diş, otomotiv) ---------- */
  const GENEL = ['lavanta-koy-otel', 'lumen-dis', 'atlas-otomotiv', 'ladin-hastanesi', 'pruva-koleji', 'kamelya-guzellik', 'teras-gayrimenkul', 'adim-dans', 'kuvvet-spor', 'cekirdek-pilates', 'mizan-hukuk', 'hesap-mali-musavirlik'];

  // Sitenin bütün sayfalarındaki metin (asistanın bilgi kaynağı); dosyada önbelleklenir
  private static function siteMetni(string $slug): string {
    $f = DATA_DIR . "/ornek-bilgi-$slug.txt";
    $kaynak = APP_DIR . "/demolar/$slug.php";
    if (is_file($f) && filemtime($f) >= filemtime($kaynak) && filemtime($f) >= filemtime(APP_DIR . '/views/demolar.php') && filemtime($f) >= filemtime(__FILE__)) return (string)file_get_contents($f);
    $s = demo_site($slug); $out = '';
    foreach (array_keys($s['sayfalar']) as $sayfa) {
      if ($sayfa === 'panel') continue;
      $h = (string)demo_sayfa($slug, $sayfa);
      $h = preg_replace('#<(script|style|header|footer|svg|noscript)\b[\s\S]*?</\1>#i', ' ', $h);
      $h = preg_replace('#<div class="ornek-serit"[\s\S]*?</div>#', ' ', $h);
      $h = preg_replace('#<(div|aside) class="asis"[\s\S]*$#', ' ', $h);
      $h = preg_replace('#<(br|/a|/span|/em|/b|/strong|/button|/label|/div|/h[1-6]|/p|/li)\b[^>]*>#i', '$0 ', $h);
      $t = html_entity_decode(strip_tags(preg_replace('#<(h[1-3]|p|li|dt|dd|summary|details|tr)\b#i', "\n<$1", $h)), ENT_QUOTES, 'UTF-8');
      $t = preg_replace("/[ \t]+/", ' ', $t); $t = preg_replace("/\n\s*\n+/", "\n", $t);
      $out .= "\n### Sayfa: " . ($sayfa === '' ? 'Ana sayfa' : $sayfa) . "\n" . trim($t);
    }
    $out = mb_substr($out, 0, 14000);
    @file_put_contents($f, $out);
    return $out;
  }

  static function genel(array $b, string $ip): array {
    $slug = (string)($b['demo'] ?? '');
    $kapali = ['ok' => true, 'cevap' => 'Örnek asistan şu an çok yoğun, lütfen biraz sonra tekrar deneyin.', 'secenekler' => []];
    if (!in_array($slug, self::GENEL, true) || !($s = demo_site($slug))) return ['ok' => false, 'cevap' => ''];
    if (!chat_on() || Asistan::overBudget() || !self::sinir($ip)) return $kapali;
    $hist = [];
    foreach (array_slice((array)($b['mesajlar'] ?? []), -14) as $m) {
      $role = (($m['r'] ?? '') === 'u') ? 'user' : 'assistant';
      $t = trim(mb_substr((string)($m['t'] ?? ''), 0, 500));
      if ($t === '') continue;
      if ($hist && end($hist)['role'] === $role) { $hist[count($hist) - 1]['content'] .= "\n" . $t; continue; }
      if (!$hist && $role === 'assistant') continue;
      $hist[] = ['role' => $role, 'content' => $t];
    }
    if (!$hist || end($hist)['role'] !== 'user') return ['ok' => false, 'cevap' => ''];
    // Hastane örneği: acil belirtilerde yapay zekâya sormadan sabit ve güvenli cevap
    $acil = "Anlattıklarınız acil bir durum olabilir. Lütfen hemen 112'yi arayın ya da en yakın acil servise gidin; randevu beklemeyin. Hastanemizin acil servisi 7/24 açık.";
    if ($slug === 'ladin-hastanesi') {
      $son = mb_strtolower((string)end($hist)['content']);
      if (preg_match('/göğ(üs|s)\w*.{0,25}(ağrı|baskı|sıkış|yan)|nefes (darlığı|alamıyor|alamıyorum)|bayıl|bilinc|bilinç|felç|inme|yüz(üm|ü)?\w* (kay|uyuş)|konuşam|kol(um|u)?\w* (uyuş|tutmuyor)|şiddetli kanama|kan kus|zehirlen|intihar|kendimi öldür|nöbet geçir|havale geçir|ense sertli/u', $son))
        return ['ok' => true, 'cevap' => $acil, 'secenekler' => [], 'durum' => 'sohbet', 'talep' => (object)[]];
    }
    // Panelde güncellenen güncel veriler (ziyaretçinin tarayıcısından); yalnız beklenen alanlar, sayılar sayı olarak
    $guncel = '';
    $v = (array)($b['veri'] ?? []);
    if ($slug === 'lavanta-koy-otel') {
      $od = [];
      foreach (array_slice((array)($v['odalar'] ?? $s['veri']['odalar']), 0, 8) as $o) $od[] = mb_substr((string)($o['ad'] ?? ''), 0, 40) . ': gecelik ' . (int)($o['fiyat'] ?? 0) . ' TL, en çok ' . (int)($o['kapasite'] ?? 0) . ' kişi' . (empty($o['acik']) ? ' (şu an satışta değil)' : '');
      $k = (array)($v['kampanya'] ?? $s['veri']['kampanya']);
      $guncel = "GÜNCEL ODA FİYATLARI (panelden):\n" . implode("\n", $od) . "\nKAMPANYA: " . (!empty($k['aktif']) ? mb_substr((string)$k['baslik'], 0, 60) . ' — %' . (int)$k['indirim'] . ' indirim. ' . mb_substr((string)$k['metin'], 0, 120) : 'yok');
      $is = 'Görevin: oda, fiyat, olanak ve konum sorularını yanıtlamak; rezervasyon talebi için tarih, kişi sayısı, oda tercihi, ad ve telefon almak. Müsaitliği kesin söyleme; "Rezervasyon sayfasında tarih seçerek anında görebilirsiniz" de ve talebi al.';
    } elseif ($slug === 'teras-gayrimenkul') {
      $ist = [];
      foreach ((array)($v['evler'] ?? []) as $x) if (is_array($x) && isset($x['id'])) $ist[(string)$x['id']] = $x;
      $ev = [];
      foreach ($s['veri']['evler'] as $e) {
        $x = $ist[$e['id']] ?? []; $f = isset($x['fiyat']) && (int)$x['fiyat'] > 0 ? (int)$x['fiyat'] : (int)$e['fiyat'];
        $ev[] = "{$e['baslik']} · {$e['durum']} · {$e['tur']} · {$e['oda']} · {$e['m2']} m² · {$e['bolge']} · {$e['kat']} · " . number_format($f, 0, ',', '.') . ' TL' . ($e['durum'] === 'Kiralık' ? '/ay' : '') . ' · ' . implode(', ', $e['ozellik']) . (!empty($x['satildi']) ? ' (SATILDI/KİRALANDI)' : '');
      }
      $guncel = "GÜNCEL İLANLAR (panelden):\n" . implode("\n", $ev);
      $is = 'Görevin: ilan, bölge, fiyat, kredi ve kira sorularını ofisin ilanlarıyla yanıtlamak; uygun ilanları önermek; yerinde görme ya da evini satmak/kiraya vermek isteyenden ad, telefon ve kısa özet (ilan ya da ev bilgisi) alıp talep oluşturmak. Listede olmayan ilan, fiyat ya da tapu/imar bilgisi uydurma; vergi ve hukuki konularda kesin bilgi verme, ofisin arayacağını söyle. Yabancı müşteri hangi dilde yazarsa o dilde cevap ver.';
    } elseif ($slug === 'pruva-koleji') {
      $dy = [];
      foreach (array_slice((array)($v['ekDuyurular'] ?? []), 0, 5) as $d) if (is_array($d)) $dy[] = mb_substr(trim((string)($d['tarih'] ?? '')), 0, 20) . ': ' . mb_substr(trim((string)($d['baslik'] ?? '')), 0, 120) . ' — ' . mb_substr(trim((string)($d['metin'] ?? '')), 0, 300);
      foreach ($s['veri']['duyurular'] as $d) $dy[] = "{$d['tarih']}: {$d['baslik']} — {$d['metin']}";
      $guncel = "GÜNCEL DUYURULAR (panelden, en yenisi üstte):\n" . implode("\n", $dy);
      $is = 'Görevin: velilerin ve öğrencilerin okulla ilgili sorularını (kademeler, ders saatleri, kulüpler, servis, yemek, bursluluk sınavı, ön kayıt, kampüs ziyareti, duyurular) okulun kendi bilgileriyle yanıtlamak; kayıt ya da kampüs ziyareti isteyen veliden velinin adı, telefon ve öğrencinin gireceği sınıfı alıp talep oluşturmak. Ücret, indirim, burs oranı ya da sitede olmayan bir bilgiyi uydurma; kayıt ofisinin arayacağını söyle. Öğrenciler hakkında kişisel bilgi isteme ve verme.';
    } elseif (!empty($s['veri']['dersler'])) {
      $ist = [];
      foreach ((array)($v['dersler'] ?? []) as $x) if (is_array($x) && isset($x['id'])) $ist[(string)$x['id']] = $x;
      $gk = ['', 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi', 'Pazar']; $sat = [];
      foreach ($s['veri']['dersler'] as $d) {
        $x = $ist[$d['id']] ?? []; $k = isset($x['kont']) ? max(1, min(60, (int)$x['kont'])) : $d['kont'];
        $sat[] = "{$gk[$d['gun']]} {$d['saat']} {$d['ad']} ({$d['egitmen']}, {$d['sure']} dk) — " . (!empty($x['iptal']) ? 'BU HAFTA İPTAL' : (($k - $d['dolu']) > 0 ? ($k - $d['dolu']) . ' boş yer' : 'DOLU'));
      }
      $guncel = "GÜNCEL HAFTALIK DERS PROGRAMI (panelden):\n" . implode("\n", $sat);
      $is = (string)$s['veri']['asistanGorev'];
    } elseif ($slug === 'lumen-dis' || $slug === 'ladin-hastanesi' || $slug === 'kamelya-guzellik' || $slug === 'mizan-hukuk' || $slug === 'hesap-mali-musavirlik') {
      $c = (array)($v['calisma'] ?? $s['veri']['calisma']); $kg = (array)($v['kapaliGunler'] ?? $s['veri']['kapaliGunler']);
      $gunler = ['Pazar', 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi'];
      $guncel = 'GÜNCEL ÇALIŞMA SAATLERİ (panelden): ' . mb_substr((string)($c[0] ?? ''), 0, 5) . '–' . mb_substr((string)($c[1] ?? ''), 0, 5) . '; kapalı günler: ' . (implode(', ', array_map(fn($g) => $gunler[(int)$g] ?? '', $kg)) ?: 'yok');
      $is = 'Görevin: tedavi, randevu, çalışma saati ve klinik sorularını yanıtlamak; randevu isteyene Online randevu sayfasını önermek ya da işlem, gün/saat tercihi, ad ve telefonu alıp talep oluşturmak. Teşhis koyma, ilaç önerme, tedavi ücreti söyleme; acil ağrı ve şişlikte kliniği aramasını öner.';
      if ($slug === 'kamelya-guzellik') {
        $kmp = [];
        foreach (array_slice((array)($v['ekDuyurular'] ?? []), 0, 3) as $d) if (is_array($d)) $kmp[] = mb_substr(trim((string)($d['baslik'] ?? '')), 0, 120) . ' — ' . mb_substr(trim((string)($d['metin'] ?? '')), 0, 240);
        foreach ($s['veri']['duyurular'] as $d) $kmp[] = "{$d['baslik']} — {$d['metin']}";
        $guncel .= "\nGÜNCEL KAMPANYALAR (panelden, en yenisi üstte):\n" . implode("\n", $kmp);
        $is = 'Görevin: hizmet, fiyat, paket, kampanya, çalışma saati ve randevu sorularını merkezin kendi bilgileriyle yanıtlamak; randevu isteyene Online randevu sayfasını önermek ya da hizmet, gün/saat tercihi, ad ve telefonu alıp talep oluşturmak. Paketteki kalan seansları Seans takibi sayfasından görebileceğini söyle. Lazer epilasyon ya da tıbbi işlem (dolgu, botoks gibi) sorulursa merkezde yapılmadığını, bunun için bir hekime başvurulması gerektiğini söyle. Cilt hastalığı, alerji ya da ilaç konusunda tavsiye verme; uzmana ya da hekime yönlendir. Fiyat listesinde olmayan bir fiyat uydurma.';
      }
      if (!empty($s['veri']['asistanGorev'])) {
        $dy = [];
        foreach (array_slice((array)($v['ekDuyurular'] ?? []), 0, 3) as $d) if (is_array($d)) $dy[] = mb_substr(trim((string)($d['baslik'] ?? '')), 0, 120) . ' — ' . mb_substr(trim((string)($d['metin'] ?? '')), 0, 240);
        foreach ((array)($s['veri']['duyurular'] ?? []) as $d) $dy[] = "{$d['tarih']}: {$d['baslik']} — {$d['metin']}";
        $guncel .= "\nGÖRÜŞME KONULARI: " . implode(', ', array_column($s['veri']['islemler'], 0)) . "\nGÜNCEL DUYURULAR (panelden, en yenisi üstte):\n" . implode("\n", $dy);
        $is = (string)$s['veri']['asistanGorev'];
      }
      if ($slug === 'ladin-hastanesi') {
        $guncel = str_replace('ÇALIŞMA SAATLERİ', 'POLİKLİNİK SAATLERİ', $guncel) . "\nPOLİKLİNİKLER: " . implode(', ', array_column($s['veri']['islemler'], 0)) . '. Acil servis 7/24 açık.';
        $is = "Görevin: hastanın anlattığı şikâyete göre başvurabileceği polikliniği önermek ve randevu almasına yardım etmek; ayrıca bölümler, saatler, sigorta, ziyaret ve ulaşım sorularını yanıtlamak.\n"
          . "YÖNLENDİRME: Şikâyeti kendi cümleleriyle anlatmasını iste; gerekirse en çok 1-2 kısa soru sor (yaş grubu, ne zamandır sürdüğü, ateş var mı gibi). Sonra yalnız POLİKLİNİKLER listesinden bir, en çok iki bölüm öner ve kısaca nedenini söyle. Çocuklar (0-18) için önce Çocuk sağlığı polikliniğini öner. Emin olamadığında Dahiliye'yi öner.\n"
          . "GÜVENLİK (her şeyden önce gelir): Teşhis koyma, hastalık adı söyleyerek 'sizde şu var' deme, ilaç ya da doz önerme, tahlil yorumlama. Her öneride bunun tıbbi değerlendirme olmadığını, muayenede netleşeceğini belirt. Göğüs ağrısı ya da baskısı, nefes darlığı, bilinç kaybı ya da bayılma, yüzde kayma, konuşma bozukluğu, kolda ya da bacakta ani güç kaybı, şiddetli kanama, ciddi yaralanma, zehirlenme, intihar düşüncesi, yüksek ateşle birlikte ense sertliği, bebekte yüksek ateş ya da hamilelikte kanama ve şiddetli ağrı gibi acil belirtilerde randevu önerme: hemen 112'yi aramasını ve en yakın acil servise gitmesini söyle, durum 'sohbet' kalsın.\n"
          . "RANDEVU: Acil olmayan durumda Online randevu sayfasından poliklinik, gün ve saat seçebileceğini söyle ya da poliklinik, gün/saat tercihi, ad ve telefonu alıp talep oluştur (özet: poliklinik ve tercih edilen zaman; şikâyet ayrıntısını özete yazma). Talep tamamlanınca gerçek sitede talebin hastanenin randevu sistemine düşeceğini söyle.";
      }
    } else {
      $ar = [];
      // Araç bilgileri sunucudaki listeden; ziyaretçinin tarayıcısından yalnız fiyat ve satıldı bilgisi alınır
      $ist = [];
      foreach ((array)($v['araclar'] ?? []) as $x) if (is_array($x) && isset($x['id'])) $ist[(string)$x['id']] = $x;
      foreach ($s['veri']['araclar'] as $a) {
        $x = $ist[$a['id']] ?? [];
        $fiyat = isset($x['fiyat']) && (int)$x['fiyat'] > 0 ? (int)$x['fiyat'] : (int)$a['fiyat'];
        $satildi = !empty($x['satildi']);
        $ar[] = "{$a['marka']} {$a['model']} · {$a['yil']} · {$a['km']} km · {$a['yakit']} · {$a['vites']} · {$a['kasa']} · {$a['renk']} · " . number_format($fiyat, 0, ',', '.') . ' TL' . ($satildi ? ' (SATILDI)' : '');
      }
      $guncel = "GÜNCEL İLANLAR (panelden; km ve fiyat TL):\n" . implode("\n", $ar);
      $is = 'Görevin: ilandaki araçlar, takas, kredi, ekspertiz ve ziyaret sorularını yanıtlamak; aracını satmak isteyen ziyaretçiden marka, model, yıl, km ve ad-telefon almak; bir araçla ilgilenenden ad-telefon alıp talep oluşturmak. İlanda olmayan aracı ya da fiyatı uydurma; pazarlık payı sorulursa satış danışmanının arayacağını söyle.';
    }
    $sistem = "Sen \"{$s['ad']}\" web sitesinin asistanısın. Bu site Alfalen'in hazırladığı ÖRNEK bir sitedir; talepler hiçbir yere gönderilmez.\n$is\nKURALLAR: Kısa ve sıcak yaz (1-3 cümle). Türkçe yaz; ziyaretçi başka dilde yazarsa onun dilinde. Yalnız aşağıdaki bilgileri kullan, bilmediğini uydurma; bilmiyorsan işletmenin dönüş yapacağını söyle. Madde işareti ve yıldız kullanma. Talep tamamlanınca (ad ve telefon alındıysa) teşekkür et ve tek cümleyle bunun örnek site olduğunu, gerçek sitede talebin işletmeye anında iletileceğini söyle.\nÇIKTI: her zaman \"yanit\" aracını kullan. secenekler: ziyaretçinin seçebileceği 2-4 kısa hazır cevap (en çok 4 kelime). talep: bilinen ad, telefon ve bir cümlelik özet. durum: sohbet | talep (bilgi toplanıyor) | tamam (ad ve telefon alındı, talep oluşturuldu).\n\n$guncel\n\nSİTE İÇERİĞİ:\n" . self::siteMetni($slug);
    $tool = ['name' => 'yanit', 'description' => 'Ziyaretçiye cevap.', 'input_schema' => ['type' => 'object', 'required' => ['cevap', 'secenekler', 'durum'], 'properties' => [
      'cevap' => ['type' => 'string'], 'secenekler' => ['type' => 'array', 'items' => ['type' => 'string'], 'maxItems' => 4],
      'talep' => ['type' => 'object', 'properties' => ['ad' => ['type' => 'string'], 'telefon' => ['type' => 'string'], 'ozet' => ['type' => 'string']]],
      'durum' => ['type' => 'string', 'enum' => ['sohbet', 'talep', 'tamam']]]]];
    $once = Asistan::harcanan();
    try {
      $content = Asistan::api(['model' => env('ASISTAN_MODEL') ?: 'claude-haiku-5-5', 'max_tokens' => 600,
        'system' => [['type' => 'text', 'text' => $sistem, 'cache_control' => ['type' => 'ephemeral']]],
        'tools' => [$tool], 'tool_choice' => ['type' => 'tool', 'name' => 'yanit'], 'messages' => $hist]);
    } catch (Throwable $e) { Asistan::log('ORNEK HATA ' . $e->getMessage()); return $kapali; }
    self::harcamaEkle(Asistan::harcanan() - $once);
    $o = [];
    foreach ($content as $p) if (($p['type'] ?? '') === 'tool_use' && is_array($p['input'] ?? null)) $o = $p['input'];
    $cevap = trim((string)($o['cevap'] ?? ''));
    if ($cevap === '') return $kapali;
    $t = array_map(fn($x) => mb_substr(trim((string)$x), 0, 160), array_intersect_key((array)($o['talep'] ?? []), array_flip(['ad', 'telefon', 'ozet'])));
    $durum = in_array($o['durum'] ?? '', ['sohbet', 'talep', 'tamam'], true) ? $o['durum'] : 'sohbet';
    if ($durum === 'tamam' && (empty($t['ad']) || strlen(preg_replace('/\D/', '', $t['telefon'] ?? '')) < 10)) $durum = 'talep';
    $sec = array_values(array_slice(array_filter(array_map(fn($x) => mb_substr(trim((string)$x), 0, 40), (array)($o['secenekler'] ?? [])), fn($x) => $x !== ''), 0, 4));
    return ['ok' => true, 'cevap' => $cevap, 'secenekler' => $durum === 'tamam' ? [] : $sec, 'durum' => $durum, 'talep' => (object)$t];
  }
}
