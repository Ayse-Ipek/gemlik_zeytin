
# 🫒 Gemlik Zeytincisi | Doğal Zeytin & Zeytinyağı Satış Platformu

Gemlik yöresine ait doğal siyah zeytin, yeşil zeytin ve soğuk sıkım zeytinyağı ürünlerinin tanıtımını ve online sipariş yönetimini sağlayan, PHP ve JSON tabanlı dinamik bir e-ticaret web uygulamasıdır. Okul projesidir ürünler hayalidir.

🌐 **Canlı Site Önizlemesi:** [Siteni Ziyaret Et](http://gemlikzeytin.infinityfreeapp.com)

---

## ✨ Öne Çıkan Özellikler

* **🛒 Dinamik Sepet Sistemi (`PHP Session`):** Müşteriler farklı ürünleri ve miktarları (kg / litre) sepetlerine ekleyebilir, güncelleyebilir veya tek tıkla çıkarabilir.
* **🏷️ Otomatik Miktar İndirimi:** 10 kg/L üzeri siparişlerde **%5**, 50 kg/L üzeri toplu siparişlerde **%12** indirim tutarı otomatik hesaplanır.
* **📂 Veritabanı Bağımsız JSON Depolama:** Tüm sipariş kayıtları harici bir SQL veritabanına ihtiyaç duymadan yapılandırılmış `JSON` dosyalarında güvenli şekilde saklanır.
* **🔐 Yönetici Paneli ve Güvenli Giriş:** Şifreli oturum yönetimi (`login.php` / `logout.php`) ile korunan panel üzerinden tüm geçmiş siparişler ve satış özetleri görüntülenebilir.
* **📱 Tam Mobil Uyumlu (Responsive) Tasarım:** Masaüstü, tablet ve mobil ekranlara uyum sağlayan açılır-kapanır (hamburger) menü ve esnek kart yapısı.
* **📩 Hakkımızda ve İletişim Formu:** İşletme tanıtımı, hızlı WhatsApp yönlendirmesi ve PRG (Post-Redirect-Get) korumalı iletişim formu.

---

## 🛠️ Kullanılan Teknolojiler

* **Backend:** PHP 8+ (Session Yönetimi, Dosya İşlemleri, JSON Veri Yapısı)
* **Frontend:** HTML5, CSS3 (Flexbox, CSS Grid, Media Queries), Vanilla JavaScript
* **Sunucu Ortamı:** XAMPP (Lokal Geliştirme) & InfinityFree (Canlı Yayın)

---

## 📁 Proje Klasör Yapısı

```text
gemlik-zeytin/
├── images/               # Ürün ve kapak görselleri
├── veri/                 # Sipariş ve yönetici verilerinin tutulduğu JSON dosyaları
├── index.php             # Ana sayfa ve vitrin
├── urunler.php           # Detaylı ürün kataloğu
├── siparis.php           # Sepet yönetimi, indirim hesaplama ve sipariş formu
├── hakkimizda.php        # Firma bilgileri ve iletişim kutusu
├── login.php             # Yönetici giriş ekranı
├── admin.php             # Sipariş takip ve yönetim paneli
├── logout.php            # Güvenli oturum sonlandırma
├── sifre-olustur.php     # Yönetici şifre oluşturma aracı
└── style.css             # Tüm sayfaların ortak ve mobil uyumlu stil dosyası
```

---

## 🚀 Kurulum (Yerel Bilgisayarda Çalıştırma)

1. Bu depoyu bilgisayarınıza indirin veya klonlayın:
   ```bash
   git clone https://github.com
   ```
2. Klasörü **XAMPP** kurulum dizininizdeki `htdocs` klasörünün içine taşıyın (`C:\xampp\htdocs\zeytin`).
3. XAMPP Control Panel üzerinden **Apache** sunucusunu başlatın.
4. Tarayıcınızdan `http://localhost/zeytin` adresine giderek projeyi görüntüleyin.

