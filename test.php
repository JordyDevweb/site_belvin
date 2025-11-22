<?php
include "includes/db.php"; // on inclut la connexion

echo "<h2>Test de connexion MySQL</h2>";

if ($conn) {
    echo "<p style='color:green;'>Connexion réussie à la base de données !</p>";
}
?>
