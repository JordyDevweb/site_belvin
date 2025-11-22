<?php
include "../includes/db.php";
include "../includes/header.php";
include "../includes/navbar.php";

// Vérifier si admin
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

$result = $conn->query("SELECT * FROM produits");
?>

<div class="container mt-4">
    <h2>Gestion des Produits</h2>

    <a href="ajouter_produit.php" class="btn btn-success mb-3">Ajouter un produit</a>

    <table class="table table-bordered">
        <tr>
            <th>Image</th>
            <th>Nom</th>
            <th>Prix</th>
            <th>Actions</th>
        </tr>

        <?php while($p = $result->fetch_assoc()): ?>
        <tr>
            <td><img src="../uploads/<?= $p['image'] ?>" width="70"></td>
            <td><?= $p['nom'] ?></td>
            <td><?= $p['prix'] ?> €</td>
            <td>
                <a href="modifier_produit.php?id=<?= $p['id'] ?>" class="btn btn-primary btn-sm">Modifier</a>
                <a href="supprimer_produit.php?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Supprimer ce produit ?');">Supprimer</a>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>
</div>

<?php include "../includes/footer.php"; ?>
