# Geliştirme Günlüğü – alfalen.com

(En yeni aşama en üstte. Bu dosyadan önceki işler `CLAUDE.md` notlarında ve git geçmişindedir.)

---

## Aşama 66 — Yapay Zekâ Dersi 10: Dört çalışanım var, hiçbiri insan değil (02.01.2027)

- İstek: Cem, @yucel.kelci'nin "Instagram Agent Skill" Reels'ini gösterdi (1 saatte 76 beğeni, 230 yorum; hesap 482 bin takipçili). O paket başkasının açık kaynak projesi (Jake Schincariol) olduğu için kopyalanmadı; kendi panelimizde çalışan dört ajan (Aşama 55) anlatıldı. Metni Cem onayladı.
- Video (1080×1920): Three.js ile 3B ofis, dört robot masasında, kamera sırayla yaklaşıyor; altta Cem'in güneş gözlüklü karakteri. Ses: ElevenLabs, Batu. Takipçi/erişim rakamı ve hesap bilgisi gösterilmiyor.
- Rehber: /rehber/yapay-zeka-ekibi (4 görev, 4 komut, haftalık sıra, 7 dil). Instagram kuralı EKİP. Plan d10-ekip, 28.01.2027 13:00, ortak @cemyurtlak.
- Ekip raporundan alınan: hiç kaydetme yok → açıklamaya "kaydet" çağrısı eklendi.
- Yayından önce kontrol: Trend Avcısı 02.01'de henüz rapor yazmamıştı (ilk tarama 03.01 11:23). 28 Ocak'a kadar çalıştığı doğrulanmalı, yoksa videodaki "haftada bir tarıyor" cümlesi doğru olmaz.
- Ders (Aşama 65'ten): arka arkaya yüklemelerde GitHub zip'i eski kalabiliyor ya da bağlantı düşebiliyor; son Actions çıktısındaki commit ve "BİTTİ ✓" kontrol edilmeden "yayında" denmez.

---

## Aşama 65 — Yapay Zekâ Dersi 9: Siteni yaz, paylaşımın çıksın (Google Pomelli) (02.01.2027)

- İstek: Cem'in gösterdiği 3B ofis Reels'i gibi şaşırtan bir açılışla, ama küçük işletmeye gerçekten yarayan ücretsiz bir aracı anlatan ders. Taslak Cem'e gösterildi, onaylandı ("Evet, hazırla").
- Araç denendi: Cem'in Google hesabında, onayıyla şartlar kabul edilip alfalen.com ile çalıştırıldı (e-posta/araştırma izinleri kapatıldı, işletme profili eşitlenmedi). Profil <1 dk; renkler, Poppins ve slogan doğru. "Bütün yazılar Türkçe olsun" eklenince metin Türkçe ve harf hatasız; hazır öneriler İngilizce; görselin içindeki küçük yazılar bozuk. Taslaktaki "İngilizce yazıyor" cümlesi bu yüzden değiştirildi.
- Video (30 sn, 1080×1920): koyu yeşil yeni tarz; site CSS 3B ile parçalanıp üç paylaşıma dönüşüyor (temsili, ekranda yazıyor), ardından gerçek Pomelli sonucu. Ses: ElevenLabs dördüncü hesap, Batu (480 kredi).
- Rehber: /rehber/pomelli (rehber2.php `rehber_pomelli()`, REHBERLER, SITE_HARITASI, 6 dil). Instagram kuralı MARKA. Plan d09-pomelli, 21.01.2027 13:00, ortak @cemyurtlak.
- Değişen dosyalar: app/views/rehber2.php, rehber.php, pages.php, app/locales/*.json, app/ig-kurallar.json, app/ig-plan.json, CLAUDE.md, GELISTIRME_GUNLUGU.md.
- Test: php -l, çeviri denetimi, 7 dil adresi ve 390 px görünüm kontrol edildi.

---

## Aşama 64 — Yapay Zekâ Dersi 8: Oyun hissi, 5 ayar (02.01.2027)

- İstek: Cem, Özgür Atilla'nın X'teki "yapay zekâyla stüdyo kalitesinde oyun" paylaşımından eğitim çıkarmayı önerdi ("olur yap"). Paylaşım kopyalanmadı; görsel kalite konusu BALON dersiyle (5 Ocak) örtüştüğü için yalnız "oyun hissi" konusu kendi anlatımımız ve kendi çizimlerimizle işlendi.
- Video (46 sn, 1080×1920): her ayar için yan yana AYARSIZ / AYARLI canlandırma (vuruşta donma, sönen sarsıntı, zıplamadan önce çömelme, katmanlı patlama, kenardan sonra 0,1 sn zıplama payı), 5 bölümlü renkli çubuk, kelime vurgulu altyazı, baştan sona "Yorumlara OYUN yaz". Ses: ElevenLabs dördüncü hesap, Batu sesi (617 kredi).
- Rehber: /rehber/oyun-hissi (rehber2.php `rehber_oyun_hissi()`, REHBERLER, SITE_HARITASI, 6 dil çevirisi; denetim 0 eksik). Her ayar için kopyalanabilir hazır cümle + hepsi bir arada cümle.
- Instagram: kural OYUN (DM → rehber). Plan d08-oyun-hissi, 08.01.2027 13:00, ortak @cemyurtlak, yapay zekâ etiketi açık.
- Değişen dosyalar: app/views/rehber2.php, app/views/rehber.php, app/views/pages.php, app/locales/*.json, app/ig-kurallar.json, app/ig-plan.json, GELISTIRME_GUNLUGU.md.
- Test: php -l temiz; /rehber/oyun-hissi, /en, /ar 200; site haritasında 7 dil; 390 px'te TR ve AR taşma yok.

---

## Aşama 63 — Yapay Zekâ Dersi 7: Google Flow'da ücretsiz video (02.01.2027)

- İstek: @teknogretmenler'in ekran canlandırmalı eğitim Reels'i örnek alındı; konu Cem'in seçimiyle yapay zekâ ile video üretme.
- Bilgi kontrolü (Google Flow yardım sayfası): aboneliği olmayana günde 50 kredi; Veo 3.1 Lite 4/6/8 sn 720p = 10 kredi (günde 5 video); ücretsiz hesapta 14–17 UTC (TR 17–20) video kapanabilir; uzatma yalnız abonelerde. Flow adresi artık flow.google.com; arayüz ajan panelli, model seçimi dişli > Varsayılan video ayarları.
- Video (42 sn, 1080×1920): kodla çizilmiş tarayıcı/Flow arayüzü, imleç ve tıklama, 4 bölümlü renkli çubuk, kelime vurgulu altyazı, baştan sona "Yorumlara FLOW yaz". Balıkçı sahnesi Cem'in hesabında Flow'da Veo 3.1 Lite ile üretildi (10 kredi). Ses: ElevenLabs dördüncü hesap, Batu sesi (Ercüment yerine). Videoda hesap adı/e-posta yok ("Merhaba!" yazıldı).
- Rehber: /rehber/yapay-zeka-video (rehber2.php, REHBERLER, SITE_HARITASI, 6 dil çevirisi; denetim 0 eksik). Instagram kuralı FLOW.
- Plan: d07-flow-video, 03.01.2027 13:00, reels, ortak @cemyurtlak; medya panelden yüklendi.
- Değişen dosyalar: app/views/rehber.php, app/views/rehber2.php, app/views/pages.php, app/locales/*.json, app/ig-kurallar.json, app/ig-plan.json; Claude outputs/instagram/plan/d07-flow-video/
- Test: php -l temiz; yerelde 7 dilde 200, site haritasında 7 adres; mobil (390 px) TR ve AR görünüm kontrol edildi.

## Aşama 62 — Yeni yıl 2027 Reels'i (31.12.2026)

- İstek: @alfalen.web için yeni yıl paylaşımı. İlk video (kod editöründe 2027 + seslendirme) beğenilmedi; önce durağan görsel, sonra görselin havai fişekli hâli istendi. Canva'da üretilen sürümde 2027 yakınlaşınca kadraj dışına taşıdı; kodla yeniden yapıldı.
- Yapılanlar: 1080×1350, 12 sn animasyon (Playwright + canvas, deterministik renderAt): roketler, 16 patlama, 2027 ışık hüzmeleriyle belirme, kod satırı yazılması, konfeti/sim, logo. Ses: ElevenLabs ses efekti (havai fişek), her patlamaya denk getirildi; konuşma ve müzik yok.
- Paylaşım: ig-plan.json'a y00-yeniyil-2027 (31.12.2026 20:30, reels, ortak @cemyurtlak, yapay_zeka: false). GitHub'a web yüklemesiyle işlendi; medya (yeniyil.mp4, kapak.jpg) panelden zip ile yüklendi.
- Değişen dosyalar: app/ig-plan.json; Claude outputs/instagram/plan/y00-yeniyil-2027/yeniyil.mp4
- Test: plan panelde 'bekliyor' olarak görünüyor; /ig-medya/y00-yeniyil-2027/ altındaki video ve kapak 200 dönüyor.

## Aşama 61 – BALON Reels'i baştan yapıldı (30.12.2026)
- **İstek:** Cem ilk videoyu kalitesiz buldu (oyun gibi, bulanık, yazılar zayıf, son adımlarda fark az). Ayrıca video "daha güzel yap" ile başlamasın; önce yapay zekâya soru sorulsun, bir görsel gelsin; her terimden sonra gelen düzeltme anlaşılır olsun. Açılış metni için B seçeneğini onayladı.
- **Yapılanlar:** Açılış sohbet ekranı: soru yazılıyor → yapay zekâ kötü sahne görseli veriyor → "daha güzel yap" → neredeyse aynısı ("NEREDEYSE AYNI" damgası) → görsel tam ekrana büyüyor. Yeni seslendirme (ElevenLabs Ercüment, üçüncü hesap, 34,2 sn).
- Sahne yeniden kuruldu: Poly Haven CC0 HDRI (belfast_sunset_puresky) ve CC0 dokular (rock_boulder_dry, rock_face_03, aerial_sand; renk/normal/pürüzlülük/AO), şapkalı peri bacaları, dikişli kumaş, ipli hasır sepetli balonlar, gerçek gün doğumu gölgeleri, renk düzeltme/vinyet/gren (son adım).
- Her adımda değişim soldan sağa perdeyle gösteriliyor (sol yeni, sağ eski), altında sarı "→ ne değişti" satırı, gerekli adımlarda değişen yere halka; sonda ÖNCE/SONRA bölünmüş ekran, ardından "Yorumlara BALON yaz".
- 1080×1920, 30 fps, 34,5 sn, yüksek bit hızı (balon2.mp4 ~15 Mb/sn; yükleme için balon2_ig.mp4 ~8 Mb/sn). Yeni kapak: ÖNCE/SONRA.
- **Değişen dosyalar:** Claude outputs/instagram/plan/y01-3b-balon/ (video, kapak, sahne.html).
- **Test:** Anahtar kareler tek tek incelendi. Panele yükleme Cem'in onayından sonra.

## Aşama 60 – "Daha güzel yap" yerine 10 terim: Kapadokya 3B Reels, BALON rehberi (30.12.2026)
- **İstek:** Cem, dablabs.ai'nin "daha güzel yap → 10 terim" Reels'ini (İstanbul yatı) gösterip Alfalen için benzerini istedi; rehbere ve paylaşım sırasına eklenecek. Konu ve metni onayladı ("tamam başla"). Onay bekleyen "3B sahne, 8 komut" (Mars) Reels'i bunun yerine geçti.
- **Yapılanlar:** Three.js ile Kapadokya sahnesi (peri bacaları, 60 balon), 10 adımda gerçekten değişiyor: low-poly, PBR, normal/bump map, HDRI (Sky + ortam ışığı), yumuşak gölge, instancing, emissive alev, sis, parçacık + kuş sürüsü, bloom. Seslendirme ElevenLabs (Ercüment, üçüncü hesap, 29,7 sn; terimler Türkçe okunuşla yazıldı, altyazıda doğru yazım). Video 1080×1920, 30 fps, ~30,6 sn; kareler tarayıcıda çizilip ffmpeg ile birleştirildi (kaynak: Claude outputs/instagram/plan/y01-3b-balon/).
- Rehber `/rehber/3b-sahne-komutlari` (rehber2.php): başlangıç komutu + 10 terim, her birinde açıklama ve "Kopyala" düğmeli hazır komut; 7 dil (41 metin × 6 dil), SITE_HARITASI. Rehber yönlendirmesi rakam içeren adreslere izin verecek şekilde güncellendi (`[a-z0-9-]+`).
- `app/ig-kurallar.json`: BALON kuralı → rehber bağlantısı. `app/ig-plan.json`: `y01-3b-balon` Reels, 05.01.2027 13:00, ortak @cemyurtlak, yapay zekâ etiketi açık, Instagram müziği yok (seslendirme var).
- **Değişen dosyalar:** `app/views/rehber.php`, `app/views/rehber2.php`, `app/views/pages.php`, `app/router.php`, `app/locales/{en,de,ru,es,fr,ar}.json`, `app/ig-kurallar.json`, `app/ig-plan.json`, `GELISTIRME_GUNLUGU.md`.
- **Test:** Yerelde /rehber/3b-sahne-komutlari TR/EN/AR 200, 11 kopyala düğmesi, site haritasında 7 adres; çeviri denetimi 6 dilde 0 eksik; video kareleri tek tek kontrol edildi.

## Aşama 59 – Proje danışmanlığı serisi: 3 kaydırmalı gönderi daha (29.12.2026)
- **İstek:** Aşama 58'in devamı; Cem'in seçtiği kaydırmalılar.
- **Yapılanlar:** `t02-2204b-5-fikir` (02.01.2027 13:00, 8 görsel): 5 ana alanda uydurma başlangıç fikri (kütüphane ödünç verisi, kapak toplama kutusu, karınca yuvası gözlemi, kaldırım erişilebilirliği, kantin kuyruğu), "fikri senin yap" uyarısı, 2204-B son gün 10 Şubat 2027. `t04-bilgisayarda-proje` (09.01.2027 13:00, 8 görsel): açık veri, simülasyon, makine öğrenmesi, eğitsel oyun, anket + üç kırmızı çizgi. `t03-juri-10-soru` (23.01.2027 13:00, 13 görsel): 10 soru + nasıl cevaplanır + stant ipuçları. Hepsi ortak @cemyurtlak, çağrı PROJE. Fikirler öğrencilerimizin projelerine benzemeyecek şekilde seçildi; tematik alan adları 2027 rehberindeki adlarla yazıldı.
- **Değişen dosyalar:** `app/ig-plan.json`. Görseller panelden yüklenir; kopyalar `Claude outputs/instagram/plan/t0x-…/`.
- **Test:** Görseller tek tek kontrol edildi; JSON geçerli.

## Aşama 58 – Proje danışmanlığı serisi: TÜBİTAK 2204-A "7 hata" gönderisi ve PROJE kuralı (29.12.2026)
- **İstek:** Cem: @umutcancelikis'in "Gerçekçi yap yazma, kameraman gibi konuş" Reels'i gibi ama daha kaliteli içerik; hizmetlerdeki proje danışmanlığına bağlansın, projelerle ilgili bilgimizi paylaşalım, @cemyurtlak ortak çalışan olsun; video, eğitim görseli, kaydırmalı gönderi hepsi. Ek kural (Cem): "yapacağımız şeyler projelerimizin çalınmasına sebep olmasın".
- **Araştırma (Instagram, 8 arama, ~160 gönderi):** En çok tutan biçim "aynı yapay zekâ, sadece komut değişti": basit 3B sahne her terimle gerçekçileşiyor + "yorumlara X yaz" (ör. 43 bin beğeni / 4 bin yorum, 7,7 bin, 5,5 bin, 3,4 bin). TÜBİTAK içerikleri düşük etkileşimli (5–120 beğeni), istisna yorumla fikir dağıtan kaydırmalılar. 2204-A son başvuru 4 Ocak 2027 17.30, 2204-B 10 Şubat 2027 17.30 (tubitak.gov.tr).
- **Cem'in seçtikleri:** Reels: 3B proje sahnesi (8 komut), fikirden TÜBİTAK projesine, yapay zekâ rapor danışmanı. Kaydırmalı: 2204-A 7 hata, 2204-B 5 alanda fikir, jürinin 10 sorusu, projeyi bilgisayarda yapmak.
- **Gizlilik kuralı:** Öğrencilerimizin proje konusu/fikri/kodu/raporu/oyun sahnesi hiçbir içerikte kullanılmaz; örnekler sıfırdan uydurulur. Paylaşılan fikirler kendi öğrencilerimizin konularına benzememeli (TÜBİTAK internette yayımlanmış metinle yüksek benzerliği elenme sebebi sayar).
- **Yapılanlar:** `t01-2204a-7-hata` kaydırmalı (10 görsel, 30.12.2026 13:00, ortak @cemyurtlak): proje bitmeden başvuru, şablon/2–20 sayfa, özet 150–250, ad ≤15 kelime, dosya adı ≤25 karakter/10 MB, başka yarışmaya girmiş proje, intihal (3 yıl men) + "son gün tuzağı" (ARBİS, onay, form) + PROJE çağrısı. Kurallar 2027 çağrı ve rehberinden (2204 proje asistanı kural dosyası). Yeni Instagram kuralı **PROJE** (`ig-kurallar.json`): DM'de yarışma/alan/aşama sorulur, fikrin ayrıntısı istenmez, `/proje-danismanligi` bağlantısı; Cem'e bildirim.
- **Değişen dosyalar:** `app/ig-plan.json`, `app/ig-kurallar.json`, `CLAUDE.md`. Görseller panelden yüklenir; kopyalar `Claude outputs/instagram/plan/t01-2204a-7-hata/`.
- **Test:** Görseller tek tek kontrol edildi; JSON geçerli; /proje-danismanligi 200.

## Aşama 57 – Mizah serisine 3 yeni görsel (27.12.2026)
- **İstek:** Cem: "Ara sıra paylaşabilmek için mizah görseli de oluşturalım. İnternetteki bize uyabilecek tüm mizah görsellerini araştıralım."
- **Araştırma:** 2026'da en çok paylaşılan yapay zekâ mizahı konuları: kullanım sınırı/yenilenme saati, "kısa yaz" dediğinde uzun cevap, hata yapıp özür dileyip aynı hatayı tekrarlayan yapay zekâ, "yapay zekâ işimi alacak mı" kaygısı, "çamaşırı bulaşığı yapsın, resmi yazıyı ben yazayım" beklentisi. Markalar için mizahın paylaşımı/erişimi artırdığı kaynaklarda tekrar ediliyor. Kopyalanmadı; aynı derdi kendi karakterimizle anlattık.
- **Yapılanlar:** Gemini "Pixar Multitasking Driver" sohbetinde yazısız 3 görsel, Türkçe yazılar Anton ile: `m02-kullanim-hakki` ("KULLANIM HAKKIM SAAT 15.00’TE YENİLENİYOR / BEN, 14.59’DA", 06.01.2027 13:00), `m03-kisa-yaz` ("YAPAY ZEKÂYA: ‘KISA YAZ, İKİ CÜMLE YETER’ / YAPAY ZEKÂNIN ‘İKİ CÜMLESİ’", 16.01.2027 13:00, açıklamada sayıyla uzunluk ipucu), `m04-ozur-dilerim` ("YAPAY ZEKÂ: ‘HAKLISINIZ, ÖZÜR DİLERİM!’ / …VE AYNI HATAYI 5. KEZ YAPIYOR", 26.01.2027 13:00, açıklamada "yeni sohbet aç" ipucu). Her açıklamada soru + arkadaşına gönder satırı.
- **Değişen dosyalar:** `app/ig-plan.json`. Görseller panelden yüklendi; kopyalar `Claude outputs/instagram/plan/m0x-…/1.jpg`.
- **Test:** Görseller kontrol edildi; takvim JSON geçerli.

## Aşama 56 – Mizah serisi: ilk "hayal / gerçek" görseli (27.12.2026)
- **İstek:** Cem'in örneği (@chatgptricks, "How we thought AI would be / How it's actually going", 72,8 B beğeni, 2,7 B paylaşım): ara sıra bunun gibi Türkçe komik görseller paylaşalım.
- **Yapılanlar:** Örnek kopyalanmadı; kendi konseptimiz: Cem'in güneş gözlüklü Pixar karakteri. Üst panel "YAPAY ZEKÂ ASİSTANI KURUNCA HAYALİM" (robot çalışıyor, karakter ince belli bardakta çay içiyor), alt panel "KURULUMU YOUTUBE’DAN İZLEYİP KENDİM YAPINCA" (robot kablolara dolanmış tütüyor, karakter telefonla bilgisayar arasında). **Cem’in düzeltmesiyle (27.12 akşam) alt panel değişti:** "YAPAY ZEKÂYLA ÇALIŞMAYA BAŞLAYINCA GERÇEK" — karakter arabada, yan koltukta açık dizüstünde Claude, bir eli klavyede, diğer elinde telefonla Claude’a sesli komut veriyor (direksiyonu dizleriyle tutuyor). Açıklamaya "araba kullanırken telefona/bilgisayara dokunmuyoruz" şaka notu eklendi. Kaynak sohbet: Gemini "Pixar Multitasking Driver" (üst paneli referans olarak yükleyip). Görsel Gemini'de yazısız üretildi (sohbet "Pixar Karakter Tasarımı"), Türkçe yazılar Anton yazı tipiyle sonradan eklendi (Gemini Türkçe harfleri bozabiliyor). 1080×1350.
- Takvim: `m01-asistan-hayal` önce 31.12.2026 13:00’e kondu; Cem’in isteğiyle (“bugün akşam paylaşalım”) 27.12.2026 20:30’a alındı, o saatteki `c05-5-hata` karuseli 31.12.2026 13:00’e kaydırıldı. Son hâl: üst yazı “BİLGİSAYARA YAPAY ZEKÂ YÜKLEMEDEN ÖNCEKİ HAYALİM”, alt panelde ayaklar direksiyonda, yüz stresli. Önceki not: (yılbaşı günü hafif içerik), açıklamada "1 mi 2 mi?" yorum sorusu + arkadaşına gönder satırı.
- **Değişen dosyalar:** `app/ig-plan.json`, `CLAUDE.md`. Görsel: `Claude outputs/instagram/plan/m01-asistan-hayal/1.jpg` (panelden yüklendi).
- **Test:** Görsel kontrol edildi; takvim JSON geçerli.

## Aşama 55 – Yapay zekâ ekibi: sabah toplantısı paneli ve WhatsApp özeti (27.12.2026)
- **İstek:** Cem'in örneği (@cagkan.dev, "ekibimin dördü de yapay zekâ"). "Evet başla." Ayrıca haftalık trend taramasının sonuçları bir yerde kullanılsın.
- **Yapılanlar:** Yeni `app/lib/ekip.php` (`Ekip`): dört ajan, rakamlar yalnız gerçek kaynaklardan.
  - **Analist:** Instagram API'den takipçi (günlük geçmiş `data/ekip-takipci.json`, dün/7 gün farkı), son 20 gönderinin beğeni/yorumu; son 30 günün gönderilerinde erişim/izlenme/kaydetme/paylaşım (`/insights`; izin yoksa hata panelde gösterilir). 3 saat önbellek.
  - **Dağıtıcı:** `ig-plan.json` + yayın durumu: son 24 saatte yayınlananlar, sıradaki 3, sorunlu gönderiler, görseli eksikler, önümüzdeki 7 günde boş gün sayısı.
  - **Yorumcu:** `ig-kayit` son 24 saat: yorum → DM, DM cevabı, yorum altı cevap, hatalar, en çok istenen kurallar; site mesajı ve spam sayısı.
  - **Trend Avcısı:** haftalık trend taraması raporunu panele yazar (`POST /api/ekip-trend?k=` ayrı, yalnız trend yazabilen anahtar `data/ekip-anahtar.json`; ya da panel oturumuyla `POST /yonetim/ekip/trend`). Öneriler panelde "Üretilsin / Geç" ile işaretlenir; son 26 rapor arşivde.
  - **Sabah toplantısı:** her gün 09:00'dan sonra ilk ziyarette ya da cron'da bir kez (`Ekip::tick`): rakamlar toplanır, Claude (asistan modeli, aylık tavan içinde) yalnız verilen rakamlarla en fazla 3 cümlelik yorum yazar, özet `Asistan::team` ile Cem'e WhatsApp'tan gider. Panelde "Toplantıyı şimdi yap" düğmesi.
- Panel: `/yonetim/ekip` (menüde "Ekip"), dört ajan kartı; yönetim menüsü dar ekranda alt satıra geçiyor.
- **Değişen dosyalar:** `app/lib/ekip.php` (yeni), `app/bootstrap.php`, `app/cron.php`, `app/router.php`, `app/views/admin.php` (`admin_ekip()`), `css/site.css`.
- **Test:** Yerel: trend raporu kaydı, öneri işaretleme, özet satırları, panel 390 px ve masaüstü görünümü; Instagram bağlantısı yerelde olmadığı için Analist canlıda denenecek.
- **Canlı test:** Analist gerçek erişim/izlenme rakamlarını okuyor (istatistik izni var). "Toplantıyı şimdi yap" ile özet WhatsApp'a gönderildi. Yapay zekâ yorumu boş geldi; hata kaydı (`yorum_hata`) sebebi gösterdi: model önce düşünüyor ve 400 jetonluk sınır düşünmeye gidiyordu → `max_tokens` 2500.
- **Trend anahtarı (Cem'in izniyle):** Panel anahtarı göstermiyor; `POST /yonetim/ekip/anahtar` (panel oturumu) ile anahtar dışarıdan atanır, aynı anahtar haftalık tarama görevinin istemine yazılır. Görev raporu `/api/ekip-trend?k=` ile oturum gerektirmeden yazar. Trend görevinin istemi, raporu panel oturumuyla `/yonetim/ekip/trend`'e yazacak şekilde güncellendi.

## Aşama 54 – Yönetim panelinden mesaj silme (27.12.2026)
- **İstek:** Panelde bekleyen gereksiz mesajları silebilmek.
- **Yapılanlar:** Her mesaj kartının altına "Sil" düğmesi (onay sorar, kalıcı siler; gelen mesajlarda da spam sekmesinde de). Spam sekmesine "Tüm spam mesajları sil (N)" düğmesi. Yeni rotalar `POST /yonetim/mesaj-sil` ve `POST /yonetim/spam-temizle`. Eski kayıtlarda `id` olmayabildiği için `mesaj_anahtar()` (id yoksa tarih+telefon+metin özetinden anahtar).
- **Değişen dosyalar:** `app/views/admin.php`, `app/router.php`, `css/site.css` (`.btn-sil`).
- **Test:** Yerel: id'li ve id'siz mesaj silindi, toplu spam temizliği yalnız spamları sildi, sözdizimi temiz.

## Aşama 53 – Yönetim panelinde spam mesajları ayrı bölüme alındı (27.12.2026)
- **İstek:** Mesajlar sayfasında spam çok birikmiş ve karışık görünüyor; Mesajlar'da yalnız normal mesajlar, alt başlık "Spam"e girilince spam mesajlar görünsün.
- **Yapılanlar:** `/yonetim` artık yalnız spam olmayan mesajları listeliyor. Başlığın altına "Gelen mesajlar (N) / Spam (N)" alt sekmeleri eklendi. Yeni `/yonetim/spam` sayfası spam olarak ayrılan mesajları ("Spam değil" düğmesiyle) ve engelli adres listesini gösteriyor. "Spam değil" denince mesaj gelen mesajlara geçiyor; "Kaldır" (engel kaldırma) sonrası spam sayfasına dönülüyor.
- **Değişen dosyalar:** `app/views/admin.php` (`admin_messages(bool $spamMi)`), `app/router.php` (`GET /yonetim/spam`, engel-kaldır yönlendirmesi), `css/site.css` (`.yon-alt`).
- **Test:** Yerel: 1 normal + 1 spam örnek kayıtla iki sayfa ayrı ayrı doğru listelendi, sayaçlar doğru; PHP sözdizimi temiz.

## Aşama 52 – Kopya kâğıdı: Web sitene ekleyebileceğin 12 ücretsiz şey (27.12.2026)
**İstek:** Cem @ramofflow'un “Claude'u video editörüne çeviren 15 ücretsiz GitHub reposu” gönderisini gönderdi, işe yarar bir şey var mı diye sordu; önerdiğim işletmelere uyarlanmış kopya kâğıdına “evet hazırla” dedi. Ayrıca güneş gözlüklü son karakteri beğendi.

**Yapılanlar:**
- Tek görsel (1080×1350): 12 kart (WhatsApp butonu, Google Haritalar, Google İşletme Profili, Google yorum QR kodu, tawk.to, Cal.com, Tally, Brevo, Google Analytics, Microsoft Clarity, Search Console, SSL/Let's Encrypt), her kartta 📱 telefondan da yönetilir / 💻 kurulumu bilgisayarda işareti, köşede güneş gözlüklü karakter, altta “Bağlantılar için yorumlara ARAÇ yaz”. Bilgiler doğrulandı: Brevo günde 300 e-posta (Brevo yardım sayfası), Clarity süresiz ücretsiz ve trafik sınırsız, tawk.to telefon uygulaması, Google yorum QR kodunun şimdilik yalnız bilgisayardan alınabildiği (Google yardım sayfası).
- /rehber/ucretsiz-araclar: “Web sitenize ekleyebileceğiniz diğer ücretsiz araçlar” bölümü (8 araç, ilk adımlarıyla) eklendi; 6 dil çevirisi, denetim 0 eksik. ARAÇ DM metni 12 aracı da kapsayacak şekilde güncellendi.
- Takvim: k01-12-ucretsiz, 17.01.2027 13:00 (pazar, tek görsel).
- Karakter notu düzeltildi: “siyah gözlük” = camları siyah güneş gözlüğü.

**Değişen dosyalar:** app/views/rehber2.php, app/locales/{en,ru,de,es,fr,ar}.json, app/ig-kurallar.json, app/ig-plan.json, CLAUDE.md, GELISTIRME_GUNLUGU.md. Sunucuda: /ig-medya/k01-12-ucretsiz/1.jpg.

**Test:** Görsel iki kez render edilip kontrol edildi (başlık taşması düzeltildi); php -l temiz; çeviri denetimi 6 dilde 0 eksik.

---

## Aşama 51 – İşletmenin adıyla örnek site (Instagram yorum → DM) ve gözlüklü karakter (27.12.2026)
**İstek:** Cem @appandcapital'ın “İşletmenizin adını yorumlara yazın, size özel vitrin sitenizi hazırlayalım” gönderisini gönderdi: Alfalen için bunun gibi bir şey kullanabiliriz. Ayrıca karaktere siyah gözlük takılsın, şu hâli çok aptalca duruyor.

**Yapılanlar:**
- `/siteni-gor?ad=…` (noindex, tek dil): işletme adı başlıkta; 13 sektörün kurumsal örneği “<ad> ile açın” kartlarıyla; ad yoksa form. Örnek sitelerde `?ad=` (ya da 3 gün saklanan `demo_ad` çerezi) işletme adını, logoyu ve “Örnek site” şeridini o adla değiştirir. Ad temizlenir (etiket/bağlantı/emoji atılır, en çok 40 karakter, kaçışlı yazılır); hiçbir şey kaydedilmez.
- Instagram: kurallara `aciklamada` alanı eklendi. Açıklamasında “yorumlara işletmenin adını yaz” geçen gönderide her yorum (başka anahtar kelime yoksa) İŞLETME ADI kuralına gider; DM'de `{ad}` ve `{ad_url}` ile kişisel bağlantı, ad çıkmazsa `dm_adsiz`. Her yorumda Cem'e bildirim (olası müşteri).
- Karakter yeniden üretildi: siyah çerçeveli gözlük, sakin ve özgüvenli ifade; 3 poz (gösteren, başparmak, telefon gösteren). Örnek kare yenilendi.

**Değişen dosyalar:** app/views/demolar.php, app/views/ornekler.php, app/router.php, app/lib/instagram.php, app/ig-kurallar.json, CLAUDE.md, GELISTIRME_GUNLUGU.md. Cihazda: Claude outputs/karakter/.

**Test:** Yerel sunucu: `/siteni-gor?ad=Deniz Kafe <script>` → etiketler atıldı, kartlar “ile açın”; çerezle /ornek/kordon-butik-otel'de ad 5 yerde değişti, çerezsiz değişmedi. Kural eşleşmesi: işaretli gönderide “Deniz Kafe ☕” → İŞLETME ADI, “FOTO” → FOTO, başka gönderide eşleşme yok. Gönderisi (Reels) henüz yok; metni Cem'le netleşecek.

---

## Aşama 50 – Örnek Reels incelemesi ve Alfalen karakteri (27.12.2026)
**İstek:** Cem @online.ai.dersim'in Reels'ini gönderdi: tarzı ve kendine özel karakteri güzel, eğitim içeriğinden işimize yarayanları al, video tarzını incele.

**Yapılanlar:** Videonun 7 karesi ve açıklaması, profil incelendi; öğrenilenler CLAUDE.md'ye yazıldı (karikatür karakter, sonucu gösteren kanca + döngü, numaralı rozet + yüzen ekran kartı, baştan sona “Yorumlara X yaz” hapı, dürüstlük notu). Cem'in fotoğrafından Gemini'de Pixar tarzı karakteri üretildi (3 poz), yeşil zeminden saydam PNG'ye kesildi, Ders 6 görseliyle örnek kare hazırlandı.

**Değişen dosyalar:** CLAUDE.md, GELISTIRME_GUNLUGU.md. Cihazda: Claude outputs/karakter/ (poz1-3.png, karakter-pozlar.jpg, ornek-kare.jpg).

**Test:** Saydam kesim üç pozda da temiz (yeşil taşma giderildi); örnek kare 1080×1920 render edildi.

---

## Aşama 49 – Yapay Zekâ Dersi 6: Telefon fotoğrafını vitrin fotoğrafına çevir + FOTO kuralı (27.12.2026)
**İstek:** Cem: Ders 6'yı fotoğrafı da bularak kendin yap, onay sorma. (Öncesinde sanal sunucu / kendi yüzüyle konuşan video fikri konuşuldu; Cem eski sistemle devam dedi.)

**Yapılanlar:**
- Ders gerçekten uygulanarak hazırlandı: Gemini'de (Nano Banana 2; ücretsiz kullanıcıda da var) önce garsonun telefonla çektiği izlenimi veren kötü bir künefe fotoğrafı üretildi (sarı ışık, telefon gölgesi, peçete, kablo, çay bardağı), sonra bu fotoğraf Gemini'ye yüklenip “yemeği değiştirme, gölge ve dağınıklığı kaldır, gün ışığı” komutuyla düzenlendi. Tabak ve porsiyon aynı kaldı.
- Yeni tarz (önce/sonra + büyük kinetik altyazı): sorunlar kırmızı ✕ ile işaretleniyor, fotoğraf Gemini sohbetine yükleniyor, komut yazılıyor, perde açılıp SONRA görünüyor, kaydırıcı yarıda durup ikisi yan yana, “Tek kural: yemeği asla değiştirme”, yorum kutusuna FOTO. Altyazı ekranın altında en çok 3 kelimelik büyük, o anki kelime sarı (Cem'in örneğindeki tarz). Seslendirme 27 sn (üçüncü ElevenLabs hesabı, Ercüment).
- Reels d06-foto 14.01.2027 13:00 (perşembe), @cemyurtlak ortak, AI etiketi otomatik.
- Instagram FOTO kuralı (FOTO/FOTOĞRAF): DM'de tam düzenleme komutu (ürün geneline uyarlanmış) + “ürünü güzelleştirme, yalnız ışık/arka plan” kuralı + 100 komut arşivi bağlantısı.

**Değişen dosyalar:** app/ig-plan.json, app/ig-kurallar.json, GELISTIRME_GUNLUGU.md, CLAUDE.md. Sunucuda: /ig-medya/d06-foto/ (vitrin-fotograf.mp4, kapak.jpg).

**Test:** 13 önizleme karesi incelendi (etiket yerleri ÖNCE/SONRA düzeltildi), tam render 31,3 sn; JSON dosyaları geçerli.

---

## Aşama 48 – Açıklamalarda “takip et ve yorumlara X yaz” (27.12.2026)
**İstek:** Cem örnek Reels gönderdi (öğrenmem için). Örnekte “🎁 Takip et ve EDİTÖR yaz, sana göndereyim” açıklaması 1.705 beğeniye karşı 6.050 yorum almış: hediye + takip koşulu yorumu ve takibi birlikte artırıyor.

**Yapılanlar:** Bekleyen 43 gönderinin açıklamasındaki “yorumlara X yaz” çağrısı “takip et ve yorumlara X yaz” oldu (satır başındaysa “🎁 Takip et…”; “yazın” diyen resmî metinlerde “takip edin”). Yorum eşleştirme (YORUMLARA X YAZ) etkilenmez. Öğrenilenler CLAUDE.md'ye yazıldı.

**Değişen dosyalar:** app/ig-plan.json, GELISTIRME_GUNLUGU.md, CLAUDE.md.

---

## Aşama 47 – Yapay Zekâ Dersi 5: Dolandırıcı mesajı yapay zekâya sor + KONTROL kuralı (26.12.2026)
**İstek:** Cem: daha çok ders videosu ve Reels; kaliteli olsun, gönderdiği örneklerden öğrenilsin, farklı tarzlar denensin.

**Yapılanlar:**
- Yeni tarz (koyu zemin + telefon ekranı): kelime kelime “BU MESAJA TIKLAMAYIN” kancası, kurgu numaradan sahte kargo SMS'i, şüpheli yerler sesle aynı anda kırmızı çerçeve + etiket (acele / resmî olmayan adres / para isteği), aynı telefon yapay zekâ sohbetine dönüşüyor, 3 uyarı + kırmızı karar, iki kural kartı (KGM SMS ile borç bildirmez; kargo adresi bağlantıyla istemez), yorum kutusuna KONTROL. Seslendirme 26 sn (üçüncü ElevenLabs hesabı).
- Reels d05-kontrol 07.01.2027 13:00 (perşembe; ders artık pazartesi + perşembe), @cemyurtlak ortak.
- Instagram KONTROL kuralı: DM'de hazır kontrol komutu + güvenlik notu + 100 komut arşivi bağlantısı.

**Değişen dosyalar:** app/ig-kurallar.json, app/ig-plan.json, GELISTIRME_GUNLUGU.md, CLAUDE.md (video: Claude outputs/instagram/plan/d05-kontrol).

**Test:** 7 kare incelendi; panel yüklemesi.

---

## Aşama 46 – Seçili gönderiler @cemyurtlak ile ortak (collab) yayınlanıyor (26.12.2026)
**İstek:** Cem, @cemyurtlak takipçilerini @alfalen.web'e yönlendirmek için gönderilere ortak çalışan eklenmesini istedi; öneri üzerine yalnızca güçlü gönderilerde (Yapay Zekâ Dersi + animasyonlu Reels) yapılması kararlaştırıldı.

**Yapılanlar:**
- `IgYayin::ortak()`; planda `"ortak": ["cemyurtlak"]` olan gönderinin konteynerine `collaborators` eklenir (Reels, karusel, tek görsel). API reddederse gönderi ortaksız yayınlanır ve uyarı gider.
- Yayından sonra Cem'e WhatsApp: “Ortak gönderi daveti … bağlantıyı açıp kabul edin” (API ile gönderilen davetlerde Instagram bildirimi gelmeyebiliyor).
- d01–d04 ve r01–r04'e `ortak` eklendi.

**Değişen dosyalar:** app/lib/igotomat.php, app/ig-plan.json, GELISTIRME_GUNLUGU.md.

**Test:** php -l temiz; `ortak()` kullanıcı adını temizliyor ve 3 ile sınırlıyor. Canlı doğrulama 28.12 13:00 Ders 1 yayınında.

---

## Aşama 45 – Otomatik yayın kilitlenme hatası düzeltildi (26.12.2026)
**Sorun:** 26.12 20:30'da yayınlanması gereken ilk API gönderisi (a01) “bekliyor”da kaldı; “Şimdi tara” “zaten çalışıyor” dedi. Sebep: `IgYayin::tara()` kilidi `.ig-yayin.lock` ile durum deposu `Store::update('ig-yayin')` kilidi aynı dosyaydı. tara() kilidi tutarken ilk `set()` çağrısı aynı dosyaya ikinci kez kilit istedi ve süreç kendini sonsuza dek bekledi; kilit hiç bırakılmadığı için sonraki tüm çalışmalar da durdu. Önceki gönderiler Chrome ile elle paylaşıldığı için bu kod yolu ilk kez bugün çalıştı.

**Yapılanlar:**
- tara() kilidi `.ig-yayin-tara.lock` oldu; durum deposu `ig-yayin-durum` oldu (eski kilit takılı kalan süreçte durduğu için depo adı da değişti). Eski `ig-yayin.json` kayıtları ilk yazmada yeni depoya taşınır.
- Yerelde test: tara kilidi tutulurken `set()` iki kez yazdı, takılmadı.
- a01 (Yapay zekâya yazmaman gereken 8 bilgi) gecikmeli olarak yayınlandı (bkz. kontrol).

**Değişen dosyalar:** app/lib/igotomat.php, GELISTIRME_GUNLUGU.md, CLAUDE.md.

---

## Aşama 44 – Paylaşım takvimi yeniden sıralandı (26.12.2026)
**İstek:** Cem: gönderiler yapılış sırasına göre eklendi; daha geniş kitle çekmek için sıra doğru mu, kontrol et.

**Yapılanlar:**
- İlk hafta referans (Balkar, Hedef, vitrin) yerine paylaşılma ihtimali yüksek, herkese yarayan içerikle açılıyor: 26.12 a01 (yapay zekâya yazmaman gereken 8 bilgi), 27.12 c05 (5 site hatası), 28.12 p03 (Google'da rakip), 30.12 a03 (yapay zekâ uydurur mu).
- Referanslar seyreltildi: c03 Balkar 03.01, c04 Hedef 08.01, c06 vitrin 16.01 (sonra p19 01.02, p23 08.02).
- a01 yılbaşı gecesinden (31.12) alındı; 31.12 boş (erişimin en düşük olduğu akşam).
- a02 “komutun 6 parçası” takvimden çıkarıldı: Ders 1 “5 parça” diyor, çelişiyordu (görselleri sunucuda duruyor; git geçmişinden geri alınabilir).
- p04 04.01'e, a05 05.01'e kaydı. p24 açıklaması 10 komut yerine 100 komut arşivine (ARŞİV) yönlendiriyor.

**Değişen dosyalar:** app/ig-plan.json, GELISTIRME_GUNLUGU.md, CLAUDE.md.

**Test:** JSON sıralı ve geçerli; 26.12 20:30'da a01 yayınlanacak.

---

## Aşama 43 – Yapay Zekâ Dersi 4: Hangi yapay zekâ hangi iş için (Reels) (26.12.2026)
**İstek:** Cem üçüncü ElevenLabs hesabını bağladı (“ucuncu elevenlas”); Ders 4 seslendirildi ve üretildi.

**Yapılanlar:**
- Reels d04-hangisi (18.01.2027 13:00): üç araç kartı + “Hangisi en iyi?” üstü çiziliyor → “Hangi iş için?”; iş → araç eşleştirmesi (günlük işler/sesli sohbet → ChatGPT, Google hesabı → Gemini, uzun doğal metin → Claude); iki taslak, iyisi seçiliyor; “üçünün de ücretsiz sürümü var”; yorum kutusuna HANGİSİ. Öğrenilenlere uygun olarak seslendirme 24 sn (toplam 28 sn), konuşma ilk saniyede başlıyor.
- Açıklamada HANGİSİ kancası ve “gönder” satırı; DM → /rehber/yapay-zeka-secimi + komut oluşturucu (Aşama 41).

**Değişen dosyalar:** app/ig-plan.json, GELISTIRME_GUNLUGU.md (video: Claude outputs/instagram/plan/d04-hangisi).

**Test:** 6 kare incelendi; panel yüklemesi sonrası “bekliyor”.

---

## Aşama 42 – Reels'e otomatik yapay zekâ etiketi (26.12.2026)
**İstek:** Instagram 2 Aralık 2026'dan beri gerçekçi yapay zekâ sesi/görüntüsü içeren ama etiketlenmemiş içeriği yeni kitlelere önermiyor. Reels seslendirmelerimiz ElevenLabs ile yapıldığı için Cem etiket eklenmesini onayladı.

**Yapılanlar:**
- `IgYayin` Reels konteynerine `is_ai_generated=true` gönderiyor (Content Publishing API, Haziran 2026'dan beri destekli). Gönderide `"yapay_zeka": false` ile kapatılır; karusellerde varsayılan kapalı, `"yapay_zeka": true` ile açılır.
- API parametreyi reddederse gönderi etiketsiz yayınlanır ve Cem'e “etiketi uygulamadan elle ekleyin” uyarısı gider (yayın aksamasın diye).
- ig-plan.json açıklamasına kural eklendi.

**Değişen dosyalar:** app/lib/igotomat.php, app/ig-plan.json, GELISTIRME_GUNLUGU.md, CLAUDE.md.

**Test:** php -l temiz. Canlı doğrulama ilk Reels yayınında (d01, 28.12.2026 13:00): yayın sonrası medyanın `is_ai_generated` alanı kontrol edilecek.

---

## Aşama 41 – Rehberler: hangi yapay zekâ hangi iş için (HANGİSİ) + 100 komut arşivi (ARŞİV); açıklamalara “gönder” satırı (26.12.2026)
**İstek:** Cem araba kullanırken “boş durma, bir şeyler öğren” dedi; ElevenLabs kredisi bittiği için ses gerektirmeyen işler yapıldı.

**Yapılanlar:**
- Instagram Reels sıralaması ve tutan eğitim videoları üzerine araştırma; öğrenilenler CLAUDE.md'ye yazıldı (DM ile gönderilme sinyali, 15–30 sn ideal uzunluk, ilk 3 sn konuşma + ekranda kanca, özgünlük, deneme Reels'i, Seri özelliği).
- Takvimdeki 53 bekleyen gönderinin açıklamasına hashtaglerden önce “Bu bilgiye ihtiyacı olan bir işletme sahibine gönder 📤” eklendi.
- Yeni rehber `/rehber/yapay-zeka-secimi` (ChatGPT, Gemini, Claude: hangi iş için hangisi; yalnızca ücretsiz sürümler). Instagram HANGİSİ kuralı (Ders 4 için; “seç” yanlış eşleşmeye açık olduğu için değiştirildi).
- Yeni rehber `/rehber/komut-arsivi`: 10 başlıkta 100 hazır komut, arama, başlık süzgeci, `?kategori=` parametresi, her komutta kopyala düğmesi. Komutlar `app/veri/komut-arsivi.json`'da (TR + EN). Instagram ARŞİV kuralı. 10 komut sayfasına arşiv bağlantısı.
- 7 dil: 39 yeni metin (denetim 0 eksik).

**Değişen dosyalar:** app/views/rehber2.php, app/views/rehber.php, app/views/pages.php, app/veri/komut-arsivi.json (yeni), app/locales/{en,ru,de,es,fr,ar}.json, app/ig-kurallar.json, app/ig-plan.json, CLAUDE.md, GELISTIRME_GUNLUGU.md.

**Test:** Yerelde iki sayfa TR/EN/AR/RU 200; arşivde 100 komut, otel süzgecinde 10, “review” aramasında 2 sonuç, JS hatası yok; site haritasında var.

---

## Aşama 40 – Yapay Zekâ Dersi 3 (menüyü 5 dile çevir) + komut oluşturucuya çeviri görevi + ÇEVİR kuralı (26.12.2026)
**İstek:** Cem Ders 3'ü ve serinin devamını onay beklemeden yapmamı istedi (“Onay sormana gerek yok hepsini yap”).

**Yapılanlar:**
- Komut oluşturucuya yeni görev “Menü / oda açıklaması çevirisi (5 dil)”: rol (turistik çevirmen), yemek/oda/yer adları Türkçe kalır + kısa açıklama, içindekiler (kuruyemiş, süt, gluten, acı, et türü), sonunda geri çeviri ile kontrol. Bu görevde ton/uzunluk gizlenir, bilgi alanı “Çevrilecek metin” olur. Adres parametresi: `?gorev=ceviri` (ve `?tur=`) seçimi önceden yapar. Sayfaya “Menü ve oda açıklaması çevirisi” kutusu eklendi; 4 yeni metin 6 dilde.
- Instagram ÇEVİR kuralı (ÇEVİR/CEVIR/ÇEVİRİ/CEVIRI) → `/rehber/komut-olusturucu?gorev=ceviri` DM'i.
- Reels d03-cevir (11.01.2027 13:00): sözlük çevirisi menü (Adana Status, Garbage Kebab, Ezo the Bride Soup) → 1/4…4/4 adımlar, “Çöp Şiş” kartı adım adım doluyor (açıklama, içindekiler çipleri, geri çeviri + “Anlam aynı”) → aynı satır 5 dilde (EN, DE, RU, AR, FR) + ücretsiz ChatGPT/Gemini/Claude → yorum kutusuna ÇEVİR. ElevenLabs 37,5 sn + kapanış. Arapça için konteynere Noto yazı tipleri kuruldu.

**Değişen dosyalar:** app/views/rehber2.php, app/locales/{en,ru,de,es,fr,ar}.json, app/ig-kurallar.json, app/ig-plan.json, GELISTIRME_GUNLUGU.md, CLAUDE.md (video: Claude outputs/instagram/plan/d03-cevir).

**Test:** Yerelde TR ve DE sayfasında `?gorev=ceviri` komutu doğru üretiliyor, ton/uzunluk gizli; çeviri denetimi 0 eksik; video 8 kare incelendi (taşma düzeltildi).

---

## Aşama 39 – Yapay Zekâ Dersi 2 (ücretsiz 5 araç) + rehber /rehber/ucretsiz-araclar + ARAÇ kuralı (26.12.2026)
**İstek:** Cem: içeriklerde hiçbir zaman ücretli araç önerilmesin, insanlar çok iş gören ücretsiz araçlar istiyor. Ders 2 metni (yalnızca ücretsiz araçlar) onaylandı.

**Yapılanlar:**
- Yeni rehber `/rehber/ucretsiz-araclar` (`rehber_ucretsiz_araclar()` rehber2.php; REHBERLER, SITE_HARITASI): Calendly→Cal.com, Intercom→tawk.to, Mailchimp→Brevo, Typeform→Tally, Zoom→Jitsi Meet; her biri için ücretsiz planda ne olduğu, ilk adım ve bağlantı (nofollow). Ücretsiz planlar araçların kendi sayfalarından doğrulandı (Aralık 2026). 31 metin 6 dile çevrildi (denetim: 0 eksik).
- Instagram ARAÇ kuralı (ARAÇ/ARAC/ARAÇLAR) → rehber bağlantısı DM'i (REHBER'den önce).
- Reels d02-arac (04.01.2027 13:00): kart ekstresi (5 dolar aboneliği) → “5'inin ücretsiz karşılığı var” → 1/5…5/5 takas kartları (ücretli üstü çiziliyor, ücretsiz yeşil kart + rozet) → 5 araç çipi + yorum kutusuna ARAÇ. ElevenLabs Ercüment 40 sn + kapanış, kelime kelime altyazı.

**Değişen dosyalar:** app/views/rehber2.php, app/views/rehber.php, app/views/pages.php, app/locales/{en,ru,de,es,fr,ar}.json, app/ig-kurallar.json, app/ig-plan.json, GELISTIRME_GUNLUGU.md, CLAUDE.md (video: Claude outputs/instagram/plan/d02-arac).

**Test:** Yerel 200 (TR ve FR), site haritasında var; video 9 kare incelendi (taşma düzeltildi).

---

## Aşama 38 – Yapay Zekâ Dersi 1: İyi komutun 5 parçası (Reels) + Search Console Instagram mülkü (26.12.2026)
**İstek:** Cem eğitim serisini ve ilk videonun metnini onayladı; ayrıca Search Console'a Instagram hesabının eklenmesini istedi (gönderdiği örnek reel).

**Yapılanlar:**
- Search Console'a platform mülkü olarak **@alfalen.web** (Instagram) eklendi (Cem izni açtı). Veriler 48 saat içinde görünmeye başlar.
- Reels d01-komut-5-parca (28.12.2026 13:00; aynı gün 20:30'daki karuselden ayrı saat): kötü komut → “herkes bunu yazıyor” damgası → 5 satırlık komut kutusu (rol, görev, bağlam, biçim, sınırlar; üstte 1/5 ilerleme çubuğu) → önce/sonra cevap → komut oluşturucu adresi + yorum kutusuna KOMUT yazılması. Kelime kelime altyazı (söylenen kelime beyaz, sıradakiler soluk). ElevenLabs Ercüment, 48 sn + 3 sn kapanış.
- Açıklama 5 parçayı listeliyor, “yorumlara KOMUT yaz”; KOMUT DM'i komut oluşturucu + 10 komut bağlantılarını gönderiyor (Aşama 37).

**Değişen dosyalar:** app/ig-plan.json, GELISTIRME_GUNLUGU.md (video: Claude outputs/instagram/plan/d01-komut-5-parca).

**Test:** 9 kare incelendi (taşma ve altyazı hatası düzeltildi); “KOMUT”, “komutu gönder”, “link”, “ben de istiyorum”, “rehber” yorumları bu gönderide KOMUT kuralına gidiyor.

---

## Aşama 37 – Rehber: Yapay zekâ komut oluşturucu (26.12.2026)
**İstek:** Cem: rehbere insanların doğru prompt girmesini sağlayan bir bölüm eklensin; eğitim videosu serisinin (Yapay Zekâ Dersi) ilk konusu “iyi komutun 5 parçası” ile bağlansın. “Her şeyi onaylıyorum.”

**Yapılanlar:**
- Yeni rehber `/rehber/komut-olusturucu` (`rehber_komut_olusturucu()` rehber2.php; REHBERLER, SITE_HARITASI): iyi komutun 5 parçası (rol, görev, bağlam, biçim, sınırlar) + etkileşimli araç. Seçimler: işletme türü (8), görev (Instagram metni, Google yorumuna cevap, WhatsApp hazır cevapları, hizmet açıklaması, kampanya duyurusu, e-posta, SSS), ton, uzunluk; işletme adı/şehir ve bilgi alanı. “Komutu kopyala” düğmesi.
- Komut Türkçe sayfada Türkçe; diğer 6 dilde İngilizce komut + “Write the answer in <dil>” satırı (araçlar İngilizce komutu en iyi anlar). Form metinleri çeviri sözlüğüyle 7 dilde (49 metin, 6 dil).
- 10 hazır komut sayfasının başına komut oluşturucu bağlantısı. Instagram KOMUT kuralının DM'i iki bağlantı gönderiyor: komut oluşturucu + 10 hazır komut.

**Değişen dosyalar:** app/views/rehber2.php, app/views/rehber.php, app/views/pages.php, app/locales/{en,ru,de,es,fr,ar}.json, app/ig-kurallar.json, GELISTIRME_GUNLUGU.md.

**Test:** Yerelde /rehber/komut-olusturucu, /en/… 200; rehber listesi ve site haritasında var; Türkçe ve Almanca sayfada yorum cevabı komutu üretildi (Almanca sayfada İngilizce komut + “Write the answer in German”); çeviri denetimi 6 dilde 0 eksik; php -l temiz.

---

## Aşama 36 – Kodla çizilen 3 animasyon Reels'i (otel/pansiyon) (26.12.2026)
**İstek:** Cem bir örnek reel gönderdi (video kredisi harcamadan kodla çizilen animasyon stilleri); Alfalen için böyle videolar istedi. Önerilen üç konunun üçünü de istedi, diş kliniği yerine otel/pansiyon üzerinden gidilmesini söyledi, metinleri onayladı.

**Yapılanlar:**
- Seslendirme: ElevenLabs (ikinci hesap), Ercüment sesi, eleven_v4; kelime zamanlarıyla altyazı.
- Görsel dil: açık krem zemin, turuncu ışık, Fraunces başlık + Poppins (videoya özel ortak.css/ortak.js, Claude outputs dışında: vid/anim). HTML zaman çizelgesi → render.py, 1080x1920 30 fps; sonda 3 sn Alfalen kapanışı.
- r02-misafir-yolu (14.01.2027): “Kaleiçi pansiyon” araması → izometrik harita → 4 duraklı yol (harita, profil, site, rezervasyon); kopunca platform + komisyon (%15–20 örnek oran), düzgün sitede doğrudan rezervasyon. Kelime REZERVASYON.
- r03-100-kisi (19.01.2027): 100 çubuk adam; Google verisi (1→3 sn hemen çıkma ihtimali +%32, 1→5 sn +%90 — “ihtimal artışı” olarak anlatıldı), fiyat/boş oda, 9 alanlı form; kişi sayıları “Örnek canlandırma” etiketli. Kelime SİTEM.
- r04-parcalar (23.01.2027): katman katman ayrılan site (alan adı, sunucu, SSL, yedek, form, Google profili) — her parçanın “kimin elinde” sorusu, sonda 6 soruluk liste. Kelime LİSTE.
- r01-site-icinde açıklamasındaki SİTEM vaadi DM ile uyumlu hâle getirildi (“listeyi gönderelim” → “sitenize bakıp gözümüze çarpanları yazalım”).
- Görseller ve videolar Claude outputs/instagram/plan/<id>; sunucuya /yonetim/instagram'dan zip ile yüklendi.

**Değişen dosyalar:** app/ig-plan.json, GELISTIRME_GUNLUGU.md.

**Test:** Her videodan 8–12 kare incelendi (taşma, çakışma düzeltildi); ses −20 dB ortalama, altyazılar kelime zamanlarıyla eşleşiyor. Açıklamalardaki “yorumlara X yaz” kalıbı Aşama 35 eşleştirmesiyle denendi: “link atar mısın”, “ben de istiyorum” her gönderide kendi kelimesine gidiyor.

---

## Aşama 35 – Instagram yorum kelimeleri: ekli hâller ve gönderiye özel rehber (26.12.2026)
**İstek:** Cem: "rehber" yazan hangi gönderinin altına yazdıysa o konunun rehberini mi alıyor, "rehberi gönder" yazarsa da gider mi? Cevap: hayır — kelime gönderiden bağımsızdı ve yalnız tam hâli tanınıyordu. Cem: "Evet yap, en baştan böyle olmalıydı."

**Yapılanlar (app/lib/instagram.php):**
- Kelimeler Türkçe ekleriyle de tanınır: "rehberi", "ayarları", "fiyatı nedir", "komutları gönder", "googleda". Ek yalnız bilinen hâl/çoğul/iyelik eklerinden olabilir (EKLER düzenli ifadesi); 4 harften kısa kelimelerde ek aranmaz. Böylece "görüntü" GÖRÜN'ü, "sitemiz" SİTEM'i, "harika paylaşım" hiçbir kuralı tetiklemez.
- Gönderiye özel rehber: yorum genel bir istekse (REHBER kelimesi ya da gönder, yolla, at/atar mısın, link, bağlantı, DM, istiyorum, ben de…) gönderinin açıklamasındaki son "yorumlara X yaz" kelimesinin kuralı çalışır. Örn. AYAR gönderisinin altına "rehberi gönder" → 12 site ayarı rehberi. Gönderide kelime yoksa "rehber" eskisi gibi tüm rehberler sayfasını gönderir.
- REHBER kuralına `"genel": true` eklendi. Gönderi açıklamaları tarama sırasında `data/ig-aciklama` önbelleğine yazılır (webhook'ta gerekirse API'den alınır).
- Yönetim panelindeki Kurallar açıklaması güncellendi.

**Değişen dosyalar:** app/lib/instagram.php, app/ig-kurallar.json, app/views/admin.php, GELISTIRME_GUNLUGU.md, CLAUDE.md.

**Test:** 18 örnek yorumla yerelde: "REHBER"/"rehberi gönder"/"ben de istiyorum" (AYAR gönderisi) → AYAR; "link atar mısın" (GÖRÜN gönderisi) → GÖRÜN; "rehber" (kelimesiz gönderi) → REHBER; "ayarları atar mısın" → AYAR; "fiyatı nedir" → FİYAT; "görüntü çok güzel", "sitemiz var zaten", "harika paylaşım" → eşleşme yok. php -l temiz.

---

## Aşama 34 – Yeni rehber: Google aramalarında görünmek için 12 site ayarı + AYAR carousel'i (26.12.2026)
**İstek:** Cem: Search Console'da öğrendiklerimizle rehbere Google aramalarında görünmek için gereken site ayarlarını anlatan bir sayfa eklensin; Instagram'da "yorumlara yaz, gönderelim" diye paylaşılsın.

**Yapılanlar:**
- Yeni rehber `/rehber/google-ayarlari` (`rehber_google_ayarlari()` rehber2.php'de, REHBERLER'e eklendi, SITE_HARITASI'nda, 7 dilli — 33 metin 6 dile çevrildi, denetim aracı 0 eksik). İçerik 6 sitenin Search Console denetiminden çıkarıldı: alan adı mülkü + TXT kaydı, site haritası, site haritasında yalnız açılan sayfalar, robots.txt, noindex, tek adres (301 + canonical), kaldırılan sayfalar (301 / 404 / 410, ana sayfaya toplu yönlendirme soft 404 sayılır), boş sayfa (soft 404), HTTPS ve Önemli Web Verileri, başlık/açıklama, yapılandırılmış veri ("Düzeltmeyi doğrula"), dizine ekleme isteği + hreflang; "raporda normal olanlar" ve "ayda bir 5 dakika" kutuları.
- Instagram kuralı AYAR (AYAR / AYARLAR) → DM ile rehber bağlantısı (utm_campaign=ayar).
- Carousel p33-ayar (5 görsel, 10.01.2027 20:30) ig-plan.json'a eklendi; görseller Claude outputs/instagram/plan/p33-ayar, sunucuya /yonetim/instagram'dan zip ile yüklendi.

**Değişen dosyalar:** app/views/rehber2.php, app/views/rehber.php, app/views/pages.php, app/locales/{en,ru,de,es,fr,ar}.json, app/ig-kurallar.json, app/ig-plan.json, GELISTIRME_GUNLUGU.md.

**Test:** Yerelde /rehber/google-ayarlari ve /en/rehber/google-ayarlari 200, rehber listesinde ve site haritasında 7 dilde var, php -l temiz, çeviri denetimi 6 dilde 0 eksik. Canlı kontrol ve Search Console dizine ekleme isteği yayından sonra.

---

## Aşama 33 – Chrome ile paylaşılacak 4 eski gönderi API takvimine taşındı (25.12.2026)
**İstek:** Cem: "API ile otomatik paylaşım kurmadık mı, Balkar gönderisi neden paylaşılamadı?"

**Sebep:** 23–24 Aralık'ta (API takvimi kurulmadan önce) Balkar, Hedef, "5 hata" ve vitrin gönderileri Chrome üzerinden elle paylaşılacak zamanlanmış görevler olarak ayarlanmıştı; API takvimine (app/ig-plan.json) hiç aktarılmamışlardı. 25.12 20:30'da Chrome'a ulaşılamayınca Balkar paylaşılamadı.

**Yapılanlar:**
- ig-plan.json'a eklendi: c03-balkar (26.12 20:30, carousel 4), c04-hedef (27.12 20:30, carousel 4), c05-5-hata (28.12 20:30, carousel 7), c06-vitrin (30.12 20:30, tek görsel). Açıklamalar Chrome görevlerindekiyle aynı.
- Chrome ile paylaşma görevleri iptal edildi; görseller /yonetim/instagram'dan zip ile yüklenecek.

**Değişen dosyalar:** app/ig-plan.json, GELISTIRME_GUNLUGU.md.

---

## Aşama 32 – Otel ve diş kliniği Reels'leri yeniden: "örnek hesap" ve "aynı soru, iki klinik" (25.12.2026)
**İstek:** Cem: videolardaki "gece saat 1/2" girişleri ve "Temmuzda aile balkonda" gibi cümleler yapmacık; internetten araştırıp tutan formatlarla, mantıklı metinle yapılsın; hep aynı formatı (bıçakla kesme) tekrarlama.

**Yapılanlar:**
- Araştırma: tutan işletme Reels'leri tekrar eden formatlar (önce/sonra, şaşırtıcı rakam, deney/karşılaştırma). Otel platform komisyonu genelde %15–25; Booking.com Türkiye ortalamasını %15 açıklamıştı.
- p05-otel (07.01): "Bu otel her yıl kaç lirayı platforma veriyor?" — 40 oda × 3.000 ₺ × 6 ay × %80 doluluk, yarısı platformdan, %15 pay → 1.296.000 ₺; onda biri siteye dönerse +129.600 ₺. Sayaçlı hesap kartı, "Örnek hesap" etiketi, ElevenLabs sesi + altyazı. Görseller Flow (Nano Banana, ücretsiz).
- p09-dis (15.01): "Aynı soru, iki klinik" — iki telefon ekranı yan yana: Klinik A "Bilgi için bizi arayın" + cevapsız form; Klinik B asistan seçenekleri, muayene gereği, gün sorusu, randevu talebi. Kapanış "Hasta hangisine gitti? 👇". "Örnek canlandırma" etiketi.
- İki gönderinin başlığı ve açıklaması app/ig-plan.json'da yeni videolara göre değişti; videolar ve kapaklar /yonetim/instagram'dan yüklendi.

**Değişen dosyalar:** app/ig-plan.json, CLAUDE.md, GELISTIRME_GUNLUGU.md.

---

## Aşama 31 – Takvimde dosyası olmayan gönderiye "Dosya yükle" kutusu (25.12.2026)
**İstek:** Cem: dosyası henüz yüklenmemiş gönderilerin (ör. restoran Reels'i) yanı boş görünüyor.

**Yapılanlar:** Küçük görsel yerine kesikli çerçeveli "🎬/🖼️ Dosya yükle" kutusu; dokununca yükleme formunda o gönderi seçilir ve dosya seçme penceresi açılır.

**Değişen dosyalar:** app/views/admin.php, GELISTIRME_GUNLUGU.md.

**Test:** Yerelde satır görüntüsü kontrol edildi; `php -l` temiz.

---

## Aşama 30 – Instagram yönetim sayfası: sekmeler, tam boy önizleme, Sil (25.12.2026)
**İstek:** Cem: /yonetim/instagram'da videoları izleyip görselleri tam boy görebilsin, gönderiyi "Sil" ile silebilsin; Kurallar, Son işlemler ve Paylaşım takvimi ayrı sekmelerde olsun.

**Yapılanlar:**
- Sayfa üç sekmeye ayrıldı: Paylaşım takvimi (`#plan`, varsayılan), Kurallar (`#kurallar`), Son işlemler (`#islemler`). Bağlantı durumu ve "Şimdi tara" üstte kaldı.
- Küçük görsele ya da "Görüntüle"ye dokununca tam ekran görüntüleyici açılır: Reels videosu oynatıcıyla, carousel görselleri tam boy; ‹ › ve klavye okları, Esc, "Yeni sekmede aç". Küçük görselde "▶ video" / görsel sayısı rozeti.
- "Sil" düğmesi (onaylı): `IgYayin::sil()` gönderiyi `silindi` durumuna alır (hiç yayınlanmaz, takvim listesinden çıkar) ve sunucudaki `/ig-medya/<id>/` dosyalarını siler. ig-plan.json git'ten geldiği için kayıt dosyadan silinmez; durum data/ig-yayin.json'da kalıcı. Altta "Silinen gönderiler" listesi ve "Takvime geri al".
- "Şimdi yayınla" artık onay soruyor. Dosyası olmayan gönderi "bekliyor" yerine "görsel yok" görünür.
- Paylaşım takvimine görsel+seslendirmeli iki Reels yüklendi: p05-otel (07.01) ve p09-dis (15.01) — Flow video kredisi bitince (18.01.2027'de yenilenir) ücretsiz Nano Banana görselleri + hareket + ElevenLabs sesi + altyazı ile üretildi.

**Değişen dosyalar:** app/views/admin.php, app/lib/igotomat.php, app/router.php, CLAUDE.md, GELISTIRME_GUNLUGU.md.

**Test:** Yerelde (390 px) sekmeler, video/görsel görüntüleyici, Sil (klasör silindi, gönderi "Silinen gönderiler"e geçti) denendi; `php -l` temiz.

---

## Aşama 29 – Seslendirmeli Reels: "Sitenizin içinde ne var?" + yapay zekâ Reels'ine ses (25.12.2026)
**İstek:** Cem "iyi site / kötü site" kesme (ASMR) videosunu seçti; videolara ElevenLabs ile seslendirme eklensin, sessiz video olmasın, altyazılar da olsun.

**Yapılanlar:**
- Yeni Reels `r01-site-icinde` (02.01.2027 20:30): Flow (Omni 1.2 Flash) ile 4 klip (eski kil monitör kesiliyor → toz, örümcek ağı, paslı çarklar; cam telefon kesiliyor → ışık, mesaj balonları, takvim, 5 yıldız), ElevenLabs "Ercüment – Turkish Storyteller" (eleven_v4) seslendirme, kelime zamanlarına göre altyazı, üstte "ESKİ SİTE / ALFALEN SİTESİ" etiketi, kapanış kartı "Sizin siteniz hangisi? 👇 Yorumlara SİTEM yaz". Müzik yok; klip sesleri (kesme ASMR) %50.
- `a01-yazma` Reels'i ElevenLabs seslendirmesiyle yeniden üretildi (40 sn; sahne süreleri sesin kelime zamanlarına göre).
- Video ve kapaklar /yonetim/instagram'dan yüklendi.

**Değişen dosyalar:** app/ig-plan.json, GELISTIRME_GUNLUGU.md (video: Claude outputs/instagram/video/).

---

## Aşama 28 – İlk yapay zekâ Reels’i: “Yapay zekâya asla yazmaman gereken 8 bilgi” (25.12.2026)
**İstek:** Cem örnek bir Reels gönderdi (“5 GitHub reposu” tarzı liste videosu); Alfalen için böyle bir video istedi. Önerilen 3 konudan A’yı (asla yazılmayacak 8 bilgi) onayladı.

**Yapılanlar:**
- 31 sn, 1080×1920 hareketli metin videosu (Claude outputs/instagram/video/yapay-zekaya-yazma.mp4): kanca (kimlik/kart/şifre kartları + “Bunları yapay zekâya yazıyorsan dur ✋”), 8 madde (numara, emoji, başlık, açıklama, “YAZMA” damgası, ilerleme çubuğu), püf noktası ([MÜŞTERİ]/[TELEFON] yer tutucu animasyonu), “Kaydet, ekibine gönder” kapanışı. Müzik yok; yalnızca madde geçişlerinde kısa tık sesleri.
- Takvimde `a01-yazma` (31.12 20:30) tek görselden Reels’e çevrildi; video ve kapak `/yonetim/instagram`’dan sunucuya yüklendi. Diğer 12 yeni gönderinin görselleri de yüklendi (24 + 29 dosya, hata yok).

**Değişen dosyalar:** app/ig-plan.json, GELISTIRME_GUNLUGU.md.

**Test:** Video karelerinden örnekler kontrol edildi; yükleme sonucu “hatalar: []”.

---

## Aşama 27 – Instagram yorum ve DM asistanı hizmeti + yapay zekâ bilgi serisi (25.12.2026)
**İstek:** Cem: (1) Instagram’daki otomatik yorum→DM ve mesaj cevaplama sistemi “Hizmetlerimiz” bölümüne eklensin, ücreti Claude belirlesin. (2) Alfalen paylaşımlarının arasına doğru ve işe yarar yapay zekâ bilgileri de eklensin (insanların etkileşim aldığı “X işe yarar araç” tarzı infografikler gibi, ama doğru içerikle).

**Yapılanlar:**
- Yeni hizmet: **Instagram yorum ve DM asistanı** — `HIZMETLER` (anahtar `ig`, yeni ikon), `/hizmetler`, ana sayfada bant, alt bilgi menüsü, `/fiyatlar` ek hizmetler, `/bilgi` (asistan bilgi kaynağı, IG_SSS dahil).
- Yeni sayfa `/instagram-asistani` (`page_ig`): neler yapar, kimler için, 3 adımda kurulum, fiyat, 6 SSS (FAQPage + Service verisi), “Kendiniz deneyin: @alfalen.web’de bir gönderiye REHBER yazın”. Router + site haritası.
- **Fiyat:** kurulum +7.500 TL + KDV (Meta kurulumu ve anahtar kelime kuralları dahil); WhatsApp asistanıyla birlikte 12.500 TL + KDV. Aylık abonelik yok; Instagram mesajı için Meta ücret almaz, yapay zekâ kullanım ücreti aracısız müşterinin hesabına.
- 51 yeni metin 6 dile çevrildi (`tools/ceviri-denetim.php` → 0 eksik; denetime `page_ig` eklendi).
- Paylaşım takvimine 13 yeni gönderi (toplam 45): 12 yapay zekâ bilgi gönderisi (a01–a12: asla yazılmayacak 8 bilgi, iyi komutun 6 parçası, halüsinasyon kontrolleri, ses klonlama dolandırıcılığı ve aile parolası, 12 terim, ChatGPT/Gemini/Claude eğitim ayarları, 10 dakikada 9 iş, kötü yoruma cevap komutu, görsel yapay zekâ mı kontrolü, fotoğrafla 8 kullanım, doğal metin kuralları, Excel formülü) + s01 Instagram asistanı hizmet tanıtımı. Mevcut gönderilerin arasındaki boş günlere 20:30.
- Gizlilik ayarı adları resmî yardım sayfalarından (OpenAI Data controls, Google Gemini Apps Activity, Claude privacy) doğrulandı; SynthID yalnızca Google (ve ortak) filigranını tanır, gönderide bu sınır açıkça yazıldı.
- Görsel üretimine yeni slayt tipi `izgara` (numaralı kart ızgarası, 10+ kartta sıkı düzen).

**Değişen dosyalar:** app/views/pages.php, app/views/layout.php, app/router.php, app/locales/{en,de,ru,es,fr,ar}.json, tools/ceviri-denetim.php, app/ig-plan.json, CLAUDE.md, GELISTIRME_GUNLUGU.md (görsel kaynakları: Claude outputs/instagram/plan/kaynak).

**Test:** php -l temiz; yerelde /instagram-asistani, /en/instagram-asistani, /hizmetler, /fiyatlar, /, /bilgi 200; çeviri denetimi 0 eksik; 13 gönderinin görselleri tek tek kontrol edildi.

---

## Aşama 26 – 8 yeni rehber, Instagram DM asistanı, paylaşım takvimi ve otomatik yayın (24.12.2026)
**İstek:** Cem: Rehberler gerçekten işe yarar içeriklerden oluşsun; tüm içerikler ve sosyal medya görselleri hazırlansın, paylaşım planı yapılıp zamanlansın, mesajlara otomatik DM ve cevap sistemi kurulsun, en az 2 aylık içerik hazırlansın; video kredisi yetmezse videolar günlük üretilsin. "Her şeyi yönet."

**Yapılanlar:**
- **8 yeni rehber** (`app/views/rehber2.php`, `REHBERLER`'e eklendi, 7 dilli, `SITE_HARITASI`'nda): `google-yorumlari`, `web-sitesi-fiyatlari`, `whatsapp-business`, `alan-adi`, `yasal-metinler` (KVKK, çerez, mesafeli satış, İYS, VERBİS notu), `google-da-cikmiyor`, `yapay-zeka-komutlari`, `direkt-rezervasyon`. 168 yeni metin 6 dile çevrildi. Yardımcılar: `rehber_adimlar()`, `rehber_kutu()`, `rehber_blok()`.
- **Instagram kuralları** (`app/ig-kurallar.json`): YILDIZ, FİYAT, WHATSAPP, DOMAIN, KVKK, GÖRÜN, KOMUT, REZERVASYON, REHBER (her biri ilgili rehberi DM'den gönderir).
- **DM asistanı** (`app/lib/igotomat.php` → `IgDm`): Instagram gelen kutusunu tarar (ziyaretlerde 2 dk'da bir, cron, /api/ig-tara). Tek kelimelik anahtar mesaja rehber; diğer mesajlara Alfalen asistanı (Claude, `Asistan::claude`, Instagram'a özel talimatla) cevap verir. Teklif/site incelemesi/bilinmeyen soru → özetle Cem'e WhatsApp bildirimi. Cem DM'ye elle yazarsa o konuşmada asistan 12 saat susar. Yalnız son 24 saatteki ve sistem açıldıktan sonraki mesajlar. Kapatmak: `IG_DM_ASISTAN=0`.
- **Yorumlara cevap** (`IgDm::yorumCevap`): kurala uymayan ama soru olan yorumlara kısa, herkese açık cevap (fiyat/söz yok, DM'ye davet). Kapatmak: `IG_YORUM_ASISTAN=0`.
- **Paylaşım takvimi ve otomatik yayın** (`IgYayin`, `app/ig-plan.json`): 29.12.2026–24.02.2027 arası 32 gönderi (24 görsel/carousel + 8 Reels; Reels'lerin 7'si video onayı bekliyor, `kapali: true`). Zamanı gelen gönderi Instagram Graph API ile yayınlanır (resim, carousel, reels; reels konteyneri hazır olana kadar sonraki çalışmada beklenir). 20 saatten fazla geciken gönderi otomatik yayınlanmaz, Cem'e sorulur. Görseller git'e girmez: `/yonetim/instagram`'dan zip ya da dosya olarak yüklenir, sunucuda `/ig-medya/<id>/` (gitignore). Yayın için token'da `instagram_business_content_publish` izni gerekir. Kapatmak: `IG_YAYIN=0`.
- Meta kuralı gereği DM asistanı bir konuşmadaki ilk cevabında (ve 7 günlük aradan sonra) “🤖 Alfalen dijital asistanı” diye başlar.
- `ayarlar.env`'ye yeni bir IG_TOKEN yazılırsa (ör. yayın izniyle yeniden üretildiğinde) kayıtlı eski token yerine o kullanılır (`ig-token.json`'da `kaynak` özeti).
- Meta uygulamasına (İletişim, Instagram kullanım durumu) `instagram_business_content_publish` izni eklendi; token'ın bu izinle yeniden üretilmesi gerekiyor.
- `kapali: true` olan Reels, videosu sunucuya yüklendiği an takvime girer (ayrı onay adımı yok; Cem 25.12'de 7 video konusunun hepsini onayladı).
- `/yonetim/instagram`: takvim tablosu (önizleme, durum, açıklama, "Şimdi yayınla", "Atla/Geri al"), medya yükleme formu.
- `app/cron.php`: komut satırında site adresi alfalen.com kabul edilir (DM bağlantıları için), DM ve yayın taraması da çalışır.
- Görsel üretimi bilgisayarda: `Claude outputs/instagram/plan` (gitignore), kaynak `plan.py` + `uret.py` (Claude çalışma alanı).

**Değişen dosyalar:** app/views/rehber.php, app/views/rehber2.php (yeni), app/views/pages.php, app/bootstrap.php, app/lib/instagram.php, app/lib/igotomat.php (yeni), app/ig-kurallar.json, app/ig-plan.json (yeni), app/router.php, app/views/admin.php, app/cron.php, app/locales/{en,ru,de,es,fr,ar}.json, .gitignore, CLAUDE.md, GELISTIRME_GUNLUGU.md

**Test durumu:** Çeviri denetimi 6 dilde 0 eksik; yerelde 8 yeni rehber 200, `/en/rehber/alan-adi` 200, site haritasında 84 rehber adresi; PHP sözdizimi temiz; anahtar kelime eşleşmeleri denendi; yönetim takvimi 32 gönderiyle üretiliyor.

**Search Console (25–26.12):** 4 yeni rehberin durumu — /rehber/google-da-cikmiyor ve /rehber/direkt-rezervasyon dizinde; /rehber/yasal-metinler (25.12) ve /rehber/yapay-zeka-komutlari (26.12) için "Dizine eklenmesini iste" gönderildi (günlük kota yüzünden iki güne yayıldı).

---

## Aşama 25 – Rehberler kalıcı ve 7 dilli; Instagram yorum cevapları sadeleşti (24.12.2026)
**İstek:** Cem: Rehberler sitede kalıcı olsun (Google aramalarından gelsin), çok dilli olsun, Search Console'a her seferinde eklensin. "Gönderildi, istek klasörünü kontrol et" yazısı garip.

**Yapılanlar:**
- `/rehber` ve 4 rehber artık 7 dilli: `tek_dil` kaldırıldı, hreflang + dil seçici var, `/en/rehber/...` vb. açılıyor, `SITE_HARITASI`'na 5 adres eklendi (×7 dil = 35 adres). JSON-LD Article başlığı ve dili sayfanın diline göre.
- 105 yeni metin 6 dile çevrildi (en, ru, de, es, fr, ar); paragraf içindeki `<b>` etiketleri kaldırıldı (çeviri cümle bütünlüğü için). Kontrol listesi puan metinleri çevrilebilir gizli span'lerden okunuyor. Arapça için mantıksal CSS (inset-inline-start, padding-inline-start).
- Alt bilgi "Sayfalar" listesine "Rehberler" bağlantısı (her sayfada iç bağlantı).
- `tools/ceviri-denetim.php` rehber sayfalarını da tarıyor.
- `app/ig-kurallar.json`: "İstek klasörünü de kontrol et" cevabı kaldırıldı; cevaplar "DM'den gönderdim 📩", "Mesajlara bak 📩", "Rehber DM'de 📩" gibi.

**Değişen dosyalar:** app/views/rehber.php, app/router.php, app/views/pages.php, app/views/layout.php, app/locales/{en,ru,de,es,fr,ar}.json, tools/ceviri-denetim.php, app/ig-kurallar.json, CLAUDE.md, GELISTIRME_GUNLUGU.md

**Test durumu:** Çeviri denetimi 6 dilde 0 eksik; yerelde /rehber ve 4 rehber 7 dilde 200; site haritasında 35 rehber adresi; Arapça, Rusça, Almanca 390 px görünüm kontrol edildi.

---

## Aşama 24 – Instagram yorum → DM otomasyonu ve /rehber sayfaları (24.12.2026)
**İstek:** Cem: @alfalen.web'i büyütmek için "yorumlara X yaz, DM'den göndereyim" yöntemi kurulsun; önerilen içeriklerin hepsi uygulansın.

**Yapılanlar:**
- `app/lib/instagram.php` (yeni): Instagram API (Instagram ile giriş) ile son 25 gönderinin yorumlarını tarar; kurala uyan yeni yoruma özel yanıt (DM, yorum başına bir kez, 7 gün içinde) gönderir, yorumun altına kısa cevap yazar, kaydı `data/ig-kayit.json`'a yazar. Yorum sayısı değişmeyen gönderiye istek atılmaz. Türkçe harf farkı önemsiz (sitem = SİTEM = Sıtem). Token 30 günde bir kendiliğinden yenilenir (`data/ig-token.json`); okunamazsa Cem'e günde en çok bir WhatsApp uyarısı.
- Tetikleme: sayfa ziyaretlerinde arka planda en çok 2 dakikada bir (`Instagram::tick`), `app/cron.php`, `GET /api/ig-tara?k=IG_TARAMA_ANAHTARI`. Meta webhook'u da hazır (`GET/POST /api/instagram`, imza IG_APP_SECRET ile); Meta yorum webhook'u için Advanced Access istediğinden şimdilik tarama kullanılıyor.
- Kurallar `app/ig-kurallar.json` (git'te): GOOGLE, ASİSTAN, LİSTE, SİTEM (Cem'e WhatsApp bildirimi), GÜNCELLE.
- `/yonetim/instagram`: bağlantı durumu, kurallar, son işlemler, "Şimdi tara".
- `/rehber` + 4 rehber (`app/views/rehber.php`): google, asistan, kontrol-listesi (25 madde, puanlı, işaretler tarayıcıda), whatsapp-ile-guncelle. **Yalnız Türkçe** (Instagram kitlesi): `layout(['tek_dil' => true])` hreflang ve dil seçici yazmaz; `/en/rehber/...` 404; site haritasına yalnız Türkçe adresle girer.
- Ayarlar (ayarlar.env): IG_TOKEN, IG_USER_ID, IG_TARAMA_ANAHTARI, isteğe bağlı IG_API_VERSION, IG_VERIFY_TOKEN, IG_APP_SECRET.

**Değişen dosyalar:** app/lib/instagram.php, app/ig-kurallar.json, app/views/rehber.php, app/router.php, app/bootstrap.php, app/cron.php, app/views/admin.php, app/views/layout.php, .gitignore, CLAUDE.md, GELISTIRME_GUNLUGU.md

**Test durumu:** Yerelde 5 rehber sayfası 200, bilinmeyen rehber ve /en/rehber 404, site haritasında 5 Türkçe adres, rehberlerde hreflang yok; masaüstü ve 390 px görünüm kontrol edildi. Anahtar kelime eşleşmesi 11 örnekle denendi. Canlı kurulum (24.12): Meta "İletişim" uygulamasına Instagram kullanım durumu eklendi (Instagram ile giriş, uygulama adı İletişim-IG; izinler instagram_business_basic / manage_comments / manage_messages), alfalen.web test kullanıcısı olarak eklendi (Cem kabul etti), token Cem'in izniyle üretildi ve sunucudaki ayarlar.env'e yazıldı (IG_TOKEN, IG_USER_ID, IG_KULLANICI_ADI, IG_TARAMA_ANAHTARI). Hostinger'a */2 dakikalık cron eklendi (app/cron.php; eski */15 olan da duruyor, kilit sayesinde çakışmaz). Canlı deneme: cemyurtlak hesabından Yükseliş gönderisine "GOOGLE" yorumu → /api/ig-tara {"yorum":1,"yanit":1}; DM cemyurtlak'a geldi, yorumun altına cevap yazıldı; deneme yorumu silindi.

---

## Aşama 23 – WhatsApp ve Instagram düğmeleri yan yana, yalnız simge (23.12.2026)
**İstek:** Cem: Sol alttaki iki düğme yan yana ve yalnız logo olsun (yazısız).

**Yapılanlar:** `.sosyal-fab` yatay sıra; düğmeler 56 px yuvarlak, yalnız simge (28 px). Metin yalnız ekran okuyucular için gizli duruyor (aria-label da var).

**Değişen dosyalar:** css/site.css, GELISTIRME_GUNLUGU.md

**Test durumu:** Masaüstü ve 390 px ekran görüntüsü kontrol edildi.

---

## Aşama 22 – Sol altta WhatsApp ve Instagram düğmeleri (23.12.2026)
**İstek:** Cem: Sitenin sol alt tarafında "Bizimle iletişime geçin" düğmesine benzer bir WhatsApp düğmesi olsun; yanına basınca Instagram'a giden bir Instagram düğmesi de eklensin.

**Yapılanlar:**
- `layout.php`: her sayfada (noChat olmayan) sol altta `.sosyal-fab`: yeşil "WhatsApp’tan yazın" (Cem'in numarası, hazır mesajlı `wa()` bağlantısı) ve altında Instagram renkli "Instagram" düğmesi. Instagram düğmesi yalnız `settings.json` → `social.instagram` doluysa görünür (adres yazılınca kendiliğinden çıkar). Sohbet kapalıyken sağ alta gelen eski `wa-fab` kaldırıldı (WhatsApp artık hep solda).
- `helpers.php`: `IG_ICON`. `site.css`: düğme stilleri; telefonda (≤640 px) yalnız simge, menü ya da sohbet açıkken gizli.
- 6 dilde "Instagram’da takip edin" (aria-label) çevirisi.

**Değişen dosyalar:** app/views/layout.php, app/views/helpers.php, css/site.css, app/locales/{en,ru,de,es,fr,ar}.json, GELISTIRME_GUNLUGU.md, CLAUDE.md

**Test durumu:** Çeviri denetimi 0 eksik; yerelde geçici Instagram adresiyle masaüstü, 390 px ve Arapça ekran görüntüsü kontrol edildi. Instagram hesabı: https://www.instagram.com/alfalen.web/ (`settings.json` → `social.instagram`).

---

## Aşama 21 – Referanslara Yükseliş Koleji Antalya (23.12.2026)
**İstek:** Cem: alfalen.com/referanslar'a Yükseliş Koleji'nin web sitesini de diğerleri gibi ekleyelim, en başta olsun.

**Yapılanlar:**
- `REFERANSLAR` listesinin başına Yükseliş Koleji Antalya (Özel okul · Antalya, yukselisokullariantalya.com.tr): WordPress'ten kendi altyapıya taşınan okul sitesi; okulun bilgileriyle cevap veren yapay zekâ asistanı, bursluluk/ön kayıt/kış akademisi başvuru formları, akademik takvim, haber ve etkinlik sayfaları, yönetim paneli. Ana sayfadaki referans vitrini ve asistanın bilgi kaynağı (`bilgi_body`, llms.txt) da aynı listeden güncellenir.
- `images/ref-yukselis.webp` (1200×549): canlı ana sayfanın ekran görüntüsü (açılır pencere, duyuru şeridi ve yüzen düğmeler gizli).
- 6 dilde çeviri (en/ru/de/es/fr/ar); `tools/ceviri-denetim.php` AYNI listesine okul adı ve alan adı.

**Değişen dosyalar:** app/views/pages.php, app/locales/{en,ru,de,es,fr,ar}.json, tools/ceviri-denetim.php, images/ref-yukselis.webp, CLAUDE.md, GELISTIRME_GUNLUGU.md

**Test durumu:** Çeviri denetimi 6 dilde 0 eksik; /referanslar, /en/referanslar, /ar/referanslar, / 200; masaüstü, 390 px ve Arapça ekran görüntüleri kontrol edildi.

---

## Aşama 20 – Lavanta Koy kampanya şeridi telefonda okunuyor (14.12.2026)
**İstek:** Cem: Lavanta Koy Otel örneğinde telefonda "Erken rezervasyon" şeridinin yazısı kesiliyor.

**Yapılanlar:**
- Şerit telefonda (640 px altı) yuvarlak hap yerine köşeleri yumuşak bir kutu oluyor; açıklama ayrı satıra iniyor, altındaki başlıkla arasına boşluk girdi. Masaüstünde görünüm aynı, yalnız alt boşluk eklendi.

**Değişen dosyalar:** css/demo/lavanta-koy-otel.css, GELISTIRME_GUNLUGU.md

**Test durumu:** 390 px ve 1280 px genişlikte şerit tam okunuyor, başlığa değmiyor. Yalnız bir örnek sitenin görünümü değişti; metin ve çeviri değişmedi.

## Aşama 19 – Tecrübe yılı kendiliğinden güncellenir (14.12.2026)
**İstek:** Cem: sitede birkaç yerde "21 yıllık yazılım geliştirme" yazıyor; her yıl elle güncellemek istemiyor.

**Yapılanlar:**
- `tecrube_yili()` (app/views/helpers.php): 2005'ten bu yana geçen yıl; 2026'da 21, 2027'de 22 olur.
- Metinlerde sayı yerine `{YIL}` yazılıyor; sayfa çıktısı (7 dil) ve /bilgi, llms.txt, site asistanının bilgisi aynı sayıyı kullanır. Hakkımızda sayfası, ana sayfa ve Hakkımızda açıklamaları, kurucu bölümü kapsandı.

**Değişen dosyalar:** app/views/helpers.php, app/router.php, app/views/pages.php, app/locales/*.json, GELISTIRME_GUNLUGU.md

**Test durumu:** Türkçe, İngilizce, Arapça Hakkımızda sayfasında ve /bilgi, llms.txt'te 21 görünüyor, `{YIL}` hiçbir yerde kalmıyor; çeviri denetimi 7 dilde 0 eksik.

## Aşama 18 – Fiyat kartlarındaki boşluk ve eşit örnek sayısı (14.12.2026)
**İstek:** Cem: fiyat kartlarında açıklamayla madde listesi arasında boşluk kalmış; dinamik pakette örnek sayısı tanıtım ve kurumsaldan farklı, neden?

**Yapılanlar:**
- Boşluk: madde listesi artık açıklamanın hemen altında; kartlar arasındaki boy farkı "Örnek tasarımlar" bölümünün üstünde kapanıyor.
- Hastane ve okul örnekleri yalnız dinamik pakette vardı; dört yeni site eklendi, her pakette 13 sektör oldu: Defne Tıp Merkezi (tanıtım), Akasya Hastanesi (kurumsal; bölümler, hasta rehberi, anlaşmalı kurumlar, randevu formu), Papatya Anaokulu (tanıtım), Yelken Koleji (kurumsal; kademeler, kampüs, kulüpler, kayıt formu). Sağlık örneklerinde fiyat, "en iyi" ve başarı iddiası yok; acil durumlar için 112 notu var.
- Görseller Gemini'de üretildi (insan yok).

**Değişen dosyalar:** css/site.css, app/views/demolar.php, app/views/pages.php, app/demolar/(defne-tip-merkezi, akasya-hastanesi, papatya-anaokulu, yelken-koleji).php, css/demo/(aynı adlar).css, images/demo/(tip-k1, tip-k2, tip-1..3, okul-k5, okul-k6, okul-5..7, kart-*).webp, GELISTIRME_GUNLUGU.md

**Test durumu:** Fiyatlar sayfasında üç kartta 13'er örnek ve hizalı listeler; dört site masaüstü ve telefonda; /web-sitesi/okul ve /web-sitesi/hastane sayfalarında üçer örnek; çeviri denetimi 7 dilde 0 eksik.

## Aşama 17 – Sektör sayfaları (SEO) ve Kamelya adı (14.12.2026)
**İstek:** Cem: bu tarz web tasarımına ihtiyacı olanları siteye yönlendirecek SEO ayarları; ayrıca "Lal güzellik merkezinde Lal ismini değiştir, başka bir isim kullan".

**Yapılanlar:**
- 13 sektör sayfası, 7 dilde: /web-sitesi/otel, restoran, dis-klinigi, oto-galeri, hastane, okul, guzellik-merkezi, emlak, dans-okulu, spor-salonu, pilates, hukuk-burosu, mali-musavir. Her sayfada sektöre özel başlık ve açıklama, "sitenizde neler olur" maddeleri, o sektörün üç örnek sitesi, sık sorulanlar, bütün sektörlere bağlantılar.
- Yapılandırılmış veri: Service (fiyat aralığı 10.000–30.000 TRY, KDV hariç notu), FAQPage, BreadcrumbList. Sayfalar site haritasında (hreflang ile) ve /ornek-siteler sayfasının altında "Sektöre göre web sitesi" bağlantılarıyla.
- Lal Güzellik Merkezi → Kamelya Güzellik Merkezi (adres /ornek/kamelya-guzellik; eski /ornek/lal-guzellik adresleri 301 ile yeni adrese gider). Logo, asistan, panel adı, görseller ve asistan bilgisi güncellendi.

**Değişen dosyalar:** app/views/sektor.php (yeni), app/bootstrap.php, app/router.php, app/views/pages.php, app/views/ornekler.php, app/views/demolar.php, app/lib/ornek.php, css/site.css, app/demolar/kamelya-guzellik.php (eski lal-guzellik.php), css/demo/kamelya-guzellik.css, images/demo/(kamelya-kahraman, kart-kamelya-guzellik).webp, app/locales/*.json, GELISTIRME_GUNLUGU.md

**Test durumu:** 13 sayfa 7 dilde açılıyor, yanlış sektör 404; İngilizce/Arapça sayfada çevrilmemiş metin yok; site haritasında 91 sektör adresi; eski Lal adresi 301; çeviri denetimi 7 dilde 0 eksik.

## Aşama 16 – Pilates, hukuk bürosu ve mali müşavirlik örnekleri (14.12.2026)
**İstek:** Aşama 13'teki sektör listesinin kalanı: pilates merkezi, hukuk, muhasebe.

**Yapılanlar:**
- Pilates ("stüdyo" kelimesi kullanılmadı): Denge Pilates (tanıtım), Nefes Pilates Merkezi (kurumsal; dersler, program, ücretler), Çekirdek Pilates (dinamik; reformer rezervasyonu, ders hakkı, panel, asistan sağlık durumlarında doktor onayı önerir, tedavi/kilo sözü vermez).
- Hukuk (avukatlık meslek kuralları gereği fiyat, referans, başarı iddiası ve övücü ifade yok; ücret için asgari ücret tarifesi ve yazılı sözleşme notu): Terazi Hukuk Bürosu (tanıtım), Kale Hukuk & Danışmanlık (kurumsal; ekip yalnız unvanlarla, makaleler "hukuki görüş değildir" notuyla), Mizan Hukuk Bürosu (dinamik; online görüşme randevusu, panelden duyurular; asistan hukuki görüş, sonuç, tutar ya da süre hesabı vermez, randevuya yönlendirir, dosya ayrıntısı ve kimlik numarası istemez).
- Mali müşavirlik (fiyat ve referans yok): Bilanço Muhasebe (tanıtım; vergi takvimi), Defter Mali Müşavirlik (kurumsal; yeni iş kuracaklara rehber, vergi takvimi), Hesap Mali Müşavirlik (dinamik; online randevu, beyanname duyuruları; asistan kişiye özel vergi hesabı yapmaz). Vergi takvimi: muhtasar izleyen ayın 26'sı, KDV 28'i, yıllık gelir mart, kurumlar nisan; tatile denk gelme notu.
- Asistan: randevu tabanlı yeni siteler için ortak görev metni ve duyurular asistana aktarılıyor.

**Değişen dosyalar:** app/demolar/(denge-pilates, nefes-pilates-merkezi, cekirdek-pilates, terazi-hukuk, kale-hukuk, mizan-hukuk, bilanco-muhasebe, defter-mali-musavirlik, hesap-mali-musavirlik).php, css/demo/(aynı adlar).css, app/views/demolar.php, app/views/pages.php, app/lib/ornek.php, app/locales/*.json, images/demo/(pilates-*, hukuk-*, muhasebe-*, kart-*).webp

**Test durumu:** Bilgisayarda dokuz site masaüstü ve telefon; randevu, ders programı, panel; asistan istemleri; çeviri denetimi 7 dilde 0 eksik.

## Aşama 15 – Spor salonu örnekleri (14.12.2026)
**İstek:** Aşama 13'teki sektör listesinin üçüncüsü: spor salonu.

**Yapılanlar:**
- Tanıtım: Demir Spor Salonu (tek sayfa; salon, sekmeli üyelik ücretleri, ücretsiz deneme). Kurumsal: Form Atölyesi Spor Kulübü (programlar, grup dersi saatleri, üyelik, tesis ve galeri, deneme günü formu). Dinamik: Kuvvet Spor Kulübü (grup dersi rezervasyonu, kişisel antrenman seans takibi, panelden kontenjan/iptal, asistan sakatlık ve takviye sorularında tavsiye vermez, hekime/diyetisyene yönlendirir).
- Düzeltme: seans/ders hakkı kutusunun biçimi yalnız güzellik sitesinin CSS'indeydi; ortak CSS'e taşındı (Adım Dans'taki kutu da artık biçimli). Ders hakkı ekranında hitap boşsa "Hanım" eklenmesi düzeltildi; not metni sektörden bağımsız oldu.
- "Spor salonu" etiketi 7 dilde. Görseller Gemini'de üretildi (insan yok).

**Değişen dosyalar:** app/demolar/(demir-spor, form-atolyesi-spor, kuvvet-spor).php, css/demo/(aynı adlar).css, css/demo/(ortak, adim-dans).css, js/demo.js, app/views/demolar.php, app/views/pages.php, app/locales/*.json, images/demo/(spor-k1..3, spor-1, spor-2, kart-*).webp, GELISTIRME_GUNLUGU.md

**Test durumu:** Bilgisayarda üç site masaüstü ve telefon; ders rezervasyonu, panel, seans ekranı, asistan istemi; çeviri denetimi 7 dilde 0 eksik.

## Aşama 14 – Dans okulu örnekleri (14.12.2026)
**İstek:** Aşama 13'teki sektör listesinin ikincisi: dans okulu.

**Yapılanlar:**
- Tanıtım: Ritim Dans Okulu (tek sayfa; dersler, sekmeli ücretler, iletişim). Kurumsal: Sahne Dans Akademisi (branşlar, haftalık ders programı, ücretler, hakkımızda, deneme dersi formlu iletişim). Dinamik: Adım Dans Okulu (haftalık programdan kontenjanlı online rezervasyon, telefon numarasıyla kalan ders hakkı, panelden kontenjan/iptal, asistan seviyeye ve yaşa göre ders önerir).
- Ders programı bileşeni telefonda ve tablette günler yana kayan sütunlar olarak görünür (alt alta uzun liste yerine).
- "Dans okulu" etiketi 7 dilde; asistan bilgisi güncellendi. Görseller Gemini'de üretildi (insan yok).

**Değişen dosyalar:** app/demolar/(ritim-dans, sahne-dans-akademisi, adim-dans).php, css/demo/(aynı adlar).css, css/demo/ortak.css, app/views/demolar.php, app/views/pages.php, app/lib/ornek.php, app/locales/*.json, images/demo/(dans-k1..3, dans-1..3, kart-*).webp, GELISTIRME_GUNLUGU.md

**Test durumu:** Bilgisayarda üç site masaüstü ve telefon; rezervasyon ve iptal, panelden kontenjan/iptal → program, ders hakkı ekranı; çeviri denetimi 7 dilde 0 eksik.

## Aşama 13 – Emlak ofisi örnekleri (14.12.2026)
**İstek:** Cem: emlak ofisi, dans okulu, spor salonu, pilates merkezi, hukuk ve muhasebe örneklerini kuralım; bu sektörlerden web sitesi arayanları siteye getirecek SEO ayarlarını da yapalım. Her sektör bitince yayına alınacak; bu aşama emlak.

**Yapılanlar:**
- Tanıtım: Kıyı Emlak (tek sayfa; öne çıkan ilanlar, hizmetler, iletişim). Kurumsal: Mavi Kapı Gayrimenkul (ilanlar, "evinizi satın/kiraya verin" değerleme formu, hizmetler, hakkımızda, iletişim). Dinamik: Teras Gayrimenkul (satılık/kiralık ilanlar tür, oda, bölge ve sıralama filtresiyle; ilan ayrıntı penceresi; sahibinden.com mağaza eşitlemesi ve fiyat/satıldı paneli; asistan ilan önerir, gezme ve değerleme talebi alır, yabancı müşteriye kendi dilinde cevap verir).
- Ortak ilan verisi `app/demolar/_evler.php` (8 örnek ilan); yeni bölüm türü `evler`, yardımcılar `d_evler`, `d_ev_fiyat`, `d_ev_kartlari`.
- Dans, spor ve pilates için hazırlık: haftalık ders programı ve kontenjanlı rezervasyon bileşeni (`dersler` bölümü, `d_program`, panelde kontenjan/iptal) ve asistan için ders programı bilgisi; seans takibi metni sektöre göre değiştirilebilir hale geldi (henüz bu bileşeni kullanan site yayında değil).
- /ornek-siteler açıklaması sektör saymayan genel bir cümleye çevrildi (yeni sektörlerde yeniden çeviri gerekmesin); "Emlak ofisi" etiketi 7 dilde.
- Görseller Gemini'de üretildi (insan yok).

**Değişen dosyalar:** app/demolar/(_evler, kiyi-emlak, mavi-kapi-gayrimenkul, teras-gayrimenkul).php, css/demo/(aynı adlar).css, css/demo/ortak.css, app/views/demolar.php, app/views/ornekler.php, app/views/pages.php, app/lib/ornek.php, js/demo.js, app/locales/*.json, images/demo/(emlak-k1..3, ev-1..6, kart-*).webp, GELISTIRME_GUNLUGU.md

**Test durumu:** Bilgisayarda üç site masaüstü ve telefon; ilan filtreleri, panelden fiyat/satıldı → ilanlar ve asistan bilgisi; asistan istem testi; çeviri denetimi 7 dilde 0 eksik.

## Aşama 12 – Güzellik merkezi örnekleri (14.12.2026)
**İstek:** Cem: örnek sitelere güzellik merkezi ekle (epilasyon vb. her şey dahil).

**Yapılanlar:**
- Tanıtım: Nar Çiçeği Güzellik Salonu (tek sayfa; hizmetler, sekmeli fiyat listesi, iletişim). Kurumsal: Selvi Güzellik Merkezi (ana sayfa, hizmetler, fiyatlar, hakkımızda, galeri, randevu formlu iletişim). Dinamik: Lal Güzellik Merkezi (online randevu, telefon numarasıyla seans paketi takibi, ay sonuna geri sayan kampanya kutusu, panelden kampanya ekleme, yapay zekâ asistanı).
- Lazer epilasyon ve tıbbi işlemler örneklere konmadı: güzellik salonlarında lazer epilasyon mevzuat açısından yasak/tartışmalı. Asistan bu sorularda hekime yönlendirir, cilt hastalığı ya da ilaç tavsiyesi vermez.
- Görseller Gemini'de üretildi (insan yüzü yok). Fiyatlar sayfasında her pakete "Güzellik merkezi" bağlantısı, /ornek-siteler metinleri (7 dil) ve asistan bilgisi güncellendi.

**Değişen dosyalar:** app/demolar/(nar-cicegi-guzellik, selvi-guzellik, lal-guzellik).php, css/demo/(aynı adlar).css, app/views/demolar.php, app/views/ornekler.php, app/views/pages.php, app/lib/ornek.php, js/demo.js, app/locales/*.json, images/demo/(nar|selvi|lal)-kahraman, guzel-1..6, kart-*.webp, GELISTIRME_GUNLUGU.md

**Test durumu:** Bilgisayarda üç site masaüstü ve telefon; panelden kampanya ekleme → ana sayfa kampanyası ve asistan bilgisi; seans takibi; randevu ekranında "Hizmet" adımı; çeviri denetimi 7 dilde 0 eksik.

## Aşama 11 – Ana sayfa açılış videosu (13.12.2026)
**İstek:** Cem: ana sayfanın açılışı için mükemmel ve etkileyici bir video hazırla.

**Yapılanlar:**
- Açılıştaki çizim sahne yerine gerçek işlerimizi gösteren iki video: tarayıcı çerçevesinde beş örnek sitemiz (Lavanta Koy, Atlas Otomotiv, Fesleğen, Ladin Hastanesi, Pruva Koleji) yumuşak kaydırma ve sayfa geçişiyle akar; adres çubuğu o an görünen sitenin gerçek adresini gösterir. Telefon çerçevesinde Atlas Otomotiv'in yapay zekâ asistanı test sürüşü talebi alır; talep oluştuğu anda "Yeni test sürüşü talebi" bildirimi düşer.
- Videolar sitelerin kendisinden kaydedildi (Chrome ekran kaydı, 30 kare/sn, H.264): `videos/sahne-tarayici.mp4` (1280×800, ~1,5 MB), `videos/sahne-tarayici-960.mp4` (telefonlar için, ~1,1 MB), `videos/sahne-telefon.mp4` (540×1168, ~0,4 MB); kapak kareleri `images/sahne-*.webp`.
- Sayfa önce açılır, videolar sonra yüklenir; ekranda değilken durur. Hareket azaltma ya da veri tasarrufu açıksa video hiç inmez, sabit kare görünür. Tarayıcı adresleri `demo_sahne()` içindeki `data-sinir` zaman listesinden gelir; telefon bildirimi 15,1 sn'de görünür.
- .htaccess: mp4 türü ve 30 günlük önbellek.

**Değişen dosyalar:** app/views/pages.php, css/site.css, js/site.js, app/locales/*.json, .htaccess, videos/*, images/sahne-*.webp, GELISTIRME_GUNLUGU.md

**Test durumu:** Bilgisayarda masaüstü (1440), tablet (1100) ve telefon (390) görünümleri; adres çubuğu senkronu ve bildirim zamanı; çeviri denetimi 7 dilde 0 eksik.

## Aşama 10 – Net görseller, site içi asistan, otomotiv/hastane/okul örnekleri, SEO hizmeti, Örnek siteler menüsü (13.12.2026)
**İstek:** Cem: örnek sitelerdeki bulanık fotoğrafları ve gereksiz boşlukları düzelt, metinleri müşteri gözüyle kontrol et ("Makarnamız her sabah burada açılıyor" gibi anlamsız cümleler olmasın). Dinamik web sitesinde site içi yapay zekâ asistanı olsun (sağ altta simge) ve Fiyatlar'da "Site içi yapay zekâ asistanı hediye" satırı eklensin. Örneklere otomotiv (Balkar benzeri) üç paket yapısında eklensin; Fiyatlar'da dinamik paketin Otomotiv bağlantısının üstüne gelince sahibinden.com mağazasıyla otomatik senkronizasyon yapan Chrome eklentisinin dahil olduğu yazsın.

**Yapılanlar:**
- Örnek sitelerdeki küçük fotoğraflar (eskiden tek görselin dörde bölünmesiyle üretiliyordu, bulanıktı) tek tek, tam boyutta yeniden üretildi.
- Galeri ızgarası 3, 4 ve 6 görselde boşluk bırakmayacak şekilde yeniden düzenlendi; görselsiz sayfa başlıklarının altındaki ve aynı zeminli ardışık bölümler arasındaki fazla boşluk kaldırıldı. Mobil menü paneli artık saydam değil; mobilde kapak yazıları koyu geçişle okunaklı.
- Metin düzeltmeleri: Fesleğen ("Makarnamızı her sabah kendimiz yapıyoruz", "Menüden üç klasik"), Çınaraltı ("Kıymayı zırhla çekiyor, şişe elle sarıyoruz").
- Site içi yapay zekâ asistanı: Lavanta Koy, Lumen ve Atlas Otomotiv'de sağ altta. Sitenin kendi sayfalarını ve paneldeki güncel bilgileri (oda fiyatları, çalışma saatleri, ilanlar) bilir; ad ve telefon alınca talep kartı gösterir. Örnek asistan Pupa ile aynı aylık tavanı ve sınırları kullanır.
- Fiyatlar: dinamik pakete "Site içi yapay zekâ asistanı hediye" satırı; SSS, ek hizmet notu ve açıklamalar "tanıtım ve kurumsal pakete +5.000 TL + KDV, dinamik pakette hediye" olarak tutarlı hâle getirildi (7 dil).
- Otomotiv örnekleri: Liman Otomotiv (tanıtım, tek sayfa), Toros Otomotiv (kurumsal; araçlar, aracınızı satın formu, hizmetler), Atlas Otomotiv (dinamik; marka/kasa/yakıt/vites/fiyat filtreli ilanlar, araç ayrıntı penceresi, aracınızı satın, yönetim paneli ve sahibinden.com senkron kutusu, asistan).
- Hastane örneği (dinamik): Ladin Hastanesi. Asistan hastanın şikâyetine göre poliklinik önerir, randevu talebi alır; teşhis koymaz, ilaç önermez, acil belirtilerde 112’ye ve acil servise yönlendirir. Online randevu (poliklinik/gün/saat), bölümler, hasta rehberi, duyurular, panel.
- Okul örneği (dinamik): Pruva Koleji (yapı olarak Yükseliş'in sitesinden esinlenildi, isim ve içerik kurgusal). Asistan velilerin kademe, ders saati, servis, yemek, kulüp, bursluluk sınavı ve ön kayıt sorularını okulun bilgileriyle yanıtlar; panelden eklenen duyuruyu da bilir. Ön kayıt formu, kulüpler, duyurular.
- SEO kurulumu hizmeti: Hizmetler'e (yapılan işler madde madde), Fiyatlar ek hizmetlere 2.000 TL + KDV, SSS'ye ve iletişim formu konularına eklendi; sıralama garantisi verilmediği açıkça yazıyor.
- Üst menüye "Örnek siteler" sekmesi; Referanslar'daki örnek site kutusu kaldırıldı; Hizmetler (web sitesi), ana sayfa fiyat bölümü ve Fiyatlar'dan örnek sitelere bağlantı. Menü 1240 px altında hamburger menüye geçiyor (7 dilde taşma olmasın diye); Arapçada dil düğmesi doğru tarafta.
- Fiyatlar sayfasında dinamik paketin Otomotiv bağlantısında sahibinden.com Chrome eklentisi açıklaması (fareyle üstüne gelince/klavye odağında). `/ornek-siteler` 4 sütun; asistan bilgi kaynağı güncellendi.

**Değişen dosyalar:** app/views/layout.php, js/site.js, app/demolar/(ladin-hastanesi, pruva-koleji), css/demo/(ladin-hastanesi|pruva-koleji).css, app/views/demolar.php, app/views/pages.php, app/views/ornekler.php, app/lib/ornek.php, app/router.php, app/demolar/(fesleğen, çınaraltı, lavanta, lumen, liman-otomotiv, toros-otomotiv, atlas-otomotiv, _araclar.php), css/demo/ortak.css, css/demo/(liman|toros|atlas)-otomotiv.css, css/site.css, js/demo.js, images/demo/*, app/locales/*.json, .gitignore, CLAUDE.md, GELISTIRME_GUNLUGU.md

**Test durumu:** Bilgisayarda: üç otomotiv sitesi masaüstü ve mobil; ilan filtresi, ayrıntı penceresi, hastane randevusu ve okul duyuru paneli, panelde fiyat/satıldı değişikliğinin listeye ve asistana yansıması; asistan sahte API ile (Lavanta, Lumen, Atlas); Fiyatlar ipucu; çeviri denetimi 7 dilde 0 eksik.

## Aşama 9 – Örnek sitelerde iletişim bölümü: yazılar solda, harita sağda (13.12.2026)
**İstek:** Cem: "Yer sorun", "Masa ayırtın" gibi iletişim bölümlerinde harita aşağı kaymış görünüyor; yazılar solda, harita sağda, dikeyde ortalı olsun.

**Yapılanlar:** Formsuz iletişim bölümlerinde başlık ve açıklama sol sütuna alındı; sol sütun ve harita yan yana, dikeyde ortalı. Harita yüksekliği sabitlendi (masaüstü 320–440 px, mobil 300 px). Mobilde tek sütun: yazılar üstte, harita altta. Formlu iletişim sayfaları (kurumsal/dinamik) değişmedi.

**Değişen dosyalar:** app/views/layout.php, js/site.js, app/demolar/(ladin-hastanesi, pruva-koleji), css/demo/(ladin-hastanesi|pruva-koleji).css, app/views/demolar.php, css/demo/ortak.css, GELISTIRME_GUNLUGU.md

**Test durumu:** Sardunya ve Çınaraltı masaüstünde, Nane mobilde (390 px) kontrol edildi.

## Aşama 8 – Her paket için örnek siteler: otel, restoran, diş hekimi (13.12.2026)
**İstek:** Cem: Fiyatlar sayfasında 10 bin, 20 bin ve 30 bin TL paketlerinin altında otel, restoran ve diş hekimi için örnekler olsun; tıklanınca yeni sekmede açılsın. Amatör demo değil, önceki müşteri siteleri kadar profesyonel olsun; "uydurma" gibi garip yazılar olmasın.

**Yapılanlar:**
- 8 yeni örnek site (restoran dinamik örneği mevcut Pupa):
  - Tanıtım sayfası (tek sayfa): Sardunya Pansiyon (Kaleiçi), Çınaraltı Ocakbaşı (Muratpaşa), Nane Diş Muayenehanesi (Konyaaltı).
  - Kurumsal web sitesi (5–6 sayfa, formlu): Kordon Butik Otel (Konyaaltı), Fesleğen Bistro (Lara; menü, özel günler formu), Mavi Lale Ağız ve Diş Sağlığı Polikliniği (tedaviler, hasta rehberi, randevu talebi).
  - Dinamik web sitesi: Lavanta Koy Otel (Kemer; tarih seçip müsaitlik ve toplam fiyat, kampanya, yönetim paneli), Lumen Diş Kliniği (Lara; online randevu: işlem–gün–saat, duyurular, yönetim paneli).
- Her sitenin kendi renkleri, yazı tipleri (yerel woff2) ve imza ayrıntıları var; ortak iskelet: menü, mobil menü, kaydırınca beliren bölümler, galeri büyütme, formlar, Google harita.
- Fotoğraflar Cem’in Gemini hesabıyla üretildi (her site için bir kapak + dört fotoğraf).
- Dinamik örneklerde panelde yapılan değişiklik (fiyat, satışta, kampanya; çalışma saati, kapalı gün, duyuru) siteye anında yansır; örnekte yalnız ziyaretçinin tarayıcısında saklanır.
- Fiyatlar sayfası (ve ana sayfadaki fiyat bölümü): her paketin altında "Örnek tasarımlar: Otel · Restoran · Diş hekimi" bağlantıları, yeni sekmede.
- `/ornek-siteler` yeniden düzenlendi: paket paket 9 örnek, yeni sekmede açılır (7 dil).
- Asistanın bilgi kaynağına (bilgi_body) örnek sitelerin listesi eklendi.

**Değişen dosyalar:** app/views/demolar.php (yeni), app/demolar/*.php + _fontlar.json (yeni), css/demo/*.css (yeni), js/demo.js (yeni), fonts/demo/* (yeni), images/demo/* (yeni), app/views/ornekler.php, app/views/pages.php, app/router.php, app/bootstrap.php, css/site.css, app/locales/{en,ru,de,es,fr,ar}.json, CLAUDE.md, GELISTIRME_GUNLUGU.md

**Test durumu:** Çeviri denetimi 6 dilde 0 eksik. 9 örneğin bütün sayfaları 200; olmayan sayfa 404. Masaüstü (1366) ve mobil (390) ekran görüntüleri kontrol edildi; Lavanta müsaitlik/fiyat ve panel, Lumen online randevu çalışıyor, konsolda hata yok. Fiyatlar sayfası TR masaüstü ve AR mobilde kontrol edildi.

## Aşama 7 – Restoran demosu: masadan sipariş + rezervasyon, daha hareketli tasarım, demo harcama tavanı (11.12.2026)
**İstek:** Cem: hazır cevap düğmelerinin bir kısmı görünmüyor; balık restoranları genelde kurye hizmeti vermez, sipariş restoran içi gibi olsun; site daha hareketli olsun, gereksiz boşluklar kalksın; çok mesajla Claude bütçesi bitebilir mi; şeritteki "Bu, Alfalen’in hazırladığı uydurma bir restoranın sitesidir." yazısı kalksın; örnek siteler yeni sekmede açılsın.

**Yapılanlar:**
- Kavram: paket servis kaldırıldı. Asistan iki iş yapar: **masadan sipariş** (masadaki QR `?masa=N` ile açılır, asistan masa numarasını bilir ve kendiliğinden açılır; ad/telefon istenmez; "mutfağa iletildi" kartı) ve **rezervasyon** (tarih, saat, kişi, ad, telefon, not; özet + onay). "Bilgilerimi hatırla" artık yalnız rezervasyonda ad + telefon için. Paket servis sorulursa olmadığını söyleyip masa ayırtmayı önerir. Sunucu "tamam"ı yalnız gerekli bilgiler varsa kabul eder.
- Hazır cevap düğmeleri alt satıra kayıyor (hepsi görünür).
- Hareket: kahramanda tek açılış sahnesi (başlık satırları yükselir, görsel kemer biçiminde açılır), sarı kayan şerit (yemek adları), öne çıkan yemek kartlarında kalkma + yakınlaşma ve "+" düğmesi, kampanya kartlarında kalkma, menü sekmesi değişince satırlar sırayla gelir, "+ Ekle"de "Eklendi ✓" ve asistan düğmesinde zıplayan sipariş sayısı, haritada nabız atan işaret, bölümler kaydırınca belirir. "Hareketi azalt" ayarında hepsi kapalı.
- Bölüm boşlukları küçültüldü.
- Şerit cümlesi kaldırıldı; şeritte yalnız "Örnek site · Dinamik web sitesi + site içi yapay zekâ asistanı". Sayfadaki "uydurma" ifadeleri kaldırıldı ("Fiyatlar örnektir.").
- `/ornek-siteler`: demo bağlantıları yeni sekmede açılır; metinler masadan sipariş/rezervasyona göre güncellendi (7 dil). Kart görselleri yenilendi.
- Harcama güvenliği: demonun kendi aylık tavanı (`ORNEK_AYLIK_TAVAN_USD`, varsayılan 1,5 $) asıl asistanın tavanından ayrı ölçülür (`Asistan::harcanan()` farkı); dolunca demo "çok yoğun" der, sitenin asıl asistanı etkilenmez. Günlük sınırlar: adres başına 40, dakikada 8, toplam 600. Cevap üst sınırı 700 token.

**Değişen dosyalar:** app/views/ornekler.php, app/lib/ornek.php, app/lib/asistan.php, js/ornek-restoran.js, css/ornek-restoran.css, images/ornek/ornek-restoran-kart.webp, images/ornek/ornek-restoran-en-kart.webp, app/views/pages.php, app/locales/{en,ru,de,es,fr,ar}.json, CLAUDE.md, GELISTIRME_GUNLUGU.md

**Test durumu:** Çeviri denetimi 6 dilde 0 eksik. Sahte Claude API ile mobilde uçtan uca: rezervasyon (özet → hatırla → onay kartı), QR masa (`?masa=3`) ile asistanın kendiliğinden açılması, "+ Ekle" → masa siparişi → mutfak kartı; düğmeler alt satıra kayıyor; demo harcama sayacı yazılıyor. Konsolda hata yok.

## Aşama 6 – Örnek siteler: restoran demosu ve yapay zekâyla sipariş (11.12.2026)
**İstek:** Cem: Ana sayfadaki Sky Hotel yalnızca bir telefon görseli, ziyaretçi örnek siteye ulaşamıyor. "Örnek siteler" bölümü olsun; otel, restoran, okul, şirket gibi örnekler konsun, site yaptıracak kişi neye sahip olacağını görsün. Önce restoran.

**Yapılanlar:**
- `/ornek-siteler` (7 dil): hazır demoları referans vitrini düzeninde gösterir; "Otel, okul ve şirket örnekleri de yakında burada." Alt bilgide (Sayfalar), Referanslar sayfasında yönlendirme kutusu, site haritasında (7 dil) ve asistanın bilgi kaynağında (`bilgi_body()`, gerçek müşteri değil diye) yer alıyor.
- `/ornek/restoran` (TR) ve `/en/ornek/restoran` (EN): uydurma "Pupa Balık & Meze", Kaleiçi. Kendi tasarımı (koyu deniz mavisi, açık kırık beyaz, deniz camı yeşili, limon sarısı; Lora + DM Sans, yerel woff2). Bölümler: kahraman görsel, öne çıkan 3 yemek, kategori sekmeli menü (20 ürün, noktalı fiyat çizgisi, "Sepete ekle"), kampanyalar, hikâye + saat/teslimat/ödeme, çizim harita, alt bilgi. Üstte sarı şerit: "Örnek site … Paket: Dinamik web sitesi + site içi yapay zekâ asistanı" ve Fiyatlar / Diğer örnekler bağlantıları. Fiyatlar, adres ve telefon açıkça "örnek" yazılı. `noindex`.
- Yemek fotoğrafları Cem'in Gemini hesabıyla üretildi (`images/ornek/`): kahraman, meze, levrek, kalamar, deniz börülcesi; liste kartı görselleri demonun ekran görüntüsü (TR ve EN).
- Sipariş asistanı (`app/lib/ornek.php`, `js/ornek-restoran.js`, `POST /api/ornek-sohbet`): sohbet penceresi (logo, "Çevrimiçi", hazır cevap düğmeleri, sepet çubuğu, sipariş özeti kartı, onay kartı + sipariş no). Claude Haiku araç çıktısıyla sepet/müşteri/durum döner; sepet menüye göre doğrulanır ve tutarı sunucu hesaplar (model hesap yapmaz, menüde olmayan ürün düşer). Sipariş "tamam" sayılması için sepet + ad + telefon şart. Kişisel veri sunucuda tutulmaz; konuşma sekmede (sessionStorage). "Bilgilerimi bu cihazda hatırla" kutusu işaretlenirse ad/telefon/adres yalnız o tarayıcıda (localStorage) kalır ve sonraki gelişte "Tekrar hoş geldiniz …, yine kayıtlı adresinize mi?" diye teyit ettirir. Sınırlar: aylık asistan tavanı, Spam kalkanı, adres başına günde 60 / dakikada 10, toplam günde 800 mesaj.
- Mobil: kahramandaki sipariş düğmesi görünürken yüzen "Sipariş ver" düğmesi gizlenir; sohbet penceresi telefonda tam ekran.

**Değişen dosyalar:** app/views/ornekler.php (yeni), app/lib/ornek.php (yeni), css/ornek-restoran.css (yeni), js/ornek-restoran.js (yeni), fonts/{lora,lora-italic,dmsans}.woff2 (yeni), images/ornek/* (yeni), app/bootstrap.php, app/router.php, app/views/layout.php, app/views/pages.php, css/site.css, app/locales/{en,ru,de,es,fr,ar}.json, tools/ceviri-denetim.php, .gitignore, CLAUDE.md, GELISTIRME_GUNLUGU.md

**Test durumu:** Çeviri denetimi 6 dilde 0 eksik. Yerelde masaüstü (1366) ve mobil (390) ekran görüntüleri kontrol edildi (TR, EN, AR). Sahte Claude API ile uçtan uca: sepete ekle → sohbet → özet kartı → onay → sipariş no; menüde olmayan ürün düştü, toplam doğru (1.480 ₺); "hatırla" sonrası yeniden açılışta karşılama doğru. Tarayıcı konsolunda hata yok. PHP sözdizimi temiz.

**Sonraki:** otel (Sky Hotel görseli buna bağlanacak), okul ve şirket demoları.

## Aşama 5 – "Stüdyo" ifadesi kaldırıldı; spam engellenince e-posta + öğrenme (03.12.2026)
**İstek:** Cem: Alfalen'in bir stüdyosu yok, "stüdyo" kelimesi kullanılmasın ("…web tasarım ve yazılım çözümleri" gibi olsun). Spam engellenince WhatsApp'a değil cemyurtlak@gmail.com'a e-posta gelsin; panelde «spam değil» derse yapay zekâ öğrensin, kişinin engeli kalksın.

**Yapılanlar:**
- "stüdyo" geçen bütün metinler değişti (6 dilde çeviriyle): varsayılan açıklama ve JSON-LD açıklaması "…web tasarım ve yazılım çözümleri", Hakkımızda açıklaması "…web tasarım ve özel yazılım çözümleri", Hakkımızda giriş cümlesi "Antalya merkezli bir yazılım firmasıyız." Çevirilerdeki studio/студия/estudio/استوديو da kalktı. Kullanılmayan eski bir çeviri anahtarı silindi. Spam yapay zekâsına verilen iş tanımında da "yazılım firması".
- `app/lib/spam.php` (dört sitede aynı dosya):
  - Yeni spam kararında **cemyurtlak@gmail.com**'a e-posta gider: site, neden, formdaki alanlar ve yönetim paneli bağlantısı. WhatsApp bildirimi gönderilmez, yapay zekâ yanıtı harcanmaz. Engelli adresin tekrar gönderimlerinde ve bot tuzağında e-posta gitmez. Günde en fazla 20 e-posta (`SPAM_EPOSTA_GUNLUK`). Adres `SPAM_BILDIRIM_EPOSTA` ile değişir, `SPAM_EPOSTA=0` kapatır.
  - E-posta sitenin kendi e-posta sistemiyle (Mailer/Eposta), o çalışmazsa sunucunun `mail()` gönderimiyle gider.
  - Öğrenme: spam sayılan mesaj metni adres özetiyle `spam-ornek.json`'da 45 gün bekler. Panelde «Spam değil» denince (`Spam::spamDegil`) engel kalkar ve o metin "gerçek mesaj örneği" olur. Son 15 örnek, yapay zekânın sistem metnine "bunlara benzeyenlere spam deme" diye eklenir.
  - Hata düzeltmesi: `kendiAlan` boşken bağlantı kontrolündeki regex uyarı veriyordu.
- `router.php`: «Spam değil» ve engel kaldırma artık `Spam::spamDegil` çağırıyor.
- `AYARLAR-ORNEK.txt`: spam ayarları belgelendi. `.gitignore`: `spam-ornek.json`.

**Değişen dosyalar:** app/views/layout.php, app/views/pages.php, app/router.php, app/lib/spam.php, app/locales/{en,ru,de,es,fr,ar}.json, app/AYARLAR-ORNEK.txt, .gitignore, GELISTIRME_GUNLUGU.md

**Test durumu:** Çeviri denetimi 6 dilde 0 eksik; sitede "stüdyo/studio" kalmadı. Sahte Mailer ve sahte Claude API ile yerelde: SEO teklifi spam → 1 e-posta (doğru alıcı, panel bağlantısı); engelli adresin tekrarı e-posta göndermedi; «spam değil» sonrası engel kalktı, örnek kaydedildi ve sonraki istekte sistem metninde göründü; günlük tavan çalıştı. PHP sözdizimi temiz.

## Aşama 4 – Ana sayfa başlığı ve Google açıklaması bütün hizmetleri anlatsın (03.12.2026)
**İstek:** Cem: Google'da "Antalya'da web tasarım…" yazıyor; "Antalya merkezli" olsun. Açıklamayı gören yalnız web tasarımı yaptığımızı sanıyor, oysa hizmetler daha geniş.

**Yapılanlar:** `layout()` varsayılan başlık ve açıklaması (ana sayfa ve kendi açıklaması olmayan sayfalar) değişti:
- Başlık: "Antalya Merkezli Web Tasarım, Yazılım ve Yapay Zekâ | Alfalen" (eski: "Antalya Web Tasarım ve Özel Yazılım | Alfalen")
- Açıklama (155 karakter): "Antalya merkezli web tasarım ve yazılım stüdyosu. Web sitesi, özel yazılım, WhatsApp yapay zekâ asistanı, sosyal medya, eğitici oyun ve proje danışmanlığı."
- EN, RU, DE, ES, FR, AR çevirileri eklendi. Google açıklamayı bazen sayfa metninden kendisi seçer; yeniden taramadan sonra güncellenir (Search Console'dan dizine ekleme istendi).

**Değişen dosyalar:** app/views/layout.php, app/locales/{en,ru,de,es,fr,ar}.json, GELISTIRME_GUNLUGU.md

**Test durumu:** Çeviri denetimi 6 dilde 0 eksik; yerelde /, /en, /ar başlık ve açıklama doğru, /hizmetler kendi açıklamasını koruyor.

## Aşama 3 – Google özetinde "Cem YurtlakKurucu" bitişik görünmesi (03.12.2026)
**İstek:** Cem: Google'da "cem yurtlak kimdir" aramasında özet "Cem Yurtlak Cem YurtlakKurucu · Yazılım geliştirici" diye çıkıyor, kötü duruyor.

**Neden:** Kurucu kartının alt yazısında ad (`<b>`) ve unvan (`<small>`) arasında hiçbir karakter yok; ekranda CSS ile alt alta durdukları için sorun görünmüyor ama Google metni düz okuyunca bitiştiriyor.

**Yapılanlar:** `kurucu_bolum()` figcaption'ına ekran okuyucu/arama motoru için görünmez ayraçlar (`sr-only`) eklendi: metin artık "Cem Yurtlak, Kurucu · Yazılım geliştirici." olarak okunuyor. Görünüm değişmedi; ayraçlarda harf olmadığı için çeviri gerekmiyor.

**Değişen dosyalar:** app/views/pages.php, GELISTIRME_GUNLUGU.md

**Test durumu:** Yerelde /hakkimizda, /en/hakkimizda ve ana sayfada düz metin doğru; çeviri denetimi 0 eksik. Google özeti yeniden taramadan sonra değişir (Search Console'dan "Dizine eklenmesini iste" hızlandırır).

## Aşama 2 – Form spam kalkanı ve IP engeli (03.12.2026)
**İstek:** Cem: WhatsApp'a "Siteden yeni mesaj" olarak SEO/arama motoru kaydı teklifleri geliyor (ör. siteindex.pro, "With your permission I would like to send you a SEO Report"). Bu tür gönderenler sitede engellensin; yapay zekâ spam/dolandırıcılığı anlasın.

**Yapılanlar:**
- Yeni `app/lib/spam.php` (Hedef, Aynur Tümen ve Yükseliş sitelerinde de aynı dosya): kural puanı + Claude Haiku sınıflandırması + IP özeti engeli (30 gün). Kurallarda işaret yoksa yapay zekâya hiç sorulmaz (masraf yok); ayrı aylık tavan 1$.
- `POST /iletisim`: spam ise mesaj `spam` nedeni ve IP özetiyle kaydedilir, Cem'e WhatsApp bildirimi GİTMEZ, gönderene normal başarı sayfası gösterilir. Gizli alan (bot tuzağı) dolduranın adresi de engellenir.
- `POST /api/sohbet`: engelli adreste yapay zekâ çalışmaz (kısa sabit cevap).
- `/yonetim`: spam mesajlar sarı uyarıyla ve "Spam değil" düğmesiyle görünür (engeli kaldırır ve bildirimi o an Cem'e gönderir); altta "Engelli adresler" listesi ve "Kaldır".
- `.gitignore`: spam-engel.json, spam-kullanim.json.

**Değişen dosyalar:** app/lib/spam.php (yeni), app/bootstrap.php, app/router.php, app/views/admin.php, .gitignore, CLAUDE.md, GELISTIRME_GUNLUGU.md

**Test durumu:** Yerelde Cem'in gönderdiği iki örnek mesaj yapay zekâsız da spam ayrıldı (7 ve 6 puan); Türkçe müşteri mesajı, İngilizce otel sahibi mesajı ve "SEO yapıyor musunuz, sitemiz www…" mesajı geçti. Sahte API sunucusuyla yapay zekâ yolu denendi (karar, harcama kaydı, panel görünümü, engelli adreste sohbet). Gerçek Claude ile canlıda denenmedi.

## Aşama 1 – Referanslara Hedef Danışmanlık eklendi (03.12.2026)
**İstek:** Cem: hedefsurdurulebilir.com'u da kendisi yaptı; alfalen.com/referanslar sayfasına eklensin. Yükseliş Koleji yeni sitesi canlıya geçince o da eklenecek. Ayrıca yaptığı sitelerin alt bilgisine Alfalen bağlantısı istendi (o işler müşteri sitelerinin kendi klasörlerinde).

**Yapılanlar:**
- `app/views/pages.php`: `REFERANSLAR`'a üçüncü kayıt "Hedef Danışmanlık · Sürdürülebilirlik danışmanlığı · https://www.hedefsurdurulebilir.com" ve kısa açıklama (Wix'ten taşınan site, site içi yapay zekâ asistanı, başvuru formları ve yönetim paneli, hizmet sayfaları, dijital kartvizit). `ref_vitrin()` görsel eşlemesine `ref-hedef` eklendi. Asistanın bilgi kaynağı ve /llms.txt referansları bu diziden okuduğu için kendiliğinden güncellenir.
- `images/ref-hedef.webp` (1200×549): HedefWeb'in kendi test ekran görüntüsünden (`test_ekranlari/ana-1366.jpg`), "Deneme sürümü" şeridi kırpılarak.
- 4 yeni metnin EN, RU, DE, ES, FR, AR çevirileri `app/locales/*.json`'a eklendi. `tools/ceviri-denetim.php` AYNI listesine "Hedef Danışmanlık" ve "hedefsurdurulebilir.com" eklendi.
- Kayıt kuralı için bu dosya açıldı; `CLAUDE.md`'ye kayıt ve referans notları eklendi.

**Değişen dosyalar:** app/views/pages.php, app/locales/{en,ru,de,es,fr,ar}.json, images/ref-hedef.webp (yeni), tools/ceviri-denetim.php, CLAUDE.md, GELISTIRME_GUNLUGU.md (yeni)

**Test durumu:** `php tools/ceviri-denetim.php` → 6 dilde 0 eksik. Yerel sunucuda /referanslar, /en/referanslar, /ar/referanslar 200; 1366 ve 390 px'te yatay taşma yok, Arapçada sağdan sola düzgün. Yayın için Cem GitHub Desktop'ta Commit + Push yapar.
