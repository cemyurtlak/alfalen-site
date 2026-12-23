<?php
// Şablon yardımcıları
function esc($s): string { return strtr((string)($s ?? ''), ['&' => '&amp;', '<' => '&lt;', '>' => '&gt;', '"' => '&quot;', "'" => '&#39;']); }
function site_url(): string {
  $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
  return rtrim(env('SITE_URL') ?: (($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost')), '/');
}
function settings(): array { return Store::read('settings', []); }
function waLink(string $phone, string $text): string { return "https://wa.me/$phone?text=" . js_uri($text); }
// WhatsApp'ta hazır açılan mesaj ziyaretçinin dilinde olur
function wa(string $text = 'Merhaba, alfalen.com sitesinden yazıyorum.'): string { return waLink(settings()['phoneIntl'] ?? '905534534321', t($text)); }
// Bir sayfanın verilen dildeki tam adresi (canonical, hreflang, site haritası)
function lurl(string $path, ?string $l = null): string { $p = I18n::prefix($path, $l ?? I18n::lang()); return site_url() . ($p === '/' ? '/' : $p); }
// İletişim formu doğrudan Cem'in WhatsApp'ına bildirim olarak gidebilir mi (bot hattı ayarlı ve bildirim numarası var)
function form_wa_on(): bool { return WhatsApp::on() && preg_replace('/\D/', '', env('ASISTAN_BILDIRIM_NUMARASI')) !== ''; }
function chat_on(): bool { return env('ANTHROPIC_API_KEY') !== '' && env('ASISTAN_KAPALI') !== '1' && env('SOHBET_KAPALI') !== '1'; }
const WA_ICON = '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3Z"/></svg>';
const IG_ICON = '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.9"/><circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="1.9"/><circle cx="17.3" cy="6.7" r="1.25" fill="currentColor"/></svg>';
const PHONE_ICON = '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" d="M6.6 3.5 9 3l1.8 4.2-2.1 1.5a11 11 0 0 0 6.6 6.6l1.5-2.1L21 15l-.5 2.4A2.5 2.5 0 0 1 18 19.5C10.5 19.5 4.5 13.5 4.5 6a2.5 2.5 0 0 1 2.1-2.5Z"/></svg>';
// Kurucunun yazılım tecrübesi: 2005'ten bu yana, her yıl kendiliğinden artar (metinlerde {YIL})
function tecrube_yili(): int { return max(21, (int)date('Y') - 2005); }
