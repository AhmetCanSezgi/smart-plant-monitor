<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="./css/carousel.css" rel="stylesheet">
    <link href="./dist/output.css" rel="stylesheet">
    <?php require("./components/cdn.php"); ?>

</head>

<body>
    <?php
        require("./api/functions.php");
        require("./api/connection.php");
        require("./components/navbar.php");
    ?>
    <div>
        <?php
        if (isset($_GET['page'])) {
            $page = $_GET['page'];
            switch ($page) {
                case 'anasayfa':
                    require './pages/homepage.php';
                    require("./components/footer.php");
                    break;
                case 'iletisim':
                    require './pages/contact.php';
                    require("./components/footer.php");
                    break;
                case 'mesajlar':
                    require './pages/messages.php';
                    require("./components/footer.php");
                    break;
                case 'giris':
                    require './pages/login.php';
                    break;
                case 'kayit':
                    require './pages/register.php';
                    break;
                case 'kullanicilar':
                    require './pages/users.php';
                    require("./components/footer.php");
                    break;
                case 'agaclar':
                    if (isset($_GET['id'])) {
                        $treeId = $_GET['id'];
                        require './pages/treeProfile.php'; // Ağaç profili sayfasını yükle
                    } else {
                        require './pages/trees.php'; // Ağaçlar sayfasını yükle
                    }
                    require("./components/footer.php");
                    break;
                    case 'buton':
                        if (isset($_GET['id'])) {
                            $treeId = $_GET['id'];
                            require './final/home.php'; // Ağaç profili sayfasını yükle
                        } else {
                            require './final/home.php'; // Ağaçlar sayfasını yükle
                        }
                        require("./components/footer.php");
                        break;
                case 'agac_ekle':
                    require './pages/createTree.php';
                    break;
                case 'cicekli_bitkiler':
                    if (isset($_GET['id'])) {
                        $floweringPlantId = $_GET['id'];
                        require './pages/floweringPlantProfile.php'; // Çiçekli bitki profili sayfasını yükle
                    } else {
                        require './pages/floweringPlants.php'; // Çiçekli bitkiler sayfasını yükle
                    }
                    require("./components/footer.php");
                    break;
                case 'ciceklibitkiekle':
                    require './pages/createFloweringPlants.php';
                    break;
                case 'tohumsuz_bitkiler':
                    if (isset($_GET['id'])) {
                        $seedlessPlantId = $_GET['id'];
                        require './pages/seedlessPlantProfile.php'; // Tohumsuz bitki profili sayfasını yükle
                    } else {
                        require './pages/seedlessPlants.php'; // Tohumsuz bitkiler sayfasını yükle
                    }
                    require("./components/footer.php");
                    break;
                case 'tohumsuzbitkiekle':
                    require './pages/createSeedlessPlant.php';
                    break;
                case 'calilar':
                    if (isset($_GET['id'])) {
                        $shrubId = $_GET['id'];
                        require './pages/shrubProfile.php'; // Çalı profili sayfasını yükle
                    } else {
                        require './pages/shrubs.php'; // Çalılar sayfasını yükle
                    }
                    require("./components/footer.php");
                    break;
                case 'caliekle':
                    require './pages/createShrub.php';
                    break;
                case 'otsu_bitkiler':
                    if (isset($_GET['id'])) {
                        $herbId = $_GET['id'];
                        require './pages/herbProfile.php'; // Otsu bitki profili sayfasını yükle
                    } else {
                        require './pages/herbs.php'; // Otsu bitkiler sayfasını yükle
                    }
                    require("./components/footer.php");
                    break;
                case 'otsubitkiekle':
                    require './pages/createHerb.php';
                    break;
                default:
                    require './pages/nopage.php';
                    break;
            }
        } else {
            // Varsayılan olarak ana sayfayı yükle
            require './pages/homepage.php';
            require("./components/footer.php");
        }
        ?>
    </div>

    <?php if (isset($_SESSION["alert"]) && $_SESSION["alert"] == "passwordSuccess") : ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Giriş Başarılı',
                text: 'Giriş Başarılı',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    <?php elseif (isset($_SESSION["alert"]) && $_SESSION["alert"] == "loginError") : ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Giriş Başarısız',
                text: 'Kullanıcı bilgileriniz hatalı',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    <?php endif; ?>
    <?php if (isset($_SESSION["alert"]) && $_SESSION["alert"] == "registerSuccess") : ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Kayıt Başarılı',
                text: 'Kayıt Başarılı',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    <?php elseif (isset($_SESSION["alert"]) && $_SESSION["alert"] == "registerError") : ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Kayıt Başarısız',
                text: 'Kayıt Başarısız',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    <?php elseif (isset($_SESSION["alert"]) && $_SESSION["alert"] == "passwordNotMatch") : ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Şifreler Eşleşmiyor',
                text: 'Şifreler Eşleşmiyor',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    <?php elseif (isset($_SESSION["alert"]) && $_SESSION["alert"] == "passwordLengthError") : ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Şifre 6 Karakterden Kısa',
                text: 'Şifre 6 Karakterden Kısa',
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    <?php endif; ?>

    <?php unset($_SESSION["alert"]); ?>

</body>

</html>
