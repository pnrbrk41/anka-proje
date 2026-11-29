
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: projects.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: projects.php");
    exit;
}

$stmt = $db->prepare("DELETE FROM projects WHERE id = :id");
$stmt->execute(["id" => $id]);

header("Location: projects.php?deleted=1");
exit;
