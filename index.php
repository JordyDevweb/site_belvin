<?php 
include "includes/db.php";        
include "includes/header.php";    
include "includes/navbar.php";    
?>

<style>
/* --- ANIMATIONS & STYLE PREMIUM --- */
.produit-card {
    border-radius: 15px;
    overflow: hidden;
    background: #ffffff;
    transition: .3s ease-in-out;
}

.produit-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.produit-card img {
    transition: .4s ease-in-out;
}

.produit-card:hover img {
    transform: scale(1.08);
}

/* Mode sombre */
.dark-mode .produit-card {
    background: #1e1e1e !important;
    color: white !important;
    border: 1px solid #333;
}

.dark-mode .produit-card:hover {
    box-shadow: 0 10px 30px rgba(255,255,255,0.15);
}

.dark-mode .card-title,
.dark-mode .card-text {
    color: white !important;
}
</style>

<div class="container mt-4">

    <h2 class="mb-4 text-center fw-bold">🛍️ Nos Produits</h2>

    <div class="row">

    <?php
    // Récupération des produits
    $sql = "SELECT * FROM produits";
    $result = $conn->query($sql);

    while($p = $result->fetch_assoc()):
    ?>
        <div class="col-md-3 mb-4">

            <!-- CARD PRODUIT PREMIUM -->
            <div class="card h-100 produit-card shadow-sm border-0">

                <!-- IMAGE PRODUIT -->
                <img 
                    src="uploads/<?= $p['image']; ?>" 
                    class="card-img-top"
                    style="height: 230px; object-fit: cover;"
                >

                <!-- CORPS DE LA CARTE -->
                <div class="card-body text-center">

                    <h5 class="card-title fw-bold"><?= $p['nom']; ?></h5>

                    <p class="card-text text-success fw-bold fs-5">
                        <?= number_format($p['prix'], 2); ?> €
                    </p>

                    <a href="produit.php?id=<?= $p['id']; ?>" 
                       class="btn btn-primary w-100 fw-bold mt-2">
                        Voir le produit
                    </a>
                </div>

            </div>
        </div>

    <?php endwhile; ?>

    </div>
</div>

<?php include "includes/footer.php"; ?>
