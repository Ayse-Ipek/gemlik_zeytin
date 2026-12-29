<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}
 $dosya = "C:/xampp/zeytin_veri/satislar.json";
$satislar = [];

if (file_exists($dosya)) {
    $veriler = json_decode(file_get_contents($dosya), true);

    if (is_array($veriler)) {
        $satislar = $veriler;
    }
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

    <p>Gemlik Zeytincisi satış kayıtları</p>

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
                <?php echo str_contains($urun, "Zeytinyağı") ? "L" : "kg"; ?>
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
                </tr>
            </thead>

            <tbody>

                <?php if (empty($satislar)) { ?>

                    <tr>
                        <td colspan="6">
                            Henüz satış kaydı bulunmuyor.
                        </td>
                    </tr>

                <?php } else { ?>

                    <?php foreach (array_reverse($satislar) as $satis) { ?>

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

                                if (str_contains($urunAdi, "Zeytinyağı")) {
                                    echo " L";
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
                        </tr>

                    <?php } ?>

                <?php } ?>

            </tbody>

        </table>

    </div>

</main>
</body>
</html>