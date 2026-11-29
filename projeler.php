
<?php
require_once "db.php";

$stmt = $db->prepare("
    SELECT *
    FROM projects
    WHERE is_active = 1
    ORDER BY sort_order ASC, id DESC
");

$stmt->execute();
$projects = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Projelerimiz | Anka Proje</title>
    <meta name="description" content="Anka Proje mimari tasarım, mimari proje geliştirme ve proje danışmanlığı hizmetleri.">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="projects-page">

<header>
    <div class="container navbar">
        <a href="index.php" class="logo">ANKA PROJE</a>

        <nav>
            <ul class="nav-links">
                <li><a href="index.php">ANA SAYFA</a></li>
                <li><a href="hakkimizda.php">HAKKIMIZDA</a></li>
                <li><a href="hizmetler.php">HİZMETLER</a></li>
                <li><a href="projeler.php" class="active">PROJELER</a></li>
                <li><a href="iletisim.php">İLETİŞİM</a></li>
            </ul>
        </nav>
    </div>
</header>

<main>

    <!-- PORTFOLIO HERO -->
    <section class="inner-hero">

        <div class="inner-hero-content">

            <div class="inner-hero-line">
                <span></span>
                ANKA PROJE / PORTFOLYO
            </div>

            <h1>
                Tasarımın
                <em>Hayata Dönüştüğü</em>
                Projeler.
            </h1>

            <p>
                Her mekânın kendine özgü bir hikâyesi vardır.
                Biz bu hikâyeleri estetik, işlevsellik ve
                özgün tasarımla şekillendiriyoruz.
            </p>

            <a href="#proje-galerisi" class="projects-discover">
                PROJELERİ KEŞFEDİN
                <span>↓</span>
            </a>

        </div>

        <div class="inner-hero-bottom">
            <span>01 — PORTFOLYO</span>
            <span>MİMARLIK · TASARIM · PROJE</span>
        </div>

    </section>


    <!-- PROJE GALERİSİ -->
    <section class="projects-section" id="proje-galerisi">

        <div class="projects-heading">

            <div>
                <span class="projects-section-label">
                    SEÇİLMİŞ ÇALIŞMALAR
                </span>

                <h2>Projelerimiz</h2>
            </div>

            <p>
                Fikirden uygulamaya, her aşamasında özenle
                ele alınmış tasarım yaklaşımlarımız.
            </p>

        </div>

        <div class="projects-grid">

            <?php if (!empty($projects)): ?>

                <?php foreach ($projects as $index => $project): ?>

                    <a href="proje-detay.php?id=<?php echo (int)$project['id']; ?>"
                       class="portfolio-card">

                        <div class="portfolio-image">

                            <img
                                src="<?php echo htmlspecialchars($project['cover_image'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                alt="<?php echo htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8'); ?>"
                            >

                            <div class="portfolio-overlay">

                                <span>
                                    <?php echo str_pad($index + 1, 2, '0', STR_PAD_LEFT); ?>
                                    /
                                    <?php echo htmlspecialchars($project['category'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                </span>

                                <h3>
                                    <?php echo htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8'); ?>
                                </h3>

                                <p>
                                    <?php echo htmlspecialchars($project['short_description'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                </p>

                            </div>

                        </div>

                    </a>

                <?php endforeach; ?>

            <?php else: ?>

                <p>Henüz yayınlanmış bir proje bulunmuyor.</p>

            <?php endif; ?>

        </div>

    </section>


    <!-- İLETİŞİM ÇAĞRISI -->
    <section class="service-contact">
        <div class="container">
            <p>YENİ BİR PROJENİZ Mİ VAR?</p>
            <h2>Birlikte Hayata Geçirelim.</h2>
            <a href="iletisim.php" class="btn">
                BİZİMLE İLETİŞİME GEÇİN
            </a>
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
