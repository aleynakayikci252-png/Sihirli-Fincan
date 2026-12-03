
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $ad = htmlspecialchars(trim($_POST["name"] ?? ""));
    $email = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
    $konu = htmlspecialchars(trim($_POST["subject"] ?? ""));
    $mesaj = htmlspecialchars(trim($_POST["message"] ?? ""));

    if ($ad == "" || $email == "" || $konu == "" || $mesaj == "") {
        die("Lütfen bütün alanları doldurun.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Lütfen geçerli bir e-posta adresi girin.");
    }

    $kayit = "Ad: $ad\nE-posta: $email\nKonu: $konu\nMesaj: $mesaj\n--------------------\n";

    if (file_put_contents("kayitlar.txt", $kayit, FILE_APPEND | LOCK_EX) === false) {
        die("Mesaj kaydedilemedi.");
    }

    echo "<h2>Mesajınız başarıyla alındı!</h2>";
    echo "<p>Teşekkür ederiz, $ad.</p>";
    echo "<h3>Gönderdiğiniz bilgiler:</h3>";
    echo "<p><strong>E-posta:</strong> $email</p>";
    echo "<p><strong>Konu:</strong> $konu</p>";
    echo "<p><strong>Mesaj:</strong> $mesaj</p>";

} else {
    echo "Bu sayfaya form üzerinden erişmelisiniz.";
}
?>
