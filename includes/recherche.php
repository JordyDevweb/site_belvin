<?php 
include "includes/db.php";
include "includes/header.php";
include "includes/navbar.php";

if (!isset($_GET['q']) || trim($_GET['q']) == "") {
    echo "<div class='container mt-5 text-center'>
            <div class='alert alert-warning p-3'>Aucun mot-clé n’a été saisi.</div>
            <a href='index.php' class='btn btn-primary mt-3'>Retour</a>
          </div>";
    include "includes/footer.php";
    exit;
}

$q = htmlspecialchars($_GET['q']);

// --- Recherche intelligente : découpe en mots clés ---
$keywords = explode(" ", $q);
$conditions = [];

foreach ($keywords as $mot) {
    $mot = trim($mot);
    if (strlen($mot) > 1) {
        $mot = $conn->real_escape_string($mot);
        $conditions[] = "(nom LIKE '%$mot%' OR description LIKE '%$mot%')";
    }
}

$where = implode(" AND ", $conditions);

if (empty($where)) {
    $where = "1=0"; 
}

?>

<style>
.result-card {
    border-radius: 15px;
    overflow: hidden;
    transition: .3s;
    background: #fff;
}
.result-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
.result-card img {
    height: 200px;
    object-fit: cover;
    transition: .4s;
}
.result-card:hover img {
    transform: scale(1.1);
}

.dark-mode .result-card {
    background: #1e1e1e;
    border: 1px solid #333;
}
</style>

<div class="container mt-4">
    <h2 class="mb-4 fw-bold">🔍 Résultats pour : <span class="text-primary"><?= $q ?></span></h2>

    <div class="row">

<?php

$sql = "SELECT * FROM produits WHERE $where";
$result = $conn->query($sql);

if ($result->num_rows == 0): ?>

    <div class="alert alert-info p-4 text-center">
        Aucun produit ne correspond à <strong><?= $q ?></strong>.
    </div>

<?php else:
    while ($p = $result->fetch_assoc()):
?>

        <div class="col-md-3 mb-4">
            <div class="card result-card shadow-sm">
                <img src="uploads/<?= $p['image']; ?>" class="card-img-top">

                <div class="card-body text-center">
                    <h5 class="fw-bold"><?= $p['nom']; ?></h5>

                    <p class="text-success fw-bold fs-5">
                        <?= number_format($p['prix'], 2); ?> €
                    </p>

                    <a href="produit.php?id=<?= $p['id']; ?>" 
                       class="btn btn-primary w-100">
                        Voir le produit
                    </a>
                </div>
            </div>
        </div>

<?php 
    endwhile;
endif;
?>

    </div>
</div>

<?php include "includes/footer.php"; ?>
