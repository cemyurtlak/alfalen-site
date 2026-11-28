<?php
// Çok dilli site altyapısı (Aynur Tümen sitesindeki yapının aynısı).
// Kaynak dil Türkçe: sayfalar Türkçe üretilir, diğer dillerde HTML'deki metinler app/locales/<dil>.json sözlüğünden çevrilir.
// Türkçe kök adreste (/), diğer diller /en, /ru, /de, /es, /fr, /ar altında. Tarayıcı diline göre YÖNLENDİRME YOKTUR (Balkar dersi).
const LOCALE_DIR = APP_DIR . '/locales';

final class I18n {
  const LANGS = ['tr', 'en', 'ru', 'de', 'es', 'fr', 'ar'];
  const NAMES = ['tr' => 'Türkçe', 'en' => 'English', 'ru' => 'Русский', 'de' => 'Deutsch', 'es' => 'Español', 'fr' => 'Français', 'ar' => 'العربية'];
  const OG = ['tr' => 'tr_TR', 'en' => 'en_GB', 'ru' => 'ru_RU', 'de' => 'de_DE', 'es' => 'es_ES', 'fr' => 'fr_FR', 'ar' => 'ar_AR'];
  const RTL = ['ar'];
  const WS = '[\s\x{00A0}\x{1680}\x{2000}-\x{200A}\x{2028}\x{2029}\x{202F}\x{205F}\x{3000}\x{FEFF}]';

  static string $lang = 'tr';
  static ?array $missing = null; // denetim betiği için: sözlükte bulunmayan metinler
  private static array $dicts = [];

  static function lang(): string { return self::$lang; }
  static function dir(?string $l = null): string { return in_array($l ?? self::$lang, self::RTL, true) ? 'rtl' : 'ltr'; }
  static function set(string $l): void { self::$lang = in_array($l, self::LANGS, true) ? $l : 'tr'; }

  static function norm($s): string {
    $s = preg_replace('/' . self::WS . '+/u', ' ', (string)$s);
    return preg_replace('/^' . self::WS . '+|' . self::WS . '+$/u', '', $s);
  }

  static function dict(string $l): array {
    if ($l === 'tr') return [];
    if (isset(self::$dicts[$l])) return self::$dicts[$l];
    $f = LOCALE_DIR . "/$l.json";
    $raw = is_file($f) ? (json_decode((string)file_get_contents($f), true) ?: []) : [];
    $d = [];
    foreach ($raw as $k => $v) if (is_string($v) && $v !== '' && !str_starts_with((string)$k, '//')) $d[self::norm((string)$k)] = $v;
    return self::$dicts[$l] = $d;
  }

  // Bir metni çevirir; sözlükte yoksa Türkçesini döndürür (eksikler test betiğiyle yakalanır)
  static function t($str, ?string $l = null) {
    $l ??= self::$lang;
    if ($str === null || $l === 'tr') return $str;
    $key = self::norm($str);
    if ($key === '') return $str;
    $d = self::dict($l);
    if (!isset($d[$key]) && is_array(self::$missing)) self::$missing[$key] = true;
    return $d[$key] ?? $str;
  }

  static function has(string $str, string $l): bool { return $l === 'tr' || array_key_exists(self::norm($str), self::dict($l)); }

  // ---- adresler ----
  const SKIP_PREFIX = '/^\/(css|js|images|fonts|logo-seti|api|yonetim|bilgi|favicon|site\.webmanifest|robots\.txt|sitemap\.xml)(\/|$|\.)/';
  static function prefix(string $url, ?string $l = null): string {
    $l ??= self::$lang;
    if ($l === 'tr' || !str_starts_with($url, '/') || str_starts_with($url, '//') || preg_match(self::SKIP_PREFIX, $url)) return $url;
    if ($url === '/') return "/$l";
    if (preg_match('/^\/[?#]/', $url)) return "/$l" . substr($url, 1);
    return "/$l$url";
  }
  static function splitPath(string $p): array {
    if (preg_match('/^\/(' . implode('|', array_diff(self::LANGS, ['tr'])) . ')(\/.*|$)/', $p, $m)) return [$m[1], ($m[2] ?? '') === '' ? '/' : $m[2]];
    return ['tr', $p];
  }

  // ---- HTML çevirisi ----
  static function decode(string $s): string { return html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8'); }
  static function encode(string $s): string { return strtr($s, ['&' => '&amp;', '<' => '&lt;', '>' => '&gt;']); }
  static function encodeAttr(string $s): string { return str_replace('"', '&quot;', self::encode($s)); }

  // $collect verilirse çevirmez, çevrilecek metinleri toplar (eksik çeviri denetimi için)
  static function translateHtml(string $html, ?string $l = null, ?array &$collect = null): string {
    $l ??= self::$lang;
    $collecting = is_array($collect);
    if ($l === 'tr' && !$collecting) return preg_replace('/(href|action)="@@/', '$1="', $html);
    $conv = function (string $s) use ($l, $collecting, &$collect) {
      $k = self::norm(self::decode($s));
      if ($k === '' || !preg_match('/[A-Za-zÇĞİÖŞÜçğıöşüÂâÎîÛû]/u', $k)) return null;
      if ($collecting) { $collect[$k] = true; return null; }
      $out = self::t($k, $l);
      return $out === $k ? null : $out;
    };
    $parts = preg_split('/(<script\b[\s\S]*?<\/script>|<style\b[\s\S]*?<\/style>|<!--i18n-off-->[\s\S]*?<!--i18n-on-->)/', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
    foreach ($parts as $i => &$part) {
      if ($i % 2 === 1) continue;
      $part = preg_replace_callback('/>([^<>]+)</u', function ($m) use ($conv) {
        $out = $conv($m[1]);
        if ($out === null) return $m[0];
        preg_match('/^' . self::WS . '*/u', $m[1], $lead); preg_match('/' . self::WS . '*$/u', $m[1], $trail);
        return '>' . $lead[0] . self::encode($out) . $trail[0] . '<';
      }, $part);
      $part = preg_replace_callback('/\s(alt|title|aria-label|placeholder)="([^"]*)"/u', function ($m) use ($conv) {
        $out = $conv($m[2]);
        return $out === null ? $m[0] : ' ' . $m[1] . '="' . self::encodeAttr($out) . '"';
      }, $part);
      if (!$collecting && $l !== 'tr') $part = preg_replace_callback('/\s(href|action)="(\/[^"]*)"/', fn($m) => ' ' . $m[1] . '="' . self::encodeAttr(self::prefix(self::decode($m[2]), $l)) . '"', $part);
    }
    unset($part);
    return preg_replace('/(href|action)="@@/', '$1="', implode('', $parts));
  }
}

function t($s, ?string $l = null) { return I18n::t($s, $l); }
