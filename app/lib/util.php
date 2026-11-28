<?php
// Küçük yardımcılar

// encodeURIComponent karşılığı: A-Z a-z 0-9 - _ . ! ~ * ' ( ) kodlanmaz
function js_uri(string $s): string {
  return strtr(rawurlencode($s), ['%21' => '!', '%2A' => '*', '%27' => "'", '%28' => '(', '%29' => ')']);
}
// JSON.stringify karşılığı
function js_json($v): string {
  return json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_LINE_TERMINATORS);
}
function rand_hex(int $bytes): string { return bin2hex(random_bytes($bytes)); }
// Türkçe büyük/küçük harf (i/İ, ı/I)
function tr_lower(string $s): string { return mb_strtolower(strtr($s, ['I' => 'ı', 'İ' => 'i']), 'UTF-8'); }
// Telefonu uluslararası biçime çevirir: 0553… / 553… → 90553…
function tel_intl(string $t): string {
  $t = preg_replace('/\D/', '', $t);
  if (strlen($t) === 10 && $t[0] === '5') return '90' . $t;
  if (strlen($t) === 11 && $t[0] === '0') return '9' . $t;
  return $t;
}
