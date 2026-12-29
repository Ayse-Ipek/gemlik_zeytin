<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sifre = $_POST["sifre"] ?? "";

    if (strlen($sifre) >= 12) {
        $hash = password_hash($sifre, PASSWORD_DEFAULT);
        echo "<h3>Şifre Hash Değeri:</h3>";
        echo "<textarea rows='4' cols='75' readonly>" .
             htmlspecialchars($hash, ENT_QUOTES, "UTF-8") .
             "</textarea>";
    } else {
        echo "Şifre en az 12 karakter olmalı.";
    }
}
?>

<form method="POST">
    <label>Yönetici şifresi:</label>
    <input type="password" name="sifre" required minlength="12">
    <button type="submit">Hash Oluştur</button>
</form>