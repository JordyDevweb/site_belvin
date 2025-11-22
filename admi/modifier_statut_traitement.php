<?php
session_start();
include "../includes/db.php";

// Vérifier admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = intval($_POST['id']);
$statut = $_POST['statut'];

$sql = "UPDATE commandes SET statut=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $statut, $id);
$stmt->execute();

header("Location: commandes.php?success=1");
exit;
