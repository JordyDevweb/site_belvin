<?php
session_start();
include "../includes/db.php";
include "../includes/header.php";
include "../includes/navbar.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}
?>

<div class="container mt-5">
    <h3>Ajouter une catégorie</h3>

    <form action="ajouter_categorie_traitement.php" method="POST">
        <div class="mb-3">
            <label>Nom de la catégorie :</label>
            <input type="text" name="nom" class="form-control" required>
        </div>

        <button class="btn btn-success mt-3">Ajouter</button>
    </form>
</div>

<?php include "../includes/footer.php"; ?>
