
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>İletişim | Anka Proje</title>
    <meta name="description" content="Anka Proje mimarlık ve proje danışmanlığı iletişim sayfası.">

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        
/* =================================
   ANKA PROJE - CONTACT PAGE
================================= */

.contact-page {
    background: #F8F5F1;
}

/* HERO */

.contact-page .contact-hero {
    position: relative;
    min-height: 570px;
    display: flex;
    align-items: center;
    padding: 150px 0 100px;
    overflow: hidden;
    color: #fff;
    background-color: #3D1423;
    background-image:
        linear-gradient(
            90deg,
            rgba(48, 12, 27, .97) 0%,
            rgba(48, 12, 27, .86) 48%,
            rgba(48, 12, 27, .30) 100%
        ),
        url("../images/apartman.png");
    background-size: cover;
    background-position: center 45%;
}

.contact-page .contact-hero .container {
    position: relative;
    z-index: 2;
}

.contact-page .contact-hero .subtitle {
    display: inline-flex;
    align-items: center;
    gap: 13px;
    color: #D8B77A;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 3px;
}

.contact-page .contact-hero .subtitle::before {
    content: "";
    width: 32px;
    height: 2px;
    background: #D8B77A;
}

.contact-page .contact-hero h1 {
    max-width: 750px;
    color: #fff;
    font-family: Georgia, serif;
    font-size: clamp(42px, 5.5vw, 76px);
    line-height: 1.08;
    font-weight: normal;
    letter-spacing: -1.5px;
    margin: 28px 0;
}

.contact-page .contact-hero h1 span {
    color: #D8B77A;
}

.contact-page .contact-hero p {
    max-width: 550px;
    color: rgba(255,255,255,.82);
    font-size: 15px;
    line-height: 1.9;
}

/* CONTACT CONTENT */

.contact-page .contact-section {
    padding: 110px 0;
    background: #F8F5F1;
}

.contact-page .contact-grid {
    display: grid;
    grid-template-columns: .85fr 1.15fr;
    gap: 75px;
    align-items: start;
}

/* LEFT INFORMATION */

.contact-page .contact-info {
    padding-top: 15px;
}

.contact-page .contact-info .subtitle,
.contact-page .contact-form-card .subtitle {
    color: #9A7048;
    font-size: 11px;
    letter-spacing: 3px;
    font-weight: 700;
}

.contact-page .contact-info h2,
.contact-page .contact-form-card h2 {
    color: #3D1423;
    font-family: Georgia, serif;
    font-size: 36px;
    line-height: 1.25;
    font-weight: normal;
    margin: 20px 0;
}

.contact-page .contact-description {
    color: #77716D;
    font-size: 14px;
    line-height: 1.9;
    margin-bottom: 38px;
}

.contact-page .contact-item {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 18px 0;
    margin-bottom: 12px;
    border-bottom: 1px solid #E8DFD7;
}

.contact-page .contact-icon {
    width: 54px;
    height: 54px;
    min-width: 54px;
    border-radius: 50%;
    background: #641E32;
    color: #D8B77A;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    transition: .3s ease;
}

.contact-page .contact-item:hover .contact-icon {
    background: #D8B77A;
    color: #3D1423;
    transform: translateY(-3px);
}

.contact-page .contact-item h4 {
    color: #3D1423;
    margin: 0 0 7px;
    font-size: 14px;
}

.contact-page .contact-item p {
    color: #77716D;
    margin: 0;
    font-size: 14px;
    overflow-wrap: anywhere;
}

.contact-page .contact-social {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-top: 35px;
    color: #3D1423;
    font-size: 13px;
    font-weight: 600;
}

.contact-page .contact-social a {
    width: 42px;
    height: 42px;
    background: #641E32;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    text-decoration: none;
    font-size: 17px;
    transition: .3s ease;
}

.contact-page .contact-social a:hover {
    background: #D8B77A;
    color: #3D1423;
    transform: translateY(-4px);
}

/* CONTACT FORM */

.contact-page .contact-form-card {
    position: relative;
    background: #fff;
    padding: 48px;
    border: 1px solid #EEE6DE;
    box-shadow: 0 20px 65px rgba(61,20,35,.09);
}

.contact-page .contact-form-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 65px;
    height: 4px;
    background: #C7A77A;
}

.contact-page .contact-form-card h2 {
    font-size: 34px;
}

.contact-page .contact-form-card > p {
    color: #88817B;
    font-size: 14px;
    line-height: 1.8;
    margin-bottom: 35px;
}

.contact-page .contact-form-card label {
    display: block;
    color: #3D1423;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 10px;
}

.contact-page .contact-form-card input,
.contact-page .contact-form-card select,
.contact-page .contact-form-card textarea {
    width: 100%;
    padding: 15px 16px;
    border: 1px solid #E7E0D9;
    background: #FCFBF9;
    color: #3D1423;
    font-family: inherit;
    font-size: 13px;
    outline: none;
    border-radius: 0;
    box-sizing: border-box;
    transition: .3s ease;
}

.contact-page .contact-form-card input:focus,
.contact-page .contact-form-card select:focus,
.contact-page .contact-form-card textarea:focus {
    border-color: #8C4054;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(100,30,50,.06);
}

.contact-page .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.contact-page .form-group {
    margin-bottom: 23px;
}

.contact-page .contact-form-card textarea {
    resize: vertical;
    min-height: 145px;
}

.contact-page .contact-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 18px;
    background: #641E32;
    color: #fff;
    border: 1px solid #641E32;
    padding: 17px 30px;
    font-size: 12px;
    letter-spacing: 1px;
    cursor: pointer;
    transition: .3s ease;
}

.contact-page .contact-submit:hover {
    background: #3D1423;
    color: #D8B77A;
    transform: translateY(-3px);
}

/* CONTACT MAP */

.contact-page .contact-map-section {
    padding: 1px 0 70px;
    margin-top: -15px;
    background: #F8F5F1;
}
.contact-page .contact-map-heading {
    text-align: center;
    margin-bottom: 35px;
}

.contact-page .contact-map-heading span {
    color: #9A7048;
    font-size: 12px;
    letter-spacing: 3px;
    font-weight: 600;
}

.contact-page .contact-map-heading h2 {
    color: #3D1423;
    font-size: 36px;
    margin: 12px 0;
}

.contact-page .contact-map-heading p {
    color: #77716D;
}

.contact-page .contact-map {
    overflow: hidden;
    border-radius: 8px;
    border: 1px solid rgba(154, 112, 72, .25);
    box-shadow: 0 15px 40px rgba(61, 20, 35, .10);
}

.contact-page .contact-map iframe {
    display: block;
}

@media (max-width: 768px) {
    .contact-page .contact-map-section {
        padding: 60px 0;
    }

    .contact-page .contact-map-heading h2 {
        font-size: 28px;
    }

    .contact-page .contact-map iframe {
        height: 320px;
    }
}
/* BOTTOM CONTACT */

.contact-page .contact-bottom {
    position: relative;
    background: #3D1423;
    padding: 65px 20px;
    text-align: center;
    color: #fff;
}

.contact-page .contact-bottom h3 {
    font-family: Georgia, serif;
    font-weight: normal;
    font-size: clamp(25px, 3vw, 36px);
    margin-bottom: 15px;
}

.contact-page .contact-bottom p {
    color: rgba(255,255,255,.7);
    font-size: 13px;
    letter-spacing: 1px;
    margin: 0;
}

/* RESPONSIVE */

@media(max-width: 900px) {
    .contact-page .contact-grid {
        grid-template-columns: 1fr;
        gap: 50px;
    }

    .contact-page .contact-info {
        max-width: 650px;
    }
}

@media(max-width: 600px) {
    .contact-page .contact-hero {
        min-height: 500px;
        padding: 130px 0 80px;
        background-position: 60% center;
    }

    .contact-page .contact-hero h1 {
        font-size: 42px;
    }

    .contact-page .contact-section {
        padding: 70px 0;
    }

    .contact-page .contact-form-card {
        padding: 35px 22px;
    }

    .contact-page .contact-info h2,
    .contact-page .contact-form-card h2 {
        font-size: 29px;
    }

    .contact-page .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .contact-page .contact-bottom {
        padding: 50px 20px;
    }
}

    </style>
</head>

<body class="contact-page">

<!-- HEADER -->
<header>
    <div class="container navbar">

        <a href="index.php" class="logo">
            ANKA PROJE
        </a>

        <nav>
            <ul class="nav-links">
                <li><a href="index.php">ANA SAYFA</a></li>
                <li><a href="hakkimizda.php">HAKKIMIZDA</a></li>
                <li><a href="hizmetler.php">HİZMETLER</a></li>
                <li><a href="projeler.php">PROJELER</a></li>
                <li><a href="iletisim.php" class="active">İLETİŞİM</a></li>
            </ul>
        </nav>

    </div>
</header>

<main>

    <!-- HERO -->
    <section class="contact-hero">
        <div class="container">

            <span class="subtitle">BİZİMLE İLETİŞİME GEÇİN</span>

            <h1>
                Hayalinizdeki Projeyi<br>
                <span>Birlikte Tasarlayalım.</span>
            </h1>

            <p>
                Mimarlık ve proje danışmanlığı hizmetlerimiz hakkında
                bilgi almak, fikirlerinizi paylaşmak ve yeni projelerinizi
                hayata geçirmek için bizimle iletişime geçin.
            </p>

        </div>
    </section>

    <!-- CONTACT CONTENT -->
    <section class="contact-section">
        <div class="container">

            <div class="contact-grid">

                <!-- SOL TARAF -->
                <div class="contact-info">

                    <span class="subtitle">ANKA PROJE</span>

                    <h2>
                        Size yardımcı<br>
                        olmak için buradayız.
                    </h2>

                    <p class="contact-description">
                        Her başarılı projenin arkasında güçlü bir iletişim
                        vardır. Projenizi, beklentilerinizi ve hayallerinizi
                        bizimle paylaşın. Birlikte en doğru çözümleri üretelim.
                    </p>

                   <div class="contact-item">
                    <div class="contact-icon">
                     <i class="bi bi-telephone"></i>
                    </div>
                 <div>
                  <h4>Telefon</h4>
                       <p>
                      <a href="tel:+905355474545">
                      0535 547 45 45
                       </a>
                      </p>
                 </div>
             </div>

                   <div class="contact-item">
                     <div class="contact-icon">
                       <i class="bi bi-envelope"></i>
                     </div>
                   <div>
                      <h4>E-posta</h4>
                      <p>
                      <a href="mailto:info@ankaproje.com">
                      info@ankaproje.com
                      </a>
                      </p>
                    </div>
                   </div>

                  <div class="contact-item">
                   <div class="contact-icon">
                    <i class="bi bi-geo-alt"></i>
                   </div>
                  <div>
                    <h4>Ofis Adresimiz</h4>
                    <p>
                      Konutkent Mahallesi, 3028. Cadde,
                     SMK Tower No: 2110,
                     Çankaya / Ankara
                   </p>
                 </div>
              </div>

                    <div class="contact-social">
                        <span>Bizi Takip Edin</span>

                        <a href="https://www.instagram.com/ankaproje/"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                    </div>

                </div>

                <!-- SAĞ TARAF FORM -->
                <div class="contact-form-card">

                    <span class="subtitle">İLETİŞİM FORMU</span>

                    <h2>Projenizi bize anlatın.</h2>

                    <p>
                        Formu doldurun, sizinle en kısa sürede iletişime geçelim.
                    </p>

                    <form action="#" method="POST">

                        <div class="form-row">

                            <div class="form-group">
                                <label for="name">Ad Soyad *</label>
                                <input type="text"
                                       id="name"
                                       name="name"
                                       placeholder="Adınız ve soyadınız"
                                       required>
                            </div>

                            <div class="form-group">
                                <label for="phone">Telefon *</label>
                                <input type="tel"
                                       id="phone"
                                       name="phone"
                                       placeholder="05XX XXX XX XX"
                                       required>
                            </div>

                        </div>

                        <div class="form-group">
                            <label for="email">E-posta *</label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   placeholder="ornek@mail.com"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="subject">İlgilendiğiniz Hizmet</label>

                            <select id="subject" name="subject">
                                <option value="">Hizmet seçiniz</option>
                                <option value="Mimari Tasarım">Mimari Tasarım</option>
                                <option value="İç Mimarlık">İç Mimarlık</option>
                                <option value="Proje Danışmanlığı">Proje Danışmanlığı</option>
                                <option value="Ruhsat ve Uygulama Projeleri">Ruhsat ve Uygulama Projeleri</option>
                                <option value="Diğer">Diğer</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="message">Mesajınız *</label>

                            <textarea id="message"
                                      name="message"
                                      placeholder="Projeniz hakkında bize bilgi verin..."
                                      required></textarea>
                        </div>

                        <button type="submit" class="contact-submit">
                            Mesaj Gönder
                            <i class="bi bi-arrow-right"></i>
                        </button>

                    </form>

                </div>

            </div>

        </div>
    </section>
    <!-- OFİS KONUMU -->
<section class="contact-map-section">
    <div class="container">
        <div class="contact-map-heading">
            <span>OFİSİMİZ</span>
            <h2>Bizi Ziyaret Edin</h2>
            <p>
                Anka Proje ofisimize harita üzerinden kolayca ulaşabilirsiniz.
            </p>
        </div>

        <div class="contact-map">
            <iframe
                src="https://maps.google.com/maps?q=SMK%20Tower%2C%20Konutkent%20Mahallesi%2C%203028.%20Cadde%2C%20%C3%87ankaya%2C%20Ankara&t=&z=16&ie=UTF8&iwloc=&output=embed"
                width="100%"
                height="450"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

    <!-- ALT BÖLÜM -->
    <section class="contact-bottom">
        <h3>Birlikte güzel projelere imza atalım.</h3>
        <p>Anka Proje | Mimarlık ve Proje Danışmanlığı</p>
    </section>

</main>

<!-- FOOTER -->
<footer>
    <div class="container">
        <p>© <?php echo date("Y"); ?> Anka Proje. Tüm hakları saklıdır.</p>
    </div>
</footer>

</body>
</html>
