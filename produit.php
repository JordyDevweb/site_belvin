<?php 
include "includes/db.php";
include "includes/header.php";
include "includes/navbar.php";

// Vérifier si un ID est envoyé
if(!isset($_GET['id'])) {
    echo "<div class='container mt-5 text-center'>
            <div class='alert alert-danger'>Produit introuvable</div>
          </div>";
    include "includes/footer.php";
    exit;
}

$id = intval($_GET['id']);

// Récupération du produit
$sql = "SELECT p.*, c.nom AS categorie 
        FROM produits p 
        LEFT JOIN categories c ON p.categorie_id = c.id
        WHERE p.id = $id";

$result = $conn->query($sql);

if($result->num_rows == 0) {
    echo "<div class='container mt-5 text-center'>
            <div class='alert alert-danger'>Produit introuvable</div>
          </div>";
    include "includes/footer.php";
    exit;
}

$prod = $result->fetch_assoc();
?>

<style>
/* --- FICHE PRODUIT PREMIUM --- */

.produit-image {
    border-radius: 15px;
    overflow: hidden;
    transition: .3s ease-in-out;
}

.produit-image img {
    transition: .5s;
}

.produit-image:hover img {
    transform: scale(1.08);
}

/* Carte info */
.produit-info {
    background: #fff;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: .3s ease-in-out;
}

.dark-mode .produit-info {
    background: #1e1e1e;
    color: white;
    border: 1px solid #333;
}

.produit-info:hover {
    transform: translateY(-5px);
}

/* Prix */
.produit-prix {
    font-size: 2rem;
    font-weight: bold;
}

/* Badge catégorie */
.categorie-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 30px;
    background: #f0f0f0;
    font-size: .9rem;
    margin-bottom: 15px;
}

.dark-mode .categorie-badge {
    background: #333;
    color: white;
}

/* Bouton panier */
.btn-panier {
    padding: 12px 25px;
    font-size: 1.2rem;
    border-radius: 12px;
    transition: .2s;
}

.btn-panier:hover {
    transform: scale(1.05);
}

</style>

<div class="container mt-5">

    <div class="row justify-content-center">

        <!-- IMAGE PRODUIT -->
        <div class="col-md-5 mb-4">
            <div class="produit-image shadow-sm">
                <img src="uploads/<?= $prod['image']; ?>" 
                     class="img-fluid"
                     style="height:430px; width:100%; object-fit:cover;">
            </div>
        </div>

        <!-- INFORMATIONS PRODUIT -->
        <div class="col-md-6">
            <div class="produit-info">

                <?php if($prod['categorie']): ?>
                    <span class="categorie-badge">📂 <?= $prod['categorie'] ?></span>
                <?php endif; ?>

                <h2 class="fw-bold"><?= $prod['nom']; ?></h2>

                <p class="text-muted mt-3" style="font-size: 1.1rem;">
                    <?= nl2br($prod['description']); ?>
                </p>

                <h3 class="text-success produit-prix mt-4">
                    <?= number_format($prod['prix'], 2); ?> €
                </h3>

                <!-- Bouton panier -->
                <a href="panier.php?action=add&id=<?= $prod['id']; ?>" 
                   class="btn btn-success btn-lg btn-panier mt-4 w-100">
                    🛒 Ajouter au panier
                </a>

            </div>
        </div>

    </div>
</div>

<?php include "includes/footer.php"; ?>
