<?php
// Rehberler, 2. grup (Aşama 26): Instagram içerik takvimiyle birlikte eklenen 8 rehber.
// Başlık ve açıklamalar REHBERLER sabitinde (rehber.php). Kural: paragraf içinde satır içi etiket (<b> vb.) yok.

function rehber_adimlar(array $adim): string {
  $li = '';
  foreach ($adim as [$b, $p]) $li .= '<li><h3>' . esc($b) . '</h3><p>' . esc($p) . '</p></li>';
  return '<ol class="rehber-adim">' . $li . '</ol>';
}
function rehber_kutu(string $baslik, string $metin): string {
  return '<div class="rehber-not"><h3 style="margin:0 0 .3rem;font-size:1rem">' . esc($baslik) . '</h3><p style="margin:0">' . esc($metin) . '</p></div>';
}
function rehber_blok(string $ic): string { return '<section class="blok"><div class="wrap dar metin">' . $ic . '</div></section>'; }

/* ---------- Google yorumları ---------- */
function rehber_google_yorumlari(): string {
  return rehber_blok(
    '<p>Yeni bir müşteri sizi Google Haritalar’da bulduğunda önce yıldızlara, sonra son yorumların tarihine bakar. Çok sayıda ve güncel yorum, hem müşterinin kararını hem de Google’daki sıranızı etkiler. Memnun müşterilerin çoğu yorum yazmaz; çünkü kimse istemez. Aşağıdaki 7 adım bunu değiştirir.</p>'
    . rehber_adimlar([
      ['Kısa yorum bağlantınızı alın', 'Google İşletme Profilinizde “Yorum iste” ya da “Daha fazla yorum alın” düğmesi size kısa bir bağlantı verir. Bu bağlantı, müşteriyi doğrudan yorum yazma ekranına götürür; aramak, bulmak, kaydırmak zorunda kalmaz.'],
      ['Doğru anda isteyin', 'En iyi an, hizmetin bittiği ve müşterinin memnun olduğu andır: araç teslim edilirken, tedavi bittiğinde, hesap ödenirken. “Memnun kaldıysanız iki cümle yazmanız bize çok yardımcı olur” demek yeterlidir.'],
      ['Bağlantıyı WhatsApp’tan gönderin', 'Yüz yüze rica ettikten sonra aynı gün WhatsApp’tan kısa bir teşekkür mesajıyla bağlantıyı gönderin. Akşam evde telefonuna bakan müşteri tek dokunuşla yazabilir.'],
      ['Kasada ya da masada QR kod olsun', 'Yorum bağlantısını QR koda çevirip kasaya, masaya, bekleme salonuna ya da faturanın altına koyun. Beklerken telefonuna bakan müşteri için en kolay yol budur.'],
      ['Her yoruma cevap verin', 'Teşekkür ederken müşterinin bahsettiği şeye değinin; kopyala-yapıştır cevaplar fark edilir. Cevap veren işletme, yeni yorum yazacak kişiye de “burası okuyor” mesajı verir.'],
      ['Olumsuz yorumu fırsata çevirin', 'Sakin, kısa ve çözüm odaklı yazın: özür, ne yaptığınız, iletişim kanalı. Tartışmaya girmeyin. Okuyan yeni müşteri yorumdan çok sizin cevabınıza bakar.'],
      ['Yasak olanlardan uzak durun', 'Yorum karşılığında indirim ya da hediye vermek, yalnızca memnun müşterilere yorum bağlantısı gönderip diğerlerini elemek ve sahte yorum Google kurallarına aykırıdır. Yorumlarınız silinebilir, profiliniz zarar görebilir.'],
    ])
    . rehber_kutu('Hazır mesaj', 'Merhaba, bugün bizi tercih ettiğiniz için teşekkür ederiz. Deneyiminizi Google’da iki cümleyle paylaşırsanız bizim için çok değerli olur. Bağlantı:')
    . '<p>Yorum bağlantınızı web sitenize, e-posta imzanıza ve WhatsApp hızlı yanıtlarınıza da ekleyin. İsterseniz sitenize gelen müşteriye yorum bağlantısını otomatik gönderen bir düzen de kurabiliriz.</p>'
  );
}

/* ---------- Web sitesi fiyatları ---------- */
function rehber_web_sitesi_fiyatlari(): string {
  return rehber_blok(
    '<p>“Web sitesi kaça yapılır?” sorusunun tek bir cevabı yok; çünkü fiyat, sitenin ne iş göreceğine göre değişir. Teklifleri karşılaştırırken neye para ödediğinizi bilirseniz hem fazla ödemezsiniz hem de sonradan sürpriz masrafla karşılaşmazsınız.</p>'
    . '<h2>Fiyatı belirleyen 6 şey</h2>'
    . rehber_adimlar([
      ['Sayfa sayısı ve içerik', 'Tek sayfalık tanıtım sitesi ile hizmetleri, ekibi, galerisi ve blogu olan kurumsal site aynı emeği istemez. Metinleri ve fotoğrafları kimin hazırlayacağı da fiyatı etkiler.'],
      ['Hazır şablon mu, size özel tasarım mı?', 'Hazır şablon ucuzdur ama binlerce sitede aynı görüntü vardır ve çoğu zaman yavaş açılır. Size özel tasarım daha hızlı, daha özgün ve markanıza uygundur.'],
      ['Dinamik özellikler', 'Online randevu, rezervasyon, ilan listesi, sipariş, üyelik, yönetim paneli ve yapay zekâ asistanı gibi özellikler siteyi bir yazılıma dönüştürür; fiyatı en çok değiştiren kalem budur.'],
      ['Dil sayısı', 'Antalya’da turizm ve sağlık gibi sektörlerde yabancı ziyaretçi için ikinci ve üçüncü dil çoğu zaman şarttır. Her dil, sitenin tamamının çevrilmesi ve ayrı arama sonuçları demektir.'],
      ['Google ayarları', 'Search Console, site haritası, sayfa başlıkları, hız ve Google İşletme Profili bağlantısı yapılmazsa site var ama bulunmaz. Teklifte bunların olup olmadığını sorun.'],
      ['Yıllık giderler', 'Alan adı ve barındırma (hosting) her yıl yenilenir. Bakım, güvenlik güncellemesi ve küçük değişikliklerin kime ve kaça yapılacağını baştan konuşun.'],
    ])
    . '<h2>Teklif alırken sorulacak 5 soru</h2>'
    . liste_h(['Alan adı kimin adına kayıtlı olacak? (Sizin adınıza olmalı)', 'Site telefonda kaç saniyede açılıyor? Örnek bir sitenin hızına birlikte bakalım', 'Metinleri ve fotoğrafları kim hazırlıyor?', 'Yayından sonra küçük değişiklikleri nasıl ve ne kadar sürede yapıyorsunuz?', 'Google ayarları ve Search Console kurulumu fiyata dahil mi?'])
    . rehber_kutu('Alfalen’de fiyatlar açık', 'Tanıtım sayfası, kurumsal web sitesi ve dinamik web sitesi paketlerinin başlangıç fiyatları ve her pakette neler olduğu Fiyatlar sayfasında yazıyor. Her paket için örnek siteleri de açıp inceleyebilirsiniz.')
    . '<p><a href="/fiyatlar">Fiyatlar sayfası</a> · <a href="/ornek-siteler">Örnek siteler</a></p>'
  );
}

/* ---------- WhatsApp Business ayarları ---------- */
function rehber_whatsapp_business(): string {
  return rehber_blok(
    '<p>Müşterilerin çoğu işletmeye artık telefonla değil WhatsApp’tan ulaşıyor. WhatsApp Business uygulamasında birkaç ayarı açmak, cevapsız kalan mesajları ve “fiyat neydi?” sorularını belirgin azaltır. Hepsi uygulamanın Ayarlar → İşletme araçları bölümünde.</p>'
    . rehber_adimlar([
      ['İşletme profilini eksiksiz doldurun', 'Adres, çalışma saatleri, kategori, açıklama, e-posta ve web sitesi. Müşteri sohbeti açtığında bu bilgileri profilinizde görür; aynı soruyu size sormaz.'],
      ['Karşılama mesajı açın', 'Size ilk kez yazan ya da uzun süredir yazmayan kişiye otomatik giden kısa bir mesaj: kim olduğunuz, ne kadar sürede döndüğünüz ve en sık sorulan bilgiye bağlantı.'],
      ['Uzakta mesajını çalışma saatlerine bağlayın', 'Kapalıyken yazan kişiye ne zaman döneceğinizi söyleyen mesaj. Cevapsız kalan mesaj, müşterinin rakibe yazması demektir.'],
      ['Hızlı yanıtlar oluşturun', 'Fiyat listesi, adres ve yol tarifi, ödeme bilgisi, randevu kuralları gibi her gün yazdığınız cevapları kaydedin; sohbette “/” yazınca hepsi listelenir.'],
      ['Katalog ekleyin', 'Ürün ya da hizmetlerinizi fotoğraf, kısa açıklama ve fiyatla katalog olarak ekleyin. Müşteriye tek tek fotoğraf göndermek yerine katalog bağlantısı paylaşırsınız.'],
      ['Etiketlerle takip edin', '“Yeni müşteri”, “Teklif gönderildi”, “Ödeme bekleniyor”, “Tamamlandı” gibi etiketlerle hangi konuşmanın nerede kaldığını kaybetmezsiniz.'],
      ['Kısa bağlantınızı her yere koyun', 'wa.me/90… biçimindeki bağlantınızı ya da QR kodunuzu web sitenize, Google profilinize, kartvizitinize ve vitrininize ekleyin.'],
    ])
    . rehber_kutu('Bir adım ötesi', 'Uygulamadaki otomatik mesajlar sabittir: “Fiyat ne kadar, yarın müsait misiniz?” gibi soruları cevaplayamaz. Gece gelen soruları da sizin bilgilerinizle cevaplayan bir yapay zekâ asistanı WhatsApp hattınızda çalışabilir.')
    . '<p><a href="/whatsapp-asistani">WhatsApp yapay zekâ asistanı</a></p>'
  );
}

/* ---------- Alan adı ---------- */
function rehber_alan_adi(): string {
  return rehber_blok(
    '<p>Alan adı (domain), sitenizin adresidir ve işletmenizin dijital tapusu gibidir. En sık karşılaşılan sorun da tam burada başlar: alan adı, siteyi yapan kişinin ya da firmanın üzerine kaydedilmiştir; işler bozulunca işletme kendi adresine ulaşamaz.</p>'
    . rehber_adimlar([
      ['Alan adı sizin adınıza kayıtlı olsun', 'Kayıt sahibi (registrant) bilgilerinde sizin ya da şirketinizin adı yazmalı. Siteyi yapan kişi yalnızca teknik yönetici olabilir.'],
      ['Yönetim paneline siz de girebilin', 'Alan adını aldığınız firmanın paneline kendi e-postanız ve şifrenizle girebilmelisiniz. Şifre yalnızca bir başkasındaysa, adresiniz de onun elindedir.'],
      ['Otomatik yenilemeyi açın', 'Süresi dolan alan adı birkaç hafta içinde başkasının alabileceği duruma gelir. Otomatik yenileme açık olsun ve kayıtlı kartın son kullanma tarihini kontrol edin.'],
      ['Kısa, okunur ve söylenebilir seçin', 'Telefonda harf harf anlatmak zorunda kalmayacağınız bir ad seçin. Türkçe karakter ve tire kullanmamak, yanlış yazılma ihtimalini azaltır.'],
      ['.com mu, .com.tr mi?', 'Türkiye’de hizmet veriyorsanız .com.tr güven verir ve artık belge istenmeden alınabiliyor. Yurt dışından müşteri bekliyorsanız .com daha bilinir. Mümkünse ikisini de alıp birini diğerine yönlendirin.'],
      ['Kurumsal e-postayı unutmayın', 'info@isletmeniz.com gibi bir adres, gmail adresine göre çok daha güven verir ve alan adınızla birlikte kurulabilir.'],
    ])
    . rehber_kutu('2 dakikalık kontrol', 'Alan adınızın kime kayıtlı olduğunu ve ne zaman sona ereceğini “whois” sorgusuyla görebilirsiniz. .com.tr adresleri için bu bilgi TRABİS üzerinden, diğerleri için alan adı firmasının whois sayfasından sorgulanır. Bitiş tarihi yakınsa ya da sahibi siz değilseniz hemen ilgilenin.')
    . '<p>Alan adınızın sizin üzerinize geçmesi ya da yeni bir alan adı seçimi için yardım isterseniz WhatsApp’tan yazabilirsiniz.</p>'
  );
}

/* ---------- KVKK ve yasal metinler ---------- */
function rehber_yasal_metinler(): string {
  return rehber_blok(
    '<p>İletişim formu olan, çerez kullanan ya da online satış yapan her web sitesi kişisel veri işler. Aşağıdaki metinler hem yasal yükümlülüklerin önemli bir kısmını karşılar hem de ziyaretçiye “burası ciddi bir işletme” mesajı verir. Metinlerin içeriği işletmenizin gerçekte ne yaptığını anlatmalı; başka bir siteden kopyalanmış metin, işletmenizi korumaz.</p>'
    . rehber_adimlar([
      ['KVKK aydınlatma metni', '6698 sayılı Kişisel Verilerin Korunması Kanunu’na göre veri toplarken kişiyi bilgilendirmeniz gerekir: hangi verileri, hangi amaçla, hangi hukuki sebeple topladığınız, kimlere aktardığınız, ne kadar sakladığınız ve kişinin haklarını nasıl kullanacağı.'],
      ['Formlarda onay ve bilgilendirme', 'İletişim ve randevu formlarının yanında aydınlatma metnine bağlantı olmalı. Pazarlama amaçlı mesaj göndermek istiyorsanız bunun için ayrı ve önceden işaretlenmemiş bir onay kutusu kullanın.'],
      ['Çerez politikası ve çerez tercihi', 'Sitenin çalışması için zorunlu olmayan çerezler (ör. reklam ve istatistik çerezleri) için ziyaretçinin onayı alınmalı; tercih, reddetme seçeneği de sunan bir pencereyle sorulmalı. Hangi çerezleri ne amaçla kullandığınızı çerez politikasında yazın.'],
      ['Online satış yapıyorsanız', 'Ön bilgilendirme formu, mesafeli satış sözleşmesi, cayma hakkı ve iade koşulları ödeme öncesinde müşteriye gösterilmeli. Elektronik ticaret yapan işletmelerin ETBİS kaydı da sitede yer almalı.'],
      ['Ticari ileti onayı', 'SMS ve e-posta ile kampanya göndermek için alıcının onayı gerekir; onaylar İleti Yönetim Sistemi’ne (İYS) kaydedilir. Onay vermeyen kişiye toplu kampanya mesajı göndermeyin.'],
      ['İletişim ve künye bilgileri', 'İşletme unvanı, adres, telefon ve e-posta sitede açıkça yazmalı. Ticaret siciline kayıtlı işletmeler için bu bilgiler aynı zamanda güven unsurudur.'],
    ])
    . rehber_kutu('VERBİS', 'Bazı işletmelerin Veri Sorumluları Sicil Bilgi Sistemine (VERBİS) kayıt olması gerekir; çalışan sayısı ve yıllık bilanço gibi ölçütlere göre istisnalar vardır. Kendi durumunuzu güncel Kurul kararlarına göre kontrol edin.')
    . '<p>Bu rehber genel bir kontrol listesidir; metinlerin işletmenize göre hazırlanması gerekir. Yaptığımız sitelerde aydınlatma metni, çerez tercih penceresi ve form onayları kurulumun parçasıdır.</p>'
  );
}

/* ---------- Google'da neden çıkmıyor ---------- */
function rehber_google_da_cikmiyor(): string {
  return rehber_blok(
    '<p>Önce kısa bir test: Google’a site:alanadiniz.com yazın (kendi adresinizle). Hiç sonuç çıkmıyorsa Google sitenizi henüz dizine eklememiş demektir. Sonuç çıkıyor ama işletme adınızla aradığınızda bulunmuyorsanız sorun başkadır. En sık 8 sebep:</p>'
    . rehber_adimlar([
      ['Site Google’a hiç bildirilmemiş', 'Google Search Console’a ekli değilse ve site haritası gönderilmediyse, Google sitenizi kendiliğinden bulmak için haftalarca bekleyebilir.'],
      ['Arama motorları engellenmiş', 'Yapım aşamasında açılan “arama motorlarının dizine eklemesini engelle” ayarı ya da robots.txt dosyasındaki bir satır yayından sonra unutulmuş olabilir. Search Console bunu “noindex” ya da “robots.txt tarafından engellendi” olarak gösterir.'],
      ['Site çok yeni', 'Yeni bir alan adının aramalarda yer edinmesi zaman alır. Bu sürede Google İşletme Profili ve sosyal medya hesaplarından siteye bağlantı vermek süreci hızlandırır.'],
      ['Sayfaların başlığı ve açıklaması yok', 'Her sayfanın, ne anlattığını söyleyen ayrı bir başlığı olmalı. Tüm sayfaların başlığı “Ana sayfa” ise Google neyi kime göstereceğini bilemez.'],
      ['İçerik yazı değil, görsel', 'Hizmetler, fiyat listesi ya da menü yalnızca fotoğraf ya da afiş olarak eklenmişse Google o yazıları okuyamaz. Önemli bilgiler sayfada metin olarak yer almalı.'],
      ['Telefonda yavaş ya da bozuk', 'Google siteyi telefon görünümüyle değerlendirir. Yavaş açılan, yazıları taşan ya da düğmeleri iç içe geçen sayfalar geride kalır.'],
      ['Google İşletme Profili bağlı değil', 'Yerel aramalarda (“yakınımdaki diş hekimi” gibi) haritadaki sonuçlar öne çıkar. Profilde web sitesi bağlantısı yoksa siteniz bu trafikten pay alamaz.'],
      ['Adres ve telefon tutarsız', 'Sitede, Google profilinde ve diğer platformlarda farklı adres ya da telefon yazıyorsa Google hangisinin doğru olduğuna güvenmez.'],
    ])
    . rehber_kutu('Ne yapmalı?', 'Search Console’a girip “Sayfalar” raporuna bakın: hangi sayfaların neden dizine eklenmediği orada yazar. Search Console hesabınız yoksa ilk iş onu kurmak olmalı.')
    . '<p>Sitenizin neden çıkmadığına birlikte bakmamızı isterseniz adresinizi WhatsApp’tan gönderin.</p>'
  );
}

/* ---------- Yapay zekâ komutları ---------- */
function rehber_yapay_zeka_komutlari(): string {
  $k = [
    ['Olumsuz yoruma cevap', 'Bir müşterimiz Google’da şu yorumu yazdı: [yorumu yapıştırın]. İşletmemiz [sektör]. Özür dileyen, savunmaya geçmeyen, sorunu nasıl çözdüğümüzü anlatan ve iletişim için WhatsApp numaramızı veren, 3 cümlelik nazik bir cevap yaz.'],
    ['Hizmet açıklaması', '[Hizmet adı] hizmetimizi web sitemiz için anlat. Hedef müşteri: [kim]. Fayda odaklı, sade Türkçe, en fazla 80 kelime; sonuna “Randevu için WhatsApp’tan yazın” cümlesini ekle. Abartılı ifade kullanma.'],
    ['Menü ya da fiyat listesi çevirisi', 'Aşağıdaki menüyü İngilizce, Almanca ve Rusçaya çevir. Yemek adlarını yerel adıyla bırakıp yanına kısa açıklama ekle; fiyatları değiştirme: [menüyü yapıştırın]'],
    ['WhatsApp hızlı yanıtları', 'İşletmemiz [sektör, şehir]. Müşterilerin en sık sorduğu 8 soruyu ve her birine WhatsApp’ta kullanabileceğim 1-2 cümlelik hazır cevabı yaz. Bilgiler: [adres, saatler, fiyatlar].'],
    ['Teklif e-postası', 'Şu talebe kibar ve net bir teklif e-postası yaz: [talep]. Fiyat [tutar] + KDV, süre [gün]. Kapsamı maddeler hâlinde yaz, sonunda bir sonraki adımı tek cümleyle sor.'],
    ['Sık sorulan sorular', 'Web sitemiz için [sektör] işletmesine uygun 10 sık sorulan soru ve kısa cevaplarını yaz. Bilmediğin bilgi için [buraya yazın] diye boşluk bırak, uydurma.'],
    ['Kampanya duyurusu', '[Kampanya] için web sitemizdeki duyuru şeridine 1 cümle, WhatsApp durumuna 2 cümle ve müşterilere gidecek SMS için 1 cümlelik üç farklı metin yaz. Son tarih: [tarih].'],
    ['İş ilanı', '[Pozisyon] için iş ilanı yaz: işin tanımı, aradığımız özellikler, çalışma saatleri ve başvuru yolu. Samimi ama profesyonel olsun, 150 kelimeyi geçmesin.'],
    ['Zor müşteriye cevap', 'Müşteri şunu yazdı: [mesaj]. Sakin, saygılı ve sınırlarımızı koruyan bir cevap yaz. Suçlama yapma, çözüm öner, gerekirse telefonla görüşmeyi teklif et.'],
    ['Sözleşme ya da yazıyı özetleme', 'Aşağıdaki metni bir işletme sahibinin anlayacağı dilde 5 maddede özetle; benim için önemli olan tarihleri, ücretleri ve yükümlülükleri ayrıca listele: [metni yapıştırın]'],
  ];
  $h = '';
  foreach ($k as $i => [$b, $p]) $h .= '<li><h3>' . esc($b) . '</h3><p class="komut">' . esc($p) . '</p></li>';
  return rehber_blok(
    '<p>ChatGPT, Claude ya da Gemini gibi yapay zekâ araçları, iyi bir komutla işletmenizin günlük yazı işlerini dakikalara indirir. Köşeli parantezli yerleri kendi bilgilerinizle doldurup kopyalayın. Kişisel müşteri bilgilerini (ad, telefon, sağlık bilgisi) bu araçlara yapıştırmayın.</p>'
    . '<style>.komut{font-family:ui-monospace,Menlo,Consolas,monospace;font-size:.88rem;background:#F6F5FB;border-radius:10px;padding:.7rem .8rem}</style>'
    . '<ol class="rehber-adim">' . $h . '</ol>'
    . rehber_kutu('İpucu', 'Cevap beğenmezseniz baştan yazdırmak yerine “daha kısa”, “daha resmi”, “madde madde” gibi tek bir düzeltme isteyin. Yapay zekânın yazdığı fiyat, tarih ve yasal bilgileri yayınlamadan önce mutlaka kontrol edin.')
    . '<p>Aynı yapay zekâ, sitenizde ve WhatsApp hattınızda müşterilere sizin bilgilerinizle cevap verecek şekilde de kurulabilir.</p><p><a href="/rehber/asistan">Asistanı örnek sitelerde deneyin</a></p>'
  );
}

/* ---------- Otelde doğrudan rezervasyon ---------- */
function rehber_direkt_rezervasyon(): string {
  return rehber_blok(
    '<p>Rezervasyon platformları misafir getirir ama her rezervasyondan ciddi bir komisyon alır ve misafirle ilişkiyi kendi elinde tutar. Amaç platformlardan çıkmak değil; sizi zaten bulan misafirin, rezervasyonu doğrudan sizden yapmasını kolaylaştırmaktır.</p>'
    . rehber_adimlar([
      ['Sitede anlık müsaitlik ve fiyat', 'Misafir “müsait mi, kaç para?” sorusunun cevabını sitenizde göremezse platforma döner. Tarih seçince fiyatı gösteren bir rezervasyon formu, doğrudan rezervasyonun temelidir.'],
      ['Doğrudan rezervasyona küçük bir ayrıcalık', 'Kahvaltı, geç çıkış, havalimanı transferi ya da oda yükseltme gibi bir avantajı yalnızca sitenizden rezervasyon yapanlara sunun ve bunu açıkça yazın. Sözleşmenizin fiyat eşitliği şartlarını kontrol etmeyi unutmayın.'],
      ['Google’ın otel aramalarında yer alın', 'Google’da otelinizi arayan kişi fiyat karşılaştırma kutusunu görür. Rezervasyon sisteminiz destekliyorsa bu kutuda kendi sitenizin bağlantısının da çıkmasını sağlayabilirsiniz.'],
      ['Gece gelen soruyu sabaha bırakmayın', 'Yurt dışındaki misafir sizin gecenizde yazar. Cevap sabah gelirse misafir çoktan platformdan rezervasyon yapmıştır. Sitede ve WhatsApp’ta kendi dilinde anında cevap veren bir asistan bu farkı kapatır.'],
      ['Siteyi misafirin dilinde sunun', 'Almanca, Rusça ya da İngilizce arayan misafir sitenizi kendi dilinde bulursa güveni artar; her dil, ayrı arama sonuçlarında görünmeniz demektir.'],
      ['Eski misafirlerle bağı koruyun', 'Konaklamadan sonra teşekkür mesajı ve bir sonraki sezon için doğrudan rezervasyon ayrıcalığı gönderin. Bunun için misafirin ticari ileti onayı olmalı.'],
    ])
    . rehber_kutu('Örnek', 'Lavanta Koy Otel örnek sitesinde tarih seçince müsaitlik ve fiyat görünüyor, asistan misafirin sorularını kendi dilinde cevaplıyor. Kendiniz deneyebilirsiniz.')
    . '<p><a href="/ornek/lavanta-koy-otel" target="_blank" rel="noopener">Lavanta Koy Otel örnek sitesi</a> · <a href="/web-sitesi/otel">Oteller için web sitesi</a></p>'
  );
}

/* ---------- Google aramalarında görünmek için site ayarları (Aşama 34) ---------- */
function rehber_google_ayarlari(): string {
  return rehber_blok(
    '<p>Google’da görünmenin teknik tarafı tek bir yerden yönetilir: Google Search Console. Google’ın kendi aracıdır, kurulumu yarım saat sürer ve sitenizin Google gözünden nasıl göründüğünü gösterir. Aşağıdaki 12 ayarı, kendi yaptığımız ve yönettiğimiz sitelerde Search Console raporlarını tek tek inceleyerek derledik.</p>'
    . rehber_adimlar([
      ['Search Console’a “Alan adı” mülkü olarak ekleyin', 'URL ön eki yerine Alan adı seçeneğini kullanın; www’lu, www’suz, http, https ve alt alan adları tek raporda toplanır. Doğrulama, alan adınızın DNS ayarlarına eklenen bir TXT kaydıyla yapılır. Bu kaydı sonradan silmeyin, silerseniz erişiminiz düşer.'],
      ['Site haritasını gönderin', 'Site haritası (genellikle alanadiniz.com/sitemap.xml) Google’a hangi sayfaların var olduğunu söyler. Search Console’da Site Haritaları bölümüne ekleyin; durum “Başarılı” olmalı ve bulunan sayfa sayısı sitenizdeki gerçek sayfa sayısına yakın olmalı.'],
      ['Site haritasında yalnızca açılan sayfalar olsun', 'Yönlenen, bulunamayan ya da arama motorlarına kapatılmış sayfalar site haritasında yer almamalı. Google bu çelişkiyi “site haritasındaki sayfaların dizine eklenmesi engellendi” uyarısıyla bildirir.'],
      ['robots.txt dosyasını kontrol edin', 'alanadiniz.com/robots.txt adresini açın. Yönetim paneli gibi bölümleri kapatmak doğru, ama tüm siteyi kapatan bir satır olmamalı. Dosyanın sonuna site haritasının adresini yazmak Google’ın işini kolaylaştırır.'],
      ['“noindex” etiketini yalnızca bilerek kullanın', 'Yapım aşamasında açılan “arama motorlarına kapat” ayarı yayından sonra unutulursa site hiç çıkmaz. KVKK, teşekkür ya da deneme sayfaları gibi bilerek gizlediğiniz sayfalar için raporda “doğrulama başarısız” görünmesi ise sorun değildir.'],
      ['Siteniz tek bir adreste açılsın', 'http ile https, www’lu ile www’suz adresler tek bir adrese kalıcı (301) yönlenmeli. Her sayfa da “standart” (canonical) etiketiyle kendi asıl adresini göstermeli. Aksi hâlde Google aynı sayfanın birkaç kopyasını görür ve hangisini göstereceğine kendisi karar verir.'],
      ['Kaldırdığınız sayfaları doğru kapatın', 'Taşınan sayfayı yeni karşılığına 301 ile yönlendirin. Tamamen kalkan sayfa (satılan ürün, biten kampanya) “bulunamadı” (404) ya da “kaldırıldı” (410) yanıtı vermeli. Hepsini ana sayfaya yönlendirmek kolay görünür ama Google bunu “soft 404” sayar.'],
      ['Boş sayfa yayınlamayın', 'İçeriği olmayan ama normal açılan sayfalar (stokta ürün kalmayan liste, bilgisi girilmemiş ilan) raporda “Soft 404” olarak çıkar. Bu sayfalar ya doldurulmalı ya da kapatılmalı.'],
      ['HTTPS ve hız raporları temiz olsun', 'HTTPS raporunda “HTTPS olmayan URL” sayısı sıfır olmalı. Önemli Web Verileri raporu, sitenizin gerçek ziyaretçilerin telefonunda ne kadar hızlı açıldığını gösterir; “Yavaş” görünen sayfalar sıralamada geride kalır.'],
      ['Her sayfanın kendi başlığı ve açıklaması olsun', 'Arama sonucunda görünen mavi başlık ve altındaki iki satır, sayfanın başlık ve açıklama etiketlerinden gelir. Her sayfaya ne anlattığını söyleyen ayrı bir başlık ve açıklama yazın.'],
      ['Yapılandırılmış veri ekleyin', 'İşletme bilgileri (adres, telefon, çalışma saatleri), sık sorulan sorular, etkinlikler ve ürünler, Google’ın anlayacağı özel bir formatla sayfaya eklenebilir. Search Console’daki Geliştirmeler bölümü eksik alanları gösterir; uyarı gelirse eksik alanı tamamlayıp “Düzeltmeyi doğrula” deyin.'],
      ['Yeni sayfa ekleyince Google’a haber verin', 'Üstteki arama kutusuna sayfanın adresini yazın ve “Dizine eklenmesini iste” düğmesine basın. Günlük bir sınır vardır, önemli sayfaları seçin. Siteniz birden fazla dildeyse diller hreflang etiketiyle birbirine bağlanmalı.'],
    ])
    . rehber_kutu('Raporda korkutan ama çoğu zaman normal olanlar', '“Keşfedildi, şu anda dizine eklenmiş değil” yeni sayfalarda normaldir, Google sırayla tarar. “Yönlendirmeli sayfa” çoğunlukla http ve www yönlendirmeleridir. “Doğru standart etikete sahip alternatif sayfa” ise Google’ın kopyayı değil asıl sayfayı seçtiğini gösterir. Bunlar için bir şey yapmanız gerekmez.')
    . rehber_kutu('Ayda bir 5 dakika', 'Search Console’un e-posta bildirimlerini açık tutun ve ayda bir Güvenlik Sorunları ile Manuel İşlemler bölümlerine bakın; ikisinde de “sorun algılanmadı” yazmalı. Sağ üstteki zil simgesindeki iletileri okuyun.')
    . '<p>Bu ayarlar bizim yaptığımız sitelerde kurulumun parçasıdır. Sitenizin Search Console raporlarına birlikte bakmamızı isterseniz WhatsApp’tan yazın.</p><p><a href="/rehber/google-da-cikmiyor">Siteniz Google’da neden çıkmıyor? 8 sebep</a> · <a href="/rehber/google">Google’da “yakınımdaki” aramalarında öne çıkmak</a></p>'
  );
}
