<?php
session_start();
include "../includes/db.php";
include "../includes/header.php";
include "../includes/navbar.php";

if ($_SESSION['user']['role'] != 'admin') {
    exit;
}

$id = intval($_GET['id']);
$cat = $conn->query("SELECT * FROM categories WHERE id=$id")->fetch_assoc();
?>

<div class="container mt-5">
    <h3>Modifier une catégorie</h3>

    <form action="modifier_categorie_traitement.php" method="POST">
        <input type="hidden" name="id" value="<?= $cat['id'] ?>">

        <label>Nom :</label>
        <input type="text" name="nom" class="form-control" value="<?= $cat['nom'] ?>" required>

        <button class="btn btn-primary mt-3">Modifier</button>
    </form>
</div>

<?php include "../includes/footer.php"; ?>
