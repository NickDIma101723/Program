<?php
// Dit is the configuratie voor de verbinding met de database
ini_set('display_errors', 1);
error_reporting(E_ALL);
$servername = "127.0.0.1";
$username = "stu_101723";
$password = "Nikodima17!";
$dbname = "101723_PROJECTWEEK2";

// Dit gebruik ik om de errors makelijk te kunnen tonen in de upload.php pagina
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

// Maakt verbinding met de database met PDO
try{
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    echo "Connection failed: " . $e->getMessage();
}