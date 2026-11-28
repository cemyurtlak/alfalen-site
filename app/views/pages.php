<?php
// Sayfalar. Metinler doğrudan burada; asistanın bilgi kaynağı da aynı verilerden (/bilgi) üretilir.

const HIZMETLER = [
  ['web', 'Kurumsal web sitesi', 'Mobil uyumlu, hızlı açılan, Google’da bulunabilir bir site. İsterseniz birden çok dilde.',
    ['Telefonda ve bilgisayarda kusursuz görünüm', 'Google için temel arama motoru ayarları ve site haritası', 'İletişim formu ve WhatsApp butonları', 'İsteğe bağlı çok dilli yapı (Türkçe, İngilizce, Rusça, Almanca…)']],
  ['ozel', 'Size özel yazılım', 'Hazır programların yetmediği yerde ihtiyacınızı dinliyor, işletmenize özel yazılımı sıfırdan geliştiriyoruz.',
    ['Randevu, rezervasyon, sipariş ve stok takibi', 'Müşteri ve talep yönetimi, raporlama ekranları', 'Mevcut programlarınızla bağlantı (entegrasyon)', 'Web, tablet ve telefondan kullanılabilir paneller']],
  ['wa', 'WhatsApp yapay zekâ asistanı', 'İşletmenizin WhatsApp hattına yazanlara gece gündüz ilk cevabı veren dijital asistan.',
    ['Sık sorulan soruları sizin bilgilerinize göre cevaplar', 'Kayıt, randevu ve teklif taleplerini toplar', 'Gereken durumda konuşmayı size özetiyle birlikte aktarır', 'Siz yazmaya başlayınca kenara çekilir']],
  ['sohbet', 'Site içi sohbet asistanı', 'Sitenizi ziyaret edenin sorusunu anında cevaplayan, iletişim bilgisini alıp size ileten pencere.',
    ['Ziyaretçiyi sayfadan ayrılmadan bilgilendirir', 'Ad ve telefonu alınca size WhatsApp’tan bildirim gönderir', 'Uydurmaz: bilmediği konuda sizi devreye sokar']],
  ['oto', 'Otomasyon ve yönetim paneli', 'Tekrarlayan işleri yazılıma bırakın: içerik güncelleme, ilan aktarımı, form ve talep takibi.',
    ['Site içeriğini WhatsApp mesajıyla güncelleme', 'İlan sitelerinden otomatik aktarım', 'Yapay zekâ ile ürün ve ilan açıklaması', 'Talepleri tek ekranda görme ve Excel’e aktarma']],
  ['bakim', 'Alan adı, barındırma ve bakım', 'Teknik işlerle uğraşmayın: kurulum, güvenlik sertifikası, yedekleme ve güncellemeler bizde.',
    ['Alan adı ve barındırma kurulumu', 'SSL (güvenli bağlantı) sertifikası', 'Değişikliklerin otomatik yayına alınması', 'Düzenli yedek ve küçük düzeltmeler']],
  ['danis', 'Proje ve yarışma danışmanlığı', 'TÜBİTAK ve TEKNOFEST başta olmak üzere ulusal ve uluslararası proje ve robotik yarışmalarında, tüm branşlarda danışmanlık.',
    ['Proje fikri, araştırma planı ve yöntem', 'Proje raporu, poster ve sunum hazırlığı', 'Robotik, yazılım ve yapay zekâ uygulamaları', 'Okullar, öğretmenler ve öğrenci takımları için']],
];

const REFERANSLAR = [
  ['Aynur Tümen', 'Aile dizimi ve konstelasyon', 'https://www.aynurtumen.com.tr', 'aynurtumen.com.tr',
    'Dört dilli (Türkçe, İngilizce, Rusça, Almanca) site; WhatsApp yapay zekâ asistanı, site içi sohbet, randevu akışı ve WhatsApp mesajıyla güncellenen etkinlik takvimi.'],
  ['Balkar Otomotiv', 'İkinci el araç galerisi · Antalya', 'https://balkarotomotiv.com', 'balkarotomotiv.com',
    'Dört dilli galeri sitesi; ilan sitesinden otomatik araç aktarımı, yapay zekâ ile ilan açıklaması, “aracını sat” formu, kredi hesaplayıcı ve yönetim paneli.'],
];

const SURECLER = [
  ['Tanışma', 'İşletmenizi ve ihtiyacınızı dinliyor, neye gerçekten ihtiyacınız olduğunu birlikte belirliyoruz.'],
  ['Teklif ve plan', 'Kapsamı, takvimi ve fiyatı netleştirip size yazılı olarak iletiyoruz.'],
  ['Tasarım ve kurulum', 'Siteyi ve asistanı kuruyor, sizin onayınızla son hâline getiriyoruz.'],
  ['Yayın ve destek', 'Sitenizi yayına alıyor, sonrasında güncelleme ve destekle yanınızda oluyoruz.'],
];

const SSS = [
  ['Bir web sitesinin fiyatı ne kadar?', 'Tanıtım sayfası 10.000 TL, kurumsal site 20.000 TL, dinamik site 30.000 TL’den başlıyor; yapay zekâ asistanı +5.000 TL. Kesin fiyatı kısa bir görüşmeden sonra yazılı teklif olarak veriyoruz.'],
  ['Alan adı ve barındırma kimin adına olur?', 'Alan adı işletmenizin adına kaydedilir. Barındırmayı isterseniz biz yönetiriz, isterseniz kendi hesabınızda kurarız.'],
  ['Yapay zekâ asistanı yanlış bilgi verir mi?', 'Asistan yalnızca sizin verdiğiniz bilgilere dayanır. Bilmediği bir konu ya da kayıt, ödeme gibi önemli bir adım olduğunda konuşmayı size aktarır.'],
  ['Sitede değişiklik yapmak istersem ne olur?', 'Değişiklik isteğinizi WhatsApp’tan iletmeniz yeterli. Panel kurduğumuz sitelerde içerikleri kendiniz de güncelleyebilirsiniz.'],
  ['Hazır bir programda olmayan bir şey istiyorum, yapabilir misiniz?', 'Evet. İhtiyacınızı dinleyip işletmenize özel yazılım geliştiriyoruz. Önce ne istediğinizi kısaca yazın; inceleyip size yol haritası ve teklifle dönelim.'],
  ['Mevcut sitemi yenileyebilir misiniz?', 'Evet. Eski sitenizdeki içerikleri ve Google’daki adreslerinizi koruyarak yeni siteye taşıyoruz.'],
];

function hizmet_ikon(string $k): string {
  $p = [
    'web' => '<rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8M12 17v4M3 8h18"/>',
    'wa' => '<path d="M12 3a9 9 0 0 0-7.8 13.5L3 21l4.6-1.2A9 9 0 1 0 12 3Z"/><path d="M9 10h6M9 13.5h4"/>',
    'sohbet' => '<path d="M4.5 4h11A2.5 2.5 0 0 1 18 6.5v6A2.5 2.5 0 0 1 15.5 15H10l-4 3v-3h-1.5A2.5 2.5 0 0 1 2 12.5v-6A2.5 2.5 0 0 1 4.5 4Z"/><path d="M21 9v7.5a2 2 0 0 1-2 2h-.5V21l-3-2.5"/>',
    'ozel' => '<path d="m8 8-4 4 4 4M16 8l4 4-4 4M13.5 5l-3 14"/>',
    'oto' => '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M2 12h3M19 12h3M4.9 19.1 7 17M17 7l2.1-2.1"/>',
    'bakim' => '<path d="M12 3 4 6v6c0 4.5 3.4 8.3 8 9 4.6-.7 8-4.5 8-9V6l-8-3Z"/><path d="m8.5 12 2.5 2.5 4.5-5"/>',
    'danis' => '<path d="M8 21h8M12 17v4M7 4h10v4a5 5 0 0 1-10 0V4Z"/><path d="M7 6H4v1a3 3 0 0 0 3 3M17 6h3v1a3 3 0 0 1-3 3"/>',
  ][$k] ?? '';
  return '<svg class="hz-ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">' . $p . '</svg>';
}

function cta_bant(string $baslik = 'Bir sonraki proje sizinki olsun'): string {
  $wa = esc(wa('Merhaba, alfalen.com sitesinden yazıyorum. İşletmem için bilgi almak istiyorum.'));
  return '<section class="cta"><div class="wrap cta-in"><div class="cta-metin"><h2>' . esc($baslik) . '</h2><p>Ne istediğinizi dinleyip size yazılı bir yol haritası ve teklif hazırlıyoruz.</p>'
    . '<div class="cta-btns"><a class="btn btn-parlak" href="' . $wa . '" target="_blank" rel="noopener">' . WA_ICON . 'WhatsApp’tan yazın</a><a class="btn btn-cizgi" href="/iletisim">İletişim formu</a></div></div>'
    . '<img class="cta-alfa" src="/images/alfa.webp" width="480" height="361" alt="" loading="lazy"></div></section>';
}

function demo_sahne(): string {
  return <<<HTML
<div class="sahne" aria-label="Örnek senaryo: bir otel için kurulan site ve rezervasyon asistanı" role="img">
  <div class="tarayici">
    <div class="tarayici-bar"><i></i><i></i><i></i><span>zeytinkoyotel.com</span></div>
    <div class="ornek-site">
      <div class="os-nav"><b>Zeytin<em>Koy</em></b><span></span><span></span><span></span><u>Rezervasyon</u></div>
      <div class="os-hero"><div><h3>Denize elli adım, huzura bir adım</h3><p></p><p class="kisa"></p><u>Oda seçin</u></div><div class="os-gorsel"><span></span></div></div>
      <div class="os-kartlar"><span></span><span></span><span></span></div>
    </div>
  </div>
  <div class="telefon">
    <div class="tel-ust"><span class="tel-av">Z</span><div><b>Zeytin Koy Otel</b><small>çevrimiçi</small></div></div>
    <div class="tel-log">
      <p class="b m1">Merhaba, 12–15 Temmuz arası iki kişi için oda fiyatı nedir?</p>
      <p class="a m2">Merhaba! Bu tarihlerde deniz manzaralı odamız kahvaltı dahil gecelik 3.200 TL. Sizin için ayıralım mı?</p>
      <p class="b m3">Evet, ayıralım lütfen.</p>
      <p class="a m4">Rezervasyon talebinizi aldım, onay için resepsiyon size hemen dönecek 🙂</p>
    </div>
  </div>
  <div class="bildirim"><span class="bil-ikon">α</span><div><b>Yeni rezervasyon talebi</b><small>Ayşe K. · 12–15 Temmuz · 2 kişi</small></div></div>
</div>
HTML;
}

// Fiyatlar (başlangıç fiyatları; kesin fiyat ön görüşmeden sonra yazılı teklifle verilir). Değiştirmek için yalnız burayı düzenleyin.
const FIYATLAR = [
  ['Tanıtım sayfası', '10.000', 'Tek sayfada işletmenizi, hizmetlerinizi ve iletişim bilgilerinizi anlatan, mobil uyumlu site.', ['Tek sayfa, mobil uyumlu tasarım', 'WhatsApp ve arama düğmeleri', 'Google harita ve temel arama motoru ayarları', 'İlk yıl alan adı ve barındırma dahil', 'Teslim: yaklaşık 1 hafta']],
  ['Kurumsal web sitesi', '20.000', 'Hizmetler, hakkımızda, galeri ve iletişim gibi bölümleri olan çok sayfalı site.', ['5–8 sayfaya kadar', 'İletişim formu, bildirimi WhatsApp’ınıza gelir', 'Hız ve arama motoru ayarları', 'İlk yıl alan adı ve barındırma dahil', 'Teslim: 2–3 hafta']],
  ['Dinamik web sitesi', '30.000', 'İçeriği panelden ya da otomatik olarak güncellenen site; ilan, ürün, etkinlik gibi sık değişen bilgiler için.', ['Yönetim paneli ya da otomatik içerik aktarımı', 'Kurumsal sitedeki her şey', 'Talep ve kayıt takibi', 'İlk yıl alan adı ve barındırma dahil', 'Teslim: 3–5 hafta']],
];
const FIYAT_EK = [
  ['Site içi yapay zekâ asistanı', '+5.000 TL', 'Ziyaretçi sorularını 7/24 yanıtlar, iletişim bilgisini alıp size iletir. Mevcut sitenize de eklenebilir.'],
  ['WhatsApp yapay zekâ asistanı', '+7.500 TL', 'WhatsApp hattınızda ilk cevabı verir, önemli konuşmaları size aktarır. Meta kurulumu dahil.'],
  ['Ek dil', '+3.000 TL / dil', 'İngilizce, Rusça, Almanca gibi dillerde sitenin tamamı.'],
  ['Yapay zekâ ve WhatsApp kullanım ücretleri', 'Aracısız', 'Doğrudan işletmenizin kendi hesabına yansır, üzerine ücret eklemeyiz. Küçük bir işletmede genellikle aylık birkaç dolar seviyesindedir.'],
  ['Barındırma ve bakım (2. yıldan itibaren)', '4.000 TL / yıl', 'İlk yıl paket fiyatına dahildir, ayrıca ödeme yapılmaz. Sonraki yıllarda alan adı, barındırma, SSL, yedekleme ve küçük güncellemeler.'],
];
const FIYAT_NOT = 'Fiyatlar başlangıç fiyatıdır. Kesin fiyat, ön görüşmeden sonra yazılı teklif olarak verilir. Her pakette tasarım, kurulum, mobil uyum ve 2 tur revizyon vardır. Teslim süreleri, metin ve görseller elimize ulaştıktan sonra başlar. Size özel yazılım projeleri ayrıca tekliflendirilir.';

function fiyat_bolum(bool $sayfa = false): string {
  $kart = '';
  foreach (FIYATLAR as $i => [$ad, $tl, $ozet, $madde]) {
    $li = implode('', array_map(fn($m) => '<li>' . esc($m) . '</li>', $madde));
    $kart .= '<article class="paket' . ($i === 1 ? ' paket-one' : '') . '">' . ($i === 1 ? '<span class="paket-rozet">En çok tercih edilen</span>' : '')
      . '<h3>' . esc($ad) . '</h3><p class="paket-fiyat"><b>' . esc($tl) . ' TL</b><span>’den başlayan</span></p><p>' . esc($ozet) . '</p><ul class="tik">' . $li . '</ul></article>';
  }
  $ek = '';
  foreach (FIYAT_EK as [$ad, $tl, $not]) $ek .= '<li><div><b>' . esc($ad) . '</b><span>' . esc($not) . '</span></div><strong>' . esc($tl) . '</strong></li>';
  $bas = $sayfa ? '' : '<div class="blok-bas"><h2>Şeffaf başlangıç fiyatları</h2><p class="lead">Ne kadar harcayacağınızı baştan bilin. Kesin fiyatı ön görüşmeden sonra yazılı olarak iletiyoruz.</p></div>';
  $alt = $sayfa ? '' : '<p class="fiyat-ai"><b>+ Yapay zekâ asistanı:</b> her pakete ya da mevcut sitenize +5.000 TL</p><p class="blok-alt"><a href="/fiyatlar">Tüm fiyatları ve ek hizmetleri görün</a></p>';
  $ekler = $sayfa ? '<h2 class="ek-bas">Ek hizmetler</h2><ul class="ek-liste">' . $ek . '</ul>' : '';
  return $bas . '<div class="paketler">' . $kart . '</div>' . $ekler . '<p class="fiyat-not">' . esc(FIYAT_NOT) . '</p>' . $alt;
}

function page_fiyatlar(): string {
  return layout(['path' => '/fiyatlar', 'title' => 'Fiyatlar', 'description' => 'Web sitesi fiyatları: tanıtım sayfası 10.000 TL, kurumsal site 20.000 TL, dinamik site 30.000 TL’den başlayan fiyatlarla. Yapay zekâ asistanı +5.000 TL.',
    'body' => '<section class="sayfa-bas"><div class="wrap"><h1>Fiyatlar</h1><p class="lead">Başlangıç fiyatlarımız aşağıda. Kesin fiyatı ön görüşmeden sonra yazılı teklif olarak iletiyoruz.</p></div></section>'
      . '<section class="blok"><div class="wrap">' . fiyat_bolum(true) . '</div></section>' . cta_bant('Size uygun paketi birlikte seçelim')]);
}

/* ---------- Kurucu / hakkımızda ---------- */
function kurucu_bolum(bool $sayfa = false): string {
  $h = $sayfa ? 'h2' : 'h2';
  $ek = $sayfa ? '<p>Bir işletme için yazılım yapmak, önce o işi anlamaktan geçer. Bu yüzden ilk görüşmede teknik konuşmayız; işinizin nasıl yürüdüğünü, nerede zaman kaybettiğinizi dinleriz. Sonra size neyin gerçekten işe yarayacağını, neyin gereksiz olduğunu açıkça söyleriz.</p><p><b>Neden Alfalen?</b> Adını oğlum Alen’den alıyor. Başındaki α ise her işe sağlam bir başlangıçla girme isteğimizi anlatıyor.</p>' : '';
  $buton = $sayfa ? '' : '<p class="kurucu-link"><a href="/hakkimizda">Bizi daha yakından tanıyın</a></p>';
  return <<<HTML
<div class="kurucu">
  <figure class="kurucu-kart">
    <img class="kurucu-foto" src="/images/cem-yurtlak.webp" width="760" height="1071" alt="Alfalen kurucusu Cem Yurtlak" loading="lazy">
    <figcaption class="kurucu-ad"><span><b>Cem Yurtlak</b><small>Kurucu · Yazılım geliştirici</small></span><i class="kurucu-imza" aria-hidden="true"></i></figcaption>
  </figure>
  <div class="kurucu-metin">
    <$h>Alfalen’in arkasında kim var?</$h>
    <p class="lead">Alfalen’i, 21 yıllık yazılım tecrübesini işletmelerin gerçekten işine yarayan sitelere ve yazılımlara dönüştürmek için kurdum.</p>
    <p>Aynı zamanda STEM ve proje koordinatörüyüm. TÜBİTAK ve TEKNOFEST başta olmak üzere ulusal ve uluslararası proje ve robotik yarışmalarında, tüm branşlarda okullara, öğretmenlere ve öğrenci takımlarına danışmanlık veriyorum. Yapay zekâyı her gün kullanıyor ve öğretiyorum; size sunduğumuz asistanlar da bu deneyimden geliyor.</p>
    $ek
    <ul class="kurucu-rakam">
      <li><b>21 yıl</b><span>yazılım geliştirme tecrübesi</span></li>
      <li><b>Tek muhatap</b><span>projenizi baştan sona aynı kişiyle konuşursunuz</span></li>
      <li><b>Antalya</b><span>yüz yüze görüşüyoruz; dilerseniz online</span></li>
    </ul>
    <ul class="kurucu-etiket"><li>STEM ve Proje Koordinatörü</li><li>Proje ve yarışma danışmanlığı</li><li>Robotik</li><li>Yapay zekâ</li><li>Web ve mobil</li></ul>
    $buton
  </div>
</div>
HTML;
}

function page_hakkimizda(): string {
  return layout(['path' => '/hakkimizda', 'title' => 'Hakkımızda', 'description' => 'Alfalen; 21 yıllık yazılım tecrübesiyle Antalya merkezli web sitesi ve özel yazılım hizmeti. Kurucu: Cem Yurtlak.',
    'body' => '<section class="sayfa-bas"><div class="wrap"><h1>Hakkımızda</h1><p class="lead">Antalya merkezli bir yazılım stüdyosuyuz. Yaptığımız işin arkasında duruyor, sizinle yüz yüze görüşüyoruz.</p></div></section>'
      . '<section class="blok"><div class="wrap">' . kurucu_bolum(true) . '</div></section>' . cta_bant('Tanışalım, işinizi dinleyelim')]);
}

function page_home(): string {
  $_ = fn($v) => $v;
  $wa = esc(wa('Merhaba, alfalen.com sitesinden yazıyorum. Ön görüşme yapmak istiyorum.'));
  $sss = '';
  foreach (SSS as [$q, $a]) $sss .= '<details><summary>' . esc($q) . '</summary><p>' . esc($a) . '</p></details>';
  $adim = '';
  foreach (SURECLER as $i => [$ad, $not]) $adim .= '<li><span class="adim-no">' . ($i + 1) . '</span><h3>' . esc($ad) . '</h3><p>' . esc($not) . '</p></li>';
  $talepler = ['Randevu / rezervasyon sistemi', 'Sipariş ve stok takibi', 'Müşteri ve talep yönetimi', 'Yönetim paneli ve raporlar', 'Mevcut programlarla entegrasyon', 'Mobil uygulama', 'Başka bir şey'];
  $chips = implode('', array_map(fn($t) => '<button type="button" class="chip" data-talep="' . esc($t) . '" aria-pressed="false">' . esc($t) . '</button>', $talepler));
  return layout(['path' => '/', 'dark' => true, 'body' => <<<HTML
<section class="hero">
  <div class="hero-isik" aria-hidden="true"></div>
  <div class="wrap hero-in">
    <div class="hero-metin">
      <h1>Şirketiniz için web sitesi. İşiniz için gereken her yazılım.</h1>
      <p class="lead">Kurumsal sitenizi kuruyoruz. Randevu, sipariş, panel, WhatsApp asistanı… Aklınızdaki yazılımı anlatın, birlikte planlayıp yapalım.</p>
      <div class="hero-btns"><a class="btn btn-parlak" href="$wa" target="_blank" rel="noopener">{$_(WA_ICON)}Ön görüşme ayarlayın</a><a class="btn btn-cizgi" href="/iletisim?konu=yazilim">Yazılım talebi bırakın</a></div>
    </div>
    {$_(demo_sahne())}
  </div>
</section>

<section class="blok">
  <div class="wrap">
    <div class="blok-bas"><h2>Web sitesinden özel yazılıma, tek elden</h2><p class="lead">Sitenizle başlayın; ihtiyaç büyüdükçe asistan, panel ve otomasyonu aynı ekip eklesin.</p></div>
    <div class="bento">
      <a class="bt bt-web" href="/hizmetler#web">
        <div><h3>Kurumsal web sitesi</h3><p>Telefonda ve bilgisayarda kusursuz, hızlı açılan, Google’da bulunabilen site. İsterseniz birden çok dilde.</p></div>
        <div class="mini-ekran" aria-hidden="true"><div class="me-masa"><i></i><i></i><i></i><b></b><b></b></div><div class="me-tel"><i></i><b></b><b></b></div></div>
      </a>
      <a class="bt bt-ozel" href="/hizmetler#ozel">
        <div><h3>Size özel yazılım</h3><p>Hazır programların yetmediği yerde işletmenize göre sıfırdan geliştiriyoruz.</p></div>
        <div class="mini-tablo" aria-hidden="true">
          <div class="mt-bas"><b>Siparişler</b><span>Bugün</span></div>
          <div class="mt-sat"><i>#1042</i><span>Kahve çekirdeği 1 kg</span><em class="ok">Hazır</em></div>
          <div class="mt-sat"><i>#1043</i><span>Filtre kâğıdı</span><em class="yol">Yolda</em></div>
          <div class="mt-sat"><i>#1044</i><span>French press</span><em class="bek">Bekliyor</em></div>
          <div class="mt-sat"><i>#1045</i><span>Kupa seti</span><em class="ok">Hazır</em></div>
        </div>
      </a>
      <a class="bt bt-wa" href="/hizmetler#wa">
        <div class="mini-balon" aria-hidden="true"><p class="b">Bugün açık mısınız?</p><p class="a">Evet, 21.00’e kadar açığız.</p></div>
        <div><h3>WhatsApp yapay zekâ asistanı</h3><p>Gece gündüz ilk cevabı verir, önemli konuşmayı size aktarır.</p></div>
      </a>
      <a class="bt bt-sohbet" href="/hizmetler#sohbet">
        <div class="mini-pencere" aria-hidden="true"><span></span><span class="kisa"></span><b>Soru sorun</b></div>
        <div><h3>Site içi sohbet</h3><p>Ziyaretçinin sorusunu anında cevaplar, iletişim bilgisini alıp size iletir.</p></div>
      </a>
      <a class="bt bt-oto" href="/hizmetler#oto">
        <div class="akis" aria-hidden="true"><span>Yeni ilan</span><i></i><span>Açıklama yazıldı</span><i></i><span>Sitede</span></div>
        <div><h3>Otomasyon ve panel</h3><p>İçerik güncelleme, ilan aktarımı, talep takibi: tekrarlayan işleri yazılıma bırakın.</p></div>
      </a>
      <a class="bt bt-bakim" href="/hizmetler#bakim">
        <div><h3>Alan adı, barındırma ve bakım</h3><p>Kurulum, güvenlik sertifikası, yedek ve güncellemeler bizde. Siz işinize bakın.</p></div>
        <ul class="durum-liste" aria-hidden="true"><li>SSL aktif</li><li>Yedek alındı</li><li>Güncel</li></ul>
      </a>
    </div>
    <a class="danis-bant" href="/hizmetler#danis">
      {$_(hizmet_ikon('danis'))}
      <div><h3>Proje ve yarışma danışmanlığı</h3><p>TÜBİTAK ve TEKNOFEST başta olmak üzere ulusal ve uluslararası proje ve robotik yarışmalarında, tüm branşlarda okullara, öğretmenlere ve öğrenci takımlarına danışmanlık veriyoruz.</p></div>
      <ul aria-hidden="true"><li>TÜBİTAK</li><li>TEKNOFEST</li><li>Robotik yarışmaları</li><li>Uluslararası yarışmalar</li></ul>
    </a>
  </div>
</section>

<section class="blok blok-beyaz">
  <div class="wrap">
    <div class="blok-bas"><h2>Yayındaki işlerimiz</h2><p class="lead">Kurduğumuz siteleri açıp kendiniz deneyebilirsiniz.</p></div>
    {$_(ref_vitrin())}
  </div>
</section>

<section class="talep" id="talep">
  <div class="wrap talep-in">
    <div class="talep-sol">
      <h2>Aklınızdaki yazılımı anlatın</h2>
      <p>Hesap tablosuyla yürüyen bir iş, elle tutulan kayıtlar ya da hiçbir programın tam karşılamadığı bir süreç… Ne istediğinizi seçin, gerisini konuşalım.</p>
    </div>
    <div class="talep-sag" data-talep-kutu>
      <p class="talep-soru" id="talep-soru">Neye ihtiyacınız var?</p>
      <div class="chips" role="group" aria-labelledby="talep-soru">$chips</div>
      <a class="btn btn-parlak" href="/iletisim?konu=yazilim" data-talep-git>Talebi yazmaya başlayın</a>
    </div>
  </div>
</section>

<section class="blok blok-beyaz" id="fiyatlar">
  <div class="wrap">{$_(fiyat_bolum())}</div>
</section>

<section class="blok">
  <div class="wrap">
    <div class="blok-bas"><h2>Dört adımda yayındasınız</h2></div>
    <ol class="zaman">$adim</ol>
  </div>
</section>

<section class="blok blok-beyaz">
  <div class="wrap">{$_(kurucu_bolum())}</div>
</section>

<section class="blok">
  <div class="wrap sss-kap">
    <h2>Sık sorulanlar</h2>
    <div class="sss">$sss</div>
  </div>
</section>
{$_(cta_bant())}
HTML]);
}

function ref_vitrin(bool $buyuk = false): string {
  $img = ['Aynur Tümen' => 'ref-aynur', 'Balkar Otomotiv' => 'ref-balkar'];
  $out = '';
  foreach (REFERANSLAR as $i => [$ad, $alan, $url, $etiket, $not]) {
    $out .= '<article class="vitrin' . ($i % 2 ? ' ters' : '') . '"><a class="vitrin-gorsel" href="' . esc($url) . '" target="_blank" rel="noopener" aria-label="' . esc($ad) . ' sitesini açın">'
      . '<div class="tarayici"><div class="tarayici-bar"><i></i><i></i><i></i><span>' . esc($etiket) . '</span></div><img src="/images/' . $img[$ad] . '.webp" width="1200" height="549" alt="' . esc($ad) . ' web sitesinin ana sayfası"></div></a>'
      . '<div class="vitrin-metin"><p class="alan">' . esc($alan) . '</p><h3>' . esc($ad) . '</h3><p>' . esc($not) . '</p><a class="btn btn-koyu" href="' . esc($url) . '" target="_blank" rel="noopener">Siteyi açın</a></div></article>';
  }
  return '<div class="vitrinler">' . $out . '</div>';
}

function page_hizmetler(): string {
  $out = '';
  foreach (HIZMETLER as [$k, $ad, $ozet, $maddeler]) {
    $li = implode('', array_map(fn($m) => '<li>' . esc($m) . '</li>', $maddeler));
    $out .= '<article class="hz-detay" id="' . $k . '">' . hizmet_ikon($k) . '<div><h2>' . esc($ad) . '</h2><p>' . esc($ozet) . '</p><ul class="tik">' . $li . '</ul></div></article>';
  }
  return layout(['path' => '/hizmetler', 'title' => 'Hizmetler', 'description' => 'Kurumsal web sitesi, size özel yazılım, WhatsApp yapay zekâ asistanı, site içi sohbet asistanı, otomasyon, alan adı ve barındırma; TÜBİTAK, TEKNOFEST ve robotik yarışmaları için proje danışmanlığı.',
    'body' => '<section class="sayfa-bas"><div class="wrap"><h1>İşletmenize göre seçin, birlikte kuralım</h1><p class="lead">Her hizmeti ayrı ayrı ya da birlikte alabilirsiniz. Fiyat, seçtiğiniz kapsama göre netleşir.</p></div></section>'
      . '<section class="blok"><div class="wrap hz-liste">' . $out . '</div></section>' . cta_bant('Hangisinin size uygun olduğundan emin değil misiniz?')]);
}

function page_referanslar(): string {
  return layout(['path' => '/referanslar', 'title' => 'Referanslar', 'description' => 'Alfalen’in yayındaki web sitesi ve yazılım projeleri.',
    'body' => '<section class="sayfa-bas"><div class="wrap"><h1>Yayındaki işlerimiz</h1><p class="lead">Kurduğumuz siteleri bizzat ziyaret edip deneyebilirsiniz.</p></div></section>'
      . '<section class="blok"><div class="wrap">' . ref_vitrin() . '</div></section>' . cta_bant()]);
}

function page_iletisim(?bool $ok = null, string $err = '', array $b = []): string {
  $_ = fn($v) => $v;
  $s = settings();
  $waOn = form_wa_on();
  $msg = $ok === true ? '<p class="uyari ok" role="status">Mesajınız bize ulaştı, teşekkürler. En kısa sürede size dönüş yapacağız.</p>'
    : ($err !== '' ? '<p class="uyari hata" role="alert">' . esc($err) . '</p>' : '');
  if (!isset($b['message']) && ($ih = trim((string)($_GET['ihtiyac'] ?? ''))) !== '') $b['message'] = 'İhtiyacım: ' . mb_substr($ih, 0, 200) . "\n\n";
  $v = fn($k) => esc($b[$k] ?? '');
  $konular = ['Web sitesi', 'Özel yazılım talebi', 'WhatsApp asistanı', 'Site sohbet asistanı', 'Otomasyon / panel', 'Proje ve yarışma danışmanlığı', 'Diğer'];
  $sec = $b['topic'] ?? (($_GET['konu'] ?? '') === 'yazilim' ? 'Özel yazılım talebi' : '');
  $opt = implode('', array_map(fn($k) => '<option' . ($sec === $k ? ' selected' : '') . '>' . esc($k) . '</option>', $konular));
  $btn = $waOn ? 'Gönder' : 'WhatsApp’ta gönder';
  $not = $waOn ? 'Mesajınız doğrudan bize iletilir; size WhatsApp’tan dönüş yaparız.' : 'Gönder’e bastığınızda bilgileriniz WhatsApp’ta hazır mesaj olarak açılır.';
  $wa = esc(wa());
  $tel = esc('+' . ($s['phoneIntl'] ?? ''));
  $phone = esc($s['phoneDisplay'] ?? '');
  $form = $ok === true ? '' : <<<HTML
<form class="form" method="post" action="/iletisim" novalidate>
  <div class="alan"><label for="f-ad">Adınız soyadınız</label><input id="f-ad" name="name" autocomplete="name" required value="{$v('name')}"></div>
  <div class="alan"><label for="f-isletme">İşletmeniz <small>(isteğe bağlı)</small></label><input id="f-isletme" name="company" autocomplete="organization" value="{$v('company')}"></div>
  <div class="alan"><label for="f-tel">Telefon numaranız</label><input id="f-tel" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="05xx xxx xx xx" required value="{$v('phone')}"></div>
  <div class="alan"><label for="f-konu">Konu</label><select id="f-konu" name="topic">$opt</select></div>
  <div class="alan alan-tam"><label for="f-mesaj">Mesajınız <small>(yazılım talebiyse: ne yapmasını istiyorsunuz, kimler kullanacak; danışmanlık talebiyse: hangi yarışma, hangi branş, kaç kişilik ekip)</small></label><textarea id="f-mesaj" name="message" rows="5" maxlength="3000" required>{$v('message')}</textarea></div>
  <div class="tuzak" aria-hidden="true"><label for="f-web">Bu alanı boş bırakın</label><input id="f-web" name="website" tabindex="-1" autocomplete="off"></div>
  <label class="onay alan-tam"><input type="checkbox" name="kvkk" value="1" required> <span><a href="/kvkk" target="_blank">KVKK aydınlatma metnini</a> okudum; bana dönüş yapılması için bilgilerimin kullanılmasını kabul ediyorum.</span></label>
  <div class="alan-tam form-alt"><button class="btn" type="submit">$btn</button><small>$not</small></div>
</form>
HTML;
  return layout(['path' => '/iletisim', 'title' => 'İletişim', 'description' => 'Alfalen ile iletişime geçin: web sitesi, özel yazılım ve proje ve yarışma danışmanlığı için telefon, WhatsApp ve iletişim formu.',
    'body' => <<<HTML
<section class="sayfa-bas"><div class="wrap"><h1>Bize ulaşın</h1><p class="lead">Web sitesi, yazılım ya da proje ve yarışma danışmanlığı talebinizi formdan iletin veya doğrudan WhatsApp’tan yazın.</p></div></section>
<section class="blok"><div class="wrap iletisim">
  <div class="iletisim-form">$msg$form</div>
  <aside class="iletisim-yan">
    <h2>Doğrudan iletişim</h2>
    <a class="kanal" href="$wa" target="_blank" rel="noopener">{$_(WA_ICON)}<span><b>WhatsApp</b>$phone</span></a>
    <a class="kanal" href="tel:$tel">{$_(PHONE_ICON)}<span><b>Telefon</b>$phone</span></a>
    <p class="kucuk">Sitenin sağ altındaki asistana da sorularınızı yazabilirsiniz.</p>
  </aside>
</div></section>
HTML]);
}

function page_kvkk(): string {
  $s = settings();
  $phone = esc($s['phoneDisplay'] ?? '');
  return layout(['path' => '/kvkk', 'title' => 'KVKK ve gizlilik', 'description' => 'Alfalen kişisel verilerin korunması aydınlatma metni.', 'body' => <<<HTML
<section class="sayfa-bas"><div class="wrap dar"><h1>KVKK aydınlatma metni ve gizlilik</h1></div></section>
<section class="blok"><div class="wrap dar metin">
<p>Bu metin, 6698 sayılı Kişisel Verilerin Korunması Kanunu kapsamında alfalen.com üzerinden paylaştığınız kişisel verilerin nasıl işlendiğini açıklar.</p>
<h2>Hangi verileri topluyoruz?</h2>
<p>İletişim formunda ve sohbet asistanında kendi isteğinizle yazdığınız ad soyad, işletme adı, telefon numarası ve mesaj içeriği. WhatsApp hattımıza yazdığınızda telefon numaranız, WhatsApp profil adınız ve mesajlarınız.</p>
<h2>Ne amaçla kullanıyoruz?</h2>
<p>Yalnızca size dönüş yapmak, sorularınızı cevaplamak ve talep ettiğiniz hizmet için teklif hazırlamak amacıyla. Verileriniz pazarlama listelerine eklenmez ve üçüncü kişilere satılmaz.</p>
<h2>Yapay zekâ asistanı</h2>
<p>Sitedeki sohbet penceresi ve WhatsApp hattımızdaki ilk cevaplar bir yapay zekâ asistanı tarafından verilir. Mesajlarınız, cevap üretilmesi için Anthropic (Claude) hizmetine iletilir. Asistan kişilik ya da psikolojik değerlendirme yapmaz; yalnızca yazdıklarınızdan kısa bir not çıkarır. Konuşmalar en geç 90 gün sonra silinir.</p>
<h2>Verileri kimlerle paylaşıyoruz?</h2>
<p>Hizmetin çalışması için gerekli altyapı sağlayıcılarıyla: barındırma (Hostinger), WhatsApp (Meta) ve yapay zekâ (Anthropic). Bu sağlayıcıların bir kısmının sunucuları yurt dışındadır.</p>
<h2>Haklarınız</h2>
<p>Kanunun 11. maddesi uyarınca verilerinizin işlenip işlenmediğini öğrenme, düzeltilmesini ya da silinmesini isteme haklarına sahipsiniz. Talebinizi WhatsApp ya da telefonla ($phone) iletebilirsiniz.</p>
<h2>Çerezler</h2>
<p>Site, reklam ya da izleme çerezi kullanmaz. Sohbet penceresi, konuşmanın sayfalar arasında sürmesi için yalnızca tarayıcı sekmeniz açıkken geçerli olan geçici bir kayıt tutar.</p>
</div></section>
HTML]);
}

// Asistanın bilgi kaynağı (arama motorlarına kapalı). Hizmetler ya da süreç değişince asistan da kendiliğinden güncellenir.
function bilgi_body(): string {
  $s = settings();
  $h = '<h2>Alfalen hakkında</h2><p>Alfalen; şirketlere web sitesi yapar. Bunun yanında şirketlerin yazılımla ilgili her türlü ihtiyacı için talep alır, iletişime geçer ve size özel yazılım geliştirir (randevu/sipariş/stok takibi, paneller, entegrasyonlar, WhatsApp yapay zekâ asistanı, otomasyon). Barındırma ve bakım da verir. Kurucusu Cem Yurtlak: 21 yıllık yazılım tecrübesi var; aynı zamanda STEM ve proje koordinatörü, robotik ve yapay zekâ alanında öğrencilerle TÜBİTAK, TEKNOFEST ve NASA Space Apps projeleri geliştiriyor. Projeyi baştan sona aynı kişiyle konuşursunuz. Antalya merkezli; Antalya’da yüz yüze görüşülebilir, isteyen online çalışabilir. Telefon ve WhatsApp: ' . esc($s['phoneDisplay'] ?? '') . '. Web: alfalen.com</p><h2>Hizmetler</h2>';
  foreach (HIZMETLER as [$k, $ad, $ozet, $m]) $h .= '<h3>' . esc($ad) . '</h3><p>' . esc($ozet) . '</p><ul>' . implode('', array_map(fn($x) => '<li>' . esc($x) . '</li>', $m)) . '</ul>';
  $h .= '<h2>Referanslar</h2>';
  foreach (REFERANSLAR as [$ad, $alan, $url, $etiket, $not]) $h .= '<p><b>' . esc($ad) . '</b> (' . esc($alan) . ', ' . esc($etiket) . '): ' . esc($not) . '</p>';
  $h .= '<h2>Çalışma süreci</h2><ol>' . implode('', array_map(fn($x) => '<li>' . esc($x[0]) . ': ' . esc($x[1]) . '</li>', SURECLER)) . '</ol>';
  $h .= '<h2>Sık sorulanlar</h2>' . implode('', array_map(fn($x) => '<p><b>' . esc($x[0]) . '</b> ' . esc($x[1]) . '</p>', SSS));
  $h .= '<h2>Fiyat (başlangıç fiyatları)</h2><ul>';
  foreach (FIYATLAR as [$ad, $tl, $ozet, $m]) $h .= '<li>' . esc($ad) . ': ' . esc($tl) . ' TL’den başlayan. ' . esc($ozet) . ' (' . esc(implode('; ', $m)) . ')</li>';
  foreach (FIYAT_EK as [$ad, $tl, $not]) $h .= '<li>' . esc($ad) . ': ' . esc($tl) . '. ' . esc($not) . '</li>';
  $h .= '</ul><p>' . esc(FIYAT_NOT) . ' Tüm fiyatlar: alfalen.com/fiyatlar</p>';
  return $h;
}
function page_bilgi(): string {
  return layout(['path' => '/bilgi', 'title' => 'Bilgi', 'noindex' => true, 'noChat' => true, 'body' => '<section class="blok"><div class="wrap dar metin">' . bilgi_body() . '</div></section>']);
}

function page_404(): string {
  return layout(['path' => '/404', 'title' => 'Sayfa bulunamadı', 'noindex' => true, 'body' => '<section class="sayfa-bas"><div class="wrap"><h1>Aradığınız sayfa bulunamadı</h1><p class="lead">Adres değişmiş olabilir.</p><p><a class="btn" href="/">Ana sayfaya dönün</a></p></div></section>']);
}
