<?php

// Dit zorgt ervoor dat ik de errors kan tonen in de upload.php pagina
$error = "";
if(isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

require 'view/upload_view.php';
