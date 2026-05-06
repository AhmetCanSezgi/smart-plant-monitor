<?php
function getLogin($conn, $username)
{
    $query = $conn->prepare("SELECT * FROM users WHERE username=:username");
    $query->bindParam(":username", $username);
    if ($query->execute()) {
        return $query->fetch(PDO::FETCH_ASSOC);
    } else {
        return false;
    }
}

function registerUser($conn, $username, $password, $confirmPassword, $fullName, $email, $phoneNumber, $role)
{
    if ($password !== $confirmPassword) {
        header("Location: /proje/kayit");
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    $query = "INSERT INTO users (username, password, fullname, email, phone_number, role) VALUES (?, ?, ?, ?, ?, ?)";

    try {
        $stmt = $conn->prepare($query);
        $stmt->bindParam(1, $username);
        $stmt->bindParam(2, $hashedPassword);
        $stmt->bindParam(3, $fullName);
        $stmt->bindParam(4, $email);
        $stmt->bindParam(5, $phoneNumber);
        $stmt->bindParam(6, $role);
        $stmt->execute();
        header("Location: /proje/giris");
        exit();
    } catch (PDOException $e) {
        print_r("Hata oluştu" . $e);
        header("Location: /proje/kayit");
        exit();
    }
}

function createContact($conn, $name, $email, $message)
{
    $query = "INSERT INTO contact (name, email, message) VALUES (?, ?, ?)";
    try {
        $stmt = $conn->prepare($query);
        $stmt->bindParam(1, $name);
        $stmt->bindParam(2, $email);
        $stmt->bindParam(3, $message);
        $stmt->execute();
        header("Location: /proje/anasayfa");
        exit();
    } catch (PDOException $e) {
        print_r("Hata oluştu" . $e);
        header("Location: /proje/iletisim");
        exit();
    }
}
function getAllMessages($conn)
{
    $query = $conn->prepare("SELECT * FROM contact ORDER BY created_at DESC");
    if ($query->execute()) {
        return $query->fetchAll(PDO::FETCH_ASSOC);
    } else {
        return false;
    }
}
function getAllUsers($conn)
{
    $query = $conn->prepare("SELECT * FROM users");
    if ($query->execute()) {
        return $query->fetchAll(PDO::FETCH_ASSOC);
    } else {
        return false;
    }                           
}

function updateUserRole($conn, $id, $role)
{
    $query = "UPDATE users SET role = ? WHERE id = ?";
    try {
        $stmt = $conn->prepare($query);
        $stmt->bindParam(1, $role);
        $stmt->bindParam(2, $id);
        $stmt->execute();
    } catch (PDOException $e) {
        print_r("Hata oluştu" . $e);
        header("Location: /proje/anasayfa");
    }
}

function createAgaclar($conn, $ad, $habitat, $tohum_tipi, $yasam_alani,$kullanilan_alan,$kullanilan_gubre, $image)
{
    $query = "INSERT INTO agaclar (agac_adi, kullanilan_su_miktari, kullanilan_elektrik_miktari, agac_yasam_alani, kullanilan_alan, kullanilan_gübre, resim_yolu) VALUES (?, ?, ?, ?, ?, ?, ?)";
    try {
        $stmt = $conn->prepare($query);
        $stmt->bindParam(1, $ad);
        $stmt->bindParam(2, $habitat);
        $stmt->bindParam(3, $tohum_tipi);
        $stmt->bindParam(4, $yasam_alani);
        $stmt->bindParam(5, $kullanilan_alan);
        $stmt->bindParam(6, $kullanilan_gubre);
        $stmt->bindParam(7, $image);
        $stmt->execute();
        header("Location: /proje/agaclar");
    } catch (PDOException $e) {
        print_r("Hata oluştu" . $e);
        header("Location: /proje/agac_ekle");
    }
}

function deleteAgaclar($conn, $id)
{
    $query = "DELETE FROM agaclar WHERE id = ?";
    try {
        $stmt = $conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        header("Location: /proje/agaclar");
    } catch (PDOException $e) {
        print_r("Hata oluştu" . $e);
        header("Location: /proje/agaclar");
    }
}

function createCalilar($conn, $ad, $familya, $yetenek, $yasam_alani,$image)
{
    $query = "INSERT INTO calilar (cali_adi, Kullanilan_su_miktari, Kullanilan_elektrik_miktari,cali_yasam_alani,resim_yolu) VALUES (?, ?, ?, ?,?)";
    try {
        $stmt = $conn->prepare($query);
        $stmt->bindParam(1, $ad);
        $stmt->bindParam(2, $familya);
        $stmt->bindParam(3, $yetenek);
        $stmt->bindParam(4, $yasam_alani);
        $stmt->bindParam(5, $image);

        $stmt->execute();
        header("Location: /proje/calilar");
    } catch (PDOException $e) {
        print_r("Hata oluştu" . $e);
        header("Location: /proje/caliekle");
    }
}

function deleteCalilar($conn, $id)
{
    $query = "DELETE FROM calilar WHERE id = ?";
    try {
        $stmt = $conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        header("Location: /proje/calilar");
    } catch (PDOException $e) {
        print_r("Hata oluştu" . $e);
        header("Location: /proje/calilar");
    }
}

function createCicekli($conn, $ad, $renk, $kok, $yasam_alani,$image)
{
    $query = "INSERT INTO cicekli (ad, Kullanilan_su_miktari, Kullanilan_elektrik_miktari, yasam_alani,resim_yolu) VALUES (?, ?, ?, ?,?)";
    try {
        $stmt = $conn->prepare($query);
        $stmt->bindParam(1, $ad);
        $stmt->bindParam(2, $renk);
        $stmt->bindParam(3, $kok);
        $stmt->bindParam(4, $yasam_alani);
        $stmt->bindParam(5, $image);

        $stmt->execute();
        header("Location: /proje/cicekli_bitkiler");
    } catch (PDOException $e) {
        print_r("Hata oluştu" . $e);
        header("Location: /proje/ciceklibitkiekle");
    }
}

function deleteCicekli($conn, $id)
{
    $query = "DELETE FROM cicekli WHERE id = ?";
    try {
        $stmt = $conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        header("Location: /proje/cicekli_bitkiler");
    } catch (PDOException $e) {
        print_r("Hata oluştu" . $e);
        header("Location: /proje/cicekli_bitkiler");
    }
}

function createOtsu($conn, $ad, $ozellikler, $yetistigi_yerler, $yasam_alani,$image)
{
    $query = "INSERT INTO otsu (otsu_adi, Kullanilan_su_miktari, Kullanilan_elektrik_miktari,otsu_yasam_alani, resim_yolu) VALUES (?, ?, ?, ?,?)";
    try {
        $stmt = $conn->prepare($query);
        $stmt->bindParam(1, $ad);
        $stmt->bindParam(2, $ozellikler);
        $stmt->bindParam(3, $yetistigi_yerler);
        $stmt->bindParam(4, $yasam_alani);
        $stmt->bindParam(5, $image);

        $stmt->execute();
        header("Location: /proje/otsu_bitkiler");
    } catch (PDOException $e) {
        print_r("Hata oluştu" . $e);
        header("Location: /proje/otsubitkiekle");
    }
}

function deleteOtsu($conn, $id)
{
    $query = "DELETE FROM otsu WHERE id = ?";
    try {
        $stmt = $conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        header("Location: /proje/otsu");
    } catch (PDOException $e) {
        print_r("Hata oluştu" . $e);
        header("Location: /proje/otsu");
    }
}

function createTohumsuz($conn, $ad, $ozellikler, $yasam_alani,$image)
{
    $query = "INSERT INTO tohumsuz (tohumsuz_adi, kullanilan_su_miktari,kullanilan_elektrik_miktari,resim_yolu) VALUES (?, ?, ?,?)";
    try {
        $stmt = $conn->prepare($query);
        $stmt->bindParam(1, $ad);
        $stmt->bindParam(2, $ozellikler);
        $stmt->bindParam(3, $yasam_alani);
        $stmt->bindParam(4, $image);

        $stmt->execute();
        header("Location: /proje/tohumsuz_bitkiler");
    } catch (PDOException $e) {
        print_r("Hata oluştu" . $e);
        header("Location: /proje/tohumsuzbitkiekle");
    }
}

function deleteTohumsuz($conn, $id)
{
    $query = "DELETE FROM tohumsuz WHERE id = ?";
    try {
        $stmt = $conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        header("Location: /proje/tohumsuz");
    } catch (PDOException $e) {
        print_r("Hata oluştu" . $e);
        header("Location: /proje/tohumsuz");
    }
}

function getAllAgaclar($conn)
{
    $query = $conn->prepare("SELECT * FROM agaclar");
    if ($query->execute()) {
        return $query->fetchAll(PDO::FETCH_ASSOC);
    } else {
        return false;
    }
}

function getAllCalilar($conn)
{
    $query = $conn->prepare("SELECT * FROM calilar");
    if ($query->execute()) {
        return $query->fetchAll(PDO::FETCH_ASSOC);
    } else {
        return false;
    }
}

function getAllCicekliler($conn)
{
    $query = $conn->prepare("SELECT * FROM cicekli");
    if ($query->execute()) {
        return $query->fetchAll(PDO::FETCH_ASSOC);
    } else {
        return false;
    }
}

function getAllOtsular($conn)
{
    $query = $conn->prepare("SELECT * FROM otsu");
    if ($query->execute()) {
        return $query->fetchAll(PDO::FETCH_ASSOC);
    } else {
        return false;
    }
}

function getAllTohumsuzlar($conn)
{
    $query = $conn->prepare("SELECT * FROM tohumsuz");
    if ($query->execute()) {
        return $query->fetchAll(PDO::FETCH_ASSOC);
    } else {
        return false;
    }
}

function getAgac($conn, $id)
{
    $query = $conn->prepare("SELECT * FROM agaclar WHERE id=:id");
    $query->bindParam(":id", $id);
    if ($query->execute()) {
        return $query->fetch(PDO::FETCH_ASSOC);
    } else {
        return false;
    }
}

function getTohumsuzlar($conn, $id)
{
    $query = $conn->prepare("SELECT * FROM tohumsuz WHERE id=:id");
    $query->bindParam(":id", $id);
    if ($query->execute()) {
        return $query->fetch(PDO::FETCH_ASSOC);
    } else {
        return false;
    }
}

function getShrub($conn, $id)
{
    $query = $conn->prepare("SELECT * FROM calilar WHERE id=:id");
    $query->bindParam(":id", $id);
    if ($query->execute()) {
        return $query->fetch(PDO::FETCH_ASSOC);
    } else {
        return false;
    }
}

function getFloweringPlant($conn, $id)
{
    $query = $conn->prepare("SELECT * FROM cicekli WHERE id=:id");
    $query->bindParam(":id", $id);
    if ($query->execute()) {
        return $query->fetch(PDO::FETCH_ASSOC);
    } else {
        return false;
    }
}

function getHerb($conn, $id)
{
    $query = $conn->prepare("SELECT * FROM otsu WHERE id=:id");
    $query->bindParam(":id", $id);
    if ($query->execute()) {
        return $query->fetch(PDO::FETCH_ASSOC);
    } else {
        return false;
    }
}
