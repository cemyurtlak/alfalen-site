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
// Eski kayıtlarda id olmayabilir: silme için kalıcı bir anahtar
function mesaj_anahtar(array $m): string { return (string)($m['id'] ?? '') !== '' ? (string)$m['id'] : 'k' . substr(md5(($m['at'] ?? '') . '|' . ($m['phone'] ?? '') . '|' . ($m['message'] ?? '')), 0, 12); }

// Aşama 53: /yonetim yalnız normal mesajları, /yonetim/spam spam olarak ayrılanları ve engelli adresleri gösterir
function admin_messages(bool $spamMi = false): string {
  $hepsi = array_reverse(Store::read('messages', []));
  $spamSay = count(array_filter($hepsi, fn($m) => !empty($m['spam'])));
  $list = array_filter($hepsi, fn($m) => $spamMi === !empty($m['spam']));
  $rows = '';
  foreach ($list as $m) {
    $tel = tel_intl((string)($m['phone'] ?? ''));
    $spam = !empty($m['spam']) ? '<p style="margin:.4rem 0;padding:.5rem .7rem;border-radius:8px;background:#fff3cd;color:#7a5a00;font-size:.85rem">🚫 <b>Spam olarak ayrıldı</b> (bildirim gönderilmedi, gönderen adres engellendi): ' . esc($m['spam'])
      . ' <form method="post" action="/yonetim/spam-degil" style="display:inline"><input type="hidden" name="id" value="' . esc($m['id'] ?? '') . '"><button class="btn" type="submit" style="margin-left:.4rem">Spam değil</button></form></p>' : '';
    $rows .= '<article class="msg-kart' . (!empty($m['done']) ? ' bitti' : '') . '"><header><b>' . esc($m['name'] ?? '') . '</b>' . (!empty($m['company']) ? ' · ' . esc($m['company']) : '')
      . ' · <a href="https://wa.me/' . esc($tel) . '" target="_blank" rel="noopener">' . esc($m['phone'] ?? '') . '</a><small>' . esc(date('d.m.Y H:i', strtotime((string)($m['at'] ?? '')) ?: 0)) . ' · ' . esc($m['topic'] ?? '') . '</small></header>' . $spam . '<p>' . nl2br(esc($m['message'] ?? '')) . '</p>'
      . '<form method="post" action="/yonetim/mesaj-sil" onsubmit="return confirm(\'Bu mesaj kalıcı olarak silinsin mi?\')"><input type="hidden" name="id" value="' . esc(mesaj_anahtar($m)) . '"><input type="hidden" name="geri" value="' . ($spamMi ? 'spam' : '') . '"><button class="btn btn-sil" type="submit">Sil</button></form></article>';
  }
  $alt = '<nav class="yon-alt"><a href="/yonetim"' . ($spamMi ? '' : ' aria-current="page"') . '>Gelen mesajlar (' . (count($hepsi) - $spamSay) . ')</a><a href="/yonetim/spam"' . ($spamMi ? ' aria-current="page"' : '') . '>Spam (' . $spamSay . ')</a></nav>';
  if ($spamMi) return admin_page(admin_nav('/yonetim') . '<h1>Spam</h1>' . $alt
    . '<p style="font-size:.85rem;color:#666">Spam kalkanının ayırdığı mesajlar. Gerçek bir müşteri buraya düştüyse “Spam değil” deyin; mesaj gelen mesajlara taşınır ve size bildirim gider.</p>'
    . ($spamSay ? '<form method="post" action="/yonetim/spam-temizle" onsubmit="return confirm(\'' . $spamSay . ' spam mesajın hepsi kalıcı olarak silinsin mi?\')" style="margin:0 0 1rem"><button class="btn btn-sil" type="submit">Tüm spam mesajları sil (' . $spamSay . ')</button></form>' : '')
    . ($rows ?: '<p>Spam mesaj yok.</p>') . admin_engelliler());
  $st = Asistan::status();
  $durum = '<ul class="durum"><li>WhatsApp hattı: ' . ($st['whatsapp'] ? 'bağlı' : 'ayarlı değil') . '</li><li>Yapay zekâ: ' . ($st['claude'] ? 'açık' : 'anahtar yok') . '</li><li>Bu ay asistan harcaması: $' . number_format($st['kullanim']['usd'], 2) . ' / $' . number_format($st['tavan_usd'], 2) . '</li><li>WhatsApp konuşması: ' . $st['konusma'] . '</li></ul>';
  return admin_page(admin_nav('/yonetim') . '<h1>Mesajlar</h1>' . $alt . $durum . ($rows ?: '<p>Henüz mesaj yok.</p>'));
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
  return '<nav class="yon-nav">' . $a('/yonetim', 'Mesajlar') . $a('/yonetim/isletmeler', 'İşletme bulucu') . $a('/yonetim/instagram', 'Instagram') . $a('/yonetim/ekip', 'Ekip') . '<a href="/yonetim/cikis">Çıkış</a></nav>';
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
// Sekmeler: Paylaşım takvimi (#plan, varsayılan) · Kurallar (#kurallar) · Son işlemler (#islemler)
function admin_instagram(): string {
  $d = Instagram::durum();
  $sonuc = $_SESSION['ig_sonuc'] ?? null; unset($_SESSION['ig_sonuc']);
  $tarih = fn($t) => $t ? date('d.m.Y H:i', $t) : '—';
  $h = '<ul class="durum"><li>Bağlantı: ' . ($d['on'] ? 'açık (@alfalen.web)' : 'ayarlı değil (ayarlar.env: IG_TOKEN, IG_USER_ID)') . '</li><li>Son tarama: ' . $tarih($d['son_tarama']) . '</li>'
    . ($d['token_bitis'] ? '<li>Token geçerlilik sonu: ' . $tarih($d['token_bitis']) . ' (30 günde bir kendiliğinden yenilenir)</li>' : '')
    . ($d['son_hata'] !== '' ? '<li style="color:#b00">Son hata: ' . esc($d['son_hata']) . '</li>' : '') . '</ul>';
  if ($sonuc) $h .= '<p style="padding:.5rem .7rem;border-radius:8px;background:#eef6ee">Sonuç: ' . esc(json_encode($sonuc, JSON_UNESCAPED_UNICODE)) . '</p>';
  $h .= '<form method="post" action="/yonetim/instagram/tara"><button class="btn" type="submit">Şimdi tara</button></form>';
  $k = '';
  foreach (Instagram::kurallar() as $r) $k .= '<li><b>' . esc($r['ad'] ?? '') . '</b> · kelimeler: ' . esc(implode(', ', (array)($r['kelimeler'] ?? []))) . (!empty($r['bildir']) ? ' · WhatsApp bildirimi' : '') . '<br><small style="white-space:pre-line;color:#555">' . esc((string)($r['dm'] ?? '')) . '</small></li>';
  $kurallar = '<p style="font-size:.85rem;color:#666">Kurallar app/ig-kurallar.json dosyasında. Yorumda kelime geçince kişiye DM gider (yorum başına bir kez, yorumdan sonraki 7 gün içinde) ve yorumun altına kısa cevap yazılır. Kelime ekli hâliyle de tanınır (rehberi, ayarları, fiyatı). “Rehber”, “gönder”, “link”, “ben de istiyorum” gibi genel isteklerde o gönderinin açıklamasındaki kelimenin rehberi gider.</p><ul class="durum">' . $k . '</ul>';
  $l = '';
  foreach (array_slice($d['kayit'], 0, 100) as $e) $l .= '<li>' . esc($tarih((int)$e['at'])) . ' · ' . (($e['ok'] ?? false) ? '✅' : '⚠️') . ' ' . (!empty($e['kullanici']) ? '<a href="https://instagram.com/' . esc($e['kullanici']) . '" target="_blank" rel="noopener">@' . esc($e['kullanici']) . '</a> · ' : '')
    . esc($e['kural'] ?? $e['tur'] ?? '') . ' · ' . esc($e['not'] ?? '') . (!empty($e['yorum']) ? '<br><small>“' . esc($e['yorum']) . '”</small>' : '') . '</li>';
  $islemler = $l ? '<ul class="durum">' . $l . '</ul>' : '<p>Henüz işlem yok.</p>';
  $sekmeler = '<div class="ig-sekmeler" role="tablist"><a href="#plan" role="tab" data-s="plan">Paylaşım takvimi</a><a href="#kurallar" role="tab" data-s="kurallar">Kurallar</a><a href="#islemler" role="tab" data-s="islemler">Son işlemler</a></div>'
    . '<section class="ig-sekme" id="s-plan">' . admin_ig_plan() . '</section>'
    . '<section class="ig-sekme" id="s-kurallar" hidden><h2>Kurallar</h2>' . $kurallar . '</section>'
    . '<section class="ig-sekme" id="s-islemler" hidden><h2>Son işlemler</h2>' . $islemler . '</section>';
  return admin_page(admin_nav('/yonetim/instagram') . '<h1>Instagram otomasyonu</h1>'
    . '<p style="font-size:.9rem;color:#555">Yorum → DM, DM asistanı (' . (IgDm::on() ? 'açık' : 'kapalı') . ') ve paylaşım takvimi (' . (IgYayin::on() ? 'açık' : 'kapalı') . ').</p>' . $h . $sekmeler . admin_ig_stil_js());
}

/* Paylaşım takvimi (app/ig-plan.json) */
function admin_ig_plan(): string {
  $st = IgYayin::durum(); $plan = IgYayin::plan();
  $etiket = ['yayinda' => '✅ yayında', 'atlandi' => '⏭ atlandı', 'konteyner' => '⏳ işleniyor', 'hata' => '⚠️ hata', 'gecikti' => '⏰ gecikti', 'medya-yok' => '📁 görsel yok', 'bekliyor' => '🕓 bekliyor'];
  $silinen = array_values(array_filter($plan, fn($g) => (($st[(string)$g['id']]['durum'] ?? '') === 'silindi')));
  $aktif = array_values(array_filter($plan, fn($g) => (($st[(string)$g['id']]['durum'] ?? '') !== 'silindi')));
  $s = '<h2 id="plan-baslik">Paylaşım takvimi (' . count($aktif) . ')</h2><p style="font-size:.85rem;color:#666">Zamanı gelen gönderi otomatik yayınlanır. Görsele dokununca video ve görseller tam boy açılır. Görseller git’e girmez: aşağıdan zip (içinde &lt;gönderi-kimliği&gt;/dosya) ya da gönderi seçip dosya yükleyin.</p>'
    . '<form method="post" action="/yonetim/instagram/yukle" enctype="multipart/form-data" style="display:flex;gap:.5rem;flex-wrap:wrap;align-items:center;margin:.6rem 0"><select name="id"><option value="">(zip içindeki klasörlere göre)</option>';
  foreach ($aktif as $g) $s .= '<option value="' . esc($g['id']) . '">' . esc($g['id']) . '</option>';
  $s .= '</select><input type="file" name="dosya[]" multiple accept=".zip,.jpg,.jpeg,.png,.mp4"><button class="btn" type="submit">Yükle</button></form><table class="ig-plan">';
  foreach ($aktif as $g) {
    $id = (string)$g['id']; $d = $st[$id] ?? []; $var = IgYayin::medyaVar($g);
    $du = $d['durum'] ?? ($var ? 'bekliyor' : 'medya-yok');
    if ($du === 'bekliyor' && !$var) $du = 'medya-yok';
    $dosyalar = IgYayin::dosyalar($g);
    $u = fn($f) => '/ig-medya/' . rawurlencode($id) . '/' . rawurlencode($f);
    $liste = array_map(fn($f) => ['u' => $u($f), 'v' => (bool)preg_match('/\.(mp4|mov)$/i', $f)], $dosyalar);
    $resimler = array_values(array_filter($liste, fn($x) => !$x['v']));
    $onizleme = $resimler ? $resimler[($g['tur'] ?? '') === 'reels' ? count($resimler) - 1 : 0]['u'] : '';
    $btn = fn($is, $ad, $onay = '') => '<form method="post" action="/yonetim/instagram/gonderi" style="display:inline"' . ($onay ? ' onsubmit="return confirm(\'' . esc($onay) . '\')"' : '') . '><input type="hidden" name="id" value="' . esc($id) . '"><input type="hidden" name="islem" value="' . $is . '"><button type="submit" class="ig-k' . ($is === 'sil' ? ' ig-sil' : '') . '">' . $ad . '</button></form> ';
    $acik = $liste ? ' class="ig-ac" data-m="' . esc(json_encode($liste, JSON_UNESCAPED_SLASHES)) . '" data-b="' . esc($g['baslik'] ?? $id) . '" role="button" tabindex="0"' : '';
    $kucuk = $onizleme !== '' ? '<img src="' . esc($onizleme) . '" loading="lazy" alt="">' : ($liste ? '<span class="ig-oynat">▶</span>' : '<button type="button" class="ig-bos" data-id="' . esc($id) . '" title="Bu gönderiye dosya yükle"><span>' . (($g['tur'] ?? '') === 'reels' ? '🎬' : '🖼️') . '</span>Dosya yükle</button>');
    $s .= '<tr><td class="ig-kucuk"><div' . $acik . '>' . $kucuk . (array_filter($liste, fn($x) => $x['v']) ? '<span class="ig-rozet">▶ video</span>' : (count($liste) > 1 ? '<span class="ig-rozet">' . count($liste) . '</span>' : '')) . '</div></td>'
      . '<td><b>' . esc(date('d.m.Y H:i', strtotime((string)$g['zaman']))) . '</b> · ' . esc($g['tur'] ?? '') . ' · ' . esc($g['baslik'] ?? $id) . '<br>' . ($etiket[$du] ?? esc($du))
      . (!empty($d['link']) ? ' · <a href="' . esc($d['link']) . '" target="_blank" rel="noopener">gönderi</a>' : '') . (!empty($d['hata']) ? '<br><small style="color:#b00">' . esc($d['hata']) . '</small>' : '')
      . '<details><summary>Açıklama</summary><small style="white-space:pre-line">' . esc((string)($g['aciklama'] ?? '')) . '</small></details>'
      . ($du !== 'yayinda' ? ($liste ? '<button type="button" class="ig-k ig-ac-dugme">Görüntüle</button> ' : '') . $btn('yayinla', 'Şimdi yayınla', 'Bu gönderi şimdi Instagram’da yayınlansın mı?') . ($du === 'atlandi' ? $btn('geri', 'Geri al') : $btn('atla', 'Atla'))
        . $btn('sil', 'Sil', 'Bu gönderi takvimden silinsin ve sunucudaki görsel/videoları kaldırılsın mı? Bu işlem geri alınamaz (dosyaları yeniden yüklemek gerekir).') : '') . '</td></tr>';
  }
  $s .= '</table>';
  if ($silinen) {
    $s .= '<details style="margin-top:1rem"><summary>Silinen gönderiler (' . count($silinen) . ')</summary><ul class="durum">';
    foreach ($silinen as $g) $s .= '<li>' . esc(date('d.m.Y H:i', strtotime((string)$g['zaman']))) . ' · ' . esc($g['baslik'] ?? $g['id']) . ' <form method="post" action="/yonetim/instagram/gonderi" style="display:inline"><input type="hidden" name="id" value="' . esc($g['id']) . '"><input type="hidden" name="islem" value="geri"><button type="submit" class="ig-k">Takvime geri al</button></form></li>';
    $s .= '</ul></details>';
  }
  return $s;
}

function admin_ig_stil_js(): string {
  return <<<'H'
<style>
.ig-sekmeler{display:flex;gap:.3rem;margin:1.2rem 0 .4rem;border-bottom:2px solid #e5e5ef;flex-wrap:wrap}
.ig-sekmeler a{padding:.55rem .9rem;border-radius:10px 10px 0 0;text-decoration:none;color:#555;font-weight:600;margin-bottom:-2px;border-bottom:2px solid transparent}
.ig-sekmeler a[aria-selected=true]{color:#5b2bd6;border-bottom-color:#5b2bd6;background:#f4f0ff}
.ig-plan{width:100%;border-collapse:collapse;font-size:.85rem}.ig-plan tr{border-top:1px solid #eee;vertical-align:top}.ig-plan td{padding:.45rem}
.ig-kucuk{width:84px}.ig-kucuk>div{position:relative;width:76px;min-height:40px}.ig-kucuk img{width:76px;border-radius:8px;display:block}
.ig-ac{cursor:zoom-in}.ig-rozet{position:absolute;left:4px;bottom:4px;background:rgba(0,0,0,.7);color:#fff;font-size:.65rem;padding:1px 5px;border-radius:6px}
.ig-oynat{display:flex;align-items:center;justify-content:center;width:76px;height:120px;background:#222;color:#fff;border-radius:8px;font-size:1.4rem}
.ig-bos{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;width:76px;height:120px;border:2px dashed #c9c3e0;border-radius:8px;background:#faf8ff;color:#6b5fa8;font-size:.68rem;cursor:pointer;padding:0}.ig-bos span{font-size:1.3rem}
.ig-k{font-size:.75rem;margin:.25rem .1rem 0 0}.ig-sil{color:#b00}
.ig-plan details summary{cursor:pointer;color:#666}
.ig-sekme{overflow-wrap:anywhere}
#ig-kutu{position:fixed;inset:0;background:#000;z-index:9999;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:44px 8px 12px}
#ig-kutu[hidden]{display:none}#ig-kutu .ic{max-width:100%;max-height:calc(100vh - 110px);display:flex;align-items:center;justify-content:center}
#ig-kutu img,#ig-kutu video{max-width:100%;max-height:calc(100vh - 110px);border-radius:8px;background:#000}
#ig-kutu .ust{position:absolute;top:0;left:0;right:0;background:#000;display:flex;justify-content:space-between;align-items:center;color:#fff;padding:8px 12px;font-size:.9rem;gap:8px}
#ig-kutu button{background:rgba(255,255,255,.15);color:#fff;border:0;border-radius:999px;padding:.5rem .9rem;font-size:1rem;cursor:pointer}
#ig-kutu .alt{display:flex;gap:10px;align-items:center;color:#fff;margin-top:10px;font-size:.85rem}
</style>
<div id="ig-kutu" hidden><div class="ust"><span id="ig-b"></span><span><a id="ig-tam" target="_blank" rel="noopener" style="color:#ccc;margin-right:10px">Yeni sekmede aç</a><button type="button" id="ig-kapat" aria-label="Kapat">✕</button></span></div><div class="ic" id="ig-ic"></div><div class="alt"><button type="button" id="ig-geri" aria-label="Önceki">‹</button><span id="ig-no"></span><button type="button" id="ig-ileri" aria-label="Sonraki">›</button></div></div>
<script>
(function(){
  var sek=function(){var h=(location.hash||'#plan').slice(1);if(['plan','kurallar','islemler'].indexOf(h)<0)h='plan';
    document.querySelectorAll('.ig-sekme').forEach(function(s){s.hidden=s.id!=='s-'+h});
    document.querySelectorAll('.ig-sekmeler a').forEach(function(a){a.setAttribute('aria-selected',a.dataset.s===h)});};
  window.addEventListener('hashchange',sek);sek();
  var kutu=document.getElementById('ig-kutu'),ic=document.getElementById('ig-ic'),m=[],i=0;
  function goster(){ic.innerHTML='';var x=m[i];if(!x)return;var e;
    if(x.v){e=document.createElement('video');e.src=x.u;e.controls=true;e.autoplay=true;e.playsInline=true;}
    else{e=document.createElement('img');e.src=x.u;e.alt='';}
    ic.appendChild(e);document.getElementById('ig-no').textContent=(i+1)+' / '+m.length;document.getElementById('ig-tam').href=x.u;
    document.getElementById('ig-geri').style.visibility=document.getElementById('ig-ileri').style.visibility=m.length>1?'visible':'hidden';}
  function ac(el){m=JSON.parse(el.dataset.m||'[]');i=0;document.getElementById('ig-b').textContent=el.dataset.b||'';kutu.hidden=false;document.body.style.overflow='hidden';goster();}
  function kapat(){kutu.hidden=true;ic.innerHTML='';document.body.style.overflow='';}
  document.addEventListener('click',function(e){var b=e.target.closest('.ig-bos');if(b){var f=document.querySelector('form[action="/yonetim/instagram/yukle"]');f.querySelector('select').value=b.dataset.id;f.scrollIntoView({behavior:'smooth',block:'center'});f.querySelector('input[type=file]').click();return;}
    var t=e.target.closest('.ig-ac');if(t){ac(t);return;}
    var d=e.target.closest('.ig-ac-dugme');if(d){var r=d.closest('tr').querySelector('.ig-ac');if(r)ac(r);}});
  document.addEventListener('keydown',function(e){if(kutu.hidden){if(e.key==='Enter'&&e.target.classList.contains('ig-ac'))ac(e.target);return;}
    if(e.key==='Escape')kapat();if(e.key==='ArrowRight'){i=(i+1)%m.length;goster();}if(e.key==='ArrowLeft'){i=(i-1+m.length)%m.length;goster();}});
  document.getElementById('ig-kapat').onclick=kapat;kutu.addEventListener('click',function(e){if(e.target===kutu)kapat();});
  document.getElementById('ig-ileri').onclick=function(){i=(i+1)%m.length;goster();};
  document.getElementById('ig-geri').onclick=function(){i=(i-1+m.length)%m.length;goster();};
})();
</script>
H;
}

/* ---------- Yapay zekâ ekibi: sabah toplantısı (/yonetim/ekip, Aşama 55) ---------- */
function admin_ekip(bool $yenile = false): string {
  $t = Ekip::toplanti($yenile);
  $sonuc = $_SESSION['ekip_sonuc'] ?? null; unset($_SESSION['ekip_sonuc']);
  $an = $t['analist']; $d = $t['dagitici']; $y = $t['yorumcu']; $tr = $t['trend'];
  $f = fn($n) => number_format((int)$n, 0, ',', '.');
  $isaret = fn($a, $b) => $b === null ? '' : ' <small class="' . ($a - $b >= 0 ? 'art' : 'eks') . '">' . ($a - $b >= 0 ? '+' : '') . ($a - $b) . '</small>';
  $kart = fn($ikon, $ad, $gorev, $ic) => '<section class="ajan"><header><span class="ajan-ikon">' . $ikon . '</span><div><b>' . $ad . '</b><small>' . $gorev . '</small></div></header>' . $ic . '</section>';

  // Analist
  $ai = '';
  if (!empty($an['hata'])) $ai .= '<p class="uyari hata">Instagram okunamadı: ' . esc($an['hata']) . '</p>';
  if (isset($an['takipci'])) $ai .= '<div class="rakamlar"><div><b>' . $f($an['takipci']) . $isaret($an['takipci'], $an['takipci_dun'] ?? null) . '</b><small>takipçi (düne göre)</small></div><div><b>'
    . (isset($an['takipci_7g']) && $an['takipci_7g'] !== null ? (($an['takipci'] - $an['takipci_7g']) >= 0 ? '+' : '') . ($an['takipci'] - $an['takipci_7g']) : '—') . '</b><small>7 günde</small></div><div><b>' . $f($an['gonderi_sayisi'] ?? 0) . '</b><small>gönderi</small></div></div>';
  if (!empty($an['izin_hatasi'])) $ai .= '<p class="uyari">Erişim/kaydetme istatistikleri okunamadı (Instagram bağlantısında istatistik izni yok olabilir): ' . esc(mb_substr($an['izin_hatasi'], 0, 160)) . '. Şimdilik beğeni ve yorum sayıları gösteriliyor.</p>';
  $satir = '';
  foreach (array_slice((array)($an['gonderiler'] ?? []), 0, 8) as $g) $satir .= '<tr><td><a href="' . esc($g['link']) . '" target="_blank" rel="noopener">' . esc($g['baslik'] ?: '(açıklamasız)') . '</a><small>' . esc(date('d.m', $g['at'])) . ' · ' . esc(strtolower($g['tur'])) . '</small></td>'
    . '<td>' . (isset($g['reach']) ? $f($g['reach']) : '—') . '</td><td>' . (isset($g['views']) ? $f($g['views']) : '—') . '</td><td>' . $g['begeni'] . '</td><td>' . $g['yorum'] . '</td><td>' . ($g['saved'] ?? '—') . '</td><td>' . ($g['shares'] ?? '—') . '</td></tr>';
  if ($satir) $ai .= '<div class="tablo-kap"><table class="ekip-tablo"><thead><tr><th>Son gönderiler</th><th>Erişim</th><th>İzlenme</th><th>Beğeni</th><th>Yorum</th><th>Kaydetme</th><th>Paylaşım</th></tr></thead><tbody>' . $satir . '</tbody></table></div>';
  $ai .= '<p class="kucuk">Güncellendi: ' . esc(date('d.m.Y H:i', (int)($an['at'] ?? time()))) . ' · <a href="/yonetim/ekip?yenile=1">şimdi yenile</a></p>';

  // Dağıtıcı
  $di = '<div class="rakamlar"><div><b>' . count($d['son24']) . '</b><small>son 24 saatte paylaşım</small></div><div><b>' . $d['sirada'] . '</b><small>sırada</small></div><div><b>' . $d['bos_gun_7'] . '</b><small>7 günde boş gün</small></div></div><ul class="durum">';
  foreach ($d['son24'] as $x) $di .= '<li>✅ ' . ($x['link'] ? '<a href="' . esc($x['link']) . '" target="_blank" rel="noopener">' . esc($x['baslik']) . '</a>' : esc($x['baslik'])) . '</li>';
  foreach ($d['siradaki'] as $x) $di .= '<li>🕓 ' . esc(date('d.m H:i', $x['zaman'])) . ' · ' . esc($x['baslik']) . ($x['medya'] ? '' : ' <span style="color:#b42318">· görsel yok</span>') . '</li>';
  foreach ($d['sorun'] as $x) $di .= '<li style="color:#b42318">⚠️ ' . esc($x['baslik']) . ' · ' . esc($x['durum']) . ($x['hata'] ? ': ' . esc(mb_substr($x['hata'], 0, 100)) : '') . '</li>';
  $di .= '</ul>' . ($d['medya_yok'] ? '<p class="uyari">Takvimde görseli/videosu yüklenmemiş ' . $d['medya_yok'] . ' gönderi var (<a href="/yonetim/instagram#plan">Instagram → takvim</a>).</p>' : '');

  // Yorumcu
  $kl = ''; foreach (array_slice($y['kurallar'], 0, 5, true) as $k => $n) $kl .= '<li>' . esc($k) . ': ' . $n . '</li>';
  $yi = '<div class="rakamlar"><div><b>' . $y['yorum_dm'] . '</b><small>yorum → DM</small></div><div><b>' . $y['dm'] . '</b><small>DM cevabı</small></div><div><b>' . $y['site_mesaj'] . '</b><small>site mesajı</small></div></div>'
    . ($kl ? '<p class="kucuk">En çok istenen (son 24 saat):</p><ul class="durum">' . $kl . '</ul>' : '<p class="kucuk">Son 24 saatte anahtar kelimeli yorum yok.</p>')
    . ($y['yorum_cevap'] ? '<p class="kucuk">' . $y['yorum_cevap'] . ' soruya yorum altında cevap yazıldı.</p>' : '')
    . ($y['hata'] ? '<p class="uyari hata">' . $y['hata'] . ' işlem hatalı (<a href="/yonetim/instagram#islemler">son işlemler</a>).</p>' : '')
    . ($y['site_spam'] ? '<p class="kucuk">' . $y['site_spam'] . ' spam ayrıldı (<a href="/yonetim/spam">Spam</a>).</p>' : '');

  // Trend Avcısı
  if ($tr) {
    $ti = '<p class="kucuk">Son tarama: ' . esc(date('d.m.Y H:i', (int)$tr['at'])) . '</p><ul class="durum">';
    foreach ($tr['ozet'] as $o) $ti .= '<li>' . esc($o) . '</li>';
    $ti .= '</ul><h3 id="trend">Öneriler</h3><ol class="oneriler">';
    foreach ($tr['oneriler'] as $i => $o) {
      $dur = $o['durum'] ?? 'oneri';
      $btn = fn($v, $t2) => '<form method="post" action="/yonetim/ekip/oneri" style="display:inline"><input type="hidden" name="i" value="' . $i . '"><input type="hidden" name="d" value="' . $v . '"><button class="btn btn-kucuk' . ($dur === $v ? ' secili' : '') . '" type="submit">' . $t2 . '</button></form>';
      $ti .= '<li class="oneri-' . esc($dur) . '"><b>' . esc($o['baslik']) . '</b><small>' . esc(trim($o['format'] . ($o['kelime'] !== '' ? ' · yorum kelimesi: ' . $o['kelime'] : '') . ($o['gun'] !== '' ? ' · ' . $o['gun'] : ''), ' ·')) . '</small>'
        . ($o['kanca'] !== '' ? '<em>“' . esc($o['kanca']) . '”</em>' : '') . '<div>' . $btn('uretilecek', 'Üretilsin') . ' ' . $btn('gec', 'Geç') . ($dur !== 'oneri' ? ' ' . $btn('oneri', 'Geri al') : '') . '</div></li>';
    }
    $ti .= '</ol><p class="kucuk">“Üretilsin” işaretlediklerini sohbette söylemen yeterli; metin ve video seninle netleşmeden üretilmez.</p>';
    $ti .= '';
  } else $ti = '<p class="kucuk">Henüz rapor yok. Pazar 11:23’teki haftalık tarama bitince buraya yazacak.</p>';
  $ea = Store::read('ekip-anahtar', []);
  $ti .= '<p class="kucuk">Tarama görevinin yazma anahtarı: ' . (!empty($ea['elle']) ? 'ayarlı (' . esc(date('d.m.Y', (int)$ea['at'])) . ')' : 'ayarlanmadı') . ' · yalnız trend raporu yazabilir.</p>';

  $yorum = (string)($t['yorum'] ?? '');
  $ed = Store::read('ekip-durum', []);
  $yorumHata = (int)($ed['yorum_hata_at'] ?? 0) > (int)($ed['yorum_at'] ?? 0) - 5 && $yorum === '' ? (string)($ed['yorum_hata'] ?? '') : '';
  $ust = '<p class="kucuk">Dört ajan her sabah 09:00’dan sonra rakamları toplar ve WhatsApp’ına özet gönderir. Rakamlar yalnız gerçek kaynaklardan: Instagram, paylaşım takvimi, işlem kaydı, site mesajları ve haftalık trend raporu.</p>'
    . ($sonuc ? '<p class="uyari">' . ($sonuc['ok'] ? 'Özet WhatsApp’a gönderildi.' : 'Özet hazırlandı ama WhatsApp’a gönderilemedi (bildirim hattı).') . '</p>' : '')
    . ($yorum !== '' ? '<div class="ajan-yorum">🧠 <b>Ekibin yorumu:</b> ' . esc($yorum) . '</div>' : '')
    . ($yorumHata !== '' ? '<p class="uyari">Yapay zekâ yorumu yazılamadı: ' . esc($yorumHata) . '</p>' : '')
    . '<form method="post" action="/yonetim/ekip/sabah" onsubmit="this.querySelector(\'button\').disabled=true"><button class="btn btn-cizgi-koyu" type="submit">Toplantıyı şimdi yap ve WhatsApp’a gönder</button></form>';
  $css = '<style>.ekip-izgara{display:grid;gap:1rem;grid-template-columns:repeat(auto-fit,minmax(min(100%,420px),1fr));margin-top:1rem}.ajan{background:#fff;border:1px solid #e6e2f5;border-radius:16px;padding:1rem 1.1rem}.ajan header{display:flex;gap:.7rem;align-items:center;margin-bottom:.6rem}.ajan header small{display:block;color:#666;font-size:.8rem}.ajan-ikon{width:42px;height:42px;border-radius:50%;background:#F1EEFB;display:grid;place-items:center;font-size:1.3rem}'
    . '.rakamlar{display:flex;gap:.6rem;flex-wrap:wrap;margin:.3rem 0 .6rem}.rakamlar div{flex:1;min-width:90px;background:#f7f5fd;border-radius:10px;padding:.5rem .6rem}.rakamlar b{font-size:1.35rem;display:block}.rakamlar small{color:#666;font-size:.75rem}.art{color:#067647}.eks{color:#b42318}'
    . '.tablo-kap{overflow-x:auto}.ekip-tablo{width:100%;border-collapse:collapse;font-size:.82rem}.ekip-tablo th,.ekip-tablo td{padding:.35rem .4rem;border-bottom:1px solid #eee;text-align:right;white-space:nowrap}.ekip-tablo th:first-child,.ekip-tablo td:first-child{text-align:left;white-space:normal;min-width:160px}.ekip-tablo td small{display:block;color:#888}'
    . '.ajan-yorum{background:#fffbea;border:1px solid #f5e3a3;border-radius:12px;padding:.7rem .9rem;margin:.6rem 0}.oneriler li{margin-bottom:.7rem}.oneriler small,.oneriler em{display:block;color:#666;font-size:.82rem}.oneri-gec{opacity:.5}.oneri-uretilecek b{color:#067647}.btn-kucuk{font-size:.75rem;padding:.25rem .7rem}.btn-kucuk.secili{outline:2px solid var(--violet)}.kucuk{font-size:.82rem;color:#666}</style>';
  return admin_page(admin_nav('/yonetim/ekip') . '<h1>Sabah toplantısı</h1>' . $ust . $css . '<div class="ekip-izgara">'
    . $kart('📊', 'Analist', 'Instagram rakamları: takipçi, erişim, etkileşim', $ai)
    . $kart('📮', 'Dağıtıcı', 'Paylaşım takvimi ve otomatik yayın', $di)
    . $kart('💬', 'Yorumcu', 'Yorum → DM, DM asistanı, site mesajları (son 24 saat)', $yi)
    . $kart('🔎', 'Trend Avcısı', 'Haftalık Instagram trend taraması ve içerik önerileri', $ti)
    . '</div>');
}
