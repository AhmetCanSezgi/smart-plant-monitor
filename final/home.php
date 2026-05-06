<!DOCTYPE HTML>
<html>
  <head>
    <title>MYSQL VERİTABANI</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
    <link rel="icon" href="data:,">
    <style>
      html {font-family: Arial; display: inline-block; text-align: center;}
      p {font-size: 1.2rem;}
      h4 {font-size: 0.8rem;}
      body {margin: 0;}
      .topnav {overflow: hidden; background-color: #0c6980; color: white; font-size: 1.2rem;}
      .content {padding: 5px; }
      .card {background-color: white; box-shadow: 0px 0px 10px 1px rgba(140,140,140,.5); border: 1px solid #0c6980; border-radius: 15px;}
      .card.header {background-color: #0c6980; color: white; border-bottom-right-radius: 0px; border-bottom-left-radius: 0px; border-top-right-radius: 12px; border-top-left-radius: 12px;}
      .cards {max-width: 700px; margin: 0 auto; display: grid; grid-gap: 2rem; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));}
      .reading {font-size: 1.3rem;}
      .packet {color: #bebebe;}
      .temperatureColor {color: #fd7e14;}
      .humidityColor {color: #1b78e2;}
      .statusreadColor {color: #702963; font-size:12px;}
      .LEDColor {color: #183153;}
      
      /* ----------------------------------- Anahtar Düğme */
      .switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 24px;
      }

      .switch input {display:none;}

      .sliderTS {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #D3D3D3;
        -webkit-transition: .4s;
        transition: .4s;
        border-radius: 34px;
      }

      .sliderTS:before {
        position: absolute;
        content: "";
        height: 16px;
        width: 16px;
        left: 4px;
        bottom: 4px;
        background-color: #f7f7f7;
        -webkit-transition: .4s;
        transition: .4s;
        border-radius: 50%;
      }

      input:checked + .sliderTS {
        background-color: #00878F;
      }

      input:focus + .sliderTS {
        box-shadow: 0 0 1px #2196F3;
      }

      input:checked + .sliderTS:before {
        -webkit-transform: translateX(26px);
        -ms-transform: translateX(26px);
        transform: translateX(26px);
      }

      .sliderTS:after {
        content:'KAPALI';
        color: white;
        display: block;
        position: absolute;
        transform: translate(-50%,-50%);
        top: 50%;
        left: 70%;
        font-size: 10px;
        font-family: Verdana, sans-serif;
      }

      input:checked + .sliderTS:after {  
        left: 25%;
        content:'AÇIK';
      }

      input:disabled + .sliderTS {  
        opacity: 0.3;
        cursor: not-allowed;
        pointer-events: none;
      }
      /* ----------------------------------- */
    </style>
  </head>
  
  <body>
    <div class="topnav">
      <h3>MYSQL VERİTABANI</h3>
    </div>
    
    <br>
    
    <!-- __ İZLEME VE KONTROL GÖSTERGELERİ ____________________________________________________________________________________________ -->
    <div class="content">
      <div class="cards">
        
        <!-- == İZLEME ======================================================================================== -->
        <div class="card">
          <div class="card header">
            <h3 style="font-size: 1rem;">İZLEME</h3>
          </div>
          
          <!-- ESP32'den gelen nem ve sıcaklık değerlerini gösterir. *** -->
          <h4 class="temperatureColor"><i class="fas fa-thermometer-half"></i> SICAKLIK</h4>
          <p class="temperatureColor"><span class="reading"><span id="ESP32_01_Sicaklik"></span> &deg;C</span></p>
          <h4 class="humidityColor"><i class="fas fa-tint"></i> NEM</h4>
          <p class="humidityColor"><span class="reading"><span id="ESP32_01_Nem"></span> &percnt;</span></p>
          <!-- *********************************************************************** -->
          
          <p class="statusreadColor"><span>DHT11 Sensör Okuma Durumu : </span><span id="ESP32_01_Sensor_Okuma_Durumu"></span></p>
        </div>
        <!-- ======================================================================================================= -->
        
        <!-- == KONTROL ======================================================================================== -->
        <div class="card">
          <div class="card header">
            <h3 style="font-size: 1rem;">KONTROL</h3>
          </div>
          
          <!-- LED'leri kontrol etmek için butonlar. ************************** -->
          <h4 class="LEDColor"><i class="fas fa-lightbulb"></i> LED 1</h4>
          <label class="switch">
            <input type="checkbox" id="ESP32_01_TogLED_01" onclick="AnahtarButonLED_Durumu('ESP32_01_TogLED_01')">
            <div class="sliderTS"></div>
          </label>
          <h4 class="LEDColor"><i class="fas fa-lightbulb"></i> LED 2</h4>
          <label class="switch">
            <input type="checkbox" id="ESP32_01_TogLED_02" onclick="AnahtarButonLED_Durumu('ESP32_01_TogLED_02')">
            <div class="sliderTS"></div>
          </label>
          <!-- *********************************************************************** -->
        </div>  
        <!-- ======================================================================================================= -->
        
      </div>
    </div>
    
    <br>
    
    <div class="content">
      <div class="cards">
        <div class="card header" style="border-radius: 15px;">
            <h3 style="font-size: 0.7rem;">ESP32'DEN EN SON ALINAN VERİ [ <span id="ESP32_01_ELEV"></span> ]</h3>
            <button onclick="window.open('/final/recordtable.php', '_blank');">Kayıt Tablosunu Aç</button>
            <h3 style="font-size: 0.7rem;"></h3>
        </div>
      </div>
    </div>
    <!-- ___________________________________________________________________________________________________________________________________ -->
    
    <script>
      //------------------------------------------------------------
      document.getElementById("ESP32_01_Sicaklik").innerHTML = "NN"; 
      document.getElementById("ESP32_01_Nem").innerHTML = "NN";
      document.getElementById("ESP32_01_Sensor_Okuma_Durumu").innerHTML = "NN";
      document.getElementById("ESP32_01_ELEV").innerHTML = "NN";
      //------------------------------------------------------------
      
      Veri_Getir("esp32_01");
      
      setInterval(zamanlayici, 5000);
      
      //------------------------------------------------------------
      function zamanlayici() {
        Veri_Getir("esp32_01");
      }
      //------------------------------------------------------------
      
      //------------------------------------------------------------
      function Veri_Getir(id) {
        if (window.XMLHttpRequest) {
          // IE7+, Firefox, Chrome, Opera, Safari için kod
          xmlhttp = new XMLHttpRequest();
        } else {
          // IE6, IE5 için kod
          xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
          if (this.readyState == 4 && this.status == 200) {
            const myObj = JSON.parse(this.responseText);
            if (myObj.id == "esp32_01") {
              document.getElementById("ESP32_01_Sicaklik").innerHTML = myObj.temperature;
              document.getElementById("ESP32_01_Nem").innerHTML = myObj.humidity;
              document.getElementById("ESP32_01_Sensor_Okuma_Durumu").innerHTML = myObj.status_read_sensor_dht11;
              document.getElementById("ESP32_01_ELEV").innerHTML = "Saat : " + myObj.ls_time + " | Tarih : " + myObj.ls_date + " (gg-aa-yyyy)";
              if (myObj.LED_01 == "ON") {
                document.getElementById("ESP32_01_TogLED_01").checked = true;
              } else if (myObj.LED_01 == "OFF") {
                document.getElementById("ESP32_01_TogLED_01").checked = false;
              }
              if (myObj.LED_02 == "ON") {
                document.getElementById("ESP32_01_TogLED_02").checked = true;
              } else if (myObj.LED_02 == "OFF") {
                document.getElementById("ESP32_01_TogLED_02").checked = false;
              }
            }
          }
        };
        xmlhttp.open("POST","getdata.php",true);
        xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xmlhttp.send("id="+id);
      }
      //------------------------------------------------------------
      
      //------------------------------------------------------------
      function AnahtarButonLED_Durumu(togbtnid) {
        if (togbtnid == "ESP32_01_TogLED_01") {
          var anahtarbtnkontrol = document.getElementById(togbtnid).checked;
          var anahtarbtnkontrolgonder = "";
          if (anahtarbtnkontrol == true) anahtarbtnkontrolgonder = "ON";
          if (anahtarbtnkontrol == false) anahtarbtnkontrolgonder = "OFF";
          LED_Durum_Guncelle("esp32_01","LED_01",anahtarbtnkontrolgonder);
        }
        if (togbtnid == "ESP32_01_TogLED_02") {
          var anahtarbtnkontrol = document.getElementById(togbtnid).checked;
          var anahtarbtnkontrolgonder = "";
          if (anahtarbtnkontrol == true) anahtarbtnkontrolgonder = "ON";
          if (anahtarbtnkontrol == false) anahtarbtnkontrolgonder = "OFF";
          LED_Durum_Guncelle("esp32_01","LED_02",anahtarbtnkontrolgonder);
        }
      }
      //------------------------------------------------------------
      
      //------------------------------------------------------------
      function LED_Durum_Guncelle(id,lednum,ledstate) {
        if (window.XMLHttpRequest) {
          // IE7+, Firefox, Chrome, Opera, Safari için kod
          xmlhttp = new XMLHttpRequest();
        } else {
          // IE6, IE5 için kod
          xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
          if (this.readyState == 4 && this.status == 200) {
            //document.getElementById("demo").innerHTML = this.responseText;
          }
        }
        xmlhttp.open("POST","updateLEDs.php",true);
        xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xmlhttp.send("id="+id+"&lednum="+lednum+"&ledstate="+ledstate);
      }
      //------------------------------------------------------------
    </script>
  </body>
</html>
