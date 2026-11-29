
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../db.php";

$stmt = $db->query("
    SELECT *
    FROM projects
    ORDER BY sort_order ASC, id DESC
");

$projects = $stmt->fetchAll();

function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projeler | Anka Proje</title>
    <link rel="stylesheet" href="admin.css">

    <style>
        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .page-heading h2 {
            color: #641E32;
        }

        .project-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
        }

        .project-table th,
        .project-table td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid #eee5df;
            font-size: 14px;
        }

        .project-table th {
            color: #641E32;
            background: #f4eee8;
        }

        .project-table img {
            width: 75px;
            height: 55px;
            object-fit: cover;
            border-radius: 5px;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            background: #e4f3e8;
            color: #26733c;
        }

        .status.passive {
            background: #f5e5e5;
            color: #a33;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 25px;
            color: #641E32;
            text-decoration: none;
        }

        @media(max-width: 850px) {
            .table-wrap {
                overflow-x: auto;
            }

            .project-table {
                min-width: 700px;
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
        <a href="#">Yeni Proje Ekle</a>
        <a href="#">Hakkımızda</a>
        <a href="#">Hizmetler</a>
        <a href="#">İletişim Bilgileri</a>

        <a href="logout.php" class="logout-link">Çıkış Yap</a>

    </aside>

    <main class="main-content">

        <div class="topbar">
            <h1>Proje Yönetimi</h1>

            <div class="admin-user">
                Yönetici:
                <?php echo e($_SESSION["admin_username"]); ?>
            </div>
        </div>

        <div class="page-heading">
            <div>
                <h2>Projeler</h2>
                <p>Web sitesinde yayınlanan projeleri buradan yönetin.</p>
            </div>
        </div>

        <div class="table-wrap">

            <table class="project-table">

                <thead>
                    <tr>
                        <th>Görsel</th>
                        <th>Proje Adı</th>
                        <th>Kategori</th>
                        <th>Konum</th>
                        <th>Durum</th>
                        <th>İşlem</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!empty($projects)): ?>

                    <?php foreach ($projects as $project): ?>

                        <tr>
                            <td>
                                <img src="../<?php echo e($project["cover_image"]); ?>"
                                     alt="<?php echo e($project["title"]); ?>">
                            </td>

                            <td><?php echo e($project["title"]); ?></td>

                            <td><?php echo e($project["category"]); ?></td>

                           <td><?php echo e($project["location"]); ?></td>

                           <td>
                               <?php if ($project["is_active"]): ?>
                               <span class="status">Yayında</span>
                               <?php else: ?>
                              <span class="status passive">Pasif</span>
                                <?php endif; ?>
                            </td>

                          <td>
                             <a href="project-edit.php?id=<?php echo (int)$project['id']; ?>"
                               style="color:#641E32;font-weight:bold;text-decoration:none;">
                               Düzenle
                             </a>

                                  <form action="project-delete.php" method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Bu projeyi silmek istediğinize emin misiniz?');">

                                    <input type="hidden" name="id"
                                     value="<?php echo (int)$project['id']; ?>">

                                     <button type="submit"
                                       style="background:none;border:none;color:#b42318;font-weight:bold;cursor:pointer;margin-left:12px;">
                                      Sil
                                   </button>
                                   </form>
                            </td>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">Henüz proje bulunmuyor.</td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </main>

</div>

</body>
</html>
