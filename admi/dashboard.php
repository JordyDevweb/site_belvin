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

// 1) Nombre de clients
$clients = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='client'")->fetch_assoc()['total'];

// 2) Nombre de produits
$produits = $conn->query("SELECT COUNT(*) AS total FROM produits")->fetch_assoc()['total'];

// 3) Nombre de commandes
$commandes = $conn->query("SELECT COUNT(*) AS total FROM commandes")->fetch_assoc()['total'];

// 4) Total des ventes
$ventes = $conn->query("SELECT SUM(total) AS total FROM commandes")->fetch_assoc()['total'];
$ventes = $ventes ?? 0;

// 5) Top 5 produits les plus vendus
$top_produits = $conn->query("
    SELECT p.nom, SUM(cd.quantite) AS total_vendus
    FROM commandes_details cd
    JOIN produits p ON cd.id_produit = p.id
    GROUP BY cd.id_produit
    ORDER BY total_vendus DESC
    LIMIT 5
");

// 6) Commandes récentes
$recentes = $conn->query("
    SELECT * FROM commandes ORDER BY date_commande DESC LIMIT 5
");
?>

<div class="container mt-5">
    <h2 class="mb-4 text-center">📊 Tableau de bord administrateur</h2>

    <div class="row g-4">

        <!-- CARD CLIENTS -->
        <div class="col-md-3">
            <div class="card shadow-sm text-center p-3">
                <h4>👤 Clients</h4>
                <h2><?= $clients ?></h2>
            </div>
        </div>

        <!-- CARD PRODUITS -->
        <div class="col-md-3">
            <div class="card shadow-sm text-center p-3">
                <h4>📦 Produits</h4>
                <h2><?= $produits ?></h2>
            </div>
        </div>

        <!-- CARD COMMANDES -->
        <div class="col-md-3">
            <div class="card shadow-sm text-center p-3">
                <h4>🧾 Commandes</h4>
                <h2><?= $commandes ?></h2>
            </div>
        </div>

        <!-- CARD VENTES -->
        <div class="col-md-3">
            <div class="card shadow-sm text-center p-3">
                <h4>💰 Total ventes</h4>
                <h2><?= number_format($ventes, 2) ?> €</h2>
            </div>
        </div>
    </div>

    <hr class="my-5">

    <!-- TOP PRODUITS -->
    <h3>🔥 Top 5 produits les plus vendus</h3>
    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>Produit</th>
                <th>Quantité vendue</th>
            </tr>
        </thead>
        <tbody>
        <?php while($t = $top_produits->fetch_assoc()): ?>
            <tr>
                <td><?= $t['nom'] ?></td>
                <td><?= $t['total_vendus'] ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <hr class="my-5">

    <!-- COMMANDES RÉCENTES -->
    <h3>🕒 Commandes récentes</h3>
    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>Numéro</th>
                <th>Date</th>
                <th>Total</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
        <?php while($c = $recentes->fetch_assoc()): ?>
            <tr>
                <td><?= $c['numero_commande'] ?></td>
                <td><?= $c['date_commande'] ?></td>
                <td><?= number_format($c['total'], 2) ?> €</td>
                <td><?= $c['statut'] ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>

<?php include "../includes/footer.php"; ?>
