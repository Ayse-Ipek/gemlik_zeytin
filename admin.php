<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

$dosya = "veri/satislar.json";
$satislar = [];

if (file_exists($dosya)) {
    $veriler = json_decode(file_get_contents($dosya), true);

    if (is_array($veriler)) {
        $satislar = $veriler;
    }
}

// 1. SİPARİŞ SİLME İŞLEMİ
if (isset($_GET["sil_id"])) {
    $silIndex = (int) $_GET["sil_id"];
    if (isset($satislar[$silIndex])) {
        unset($satislar[$silIndex]);
        $satislar = array_values($satislar); // Dizi sıralamasını düzelt
        file_put_contents($dosya, json_encode($satislar, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    }
    header("Location: admin.php");
    exit;
}

// 2. SİPARİŞ DURUMU GÜNCELLEME İŞLEMİ
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["durum_guncelle"])) {
    $guncelleIndex = (int) $_POST["siparis_id"];
    $yeniDurum = $_POST["yeni_durum"] ?? "Sipariş Alındı";
    if (isset($satislar[$guncelleIndex])) {
        $satislar[$guncelleIndex]["durum"] = $yeniDurum;
        file_put_contents($dosya, json_encode($satislar, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    }
    header("Location: admin.php");
    exit;
}

// Günlük kasa ve ürün bazında satış hesaplama
$gunlukKasa = 0;
$urunSatislari = [];

foreach ($satislar as $satis) {
    if (($satis["tarih"] ?? "") == date("Y-m-d")) {
        $gunlukKasa += (float)($satis["toplam"] ?? 0);
        $urun = $satis["urun"] ?? "";

        if (!isset($urunSatislari[$urun])) {
            $urunSatislari[$urun] = 0;
        }
        $urunSatislari[$urun] += (float)($satis["miktar"] ?? 0);
    }
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Satış Yönetimi | Gemlik Zeytincisi</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .status-form {
            display: flex;
            gap: 6px;
            align-items: center;
        }
        .status-select {
            padding: 6px 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 13px;
            background-color: #fff;
            cursor: pointer;
        }
        .status-btn {
            padding: 6px 10px;
            background-color: #173C32;
            color: #F7F5EF;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .status-btn:hover {
            background-color: #265c4d;
        }
        .delete-btn {
            display: inline-block;
            padding: 6px 10px;
            background-color: #fdecea;
            color: #c0392b;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
        }
        .delete-btn:hover {
            background-color: #c0392b;
            color: #ffffff;
        }
    </style>
</head>

<body>

<main class="admin-container">

    <a href="index.php" class="back-link">
        ← Ana Sayfa
    </a>
    <a href="logout.php" class="logout-button">
        Çıkış Yap
    </a>

    <h1>🫒 Geçmiş Satışlar</h1>

    <p>Gemlik Zeytincisi satış ve sipariş yönetim paneli</p>

    <section class="admin-report">

        <h2>🫒 Günlük Satış Raporu</h2>

        <h3>Günlük Kasa Toplamı</h3>

        <p class="daily-total">
            <?php echo number_format($gunlukKasa, 2, ",", "."); ?> TL
        </p>

        <h3>Ürün Bazında Satışlar</h3>

        <?php if (empty($urunSatislari)) { ?>

            <p>Bugün henüz satış yapılmadı.</p>

        <?php } else { ?>

            <?php foreach ($urunSatislari as $urun => $miktar) { ?>

                <p>
                    <?php echo htmlspecialchars($urun); ?>:
                    <?php echo $miktar; ?>
                    <?php
                    if (str_contains($urun, "Zeytinyağı") && !str_contains($urun, "Sabunu")) {
                        echo "L";
                    } elseif (str_contains($urun, "Ezmesi")) {
                        echo "kavanoz";
                    } elseif (str_contains($urun, "Sabunu")) {
                        echo "adet";
                    } else {
                        echo "kg";
                    }
                    ?>
                </p>

            <?php } ?>

        <?php } ?>

    </section>

    <div class="table-container">

        <table class="sales-table">

            <thead>
                <tr>
                    <th>Tarih</th>
                    <th>Müşteri</th>
                    <th>Ürün</th>
                    <th>Miktar</th>
                    <th>İndirim</th>
                    <th>Ödenen Tutar</th>
                    <th>Sipariş Durumu</th>
                    <th>İşlem</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($satislar)) { ?>

                    <tr>
                        <td colspan="8">
                            Henüz satış kaydı bulunmuyor.
                        </td>
                    </tr>

                <?php } else { ?>

                    <?php foreach (array_reverse($satislar, true) as $gercekIndex => $satis) { ?>

                        <tr>
                            <td>
                                <?php echo htmlspecialchars((string)($satis["tarih"] ?? "")); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars((string)($satis["musteri"] ?? "")); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars((string)($satis["urun"] ?? "")); ?>
                            </td>

                            <td>
                                <?php
                                $miktar = (float)($satis["miktar"] ?? 0);
                                echo htmlspecialchars((string)$miktar);

                                $urunAdi = $satis["urun"] ?? "";

                                if (str_contains($urunAdi, "Zeytinyağı") && !str_contains($urunAdi, "Sabunu")) {
                                    echo " L";
                                } elseif (str_contains($urunAdi, "Ezmesi")) {
                                    echo " kavanoz";
                                } elseif (str_contains($urunAdi, "Sabunu")) {
                                    echo " adet";
                                } else {
                                    echo " kg";
                                }
                                ?>
                            </td>

                            <td>
                                <?php
                                if (isset($satis["indirim"])) {
                                    echo "%" . (int)$satis["indirim"];
                                } else {
                                    echo "Belirtilmemiş";
                                }
                                ?>
                            </td>

                            <td>
                                <?php
                                echo number_format(
                                    (float)($satis["toplam"] ?? 0),
                                    2,
                                    ",",
                                    "."
                                ) . " TL";
                                ?>
                            </td>

                            <td>
                                <?php $mevcutDurum = $satis["durum"] ?? "Sipariş Alındı"; ?>
                                <form action="admin.php" method="POST" class="status-form">
                                    <input type="hidden" name="siparis_id" value="<?php echo $gercekIndex; ?>">
                                    <select name="yeni_durum" class="status-select">
                                        <option value="Sipariş Alındı" <?php if ($mevcutDurum == "Sipariş Alındı") echo "selected"; ?>>🟡 Sipariş Alındı</option>
                                        <option value="Hazırlanıyor" <?php if ($mevcutDurum == "Hazırlanıyor") echo "selected"; ?>>🔵 Hazırlanıyor</option>
                                        <option value="Teslim Edildi" <?php if ($mevcutDurum == "Teslim Edildi") echo "selected"; ?>>🟢 Teslim Edildi</option>
                                    </select>
                                    <button type="submit" name="durum_guncelle" class="status-btn">Kaydet</button>
                                </form>
                            </td>

                            <td>
                                <a href="admin.php?sil_id=<?php echo $gercekIndex; ?>"
                                   onclick="return confirm('Bu siparişi kalıcı olarak silmek istediğinize emin misiniz?');"
                                   class="delete-btn">
                                   🗑️ Sil
                                </a>
                            </td>
                        </tr>

                    <?php } ?>

                <?php } ?>

            </tbody>

        </table>

    </div>

</main>
</body>
</html>
