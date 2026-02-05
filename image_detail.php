<?php
require 'config.php';
session_start();

// Controleer of er een geldige ID is opgegeven
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM ruimte_objecten WHERE id = :id");
$stmt->execute([':id' => $id]);
$object = $stmt->fetch();
// Als er geen object is gevonden, ga terug naar de hoofdpagina
if (!$object) {
    header("Location: index.php");
    exit;
}

include 'view/image_detail_view.php';
?>