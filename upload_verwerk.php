<?php
session_start();
require 'config.php';

$map = "kosmos/";
$tn_map = "kosmos_thumbnails/";

// Mappen aanmaken als ze niet bestaan
if (!file_exists($map)) mkdir($map, 0777, true);
if (!file_exists($tn_map)) mkdir($tn_map, 0777, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $naam = trim($_POST['naam'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $omschrijving = trim($_POST['omschrijving'] ?? '');
    $bestand = $_FILES['afbeelding'];

    // Hier is de validatie van de invoer velden
    if (empty($naam) || empty($type) || empty($omschrijving)) {
        $_SESSION['error'] = "Alle velden zijn verplicht.";
        header("Location: upload.php");
        exit;
    }

    if ($bestand['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['error'] = "Fout bij uploaden afbeelding.";
        header("Location: upload.php");
        exit;
    }

    // Check bestandstype
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($bestand['tmp_name']);
    $toegestaan = ['image/jpeg', 'image/png', 'image/gif'];
    
    if (!in_array($mimeType, $toegestaan)) {
        $_SESSION['error'] = "Alleen JPG, PNG en GIF toegestaan.";
        header("Location: upload.php");
        exit;
    }

    // Unieke naam genereren
    $ext = pathinfo($bestand['name'], PATHINFO_EXTENSION);
    $bestandsnaam = uniqid() . '.' . $ext;
    $doelPad = $map . $bestandsnaam;

    if (move_uploaded_file($bestand['tmp_name'], $doelPad)) {
        
        // Thumbnail maken en opslaan
        createThumbnail($doelPad, $tn_map . $bestandsnaam, 200, 200, $mimeType);

        // Opslaan in database 
        try {
            $stmt = $conn->prepare("INSERT INTO ruimte_objecten (naam, type, omschrijving, afbeelding) VALUES (:naam, :type, :omschrijving, :afbeelding)");
            $stmt->execute([
                ':naam' => $naam,
                ':type' => $type,
                ':omschrijving' => $omschrijving,
                ':afbeelding' => $bestandsnaam
            ]);
            
            header("Location: overzicht.php");
            exit;
        } catch (PDOException $e) {
            $_SESSION['error'] = "Database fout: " . $e->getMessage();
            header("Location: upload.php");
            exit;
        }

    } else {
        $_SESSION['error'] = "Kon bestand niet opslaan.";
        header("Location: upload.php");
        exit;
    }
} else {
    header("Location: upload.php");
    exit();
}
// Functie om een thumbnail te maken
function createThumbnail($source, $destination, $maxWidth, $maxHeight, $mimeType) {
    list($width, $height) = getimagesize($source);
    $ratio = $width / $height;

    
    if ($maxWidth / $maxHeight > $ratio) {
        $newWidth = $maxHeight * $ratio;
        $newHeight = $maxHeight;
    } else {
        $newHeight = $maxWidth / $ratio;
        $newWidth = $maxWidth;
    }
    
    $thumb = imagecreatetruecolor($newWidth, $newHeight);
    
    switch ($mimeType) {
        case 'image/jpeg':
            $sourceImage = imagecreatefromjpeg($source);
            break;
        case 'image/png':
            $sourceImage = imagecreatefrompng($source);
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
            break;
        case 'image/gif':
            $sourceImage = imagecreatefromgif($source);
            break;
        default:
            return false;
    }
    // Dit zorgt voor het resamplen van de afbeelding
    imagecopyresampled($thumb, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
    
    switch ($mimeType) {
        case 'image/jpeg':
            imagejpeg($thumb, $destination, 90);
            break;
        case 'image/png':
            imagepng($thumb, $destination);
            break;
        case 'image/gif':
            imagegif($thumb, $destination);
            break;
    }
    
    imagedestroy($thumb);
    imagedestroy($sourceImage);
    return true;
}

