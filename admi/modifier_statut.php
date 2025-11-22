<?php
session_start();
include "../includes/db.php";
include "../includes/header.php";
include "../includes/navbar.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = intval($_GET['id']);

$cmd = $conn->query("SELECT * FROM commandes WHERE id=$id")->fetch_assoc();

if (!$cmd) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Commande introuvable.</div></div>";
    include "../includes/footer.php";
    exit;
}
?>

<div class="container mt-5">

    <h3>Modifier le statut de la commande <?= $cmd['numero_commande'] ?></h3>

    <form method="POST" action="modifier_statut_traitement.php">
        <input type="hidden" name="id" value="<?= $cmd['id'] ?>">

        <label class="mt-3">Choisir un statut :</label>

        <select name="statut" class="form-select mt-2" required>

            <option <?= $cmd['statut']=="En attente" ? "selected" : "" ?>>En attente</option>
            <option <?= $cmd['statut']=="En préparation" ? "selected" : "" ?>>En préparation</option>
            <option <?= $cmd['statut']=="Expédiée" ? "selected" : "" ?>>Expédiée</option>
            <option <?= $cmd['statut']=="Livrée" ? "selected" : "" ?>>Livrée</option>
            <option <?= $cmd['statut']=="Annulée" ? "selected" : "" ?>>Annulée</option>

        </select>

        <button class="btn btn-primary w-100 mt-4">Mettre à jour</button>
    </form>

</div>

<?php include "../includes/footer.php"; ?>
