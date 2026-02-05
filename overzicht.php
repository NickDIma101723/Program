<?php
require 'config.php';
session_start();
// Mappen voor afbeeldingen en thumbnails
$uploadDir = "kosmos/";
$thumbDir = "kosmos_thumbnails/";

$query = "SELECT * FROM ruimte_objecten ORDER BY id DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
$ruimte_objecten = $stmt->fetchAll();

include 'view/overzicht_view.php';
?>