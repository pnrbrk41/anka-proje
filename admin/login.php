
<?php
session_start();

require_once "../db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $db->prepare("
        SELECT * FROM admins
        WHERE username = :username
        LIMIT 1
    ");

    $stmt->execute([
        "username" => $username
    ]);

    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin["password"])) {

        session_regenerate_id(true);

        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_username"] = $admin["username"];

        header("Location: index.php");
        exit;

    } else {
        $error = "Kullanıcı adı veya şifre hatalı.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Girişi | Anka Proje</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #3D1423;
            font-family: Arial, sans-serif;
        }

        .login-box {
            width: 90%;
            max-width: 400px;
            padding: 40px;
            background: #F8F5F1;
            border-radius: 12px;
        }

        h1 {
            color: #641E32;
            text-align: center;
            margin-bottom: 10px;
        }

        p {
            text-align: center;
            color: #756B6D;
            margin-bottom: 30px;
        }

        input {
            width: 100%;
            padding: 14px;
            margin-bottom: 16px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 6px;
            background: #641E32;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #8C4054;
        }

        .error {
            color: #b00020;
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h1>ANKA PROJE</h1>
    <p>Yönetim Paneli Girişi</p>

    <?php if ($error): ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input
            type="text"
            name="username"
            placeholder="Kullanıcı adı"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Şifre"
            required
        >

        <button type="submit">Giriş Yap</button>

    </form>

</div>

</body>
</html>
