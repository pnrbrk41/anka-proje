
<?php

$envFile = __DIR__ . "/.env";

$config = file_exists($envFile)
    ? parse_ini_file($envFile, false, INI_SCANNER_RAW)
    : [];

$host = $config["DB_HOST"] ?? "localhost";
$dbname = $config["DB_NAME"] ?? "anka_proje";
$username = $config["DB_USER"] ?? "root";
$password = $config["DB_PASS"] ?? "";

try {
    $db = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Veritabanı bağlantısı kurulamadı.");
}
