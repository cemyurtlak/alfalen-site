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
    '<p class="rehber-not"><a href="/rehber/komut-olusturucu">Komut oluşturucu</a>: işletmenize özel komutu birkaç seçimle hazırlayın. <a href="/rehber/komut-arsivi">100 komut arşivi</a>: 10 başlıkta hazır komutlar.</p>'
    . '<p>ChatGPT, Claude ya da Gemini gibi yapay zekâ araçları, iyi bir komutla işletmenizin günlük yazı işlerini dakikalara indirir. Köşeli parantezli yerleri kendi bilgilerinizle doldurup kopyalayın. Kişisel müşteri bilgilerini (ad, telefon, sağlık bilgisi) bu araçlara yapıştırmayın.</p>'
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

/* ---------- Yapay zekâ komut oluşturucu (Aşama 37) ---------- */
// Form metinleri HTML'de (çeviri sözlüğüyle 7 dile çevrilir); oluşturulan komut JS'te: Türkçe sayfada Türkçe,
// diğer dillerde İngilizce komut + "cevabı şu dilde yaz" satırı (yapay zekâ araçları İngilizce komutu en iyi anlar).
function rehber_komut_olusturucu(): string {
  $dil = I18n::lang();
  $T = [
    'tr' => [
      'gorev' => [
        'instagram' => ['deneyimli bir sosyal medya içerik yazarı', 'işletmemiz için bir Instagram gönderi açıklaması yaz', 'İlk cümle merak uyandıran bir kanca olsun; 3–5 kısa paragraf; sonda tek bir çağrı (ör. “WhatsApp’tan yazın”); en fazla 5 hashtag'],
        'yorum' => ['müşteri ilişkileri uzmanı', 'aşağıdaki Google yorumuna işletme adına bir cevap yaz', '3–4 cümle; teşekkürle ya da özürle başla; somut bir çözüm söyle; savunmaya geçme, müşteriyi suçlama; kişisel bilgi isteme'],
        'whatsapp' => ['müşteri hizmetleri yöneticisi', 'müşterilerin en sık sorduğu 8 soruyu ve WhatsApp’ta kullanacağım hazır cevaplarını yaz', 'Soru – cevap listesi; her cevap en fazla 2 cümle'],
        'hizmet' => ['web sitesi metin yazarı', 'web sitemiz için bir hizmet ya da ürün açıklaması yaz', 'Kısa bir başlık, 2 kısa paragraf, 3 maddelik fayda listesi ve tek cümlelik bir çağrı'],
        'kampanya' => ['pazarlama uzmanı', 'kampanyamız için üç duyuru metni yaz: site şeridi için 1 cümle, Instagram hikâyesi için 2 cümle, SMS için 1 cümle', 'Üç ayrı başlık altında; son tarihi açıkça yaz'],
        'eposta' => ['profesyonel bir yazışma asistanı', 'müşteriye gönderilecek bir e-posta yaz', 'Konu satırı, selamlama, kısa gövde ve net bir sonraki adım'],
        'sss' => ['web sitesi içerik editörü', 'web sitemiz için 10 sık sorulan soru ve kısa cevaplarını yaz', 'Soru kalın, cevap 1–2 cümle'],
        'ceviri' => ['turistik işletmelerin menü ve tanıtım metinlerini çeviren bir çevirmen', 'aşağıdaki metni İngilizce, Almanca, Rusça, Arapça ve Fransızcaya çevir', 'Her dil ayrı başlık altında. Yemek, oda ve yer adlarını çevirme, Türkçe bırak; altına ne olduğunu bir kısa cümleyle yaz. Yemeklerde içindekileri belirt: fıstık/kuruyemiş, süt, gluten, acı, et türü (kuzu, dana, tavuk…). Sonunda her çeviriyi tekrar Türkçeye çevir ve anlamı kayan yerleri işaretle'],
      ],
      'tur' => ['otel' => 'otel / pansiyon', 'restoran' => 'restoran / kafe', 'klinik' => 'sağlık kliniği', 'guzellik' => 'güzellik salonu', 'emlak' => 'emlak ofisi', 'spor' => 'spor / pilates stüdyosu', 'magaza' => 'mağaza', 'diger' => 'işletme'],
      'ton' => ['samimi' => 'samimi ve sıcak; “siz” diye hitap et', 'kurumsal' => 'kurumsal ve güven veren', 'kisa' => 'kısa, net ve süssüz'],
      'uzun' => ['kisa' => 'yaklaşık 50 kelime', 'orta' => 'yaklaşık 120 kelime', 'uzun' => 'yaklaşık 250 kelime'],
      'l' => ['Sen %s olarak çalışıyorsun.', 'Görev: %s.', 'İşletme: %s.', 'Bilmen gerekenler: %s', '[fiyat, çalışma saatleri, adres, kampanya gibi önemli bilgileri buraya yazın]', 'Biçim: %s.', 'Ton: %s. Uzunluk: %s.', 'Kurallar: Bilmediğin bilgiyi uydurma, köşeli parantezle boşluk bırak. Abartılı ifade ve emoji yığını kullanma. Kişisel müşteri bilgisi isteme.', 'Yazmaya başlamadan önce eksik bir bilgi varsa bana en fazla 2 soru sor.', 'Türkçe yaz.', '[işletme adı ve şehir]', 'Yorum metni: %s', '[yorumu buraya yapıştırın]', 'Çevrilecek metin: %s', '[menünüzü ya da oda açıklamanızı buraya yapıştırın]'],
    ],
    'en' => [
      'gorev' => [
        'instagram' => ['an experienced social media copywriter', 'write an Instagram post caption for our business', 'Start with a curiosity hook; 3–5 short paragraphs; one call to action at the end (e.g. “message us on WhatsApp”); at most 5 hashtags'],
        'yorum' => ['a customer relations specialist', 'write a reply on behalf of the business to the Google review below', '3–4 sentences; start with thanks or an apology; offer a concrete solution; do not get defensive or blame the customer; do not ask for personal data'],
        'whatsapp' => ['a customer service manager', 'write the 8 questions customers ask most often and ready-made WhatsApp replies for each', 'Question–answer list; each answer at most 2 sentences'],
        'hizmet' => ['a website copywriter', 'write a service or product description for our website', 'A short headline, 2 short paragraphs, a 3-item benefit list and a one-sentence call to action'],
        'kampanya' => ['a marketing specialist', 'write three announcements for our campaign: 1 sentence for the website banner, 2 sentences for an Instagram story, 1 sentence for an SMS', 'Under three separate headings; state the end date clearly'],
        'eposta' => ['a professional correspondence assistant', 'write an email to a customer', 'Subject line, greeting, short body and a clear next step'],
        'sss' => ['a website content editor', 'write 10 frequently asked questions with short answers for our website', 'Question in bold, answer in 1–2 sentences'],
        'ceviri' => ['a menu and promotional-text translator for tourism businesses', 'translate the text below into English, German, Russian, Arabic and French', 'Each language under its own heading. Do not translate dish, room or place names; keep them in Turkish and add one short sentence explaining what they are. For dishes, list what is inside: nuts, dairy, gluten, spicy, type of meat (lamb, beef, chicken…). At the end, translate each version back into Turkish and mark any place where the meaning shifted'],
      ],
      'tur' => ['otel' => 'hotel / guesthouse', 'restoran' => 'restaurant / café', 'klinik' => 'health clinic', 'guzellik' => 'beauty salon', 'emlak' => 'real estate office', 'spor' => 'gym / pilates studio', 'magaza' => 'shop', 'diger' => 'business'],
      'ton' => ['samimi' => 'friendly and warm', 'kurumsal' => 'professional and trustworthy', 'kisa' => 'short, clear and plain'],
      'uzun' => ['kisa' => 'about 50 words', 'orta' => 'about 120 words', 'uzun' => 'about 250 words'],
      'l' => ['You are working as %s.', 'Task: %s.', 'Business: %s.', 'What you need to know: %s', '[write key details here: prices, opening hours, address, offers]', 'Format: %s.', 'Tone: %s. Length: %s.', 'Rules: Do not make up information you do not know; leave a gap in square brackets. Avoid exaggeration and piles of emojis. Do not ask for personal customer data.', 'If any information is missing, ask me at most 2 questions before you start writing.', 'Write the answer in %s.', '[business name and city]', 'Review text: %s', '[paste the review here]', 'Text to translate: %s', '[paste your menu or room description here]'],
    ],
  ];
  $dilAd = ['en' => 'English', 'ru' => 'Russian', 'de' => 'German', 'es' => 'Spanish', 'fr' => 'French', 'ar' => 'Arabic'];
  $veri = $dil === 'tr' ? $T['tr'] : $T['en'] + ['dilAd' => $dilAd[$dil] ?? 'English'];
  $sec = fn($ad, $ops) => '<label class="ko-alan"><span>' . esc($ad[0]) . '</span><select id="ko-' . $ad[1] . '">' . implode('', array_map(fn($k, $v) => '<option value="' . $k . '">' . esc($v) . '</option>', array_keys($ops), $ops)) . '</select></label>';
  $form = '<div class="ko">'
    . $sec(['İşletme türü', 'tur'], ['otel' => 'Otel / pansiyon', 'restoran' => 'Restoran / kafe', 'klinik' => 'Sağlık kliniği', 'guzellik' => 'Güzellik salonu', 'emlak' => 'Emlak ofisi', 'spor' => 'Spor / pilates stüdyosu', 'magaza' => 'Mağaza', 'diger' => 'Diğer'])
    . $sec(['Ne yazdırmak istiyorsunuz?', 'gorev'], ['instagram' => 'Instagram gönderi metni', 'yorum' => 'Google yorumuna cevap', 'whatsapp' => 'WhatsApp hazır cevapları', 'hizmet' => 'Web sitesi hizmet açıklaması', 'kampanya' => 'Kampanya duyurusu', 'eposta' => 'Müşteriye e-posta', 'sss' => 'Sık sorulan sorular', 'ceviri' => 'Menü / oda açıklaması çevirisi (5 dil)'])
    . $sec(['Ton', 'ton'], ['samimi' => 'Samimi', 'kurumsal' => 'Kurumsal', 'kisa' => 'Kısa ve net'])
    . $sec(['Uzunluk', 'uzun'], ['kisa' => 'Kısa', 'orta' => 'Orta', 'uzun' => 'Uzun'])
    . '<label class="ko-alan ko-tam"><span>İşletme adı ve şehir</span><input id="ko-ad" type="text" maxlength="80" placeholder="Örnek: Mavi Ev Pansiyon, Kaleiçi / Antalya"></label>'
    . '<label class="ko-alan ko-tam"><span id="ko-e1">Önemli bilgiler (isteğe bağlı)</span><span id="ko-e2" hidden>Yorumun metni</span><span id="ko-e3" hidden>Çevrilecek metin (menü, oda açıklaması…)</span><textarea id="ko-bilgi" rows="3" maxlength="1500" placeholder="Fiyatlar, çalışma saatleri, kampanya, adres…"></textarea></label>'
    . '<div class="ko-tam"><b>Hazır komutunuz</b><pre id="ko-cikti" class="komut" aria-live="polite"></pre><button type="button" class="btn" id="ko-kopyala">Komutu kopyala</button> <span id="ko-tamam" hidden>Kopyalandı ✓</span></div>'
    . '</div>';
  $js = '<script>(function(){var V=' . json_encode($veri, JSON_UNESCAPED_UNICODE) . ';function g(i){return document.getElementById("ko-"+i)}function f(s,a){return s.replace("%s",a)}'
    . 'function yap(){var k=V.gorev[g("gorev").value],L=V.l,ad=g("ad").value.trim()||L[10],b=g("bilgi").value.trim(),yorum=g("gorev").value==="yorum",cev=g("gorev").value==="ceviri";'
    . 'var s=[f(L[0],k[0]),f(L[1],k[1]),f(L[2],ad+" ("+V.tur[g("tur").value]+")")];'
    . 'if(yorum){s.push(f(L[11],b||L[12]))}else if(cev){s.push(f(L[13],b||L[14]))}else{s.push(f(L[3],b||L[4]))}'
    . 's.push(f(L[5],k[2]));if(!cev)s.push(f(f(L[6],V.ton[g("ton").value]),V.uzun[g("uzun").value]));s.push(L[7],L[8]);if(!cev)s.push(V.dilAd?f(L[9],V.dilAd):L[9]);g("cikti").textContent=s.join("\n");'
    . 'g("e1").hidden=yorum||cev;g("e2").hidden=!yorum;g("e3").hidden=!cev;g("ton").closest("label").hidden=cev;g("uzun").closest("label").hidden=cev;}'
    . 'var q=new URLSearchParams(location.search);["tur","gorev"].forEach(function(i){var v=q.get(i);if(v&&g(i).querySelector("option[value=\""+v+"\"]"))g(i).value=v});'
    . '["tur","gorev","ton","uzun","ad","bilgi"].forEach(function(i){g(i).addEventListener("input",yap);g(i).addEventListener("change",yap)});'
    . 'g("kopyala").addEventListener("click",function(){var t=g("cikti").textContent;(navigator.clipboard?navigator.clipboard.writeText(t):Promise.reject()).catch(function(){var r=document.createRange();r.selectNodeContents(g("cikti"));var x=getSelection();x.removeAllRanges();x.addRange(r);document.execCommand("copy")}).finally(function(){g("tamam").hidden=false;setTimeout(function(){g("tamam").hidden=true},2500)})});yap();})();</script>';
  $css = '<style>.komut{font-family:ui-monospace,Menlo,Consolas,monospace;font-size:.88rem;background:#F6F5FB;border-radius:10px;padding:.8rem .9rem;white-space:pre-wrap;word-break:break-word}'
    . '.ko{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:.9rem;padding:1.1rem;border-radius:18px;background:#fff;box-shadow:0 2px 14px rgba(30,27,75,.08);margin:1.2rem 0}'
    . '.ko-alan{display:flex;flex-direction:column;gap:.35rem;font-weight:600;font-size:.92rem}.ko-alan select,.ko-alan input,.ko-alan textarea{font:inherit;font-weight:400;padding:.6rem .7rem;border:1px solid #DDD8EE;border-radius:10px;background:#fff}'
    . '.ko-tam{grid-column:1/-1}.ko-tam .btn{margin-top:.6rem}#ko-tamam{color:#178A4C;font-weight:600}</style>';
  return rehber_blok(
    '<p>Yapay zekâdan aldığınız cevap, verdiğiniz komut kadar iyidir. “Otelim için Instagram yazısı yaz” gibi tek cümlelik bir istek genel ve süslü bir metin getirir. İyi bir komut beş parçadan oluşur; aşağıdaki araç bu beş parçayı sizin için birleştirir.</p>'
    . rehber_adimlar([
      ['Rol: kim olarak yazsın?', '“Deneyimli bir sosyal medya içerik yazarı olarak çalışıyorsun” gibi bir rol, yapay zekânın hangi bilgiyi ve üslubu kullanacağını belirler.'],
      ['Görev: tam olarak ne istiyorsunuz?', '“Bir şey yaz” yerine işi tek cümleyle ve somut olarak söyleyin: “Google’daki şu yoruma işletme adına cevap yaz.”'],
      ['Bağlam: işletmeniz hakkında ne bilmeli?', 'İşletme türü, şehir, fiyat, çalışma saatleri, kampanya. Yapay zekâ bilmediği bilgiyi uydurmaya meyillidir; bağlam ne kadar netse metin o kadar doğru olur.'],
      ['Biçim: çıktı nasıl görünsün?', 'Uzunluk, paragraf sayısı, madde listesi, hashtag sayısı, ton. “Yaklaşık 120 kelime, 3 kısa paragraf, sonda tek bir çağrı” gibi.'],
      ['Sınırlar: neyi yapmasın?', '“Bilmediğin bilgiyi uydurma, köşeli parantezle boşluk bırak”, “abartılı ifade kullanma”, “eksik bilgi varsa önce bana sor.” Bu satır en çok unutulan ve en çok fark yaratan parçadır.'],
    ])
    . '<h2>Komut oluşturucu</h2><p>Seçimleri yapın, işletmenizin bilgilerini yazın; hazır komutu kopyalayıp ChatGPT, Claude ya da Gemini’ye yapıştırın.</p>'
    . $css . $form . $js
    . rehber_kutu('Kötü ve iyi komut', 'Kötü: “Otelim için Instagram yazısı yaz.” İyi: rolü, görevi, işletmenizin bilgilerini, istediğiniz biçimi ve sınırları söyleyen yukarıdaki gibi bir komut. İkisini aynı araca yazıp sonuçları karşılaştırın; fark hemen görünür.')
    . rehber_kutu('Menü ve oda açıklaması çevirisi', '“Ne yazdırmak istiyorsunuz?” listesinden çeviriyi seçin, menünüzü ya da oda açıklamanızı yapıştırın. Komut yapay zekâya dört şeyi söyler: turistik çevirmen rolü; yemek ve yer adlarını Türkçe bırakıp altına ne olduğunu açıklaması; içindekileri (kuruyemiş, süt, gluten, acı, et türü) belirtmesi; sonunda her çeviriyi tekrar Türkçeye çevirip anlamı kayan yerleri işaretlemesi.')
    . rehber_kutu('Güvenlik', 'Müşterilerinizin adını, telefonunu, sağlık ya da ödeme bilgisini yapay zekâ araçlarına yapıştırmayın. Yapay zekânın yazdığı fiyat, tarih ve yasal bilgileri yayınlamadan önce mutlaka kontrol edin.')
    . '<p><a href="/rehber/yapay-zeka-komutlari">İşletmeler için 10 hazır yapay zekâ komutu</a></p>'
  );
}

/* ---------- Ücretli abonelik yerine ücretsiz 5 araç (Aşama 39) ---------- */
function rehber_ucretsiz_araclar(): string {
  $a = [
    ['Cal.com', 'https://cal.com', 'Calendly yerine: randevu', 'Tek kullanıcılık plan süresiz ücretsiz: sınırsız randevu bağlantısı ve takvim, e-posta ve SMS hatırlatmaları, Google Takvim ve Zoom bağlantıları.', 'İlk adım: Google takviminizi bağlayın, “30 dakikalık görüşme” gibi bir etkinlik türü açın ve bağlantıyı Instagram profilinize ya da WhatsApp otomatik mesajınıza koyun.'],
    ['tawk.to', 'https://www.tawk.to', 'Intercom yerine: sitede canlı destek', 'Canlı sohbet, ortak gelen kutusu, destek talepleri ve bilgi bankası ücretsiz; temsilci, sohbet ve site sayısında sınır yok. Yalnızca logoyu kaldırmak ve yapay zekâ eklentisi ücretli.', 'İlk adım: verdiği kısa kodu sitenizin altına ekleyin, telefonunuza tawk.to uygulamasını kurun; ziyaretçi yazınca bildirim gelir.'],
    ['Brevo', 'https://www.brevo.com', 'Mailchimp yerine: e-posta bülteni', 'Günde 300 e-posta gönderimi ve 100.000 kişiye kadar kayıt ücretsiz; kredi kartı istemez. Sürükle-bırak e-posta editörü ve hazır şablonlar var.', 'İlk adım: yalnızca size izin veren müşterilerin listesini yükleyin; kampanya ya da sezon açılışında tek bir kısa duyuru gönderin.'],
    ['Tally', 'https://tally.so', 'Typeform yerine: form ve anket', 'Sınırsız form ve sınırsız yanıt ücretsiz (adil kullanım kuralları içinde); koşullu sorular ve hesaplama da ücretsiz planda.', 'İlk adım: “memnuniyet anketi” ya da “ön kayıt formu” açın; yanıtlar e-postanıza gelsin, bağlantıyı QR koda çevirip kasaya koyun.'],
    ['Jitsi Meet', 'https://meet.jit.si', 'Zoom yerine: görüntülü görüşme', 'meet.jit.si ücretsiz; uygulama kurmadan tarayıcıdan açılır, toplantı açmak için Google, Facebook ya da GitHub hesabı yeterli.', 'İlk adım: sabit bir toplantı adı belirleyin (ör. isletmeadi-gorusme) ve bağlantıyı randevu onay mesajınıza ekleyin.'],
  ];
  $li = '';
  foreach ($a as [$ad, $url, $yer, $ne, $ilk])
    $li .= '<li><h3>' . esc($ad) . ' <span style="font-weight:500;opacity:.75">· ' . esc($yer) . '</span></h3><p>' . esc($ne) . '</p><p><b>' . esc($ilk) . '</b></p><p><a href="' . $url . '" target="_blank" rel="noopener nofollow">' . esc(preg_replace('#^https?://(www\.)?#', '', $url)) . '</a></p></li>';
  // Aşama 52: "Web sitene ekleyebileceğin 12 ücretsiz şey" kopya kâğıdının diğer araçları (yorumlara ARAÇ yazana aynı sayfa gider)
  $b = [
    ['WhatsApp butonu', 'https://faq.whatsapp.com', 'Ziyaretçi tek dokunuşla size yazar', 'Sitenize https://wa.me/90XXXXXXXXXX bağlantısıyla bir düğme koyun (numarayı ülke koduyla, başında 0 olmadan yazın). Mesajlar telefonunuzdaki WhatsApp’a gelir.'],
    ['Google Haritalar', 'https://maps.google.com', 'Sitede konum haritası', 'Google Haritalar’da işletmenizi açın, Paylaş › Harita yerleştir ile verilen kodu iletişim sayfanıza ekleyin.'],
    ['Google İşletme Profili', 'https://business.google.com', 'Haritada ve aramada görünmek', 'Ücretsiz profil açın, çalışma saatlerini, fotoğrafları ve web sitenizi ekleyin; profili telefondan da yönetebilirsiniz.'],
    ['Google yorum bağlantısı ve QR kodu', 'https://support.google.com/business/answer/16816815', 'Daha çok yorum toplamak', 'Bilgisayarda Google’da işletmenizi açın: Yorumları oku › Daha fazla yorum al. Bağlantıyı sitenize ekleyin, QR kodu kasaya asın. Google, QR kodun şimdilik yalnızca bilgisayardan alınabildiğini söylüyor.'],
    ['Google Analytics', 'https://analytics.google.com', 'Ziyaretçi sayısı', 'Kaç kişinin geldiğini, nereden geldiğini ve hangi sayfalara baktığını gösterir; telefon uygulaması da var.'],
    ['Microsoft Clarity', 'https://clarity.microsoft.com', 'Isı haritası ve oturum kaydı', 'Ziyaretçilerin nereye tıkladığını, sayfanın neresinde vazgeçtiğini gösterir. Microsoft trafik sınırı olmadan, süresiz ücretsiz sunuyor.'],
    ['Google Search Console', 'https://search.google.com/search-console', 'Google’da hangi aramayla bulunuyorsunuz', 'Sitenizin hangi kelimelerle aramada çıktığını ve Google’ın sitenizde bulduğu sorunları gösterir.'],
    ['SSL sertifikası (Let’s Encrypt)', 'https://letsencrypt.org', 'Adres çubuğundaki güvenlik kilidi', 'Let’s Encrypt ücretsizdir; çoğu hosting firması panelinde tek tıkla kurar. Siteniz “güvenli değil” uyarısı veriyorsa önce buna bakın.'],
  ];
  $li2 = '';
  foreach ($b as [$ad, $url, $yer, $ne])
    $li2 .= '<li><h3>' . esc($ad) . ' <span style="font-weight:500;opacity:.75">· ' . esc($yer) . '</span></h3><p>' . esc($ne) . '</p><p><a href="' . $url . '" target="_blank" rel="noopener nofollow">' . esc(preg_replace('#^https?://(www\.)?#', '', $url)) . '</a></p></li>';
  return rehber_blok(
    '<p>Küçük bir işletme için her ay dolarla ödenen abonelikler hızla birikir. Aşağıdaki beş araç, en çok kullanılan ücretli araçların işini ücretsiz planlarıyla görür; hepsine hesap açıp hemen kullanmaya başlayabilirsiniz, kurulum için sunucu gerekmez.</p>'
    . '<ol class="rehber-adim">' . $li . '</ol>'
    . '<h2>Web sitenize ekleyebileceğiniz diğer ücretsiz araçlar</h2><p>Aşağıdakilerin hepsi ücretsizdir; çoğunun kurulumu bilgisayardan yapılır, bir kısmı sonra telefondan da yönetilir.</p>'
    . '<ol class="rehber-adim">' . $li2 . '</ol>'
    . rehber_kutu('Bilmeniz gereken', 'Ücretsiz planların sınırları zamanla değişebilir; kaydolmadan önce aracın fiyat sayfasına bir göz atın. Müşteri e-posta listesine yalnızca izin veren kişileri ekleyin.')
    . '<p>Cal.com ve tawk.to’yu web sitenize eklemek birkaç dakikalık iştir. Bizim yaptığımız sitelerde randevu ve canlı destek, kurulumun parçasıdır.</p><p><a href="/rehber/komut-olusturucu">Yapay zekâ komut oluşturucu</a> · <a href="/rehber/yapay-zeka-komutlari">İşletmeler için 10 hazır yapay zekâ komutu</a></p>'
  );
}

/* ---------- Hangi yapay zekâ hangi iş için (Aşama 41) ---------- */
function rehber_yapay_zeka_secimi(): string {
  return rehber_blok(
    '<p>“ChatGPT mi, Gemini mi, Claude mu?” sorusunun tek bir cevabı yok. Üçünün de ücretsiz sürümü var ve her biri farklı bir işte öne çıkıyor. Doğru soru “hangisi en iyi” değil, “bu iş için hangisi”.</p>'
    . rehber_adimlar([
      ['Günlük işler ve sesli sohbet: ChatGPT', 'En çok kişinin kullandığı, her işe yetişen araç. Hızlı soru, fikir listesi, kısa metin ve telefonda sesli konuşarak çalışmak için iyi bir başlangıç.'],
      ['Google hesabınızla çalışmak: Gemini', 'Gmail, Google Drive ve Google Dokümanlar ile birlikte çalışabilir; e-postalarınızı özetlemek ya da bir YouTube videosunun özetini çıkarmak için pratiktir.'],
      ['Uzun ve doğal metin: Claude', 'Web sitesi yazısı, hizmet açıklaması, müşteriye uzun e-posta gibi işlerde daha doğal ve yapay durmayan metin yazmasıyla bilinir; kendi üslubunuzu örnek verirseniz ona uyar.'],
      ['Fotoğraftan okumak: üçü de', 'Menünün, fiyat listesinin ya da bir belgenin fotoğrafını yükleyip “bunu metne çevir” ya da “bunu 5 dile çevir” diyebilirsiniz; üç araç da fotoğraftaki yazıyı okur.'],
      ['Önemli metinde: ikisine yazdırın', 'Web sitesi metni ya da kampanya duyurusu gibi önemli bir yazıyı aynı komutla iki araca yazdırın, iyi olanı seçin ya da ikisinden en iyi cümleleri birleştirin.'],
    ])
    . rehber_kutu('Ücretsiz sürümler', 'Ücretsiz sürümlerde günlük kullanım sınırı ve kullanılan model zamanla değişebilir. Bir araçta sınıra takılırsanız aynı komutu diğerine yapıştırmanız yeterli.')
    . rehber_kutu('Güvenlik', 'Müşterilerinizin adını, telefonunu, sağlık ya da ödeme bilgisini yapay zekâ araçlarına yapıştırmayın. Yazılan fiyat, tarih ve yasal bilgileri yayınlamadan önce kontrol edin.')
    . '<p>Hangisini seçerseniz seçin, sonucu belirleyen komuttur: <a href="/rehber/komut-olusturucu">Yapay zekâ komut oluşturucu</a> · <a href="/rehber/yapay-zeka-komutlari">İşletmeler için 10 hazır yapay zekâ komutu</a></p>'
  );
}

/* ---------- İşletmeler için 100 komut arşivi (Aşama 41) ---------- */
// Komutlar app/veri/komut-arsivi.json'da: Türkçe sayfada Türkçe, diğer dillerde İngilizce komut (komut oluşturucu ile aynı kural).
function rehber_komut_arsivi(): string {
  $v = json_decode((string)@file_get_contents(__DIR__ . '/../veri/komut-arsivi.json'), true) ?: ['tr' => [], 'en' => []];
  $kom = I18n::lang() === 'tr' ? $v['tr'] : $v['en'];
  $kat = ['sosyal' => 'Instagram ve sosyal medya', 'yorum' => 'Google yorumları ve itibar', 'mesaj' => 'WhatsApp ve müşteri mesajları', 'site' => 'Web sitesi metinleri', 'satis' => 'Kampanya, satış ve fiyat', 'otel' => 'Otel ve pansiyon', 'restoran' => 'Restoran ve kafe', 'saglik' => 'Güzellik, sağlık ve spor', 'emlak' => 'Emlak ve hizmet işletmeleri', 'yonetim' => 'Yönetim, planlama ve günlük işler'];
  $btn = '<button type="button" class="ka-b on" data-k="">Tümü</button>';
  foreach ($kat as $k => $ad) $btn .= '<button type="button" class="ka-b" data-k="' . $k . '">' . esc($ad) . '</button>';
  $css = '<style>.ka-ust{display:flex;flex-wrap:wrap;gap:.45rem;margin:1rem 0}.ka-b{font:inherit;font-size:.86rem;border:1px solid #DDD8EE;background:#fff;border-radius:999px;padding:.38rem .8rem;cursor:pointer}.ka-b.on{background:#1E1B4B;color:#fff;border-color:#1E1B4B}'
    . '#ka-ara{width:100%;font:inherit;padding:.65rem .8rem;border:1px solid #DDD8EE;border-radius:10px}.ka-l{list-style:none;padding:0;margin:1rem 0;display:grid;gap:.7rem}'
    . '.ka-l li{background:#fff;border-radius:14px;box-shadow:0 2px 10px rgba(30,27,75,.07);padding:.85rem 1rem}.ka-l small{display:block;font-weight:600;color:#8A84A3;font-size:.78rem;margin-bottom:.3rem}'
    . '.ka-l p{margin:0 0 .5rem;font-family:ui-monospace,Menlo,Consolas,monospace;font-size:.86rem;white-space:pre-wrap}.ka-l button{font:inherit;font-size:.82rem;border:0;background:#F1EEFB;border-radius:8px;padding:.32rem .7rem;cursor:pointer}</style>';
  $js = '<script>(function(){var V=' . json_encode($kom, JSON_UNESCAPED_UNICODE) . ',A={},s=document.getElementById("ka-sec"),l=document.getElementById("ka-l"),ara=document.getElementById("ka-ara"),K=document.getElementById("ka-k").textContent,T=document.getElementById("ka-t").textContent,n=0;'
    . 'document.querySelectorAll(".ka-b").forEach(function(b){A[b.dataset.k]=b.textContent});'
    . 'Object.keys(V).forEach(function(k){V[k].forEach(function(m){n++;var li=document.createElement("li");li.dataset.k=k;li.innerHTML="<small>"+n+" · "+A[k]+"</small><p></p><button type=\\"button\\"></button>";li.querySelector("p").textContent=m;var b=li.querySelector("button");b.textContent=K;b.onclick=function(){(navigator.clipboard?navigator.clipboard.writeText(m):Promise.reject()).catch(function(){}).finally(function(){b.textContent=T;setTimeout(function(){b.textContent=K},2000)})};l.appendChild(li)})});'
    . 'var sec="";function suz(){var q=ara.value.toLocaleLowerCase();l.querySelectorAll("li").forEach(function(li){li.hidden=(sec&&li.dataset.k!==sec)||(q&&li.textContent.toLocaleLowerCase().indexOf(q)<0)})}'
    . 'document.querySelectorAll(".ka-b").forEach(function(b){b.onclick=function(){sec=b.dataset.k;document.querySelectorAll(".ka-b").forEach(function(x){x.classList.toggle("on",x===b)});suz()}});ara.oninput=suz;'
    . 'var q=new URLSearchParams(location.search).get("kategori");if(q&&V[q]){document.querySelector(\'.ka-b[data-k="\'+q+\'"]\').click()}})();</script>';
  return rehber_blok(
    '<p>İşletmenizde her gün kullanabileceğiniz 100 hazır yapay zekâ komutu, 10 başlık altında. Köşeli parantezli yerleri kendi bilgilerinizle değiştirip ChatGPT, Gemini ya da Claude’un ücretsiz sürümüne yapıştırmanız yeterli.</p>'
    . $css . '<input id="ka-ara" type="search" placeholder="Komutlarda ara: yorum, menü, kampanya…"><div class="ka-ust" id="ka-sec">' . $btn . '</div>'
    . '<span id="ka-k" hidden>Kopyala</span><span id="ka-t" hidden>Kopyalandı ✓</span><ol class="ka-l" id="ka-l"></ol>' . $js
    . rehber_kutu('Daha iyi sonuç için', 'Komutun sonuna işletmenizle ilgili 2–3 bilgi ekleyin (şehir, fiyat aralığı, müşteri kitlesi). Cevabı beğenmezseniz “daha kısa yaz”, “daha samimi olsun” gibi tek cümlelik düzeltmeler isteyin.')
    . rehber_kutu('Güvenlik', 'Müşterilerinizin adını, telefonunu, sağlık ya da ödeme bilgisini yapay zekâ araçlarına yapıştırmayın. Yapay zekânın yazdığı fiyat, tarih ve yasal bilgileri yayınlamadan önce mutlaka kontrol edin.')
    . '<p><a href="/rehber/komut-olusturucu">Kendi komutunuzu oluşturun</a> · <a href="/rehber/yapay-zeka-secimi">Hangi yapay zekâ hangi iş için?</a></p>'
  );
}

/* ---------- Yapay zekâyla 3B sahne: 10 terim, 10 komut (Aşama 60, Instagram BALON) ---------- */
function rehber_3b_sahne_komutlari(): string {
  $bas = ['Başlangıç: basit sahne', 'İlk komut sahneyi kurar. Henüz güzel olması gerekmiyor; önemli olan dosyanın açılması ve sahnede dönebilmeniz.', 'Three.js ile tek bir HTML dosyasında bir Kapadokya sahnesi kur: vadi, birkaç peri bacası ve bir sıcak hava balonu. Şimdilik basit şekiller kullan. Dosyayı tarayıcıda açınca sahne görünsün ve fareyle etrafında dönebileyim.'];
  $k = [
    ['Low-poly model', 'Kutu ve küreleri tanınabilir şekillere çevirir. Az sayıda yüzeyle yapılan, köşeli görünen modellere low-poly denir; hem güzel durur hem bilgisayarı yormaz.', 'Basit şekilleri low-poly modellere çevir: peri bacaları LatheGeometry ile gövde ve şapka olsun, balon damla biçiminde zarf ve altında sepet olsun. Yüzeyler köşeli kalsın (flatShading). Araziyi gürültü (noise) ile tepeli yap.'],
    ['PBR malzeme', 'PBR, ışığın gerçek dünyadaki gibi davrandığı malzeme sistemidir. Taşın mat, kumaşın hafif parlak görünmesini sağlar.', 'Bütün malzemeleri MeshStandardMaterial (PBR) yap. Tüf kayası açık bej ve pürüzlülüğü 0.95 olsun; balon zarfı renkli şeritli bir doku ve 0.5 pürüzlülük; sepet koyu kahverengi hasır.'],
    ['Normal map', 'Yüzeye gerçekten girinti çıkıntı eklemeden ışığın öyleymiş gibi kırılmasını sağlar. Kayalarda çatlak ve aşınma izi görünür.', 'Kayalara ve araziye koddan üretilmiş bir normal map ya da bump map ekle: ince çatlaklar ve aşınma izleri görünsün. Dışarıdan dosya indirme, dokuyu canvas ile üret.'],
    ['HDRI gökyüzü', 'Gökyüzünü hem arka plan hem de sahnenin ışık kaynağı yapar. Bütün nesneler gökyüzünün renginden ışık alır.', 'Sahneye gün doğumu gökyüzü ekle (Three.js Sky nesnesi) ve bu gökyüzünü scene.environment olarak ortam ışığı yap. Ton eşlemeyi ACESFilmic yap, güneş ufka yakın ve turuncu olsun.'],
    ['Yumuşak gölge', 'Nesnelerin yere oturmasını sağlar. Gölgesi olmayan nesne havada asılı gibi durur.', 'Güneşe gölge aç: balonlar ve peri bacaları araziye yumuşak gölge düşürsün. Gölge haritası 2048 olsun, gölge kamerası bütün sahneyi kapsasın ve gölgelerde çizgilenme olmasın.'],
    ['Instancing', 'Aynı modeli yüzlerce kez, bilgisayarı yormadan çoğaltma yöntemidir. Tek balon, kalabalık bir sabaha dönüşür.', 'Gökyüzüne farklı yükseklik ve renklerde 60 balon ekle. Performans için aynı geometriyi paylaş (instancing); balonlar yavaşça yükselsin ve hafifçe salınsın.'],
    ['Emissive', 'Kendi ışığını yayan malzeme demektir. Alev, lamba ve ekran gibi parlayan şeyler bununla yapılır.', 'Her balonun sepetinin üstüne bir brülör alevi ekle: turuncu emissive malzeme kullan, alevin boyu hafifçe titreşsin.'],
    ['Volumetric fog (hacimsel sis)', 'Havaya derinlik katar. Uzaktaki nesneler sisin içinde kaybolur ve sahne büyük görünür.', 'Vadiye sabah sisi ekle: sıcak tonlu FogExp2 ve yere yakın, yarı saydam sis katmanları kullan. Uzaktaki peri bacaları sisin içinde kaybolsun.'],
    ['Particle system (parçacık sistemi)', 'Binlerce küçük noktayla toz, yağmur, kar ya da kıvılcım yapılır. Sahneye hareket ve hayat katar.', 'Havaya güneşte parlayan toz parçacıkları (Points) ve kanat çırpan küçük bir kuş sürüsü ekle.'],
    ['Bloom', 'Çok parlak yerlerin etrafına hafif bir ışık hâlesi ekleyen son işlem efektidir. Az kullanılınca sahne sinema karesi gibi görünür.', 'Son işlem olarak hafif bir bloom ekle (UnrealBloomPass, eşik yüksek): yalnızca güneş ve alevler parlasın, sahnenin geri kalanı beyazlaşmasın.'],
  ];
  $li = '';
  foreach ($k as [$b, $p, $komut]) $li .= '<li><h3>' . esc($b) . '</h3><p>' . esc($p) . '</p><p class="kmt">' . esc($komut) . '</p><button type="button" class="kmt-b">Kopyala</button></li>';
  $css = '<style>.kmt{font-family:ui-monospace,Menlo,Consolas,monospace;font-size:.86rem;background:#F6F4FC;border-radius:10px;padding:.7rem .8rem;white-space:pre-wrap}.kmt-b{font:inherit;font-size:.82rem;border:0;background:#1E1B4B;color:#fff;border-radius:8px;padding:.35rem .8rem;cursor:pointer}</style>';
  $js = '<span id="kmt-k" hidden>Kopyala</span><span id="kmt-t" hidden>Kopyalandı ✓</span><script>(function(){var K=document.getElementById("kmt-k").textContent,T=document.getElementById("kmt-t").textContent;document.querySelectorAll(".kmt-b").forEach(function(b){b.textContent=K;b.onclick=function(){var m=b.previousElementSibling.textContent;(navigator.clipboard?navigator.clipboard.writeText(m):Promise.reject()).catch(function(){}).finally(function(){b.textContent=T;setTimeout(function(){b.textContent=K},2000)})}})})();</script>';
  return rehber_blok(
    '<p>Yapay zekâya “daha güzel yap” yazınca neyi değiştireceğini bilemez ve çoğu zaman sahne pek değişmez. Ne istediğinizi terimiyle yazınca tam olarak o özelliği ekler. Aşağıdaki 10 komutu sırayla, her seferinde bir tane yazın; her adımda sahneye bir özellik eklenir.</p>'
    . '<p>Gereken her şey ücretsiz: ChatGPT, Gemini ya da Claude’un ücretsiz sürümü ve bir tarayıcı. Kod bilmeniz gerekmiyor; yapay zekânın verdiği dosyayı kaydedip tarayıcıda açmanız yeterli.</p>'
    . $css . '<div class="rehber-not"><h3 style="margin:0 0 .3rem;font-size:1rem">' . esc($bas[0]) . '</h3><p style="margin:0">' . esc($bas[1]) . '</p><p class="kmt">' . esc($bas[2]) . '</p><button type="button" class="kmt-b">Kopyala</button></div>'
    . '<ol class="rehber-adim">' . $li . '</ol>' . $js
    . rehber_kutu('Bozulursa', 'Her komuttan sonra sayfayı yenileyip bakın. Bir şey bozulduysa “son değişikliği geri al” yazın ya da tarayıcının konsolundaki hata mesajını (F12) aynen yapıştırın.')
    . rehber_kutu('Kendi sahneniz için', 'Kapadokya yerine kendi konunuzu yazabilirsiniz: bir müze salonu, bir kafe ya da bir oyun haritası. Terimler aynı işi yapar.')
    . '<p><a href="/rehber/yapay-zeka-secimi">Hangi yapay zekâ hangi iş için?</a> · <a href="/rehber/komut-olusturucu">Yapay zekâ komut oluşturucu</a></p>'
  );
}

/* ---------- Yapay zekâ ile ücretsiz video (Google Flow, Aşama 63) ---------- */
function rehber_yapay_zeka_video(): string {
  $adim = [
    ['Flow’u açın', 'Bilgisayarda tarayıcıdan flow.google.com adresine gidin ve Google hesabınızla giriş yapın. Aboneliği olmayan hesaplara her gün 50 Flow kredisi verilir; kullanılmayan kredi ertesi güne devretmez.'],
    ['Yeni proje açın', 'Ana sayfadaki Yeni proje düğmesine basın. Sağ tarafta Flow’un yapay zekâ asistanıyla konuştuğunuz bir panel açılır; videoyu buradan istersiniz.'],
    ['Modeli seçin', 'Paneldeki dişli simgesinden Varsayılan video ayarları’nı açın. Model olarak Veo 3.1 - Lite’ı, Instagram için en-boy oranı olarak 9:16’yı, çıkış sayısı olarak x1’i seçin. Veo 3.1 Lite ile 4, 6 ya da 8 saniyelik video 10 kredidir; yani ücretsiz hesapla günde 5 video.'],
    ['Komutu yazın', 'Aşağıdaki kalıbı doldurup panele yapıştırın. Flow üretmeden önce kaç kredi harcayacağını sorar; onaylayınca video bir iki dakikada hazır olur.'],
    ['İndirin', 'Videoya tıklayın, sağ üstteki indirme simgesinden orijinal boyutu (720p) seçin. Dosya bilgisayarınıza MP4 olarak iner.'],
  ];
  $li = '';
  foreach ($adim as [$b, $p]) $li .= '<li><h3>' . esc($b) . '</h3><p>' . esc($p) . '</p></li>';
  $kalip = ['Komut kalıbı', 'Köşeli parantezleri kendi sahnenizle değiştirin. Kim, ne yapıyor, nerede ve kamera nasıl: bu dört parça yazılınca video çok daha az “yapay” görünür.', '[Kim] [ne yapıyor], [nerede]. Kamera [nasıl hareket ediyor]. Işık: [sabah güneşi / akşam / loş]. Ses: [ortam sesleri]. Gerçekçi ve sinematik olsun, yazı ya da logo olmasın.'];
  $ornek = [
    ['Örnek: balıkçı', 'Yaşlı bir balıkçı sabah sisinde ağını topluyor, küçük bir taş limanda, ahşap teknesinin yanında. Kamera yavaşça ona doğru yaklaşıyor. Işık: yumuşak sabah güneşi. Ses: martılar ve dalgalar. Gerçekçi ve sinematik olsun, yazı ya da logo olmasın.'],
    ['Örnek: kafe', 'Bir barista süt köpüğüyle kahvenin üstüne yaprak deseni çiziyor, ahşap tezgâhlı küçük bir kafede. Kamera fincana yukarıdan yavaşça iniyor. Işık: pencereden gelen sabah ışığı. Ses: kahve makinesi ve hafif sohbet. Gerçekçi olsun, yazı ya da logo olmasın.'],
    ['Örnek: otel', 'Bir misafir balkon kapısını açıp denize bakıyor, beyaz çarşaflı sade bir otel odasında. Kamera odanın içinden balkona doğru ilerliyor. Işık: gün batımı. Ses: dalgalar ve uzaktan martılar. Gerçekçi ve sinematik olsun, yazı ya da logo olmasın.'],
  ];
  $ok = '';
  foreach ($ornek as [$b, $k]) $ok .= '<li><h3>' . esc($b) . '</h3><p class="kmt">' . esc($k) . '</p><button type="button" class="kmt-b">Kopyala</button></li>';
  $css = '<style>.kmt{font-family:ui-monospace,Menlo,Consolas,monospace;font-size:.86rem;background:#F6F4FC;border-radius:10px;padding:.7rem .8rem;white-space:pre-wrap}.kmt-b{font:inherit;font-size:.82rem;border:0;background:#1E1B4B;color:#fff;border-radius:8px;padding:.35rem .8rem;cursor:pointer}</style>';
  $js = '<span id="kmt-k" hidden>Kopyala</span><span id="kmt-t" hidden>Kopyalandı ✓</span><script>(function(){var K=document.getElementById("kmt-k").textContent,T=document.getElementById("kmt-t").textContent;document.querySelectorAll(".kmt-b").forEach(function(b){b.textContent=K;b.onclick=function(){var m=b.previousElementSibling.textContent;(navigator.clipboard?navigator.clipboard.writeText(m):Promise.reject()).catch(function(){}).finally(function(){b.textContent=T;setTimeout(function(){b.textContent=K},2000)})}})})();</script>';
  return rehber_blok(
    '<p>Yapay zekâyla video üretmek için abonelik şart değil. Google’ın Flow aracı, aboneliği olmayan hesaplara her gün ücretsiz kredi veriyor ve bu krediyle Veo 3.1 Lite modeliyle sesli, 8 saniyelik videolar üretilebiliyor.</p>'
    . $css . '<ol class="rehber-adim">' . $li . '</ol>'
    . '<div class="rehber-not"><h3 style="margin:0 0 .3rem;font-size:1rem">' . esc($kalip[0]) . '</h3><p style="margin:0">' . esc($kalip[1]) . '</p><p class="kmt">' . esc($kalip[2]) . '</p><button type="button" class="kmt-b">Kopyala</button></div>'
    . '<h2>Hazır örnekler</h2><ol class="rehber-adim">' . $ok . '</ol>' . $js
    . rehber_kutu('Saat önemli', 'Ücretsiz hesapta Türkiye saatiyle yaklaşık 17.00 ile 20.00 arasında video üretimi kapanabiliyor. Sabah ya da gece deneyin; krediniz ertesi gün yenilenir.')
    . rehber_kutu('Bilmeniz gerekenler', 'Flow 18 yaş üstü içindir. Videoyu uzatma özelliği yalnızca abonelerde var; ücretsiz hesapta her klip ayrı üretilir. Flow’da üretilen her videoya gözle görünmeyen bir SynthID damgası eklenir.')
    . '<p><a href="/rehber/komut-olusturucu">Yapay zekâ komut oluşturucu</a> · <a href="/rehber/ucretsiz-araclar">Ücretsiz araçlar</a></p>'
  );
}

function rehber_oyun_hissi(): string {
  $ayar = [
    ['1. Vuruşta kısa donma', 'Vuruş anında oyunu 3-4 kare (yaklaşık 0,06 saniye) durdurmak darbeye ağırlık verir. Fazlası oyunu takılıyormuş gibi gösterir.', 'Oyunumda karakter bir düşmana vurduğunda oyun 0,06 saniye dursun, sonra kaldığı yerden devam etsin. Durma süresini tek bir değişkende tut ki sonra değiştirebileyim. Güçlü vuruşlarda bu süre biraz daha uzun olsun.'],
    ['2. Sönen ekran sarsıntısı', 'Sarsıntı ilk anda güçlü olup kısa sürede azalmalı. Hep aynı güçte sallanan ekran göz yorar ve ucuz görünür.', 'Patlama ya da sert çarpışmada kamerayı salla. Sarsıntı ilk anda en güçlü olsun, yarım saniye içinde yavaşça sönsün. Gücü olayın büyüklüğüne göre ayarla ve oyuncunun ayarlardan sarsıntıyı kapatabileceği bir seçenek ekle.'],
    ['3. Zıplamadan önce çömelme', 'Karakter zıplamadan hemen önce hafifçe basılır, havadayken uzar, yere inince bir an yayvanlaşır. Göz hareketi önceden okur.', 'Karakterim zıplamadan hemen önce kısa bir an aşağı basılsın (boyu biraz kısalıp eni genişlesin), havada hafifçe uzasın, yere inince bir an yayvanlaşıp normale dönsün. Çarpışma kutusunun boyutunu değiştirme, yalnız görüntü değişsin.'],
    ['4. Katmanlı patlama', 'Tek bir daire patlama gibi durmaz. Önce kısa parlama, sonra ateş topu, etrafa saçılan kıvılcımlar ve en son yükselen duman.', 'Patlama efektini katman katman yap: önce çok kısa beyaz bir parlama, sonra büyüyüp küçülen turuncu ateş topu, dışa doğru saçılan kıvılcımlar ve en son yavaşça yükselip kaybolan gri duman. Her katmanın süresi ayrı ayarlanabilsin.'],
    ['5. Kenardan sonra zıplama payı', 'Oyuncu platformun kenarından düştükten sonraki 0,1 saniye içinde zıplarsa zıplama yine çalışsın. Oyuncu “bastım ama olmadı” demez.', 'Karakter platformun kenarından düştükten sonraki 0,1 saniye içinde zıplama tuşuna basılırsa zıplama yine çalışsın. Ayrıca yere inmeden hemen önce (0,1 saniye) basılan zıplamayı hatırla ve yere değince uygula. İki süreyi de ayrı değişkenlerde tut.'],
  ];
  $li = '';
  foreach ($ayar as [$b, $p, $k]) $li .= '<li><h3>' . esc($b) . '</h3><p>' . esc($p) . '</p><p class="kmt">' . esc($k) . '</p><button type="button" class="kmt-b">Kopyala</button></li>';
  $genel = 'Oyunumu daha canlı hissettirmek istiyorum. Kodumu incele ve şu beş şeyi ekle: vuruşta kısa donma, sönen ekran sarsıntısı, zıplamadan önce çömelme, katmanlı patlama ve kenardan düştükten sonra kısa zıplama payı. Her birinin süresini ve gücünü dosyanın başında ayrı değişkenlerde topla.';
  $css = '<style>.kmt{font-family:ui-monospace,Menlo,Consolas,monospace;font-size:.86rem;background:#F6F4FC;border-radius:10px;padding:.7rem .8rem;white-space:pre-wrap}.kmt-b{font:inherit;font-size:.82rem;border:0;background:#1E1B4B;color:#fff;border-radius:8px;padding:.35rem .8rem;cursor:pointer}</style>';
  $js = '<span id="kmt-k" hidden>Kopyala</span><span id="kmt-t" hidden>Kopyalandı ✓</span><script>(function(){var K=document.getElementById("kmt-k").textContent,T=document.getElementById("kmt-t").textContent;document.querySelectorAll(".kmt-b").forEach(function(b){b.textContent=K;b.onclick=function(){var m=b.previousElementSibling.textContent;(navigator.clipboard?navigator.clipboard.writeText(m):Promise.reject()).catch(function(){}).finally(function(){b.textContent=T;setTimeout(function(){b.textContent=K},2000)})}})})();</script>';
  return rehber_blok(
    '<p>Yapay zekâyla yapılan oyunların çoğu çalışır ama cansız durur. Fark genelde grafikte değil, vuruşun, zıplamanın ve patlamanın nasıl hissettirdiğindedir. Aşağıdaki beş ayarın her biri için yapay zekâya yapıştırabileceğiniz hazır bir cümle var.</p>'
    . $css . '<ol class="rehber-adim">' . $li . '</ol>'
    . '<div class="rehber-not"><h3 style="margin:0 0 .3rem;font-size:1rem">Hepsi tek seferde</h3><p style="margin:0">Oyununuzun kodunu yapay zekâya verip bu cümleyi yazın.</p><p class="kmt">' . esc($genel) . '</p><button type="button" class="kmt-b">Kopyala</button></div>'
    . $js
    . rehber_kutu('Az ama yerinde', 'Bu ayarların hepsi küçük dozda iyi çalışır. Her değişiklikten sonra oyunu kendiniz oynayın; göze batıyorsa süreyi ya da gücü yarıya indirin.')
    . '<p><a href="/rehber/3b-sahne-komutlari">3B sahne komutları</a> · <a href="/rehber/komut-olusturucu">Yapay zekâ komut oluşturucu</a></p>'
  );
}

function rehber_pomelli(): string {
  $adim = [
    ['Pomelli’yi açın', 'labs.google.com/pomelli adresine gidip Google hesabınızla girin. İlk açılışta çıkan e-posta ve araştırma kutuları işaretli gelir; istemiyorsanız işaretleri kaldırın. Sonra Let’s go düğmesine basın.'],
    ['Sitenizin adresini yazın', 'Adresi yazıp Continue’ya basın. Google İşletme Profiliniz varsa listede seçili gelebilir; başka bir işletmeninkiyse Do not sync’i seçin. Bizim sitemizde profil bir dakikadan kısa sürede çıktı.'],
    ['Marka profilini kontrol edin', 'Renkler, yazı tipi, slogan ve işletme tanımı ekrana gelir. Yanlış olanı kalem simgesiyle düzeltin; sonraki bütün paylaşımlar bu bilgilere göre hazırlanır.'],
    ['Kampanyayı Türkçe isteyin', 'Soldan Campaigns’i açın, ne tanıtacağınızı yazın ve sonuna “Bütün yazılar Türkçe olsun” ekleyin. Google resmî dil olarak yalnızca İngilizceyi sayıyor, ama bizim denememizde Türkçe metin harf hatasız geldi. Hazır öneriler ise İngilizceydi.'],
    ['Onaylayın, düzenleyin, indirin', 'Gelen özeti okuyup Confirm’e basın. Görsel gelmezse Add Creative ve Generate Creative ile üretin; bizde bir görsel yaklaşık bir buçuk dakika sürdü. Görsele tıklayınca başlık ve açıklamayı değiştirebilir, indirme simgesiyle kaydedebilirsiniz.'],
  ];
  $li = '';
  foreach ($adim as [$b, $p]) $li .= '<li><h3>' . esc($b) . '</h3><p>' . esc($p) . '</p></li>';
  $css = '<style>.kmt{font-family:ui-monospace,Menlo,Consolas,monospace;font-size:.86rem;background:#F6F4FC;border-radius:10px;padding:.7rem .8rem;white-space:pre-wrap}.kmt-b{font:inherit;font-size:.82rem;border:0;background:#1E1B4B;color:#fff;border-radius:8px;padding:.35rem .8rem;cursor:pointer}</style>';
  $js = '<span id="kmt-k" hidden>Kopyala</span><span id="kmt-t" hidden>Kopyalandı ✓</span><script>(function(){var K=document.getElementById("kmt-k").textContent,T=document.getElementById("kmt-t").textContent;document.querySelectorAll(".kmt-b").forEach(function(b){b.textContent=K;b.onclick=function(){var m=b.previousElementSibling.textContent;(navigator.clipboard?navigator.clipboard.writeText(m):Promise.reject()).catch(function(){}).finally(function(){b.textContent=T;setTimeout(function(){b.textContent=K},2000)})}})})();</script>';
  return rehber_blok(
    '<p>Pomelli, Google Labs’ın küçük işletmeler için yaptığı bir deneme aracı. Sitenizi okuyup marka profilinizi çıkarıyor, sonra bu profile uygun paylaşım hazırlıyor. Aşağıdaki adımları 2 Ocak 2027’de alfalen.com ile denedik.</p>'
    . $css . '<ol class="rehber-adim">' . $li . '</ol>'
    . '<div class="rehber-not"><h3 style="margin:0 0 .3rem;font-size:1rem">Kopyalanacak kampanya isteği</h3><p style="margin:0">Köşeli parantezleri kendi işletmenize göre doldurun.</p><p class="kmt">' . esc('[Ürün ya da hizmet] tanıtımı. Hedef kişi: [kim]. Öne çıkan bilgi: [tek cümle]. Başlık en fazla 5 kelime olsun. Abartılı vaat ve fiyat yazma. Bütün yazılar Türkçe olsun.') . '</p><button type="button" class="kmt-b">Kopyala</button></div>' . $js
    . rehber_kutu('Siteniz yoksa', 'Adres ekranında No website yet? düğmesine basın. Yardımcıyla yazışarak ya da menü, logo, ürün fotoğrafı gibi dosyaları yükleyerek profil oluşturabilirsiniz. Bu yolu biz denemedik; bilgi Pomelli’yi inceleyen kaynaklardan.')
    . rehber_kutu('Paylaşmadan önce bakın', 'Görselin içindeki küçük yazıları büyütüp okuyun; bizim denememizde bilgisayar ekranındaki yazılar bozuktu. Ürününüzün rengi ve ayrıntıları gerçeğiyle aynı mı, metinde vermediğiniz bir söz var mı, kontrol edin.')
    . rehber_kutu('Ücret ve veriler', 'Pomelli şu an ücretsiz ve 18 yaş üstü içindir; Google üretim sınırının birkaç yüz olduğunu ve değişebileceğini söylüyor. Yüklediğiniz ve ürettiğiniz içerik Google’ın yapay zekâsını geliştirmek için kullanılabilir, bu yüzden müşteri bilgisi yüklemeyin.')
    . '<p><a href="/rehber/yapay-zeka-video">Yapay zekâyla ücretsiz video: Google Flow’da günde 5 video</a></p>'
  );
}

function rehber_yapay_zeka_ekibi(): string {
  $gorev = [
    ['1. Analist: rakamları okur', 'Instagram’da İstatistikler ekranından son 10 gönderinin erişim, beğeni, yorum, kaydetme ve paylaşım sayılarını alıp komutun altına yazın. Ekran görüntüsü de yükleyebilirsiniz.', 'Sen Instagram hesabımın analistisin. Aşağıda son 10 gönderimin rakamları var. Yalnızca bu rakamlara bak, rakam uydurma. Bana şunları yaz: en çok erişen 3 gönderinin ortak yanı, en zayıf 3 gönderinin ortak yanı, bu hafta deneyeceğim tek değişiklik. Veri bir sonuca yetmiyorsa bunu açıkça söyle.'],
    ['2. Dağıtıcı: takvimi tutar', 'Çıkan takvimi Meta Business Suite’te zamanlayabilirsiniz; Facebook ve Instagram gönderilerini ücretsiz planlar.', 'Sen içerik takvimimi hazırlayan kişisin. İşletmem: [ne iş yapıyorum, nerede]. Haftada [3] gönderi paylaşabiliyorum. Önümüzdeki 7 gün için tablo hazırla: gün, saat, tür (Reels, fotoğraf, hikâye), konu, ilk cümle. Aynı türü üst üste koyma, satış gönderisi haftada en fazla 1 olsun.'],
    ['3. Yorumcu: cevap taslağı yazar', 'Yorumu ve mesajı yapıştırırken kişinin adını, telefonunu ve özel bilgisini silin.', 'Sen işletmemin yorum ve mesajlarına cevap taslağı yazan kişisin. Bilgilerim: [çalışma saati, adres, fiyat aralığı, randevu yolu]. Sana yorum yapıştıracağım. Her biri için en fazla 2 cümlelik, samimi bir cevap yaz. Yukarıda olmayan bir bilgi sorulursa uydurma, “bunu sorup döneyim” de. Şikâyet gelirse cevap yazma, bana haber ver.'],
    ['4. Trend Avcısı: nelerin tuttuğunu tarar', 'Haftada bir kez yeter. Yapay zekâ Instagram’ı göremeyebilir; gördüğünüz iyi örneklerin ilk cümlesini ve sayılarını siz yazarsanız sonuç daha sağlam olur.', 'Sen sektörümdeki içerikleri inceleyen kişisin. Sektörüm: [ör. kuaför, Antalya]. Aşağıya bu hafta gördüğüm 5 gönderinin ilk cümlesini, beğeni ve yorum sayısını yazıyorum. Hangileri kendi hesabının ortalamasından iyi görünüyor, nedenini söyle. Sonra bu fikirleri kopyalamadan, kendi işletmeme uyan 3 konu öner. Emin olmadığın yeri belirt.'],
  ];
  $li = '';
  foreach ($gorev as [$b, $p, $k]) $li .= '<li><h3>' . esc($b) . '</h3><p>' . esc($p) . '</p><p class="kmt">' . esc($k) . '</p><button type="button" class="kmt-b">Kopyala</button></li>';
  $css = '<style>.kmt{font-family:ui-monospace,Menlo,Consolas,monospace;font-size:.86rem;background:#F6F4FC;border-radius:10px;padding:.7rem .8rem;white-space:pre-wrap}.kmt-b{font:inherit;font-size:.82rem;border:0;background:#1E1B4B;color:#fff;border-radius:8px;padding:.35rem .8rem;cursor:pointer}</style>';
  $js = '<span id="kmt-k" hidden>Kopyala</span><span id="kmt-t" hidden>Kopyalandı ✓</span><script>(function(){var K=document.getElementById("kmt-k").textContent,T=document.getElementById("kmt-t").textContent;document.querySelectorAll(".kmt-b").forEach(function(b){b.textContent=K;b.onclick=function(){var m=b.previousElementSibling.textContent;(navigator.clipboard?navigator.clipboard.writeText(m):Promise.reject()).catch(function(){}).finally(function(){b.textContent=T;setTimeout(function(){b.textContent=K},2000)})}})})();</script>';
  return rehber_blok(
    '<p>Alfalen’in Instagram hesabında bu dört görevi panelimizdeki dört yapay zekâ ajanı yapıyor. Aynı işi bölümü elle de kurabilirsiniz: her görev için ayrı bir sohbet açın ve aşağıdaki komutu ilk mesaj olarak yapıştırın.</p>'
    . $css . '<ol class="rehber-adim">' . $li . '</ol>' . $js
    . rehber_kutu('Haftalık sıra', 'Pazartesi Analist’e rakamları verin. Çıkan tek değişikliği Dağıtıcı’ya söyleyip haftanın takvimini yaptırın. Yorumcu’yu her gün 10 dakika kullanın. Pazar günü Trend Avcısı’ndan üç konu alın ve hangisinin çekileceğine siz karar verin.')
    . rehber_kutu('Kendiliğinden çalışması için', 'Bu komutlar taslak hazırlar; paylaşımı ve cevabı siz gönderirsiniz. Yoruma otomatik mesaj, zamanında paylaşım ve sabah raporu ayrı bir kurulum ister. Alfalen’de bunu Instagram asistanı olarak kuruyoruz.')
    . '<p><a href="/instagram-asistani">Instagram asistanı nasıl çalışır?</a></p>'
  );
}
