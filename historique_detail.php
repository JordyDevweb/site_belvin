<?php
session_start();
include "includes/db.php";
include "includes/header.php";
include "includes/navbar.php";

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

$id_commande = intval($_GET['id']);
$id_user = $_SESSION['user']['id'];

// Vérifier que la commande appartient à l'utilisateur
$cmd = $conn->query("SELECT * FROM commandes WHERE id=$id_commande AND id_user=$id_user")->fetch_assoc();

if (!$cmd) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Commande introuvable.</div></div>";
    include "includes/footer.php";
    exit;
}

$details = $conn->query("SELECT cd.*, p.nom FROM commandes_details cd 
                         JOIN produits p ON cd.id_produit=p.id 
                         WHERE cd.id_commande=$id_commande");
?>

<div class="container mt-5">

    <h2>Commande <?= $cmd['numero_commande'] ?></h2>
    <p><strong>Date :</strong> <?= date("d/m/Y H:i", strtotime($cmd['date_commande'])) ?></p>

    <h4 class="mt-4">Articles</h4>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
                <th>Total ligne</th>
            </tr>
        </thead>

        <tbody>
            <?php 
            while($d = $details->fetch_assoc()): 
                $ligne_total = $d['quantite'] * $d['prix_unitaire'];
            ?>
            <tr>
                <td><?= $d['nom'] ?></td>
                <td><?= $d['quantite'] ?></td>
                <td><?= number_format($d['prix_unitaire'],2) ?> €</td>
                <td><?= number_format($ligne_total,2) ?> €</td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <h3 class="text-end mt-4">Total payé : <?= number_format($cmd['total'], 2) ?> €</h3>

    <a href="historique.php" class="btn btn-primary mt-3">Retour</a>

</div>

<?php include "includes/footer.php"; ?>
