<?php
session_start();      // On démarre la session pour pouvoir la supprimer

session_unset();       // Supprime toutes les variables de session
session_destroy();     // Détruit complètement la session

header("Location: ../index.php");  // Redirection vers la page d'accueil
exit;
