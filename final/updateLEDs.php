<?php
  require 'database.php';
  
  //---------------------------------------- POST değerinin boş olmadığını kontrol etme durumu.
  if (!empty($_POST)) {
    //........................................ POST değerlerini takip et
    $id = $_POST['id'];
    $ledNumarasi = $_POST['lednum'];
    $ledDurumu = $_POST['ledstate'];
    //........................................ 
    
    //........................................ 
    $pdo = Database::connect();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // replace_with_your_table_name, bu projede 'esp32_table_dht11_leds_update' tablo adını kullanıyorum.
    // Bu tablo, ESP32 tarafından güncellenen DHT11 sensör verilerini depolamak için kullanılır.
    // Bu tablo ayrıca LED'lerin durumunu depolamak için kullanılır, LED'lerin durumu "home.php" sayfasından kontrol edilir.
    // Verileri depolamak için, bu tablo "UPDATE" komutuyla çalışır, bu nedenle bu tablo yalnızca bir satır içerir.
    $sql = "UPDATE esp32_table_dht11_leds_update SET " . $ledNumarasi . " = ? WHERE id = ?";
    $q = $pdo->prepare($sql);
    $q->execute(array($ledDurumu, $id));
    Database::disconnect();
    //........................................ 
  }
  //---------------------------------------- 
?>
