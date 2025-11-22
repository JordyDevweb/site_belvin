<?php
session_start();
include "../includes/db.php";

$id = intval($_POST['id']);
$nom = $_POST['nom'];

$stmt = $conn->prepare("UPDATE categories SET nom=? WHERE id=?");
$stmt->bind_param("si", $nom, $id);
$stmt->execute();

header("Location: categories.php?updated=1");
exit;
