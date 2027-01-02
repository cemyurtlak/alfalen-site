<?php
// Instagram rehberleri (/rehber/...): @alfalen.web gönderilerinde "yorumlara X yaz" diyenlere DM'den giden sayfalar.
// 7 dilli (Aşama 25): metinler app/locales/<dil>.json sözlüğünden çevrilir; site haritasında (SITE_HARITASI) her dilde yer alır.
// Yeni rehber eklenince: REHBERLER + rehber_<slug>() + SITE_HARITASI + 6 dil çevirisi + Instagram kuralı (app/ig-kurallar.json).
// Kural: kişinin kendi başına uygulayabileceği sosyal medya yöntemi/aracı ayrıntısı verilmez (CLAUDE.md); bu rehberler web sitesi ve Google profili üzerinedir.

const REHBERLER = [
  'google' => ['Google’da “yakınımdaki” aramalarında öne çıkmanın 7 adımı', 'İşletmenizin Google Haritalar ve “yakınımdaki” aramalarında daha görünür olması için 7 adım: İşletme Profili, kategori, yorumlar, fotoğraflar ve web sitesi bağlantısı.'],
  'asistan' => ['Yapay zekâ asistanını kendiniz deneyin', 'Gece 03:00’te bile müşteriye cevap veren yapay zekâ asistanını örnek sitelerde kendiniz deneyin: otel, restoran, diş kliniği ve oto galeri.'],
  'kontrol-listesi' => ['Web sitesi kontrol listesi: müşteri kaçıran 25 nokta', 'Sitenizi 5 dakikada kendiniz kontrol edin: hız, telefon görünümü, güven, iletişim ve Google için 25 maddelik kontrol listesi.'],
  'whatsapp-ile-guncelle' => ['WhatsApp’tan tek mesajla web sitesini güncellemek', 'Panel açmadan, WhatsApp’a yazdığınız bir mesajla sitenizdeki etkinlik, fiyat, kampanya ya da çalışma saatini güncellemenin nasıl çalıştığı.'],
  'google-yorumlari' => ['Google yorumlarını artırmanın 7 yolu', 'Memnun müşterilerin çoğu yorum yazmaz, çünkü kimse istemez. Google’da daha çok ve güncel yorum almak için kısa bağlantı, doğru zaman, QR kod ve cevaplama düzeni.'],
  'web-sitesi-fiyatlari' => ['Web sitesi fiyatları neye göre değişir?', 'Web sitesi teklifi alırken neye para ödediğinizi bilin: fiyatı belirleyen 6 kalem, yıllık giderler ve teklif alırken sorulacak 5 soru.'],
  'whatsapp-business' => ['WhatsApp Business’ta mutlaka açmanız gereken 7 ayar', 'Cevapsız mesajları ve tekrar eden soruları azaltan WhatsApp Business ayarları: işletme profili, karşılama ve uzakta mesajı, hızlı yanıtlar, katalog ve etiketler.'],
  'alan-adi' => ['Alan adınız gerçekten sizin mi?', 'Alan adı (domain) işletmenizin dijital tapusudur. Kimin adına kayıtlı olduğunu kontrol etmek, süresini kaçırmamak ve doğru adı seçmek için 6 adım.'],
  'yasal-metinler' => ['Web sitenizde olması gereken yasal metinler', 'KVKK aydınlatma metni, form onayları, çerez tercihi, mesafeli satış metinleri, ticari ileti onayı ve iletişim bilgileri için kısa kontrol listesi.'],
  'google-da-cikmiyor' => ['Siteniz Google’da neden çıkmıyor? 8 sebep', 'Web siteniz var ama Google’da bulunmuyor mu? 1 dakikalık test ve sitenin aramalarda görünmemesinin en sık 8 sebebi.'],
  'yapay-zeka-komutlari' => ['İşletmeler için 10 hazır yapay zekâ komutu', 'Yorum cevabı, hizmet açıklaması, menü çevirisi, hızlı yanıtlar, teklif e-postası ve daha fazlası için kopyalayıp kullanabileceğiniz 10 komut.'],
  'google-ayarlari' => ['Google aramalarında görünmek için 12 site ayarı', 'Search Console kurulumu, site haritası, robots.txt, noindex, yönlendirmeler, soft 404, yapılandırılmış veri ve dizine ekleme isteği: Google’da görünmek için kontrol etmeniz gereken 12 ayar.'],
  'komut-olusturucu' => ['Yapay zekâ komut oluşturucu: iyi komutun 5 parçası', 'ChatGPT, Claude ya da Gemini’den işletmeniz için doğru metni almanın formülü: rol, görev, bağlam, biçim ve sınırlar. Seçimleri yapın, hazır komutu kopyalayın.'],
  'komut-arsivi' => ['İşletmeler için 100 yapay zekâ komutu', 'Instagram, Google yorumları, WhatsApp, web sitesi, kampanya, otel, restoran, güzellik, emlak ve yönetim için 100 hazır komut; arayın, kopyalayın, kullanın.'],
  'yapay-zeka-secimi' => ['ChatGPT, Gemini, Claude: hangi iş için hangisi?', 'Üç yapay zekâ aracının ücretsiz sürümleri hangi işte öne çıkıyor: günlük işler, Google hesabıyla çalışmak, uzun ve doğal metin, fotoğraftan okumak.'],
  'ucretsiz-araclar' => ['Ücretli abonelik yerine ücretsiz 5 araç', 'Calendly, Intercom, Mailchimp, Typeform ve Zoom yerine ücretsiz planıyla hemen kullanılabilen 5 araç: Cal.com, tawk.to, Brevo, Tally ve Jitsi Meet; her biri için ilk adım.'],
  'direkt-rezervasyon' => ['Otelde komisyonsuz doğrudan rezervasyonu artırmanın 6 yolu', 'Sizi zaten bulan misafirin rezervasyonu platform yerine doğrudan sizden yapması için web sitesi, Google, dil ve gece gelen sorular üzerine 6 adım.'],
  'yapay-zeka-ekibi' => ['Dört kişilik yapay zekâ ekibi: Instagram için 4 hazır komut', 'Analist, Dağıtıcı, Yorumcu ve Trend Avcısı: dört görev için ChatGPT, Gemini ya da Claude’un ücretsiz sürümüne yapıştırılacak komutlar ve haftalık kullanım sırası.'],
  'pomelli' => ['Web sitenizden otomatik paylaşım: Google Pomelli', 'Site adresinizi yazın; renklerinizi, yazı tipinizi ve görsellerinizi alıp Türkçe paylaşım hazırlasın. 5 adım, sitesiz başlangıç ve paylaşmadan önce kontrol listesi.'],
  'oyun-hissi' => ['Yapay zekâyla yaptığınız oyuna his katın: 5 ayar', 'Vuruşta donma, sönen sarsıntı, çömelme, katmanlı patlama ve zıplama payı: her biri için yapay zekâya yapıştırılacak hazır cümleler.'],
  'yapay-zeka-video' => ['Yapay zekâyla ücretsiz video: Google Flow’da günde 5 video', 'Abonelik olmadan Google Flow’da Veo 3.1 Lite ile video üretmek: 5 adım, kopyalanabilir komut kalıbı ve kafe, otel, balıkçı için hazır örnekler.'],
  '3b-sahne-komutlari' => ['Yapay zekâyla 3B sahne: 10 terim, 10 komut', '“Daha güzel yap” yerine terimi yazın: low-poly, PBR, normal map, HDRI, gölge, instancing, emissive, sis, parçacık ve bloom için sırayla kullanılacak 10 hazır komut.'],
];

function rehber_sayfa(string $slug): ?string {
  if (!isset(REHBERLER[$slug])) return null;
  [$baslik, $aciklama] = REHBERLER[$slug];
  $govde = ('rehber_' . str_replace('-', '_', $slug))();
  $diger = '';
  foreach (REHBERLER as $s => [$b]) if ($s !== $slug) $diger .= '<li><a href="/rehber/' . $s . '">' . esc($b) . '</a></li>';
  $ig = esc(trim(settings()['social']['instagram'] ?? 'https://www.instagram.com/alfalen.web/'));
  $body = '<section class="sayfa-bas"><div class="wrap dar"><p class="rehber-ust"><a href="/rehber">Rehberler</a> · @alfalen.web</p><h1>' . esc($baslik) . '</h1><p class="lead">' . esc($aciklama) . '</p></div></section>'
    . $govde
    . '<section class="blok blok-beyaz"><div class="wrap dar metin"><h2>Diğer rehberler</h2><ul>' . $diger . '</ul>'
    . '<p>Yeni rehberler önce Instagram’da paylaşılıyor.</p><p><a href="' . $ig . '" target="_blank" rel="noopener">@alfalen.web</a></p></div></section>'
    . cta_bant('Bunu işletmeniz için birlikte kuralım');
  return layout(['path' => '/rehber/' . $slug, 'title' => $baslik, 'description' => $aciklama, 'body' => rehber_stil() . $body,
    'ld' => [['@type' => 'Article', 'headline' => t($baslik), 'description' => t($aciklama), 'inLanguage' => I18n::lang(), 'url' => lurl('/rehber/' . $slug),
      'author' => ['@id' => site_url() . '/#alfalen'], 'publisher' => ['@id' => site_url() . '/#alfalen']]]]);
}

function rehber_liste(): string {
  $k = '';
  foreach (REHBERLER as $s => [$b, $a]) $k .= '<a class="rehber-kart" href="/rehber/' . $s . '"><b>' . esc($b) . '</b><span>' . esc($a) . '</span></a>';
  return layout(['path' => '/rehber', 'title' => 'Rehberler', 'description' => 'İşletmeler için kısa ve uygulanabilir rehberler: Google’da görünmek ve yorum almak, web sitesi fiyatları, kontrol listesi, yasal metinler, WhatsApp Business ve yapay zekâ.',
    'body' => rehber_stil() . '<section class="sayfa-bas"><div class="wrap dar"><h1>Rehberler</h1><p class="lead">İşletmeler için kısa, hemen uygulanabilir rehberler. Instagram’da paylaştıklarımızın hepsi burada.</p></div></section>'
      . '<section class="blok"><div class="wrap dar"><div class="rehber-grid">' . $k . '</div></div></section>' . cta_bant('Sitenizi birlikte değerlendirelim')]);
}

function rehber_stil(): string {
  return '<style>.rehber-ust{font-size:.85rem;opacity:.75;margin-bottom:.4rem}.rehber-ust a{color:inherit}'
    . '.rehber-adim{counter-reset:ra;list-style:none;padding:0;margin:1.2rem 0}.rehber-adim>li{counter-increment:ra;position:relative;padding:1rem;padding-inline-start:3.6rem;margin:.8rem 0;border-radius:16px;background:#fff;box-shadow:0 2px 14px rgba(30,27,75,.07)}'
    . '.rehber-adim>li::before{content:counter(ra);position:absolute;inset-inline-start:1rem;top:1rem;width:2rem;height:2rem;border-radius:50%;display:grid;place-items:center;font-weight:700;color:#fff;background:linear-gradient(135deg,#FF7A59,#E64FB0 55%,#8A5CFF)}'
    . '.rehber-adim h3{margin:.1rem 0 .35rem;font-size:1.05rem}.rehber-adim p{margin:.3rem 0}'
    . '.rehber-not{padding:.9rem 1rem;border-radius:12px;background:#F3F0FF;border-inline-start:4px solid #8A5CFF;margin:1rem 0}'
    . '.rehber-grid{display:grid;gap:1rem}.rehber-kart{display:block;padding:1.1rem 1.2rem;border-radius:16px;background:#fff;box-shadow:0 2px 14px rgba(30,27,75,.08);text-decoration:none;color:inherit}.rehber-kart b{display:block;margin-bottom:.3rem}.rehber-kart span{font-size:.92rem;opacity:.8}'
    . '.kl-grup{margin:1.4rem 0}.kl-grup h2{font-size:1.15rem}.kl label{display:flex;gap:.7rem;align-items:flex-start;padding:.65rem .8rem;border-radius:12px;background:#fff;margin:.45rem 0;cursor:pointer;box-shadow:0 1px 8px rgba(30,27,75,.06)}.kl input{width:1.2rem;height:1.2rem;margin-top:.15rem;flex:none;accent-color:#8A5CFF}'
    . '.kl-skor{position:sticky;bottom:.8rem;z-index:5;margin:1rem 0;padding:.8rem 1rem;border-radius:14px;background:#1E1B4B;color:#fff;font-weight:600;text-align:center}'
    . '.deneme-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;margin:1rem 0}.deneme{display:block;padding:1rem 1.1rem;border-radius:16px;background:#fff;box-shadow:0 2px 14px rgba(30,27,75,.08);text-decoration:none;color:inherit}.deneme b{display:block}.deneme small{display:block;margin-top:.3rem;opacity:.8}.deneme em{display:block;margin-top:.5rem;font-style:normal;font-size:.88rem;color:#6b46c1}'
    . '.mesaj-ornek{max-width:420px;padding:.7rem .9rem;border-radius:14px 14px 14px 4px;background:#DCF8C6;color:#111;margin:.5rem 0;font-size:.95rem}.mesaj-ornek.cevap{background:#fff;border-radius:14px 14px 4px 14px;margin-inline-start:auto;box-shadow:0 1px 6px rgba(0,0,0,.08)}</style>';
}

/* ---------- 1) Google'da yakınımdaki aramaları ---------- */
function rehber_google(): string {
  $adim = [
    ['Google İşletme Profilinizi sahiplenin ve doğrulayın', 'Google Haritalar’da işletmeniz zaten görünüyor olabilir ama sahibi siz değilseniz bilgileri başkaları da değiştirebilir. business.google.com adresinden profili sahiplenin; Google’ın istediği doğrulamayı (çoğunlukla kısa bir video ya da kod) tamamlayın. Doğrulanmamış profil, aramalarda geride kalır.'],
    ['Doğru ana kategoriyi seçin', 'Google size en çok kategori üzerinden karar verir. “Restoran” yerine “Balık restoranı”, “Doktor” yerine “Diş hekimi” gibi en dar ve doğru kategoriyi ana kategori yapın; yaptığınız diğer işleri ek kategori olarak ekleyin.'],
    ['Ad, adres ve telefon her yerde birebir aynı olsun', 'İşletme adı, adres ve telefon; Google profilinde, web sitenizde, Instagram’da ve diğer haritalarda (Yandex, Apple Haritalar) aynı yazılmalı. “Cad.” bir yerde, “Caddesi” başka yerde gibi küçük farklar bile güveni azaltır.'],
    ['Çalışma saatlerini güncel tutun', 'Bayram, yılbaşı ve özel günlerde “özel saatler” ekleyin. Kapalı olduğunuz bir saatte gelen müşteri hem kaybedilir hem de kötü yorum yazabilir.'],
    ['Gerçek fotoğrafları düzenli ekleyin', 'Dış cephe (müşteri kapıyı tanısın), iç mekân, ekip ve ürün ya da hizmet fotoğrafları. Stok görsel yerine kendi fotoğraflarınız; her ay birkaç yeni fotoğraf profili canlı gösterir.'],
    ['Yorum isteyin ve her yoruma cevap verin', 'Memnun müşteriye yorum bağlantınızı WhatsApp’tan gönderin; çoğu kişi istenmezse yazmaz. Olumlu ya da olumsuz, her yoruma kibarca ve kısa cevap verin. Olumsuz yoruma verilen sakin bir cevap, okuyan yeni müşteriye çok şey anlatır.'],
    ['Profili hızlı ve mobil uyumlu bir web sitesine bağlayın', 'Google, profildeki bilgiyi web sitenizle karşılaştırır. Sitede aynı adres, telefon, harita ve çalışma saatleri olsun; site telefonda hızlı açılsın. Sitede arama motorlarına işletme bilgisini anlatan yapılandırılmış veri (LocalBusiness) bulunması da işinizi kolaylaştırır.'],
  ];
  $li = '';
  foreach ($adim as [$b, $p]) $li .= '<li><h3>' . esc($b) . '</h3><p>' . $p . '</p></li>';
  return '<section class="blok"><div class="wrap dar metin">'
    . '<p>Google, yerel aramalarda sonuçları üç şeye göre sıralar: aramayla ne kadar ilgili olduğunuz, aranan yere ne kadar yakın olduğunuz ve işletmenizin ne kadar tanınır olduğu. Mesafeyi değiştiremezsiniz; ama diğer ikisini bu 7 adımla güçlendirebilirsiniz.</p>'
    . '<ol class="rehber-adim">' . $li . '</ol>'
    . '<div class="rehber-not"><b>Bonus:</b> Profildeki “Güncellemeler” bölümünden kampanya ve haberlerinizi paylaşın; sık sorulan soruları da profilinizde cevaplayın. Bunlar müşterinin aramadan önce karar vermesini kolaylaştırır.</div>'
    . '<p>Profiliniz ve sitenizin bu adımlara ne kadar uyduğunu birlikte kontrol etmek isterseniz WhatsApp’tan yazın; adresinizi göndermeniz yeterli.</p>'
    . '</div></section>';
}

/* ---------- 2) Asistanı deneyin ---------- */
function rehber_asistan(): string {
  $d = [
    ['/ornek/lavanta-koy-otel', 'Otel', 'Lavanta Koy Otel', '“2 yetişkin 1 çocuk, temmuzda 3 gece ne kadar?”'],
    ['/ornek/restoran', 'Restoran', 'Pupa Balık & Meze', '“Cumartesi akşam 4 kişilik masa var mı?”'],
    ['/ornek/lumen-dis', 'Diş kliniği', 'Lumen Diş', '“İmplant tedavisi kaç seans sürüyor?”'],
    ['/ornek/atlas-otomotiv', 'Oto galeri', 'Atlas Otomotiv', '“500 bin altı otomatik dizel araç var mı?”'],
  ];
  $k = '';
  foreach ($d as [$u, $tur, $ad, $soru]) $k .= '<a class="deneme" href="' . $u . '" target="_blank" rel="noopener"><b>' . esc($tur) . '</b><small>' . esc($ad) . ' (örnek site)</small><em>Şunu sorun: ' . esc($soru) . '</em></a>';
  return '<section class="blok"><div class="wrap dar metin">'
    . '<p>Aşağıdaki örnek sitelerin sağ alt köşesinde bir yapay zekâ asistanı var. İstediğiniz soruyu yazın; sitedeki bilgilere göre saniyeler içinde cevap veriyor, bilmediği konuda uydurmuyor.</p>'
    . '<div class="deneme-grid">' . $k . '</div>'
    . '<h2>Gerçek bir işletmede ne yapıyor?</h2>'
    . liste_h(['Fiyat, adres, çalışma saati gibi sık soruları sizin bilgilerinizle cevaplar', 'Randevu, rezervasyon ve teklif taleplerini ad ve telefonla birlikte toplar', 'Müşteri hangi dilde yazarsa o dilde cevap verir', 'Önemli bir konuşmayı özetiyle birlikte WhatsApp’ınıza bildirir', 'Siz konuşmaya girince kenara çekilir'])
    . '<div class="rehber-not">Aynı asistan web sitenizin yanında WhatsApp hattınızda da çalışabilir: gece gelen mesaj sabaha kalmaz. Ayrıntılar: <a href="/whatsapp-asistani">WhatsApp yapay zekâ asistanı</a></div>'
    . '<p>Bu sayfada da sağ alttaki “Bizimle iletişime geçin” düğmesinden bizim asistanımızla konuşabilirsiniz.</p>'
    . '</div></section>';
}

/* ---------- 3) Kontrol listesi ---------- */
function rehber_kontrol_listesi(): string {
  $g = [
    'Hız ve telefon görünümü' => ['Site telefonda 3 saniyeden kısa sürede açılıyor', 'Telefonda yazılar yakınlaştırmadan okunuyor', 'Düğmeler parmakla rahat basılacak büyüklükte', 'Fotoğraflar telefonda ekrana sığıyor, yana kaymıyor', 'Açılır pencere ilk saniyede içeriği kapatmıyor'],
    'İlk 5 saniye' => ['Ne iş yaptığınız ilk ekranda tek cümleyle anlaşılıyor', 'Hangi şehirde/bölgede hizmet verdiğiniz yazıyor', 'İlk ekranda belirgin bir “arayın / yazın / randevu alın” düğmesi var', 'Kendi gerçek fotoğraflarınız var (yalnız stok görsel değil)', 'Yazım ve noktalama hatası yok'],
    'Güven' => ['Site adresi https:// ile açılıyor, tarayıcıda “güvenli değil” uyarısı yok', 'Müşteri yorumları ya da referanslar görünüyor', 'Fiyat ya da fiyat aralığı hakkında bir fikir veriliyor', 'Hakkımızda bölümünde gerçek insanlar ve hikâye var', 'Son güncelleme yakın tarihli (eski kampanya, geçmiş yıl yok)'],
    'İletişim' => ['Telefon numarasına dokununca arama başlıyor', 'WhatsApp düğmesi var ve doğru numaraya gidiyor', 'Adres ve harita var, yol tarifi tek dokunuşla açılıyor', 'Çalışma saatleri yazıyor', 'İletişim formu çalışıyor ve gelen mesaj gerçekten size ulaşıyor'],
    'Google' => ['İşletme adınızı aratınca siteniz ilk sayfada çıkıyor', 'Google İşletme Profilinizde site bağlantınız var', 'Her sayfanın kendi başlığı ve açıklaması var', 'Siteyi paylaşınca WhatsApp’ta düzgün bir önizleme görseli çıkıyor', 'Site, Google Search Console’a ekli ve hata göstermiyor'],
  ];
  $h = ''; $i = 0;
  foreach ($g as $b => $l) {
    $h .= '<div class="kl-grup"><h2>' . esc($b) . '</h2><div class="kl">';
    foreach ($l as $m) $h .= '<label><input type="checkbox" data-kl="' . $i++ . '"><span>' . esc($m) . '</span></label>';
    $h .= '</div></div>';
  }
  return '<section class="blok"><div class="wrap dar metin">'
    . '<p>Sitenizi telefonunuzdan açın ve her maddeye bakın. Doğru olanları işaretleyin; aşağıdaki puan kendiliğinden hesaplanır. İşaretleriniz yalnız bu tarayıcıda saklanır.</p>'
    . $h
    . '<div class="kl-skor" data-kl-skor aria-live="polite">0 / 25</div><span hidden data-kl-m="3">Çok iyi 👏</span><span hidden data-kl-m="2">Birkaç düzeltme gerekli</span><span hidden data-kl-m="1">Site müşteri kaçırıyor olabilir</span>'
    . '<div class="rehber-not"><b>Nasıl yorumlamalı?</b> 22 ve üzeri: siteniz iyi durumda. 15–21: birkaç düzeltme müşteri kaybını belirgin azaltır. 15’in altı: site muhtemelen müşteri getirmekten çok kaçırıyor.</div>'
    . '<p>Sonucunuzu birlikte yorumlamak isterseniz sitenizin adresini WhatsApp’tan gönderin.</p>'
    . '</div></section>'
    . '<script>(function(){var k="alf-kl",s={};try{s=JSON.parse(localStorage.getItem(k)||"{}")}catch(e){}var c=document.querySelectorAll("[data-kl]"),o=document.querySelector("[data-kl-skor]");function y(){var n=0;c.forEach(function(x){if(x.checked)n++});var m=function(i){var e=document.querySelector("[data-kl-m=\""+i+"\"]");return e?" · "+e.textContent:""};o.textContent=n+" / "+c.length+(n>=22?m(3):n>=15?m(2):n>0?m(1):"")}c.forEach(function(x){x.checked=!!s[x.dataset.kl];x.addEventListener("change",function(){s[x.dataset.kl]=x.checked;try{localStorage.setItem(k,JSON.stringify(s))}catch(e){}y()})});y()})();</script>';
}

/* ---------- 4) WhatsApp'tan güncelleme ---------- */
function rehber_whatsapp_ile_guncelle(): string {
  return '<section class="blok"><div class="wrap dar metin">'
    . '<p>Çoğu işletme sitesi yayına girdikten sonra güncellenmez; çünkü panele girmek, şifreyi hatırlamak, doğru menüyü bulmak zaman alır. Biz bunun yerine işletme sahibinin zaten her gün kullandığı aracı kullanıyoruz: WhatsApp.</p>'
    . '<h2>Nasıl çalışıyor?</h2>'
    . '<div class="mesaj-ornek">20 Aralık Cumartesi 14.00’te Antalya’da atölye var, yer Konyaaltı, kontenjan 20 kişi. Siteye ekle.</div>'
    . '<div class="mesaj-ornek cevap">Anladım: 20 Aralık Cumartesi 14.00, Konyaaltı / Antalya, 20 kişilik atölye. Etkinlik takvimine ekleyeyim mi? (Evet / Hayır)</div>'
    . '<div class="mesaj-ornek">Evet</div>'
    . '<div class="mesaj-ornek cevap">Eklendi ✅ Sitedeki etkinlik takviminde görünüyor.</div>'
    . '<ol class="rehber-adim">'
    . '<li><h3>Yalnız sizin numaranız yetkili</h3><p>Sistem mesajı yalnız tanımlı yetkili numaralardan kabul eder. Başkası aynı mesajı yazsa site değişmez.</p></li>'
    . '<li><h3>Yapay zekâ mesajı anlar, siz onaylarsınız</h3><p>Serbestçe yazdığınız mesaj tarih, saat, yer, fiyat gibi alanlara ayrılır ve size özet olarak geri sorulur. Onay vermeden hiçbir şey yayına girmez.</p></li>'
    . '<li><h3>Site saniyeler içinde güncellenir</h3><p>Onaydan sonra değişiklik sitede görünür; isterseniz aynı yoldan silebilir ya da düzeltebilirsiniz.</p></li>'
    . '</ol>'
    . '<h2>Neler bu yolla güncellenebilir?</h2>'
    . liste_h(['Etkinlik ve atölye takvimi', 'Menü ve fiyat değişiklikleri', 'Kampanya ve duyuru şeridi', 'Çalışma saatleri ve bayram saatleri', 'Galeri ve emlak ilanları (satıldı / fiyat değişti)', 'Duyuru ve haberler'])
    . '<div class="rehber-not">Bu sistem, yaptığımız sitelerden birinde etkinlik takvimi için çalışıyor. Kendi işletmenize göre hangi bölümlerin WhatsApp’tan güncellenebileceğini birlikte belirleyebiliriz.</div>'
    . '</div></section>';
}
