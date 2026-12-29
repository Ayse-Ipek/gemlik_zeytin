<?php
session_start();

if (!isset($_SESSION["sepet"])) {
    $_SESSION["sepet"] = [];
}

$urunBilgileri = [
    "siyah" => ["ad" => "Gemlik Siyah Zeytin", "fiyat" => 320, "birim" => "kg"],
    "yesil" => ["ad" => "Kırma Yeşil Zeytin", "fiyat" => 260, "birim" => "kg"],
    "yag"   => ["ad" => "Natürel Sızma Zeytinyağı", "fiyat" => 450, "birim" => "L"],
    "soguk" => ["ad" => "Soğuk Sıkım Zeytinyağı", "fiyat" => 460, "birim" => "L"],
    "cizik"   => ["ad" => "Çizik Yeşil Zeytin", "fiyat" => 275, "birim" => "kg"],
    "biberli" => ["ad" => "Biberli Yeşil Zeytin", "fiyat" => 290, "birim" => "kg"],
    "ezme"    => ["ad" => "Doğal Siyah Zeytin Ezmesi", "fiyat" => 140, "birim" => "kavanoz"],
    "sabun"   => ["ad" => "El Yapımı Zeytinyağı Sabunu", "fiyat" => 95, "birim" => "adet"]
];

$dosya = "veri/satislar.json";
$sonuc = "";
$hata = "";

// 1. Sepetten Tek Ürün Silme
if (isset($_GET["sil"]) && isset($_SESSION["sepet"][$_GET["sil"]])) {
    unset($_SESSION["sepet"][$_GET["sil"]]);
    header("Location: siparis.php#sepet");
    exit;
}

// 2. Sepeti Tamamen Temizleme
if (isset($_GET["temizle"])) {
    $_SESSION["sepet"] = [];
    header("Location: siparis.php#sepet");
    exit;
}

// 3. Başarılı Sipariş Özeti Gösterme
if (isset($_GET["kayit"]) && $_GET["kayit"] == "basarili" && isset($_SESSION["son_siparis_ozeti"])) {
    $sonuc = $_SESSION["son_siparis_ozeti"];
    unset($_SESSION["son_siparis_ozeti"]);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $islem = $_POST["islem"] ?? "";

    // A) SEPETE ÜRÜN EKLEME
    if ($islem == "sepete_ekle") {
        $urun = $_POST["urun"] ?? "";
        $miktar = (float) ($_POST["miktar"] ?? 0);

        if (!isset($urunBilgileri[$urun]) || $miktar <= 0 || !is_finite($miktar)) {
            $hata = "Lütfen geçerli bir ürün ve miktar giriniz.";
        } else {
            if (isset($_SESSION["sepet"][$urun])) {
                $_SESSION["sepet"][$urun] += $miktar;
            } else {
                $_SESSION["sepet"][$urun] = $miktar;
            }
            header("Location: siparis.php#sepet");
            exit;
        }
    }

    // B) SEPETTEKİ TÜM ÜRÜNLERİ SİPARİŞ OLARAK KAYDETME
    if ($islem == "siparis_tamamla") {
        $musteri = trim($_POST["musteri"] ?? "");

        if ($musteri == "") {
            $hata = "Lütfen müşteri adını giriniz.";
        } elseif (empty($_SESSION["sepet"])) {
            $hata = "Sepetiniz boş. Lütfen önce ürün ekleyiniz.";
        } else {
            $satislar = file_exists($dosya) ? json_decode(file_get_contents($dosya), true) : [];
            if (!is_array($satislar)) {
                $satislar = [];
            }

            $genelToplam = 0;
            $ozetSatirlari = [];

            foreach ($_SESSION["sepet"] as $urunKodu => $miktar) {
                $bilgi = $urunBilgileri[$urunKodu];
                $fiyat = $bilgi["fiyat"];
                $urunAdi = $bilgi["ad"];

                if ($miktar > 50) {
                    $indirim = 12;
                } elseif ($miktar > 10) {
                    $indirim = 5;
                } else {
                    $indirim = 0;
                }

                $toplam = $fiyat * $miktar;
                $indirimTutari = $toplam * $indirim / 100;
                $odenecek = $toplam - $indirimTutari;
                $genelToplam += $odenecek;

                $satislar[] = [
                    "musteri" => $musteri,
                    "urun"    => $urunAdi,
                    "miktar"  => $miktar,
                    "indirim" => $indirim,
                    "toplam"  => $odenecek,
                    "tarih"   => date("Y-m-d"),
                    "durum"   => "Sipariş Alındı"
                ];

                $ozetSatirlari[] = "• " . htmlspecialchars($urunAdi) . " (" . $miktar . " " . $bilgi["birim"] . " - %" . $indirim . " indirim): <strong>" . number_format($odenecek, 2, ",", ".") . " TL</strong>";
            }

            file_put_contents(
                $dosya,
                json_encode($satislar, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
                LOCK_EX
            );

            $_SESSION["son_siparis_ozeti"] = "✅ Siparişiniz başarıyla kaydedildi!<br>" .
                "<strong>Müşteri:</strong> " . htmlspecialchars($musteri, ENT_QUOTES, "UTF-8") . "<br><br>" .
                implode("<br>", $ozetSatirlari) . "<br><br>" .
                "<strong>Genel Toplam: " . number_format($genelToplam, 2, ",", ".") . " TL</strong>";

            $_SESSION["sepet"] = [];
            header("Location: siparis.php?kayit=basarili#sepet");
            exit;
        }
    }
}

$sepetAdet = count($_SESSION["sepet"]);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Sipariş & Sepet | Gemlik Zeytincisi</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .cart-box {
            background: #ffffff;
            border: 1px solid #dce4de;
            border-radius: 12px;
            padding: 20px;
            margin-top: 25px;
        }
        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .cart-table th, .cart-table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            text-align: left;
            font-size: 14px;
        }
        .cart-remove {
            color: #c0392b;
            text-decoration: none;
            font-weight: bold;
        }
        .cart-remove:hover { text-decoration: underline; }
        .cart-total {
            text-align: right;
            font-size: 18px;
            color: #173C32;
            margin: 15px 0;
        }
    </style>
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

<h1 id="anasayfa">Zeytin ve Zeytinyağı Alışı</h1>

<div class="products" id="urunler">
    <?php
    $resimler = [
        "siyah" => "images/siyah-zeytin.jpg",
        "yesil" => "images/yesil-zeytin.jpg",
        "yag"   => "images/natural-yag.jpg",
        "soguk" => "images/soguk-sikim.jpg",
         "cizik"   => "images/cizik.jpg",
        "biberli" => "images/biber.jpg",
        "ezme"    => "images/ezme.jpg",
        "sabun"   => "images/sabun.jpg"
    ];
    $birimEtiketleri = [
        "kg"      => "1 Kilo Zeytin",
        "L"       => "1 Litre Zeytinyağı",
        "kavanoz" => "350 gr Cam Kavanoz",
        "adet"    => "1 Adet Doğal Sabun"
    ];

    foreach ($urunBilgileri as $kod => $bilgi): ?>
        <div class="product-card">
            <img src="<?php echo $resimler[$kod]; ?>" alt="<?php echo $bilgi['ad']; ?>" class="product-image">
            <div class="product-info">
                <h2><?php echo $bilgi['ad']; ?></h2>
                <p><?php echo $birimEtiketleri[$bilgi['birim']]; ?></p>
                <p class="product-card__price"><?php echo $bilgi['fiyat']; ?> TL</p>
                <a href="siparis.php?urun=<?php echo $kod; ?>#satis" class="btn-primary">
                    Seç ve Miktar Gir
                </a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<section class="sales-section" id="satis">
    <h2>🛒Sipariş Oluştur</h2>
    <p class="sales-description">
        Almak istediğiniz ürünleri sepetinize ekleyebilirsiniz. (10 kg/L üzeri %5, 50 kg/L üzeri %12 indirim uygulanır.)
    </p>

    <?php if ($hata != ""): ?>
        <div class="discount-alert" style="background:#fdecea; color:#b71c1c; margin-bottom:15px;">
            <?php echo $hata; ?>
        </div>
    <?php endif; ?>

    <form action="siparis.php" method="POST" class="sales-form">
        <input type="hidden" name="islem" value="sepete_ekle">

        <div class="form-group">
            <label for="urun">Ürün Seçiniz</label>
            <?php $seciliUrun = $_GET["urun"] ?? ""; ?>
            <select id="urun" name="urun" required>
                <option value="">Ürün seçiniz</option>
                <?php foreach ($urunBilgileri as $kod => $bilgi): ?>
                    <option value="<?php echo $kod; ?>" <?php if ($seciliUrun == $kod) echo "selected"; ?>>
                        <?php echo $bilgi["ad"]; ?> (<?php echo $bilgi["fiyat"]; ?> TL / <?php echo $bilgi["birim"]; ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="miktar" id="miktarLabel">Miktar (kg / litre)</label>

            <input type="number" id="miktar" name="miktar" min="0.1" step="0.1" placeholder="Örn: 5" required>
        </div>

        <button type="submit" class="sales-button">
            + Sepete Ekle
        </button>
    </form>

    <div class="cart-box" id="sepet">
        <h3>🛍️ Sepetiniz (<?php echo $sepetAdet; ?> Ürün)</h3>

        <?php if (empty($_SESSION["sepet"])): ?>
            <p style="color:#666; margin-top:10px;">Sepetinizde henüz ürün bulunmuyor.</p>
        <?php else: ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Ürün</th>
                        <th>Miktar</th>
                        <th>İndirim</th>
                        <th>Tutar</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $genelToplam = 0;
                    foreach ($_SESSION["sepet"] as $kod => $miktar):
                        $bilgi = $urunBilgileri[$kod];
                        if ($miktar > 50) { $indirim = 12; }
                        elseif ($miktar > 10) { $indirim = 5; }
                        else { $indirim = 0; }

                        $hamTutar = $bilgi["fiyat"] * $miktar;
                        $netTutar = $hamTutar - ($hamTutar * $indirim / 100);
                        $genelToplam += $netTutar;
                    ?>
                    <tr>
                        <td><?php echo $bilgi["ad"]; ?></td>
                        <td><?php echo $miktar . " " . $bilgi["birim"]; ?></td>
                        <td>%<?php echo $indirim; ?></td>
                        <td><strong><?php echo number_format($netTutar, 2, ",", "."); ?> TL</strong></td>
                        <td><a href="siparis.php?sil=<?php echo $kod; ?>" class="cart-remove">Kaldır</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="cart-total">
                Ödenecek Genel Toplam: <strong><?php echo number_format($genelToplam, 2, ",", "."); ?> TL</strong>
            </div>

            <div style="margin-bottom: 20px;">
                <a href="siparis.php?temizle=1" class="cart-remove" style="font-size: 13px;">Sepeti Temizle</a>
            </div>

            <form action="siparis.php" method="POST" class="sales-form">
                <input type="hidden" name="islem" value="siparis_tamamla">
                <div class="form-group">
                    <label for="musteri">Müşteri Adı Soyadı</label>
                    <input type="text" id="musteri" name="musteri" placeholder="Adınız ve Soyadınız" required>
                </div>
                <button type="submit" class="sales-button">
                    ✅ Tüm Siparişi Onayla ve Kaydet
                </button>
            </form>
        <?php endif; ?>

        <?php if ($sonuc != ""): ?>
            <div class="result-box" style="margin-top: 20px;">
                <?php echo $sonuc; ?>
            </div>
        <?php endif; ?>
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
<script>
const urunSelect = document.getElementById("urun");
const miktarLabel = document.getElementById("miktarLabel");
const miktarInput = document.getElementById("miktar");

function birimiGuncelle() {
    const secilen = urunSelect.value;

    if (secilen === "ezme") {
        miktarLabel.textContent = "Miktar (kavanoz)";
        miktarInput.min = "1";
        miktarInput.step = "1";
        miktarInput.placeholder = "Örn: 2";
    } else if (secilen === "sabun") {
        miktarLabel.textContent = "Miktar (adet)";
        miktarInput.min = "1";
        miktarInput.step = "1";
        miktarInput.placeholder = "Örn: 3";
    } else if (secilen === "yag" || secilen === "soguk") {
        miktarLabel.textContent = "Miktar (litre)";
        miktarInput.min = "0.5";
        miktarInput.step = "0.5";
        miktarInput.placeholder = "Örn: 5";
    } else {
        miktarLabel.textContent = "Miktar (kg)";
        miktarInput.min = "0.5";
        miktarInput.step = "0.5";
        miktarInput.placeholder = "Örn: 5";
    }
}

// Ürün değiştiğinde ve sayfa ilk açıldığında (linkle seçili geldiğinde) çalıştır
urunSelect.addEventListener("change", birimiGuncelle);
window.addEventListener("DOMContentLoaded", birimiGuncelle);
</script>

</body>
</html>

