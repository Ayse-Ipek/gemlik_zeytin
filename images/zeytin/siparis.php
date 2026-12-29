<?php

$sonuc = "";
if (isset($_GET["kayit"], $_GET["id"]) &&
    $_GET["kayit"] == "basarili") {

    $dosya = "C:/xampp/zeytin_veri/satislar.json";
    $satislar = json_decode(file_get_contents($dosya), true);

    $id = filter_var($_GET["id"], FILTER_VALIDATE_INT);

    if (is_array($satislar) && $id !== false &&
        isset($satislar[$id])) {

        $kayit = $satislar[$id];

        $sonuc = "✅ Satış başarıyla kaydedildi!" .
                 "<br>Müşteri: " . htmlspecialchars($kayit["musteri"], ENT_QUOTES, "UTF-8") .
                 "<br>Ürün: " . htmlspecialchars($kayit["urun"], ENT_QUOTES, "UTF-8") .
                 "<br>Miktar: " . $kayit["miktar"] .
                 "<br>İndirim: %" . ($kayit["indirim"] ?? 0) .
                 "<br>Ödenecek tutar: " .
                 number_format($kayit["toplam"], 2, ",", ".") . " TL";
    }
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $musteri = trim($_POST["musteri"] ?? "");
    $urun = $_POST["urun"] ?? "";
    $miktar = (float) ($_POST["miktar"] ?? 0);

    if ($urun == "siyah") {
        $fiyat = 320;
        $urunAdi = "Gemlik Siyah Zeytin";
    }
    elseif ($urun == "yesil") {
        $fiyat = 260;
        $urunAdi = "Kırma Yeşil Zeytin";
    }
    elseif ($urun == "yag") {
        $fiyat = 450;
        $urunAdi = "Natürel Sızma Zeytinyağı";
    }
    elseif ($urun == "soguk") {
        $fiyat = 460;
        $urunAdi = "Soğuk Sıkım Zeytinyağı";
    }
    else {
        $fiyat = 0;
        $urunAdi = "";
    }

    if ($musteri == "" || $fiyat == 0 || $miktar <= 0 || !is_finite($miktar)) {
        $sonuc = "Lütfen geçerli müşteri, ürün ve miktar bilgisi giriniz.";
    }
    else {
        if ($miktar > 50) {
            $indirim = 12;
        }
        elseif ($miktar > 10) {
            $indirim = 5;
        }
        else {
            $indirim = 0;
        }

        $toplam = $fiyat * $miktar;
        $indirimTutari = $toplam * $indirim / 100;
        $odenecek = $toplam - $indirimTutari;
// Satış bilgilerini bir dizide topluyoruz
$yeniSatis = [
    "musteri" => $musteri,
    "urun" => $urunAdi,
    "miktar" => $miktar,
    "indirim" => $indirim,
    "toplam" => $odenecek,
    "tarih" => date("Y-m-d")
];

// JSON dosyasının konumu
$dosya = "C:/xampp/zeytin_veri/satislar.json";

// Eski satışları okuyoruz
$satislar = json_decode(file_get_contents($dosya), true);

if (!is_array($satislar)) {
    $satislar = [];
}

// Yeni satışı listeye ekliyoruz
$satislar[] = $yeniSatis;

// Listeyi tekrar JSON dosyasına kaydediyoruz
file_put_contents(
    $dosya,
    json_encode($satislar, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
    LOCK_EX
);
header("Location: siparis.php?kayit=basarili&id=" . (count($satislar) - 1));
exit;
       
    }
}

// Günlük kasa hesaplama
$dosya = "C:/xampp/zeytin_veri/satislar.json";
$satislar = [];

if (file_exists($dosya)) {
    $satislar = json_decode(file_get_contents($dosya), true);
}

if (!is_array($satislar)) {
    $satislar = [];
}

$gunlukKasa = 0;
$urunSatislari = [];

foreach ($satislar as $satis) {

    // Sadece bugünkü satışları hesapla
    if ($satis["tarih"] == date("Y-m-d")) {

        $gunlukKasa += $satis["toplam"];

        $urun = $satis["urun"];

        if (!isset($urunSatislari[$urun])) {
            $urunSatislari[$urun] = 0;
        }

        $urunSatislari[$urun] += $satis["miktar"];
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Zeytin Satış Sitesi</title>
    <link rel="stylesheet" href="style.css">
</head> 

<body>
<nav class="navbar">

    <div class="brand-logo">

        <svg width="48" height="48" viewBox="0 0 64 64"
             fill="none" xmlns="http://www.w3.org/2000/svg">

            <rect width="64" height="64" rx="14" fill="#173C32"/>

            <path d="M16 48C24 36 34 26 48 16"
                  stroke="#F7F5EF" stroke-width="2.5"
                  stroke-linecap="round"/>

            <path d="M28 34C21 31 18 24 22 19C27 19 32 24 28 34Z"
                  fill="#5B7A58"/>

            <path d="M36 26C39 19 46 16 51 20C50 26 44 30 36 26Z"
                  fill="#5B7A58"/>

            <ellipse cx="26" cy="40" rx="5.5" ry="7"
                     transform="rotate(-25 26 40)" fill="#B58B55"/>

            <ellipse cx="38" cy="36" rx="5.5" ry="7"
                     transform="rotate(20 38 36)" fill="#F7F5EF"/>

            <ellipse cx="39" cy="46" rx="4.5" ry="6"
                     transform="rotate(-10 39 46)" fill="#B58B55"/>

        </svg>

        <div class="brand-text">
            <strong>Gemlik Zeytincisi</strong>
            <small>Doğal Zeytin & Zeytinyağı</small>
        </div>

    </div>

    <div class="nav-links">
        <a href="#anasayfa">Ana Sayfa</a>
        <a href="urunler.php">Ürünlerimiz</a>
        <a href="#hakkimizda">Hakkımızda</a>
        <a href="siparis.php">Sipariş Oluştur</a>
        <a href="login.php">Yönetici Girişi</a>
    </div>

</nav>
<section class="about-section" id="hakkimizda">

    <div class="about-content">

        <span class="about-label">🌿 BİZ KİMİZ?</span>

        <h2>Gemlik'ten Sofralarınıza Doğallık</h2>

        <p>
            Gemlik Zeytincisi olarak, Gemlik'in bereketli
            topraklarından gelen zeytinleri ve özenle
            hazırlanan zeytinyağlarını sizlerle buluşturuyoruz.
        </p>

        <p>
            Siyah ve yeşil zeytin çeşitlerimiz ile
            natürel sızma zeytinyağlarımızı hem bireysel
            müşterilerimize hem de toptan alım yapan
            işletmelere sunuyoruz.
        </p>

        <p>
            Amacımız kaliteli ürünleri uygun fiyatlarla
            sunmak ve müşterilerimize güvenilir bir
            alışveriş deneyimi yaşatmaktır.
        </p>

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
       <a href="index.php?urun=siyah#satis" class="btn-primary">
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
       <a href="index.php?urun=yesil#satis" class="btn-primary">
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
        <a href="index.php?urun=yag#satis" class="btn-primary">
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
        <a href="index.php?urun=soguk#satis" class="btn-primary">
    Sipariş Oluştur
</a>
    </div>

</div>

</div>

<section class="sales-section" id="satis">
    <h2>🫒 Sipariş Oluştur</h2>
    <p class="sales-description">
        Sipariş işlemi için müşteri bilgilerini giriniz.
    </p>

    <form action="siparis.php" method="POST" class="sales-form">

        <div class="form-group">
            <label for="musteri">Müşteri Adı</label>
            <input type="text" id="musteri" name="musteri"
                   placeholder="Müşteri adını giriniz" required>
        </div>

        <div class="form-group">
            <label for="urun">Ürün Seçiniz</label>
            <?php
$seciliUrun = $_GET["urun"] ?? "";
?>
            <select id="urun" name="urun" required>
                <option value="">Ürün seçiniz</option>
                <option value="siyah" <?php if ($seciliUrun == "siyah") echo "selected"; ?>>
    Gemlik Siyah Zeytin
</option>
                <option value="yesil" <?php if ($seciliUrun == "yesil") echo "selected"; ?>>
    Kırma Yeşil Zeytin
</option>
                <option value="yag" <?php if ($seciliUrun == "yag") echo "selected"; ?>>
    Natüral Sızma Zeytinyağı
</option>
                <option value="soguk" <?php if ($seciliUrun == "soguk") echo "selected"; ?>>
    Soğuk Sıkım Zeytinyağı
</option>
            </select>
        </div>

        <div class="form-group">
            <label for="miktar">Miktar (kg / litre)</label>
            <input type="number" id="miktar" name="miktar"
                   min="0.1" step="0.1"
                   placeholder="Miktar giriniz" required>
        </div>

        <button type="submit" class="sales-button">
            Siparişi Hesapla
        </button>

    </form>
    <?php if ($sonuc != "") { ?>
    <div class="discount-alert" style="margin-top: 20px;">
        <?php echo $sonuc; ?>
    </div>
<?php } ?>
</section>

</body>
</html>