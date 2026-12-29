<?php
session_start();

$hata = "";

$kayitliHash = '$2y$10$gDUviZixbrr4.l/J9fyc2O9Dw0sOC86n7Gjkfr5rQ.O.1DlvJvo8e';

if (isset($_SESSION["admin"])) {
    header("Location: admin.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $kullanici = trim($_POST["kullanici"] ?? "");
    $sifre = $_POST["sifre"] ?? "";

    if ($kullanici == "AliYilmaz" &&
        password_verify($sifre, $kayitliHash)) {

        session_regenerate_id(true);
        $_SESSION["admin"] = true;

        header("Location: admin.php");
        exit;

    } else {
        $hata = "Kullanıcı adı veya şifre hatalı!";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetici Girişi | Gemlik Zeytincisi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">

    <h1>🫒 Yönetici Girişi</h1>

    <p>Gemlik Zeytincisi Yönetim Paneli</p>
<?php if ($hata != "") { ?>
    <div class="discount-alert">
        <?php echo htmlspecialchars($hata); ?>
    </div>
<?php } ?>

    <form action="login.php" method="POST">

        <div class="form-group">
            <label for="kullanici">Kullanıcı Adı</label>
            <input type="text"
                   id="kullanici"
                   name="kullanici"
                   placeholder="Kullanıcı adınız"
                   required>
        </div>

        <div class="form-group">
            <label for="sifre">Şifre</label>
            <input type="password"
                   id="sifre"
                   name="sifre"
                   placeholder="Şifreniz"
                   required>
        </div>

        <button type="submit" class="sales-button">
            Giriş Yap
        </button>

        <a href="index.php" class="back-home">← Ana Sayfaya Dön</a>

    </form>

</div>

</body>
</html>