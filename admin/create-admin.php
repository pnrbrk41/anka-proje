
<?php

require_once "../db.php";

$username = "yesim";
$password = "AnkaProje2026!";

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $db->prepare("
    INSERT INTO admins (username, password)
    VALUES (:username, :password)
");

$stmt->execute([
    "username" => $username,
    "password" => $hashedPassword
]);

echo "Yönetici hesabı başarıyla oluşturuldu.";

?>
