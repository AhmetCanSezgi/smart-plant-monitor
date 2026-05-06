<?php
$id = $_GET['id'];
$plant = getTohumsuzlar($conn, $id);
?>

<div class="font-sans antialiased text-gray-900 leading-normal tracking-wider bg-cover" style="background-image:url('https://source.unsplash.com/1L71sPT5XKc');">
    <div class="max-w-4xl flex items-center h-auto lg:h-screen flex-wrap mx-auto my-32 lg:my-0">
        <div id="profile" class="w-full lg:w-3/5 rounded-lg lg:rounded-l-lg lg:rounded-r-none shadow-2xl bg-white opacity-75 mx-6 lg:mx-0">
            <div class="p-4 md:p-12 text-center lg:text-left">
                <div class="block lg:hidden rounded-full shadow-xl mx-auto h-48 w-48 bg-cover bg-center" style="background-image: url('<?php echo $plant["image"] ?>')"></div>

                <h1 class="text-3xl font-bold pt-8 lg:pt-0"> <?php echo $plant["tohumsuz_adi"] ?></h1>
                <div class="mx-auto lg:mx-0 w-4/5 pt-3 border-b-2 border-green-500 opacity-25"></div>
                <p class="pt-4 text-base font-bold flex items-center justify-center lg:justify-start">
                    kullanilan su miktari : <?php echo $plant["kullanilan_su_miktari"] ?>
                </p>
                <p class="pt-2 text-gray-600 text-xs lg:text-sm flex items-center justify-center lg:justify-start">
                    kullanilan elektrik miktari : <?php echo $plant["kullanilan_elektrik_miktari"] ?>
                </p>
                <form action="tohumsuz_bitkiler" class="pt-12 pb-8">
                    <button id="bitkilereDonBtn" class="bg-green-700 hover:bg-green-900 text-white font-bold py-2 px-4 rounded-full">
                        Bitkilere Dön
                    </button>
                </form>
                <form action="javascript:void(0)" class="pt-2">
                    <button onclick="startTimer()" id="sureTutBtn" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full">
                        Süre Tut
                    </button>
                </form>
            </div>
        </div>

        <div class="w-full lg:w-2/5">
            <img src="<?php echo $plant["resim_yolu"] ?>" class="rounded-none lg:rounded-lg shadow-2xl hidden lg:block">
        </div>
    </div>
</div>

<script>
    var startTime; // Başlangıç zamanını saklamak için değişken
    var timerRunning = false; // Timer'ın çalışıp çalışmadığını izlemek için değişken

    function startTimer() {
        if (!timerRunning) {
            startTime = new Date().getTime(); // Başlangıç zamanını al
            timerRunning = true; // Timer başladı olarak işaretle
            document.getElementById("sureTutBtn").innerText = "Süreyi Durdur"; // Buton metnini güncelle
            updateTimer(); // Zamanı güncellemek için fonksiyonu çağır
        } else {
            timerRunning = false; // Timer durdu olarak işaretle
            document.getElementById("sureTutBtn").innerText = "Süreyi Başlat"; // Buton metnini güncelle
        }
    }

    function updateTimer() {
        if (timerRunning) {
            var currentTime = new Date().getTime(); // Şu anki zamanı al
            var elapsedTime = currentTime - startTime; // Geçen süreyi hesapla

            var hours = Math.floor(elapsedTime / (1000 * 60 * 60)); // Saatleri hesapla
            var minutes = Math.floor((elapsedTime % (1000 * 60 * 60)) / (1000 * 60)); // Dakikaları hesapla
            var seconds = Math.floor((elapsedTime % (1000 * 60)) / 1000); // Saniyeleri hesapla

            // Zamanı göster
            document.getElementById("timerDisplay").innerHTML = "Geçen süre: " + hours + " saat " + minutes + " dakika " + seconds + " saniye";

            setTimeout(updateTimer, 1000); // Her saniye güncelle
        }
    }
</script>
