<?php
$trees = getAllAgaclar($conn);
$imgUrl = "./img/no-image.webp";
?>

<div class="container mt-4 py-6">
    <div class="text-center font-bold text-3xl mb-6">AĞAÇLARIMIZ</div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <?php foreach ($trees as $tree) : ?>
            <div class="relative">
                <a href="agaclar?id=<?php echo $tree["id"] ?>" class="flex flex-col justify-around items-center bg-white border border-gray-200 rounded-lg shadow-md md:flex-row md:max-w-xl hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700">
                    <img class="object-cover rounded-t-lg h-60 md:w-60" src="api/<?php echo $tree["resim_yolu"] ?>" alt="">
                    <div class="flex flex-col justify-between p-4 leading-normal text-center">
                        <h5 class="mb-2 text-3xl font-bold tracking-tight text-gray-900 dark:text-white"> <?php echo $tree["agac_adi"] ?> </h5>
                        <p class="mb-3 font-normal text-gray-700 dark:text-gray-400">kullanilan elektrik miktari : <?php echo $tree["kullanilan_elektrik_miktari"] ?></p>
                        <p class="mb-3 font-normal text-gray-700 dark:text-gray-400">kullanilan su miktari : <?php echo $tree["kullanilan_su_miktari"] ?> </p>
                        <p class="mb-3 font-normal text-gray-700 dark:text-gray-400">Yaşam Alanı : <?php echo $tree["agac_yasam_alani"] ?> </p>
                        <p class="mb-3 font-normal text-gray-700 dark:text-gray-400">kullanilan alan : <?php echo $tree["kullanilan_alan"] ?> </p>
                        <p class="mb-3 font-normal text-gray-700 dark:text-gray-400">kullanilan Gübre : <?php echo $tree["kullanilan_gübre"] ?> </p>
                    </div>
                </a>
                <?php if (isset($_SESSION["role"]) && $_SESSION["role"] != "member") : ?>
                    <button class="absolute top-0 right-0 p-2 cursor-pointer" onclick="confirmDelete(<?php echo $tree['id']; ?>)">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-6 w-6 text-red-500">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
    function confirmDelete(treeId) {
        Swal.fire({
            title: 'Emin misiniz?',
            text: "Ağacı silmek istediğinize emin misiniz?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Evet, sil!',
            cancelButtonText: 'İptal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'api/deleteAgaclar.php?id=' + treeId;
            }
        });
    }
</script>
