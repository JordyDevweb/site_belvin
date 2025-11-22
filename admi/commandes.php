<?php
session_start();
include "../includes/db.php";
include "../includes/header.php";
include "../includes/navbar.php";

// Vérifier le rôle admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// Récupérer toutes les commandes
$cmds = $conn->query("SELECT c.*, u.nom AS client_nom, u.email AS client_email 
                      FROM commandes c 
                      JOIN users u ON c.id_user = u.id
                      ORDER BY c.date_commande DESC");
?>

<div class="container mt-5">

    <!-- MESSAGE COMMANDE SUPPRIMÉE -->
    <?php if(isset($_GET['deleted'])): ?>
        <div class="alert alert-success">Commande supprimée avec succès ✔</div>
    <?php endif; ?>

    <h2 class="mb-4">📦 Liste des commandes</h2>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Numéro</th>
                <th>Client</th>
                <th>Email</th>
                <th>Date</th>
                <th>Total</th>
                <th>Paiement</th>
                <th>Statut</th>
                <th>Détails</th>
                <th>Modifier</th>
                <th>Supprimer</th>
            </tr>
        </thead>
        <tbody>

        <?php while ($c = $cmds->fetch_assoc()): ?>
        <tr>
            <td><?= $c['numero_commande'] ?></td>
            <td><?= $c['client_nom'] ?></td>
            <td><?= $c['client_email'] ?></td>
            <td><?= date("d/m/Y H:i", strtotime($c['date_commande'])) ?></td>
            <td><?= number_format($c['total'], 2) ?> €</td>
            <td><?= ucfirst($c['paiement']) ?></td>
            <td><?= $c['statut'] ?></td>

            <td>
                <a href="commande_detail.php?id=<?= $c['id'] ?>" 
                   class="btn btn-primary btn-sm">Voir</a>
            </td>

            <td>
                <a href="modifier_statut.php?id=<?= $c['id'] ?>" 
                   class="btn btn-warning btn-sm">Modifier</a>
            </td>

            <td>
                <a href="supprimer_commande.php?id=<?= $c['id'] ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Voulez-vous vraiment supprimer cette commande ?');">
                   Supprimer
                </a>
            </td>

        </tr>
        <?php endwhile; ?>

        </tbody>
    </table>

</div>

<?php include "../includes/footer.php"; ?>
