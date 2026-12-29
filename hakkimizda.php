<?php
session_start();
$sepetAdet = isset($_SESSION["sepet"]) ? count($_SESSION["sepet"]) : 0;
$mesajDurum = "";

// Form gönderildiğinde Session'a kaydet ve yönlendir (F5 tekrarını önler)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["mesaj_gonder"])) {
    $gonderen = htmlspecialchars(trim($_POST["ad"] ?? ""), ENT_QUOTES, "UTF-8");
    if ($gonderen != "") {
        $_SESSION["iletisim_bildirim"] = "✅ Teşekkürler <strong>" . $gonderen . "</strong>, mesajınız bize ulaştı. En kısa sürede dönüş yapacağız.";
    }
    header("Location: hakkimizda.php#iletisim-formu");
    exit;
}

// Yönlendirme sonrası mesajı bir kez göster ve sil
if (isset($_SESSION["iletisim_bildirim"])) {
    $mesajDurum = $_SESSION["iletisim_bildirim"];
    unset($_SESSION["iletisim_bildirim"]);
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hakkımızda & İletişim | Gemlik Zeytincisi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="brand-logo">
        <svg width="48" height="48" viewBox="0 0 64 64" fill="none" xmlns="http://w3.org">
            <rect width="64" height="64" rx="14" fill="#173C32"/>
            <path d="M16 48C24 36 34 26 48 16" stroke="#F7F5EF" stroke-width="2.5" stroke-linecap="round"/>
            <path d="M28 34C21 31 18 24 22 19C27 19 32 24 28 34Z" fill="#5B7A58"/>
            <path d="M36 26C39 19 46 16 51 20C50 26 44 30 36 26Z" fill="#5B7A58"/>
            <ellipse cx="26" cy="40" rx="5.5" ry="7" transform="rotate(-25 26 40)" fill="#B58B55"/>
            <ellipse cx="38" cy="36" rx="5.5" ry="7" transform="rotate(20 38 36)" fill="#F7F5EF"/>
            <ellipse cx="39" cy="46" rx="4.5" ry="6" transform="rotate(-10 39 46)" fill="#B58B55"/>
        </svg>
        <div class="brand-text">
            <strong>Gemlik Zeytincisi</strong>
            <small>Doğal Zeytin & Zeytinyağı</small>
        </div>
    </div>
<button class="menu-toggle" onclick="toggleMenu()" aria-label="Menüyü Aç">
        ☰
    </button>

    <div class="nav-links" id="navLinks">
        <a href="index.php">Ana Sayfa</a>
        <a href="urunler.php">Ürünlerimiz</a>
        <a href="hakkimizda.php">Hakkımızda</a>
        <a href="siparis.php">Sepetim (<?php echo $sepetAdet; ?>)</a>
        <a href="login.php">Yönetici Girişi</a>
    </div>
</nav>

<section class="hero-about">
    <div class="hero-about-card">
        <h2>🌿 Biz Kimiz?</h2>
        <p>
            <strong>Gemlik Zeytincisi</strong> olarak, Bursa'nın bereketli Gemlik topraklarındaki kendi zeytin bahçelerimizden
            özenle topladığımız mahsulleri hiçbir katkı maddesi kullanmadan, geleneksel yöntemlerle işleyip sofralarınıza ulaştırıyoruz.
        </p>
        <p>
            İnce kabuklu, etli Gemlik siyah zeytinimizden erken hasat soğuk sıkım zeytinyağımıza kadar tüm ürünlerimizde
            doğallığı, tazeliği ve dürüst ticareti ilke ediniyoruz.
        </p>

    </div>
</section>


<section class="contact-wrapper">
    <h2>Bize Ulaşın</h2>
    <p class="contact-subtitle">Toptan ve perakende siparişleriniz veya sorularınız için bizimle iletişime geçebilirsiniz.</p>

    <div class="contact-grid">
        <div class="contact-info-box">
            <div class="info-item">
                <span class="info-icon">📞</span>
                <div>
                    <h4>Telefon & Sipariş Hattı</h4>
                    <p><a href="tel:+905304281786">0530 428 17 86</a></p>
                </div>
            </div>

            <div class="info-item">
                <span class="info-icon">💬</span>
                <div>
                    <h4>WhatsApp Destek</h4>
                    <p><a href="https://wa.me/905304281786" target="_blank">WhatsApp'tan Hızlı Yazın</a></p>

                </div>
            </div>

            <div class="info-item">
                <span class="info-icon">✉️</span>
                <div>
                    <h4>E-Posta</h4>
                    <p>bilgi@gemlikzeytincisi.com</p>
                </div>
            </div>

            <div class="info-item">
                <span class="info-icon">📍</span>
                <div>
                    <h4>Üretim & Satış Yeri</h4>
                    <p>Cumhuriyet Mah. Zeytinlik Cad. No: 14, Gemlik / Bursa</p>
                </div>
            </div>
        </div>

        <div class="contact-form-box">
            <h3>Mesaj Gönderin</h3>
            <form action="hakkimizda.php" method="POST">
                <div class="form-group">
                    <label>Adınız Soyadınız</label>
                    <input type="text" name="ad" placeholder="Adınızı yazın" required>
                </div>
                <div class="form-group">
                    <label>Telefon veya E-posta</label>
                    <input type="text" name="iletisim" placeholder="Size ulaşabileceğimiz bilgi" required>
                </div>
                <div class="form-group">
                    <label>Mesajınız</label>
                    <textarea name="mesaj" rows="4" placeholder="Sorunuzu veya talebinizi yazın..." required></textarea>
                </div>
                <button type="submit" name="mesaj_gonder" class="sales-button">Mesajı Gönder</button>
            </form>

            <?php if ($mesajDurum != ""): ?>
                <div class="discount-alert" style="margin-top: 15px;">
                    <?php echo $mesajDurum; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<footer class="footer">
    <p>© 2026 Gemlik Zeytincisi | Tüm Hakları Saklıdır</p>
</footer>
<script>
function toggleMenu() {
    document.getElementById("navLinks").classList.toggle("active");
}
</script>

</body>
</html>
