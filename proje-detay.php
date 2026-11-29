
<?php
require_once "db.php";

// URL üzerinden gelen proje ID'sini al
$projectId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$projectId) {
    http_response_code(404);
    exit("Geçersiz proje bağlantısı.");
}

// Projeyi veritabanından getir
$stmt = $db->prepare("
    SELECT *
    FROM projects
    WHERE id = :id AND is_active = 1
    LIMIT 1
");

$stmt->execute(['id' => $projectId]);
$project = $stmt->fetch();

if (!$project) {
    http_response_code(404);
    exit("Proje bulunamadı veya yayından kaldırılmış.");
}

// Projeye ait galeri görsellerini getir
$imageStmt = $db->prepare("
    SELECT *
    FROM project_images
    WHERE project_id = :project_id
    ORDER BY sort_order ASC, id ASC
");

$imageStmt->execute(['project_id' => $projectId]);
$images = $imageStmt->fetchAll();

// Güvenli HTML çıktısı
function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$title = e($project['title']);
$category = e($project['category']);
$location = e($project['location']);
$year = e($project['project_year']);
$area = e($project['project_area']);
$cover = e($project['cover_image']);
$descriptionTitle = e($project['description_title']);
$description = e($project['description']);

?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $title; ?> | Anka Proje</title>

    <meta name="description"
          content="<?php echo e($project['short_description']); ?>">

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="project-detail-page">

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

    <!-- PROJE HERO -->
    <section class="detail-hero">
        <div class="detail-hero-content">

            <div class="detail-breadcrumb">
                <a href="index.php">ANA SAYFA</a>
                <span>/</span>
                <a href="projeler.php">PROJELER</a>
                <span>/</span>
                <span><?php echo $title; ?></span>
            </div>

            <div class="detail-title">
                <span class="detail-category">
                    <?php echo $category; ?>
                </span>

                <h1><?php echo $title; ?></h1>
            </div>

        </div>
    </section>

    <!-- PROJE KAPAK GÖRSELİ -->
    <section class="detail-cover">
        <img
            src="<?php echo $cover; ?>"
            alt="<?php echo $title; ?> mimari tasarımı"
        >
    </section>

    <!-- PROJE BİLGİLERİ -->
    <section class="detail-info-section">
        <div class="container">

            <div class="detail-info-grid">

                <div>
                    <span>PROJE TÜRÜ</span>
                    <h3><?php echo $category; ?></h3>
                </div>

                <div>
                    <span>KONUM</span>
                    <h3><?php echo $location; ?></h3>
                </div>

                <div>
                    <span>PROJE YILI</span>
                    <h3><?php echo $year; ?></h3>
                </div>

                <div>
                    <span>PROJE ALANI</span>
                    <h3><?php echo $area; ?></h3>
                </div>

            </div>

        </div>
    </section>

    <!-- PROJE AÇIKLAMASI -->
    <section class="detail-description">
        <div class="container">

            <div class="detail-description-grid">

                <div class="detail-description-title">
                    <span>PROJE HİKÂYESİ</span>
                    <h2><?php echo $descriptionTitle; ?></h2>
                </div>

                <div class="detail-description-text">
                    <p>
                        <?php echo nl2br($description); ?>
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- PROJE GALERİSİ -->
    <section class="detail-gallery-section">
        <div class="container">

            <div class="detail-gallery-heading">
                <span>GÖRSEL KOLEKSİYONU</span>
                <h2>Projeden Kareler</h2>
            </div>

            <div class="detail-gallery">

                <?php if (!empty($images)): ?>

                    <?php foreach ($images as $image): ?>

                        <div class="detail-gallery-item">
                            <img
                                src="<?php echo e($image['image_path']); ?>"
                                alt="<?php echo e($image['alt_text'] ?: $project['title']); ?>"
                            >
                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="detail-gallery-item">
                        <img
                            src="<?php echo $cover; ?>"
                            alt="<?php echo $title; ?>"
                        >
                    </div>

                <?php endif; ?>

            </div>

        </div>
    </section>

    <!-- PROJELERE DÖNÜŞ -->
    <section class="detail-back">
        <div class="container">
            <a href="projeler.php">
                <i class="bi bi-arrow-left"></i>
                TÜM PROJELERE DÖN
            </a>
        </div>
    </section>

    <!-- İLETİŞİM -->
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
