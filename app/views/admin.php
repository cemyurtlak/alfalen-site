<?php
// Basit yönetim sayfası: /yonetim — iletişim formu mesajları ve asistan durumu (ADMIN_PASSWORD ile)
function admin_page(string $inner): string {
  return '<!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>Yönetim | Alfalen</title><link rel="stylesheet" href="/css/site.css?v=' . asset_version() . '"></head><body class="yonetim"><main class="wrap dar">' . $inner . '</main></body></html>';
}
function admin_login(string $err = ''): string {
  $off = strlen(env('ADMIN_PASSWORD')) < 10;
  return admin_page('<h1>Yönetim</h1>' . ($off ? '<p class="uyari hata">Panel kapalı: sunucudaki app/ayarlar.env dosyasına en az 10 karakterlik ADMIN_PASSWORD yazın.</p>' : '')
    . ($err ? '<p class="uyari hata" role="alert">' . esc($err) . '</p>' : '')
    . '<form class="form" method="post" action="/yonetim/giris"><div class="alan alan-tam"><label for="sifre">Şifre</label><input id="sifre" name="sifre" type="password" autocomplete="current-password" required></div><div class="alan-tam"><button class="btn" type="submit">Giriş</button></div></form>');
}
function admin_messages(): string {
  $list = array_reverse(Store::read('messages', []));
  $st = Asistan::status();
  $rows = '';
  foreach ($list as $m) {
    $tel = tel_intl((string)($m['phone'] ?? ''));
    $spam = !empty($m['spam']) ? '<p style="margin:.4rem 0;padding:.5rem .7rem;border-radius:8px;background:#fff3cd;color:#7a5a00;font-size:.85rem">🚫 <b>Spam olarak ayrıldı</b> (bildirim gönderilmedi, gönderen adres engellendi): ' . esc($m['spam'])
      . ' <form method="post" action="/yonetim/spam-degil" style="display:inline"><input type="hidden" name="id" value="' . esc($m['id'] ?? '') . '"><button class="btn" type="submit" style="margin-left:.4rem">Spam değil</button></form></p>' : '';
    $rows .= '<article class="msg-kart' . (!empty($m['done']) || !empty($m['spam']) ? ' bitti' : '') . '"><header><b>' . esc($m['name'] ?? '') . '</b>' . (!empty($m['company']) ? ' · ' . esc($m['company']) : '')
      . ' · <a href="https://wa.me/' . esc($tel) . '" target="_blank" rel="noopener">' . esc($m['phone'] ?? '') . '</a><small>' . esc(date('d.m.Y H:i', strtotime((string)($m['at'] ?? '')) ?: 0)) . ' · ' . esc($m['topic'] ?? '') . '</small></header>' . $spam . '<p>' . nl2br(esc($m['message'] ?? '')) . '</p></article>';
  }
  $durum = '<ul class="durum"><li>WhatsApp hattı: ' . ($st['whatsapp'] ? 'bağlı' : 'ayarlı değil') . '</li><li>Yapay zekâ: ' . ($st['claude'] ? 'açık' : 'anahtar yok') . '</li><li>Bu ay asistan harcaması: $' . number_format($st['kullanim']['usd'], 2) . ' / $' . number_format($st['tavan_usd'], 2) . '</li><li>WhatsApp konuşması: ' . $st['konusma'] . '</li></ul>';
  return admin_page(admin_nav('/yonetim') . '<h1>Mesajlar</h1>' . $durum . ($rows ?: '<p>Henüz mesaj yok.</p>') . admin_engelliler());
}

// Spam kalkanının engellediği adresler (IP açık saklanmaz; özet gösterilir)
function admin_engelliler(): string {
  $l = Spam::liste();
  if (!$l) return '';
  $s = '';
  foreach ($l as $k => $e) $s .= '<li><code>' . esc(substr($k, 0, 8)) . '…</code> · ' . esc($e['son'] ?? '') . ' · ' . (int)($e['sayi'] ?? 1) . ' deneme · ' . esc(mb_substr($e['neden'] ?? '', 0, 120))
    . ' · bitiş ' . esc(date('d.m.Y', (int)($e['bitis'] ?? 0))) . ' <form method="post" action="/yonetim/engel-kaldir" style="display:inline"><input type="hidden" name="k" value="' . esc($k) . '"><button class="btn" type="submit">Kaldır</button></form></li>';
  return '<h2 id="engelliler">Engelli adresler (' . count($l) . ')</h2><p style="font-size:.85rem;color:#666">Spam gönderen adreslerden gelen form mesajları bildirim göndermeden kaydedilir, sohbet asistanı çalışmaz. Engel ' . (int)(env('SPAM_ENGEL_GUN') ?: 30) . ' gün sonra kendiliğinden kalkar.</p><ul class="durum">' . $s . '</ul>';
}

/* ---------- İşletme bulucu (/yonetim/isletmeler) ---------- */
function admin_nav(string $aktif): string {
  $a = fn($h, $t) => '<a href="' . $h . '"' . ($aktif === $h ? ' aria-current="page"' : '') . '>' . $t . '</a>';
  return '<nav class="yon-nav">' . $a('/yonetim', 'Mesajlar') . $a('/yonetim/isletmeler', 'İşletme bulucu') . $a('/yonetim/instagram', 'Instagram') . '<a href="/yonetim/cikis">Çıkış</a></nav>';
}

function admin_isletmeler(): string {
  $f = ['durum' => (string)($_GET['durum'] ?? 'hedef'), 'sektor' => (string)($_GET['sektor'] ?? ''), 'bolge' => (string)($_GET['bolge'] ?? ''), 'telli' => !empty($_GET['telli'])];
  $liste = Isletme::liste($f);
  $hepsi = Store::read('isletmeler', []);
  $say = array_count_values(array_map(fn($x) => $x['site_durum'], $hepsi));
  $k = Isletme::kullanim();
  $opt = fn(array $secenek, string $sec, string $bos) => '<option value="">' . $bos . '</option>' . implode('', array_map(fn($v, $t) => '<option value="' . esc($v) . '"' . ($sec === (string)$v ? ' selected' : '') . '>' . esc($t) . '</option>', array_keys($secenek), $secenek));
  $sektorler = Isletme::SEKTORLER;
  $bolgeler = array_combine(Isletme::BOLGELER, Isletme::BOLGELER);
  $durumlar = ['hedef' => 'Hedefler (geçilenler hariç)', 'notlu' => 'Notu olanlar'] + Isletme::DURUM_AD + ['gec' => 'Geçilenler'];
  $durumOpt = implode('', array_map(fn($v, $t) => '<option value="' . $v . '"' . ($f['durum'] === $v ? ' selected' : '') . '>' . esc($t) . '</option>', array_keys($durumlar), $durumlar)) . '<option value=""' . ($f['durum'] === '' ? ' selected' : '') . '>Tümü</option>';
  $kutular = fn(array $l, string $ad, array $secili) => implode('', array_map(fn($v, $t) => '<label class="kutu"><input type="checkbox" name="' . $ad . '" value="' . esc($v) . '"' . (in_array($v, $secili, true) ? ' checked' : '') . '> ' . esc($t) . '</label>', array_keys($l), $l));

  $satir = '';
  foreach (array_slice($liste, 0, 500) as $x) {
    $tel = $x['tel_int'] !== '' ? preg_replace('/\D/', '', $x['tel_int']) : '';
    $not = trim((string)($x['not'] ?? ''));
    $secim = '<option value="oto">Otomatik</option>' . implode('', array_map(fn($v, $t) => '<option value="' . $v . '"' . (!empty($x['elle']) && $x['site_durum'] === $v ? ' selected' : '') . '>' . esc($t) . '</option>', array_keys(Isletme::DURUM_AD), Isletme::DURUM_AD));
    $duzen = '<details class="duzen"><summary>' . ($not !== '' || !empty($x['elle']) ? 'Düzenle' : 'İşaretle') . '</summary><form data-duzen="' . esc($x['id']) . '">'
      . '<select name="site_durum">' . $secim . '</select><label class="kutu"><input type="checkbox" name="gec" value="1"' . (empty($x['gec']) ? '' : ' checked') . '> Geç (listeden çıkar)</label>'
      . '<textarea name="not" rows="3" maxlength="1000" placeholder="Not">' . esc($not) . '</textarea><button class="btn" type="submit">Kaydet</button> <span data-durum-log></span></form></details>';
    $satir .= '<tr' . (empty($x['gec']) ? '' : ' class="gecildi"') . '><td><b>' . esc($x['ad']) . '</b><small>' . esc($x['tur']) . '</small>' . ($not !== '' ? '<small class="not">' . nl2br(esc($not)) . '</small>' : '') . '</td><td>' . esc($x['bolge']) . '</td><td><span class="etiket-' . esc($x['site_durum']) . '">' . esc(Isletme::DURUM_AD[$x['site_durum']] ?? $x['site_durum']) . '</span>' . (!empty($x['elle']) ? '<small>elle işaretlendi</small>' : '')
      . ($x['site'] !== '' ? '<small><a href="' . esc($x['site']) . '" target="_blank" rel="noopener noreferrer">' . esc(mb_strimwidth(preg_replace('#^https?://(www\.)?#', '', $x['site']), 0, 40, '…')) . '</a></small>' : '') . '</td>'
      . '<td>' . ($x['tel'] !== '' ? esc($x['tel']) : '—') . '</td><td>' . ($x['puan'] === null ? '—' : esc(number_format($x['puan'], 1, ',', ''))) . '</td><td>' . (int)$x['yorum'] . '</td>'
      . '<td><a href="' . esc($x['harita']) . '" target="_blank" rel="noopener noreferrer">Harita</a></td><td>' . $duzen . '</td></tr>';
  }
  $qs = http_build_query(array_filter($f, fn($v) => $v !== '' && $v !== false));
  $durumOzet = implode(' · ', array_map(fn($d) => esc(Isletme::DURUM_AD[$d]) . ': <b>' . ($say[$d] ?? 0) . '</b>', array_keys(Isletme::DURUM_AD)));
  $anahtar = Isletme::on() ? '' : '<p class="uyari">Google anahtarı (GOOGLE_PLACES_KEY) henüz ayarlı değil; tarama çalışmaz.</p>';

  return admin_page(admin_nav('/yonetim/isletmeler') . '<h1>İşletme bulucu</h1>' . $anahtar
    . '<p class="kucuk">Toplam kayıt: <b>' . count($hepsi) . '</b> · ' . $durumOzet . '<br>Bu ay Google isteği: <b>' . $k['istek'] . '</b> / ' . Isletme::AYLIK_TAVAN . ' (ücretsiz sınırın altında tutulur; bir arama 1–3 istek harcar)</p>'
    . '<details class="tarama"' . (count($hepsi) ? '' : ' open') . '><summary>Yeni tarama</summary><form data-tara>'
    . '<fieldset><legend>Sektör</legend>' . $kutular($sektorler, 'sektor', ['otel', 'pansiyon']) . '</fieldset>'
    . '<fieldset><legend>Bölge</legend>' . $kutular($bolgeler, 'bolge', []) . '<p><button type="button" class="baglanti" data-hepsi>Hepsini seç</button></p></fieldset>'
    . '<p><button class="btn" type="submit">Taramayı başlat</button> <span data-tahmin></span></p><pre class="tara-log" data-log hidden></pre></form></details>'
    . '<p><button class="btn btn-cizgi-koyu" type="button" data-kontrol>Siteleri kontrol et (açılıyor mu?)</button> <span data-kontrol-log></span></p>'
    . '<form class="filtre" method="get" action="/yonetim/isletmeler"><select name="durum">' . $durumOpt . '</select><select name="sektor">' . $opt($sektorler, $f['sektor'], 'Tüm sektörler') . '</select><select name="bolge">' . $opt($bolgeler, $f['bolge'], 'Tüm bölgeler') . '</select>'
    . '<label class="kutu"><input type="checkbox" name="telli" value="1"' . ($f['telli'] ? ' checked' : '') . '> Telefonu olanlar</label><button class="btn" type="submit">Süz</button> <a class="btn btn-cizgi-koyu" href="/yonetim/isletmeler.csv' . ($qs ? '?' . esc($qs) : '') . '">Excel (CSV) indir</a></form>'
    . '<p class="kucuk">' . count($liste) . ' işletme' . (count($liste) > 500 ? ' (ilk 500 gösteriliyor; hepsi CSV’de)' : '') . '</p>'
    . '<div class="tablo-kap"><table class="isletme-tablo"><thead><tr><th>İşletme</th><th>Bölge</th><th>Site</th><th>Telefon</th><th>Puan</th><th>Yorum</th><th></th><th>Kontrol</th></tr></thead><tbody>' . ($satir ?: '<tr><td colspan="8">Kayıt yok.</td></tr>') . '</tbody></table></div>'
    . '<script src="/js/yonetim.js?v=' . asset_version() . '" defer></script>');
}

/* ---------- Instagram yorum → DM (/yonetim/instagram) ---------- */
function admin_instagram(): string {
  $d = Instagram::durum();
  $sonuc = $_SESSION['ig_sonuc'] ?? null; unset($_SESSION['ig_sonuc']);
  $tarih = fn($t) => $t ? date('d.m.Y H:i', $t) : '—';
  $h = '<ul class="durum"><li>Bağlantı: ' . ($d['on'] ? 'açık (@alfalen.web)' : 'ayarlı değil (ayarlar.env: IG_TOKEN, IG_USER_ID)') . '</li><li>Son tarama: ' . $tarih($d['son_tarama']) . '</li>'
    . ($d['token_bitis'] ? '<li>Token geçerlilik sonu: ' . $tarih($d['token_bitis']) . ' (30 günde bir kendiliğinden yenilenir)</li>' : '')
    . ($d['son_hata'] !== '' ? '<li style="color:#b00">Son hata: ' . esc($d['son_hata']) . '</li>' : '') . '</ul>';
  if ($sonuc) $h .= '<p style="padding:.5rem .7rem;border-radius:8px;background:#eef6ee">Tarama: ' . esc(json_encode($sonuc, JSON_UNESCAPED_UNICODE)) . '</p>';
  $h .= '<form method="post" action="/yonetim/instagram/tara"><button class="btn" type="submit">Şimdi tara</button></form>';
  $k = '';
  foreach (Instagram::kurallar() as $r) $k .= '<li><b>' . esc($r['ad'] ?? '') . '</b> · kelimeler: ' . esc(implode(', ', (array)($r['kelimeler'] ?? []))) . (!empty($r['bildir']) ? ' · WhatsApp bildirimi' : '') . '<br><small style="white-space:pre-line;color:#555">' . esc((string)($r['dm'] ?? '')) . '</small></li>';
  $h .= '<h2>Kurallar</h2><p style="font-size:.85rem;color:#666">Kurallar app/ig-kurallar.json dosyasında. Yorumda kelime geçince kişiye DM gider (yorum başına bir kez, yorumdan sonraki 7 gün içinde) ve yorumun altına kısa cevap yazılır.</p><ul class="durum">' . $k . '</ul>';
  $l = '';
  foreach (array_slice($d['kayit'], 0, 100) as $e) $l .= '<li>' . esc($tarih((int)$e['at'])) . ' · ' . (($e['ok'] ?? false) ? '✅' : '⚠️') . ' ' . (!empty($e['kullanici']) ? '<a href="https://instagram.com/' . esc($e['kullanici']) . '" target="_blank" rel="noopener">@' . esc($e['kullanici']) . '</a> · ' : '')
    . esc($e['kural'] ?? $e['tur'] ?? '') . ' · ' . esc($e['not'] ?? '') . (!empty($e['yorum']) ? '<br><small>“' . esc($e['yorum']) . '”</small>' : '') . '</li>';
  $h .= '<h2>Son işlemler</h2>' . ($l ? '<ul class="durum">' . $l . '</ul>' : '<p>Henüz işlem yok.</p>');
  $h .= admin_ig_plan();
  return admin_page(admin_nav('/yonetim/instagram') . '<h1>Instagram otomasyonu</h1>'
    . '<p style="font-size:.9rem;color:#555">Yorum → DM, DM asistanı (' . (IgDm::on() ? 'açık' : 'kapalı') . ') ve paylaşım takvimi (' . (IgYayin::on() ? 'açık' : 'kapalı') . '). <a href="#plan">Takvime git ↓</a></p>' . $h);
}

/* Paylaşım takvimi (app/ig-plan.json) */
function admin_ig_plan(): string {
  $st = IgYayin::durum(); $plan = IgYayin::plan();
  $etiket = ['yayinda' => '✅ yayında', 'atlandi' => '⏭ atlandı', 'konteyner' => '⏳ işleniyor', 'hata' => '⚠️ hata', 'gecikti' => '⏰ gecikti', 'medya-yok' => '📁 görsel yok', 'bekliyor' => '🕓 bekliyor'];
  $s = '<h2 id="plan">Paylaşım takvimi (' . count($plan) . ')</h2><p style="font-size:.85rem;color:#666">Zamanı gelen gönderi otomatik yayınlanır. Görseller git’e girmez: aşağıdan zip (içinde &lt;gönderi-kimliği&gt;/dosya) ya da gönderi seçip dosya yükleyin.</p>'
    . '<form method="post" action="/yonetim/instagram/yukle" enctype="multipart/form-data" style="display:flex;gap:.5rem;flex-wrap:wrap;align-items:center;margin:.6rem 0"><select name="id"><option value="">(zip içindeki klasörlere göre)</option>';
  foreach ($plan as $g) $s .= '<option value="' . esc($g['id']) . '">' . esc($g['id']) . '</option>';
  $s .= '</select><input type="file" name="dosya[]" multiple accept=".zip,.jpg,.jpeg,.png,.mp4"><button class="btn" type="submit">Yükle</button></form><table style="width:100%;border-collapse:collapse;font-size:.85rem">';
  foreach ($plan as $g) {
    $id = (string)$g['id']; $d = $st[$id] ?? []; $du = $d['durum'] ?? (IgYayin::medyaVar($g) ? 'bekliyor' : 'medya-yok');
    $ilk = '/ig-medya/' . rawurlencode($id) . '/' . rawurlencode((string)(($g['tur'] ?? '') === 'reels' ? ($g['kapak'] ?? '') : ((array)$g['medya'])[0]));
    $btn = fn($is, $ad) => '<form method="post" action="/yonetim/instagram/gonderi" style="display:inline"><input type="hidden" name="id" value="' . esc($id) . '"><input type="hidden" name="islem" value="' . $is . '"><button type="submit" style="font-size:.75rem">' . $ad . '</button></form> ';
    $s .= '<tr style="border-top:1px solid #eee;vertical-align:top"><td style="padding:.4rem;width:70px">' . (IgYayin::medyaVar($g) && !str_ends_with($ilk, '/') ? '<img src="' . esc($ilk) . '" style="width:64px;border-radius:6px">' : '') . '</td>'
      . '<td style="padding:.4rem"><b>' . esc(date('d.m.Y H:i', strtotime((string)$g['zaman']))) . '</b> · ' . esc($g['tur'] ?? '') . ' · ' . esc($g['baslik'] ?? $id) . '<br>' . ($etiket[$du] ?? esc($du))
      . (!empty($d['link']) ? ' · <a href="' . esc($d['link']) . '" target="_blank" rel="noopener">gönderi</a>' : '') . (!empty($d['hata']) ? '<br><small style="color:#b00">' . esc($d['hata']) . '</small>' : '')
      . '<details><summary style="cursor:pointer;color:#666">Açıklama</summary><small style="white-space:pre-line">' . esc((string)($g['aciklama'] ?? '')) . '</small></details>'
      . ($du !== 'yayinda' ? $btn('yayinla', 'Şimdi yayınla') . ($du === 'atlandi' ? $btn('geri', 'Geri al') : $btn('atla', 'Atla')) : '') . '</td></tr>';
  }
  return $s . '</table>';
}
