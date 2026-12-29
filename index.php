<?php
session_start();
$sepetAdet = isset($_SESSION["sepet"]) ? count($_SESSION["sepet"]) : 0;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gemlik Zeytincisi | Doğal Zeytin & Zeytinyağı</title>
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

    <button class="menu-toggle" onclick="toggleMenu()" aria-label="Menüyü Aç">☰</button>

    <div class="nav-links" id="navLinks">
        <a href="index.php" style="color: #B58B55; font-weight: bold;">Ana Sayfa</a>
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

        <a href="hakkimizda.php" style="color: #173C32; font-weight: bold; text-decoration: none; font-size: 15px;">
            İletişim Bilgileri ve Bize Ulaşın →
        </a>
    </div>
</section>


    <h1 id="anasayfa">Zeytin ve Zeytinyağı Alışı</h1>
<div class="products" id="urunler">

    <div class="product-card">

    <img src="images/siyah-zeytin.jpg"
         alt="Gemlik Siyah Zeytin"
         class="product-image">

    <div class="product-info">
        <h2>Gemlik Siyah Zeytin</h2>
        <p>1 Kilo Zeytin</p>
        <p class="product-card__price">320 TL</p>
       <a href="siparis.php?urun=siyah#satis" class="btn-primary">
    Sipariş Oluştur
</a>
    </div>

</div>
    <div class="product-card">

    <img src="images/yesil-zeytin.jpg"
         alt="Kırma Yeşil Zeytin"
         class="product-image">

    <div class="product-info">
        <h2>Kırma Yeşil Zeytin</h2>
        <p>1 Kilo Zeytin</p>
        <p class="product-card__price">260 TL</p>
       <a href="siparis.php?urun=yesil#satis" class="btn-primary">
    Sipariş Oluştur
</a>
    </div>

</div>

    <div class="product-card">

    <img src="images/natural-yag.jpg"
         alt="Natüral Sızma Zeytinyağı"
         class="product-image">

    <div class="product-info">
        <h2>Natüral Sızma Zeytinyağı</h2>
        <p>1 Litre Zeytinyağı</p>
        <p class="product-card__price">450 TL</p>
        <a href="siparis.php?urun=yag#satis" class="btn-primary">
    Sipariş Oluştur
</a>
    </div>

</div>

<div class="product-card">

    <img src="images/soguk-sikim.jpg"
         alt="Soğuk Sıkım Zeytinyağı"
         class="product-image">

    <div class="product-info">
        <h2>Soğuk Sıkım Zeytinyağı</h2>
        <p>1 Litre Zeytinyağı</p>
        <p class="product-card__price">460 TL</p>
        <a href="siparis.php?urun=soguk#satis" class="btn-primary">
    Sipariş Oluştur
</a>
    </div>

</div>
<div class="product-card">
    <img src="images/cizik.jpg" alt="Çizik Yeşil Zeytin" class="product-image">
    <div class="product-info">
        <h2>Çizik Yeşil Zeytin</h2>
        <p>1 Kilo Doğal Salamura</p>
        <p class="product-card__price">275 TL</p>
        <a href="siparis.php?urun=cizik#satis" class="btn-primary">Sipariş Oluştur</a>
    </div>
</div>

<div class="product-card">
    <img src="images/biber.jpg" alt="Biberli Yeşil Zeytin" class="product-image">
    <div class="product-info">
        <h2>Biberli Yeşil Zeytin</h2>
        <p>1 Kilo Kapya Biber Dolgulu</p>
        <p class="product-card__price">290 TL</p>
        <a href="siparis.php?urun=biberli#satis" class="btn-primary">Sipariş Oluştur</a>
    </div>
</div>

<div class="product-card">
    <img src="images/ezme.jpg" alt="Doğal Siyah Zeytin Ezmesi" class="product-image">
    <div class="product-info">
        <h2>Doğal Siyah Zeytin Ezmesi</h2>
        <p>350 gr Cam Kavanoz</p>
        <p class="product-card__price">140 TL</p>
        <a href="siparis.php?urun=ezme#satis" class="btn-primary">Sipariş Oluştur</a>
    </div>
</div>

<div class="product-card">
    <img src="images/sabun.jpg" alt="El Yapımı Zeytinyağı Sabunu" class="product-image">
    <div class="product-info">
        <h2>El Yapımı Zeytinyağı Sabunu</h2>
        <p>1 Adet Saf Zeytinyağlı Sabun</p>
        <p class="product-card__price">95 TL</p>
        <a href="siparis.php?urun=sabun#satis" class="btn-primary">Sipariş Oluştur</a>
    </div>
</div>

</div>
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