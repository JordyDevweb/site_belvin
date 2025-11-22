<?php
include "../includes/db.php";

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

$id = $_GET['id'];

$conn->query("DELETE FROM produits WHERE id = $id");

header("Location: produits.php");
exit;
