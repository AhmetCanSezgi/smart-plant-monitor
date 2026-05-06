<?php
session_start();
require("connection.php");
require("functions.php");

$agacAdi = $_POST['agac_adi'];
$agacHabitati = $_POST['kullanilan_su_miktari'];
$agacTohumTipi = $_POST['kullanilan_elektrik_miktari'];
$agacYasamAlani = $_POST['agac_yasam_alani'];
$kullanilanalan = $_POST['kullanilan_alan'];
$kullanilangubre = $_POST['kullanilan_gübre'];
$file = $_FILES["file"];
$uploadDirectory = "uploads/";

$targetFile = $uploadDirectory . basename($file["name"]);

$data = $_FILES["file"];
$code = $data["error"];

if ($code !== UPLOAD_ERR_OK) {
    exit("Upload failed with error code $code.");
}

$src = $data["tmp_name"];

$dest = __DIR__ . "/uploads/" . $data["name"];

if (move_uploaded_file($src, $dest)) {
    $dbDest = "/uploads/" . $data["name"]; // Bu yolu sunucuya bağlı olarak güncellemelisiniz
    $_SESSION["alert"] = "createAgaclarSuccess";
    createAgaclar($conn, $agacAdi, $agacHabitati, $agacTohumTipi, $agacYasamAlani, $kullanilanalan, $kullanilangubre, $dbDest);
} else {
    echo "Resim yükleme hatası: " . $_FILES["file"]["error"];
}
?>
