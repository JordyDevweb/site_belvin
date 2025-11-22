<?php
session_start();
include "../includes/db.php";
include "../includes/header.php";
include "../includes/navbar.php";

// Vérifier admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = intval($_GET['id']);

$cmd = $conn->query("SELECT c.*, u.nom AS user_nom, u.email AS user_email
                     FROM commandes c 
                     JOIN users u ON c.id_user=u.id
                     WHERE c.id=$id")->fetch_assoc();

if (!$cmd) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Commande introuvable.</div></div>";
    include "../includes/footer.php";
    exit;
}

$details = $conn->query("SELECT cd.*, p.nom 
                         FROM commandes_details cd 
                         JOIN produits p ON cd.id_produit=p.id
                         WHERE cd.id_commande=$id");
?>

<div class="container mt-5">

    <h2>Commande <?= $cmd['numero_commande'] ?></h2>

    <p><strong>Client :</strong> <?= $cmd['user_nom'] ?> (<?= $cmd['user_email'] ?>)</p>
    <p><strong>Date :</strong> <?= date("d/m/Y H:i", strtotime($cmd['date_commande'])) ?></p>
    <p><strong>Paiement :</strong> <?= ucfirst($cmd['paiement']) ?></p>
    <p><strong>Statut :</strong> <?= $cmd['statut'] ?></p>

    <h4 class="mt-4">Articles :</h4>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>

        <?php while($d=$details->fetch_assoc()): ?>
        <tr>
            <td><?= $d['nom'] ?></td>
            <td><?= $d['quantite'] ?></td>
            <td><?= number_format($d['prix_unitaire'],2) ?> €</td>
            <td><?= number_format($d['quantite'] * $d['prix_unitaire'],2) ?> €</td>
        </tr>
        <?php endwhile; ?>

        </tbody>
    </table>

    <h3 class="text-end mt-3">Total : <?= number_format($cmd['total'],2) ?> €</h3>

    <a href="commandes.php" class="btn btn-secondary mt-4">Retour</a>

</div>

<?php include "../includes/footer.php"; ?>
