# Profesyonel Görünüm – Önerilen İyileştirmeler

## ✅ Zaten var
- Ana sayfa hero, özellikler, footer
- Terms & Privacy sayfaları
- Mesajlaşma, "yazıyor", satıldı + kime sattı
- Toast bildirimleri, responsive yapı

---

## Yüksek etki (hemen eklenebilir)

### 1. **Mesajlarda okunmamış sayısı (badge)**
- Navbar’daki "Mesajlarım" yanında okunmamış mesaj sayısı (kırmızı badge).
- Kullanıcı "kaç mesajım var" görsün, tıklama oranı artar.

### 2. **Hakkımızda & İletişim sayfaları**
- Footer’daki "Hakkımızda", "İletişim" şu an `#`. Basit statik sayfalar:
  - **Hakkımızda:** Bilet Takas nedir, nasıl çalışır (Letgo tarzı), güvenlik.
  - **İletişim:** E-posta (mailto:) veya basit iletişim formu (opsiyonel).

### 3. **Bilet listesinde arama / filtre**
- Etkinlikleri Keşfet sayfasında: arama kutusu (başlık/açıklama), fiyat aralığı, tarih filtresi.
- Çok ilan olunca "bulamıyorum" hissini azaltır.

### 4. **404 sayfası**
- Özel 404 sayfası (marka + "Sayfa bulunamadı" + ana sayfaya / biletlere dön).
- Link kırık olduğunda profesyonel görünür.

### 5. **Sayfa başlıkları (SEO)**
- Her sayfada `<title>` ve `<meta name="description">`: örn. "Etkinlik Bileti - Bilet Takas", "Mesajlarım - Bilet Takas".
- Paylaşım ve arama için faydalı.

---

## Orta etki (kullanıcı deneyimi)

### 6. **Bilet ilanına fotoğraf**
- İlan oluştururken 1 fotoğraf yükleme (etkinlik afişi / bilet görseli).
- Liste ve detayda görsel olunca daha güvenilir görünür.

### 7. **Pagination**
- Bilet listesi çok uzadığında sayfalama (örn. 12 ilan/sayfa).
- Performans + "ciddi platform" hissi.

### 8. **Profilde telefon (opsiyonel)**
- Kullanıcı profilinde telefon alanı; mesajlaşırken "Arayabilirsin" gibi gösterim.
- Letgo tarzı alışverişte güven artırır.

### 9. **Güvenlik ipuçları sayfası**
- Footer’daki "Güvenlik İpuçları" için kısa sayfa: "Yüz yüze ödeme yapın", "Dolandırıcılık uyarıları" vb.

---

## Düşük öncelik / ileride

### 10. **Ana sayfa istatistikleri gerçek veri**
- "50k+ Bilet Satıldı" yerine veritabanından gerçek sayı (veya başlangıçta "X+ ilan" gibi dinamik).

### 11. **E-posta bildirimi**
- Yeni mesaj geldiğinde e-posta (Laravel Mail + queue).
- Kullanıcı sitede değilken de haberdar olur.

### 12. **İlan şikayet / raporlama**
- "Bu ilanı şikayet et" butonu; admin panelinde raporlanan ilanlar listesi.

---

## Özet öncelik sırası

| # | Öneri                         | Zorluk | Etki   |
|---|-------------------------------|--------|--------|
| 1 | Mesajlarda okunmamış badge   | Kolay  | Yüksek |
| 2 | Hakkımızda + İletişim sayfaları | Kolay  | Yüksek |
| 3 | 404 sayfası                  | Kolay  | Orta   |
| 4 | Sayfa title / meta (SEO)     | Kolay  | Orta   |
| 5 | Bilet listesinde arama/filtre| Orta   | Yüksek |
| 6 | Bilet fotoğrafı               | Orta   | Yüksek |
| 7 | Pagination                   | Kolay  | Orta   |

İstersen bir sonraki adımda **1 (okunmamış badge)** ve **2 (Hakkımızda + İletişim)** ile **3 (404)** ve **4 (SEO)** için doğrudan kod örnekleri yazabilirim; hangisinden başlamak istediğini söylemen yeterli.
