<?php
session_start();
include "../includes/db.php";

if ($_SESSION['user']['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$nom = trim($_POST['nom']);

if (empty($nom)) {
    header("Location: ajouter_categorie.php?error=empty");
    exit;
}

$stmt = $conn->prepare("INSERT INTO categories(nom) VALUES(?)");
$stmt->bind_param("s", $nom);
$stmt->execute();

header("Location: categories.php?added=1");
exit;
