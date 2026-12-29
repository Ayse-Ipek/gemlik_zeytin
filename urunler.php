<?php session_start(); ?>
<?php
$sepetAdet = isset($_SESSION["sepet"]) ? count($_SESSION["sepet"]) : 0;
?>



<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürünlerimiz | Gemlik Zeytincisi</title>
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
<main class="product-detail-page">

    <h1>🫒 Ürünlerimiz</h1>
    <p class="product-intro">
        Gemlik'in eşsiz lezzetlerini sofralarınıza getiriyoruz.
        Zeytin ve zeytinyağı çeşitlerimizi keşfedin.
    </p>

    <div class="detail-grid">

        <article class="detail-card">
            <img src="images/siyah-zeytin.jpg" alt="Gemlik Siyah Zeytin">
            <div class="detail-info">
                <h2>Gemlik Siyah Zeytin</h2>
                <p>
                    Gemlik yöresinin sevilen sofralık zeytinlerinden.
                    Kahvaltı sofralarınıza lezzet katacak
                    siyah zeytinlerimizi keşfedin.
                </p>
                <strong>320 TL / kg</strong>
                <a href="siparis.php?urun=siyah#satis" class="btn-primary">
                    Sipariş Oluştur
                </a>
            </div>
        </article>

        <article class="detail-card">
            <img src="images/yesil-zeytin.jpg" alt="Kırma Yeşil Zeytin">
            <div class="detail-info">
                <h2>Kırma Yeşil Zeytin</h2>
                <p>
                    Kendine özgü aromasıyla kahvaltılara
                    ve mezelerinize eşlik eden yeşil zeytin
                    çeşidimiz.
                </p>
                <strong>260 TL / kg</strong>
                <a href="siparis.php?urun=yesil#satis" class="btn-primary">
                    Sipariş Oluştur
                </a>
            </div>
        </article>

        <article class="detail-card">
            <img src="images/natural-yag.jpg" alt="Natürel Sızma Zeytinyağı">
            <div class="detail-info">
                <h2>Natürel Sızma Zeytinyağı</h2>
                <p>
                    Salatalarınızda, kahvaltılarınızda ve
                    yemeklerinizde kullanabileceğiniz
                    zeytinyağımız.
                </p>
                <strong>450 TL / L</strong>
                <a href="siparis.php?urun=yag#satis" class="btn-primary">
                    Sipariş Oluştur
                </a>
            </div>
        </article>

        <article class="detail-card">
            <img src="images/soguk-sikim.jpg" alt="Soğuk Sıkım Zeytinyağı">
            <div class="detail-info">
                <h2>Soğuk Sıkım Zeytinyağı</h2>
                <p>
                    Soğuk sıkım yöntemiyle hazırlanan,
                    kendine özgü aromasıyla yemeklerinize
                    lezzet katan zeytinyağımız.
                </p>
                <strong>460 TL / L</strong>
                <a href="siparis.php?urun=soguk#satis" class="btn-primary">
                    Sipariş Oluştur
                </a>
            </div>
        </article>
        <article class="detail-card">
            <img src="images/cizik.jpg" alt="Çizik Yeşil Zeytin">
            <div class="detail-info">
                <h2>Çizik Yeşil Zeytin</h2>
                <p>
                    Geleneksel yöntemlerle çizilerek tatlandırılan,
                    diri yapısı ve doğal aromasıyla kahvaltıların
                    vazgeçilmez yeşil zeytini.
                </p>
                <strong>275 TL / kg</strong>
                <a href="siparis.php?urun=cizik#satis" class="btn-primary">
                    Sipariş Oluştur
                </a>
            </div>
        </article>

        <article class="detail-card">
            <img src="images/biber.jpg" alt="Biberli Yeşil Zeytin">
            <div class="detail-info">
                <h2>Biberli Yeşil Zeytin</h2>
                <p>
                    Çekirdeği özenle çıkarılıp içine taze kırmızı kapya
                    biber doldurulan, özel sunumlar ve kahvaltılar için
                    hazırlanan gurme lezzet.
                </p>
                <strong>290 TL / kg</strong>
                <a href="siparis.php?urun=biberli#satis" class="btn-primary">
                    Sipariş Oluştur
                </a>
            </div>
        </article>

        <article class="detail-card">
            <img src="images/ezme.jpg" alt="Doğal Siyah Zeytin Ezmesi">
            <div class="detail-info">
                <h2>Doğal Siyah Zeytin Ezmesi</h2>
                <p>
                    Gemlik siyah zeytinlerinin çekirdeklerinden ayrılıp
                    natürel sızma zeytinyağı ile harmanlanmasıyla elde edilen
                    katkısız kahvaltılık ezme.
                </p>
                <strong>140 TL / kavanoz</strong>
                <a href="siparis.php?urun=ezme#satis" class="btn-primary">
                    Sipariş Oluştur
                </a>
            </div>
        </article>

        <article class="detail-card">
            <img src="images/sabun.jpg" alt="El Yapımı Zeytinyağı Sabunu">
            <div class="detail-info">
                <h2>El Yapımı Zeytinyağı Sabunu</h2>
                <p>
                    %100 doğal zeytinyağından geleneksel soğuk proses
                    yöntemiyle üretilen, cilt ve saç bakımına uygun
                    kimyasal içermeyen doğal sabun.
                </p>
                <strong>95 TL / adet</strong>
                <a href="siparis.php?urun=sabun#satis" class="btn-primary">
                    Sipariş Oluştur
                </a>
            </div>
        </article>

    </div>

</main>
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