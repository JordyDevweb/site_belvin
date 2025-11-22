<?php
session_start();
include "../includes/db.php";

$id = intval($_GET['id']);

// Supprimer la catégorie
$conn->query("DELETE FROM categories WHERE id=$id");

header("Location: categories.php?deleted=1");
exit;
