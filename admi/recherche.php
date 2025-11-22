<?php
session_start();
include "includes/db.php";
include "includes/header.php";
include "includes/navbar.php";

// Vérifier si un terme de recherche existe
if (!isset($_GET['q']) || empty($_GET['q'])) {
    echo "<div class='container mt-5'><h3>Aucun terme de recherche fourni.</h3></div>";
    exit;
}

$search = $conn->real_escape_string($_GET['q']);

$sql = "SELECT * FROM produits 
        WHERE nom LIKE '%$search%' 
        OR description LIKE '%$search%' 
        OR categorie LIKE '%$search%'";

$result = $conn->query($sql);
?>

<div class="container mt-5">
    <h2>Résultats pour : <strong><?= htmlspecialchars($search) ?></strong></h2>
    <hr>

    <?php if ($result->num_rows > 0) { ?>
        <div class="row">
        <?php while ($row = $result->fetch_assoc()) { ?>

            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <img src="uploads/<?= $row['image'] ?>" class="card-img-top" alt="<?= $row['nom'] ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= $row['nom'] ?></h5>
                        <p class="card-text"><?= substr($row['description'], 0, 100) ?>...</p>
                        <p><strong><?= $row['prix'] ?> €</strong></p>
                        <a href="produit.php?id=<?= $row['id'] ?>" class="btn btn-primary">Voir</a>
                    </div>
                </div>
            </div>

        <?php } ?>
        </div>

    <?php } else { ?>
        <p>Aucun produit trouvé pour votre recherche.</p>
    <?php } ?>
</div>
