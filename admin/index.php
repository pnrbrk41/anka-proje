
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli | Anka Proje</title>

    <link rel="stylesheet" href="admin.css">
</head>

<body>

<div class="admin-layout">

    <aside class="sidebar">

        <div class="brand">
            <h2>ANKA PROJE</h2>
            <span>YÖNETİM PANELİ</span>
        </div>

        <div class="menu-title">GENEL</div>

        <a href="index.php" class="active">Genel Bakış</a>

        <div class="menu-title">İÇERİK YÖNETİMİ</div>

        <a href="#">Projeler</a>
        <a href="#">Yeni Proje Ekle</a>
        <a href="#">Hakkımızda</a>
        <a href="#">Hizmetler</a>
        <a href="#">İletişim Bilgileri</a>

        <a href="logout.php" class="logout-link">Çıkış Yap</a>

    </aside>

    <main class="main-content">

        <div class="topbar">
            <h1>Genel Bakış</h1>

            <div class="admin-user">
                Yönetici:
                <?php echo htmlspecialchars($_SESSION["admin_username"]); ?>
            </div>
        </div>

        <div class="welcome">
            <h2>Hoş geldiniz!</h2>
            <p>Anka Proje web sitesi yönetim paneline hoş geldiniz.</p>
        </div>

        <div class="dashboard-grid">

            <div class="dashboard-card">
                <span>01 / PROJE YÖNETİMİ</span>
                <h3>Projeler</h3>
                <p>Mevcut projelerinizi görüntüleyin, düzenleyin ve yayınlayın.</p>
                <a href="#">Projeleri Yönet →</a>
            </div>

            <div class="dashboard-card">
                <span>02 / KURUMSAL</span>
                <h3>Hakkımızda</h3>
                <p>Firma tanıtım metinlerini ve kurumsal bilgileri düzenleyin.</p>
                <a href="#">İçeriği Düzenle →</a>
            </div>

            <div class="dashboard-card">
                <span>03 / HİZMETLER</span>
                <h3>Hizmetlerimiz</h3>
                <p>Sunulan mimarlık ve proje danışmanlığı hizmetlerini yönetin.</p>
                <a href="#">Hizmetleri Yönet →</a>
            </div>

            <div class="dashboard-card">
                <span>04 / İLETİŞİM</span>
                <h3>İletişim Bilgileri</h3>
                <p>Telefon, e-posta ve adres bilgilerini güncelleyin.</p>
                <a href="#">Bilgileri Düzenle →</a>
            </div>

        </div>

    </main>

</div>

</body>
</html>
