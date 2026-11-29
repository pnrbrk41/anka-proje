
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../db.php";

function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    exit("Geçersiz proje bağlantısı.");
}

$stmt = $db->prepare("SELECT * FROM projects WHERE id = :id LIMIT 1");
$stmt->execute(["id" => $id]);
$project = $stmt->fetch();

if (!$project) {
    exit("Proje bulunamadı.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $year = trim($_POST["project_year"] ?? "");
    $area = trim($_POST["project_area"] ?? "");
    $shortDescription = trim($_POST["short_description"] ?? "");
    $descriptionTitle = trim($_POST["description_title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $isActive = isset($_POST["is_active"]) ? 1 : 0;

    $imagePath = $project["cover_image"];

    if ($title === "") {
        $error = "Proje adı zorunludur.";
    }

    // Yeni kapak görseli seçildiyse yükle
    if (
        !$error &&
        isset($_FILES["cover_image"]) &&
        $_FILES["cover_image"]["error"] !== UPLOAD_ERR_NO_FILE
    ) {
        if ($_FILES["cover_image"]["error"] !== UPLOAD_ERR_OK) {
            $error = "Görsel yüklenemedi.";
        } else {
            $allowedTypes = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp"
            ];

            $fileType = mime_content_type($_FILES["cover_image"]["tmp_name"]);
            $fileSize = $_FILES["cover_image"]["size"];

            if (!isset($allowedTypes[$fileType])) {
                $error = "Yalnızca JPG, PNG ve WEBP görseller yüklenebilir.";
            } elseif ($fileSize > 5 * 1024 * 1024) {
                $error = "Görsel boyutu en fazla 5 MB olabilir.";
            } else {
                $uploadDir = "../assets/images/projects/";

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $extension = $allowedTypes[$fileType];
                $fileName = bin2hex(random_bytes(16)) . "." . $extension;

                if (move_uploaded_file(
                    $_FILES["cover_image"]["tmp_name"],
                    $uploadDir . $fileName
                )) {
                    $imagePath = "assets/images/projects/" . $fileName;
                } else {
                    $error = "Yeni görsel kaydedilemedi.";
                }
            }
        }
    }

    if (!$error) {
        try {
            $update = $db->prepare("
                UPDATE projects SET
                    title = :title,
                    category = :category,
                    location = :location,
                    project_year = :project_year,
                    project_area = :project_area,
                    cover_image = :cover_image,
                    short_description = :short_description,
                    description_title = :description_title,
                    description = :description,
                    is_active = :is_active
                WHERE id = :id
            ");

            $update->execute([
                "title" => $title,
                "category" => $category,
                "location" => $location,
                "project_year" => $year,
                "project_area" => $area,
                "cover_image" => $imagePath,
                "short_description" => $shortDescription,
                "description_title" => $descriptionTitle,
                "description" => $description,
                "is_active" => $isActive,
                "id" => $id
            ]);

            header("Location: projects.php?updated=1");
            exit;

        } catch (PDOException $e) {
            $error = "Proje güncellenirken bir hata oluştu.";
        }
    }

    // Formda girilen değerleri koru
    $project = array_merge($project, [
        "title" => $title,
        "category" => $category,
        "location" => $location,
        "project_year" => $year,
        "project_area" => $area,
        "short_description" => $shortDescription,
        "description_title" => $descriptionTitle,
        "description" => $description,
        "is_active" => $isActive,
        "cover_image" => $imagePath
    ]);
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proje Düzenle | Anka Proje</title>
    <link rel="stylesheet" href="admin.css">

    <style>
        .form-card {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #eee5df;
            max-width: 1000px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            color: #641E32;
            font-weight: bold;
            font-size: 14px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font: inherit;
        }

        .form-group textarea {
            min-height: 110px;
            resize: vertical;
        }

        .current-image {
            width: 180px;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            display: block;
            margin-bottom: 12px;
        }

        .active-check {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #641E32;
        }

        .save-btn {
            border: none;
            background: #641E32;
            color: white;
            padding: 14px 28px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        .error-message {
            background: #f8e5e5;
            color: #a33;
            padding: 14px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        @media(max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

<div class="admin-layout">

    <aside class="sidebar">
        <div class="brand">
            <h2>ANKA PROJE</h2>
            <span>YÖNETİM PANELİ</span>
        </div>

        <div class="menu-title">GENEL</div>
        <a href="index.php">Genel Bakış</a>

        <div class="menu-title">İÇERİK YÖNETİMİ</div>
        <a href="projects.php" class="active">Projeler</a>
        <a href="project-add.php">Yeni Proje Ekle</a>
        <a href="#">Hakkımızda</a>
        <a href="#">Hizmetler</a>
        <a href="#">İletişim Bilgileri</a>

        <a href="logout.php" class="logout-link">Çıkış Yap</a>
    </aside>

    <main class="main-content">

        <div class="topbar">
            <h1>Proje Düzenle</h1>
            <div class="admin-user">
                Yönetici: <?php echo e($_SESSION["admin_username"]); ?>
            </div>
        </div>

        <div class="form-card">

            <?php if ($error): ?>
                <div class="error-message"><?php echo e($error); ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="form-grid">

                    <div class="form-group">
                        <label>Proje Adı *</label>
                        <input type="text" name="title"
                               value="<?php echo e($project["title"]); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Proje Kategorisi</label>
                        <input type="text" name="category"
                               value="<?php echo e($project["category"]); ?>">
                    </div>

                    <div class="form-group">
                        <label>Konum</label>
                        <input type="text" name="location"
                               value="<?php echo e($project["location"]); ?>">
                    </div>

                    <div class="form-group">
                        <label>Proje Yılı</label>
                        <input type="text" name="project_year"
                               value="<?php echo e($project["project_year"]); ?>">
                    </div>

                    <div class="form-group">
                        <label>Proje Alanı</label>
                        <input type="text" name="project_area"
                               value="<?php echo e($project["project_area"]); ?>">
                    </div>

                    <div class="form-group">
                        <label>Yeni Kapak Görseli (İsteğe bağlı)</label>

                        <?php if (!empty($project["cover_image"])): ?>
                            <img class="current-image"
                                 src="../<?php echo e($project["cover_image"]); ?>"
                                 alt="Mevcut kapak görseli">
                        <?php endif; ?>

                        <input type="file" name="cover_image"
                               accept=".jpg,.jpeg,.png,.webp">
                    </div>

                    <div class="form-group full">
                        <label>Kısa Açıklama</label>
                        <textarea name="short_description"><?php
                            echo e($project["short_description"]);
                        ?></textarea>
                    </div>

                    <div class="form-group full">
                        <label>Proje Hikâyesi Başlığı</label>
                        <input type="text" name="description_title"
                               value="<?php echo e($project["description_title"]); ?>">
                    </div>

                    <div class="form-group full">
                        <label>Proje Açıklaması</label>
                        <textarea name="description"><?php
                            echo e($project["description"]);
                        ?></textarea>
                    </div>

                    <div class="form-group full">
                        <label class="active-check">
                            <input type="checkbox" name="is_active" value="1"
                                <?php echo $project["is_active"] ? "checked" : ""; ?>>
                            Projeyi web sitesinde yayınla
                        </label>
                    </div>

                </div>

                <button type="submit" class="save-btn">
                    Değişiklikleri Kaydet
                </button>

            </form>

        </div>

    </main>

</div>

</body>
</html>
