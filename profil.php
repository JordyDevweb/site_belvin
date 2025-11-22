<?php
session_start();
include "includes/db.php";
include "includes/header.php";
include "includes/navbar.php";

// Vérifier connexion
if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<div class="container mt-5">
    <div class="card shadow mx-auto" style="max-width:600px; border-radius:10px;">
        <div class="card-body">

            <h3 class="text-center mb-4">👤 Mon profil</h3>

            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success">Profil mis à jour avec succès ✔</div>
            <?php endif; ?>

            <form action="profil_update.php" method="POST">

                <div class="mb-3">
                    <label>Nom complet :</label>
                    <input type="text" name="nom" class="form-control" 
                           value="<?= $user['nom'] ?>" required>
                </div>

                <div class="mb-3">
                    <label>Email :</label>
                    <input type="email" name="email" class="form-control" 
                           value="<?= $user['email'] ?>" required>
                </div>

                <div class="mb-3">
                    <label>Téléphone :</label>
                    <input type="text" name="telephone" class="form-control" 
                           value="<?= $user['telephone'] ?? '' ?>">
                </div>

                <div class="mb-3">
                    <label>Adresse :</label>
                    <input type="text" name="adresse" class="form-control" 
                           value="<?= $user['adresse'] ?? '' ?>">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Ville :</label>
                        <input type="text" name="ville" class="form-control" 
                               value="<?= $user['ville'] ?? '' ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Code postal :</label>
                        <input type="text" name="code_postal" class="form-control" 
                               value="<?= $user['code_postal'] ?? '' ?>">
                    </div>
                </div>

                <button class="btn btn-primary w-100 mt-2">Mettre à jour</button>

            </form>

        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
