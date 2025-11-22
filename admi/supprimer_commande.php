<?php
session_start();
include "../includes/db.php";

// Vérifier admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = intval($_GET['id']);

// Supprimer d’abord les détails de la commande
$conn->query("DELETE FROM commandes_details WHERE id_commande = $id");

// Puis supprimer la commande elle-même
$conn->query("DELETE FROM commandes WHERE id = $id");

// Retour à la liste
header("Location: commandes.php?deleted=1");
exit;
