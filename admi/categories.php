<?php
session_start();
include "../includes/db.php";
include "../includes/header.php";
include "../includes/navbar.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$cats = $conn->query("SELECT * FROM categories ORDER BY nom ASC");
?>

<div class="container mt-5">
    <h2>📂 Catégories</h2>

    <a href="ajouter_categorie.php" class="btn btn-primary my-3">Ajouter une catégorie</a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Modifier</th>
                <th>Supprimer</th>
            </tr>
        </thead>
        <tbody>

        <?php while($c = $cats->fetch_assoc()): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= $c['nom'] ?></td>

            <td>
                <a href="modifier_categorie.php?id=<?= $c['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
            </td>

            <td>
                <a href="supprimer_categorie.php?id=<?= $c['id'] ?>" 
                   onclick="return confirm('Supprimer cette catégorie ?');"
                   class="btn btn-danger btn-sm">
                    Supprimer
                </a>
            </td>
        </tr>
        <?php endwhile; ?>

        </tbody>
    </table>

</div>

<?php include "../includes/footer.php"; ?>
