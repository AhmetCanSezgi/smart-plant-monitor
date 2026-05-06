<?php
session_start();
require("connection.php");
require("functions.php");


$tohumsuzAdi = $_POST['tohumsuz_adi'];
$tohumsuzOzellikler = $_POST['kullanilan_su_miktari'];
$tohumsuzYasamAlani = $_POST['kullanilan_elektrik_miktari'];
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
    $dbDest = "./api/uploads/" . $data["name"];
    $_SESSION["alert"] = "createTohumsuzSuccess";
    createTohumsuz($conn, $tohumsuzAdi, $tohumsuzOzellikler, $tohumsuzYasamAlani, $dbDest);
} else {
    echo "Resim yükleme hatası: " . $_FILES["file"]["error"];
}
