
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

  echo '
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mesajınız Alındı | Sihirli Fincan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #FFF4EF;
            color: #805B4F;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .success-card {
            background: #FFFFFF;
            max-width: 550px;
            width: 100%;
            padding: 40px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(128, 91, 79, 0.12);
        }

        .success-icon {
            font-size: 55px;
            margin-bottom: 15px;
        }

        h1 {
            margin-bottom: 15px;
            font-size: 27px;
        }

        .description {
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .message-details {
            background: #FFF4EF;
            padding: 20px;
            border-radius: 12px;
            text-align: left;
            margin-bottom: 25px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .message-details p {
            margin-bottom: 10px;
        }

        .back-button {
            display: inline-block;
            background: #805B4F;
            color: white;
            text-decoration: none;
            padding: 13px 25px;
            border-radius: 25px;
            transition: 0.3s;
        }

        .back-button:hover {
            background: #634438;
        }

        @media (max-width: 600px) {
            .success-card {
                padding: 25px 20px;
            }

            h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>
    <div class="success-card">

        <div class="success-icon">☕</div>

        <h1>Mesajınız Başarıyla Alındı!</h1>

        <p class="description">
            Teşekkür ederiz, ' . $ad . '.
            Mesajınız bize ulaştı. Sihirli Fincan ailesi olarak
            bizimle iletişime geçtiğiniz için mutluyuz.
        </p>

        <div class="message-details">
            <h3>Gönderdiğiniz Bilgiler</h3>
            <p><strong>E-posta:</strong> ' . $email . '</p>
            <p><strong>Konu:</strong> ' . $konu . '</p>
            <p><strong>Mesaj:</strong> ' . nl2br($mesaj) . '</p>
        </div>

        <a href="index.html" class="back-button">
            Ana Sayfaya Dön
        </a>

    </div>
</body>
</html>
';

} else {
    echo "Bu sayfaya form üzerinden erişmelisiniz.";
}
?>
