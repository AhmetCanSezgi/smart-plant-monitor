<?php
  require 'database.php';
  
  //---------------------------------------- POST değerinin boş olmadığını kontrol etme durumu.
  if (!empty($_POST)) {
    //........................................ POST değerlerini takip et
    $id = $_POST['id'];
    $sicaklik = $_POST['temperature'];
    $nem = $_POST['humidity'];
    $dht11_sensor_durumu = $_POST['status_read_sensor_dht11'];
    $led_01 = $_POST['led_01'];
    $led_02 = $_POST['led_02'];
    //........................................
    
    //........................................ Zaman ve tarihi almak.
    date_default_timezone_set("Asia/Jakarta"); // Zaman dilimzinize buradan bakın: https://www.php.net/manual/en/timezones.php
    $saat = date("H:i:s");
    $tarih = date("Y-m-d");
    //........................................
    
    //........................................ Tablodaki verileri güncelleme.
    $pdo = Database::connect();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // replace_with_your_table_name, bu projede 'esp32_table_dht11_leds_update' tablo adını kullanıyorum.
    // Bu tablo, ESP32 tarafından güncellenen DHT11 sensör verilerini depolamak için kullanılır.
    // Bu tablo ayrıca LED'lerin durumunu depolamak için kullanılır, LED'lerin durumu "home.php" sayfasından kontrol edilir.
    // Bu tablo "UPDATE" komutuyla çalıştırılır, bu yüzden bu tablo sadece bir satır içerecektir.
    $sql = "UPDATE esp32_table_dht11_leds_update SET temperature = ?, humidity = ?, status_read_sensor_dht11 = ?, time = ?, date = ? WHERE id = ?";
    $q = $pdo->prepare($sql);
    $q->execute(array($sicaklik, $nem, $dht11_sensor_durumu, $saat, $tarih, $id));
    Database::disconnect();
    //........................................ 
    
    //........................................ Tabloda veri girişi yapma.
    $id_anahtar;
    $kart = $_POST['id'];
    $bos_bulundu = false;
    
    $pdo = Database::connect();
    
    //:::::::: "id" nin kullanımda olup olmadığını kontrol etme süreci.
    while ($bos_bulundu == false) {
      $id_anahtar = rastgele_id_olustur(10);
      // replace_with_your_table_name, bu projede 'esp32_table_dht11_leds_record' tablo adını kullanıyorum.
      // Bu tablo, ESP32 tarafından güncellenen DHT11 sensör verilerini kaydetmek için kullanılır.
      // Bu tablo ayrıca LED'lerin durumunu kaydetmek için kullanılır, LED'lerin durumu "home.php" sayfasından kontrol edilir.
      // Bu tablo "INSERT" komutuyla çalıştırılır, bu yüzden bu tablo birçok satır içerecektir.
      // Bu tabloya veri kaydetmeden ve kaydetmeden önce, oluşturulan "id" nin tabloda kullanılmadığından emin olmak için kontrol edilecektir.
      $sql = 'SELECT * FROM esp32_table_dht11_leds_record WHERE id="' . $id_anahtar . '"';
      $q = $pdo->prepare($sql);
      $q->execute();
      
      if (!$veri = $q->fetch()) {
        $bos_bulundu = true;
      }
    }
    //::::::::
    
    //:::::::: Tabloda veri girişi yapma süreci.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // replace_with_your_table_name, bu projede 'esp32_table_dht11_leds_record' tablo adını kullanıyorum.
    // Bu tablo, ESP32 tarafından güncellenen DHT11 sensör verilerini kaydetmek için kullanılır.
    // Bu tablo ayrıca LED'lerin durumunu kaydetmek için kullanılır, LED'lerin durumu "home.php" sayfasından kontrol edilir.
    // Bu tablo "INSERT" komutuyla çalıştırılır, bu yüzden bu tablo birçok satır içerecektir.
    $sql = "INSERT INTO esp32_table_dht11_leds_record (id, board, temperature, humidity, status_read_sensor_dht11, LED_01, LED_02, time, date) values(?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $q = $pdo->prepare($sql);
    $q->execute(array($id_anahtar, $kart, $sicaklik, $nem, $dht11_sensor_durumu, $led_01, $led_02, $saat, $tarih));
    //::::::::
    
    Database::disconnect();
    //........................................ 
  }
  //---------------------------------------- 
  
  //---------------------------------------- Sayılar ve karakterlere dayalı "id" oluşturma fonksiyonu.
  function rastgele_id_olustur($gucluk = 16) {
    $izinli_karakterler = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $girdi_uzunlugu = strlen($izinli_karakterler);
    $rastgele_dizi = '';
    for ($i = 0; $i < $gucluk; $i++) {
      $rastgele_karakter = $izinli_karakterler[mt_rand(0, $girdi_uzunlugu - 1)];
      $rastgele_dizi .= $rastgele_karakter;
    }
    return $rastgele_dizi;
  }
  //---------------------------------------- 
?>
