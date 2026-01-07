<?php
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

$name    = htmlspecialchars($_POST["name"]);
$email   = htmlspecialchars($_POST["email"]);
$nohp    = htmlspecialchars($_POST["nohp"]);
$message = htmlspecialchars($_POST["message"]);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Submit</title>
</head>
<body>

<h2>Data Berhasil Dikirim</h2>

<p><b>Nama:</b> <?= $name ?></p>
<p><b>Email:</b> <?= $email ?></p>
<p><b>No HP:</b> <?= $nohp ?></p>
<p><b>Pesan:</b> <?= $message ?></p>

<hr>

<a href="api.php">Lihat Data (JSON API)</a>

</body>
</html>
