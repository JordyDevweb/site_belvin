<?php
date_default_timezone_set("Europe/Paris"); // IMPORTANT

$host = "localhost";   
$user = "root";        
$pass = "";            
$dbname = "boutique";  

$conn = new mysqli($host, $user, $pass, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}
?>
