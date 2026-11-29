
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hizmetlerimiz | Anka Proje</title>
    <meta name="description" content="Anka Proje mimari tasarım, mimari proje geliştirme ve proje danışmanlığı hizmetleri.">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>
    <div class="container navbar">
        <a href="index.php" class="logo">ANKA PROJE</a>

        <nav>
            <ul class="nav-links">
                <li><a href="index.php">ANA SAYFA</a></li>
                <li><a href="hakkimizda.php">HAKKIMIZDA</a></li>
                <li><a href="hizmetler.php" class="active">HİZMETLER</a></li>
                <li><a href="projeler.php">PROJELER</a></li>
                <li><a href="iletisim.php">İLETİŞİM</a></li>
            </ul>
        </nav>
    </div>
</header>

<main>

    <section class="inner-hero">
        <div class="container">
            <p>ANKA PROJE / HİZMETLERİMİZ</p>
            <h1>Hizmetlerimiz</h1>
            <span>Fikirden projeye, her aşamada özenli ve özgün yaklaşım.</span>
        </div>
    </section>

    <section class="services-intro">
        <div class="container">
            <p class="project-label">UZMANLIK ALANLARIMIZ</p>

            <h2>
                Tasarım, Planlama ve<br>
                Proje Danışmanlığı.
            </h2>

            <p>
                Her projenin kendine özgü ihtiyaçları olduğuna inanıyoruz.
                Bu nedenle tasarım ve danışmanlık süreçlerini
                ihtiyaçlara göre ele alıyor, estetik ve işlevselliği
                bir araya getiren çözümler geliştirmeyi hedefliyoruz.
            </p>
        </div>
    </section>

    <section class="service-detail-section">
        <div class="container">

            <div class="service-detail">
                <div class="service-detail-image">
                    <img src="assets/images/service-1.jpg"
                         alt="Mimari tasarım">
                </div>

                <div class="service-detail-content">
                    <span>01 / MİMARİ TASARIM</span>
                    <h2>Yaşam Alanlarına Özgün Bir Bakış.</h2>
                    <p>
                        Kullanıcı ihtiyaçlarını, mekânsal özellikleri
                        ve estetik beklentileri dikkate alan mimari
                        tasarım yaklaşımları geliştiriyoruz.
                    </p>
                </div>
            </div>

            <div class="service-detail reverse">
                <div class="service-detail-image">
                    <img src="assets/images/service-2.jpg"
                         alt="Mimari proje geliştirme">
                </div>

                <div class="service-detail-content">
                    <span>02 / MİMARİ PROJE GELİŞTİRME</span>
                    <h2>Fikirleri Projeye Dönüştürüyoruz.</h2>
                    <p>
                        Proje ihtiyaçlarını ve tasarım hedeflerini
                        değerlendirerek planlama ve proje geliştirme
                        süreçlerine katkı sağlıyoruz.
                    </p>
                </div>
            </div>

            <div class="service-detail">
                <div class="service-detail-image">
                    <img src="assets/images/service-3.jpg"
                         alt="Proje danışmanlığı">
                </div>

                <div class="service-detail-content">
                    <span>03 / PROJE DANIŞMANLIĞI</span>
                    <h2>Doğru Kararlar, Sağlam Adımlar.</h2>
                    <p>
                        Proje sürecinin farklı aşamalarında ihtiyaçları
                        değerlendiren, planlama ve tasarım kararlarına
                        yönelik danışmanlık yaklaşımı sunuyoruz.
                    </p>
                </div>
            </div>

        </div>
    </section>

    <section class="service-contact">
        <div class="container">
            <p>YENİ BİR PROJENİZ Mİ VAR?</p>
            <h2>Birlikte Hayata Geçirelim.</h2>
            <a href="iletisim.php" class="btn">BİZİMLE İLETİŞİME GEÇİN</a>
        </div>
    </section>

</main>

<footer>
    <div class="container">
        <p>
            © <?php echo date("Y"); ?> Anka Proje.
            Tüm hakları saklıdır.
        </p>
    </div>
</footer>

</body>
</html>
