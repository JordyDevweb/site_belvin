<?php
session_start();
include "includes/db.php";
include "includes/header.php";
include "includes/navbar.php";

// Vérifier si connecté
if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

$id_user = $_SESSION['user']['id'];

// Récupérer les commandes du client
$sql = "SELECT * FROM commandes WHERE id_user = $id_user ORDER BY date_commande DESC";
$cmds = $conn->query($sql);
?>

<div class="container mt-5">

    <h2 class="mb-4">📜 Historique de vos commandes</h2>

    <?php if ($cmds->num_rows == 0): ?>
        <div class="alert alert-info">Vous n'avez pas encore passé de commande.</div>
    <?php else: ?>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Numéro</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Paiement</th>
                    <th>Détails</th>
                </tr>
            </thead>
            <tbody>

                <?php while ($c = $cmds->fetch_assoc()): ?>
                <tr>
                    <td><?= $c['numero_commande'] ?></td>
                    <td><?= date("d/m/Y H:i", strtotime($c['date_commande'])) ?></td>
                    <td><?= number_format($c['total'], 2) ?> €</td>
                    <td><?= ucfirst($c['paiement']) ?></td>
                    <td>
                        <a href="historique_detail.php?id=<?= $c['id'] ?>" 
                           class="btn btn-primary btn-sm">Voir</a>
                    </td>
                </tr>
                <?php endwhile; ?>

            </tbody>
        </table>

    <?php endif; ?>

</div>

<?php include "includes/footer.php"; ?>
